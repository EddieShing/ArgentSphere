<?php
/* =====================================================================
   FILE: chat_api.php
   PURPOSE: Messenger-style internal chat API for direct, channel, and
            group conversations. Supports replies, reactions, unsend,
            typing indicators, presence, attachments, and read receipts.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/chat_helper.php';
require_once 'includes/chat_upload_helper.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/unified_ticket_helper.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function chat_json(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function chat_message_length(string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function normalize_chat_channel(string $channel): string {
    return in_array($channel, ['public', 'announcements'], true) ? $channel : '';
}

function chat_valid_mode(string $mode): bool {
    return in_array($mode, ['direct', 'channel', 'group'], true);
}

function find_active_chat_user(mysqli $conn, int $userId): ?array {
    $stmt = $conn->prepare(
        "SELECT id, username, full_name, chat_nickname, profile_picture, email,
                role, branch, department, last_chat_activity_at
         FROM users
         WHERE id = ? AND account_status = 'active'
         LIMIT 1"
    );
    if (!$stmt) return null;
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function find_chat_group_for_user(mysqli $conn, int $groupId, int $userId): ?array {
    $stmt = $conn->prepare(
        "SELECT g.id, g.group_name, g.created_by, g.created_at,
                membership.last_read_message_id,
                (SELECT COUNT(*) FROM chat_group_members x WHERE x.group_id = g.id) AS member_count
         FROM chat_groups g
         INNER JOIN chat_group_members membership ON membership.group_id = g.id
         WHERE g.id = ? AND membership.user_id = ?
         LIMIT 1"
    );
    if (!$stmt) return null;
    $stmt->bind_param('ii', $groupId, $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function mark_channel_read(mysqli $conn, int $userId, string $channel): void {
    $stmt = $conn->prepare("SELECT COALESCE(MAX(id),0) AS max_id FROM chat_channel_messages WHERE channel_name = ?");
    if (!$stmt) return;
    $stmt->bind_param('s', $channel);
    $stmt->execute();
    $maxId = (int)($stmt->get_result()->fetch_assoc()['max_id'] ?? 0);
    $stmt->close();

    $upsert = $conn->prepare(
        "INSERT INTO chat_channel_reads (user_id, channel_name, last_read_message_id, last_read_at)
         VALUES (?, ?, ?, NOW())
         ON DUPLICATE KEY UPDATE
           last_read_message_id = GREATEST(last_read_message_id, VALUES(last_read_message_id)),
           last_read_at = NOW()"
    );
    if (!$upsert) return;
    $upsert->bind_param('isi', $userId, $channel, $maxId);
    $upsert->execute();
    $upsert->close();

    if (notifications_table_exists($conn)) {
        $notificationType = $channel === 'announcements' ? 'chat_announcement' : 'public_chat';
        $acknowledge = $conn->prepare(
            "UPDATE notifications
             SET is_read = 1, read_at = COALESCE(read_at, NOW())
             WHERE user_id = ? AND type = ? AND is_read = 0"
        );
        if ($acknowledge) {
            $acknowledge->bind_param('is', $userId, $notificationType);
            $acknowledge->execute();
            $acknowledge->close();
        }
    }
}

function mark_group_read(mysqli $conn, int $userId, int $groupId): void {
    $stmt = $conn->prepare("SELECT COALESCE(MAX(id),0) AS max_id FROM chat_group_messages WHERE group_id = ?");
    if (!$stmt) return;
    $stmt->bind_param('i', $groupId);
    $stmt->execute();
    $maxId = (int)($stmt->get_result()->fetch_assoc()['max_id'] ?? 0);
    $stmt->close();

    $update = $conn->prepare(
        "UPDATE chat_group_members
         SET last_read_message_id = GREATEST(last_read_message_id, ?), last_read_at = NOW()
         WHERE group_id = ? AND user_id = ?"
    );
    if (!$update) return;
    $update->bind_param('iii', $maxId, $groupId, $userId);
    $update->execute();
    $update->close();
}

function chat_response_unread(mysqli $conn, int $userId): array {
    return [
        'total_unread' => get_unread_chat_count($conn, $userId),
        'channel_unread' => get_channel_unread_counts($conn, $userId),
        'group_unread' => get_group_unread_counts($conn, $userId),
    ];
}

function direct_conversation_key(int $left, int $right): string {
    return min($left, $right) . ':' . max($left, $right);
}

function conversation_key(string $mode, int $currentUserId, int $otherUserId, string $channel, int $groupId): string {
    if ($mode === 'direct') return direct_conversation_key($currentUserId, $otherUserId);
    if ($mode === 'channel') return $channel;
    return (string)$groupId;
}

function typing_labels(mysqli $conn, string $mode, string $key, int $currentUserId): array {
    $stmt = $conn->prepare(
        "SELECT u.id, u.username, u.full_name, u.chat_nickname
         FROM chat_typing_status typing
         INNER JOIN users u ON u.id = typing.user_id AND u.account_status='active'
         WHERE typing.conversation_type = ? AND typing.conversation_key = ?
           AND typing.user_id <> ? AND typing.updated_at >= DATE_SUB(NOW(), INTERVAL 7 SECOND)
         ORDER BY typing.updated_at DESC LIMIT 3"
    );
    if (!$stmt) return [];
    $stmt->bind_param('ssi', $mode, $key, $currentUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    $labels = [];
    while ($row = $result->fetch_assoc()) $labels[] = chat_account_label($row);
    $stmt->close();
    return $labels;
}

function message_access_row(mysqli $conn, string $mode, int $messageId, int $currentUserId, int $otherUserId, string $channel, int $groupId): ?array {
    if ($mode === 'direct') {
        $stmt = $conn->prepare(
            "SELECT id, sender_id, recipient_id, deleted_at, attachment_stored_name
             FROM chat_messages
             WHERE id=? AND ((sender_id=? AND recipient_id=?) OR (sender_id=? AND recipient_id=?)) LIMIT 1"
        );
        if (!$stmt) return null;
        $stmt->bind_param('iiiii', $messageId, $currentUserId, $otherUserId, $otherUserId, $currentUserId);
    } elseif ($mode === 'channel') {
        $stmt = $conn->prepare("SELECT id, sender_id, channel_name, deleted_at, attachment_stored_name FROM chat_channel_messages WHERE id=? AND channel_name=? LIMIT 1");
        if (!$stmt) return null;
        $stmt->bind_param('is', $messageId, $channel);
    } else {
        if (!chat_user_is_group_member($conn, $groupId, $currentUserId)) return null;
        $stmt = $conn->prepare("SELECT id, sender_id, group_id, deleted_at, attachment_stored_name FROM chat_group_messages WHERE id=? AND group_id=? LIMIT 1");
        if (!$stmt) return null;
        $stmt->bind_param('ii', $messageId, $groupId);
    }
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function decorate_chat_messages(
    mysqli $conn,
    array $messages,
    string $mode,
    int $currentUserId,
    int $otherUserId,
    string $channel,
    int $groupId
): array {
    if (!$messages) return [];

    $messageIds = [];
    $replyIds = [];
    foreach ($messages as $row) {
        $messageIds[] = (int)$row['id'];
        if ((int)($row['reply_to_message_id'] ?? 0) > 0) $replyIds[] = (int)$row['reply_to_message_id'];
    }
    $messageIds = array_values(array_unique($messageIds));
    $replyIds = array_values(array_unique($replyIds));

    $replyMap = [];
    if ($replyIds) {
        $ids = implode(',', array_map('intval', $replyIds));
        if ($mode === 'direct') {
            $sql = "SELECT m.id, m.sender_id, m.message, m.attachment_original_name, m.deleted_at,
                           u.username, u.full_name, u.chat_nickname
                    FROM chat_messages m INNER JOIN users u ON u.id=m.sender_id
                    WHERE m.id IN ($ids)
                      AND ((m.sender_id=" . (int)$currentUserId . " AND m.recipient_id=" . (int)$otherUserId . ")
                        OR (m.sender_id=" . (int)$otherUserId . " AND m.recipient_id=" . (int)$currentUserId . "))";
        } elseif ($mode === 'channel') {
            $safeChannel = $conn->real_escape_string($channel);
            $sql = "SELECT m.id, m.sender_id, m.message, m.attachment_original_name, m.deleted_at,
                           u.username, u.full_name, u.chat_nickname
                    FROM chat_channel_messages m INNER JOIN users u ON u.id=m.sender_id
                    WHERE m.id IN ($ids) AND m.channel_name='$safeChannel'";
        } else {
            $sql = "SELECT m.id, m.sender_id, m.message, m.attachment_original_name, m.deleted_at,
                           u.username, u.full_name, u.chat_nickname
                    FROM chat_group_messages m INNER JOIN users u ON u.id=m.sender_id
                    WHERE m.id IN ($ids) AND m.group_id=" . (int)$groupId;
        }
        $result = $conn->query($sql);
        if ($result) {
            while ($reply = $result->fetch_assoc()) {
                $preview = trim((string)$reply['message']);
                if (!empty($reply['deleted_at'])) $preview = 'This message was unsent.';
                elseif ($preview === '' && !empty($reply['attachment_original_name'])) $preview = 'Attachment: ' . $reply['attachment_original_name'];
                if (function_exists('mb_strimwidth')) $preview = mb_strimwidth($preview, 0, 120, '…', 'UTF-8');
                $replyMap[(int)$reply['id']] = [
                    'id' => (int)$reply['id'],
                    'sender_label' => chat_account_label($reply),
                    'preview' => $preview,
                    'deleted' => !empty($reply['deleted_at']),
                ];
            }
        }
    }

    $reactionMap = [];
    if ($messageIds) {
        $ids = implode(',', array_map('intval', $messageIds));
        $safeSource = $conn->real_escape_string($mode);
        $result = $conn->query(
            "SELECT message_id, reaction, COUNT(*) AS total,
                    MAX(CASE WHEN user_id=" . (int)$currentUserId . " THEN 1 ELSE 0 END) AS mine
             FROM chat_message_reactions
             WHERE source_type='$safeSource' AND message_id IN ($ids)
             GROUP BY message_id, reaction
             ORDER BY MIN(id) ASC"
        );
        $allowed = chat_allowed_reactions();
        if ($result) {
            while ($reaction = $result->fetch_assoc()) {
                $messageId = (int)$reaction['message_id'];
                $key = (string)$reaction['reaction'];
                if (!isset($allowed[$key])) continue;
                $reactionMap[$messageId][] = [
                    'reaction' => $key,
                    'emoji' => $allowed[$key],
                    'count' => (int)$reaction['total'],
                    'mine' => (int)$reaction['mine'] === 1,
                ];
            }
        }
    }

    $output = [];
    foreach ($messages as $row) {
        $id = (int)$row['id'];
        $deleted = !empty($row['deleted_at']);
        $isMine = (int)$row['sender_id'] === $currentUserId;
        $messageText = $deleted ? 'This message was unsent.' : (string)$row['message'];
        $output[] = [
            'id' => $id,
            'sender_id' => (int)$row['sender_id'],
            'recipient_id' => isset($row['recipient_id']) ? (int)$row['recipient_id'] : null,
            'group_id' => isset($row['group_id']) ? (int)$row['group_id'] : null,
            'channel_name' => $row['channel_name'] ?? null,
            'message' => $messageText,
            'deleted' => $deleted,
            'reply_to_message_id' => (int)($row['reply_to_message_id'] ?? 0),
            'reply_preview' => $replyMap[(int)($row['reply_to_message_id'] ?? 0)] ?? null,
            'ticket_reference' => (!$deleted && !empty($row['ticket_type']) && (int)($row['ticket_id'] ?? 0) > 0) ? [
                'type' => (string)$row['ticket_type'],
                'id' => (int)$row['ticket_id'],
                'ticket_no' => (string)($row['ticket_no'] ?? ''),
                'title' => (string)($row['ticket_title'] ?? ''),
                'url' => chat_ticket_url((string)$row['ticket_type'], (int)$row['ticket_id']),
                'module_label' => (string)$row['ticket_type'] === 'delivery' ? 'Delivery' : ((string)$row['ticket_type'] === 'service' ? 'Service' : 'Request'),
            ] : null,
            'attachment_original_name' => $deleted ? null : ($row['attachment_original_name'] ?? null),
            'attachment_size' => $deleted ? null : (isset($row['attachment_size']) ? (int)$row['attachment_size'] : null),
            'attachment_mime' => $deleted ? null : ($row['attachment_mime'] ?? null),
            'attachment_download_url' => (!$deleted && !empty($row['attachment_stored_name']))
                ? 'download_chat_attachment.php?source=' . rawurlencode($mode) . '&id=' . $id
                : null,
            'created_at' => (string)$row['created_at'],
            'created_display' => date('M d, Y g:i A', strtotime((string)$row['created_at'])),
            'edited_display' => !empty($row['edited_at']) ? date('M d, Y g:i A', strtotime((string)$row['edited_at'])) : null,
            'sender_label' => chat_account_label($row),
            'sender_real_name' => chat_account_real_name($row),
            'sender_email_display' => chat_account_email_display($row),
            'sender_context' => chat_account_context($row),
            'profile_picture_url' => chat_profile_picture_url($row),
            'can_edit' => auth_can_send_chat() && $isMine && !$deleted && trim((string)$row['message']) !== '',
            'can_delete' => auth_can_send_chat() && $isMine && !$deleted,
            'reactions' => $reactionMap[$id] ?? [],
            'is_read' => isset($row['is_read']) ? (int)$row['is_read'] === 1 : null,
            'read_at' => $row['read_at'] ?? null,
            'seen_display' => ($mode === 'direct' && $isMine && (int)($row['is_read'] ?? 0) === 1)
                ? (!empty($row['read_at']) ? 'Seen ' . date('M d, g:i A', strtotime((string)$row['read_at'])) : 'Seen')
                : null,
        ];
    }
    return $output;
}

function chat_resolve_ticket_reference(mysqli $conn, string $type, int $id): ?array {
    $type = strtolower(trim($type));
    if ($id <= 0 || !in_array($type, ['delivery','request','service'], true)) return null;

    if ($type === 'delivery') {
        $access = unified_delivery_access();
        $sql = "SELECT id,ticket_no,item_description,status,sender_branch,receiver_branch,hub_branch,dept_tag FROM tickets WHERE id=? AND (" . $access['sql'] . ") LIMIT 1";
        $params = array_merge([$id], $access['params']);
        $types = 'i' . $access['types'];
        $stmt = $conn->prepare($sql);
        if (!$stmt) return null;
        unified_bind_params($stmt, $types, $params);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) return null;
        return [
            'type' => 'delivery',
            'id' => (int)$row['id'],
            'ticket_no' => (string)$row['ticket_no'],
            'title' => (string)$row['item_description'],
            'status' => ticket_status_label((string)$row['status'], $row),
            'url' => chat_ticket_url('delivery', (int)$row['id']),
            'module_label' => 'Delivery',
        ];
    }

    $row = work_ticket_find($conn, $id);
    if (!$row || work_ticket_normalize_module((string)$row['module_type']) !== $type) return null;
    return [
        'type' => $type,
        'id' => (int)$row['id'],
        'ticket_no' => (string)$row['ticket_no'],
        'title' => (string)$row['subject'],
        'status' => work_ticket_status_label(work_ticket_effective_status($row)),
        'url' => chat_ticket_url($type, (int)$row['id']),
        'module_label' => $type === 'service' ? 'Service' : 'Request',
    ];
}

if (!current_user_id()) chat_json(['ok' => false, 'error' => 'Your session has expired. Sign in again.'], 401);
$chatAuthState = auth_validate_session($conn);
if (!($chatAuthState['valid'] ?? false)) chat_json(['ok' => false, 'error' => 'Your account session was ended by MIS. Sign in again.'], 401);
if (($chatAuthState['force_password_change'] ?? false) === true) chat_json(['ok' => false, 'error' => 'A password change is required before Chat can be used.'], 403);
if (!auth_can_chat()) chat_json(['ok' => false, 'error' => 'This account access level cannot use internal Chat.'], 403);
if (!chat_messenger_ready($conn)) {
    chat_json(['ok' => false, 'error' => 'Messenger chat database components are unavailable. Ask MIS to run System Debugger and repair the database schema.'], 503);
}

$currentUserId = (int)current_user_id();
$presence = $conn->prepare("UPDATE users SET last_chat_activity_at=NOW() WHERE id=?");
if ($presence) {
    $presence->bind_param('i', $currentUserId);
    $presence->execute();
    $presence->close();
}
$action = (string)($_POST['action'] ?? $_GET['action'] ?? '');
$readOnlyActions = ['ticket_search', 'messages', 'contacts'];
if (!auth_can_send_chat() && !in_array($action, $readOnlyActions, true)) {
    chat_json(['ok' => false, 'error' => 'Limited Access can read Chat but cannot send messages or change conversations.'], 403);
}

if ($action === 'ticket_search' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!chat_ticket_links_ready($conn)) chat_json(['ok' => false, 'error' => 'Ticket links are not installed. Run the V26 migration.'], 503);
    $query = trim((string)($_GET['q'] ?? ''));
    $items = unified_fetch_results($conn, $query, 'all', 'all', 30);
    $tickets = [];
    foreach ($items as $item) {
        $tickets[] = [
            'type' => (string)$item['module'],
            'id' => (int)$item['id'],
            'ticket_no' => (string)$item['ticket_no'],
            'title' => (string)$item['title'],
            'subtitle' => (string)$item['subtitle'],
            'status' => (string)$item['status_label'],
            'module_label' => (string)$item['module_label'],
            'url' => (string)$item['url'],
        ];
    }
    chat_json(['ok' => true, 'tickets' => $tickets]);
}

if ($action === 'messages' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = (string)($_GET['mode'] ?? 'direct');
    $otherUserId = (int)($_GET['with'] ?? 0);
    $channel = normalize_chat_channel((string)($_GET['channel'] ?? ''));
    $groupId = (int)($_GET['group_id'] ?? 0);
    $rows = [];
    $conversationPresence = null;
    $ticketSelect = chat_ticket_links_ready($conn)
        ? 'm.ticket_type, m.ticket_id, m.ticket_no, m.ticket_title,'
        : 'NULL AS ticket_type, NULL AS ticket_id, NULL AS ticket_no, NULL AS ticket_title,';

    $preferenceKey = chat_preference_key($mode, $currentUserId, $otherUserId, $channel, $groupId);
    $preference = chat_get_preference($conn, $currentUserId, $mode, $preferenceKey);
    $clearedBefore = (int)$preference['cleared_before_message_id'];

    if ($mode === 'direct') {
        $other = find_active_chat_user($conn, $otherUserId);
        if (!$other || $otherUserId === $currentUserId) chat_json(['ok' => false, 'error' => 'The selected chat account is unavailable.'], 404);

        $hideReadActivity = (int)$preference['is_restricted'] === 1 || (int)$preference['is_blocked'] === 1;
        if (!$hideReadActivity) {
            $read = $conn->prepare("UPDATE chat_messages SET is_read=1, read_at=COALESCE(read_at,NOW()) WHERE sender_id=? AND recipient_id=? AND is_read=0 AND id>?");
            if ($read) {
                $read->bind_param('iii', $otherUserId, $currentUserId, $clearedBefore);
                $read->execute();
                $read->close();
            }
        }
        $stmt = $conn->prepare(
            "SELECT * FROM (
               SELECT m.id, m.sender_id, m.recipient_id, NULL AS group_id, NULL AS channel_name,
                      m.message, m.reply_to_message_id, {$ticketSelect} m.attachment_original_name, m.attachment_stored_name,
                      m.attachment_mime, m.attachment_size, m.is_read, m.read_at, m.created_at, m.edited_at, m.deleted_at,
                      u.username, u.full_name, u.chat_nickname, u.profile_picture, u.email, u.role, u.branch, u.department
               FROM chat_messages m INNER JOIN users u ON u.id=m.sender_id
               WHERE (((m.sender_id=? AND m.recipient_id=?) OR (m.sender_id=? AND m.recipient_id=?)) AND m.id>?)
               ORDER BY m.id DESC LIMIT 150
             ) recent ORDER BY id ASC"
        );
        if (!$stmt) chat_json(['ok' => false, 'error' => 'Unable to load the conversation.'], 500);
        $stmt->bind_param('iiiii', $currentUserId, $otherUserId, $otherUserId, $currentUserId, $clearedBefore);
        $otherPreference = chat_get_preference($conn, $otherUserId, 'direct', chat_direct_preference_key($currentUserId, $otherUserId));
        $presenceHidden = (int)$otherPreference['is_restricted'] === 1 || (int)$otherPreference['is_blocked'] === 1;
        $conversationPresence = [
            'user_id' => $otherUserId,
            'online' => $presenceHidden ? false : chat_user_is_online($other['last_chat_activity_at'] ?? null),
            'label' => $presenceHidden ? 'Active status unavailable' : chat_last_active_label($other['last_chat_activity_at'] ?? null),
        ];
    } elseif ($mode === 'channel') {
        if ($channel === '') chat_json(['ok' => false, 'error' => 'The selected channel is unavailable.'], 404);
        mark_channel_read($conn, $currentUserId, $channel);
        $stmt = $conn->prepare(
            "SELECT * FROM (
               SELECT m.id, m.sender_id, NULL AS recipient_id, NULL AS group_id, m.channel_name,
                      m.message, m.reply_to_message_id, {$ticketSelect} m.attachment_original_name, m.attachment_stored_name,
                      m.attachment_mime, m.attachment_size, NULL AS is_read, NULL AS read_at,
                      m.created_at, m.edited_at, m.deleted_at,
                      u.username, u.full_name, u.chat_nickname, u.profile_picture, u.email, u.role, u.branch, u.department
               FROM chat_channel_messages m INNER JOIN users u ON u.id=m.sender_id
               WHERE m.channel_name=? AND m.id>? ORDER BY m.id DESC LIMIT 150
             ) recent ORDER BY id ASC"
        );
        if (!$stmt) chat_json(['ok' => false, 'error' => 'Unable to load the channel.'], 500);
        $stmt->bind_param('si', $channel, $clearedBefore);
    } elseif ($mode === 'group') {
        $group = find_chat_group_for_user($conn, $groupId, $currentUserId);
        if (!$group) chat_json(['ok' => false, 'error' => 'The selected group is unavailable.'], 404);
        mark_group_read($conn, $currentUserId, $groupId);
        $stmt = $conn->prepare(
            "SELECT * FROM (
               SELECT m.id, m.sender_id, NULL AS recipient_id, m.group_id, NULL AS channel_name,
                      m.message, m.reply_to_message_id, {$ticketSelect} m.attachment_original_name, m.attachment_stored_name,
                      m.attachment_mime, m.attachment_size, NULL AS is_read, NULL AS read_at,
                      m.created_at, m.edited_at, m.deleted_at,
                      u.username, u.full_name, u.chat_nickname, u.profile_picture, u.email, u.role, u.branch, u.department
               FROM chat_group_messages m INNER JOIN users u ON u.id=m.sender_id
               WHERE m.group_id=? AND m.id>? ORDER BY m.id DESC LIMIT 150
             ) recent ORDER BY id ASC"
        );
        if (!$stmt) chat_json(['ok' => false, 'error' => 'Unable to load the group.'], 500);
        $stmt->bind_param('ii', $groupId, $clearedBefore);
    } else {
        chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    $stmt->close();

    $messages = decorate_chat_messages($conn, $rows, $mode, $currentUserId, $otherUserId, $channel, $groupId);
    $key = conversation_key($mode, $currentUserId, $otherUserId, $channel, $groupId);
    if ((int)$preference['marked_unread'] === 1) {
        chat_upsert_preference($conn, $currentUserId, $mode, $preferenceKey, ['marked_unread' => 0]);
        $preference['marked_unread'] = 0;
    }
    $payload = [
        'ok' => true,
        'messages' => $messages,
        'typing_labels' => typing_labels($conn, $mode, $key, $currentUserId),
        'conversation_presence' => $conversationPresence,
        'conversation_preference' => $preference,
        'allowed_reactions' => chat_allowed_reactions(),
    ] + chat_response_unread($conn, $currentUserId);
    chat_json($payload);
}

if ($action === 'contacts' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $controlsReady = chat_conversation_controls_ready($conn);
    $preferenceJoin = $controlsReady
        ? "LEFT JOIN chat_conversation_preferences preference
             ON preference.user_id = ?
            AND preference.conversation_type = 'direct'
            AND preference.conversation_key = CONCAT(LEAST(?, users.id), ':', GREATEST(?, users.id))"
        : "LEFT JOIN (SELECT 0 AS marked_unread, 0 AS cleared_before_message_id) preference ON 1=0";

    $stmt = $conn->prepare(
        "SELECT users.id, users.last_chat_activity_at,
                COALESCE(SUM(CASE
                    WHEN messages.recipient_id = ? AND messages.sender_id = users.id
                     AND messages.is_read = 0 AND messages.deleted_at IS NULL
                     AND messages.id > COALESCE(preference.cleared_before_message_id, 0)
                    THEN 1 ELSE 0 END), 0) + COALESCE(preference.marked_unread, 0) AS unread_count
         FROM users
         LEFT JOIN chat_messages messages
           ON ((messages.sender_id = ? AND messages.recipient_id = users.id)
            OR (messages.recipient_id = ? AND messages.sender_id = users.id))
         $preferenceJoin
         WHERE users.account_status = 'active' AND users.id <> ?
         GROUP BY users.id, users.last_chat_activity_at, preference.marked_unread, preference.cleared_before_message_id"
    );
    $unreadByUser = [];
    $presenceByUser = [];
    if ($stmt) {
        if ($controlsReady) {
            $stmt->bind_param('iiiiiii', $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId);
        } else {
            $stmt->bind_param('iiii', $currentUserId, $currentUserId, $currentUserId, $currentUserId);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $userId = (int)$row['id'];
            $directKey = chat_direct_preference_key($currentUserId, $userId);
            $otherPreference = chat_get_preference($conn, $userId, 'direct', $directKey);
            $presenceHidden = (int)$otherPreference['is_restricted'] === 1 || (int)$otherPreference['is_blocked'] === 1;
            $unreadByUser[(string)$userId] = (int)$row['unread_count'];
            $presenceByUser[(string)$userId] = [
                'online' => $presenceHidden ? false : chat_user_is_online($row['last_chat_activity_at'] ?? null),
                'label' => $presenceHidden ? 'Active status unavailable' : chat_last_active_label($row['last_chat_activity_at'] ?? null),
            ];
        }
        $stmt->close();
    }
    chat_json(['ok' => true, 'unread_by_user' => $unreadByUser, 'presence_by_user' => $presenceByUser] + chat_response_unread($conn, $currentUserId));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') chat_json(['ok' => false, 'error' => 'Unknown chat request.'], 404);
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) chat_json(['ok' => false, 'error' => 'Your session token expired. Refresh Chat and try again.'], 419);

if ($action === 'create_group') {
    $groupName = trim((string)($_POST['group_name'] ?? ''));
    $participantIds = $_POST['participant_ids'] ?? [];
    if (!is_array($participantIds)) $participantIds = [$participantIds];
    if ($groupName === '' || chat_message_length($groupName) > 120) chat_json(['ok' => false, 'error' => 'Enter a group name up to 120 characters.'], 422);

    $candidateIds = [];
    foreach ($participantIds as $participantId) {
        $participantId = (int)$participantId;
        if ($participantId > 0 && $participantId !== $currentUserId) $candidateIds[$participantId] = true;
    }
    if (!$candidateIds) chat_json(['ok' => false, 'error' => 'Select at least one participant.'], 422);

    $validIds = [];
    $idList = implode(',', array_map('intval', array_keys($candidateIds)));
    $result = $conn->query("SELECT id FROM users WHERE account_status='active' AND id IN ($idList)");
    if ($result) while ($row = $result->fetch_assoc()) $validIds[] = (int)$row['id'];
    if (!$validIds) chat_json(['ok' => false, 'error' => 'No selected participants are available.'], 422);

    $conn->begin_transaction();
    try {
        $insert = $conn->prepare("INSERT INTO chat_groups (group_name, created_by) VALUES (?, ?)");
        if (!$insert) throw new RuntimeException('Unable to create the group.');
        $insert->bind_param('si', $groupName, $currentUserId);
        $insert->execute();
        $groupId = (int)$insert->insert_id;
        $insert->close();

        $member = $conn->prepare("INSERT INTO chat_group_members (group_id, user_id, added_by) VALUES (?, ?, ?)");
        if (!$member) throw new RuntimeException('Unable to add group participants.');
        $allIds = array_values(array_unique(array_merge([$currentUserId], $validIds)));
        foreach ($allIds as $userId) {
            $member->bind_param('iii', $groupId, $userId, $currentUserId);
            $member->execute();
        }
        $member->close();
        $conn->commit();

        foreach ($validIds as $userId) create_general_notification($conn, $userId, 'You were added to the chat group “' . $groupName . '”.', 'chat_group');
        log_activity($conn, 'chat_group_created', $groupName, 'Created an internal group chat with ' . count($allIds) . ' members.');
        chat_json(['ok' => true, 'group_id' => $groupId]);
    } catch (Throwable $e) {
        $conn->rollback();
        chat_json(['ok' => false, 'error' => $e->getMessage()], 500);
    }
}

if ($action === 'conversation_action') {
    if (!chat_conversation_controls_ready($conn)) {
        chat_json(['ok' => false, 'error' => 'Conversation-control fields are unavailable. Ask MIS to run System Debugger and repair the database schema.'], 503);
    }

    $mode = (string)($_POST['mode'] ?? 'direct');
    $operation = trim((string)($_POST['operation'] ?? ''));
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    if (!chat_valid_mode($mode)) chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);

    $targetLabel = '';
    if ($mode === 'direct') {
        $other = find_active_chat_user($conn, $otherUserId);
        if (!$other || $otherUserId === $currentUserId) chat_json(['ok' => false, 'error' => 'The selected chat account is unavailable.'], 404);
        $targetLabel = chat_account_label($other);
    } elseif ($mode === 'channel') {
        if ($channel === '') chat_json(['ok' => false, 'error' => 'The selected channel is unavailable.'], 404);
        $targetLabel = chat_channel_label($channel);
    } else {
        $group = find_chat_group_for_user($conn, $groupId, $currentUserId);
        if (!$group) chat_json(['ok' => false, 'error' => 'The selected group is unavailable.'], 404);
        $targetLabel = (string)$group['group_name'];
    }

    $commonOperations = ['mute', 'unmute', 'mark_unread', 'delete_history'];
    if ($mode !== 'channel') {
        $commonOperations[] = 'archive';
        $commonOperations[] = 'unarchive';
    }
    $directOperations = ['restrict', 'unrestrict', 'block', 'unblock'];
    $allowedOperations = $mode === 'direct' ? array_merge($commonOperations, $directOperations) : $commonOperations;
    if (!in_array($operation, $allowedOperations, true)) {
        chat_json(['ok' => false, 'error' => 'This conversation option is unavailable.'], 422);
    }

    $key = chat_preference_key($mode, $currentUserId, $otherUserId, $channel, $groupId);
    $changes = [];
    if ($operation === 'archive') $changes['is_archived'] = 1;
    if ($operation === 'unarchive') $changes['is_archived'] = 0;
    if ($operation === 'mute') $changes['is_muted'] = 1;
    if ($operation === 'unmute') $changes['is_muted'] = 0;
    if ($operation === 'mark_unread') $changes['marked_unread'] = 1;
    if ($operation === 'restrict') {
        $changes['is_restricted'] = 1;
        $changes['is_blocked'] = 0;
        $changes['is_archived'] = 0;
        $changes['is_muted'] = 1;
        $changes['marked_unread'] = 0;
    }
    if ($operation === 'unrestrict') $changes['is_restricted'] = 0;
    if ($operation === 'block') {
        $changes['is_blocked'] = 1;
        $changes['is_restricted'] = 0;
        $changes['is_archived'] = 0;
        $changes['is_muted'] = 1;
        $changes['marked_unread'] = 0;
    }
    if ($operation === 'unblock') $changes['is_blocked'] = 0;

    if ($operation === 'delete_history') {
        $maxMessageId = 0;
        if ($mode === 'direct') {
            $maxStmt = $conn->prepare(
                "SELECT COALESCE(MAX(id),0) AS max_id
                 FROM chat_messages
                 WHERE (sender_id=? AND recipient_id=?) OR (sender_id=? AND recipient_id=?)"
            );
            if ($maxStmt) $maxStmt->bind_param('iiii', $currentUserId, $otherUserId, $otherUserId, $currentUserId);
        } elseif ($mode === 'channel') {
            $maxStmt = $conn->prepare("SELECT COALESCE(MAX(id),0) AS max_id FROM chat_channel_messages WHERE channel_name=?");
            if ($maxStmt) $maxStmt->bind_param('s', $channel);
        } else {
            $maxStmt = $conn->prepare("SELECT COALESCE(MAX(id),0) AS max_id FROM chat_group_messages WHERE group_id=?");
            if ($maxStmt) $maxStmt->bind_param('i', $groupId);
        }
        if (!$maxStmt) chat_json(['ok' => false, 'error' => 'Unable to clear the conversation history.'], 500);
        $maxStmt->execute();
        $maxMessageId = (int)($maxStmt->get_result()->fetch_assoc()['max_id'] ?? 0);
        $maxStmt->close();
        $changes['cleared_before_message_id'] = $maxMessageId;
        $changes['marked_unread'] = 0;
        if ($mode !== 'channel') $changes['is_archived'] = 1;
    }

    if (!chat_upsert_preference($conn, $currentUserId, $mode, $key, $changes)) {
        chat_json(['ok' => false, 'error' => 'Unable to save the conversation option.'], 500);
    }

    if (in_array($operation, ['restrict', 'block'], true)) {
        $clearTyping = $conn->prepare("DELETE FROM chat_typing_status WHERE conversation_type='direct' AND conversation_key=?");
        if ($clearTyping) {
            $clearTyping->bind_param('s', $key);
            $clearTyping->execute();
            $clearTyping->close();
        }
    }

    log_activity($conn, 'chat_conversation_' . $operation, $targetLabel, 'Changed a personal conversation preference.');
    chat_json(['ok' => true, 'preference' => chat_get_preference($conn, $currentUserId, $mode, $key)] + chat_response_unread($conn, $currentUserId));
}

if ($action === 'leave_group') {
    $groupId = (int)($_POST['group_id'] ?? 0);
    $group = find_chat_group_for_user($conn, $groupId, $currentUserId);
    if (!$group) chat_json(['ok' => false, 'error' => 'The selected group is unavailable.'], 404);

    $remainingMemberIds = [];
    $deleteGroup = false;
    $orphanedAttachments = [];
    $conn->begin_transaction();
    try {
        if ((int)$group['created_by'] === $currentUserId) {
            $replacementStmt = $conn->prepare(
                "SELECT user_id FROM chat_group_members
                 WHERE group_id=? AND user_id<>?
                 ORDER BY joined_at ASC, user_id ASC LIMIT 1"
            );
            if (!$replacementStmt) throw new RuntimeException('Unable to transfer group ownership.');
            $replacementStmt->bind_param('ii', $groupId, $currentUserId);
            $replacementStmt->execute();
            $replacementId = (int)($replacementStmt->get_result()->fetch_assoc()['user_id'] ?? 0);
            $replacementStmt->close();

            if ($replacementId > 0) {
                $ownerUpdate = $conn->prepare("UPDATE chat_groups SET created_by=? WHERE id=?");
                if (!$ownerUpdate) throw new RuntimeException('Unable to transfer group ownership.');
                $ownerUpdate->bind_param('ii', $replacementId, $groupId);
                $ownerUpdate->execute();
                $ownerUpdate->close();
            } else {
                $deleteGroup = true;
                $attachmentResult = $conn->query(
                    "SELECT attachment_stored_name FROM chat_group_messages
                     WHERE group_id=" . (int)$groupId . " AND attachment_stored_name IS NOT NULL"
                );
                if ($attachmentResult) {
                    while ($attachment = $attachmentResult->fetch_assoc()) {
                        $storedName = basename((string)($attachment['attachment_stored_name'] ?? ''));
                        if ($storedName !== '') $orphanedAttachments[] = $storedName;
                    }
                }
            }
        }

        if ($deleteGroup) {
            if (chat_conversation_controls_ready($conn)) {
                $deletePreferences = $conn->prepare("DELETE FROM chat_conversation_preferences WHERE conversation_type='group' AND conversation_key=?");
                if ($deletePreferences) {
                    $groupKey = (string)$groupId;
                    $deletePreferences->bind_param('s', $groupKey);
                    $deletePreferences->execute();
                    $deletePreferences->close();
                }
            }
            $deleteStmt = $conn->prepare("DELETE FROM chat_groups WHERE id=?");
            if (!$deleteStmt) throw new RuntimeException('Unable to remove the empty group.');
            $deleteStmt->bind_param('i', $groupId);
            $deleteStmt->execute();
            $deleteStmt->close();
        } else {
            $memberDelete = $conn->prepare("DELETE FROM chat_group_members WHERE group_id=? AND user_id=?");
            if (!$memberDelete) throw new RuntimeException('Unable to leave the group.');
            $memberDelete->bind_param('ii', $groupId, $currentUserId);
            $memberDelete->execute();
            if ($memberDelete->affected_rows !== 1) throw new RuntimeException('Your group membership could not be removed.');
            $memberDelete->close();

            $remainingStmt = $conn->prepare("SELECT user_id FROM chat_group_members WHERE group_id=?");
            if ($remainingStmt) {
                $remainingStmt->bind_param('i', $groupId);
                $remainingStmt->execute();
                $remainingResult = $remainingStmt->get_result();
                while ($remaining = $remainingResult->fetch_assoc()) $remainingMemberIds[] = (int)$remaining['user_id'];
                $remainingStmt->close();
            }

            if (chat_conversation_controls_ready($conn)) {
                $groupKey = (string)$groupId;
                $deletePreference = $conn->prepare("DELETE FROM chat_conversation_preferences WHERE user_id=? AND conversation_type='group' AND conversation_key=?");
                if ($deletePreference) {
                    $deletePreference->bind_param('is', $currentUserId, $groupKey);
                    $deletePreference->execute();
                    $deletePreference->close();
                }
            }
        }

        $typingDelete = $conn->prepare("DELETE FROM chat_typing_status WHERE user_id=? AND conversation_type='group' AND conversation_key=?");
        if ($typingDelete) {
            $groupKey = (string)$groupId;
            $typingDelete->bind_param('is', $currentUserId, $groupKey);
            $typingDelete->execute();
            $typingDelete->close();
        }
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        chat_json(['ok' => false, 'error' => $e->getMessage()], 500);
    }

    if ($deleteGroup) {
        foreach ($orphanedAttachments as $storedName) {
            $path = __DIR__ . '/uploads/chat/group/' . $storedName;
            if (is_file($path)) @unlink($path);
        }
    } else {
        foreach ($remainingMemberIds as $memberId) {
            if (!chat_notifications_muted($conn, $memberId, 'group', (string)$groupId)) {
                create_general_notification($conn, $memberId, current_username() . ' left the chat group “' . $group['group_name'] . '”.', 'chat_group');
            }
        }
    }

    log_activity($conn, 'chat_group_left', (string)$group['group_name'], $deleteGroup ? 'Left and removed an empty internal group chat.' : 'Left an internal group chat.');
    chat_json(['ok' => true, 'group_deleted' => $deleteGroup] + chat_response_unread($conn, $currentUserId));
}

if ($action === 'send') {
    $mode = (string)($_POST['mode'] ?? 'direct');
    $message = trim((string)($_POST['message'] ?? ''));
    $replyTo = (int)($_POST['reply_to_message_id'] ?? 0);
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    $file = $_FILES['attachment'] ?? null;
    $hasFile = is_array($file) && (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
    $ticketType = strtolower(trim((string)($_POST['ticket_type'] ?? '')));
    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    $ticketReference = null;
    if ($ticketType !== '' || $ticketId > 0) {
        if (!chat_ticket_links_ready($conn)) chat_json(['ok' => false, 'error' => 'Ticket links are not installed. Run the V26 migration.'], 503);
        $ticketReference = chat_resolve_ticket_reference($conn, $ticketType, $ticketId);
        if (!$ticketReference) chat_json(['ok' => false, 'error' => 'The selected ticket is unavailable or outside your access scope.'], 404);
    }

    if ($message === '' && !$hasFile && !$ticketReference) chat_json(['ok' => false, 'error' => 'Enter a message, attach a file, or insert a ticket.'], 422);
    if (chat_message_length($message) > 4000) chat_json(['ok' => false, 'error' => 'Messages may contain up to 4,000 characters.'], 422);
    if ($hasFile) {
        $errors = chat_validate_attachment($file);
        if ($errors) chat_json(['ok' => false, 'error' => implode(' ', $errors)], 422);
    }

    $recipient = null;
    $group = null;
    if ($mode === 'direct') {
        $recipient = find_active_chat_user($conn, $otherUserId);
        if (!$recipient || $otherUserId === $currentUserId) chat_json(['ok' => false, 'error' => 'The recipient is unavailable.'], 404);
        if (chat_direct_user_blocked($conn, $currentUserId, $otherUserId) || chat_direct_user_blocked($conn, $otherUserId, $currentUserId)) {
            chat_json(['ok' => false, 'error' => 'Direct messaging is unavailable because one account has blocked the other.'], 403);
        }
    } elseif ($mode === 'channel') {
        if ($channel === '') chat_json(['ok' => false, 'error' => 'The selected channel is unavailable.'], 404);
        if ($channel === 'announcements' && !chat_can_post_announcements()) chat_json(['ok' => false, 'error' => 'Only MIS/Admin Receiving can post announcements.'], 403);
    } elseif ($mode === 'group') {
        $group = find_chat_group_for_user($conn, $groupId, $currentUserId);
        if (!$group) chat_json(['ok' => false, 'error' => 'The selected group is unavailable.'], 404);
    } else chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);

    if ($replyTo > 0) {
        $replyRow = message_access_row($conn, $mode, $replyTo, $currentUserId, $otherUserId, $channel, $groupId);
        if (!$replyRow || !empty($replyRow['deleted_at'])) chat_json(['ok' => false, 'error' => 'The message you are replying to is no longer available.'], 422);
    }

    $stored = null; $original = null; $mime = null; $size = null;
    if ($hasFile) {
        $bucket = $mode === 'direct' ? 'direct' : ($mode === 'channel' ? 'channel' : 'group');
        $mime = chat_detect_mime((string)$file['tmp_name']);
        $stored = chat_store_attachment($file, $bucket);
        if (!$stored) chat_json(['ok' => false, 'error' => 'The attachment could not be stored.'], 500);
        $original = (string)$file['name'];
        $size = (int)$file['size'];
    }

    try {
        if ($mode === 'direct') {
            if ($ticketReference) {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_messages
                     (sender_id, recipient_id, message, reply_to_message_id, ticket_type, ticket_id, ticket_no, ticket_title, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the ticket-linked message.');
                $ticketTypeValue = (string)$ticketReference['type']; $ticketIdValue = (int)$ticketReference['id']; $ticketNoValue = (string)$ticketReference['ticket_no']; $ticketTitleValue = (string)$ticketReference['title'];
                $stmt->bind_param('iisisisssssi', $currentUserId, $otherUserId, $message, $replyTo, $ticketTypeValue, $ticketIdValue, $ticketNoValue, $ticketTitleValue, $original, $stored, $mime, $size);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_messages
                     (sender_id, recipient_id, message, reply_to_message_id, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the message.');
                $stmt->bind_param('iisisssi', $currentUserId, $otherUserId, $message, $replyTo, $original, $stored, $mime, $size);
            }
            $stmt->execute();
            $messageId = (int)$stmt->insert_id;
            $stmt->close();
            $directKey = chat_direct_preference_key($currentUserId, $otherUserId);
            $recipientPreference = chat_get_preference($conn, $otherUserId, 'direct', $directKey);
            if ((int)$recipientPreference['is_restricted'] === 0 && (int)$recipientPreference['is_blocked'] === 0) {
                chat_upsert_preference($conn, $otherUserId, 'direct', $directKey, ['is_archived' => 0]);
            }
            if (!chat_notifications_muted($conn, $otherUserId, 'direct', $directKey)) {
                create_general_notification($conn, $otherUserId, 'New chat message from ' . current_username() . '.', 'chat_message');
            }
            log_activity($conn, 'chat_message_sent', chat_account_email_display($recipient), 'Sent an internal chat message. Message content is not copied into the activity log.');
        } elseif ($mode === 'channel') {
            if ($ticketReference) {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_channel_messages
                     (channel_name, sender_id, message, reply_to_message_id, ticket_type, ticket_id, ticket_no, ticket_title, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the ticket-linked channel message.');
                $ticketTypeValue = (string)$ticketReference['type']; $ticketIdValue = (int)$ticketReference['id']; $ticketNoValue = (string)$ticketReference['ticket_no']; $ticketTitleValue = (string)$ticketReference['title'];
                $stmt->bind_param('sisisisssssi', $channel, $currentUserId, $message, $replyTo, $ticketTypeValue, $ticketIdValue, $ticketNoValue, $ticketTitleValue, $original, $stored, $mime, $size);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_channel_messages
                     (channel_name, sender_id, message, reply_to_message_id, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the channel message.');
                $stmt->bind_param('sisisssi', $channel, $currentUserId, $message, $replyTo, $original, $stored, $mime, $size);
            }
            $stmt->execute();
            $messageId = (int)$stmt->insert_id;
            $stmt->close();
            mark_channel_read($conn, $currentUserId, $channel);

            // Public Chat and Announcements are system-wide channels. Every
            // active ArgentSphere account receives an in-app alert containing
            // a short preview, even when the recipient is working elsewhere.
            $channelPreview = trim($message);
            if ($channelPreview === '' && $hasFile) {
                $channelPreview = 'Shared an attachment: ' . ($original !== '' ? $original : 'file');
            }
            if ($channelPreview === '') {
                $channelPreview = 'Posted a new message.';
            }
            if (function_exists('mb_strimwidth')) {
                $channelPreview = mb_strimwidth($channelPreview, 0, 180, '…', 'UTF-8');
            } elseif (strlen($channelPreview) > 180) {
                $channelPreview = substr($channelPreview, 0, 177) . '...';
            }

            if ($channel === 'announcements') {
                notify_all_active_users_general(
                    $conn,
                    $currentUserId,
                    'Announcement — ' . current_username() . ': ' . $channelPreview,
                    'chat_announcement'
                );
            } elseif ($channel === 'public') {
                notify_all_active_users_general(
                    $conn,
                    $currentUserId,
                    'Public Chat — ' . current_username() . ': ' . $channelPreview,
                    'public_chat'
                );
            }
            log_activity($conn, 'channel_message_sent', chat_channel_label($channel), 'Posted an internal channel message. Message content is not copied into the activity log.');
        } else {
            if ($ticketReference) {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_group_messages
                     (group_id, sender_id, message, reply_to_message_id, ticket_type, ticket_id, ticket_no, ticket_title, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the ticket-linked group message.');
                $ticketTypeValue = (string)$ticketReference['type']; $ticketIdValue = (int)$ticketReference['id']; $ticketNoValue = (string)$ticketReference['ticket_no']; $ticketTitleValue = (string)$ticketReference['title'];
                $stmt->bind_param('iisisisssssi', $groupId, $currentUserId, $message, $replyTo, $ticketTypeValue, $ticketIdValue, $ticketNoValue, $ticketTitleValue, $original, $stored, $mime, $size);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO chat_group_messages
                     (group_id, sender_id, message, reply_to_message_id, attachment_original_name, attachment_stored_name, attachment_mime, attachment_size)
                     VALUES (?, ?, ?, NULLIF(?,0), ?, ?, ?, ?)"
                );
                if (!$stmt) throw new RuntimeException('Unable to save the group message.');
                $stmt->bind_param('iisisssi', $groupId, $currentUserId, $message, $replyTo, $original, $stored, $mime, $size);
            }
            $stmt->execute();
            $messageId = (int)$stmt->insert_id;
            $stmt->close();
            mark_group_read($conn, $currentUserId, $groupId);
            $members = $conn->prepare("SELECT user_id FROM chat_group_members WHERE group_id=? AND user_id<>?");
            if ($members) {
                $members->bind_param('ii', $groupId, $currentUserId);
                $members->execute();
                $memberResult = $members->get_result();
                while ($member = $memberResult->fetch_assoc()) {
                    $memberId = (int)$member['user_id'];
                    $groupKey = (string)$groupId;
                    chat_upsert_preference($conn, $memberId, 'group', $groupKey, ['is_archived' => 0]);
                    if (!chat_notifications_muted($conn, $memberId, 'group', $groupKey)) {
                        create_general_notification($conn, $memberId, 'New message in “' . $group['group_name'] . '”.', 'chat_group_message');
                    }
                }
                $members->close();
            }
            log_activity($conn, 'group_message_sent', (string)$group['group_name'], 'Posted an internal group message. Message content is not copied into the activity log.');
        }

        $key = conversation_key($mode, $currentUserId, $otherUserId, $channel, $groupId);
        $clearTyping = $conn->prepare("DELETE FROM chat_typing_status WHERE user_id=? AND conversation_type=? AND conversation_key=?");
        if ($clearTyping) {
            $clearTyping->bind_param('iss', $currentUserId, $mode, $key);
            $clearTyping->execute();
            $clearTyping->close();
        }
        chat_json(['ok' => true, 'message_id' => $messageId] + chat_response_unread($conn, $currentUserId));
    } catch (Throwable $e) {
        if ($stored) {
            $bucket = $mode === 'direct' ? 'direct' : ($mode === 'channel' ? 'channel' : 'group');
            $path = __DIR__ . '/uploads/chat/' . $bucket . '/' . basename($stored);
            if (is_file($path)) @unlink($path);
        }
        chat_json(['ok' => false, 'error' => $e->getMessage()], 500);
    }
}

if ($action === 'edit') {
    $mode = (string)($_POST['mode'] ?? 'direct');
    if (!chat_valid_mode($mode)) chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);
    $messageId = (int)($_POST['message_id'] ?? 0);
    $message = trim((string)($_POST['message'] ?? ''));
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    if ($message === '' || chat_message_length($message) > 4000) chat_json(['ok' => false, 'error' => 'Enter a message up to 4,000 characters.'], 422);
    $row = message_access_row($conn, $mode, $messageId, $currentUserId, $otherUserId, $channel, $groupId);
    if (!$row || (int)$row['sender_id'] !== $currentUserId || !empty($row['deleted_at'])) chat_json(['ok' => false, 'error' => 'You can edit only your own available message.'], 403);

    $table = $mode === 'direct' ? 'chat_messages' : ($mode === 'channel' ? 'chat_channel_messages' : 'chat_group_messages');
    $stmt = $conn->prepare("UPDATE `$table` SET message=?, edited_at=NOW() WHERE id=? AND sender_id=? AND deleted_at IS NULL");
    if (!$stmt) chat_json(['ok' => false, 'error' => 'Unable to edit the message.'], 500);
    $stmt->bind_param('sii', $message, $messageId, $currentUserId);
    $stmt->execute();
    $stmt->close();
    log_activity($conn, 'chat_message_edited', (string)$messageId, 'Edited an internal chat message.');
    chat_json(['ok' => true]);
}

if ($action === 'unsend') {
    $mode = (string)($_POST['mode'] ?? 'direct');
    if (!chat_valid_mode($mode)) chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);
    $messageId = (int)($_POST['message_id'] ?? 0);
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    $row = message_access_row($conn, $mode, $messageId, $currentUserId, $otherUserId, $channel, $groupId);
    if (!$row || (int)$row['sender_id'] !== $currentUserId || !empty($row['deleted_at'])) chat_json(['ok' => false, 'error' => 'You can unsend only your own available message.'], 403);
    $table = $mode === 'direct' ? 'chat_messages' : ($mode === 'channel' ? 'chat_channel_messages' : 'chat_group_messages');
    $stmt = $conn->prepare(
        "UPDATE `$table` SET message='', attachment_original_name=NULL, attachment_stored_name=NULL,
         attachment_mime=NULL, attachment_size=NULL, deleted_at=NOW(), deleted_by=?
         WHERE id=? AND sender_id=? AND deleted_at IS NULL"
    );
    if (!$stmt) chat_json(['ok' => false, 'error' => 'Unable to unsend the message.'], 500);
    $stmt->bind_param('iii', $currentUserId, $messageId, $currentUserId);
    $stmt->execute();
    $unsent = $stmt->affected_rows === 1;
    $stmt->close();
    if ($unsent && !empty($row['attachment_stored_name'])) {
        $bucket = $mode === 'direct' ? 'direct' : ($mode === 'channel' ? 'channel' : 'group');
        $attachmentPath = __DIR__ . '/uploads/chat/' . $bucket . '/' . basename((string)$row['attachment_stored_name']);
        if (is_file($attachmentPath)) @unlink($attachmentPath);
    }
    $reaction = $conn->prepare("DELETE FROM chat_message_reactions WHERE source_type=? AND message_id=?");
    if ($reaction) {
        $reaction->bind_param('si', $mode, $messageId);
        $reaction->execute();
        $reaction->close();
    }
    log_activity($conn, 'chat_message_unsent', (string)$messageId, 'Unsent an internal chat message.');
    chat_json(['ok' => true]);
}

if ($action === 'react') {
    $mode = (string)($_POST['mode'] ?? 'direct');
    if (!chat_valid_mode($mode)) chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);
    $messageId = (int)($_POST['message_id'] ?? 0);
    $reactionKey = trim((string)($_POST['reaction'] ?? ''));
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    if (!isset(chat_allowed_reactions()[$reactionKey])) chat_json(['ok' => false, 'error' => 'Select a supported reaction.'], 422);
    $row = message_access_row($conn, $mode, $messageId, $currentUserId, $otherUserId, $channel, $groupId);
    if (!$row || !empty($row['deleted_at'])) chat_json(['ok' => false, 'error' => 'This message is unavailable.'], 404);

    $check = $conn->prepare("SELECT reaction FROM chat_message_reactions WHERE source_type=? AND message_id=? AND user_id=? LIMIT 1");
    $existing = null;
    if ($check) {
        $check->bind_param('sii', $mode, $messageId, $currentUserId);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc()['reaction'] ?? null;
        $check->close();
    }
    if ($existing === $reactionKey) {
        $delete = $conn->prepare("DELETE FROM chat_message_reactions WHERE source_type=? AND message_id=? AND user_id=?");
        $delete->bind_param('sii', $mode, $messageId, $currentUserId);
        $delete->execute();
        $delete->close();
    } else {
        $upsert = $conn->prepare(
            "INSERT INTO chat_message_reactions (source_type, message_id, user_id, reaction)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE reaction=VALUES(reaction), updated_at=NOW()"
        );
        $upsert->bind_param('siis', $mode, $messageId, $currentUserId, $reactionKey);
        $upsert->execute();
        $upsert->close();
    }
    chat_json(['ok' => true]);
}

if ($action === 'typing') {
    $mode = (string)($_POST['mode'] ?? 'direct');
    $otherUserId = (int)($_POST['recipient_id'] ?? 0);
    $channel = normalize_chat_channel((string)($_POST['channel'] ?? ''));
    $groupId = (int)($_POST['group_id'] ?? 0);
    $isTyping = (int)($_POST['is_typing'] ?? 0) === 1;
    if ($mode === 'direct') {
        $other = find_active_chat_user($conn, $otherUserId);
        if (!$other || $otherUserId === $currentUserId) chat_json(['ok' => false, 'error' => 'The selected chat account is unavailable.'], 404);
        if (chat_direct_user_blocked($conn, $currentUserId, $otherUserId) || chat_direct_user_blocked($conn, $otherUserId, $currentUserId)) {
            chat_json(['ok' => false, 'error' => 'Typing status is unavailable for this conversation.'], 403);
        }
    } elseif ($mode === 'channel') {
        if ($channel === '') chat_json(['ok' => false, 'error' => 'The selected channel is unavailable.'], 404);
    } elseif ($mode === 'group') {
        if (!find_chat_group_for_user($conn, $groupId, $currentUserId)) chat_json(['ok' => false, 'error' => 'The selected group is unavailable.'], 404);
    } else chat_json(['ok' => false, 'error' => 'Unknown conversation type.'], 400);

    $key = conversation_key($mode, $currentUserId, $otherUserId, $channel, $groupId);
    if ($isTyping) {
        $stmt = $conn->prepare(
            "INSERT INTO chat_typing_status (user_id, conversation_type, conversation_key, updated_at)
             VALUES (?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE updated_at=NOW()"
        );
        $stmt->bind_param('iss', $currentUserId, $mode, $key);
    } else {
        $stmt = $conn->prepare("DELETE FROM chat_typing_status WHERE user_id=? AND conversation_type=? AND conversation_key=?");
        $stmt->bind_param('iss', $currentUserId, $mode, $key);
    }
    $stmt->execute();
    $stmt->close();
    chat_json(['ok' => true]);
}

chat_json(['ok' => false, 'error' => 'Unknown chat request.'], 404);
?>
