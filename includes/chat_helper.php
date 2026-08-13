<?php
/* =====================================================================
   FILE: includes/chat_helper.php
   PURPOSE: Shared helpers for direct chat, public chat, announcements,
            group chats, unread counters, nicknames, emails, and avatars.
===================================================================== */

require_once __DIR__ . '/auth.php';

function chat_table_exists(mysqli $conn, string $table): bool {
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }

    $safe = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '$safe'");
    $cache[$table] = $result && $result->num_rows > 0;
    return $cache[$table];
}

function chat_messages_table_exists(mysqli $conn): bool {
    return chat_table_exists($conn, 'chat_messages');
}

function chat_channels_ready(mysqli $conn): bool {
    return chat_table_exists($conn, 'chat_channel_messages')
        && chat_table_exists($conn, 'chat_channel_reads');
}

function chat_groups_ready(mysqli $conn): bool {
    return chat_table_exists($conn, 'chat_groups')
        && chat_table_exists($conn, 'chat_group_members')
        && chat_table_exists($conn, 'chat_group_messages');
}

function chat_column_exists(mysqli $conn, string $table, string $column): bool {
    static $cache = [];
    $key = $table . '.' . $column;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $safeTable = str_replace('`', '', $table);
    $safeColumn = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `$safeTable` LIKE '$safeColumn'");
    $cache[$key] = $result && $result->num_rows > 0;
    return $cache[$key];
}

function get_direct_unread_chat_count(mysqli $conn, int $userId): int {
    if ($userId <= 0 || !chat_messages_table_exists($conn)) {
        return 0;
    }

    $deletedFilter = chat_column_exists($conn, 'chat_messages', 'deleted_at') ? " AND messages.deleted_at IS NULL" : "";
    if (chat_conversation_controls_ready($conn)) {
        $stmt = $conn->prepare(
            "SELECT COUNT(messages.id) + COALESCE((
                 SELECT SUM(marked_unread)
                 FROM chat_conversation_preferences
                 WHERE user_id = ? AND conversation_type = 'direct'
             ), 0) AS total
             FROM chat_messages messages
             LEFT JOIN chat_conversation_preferences preference
               ON preference.user_id = ?
              AND preference.conversation_type = 'direct'
              AND preference.conversation_key = CONCAT(LEAST(messages.sender_id, messages.recipient_id), ':', GREATEST(messages.sender_id, messages.recipient_id))
             WHERE messages.recipient_id = ?
               AND messages.is_read = 0
               AND messages.id > COALESCE(preference.cleared_before_message_id, 0){$deletedFilter}"
        );
        if (!$stmt) return 0;
        $stmt->bind_param('iii', $userId, $userId, $userId);
    } else {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS total
             FROM chat_messages messages
             WHERE messages.recipient_id = ? AND messages.is_read = 0{$deletedFilter}"
        );
        if (!$stmt) return 0;
        $stmt->bind_param('i', $userId);
    }

    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($row['total'] ?? 0);
}

function get_channel_unread_counts(mysqli $conn, int $userId): array {
    $counts = ['public' => 0, 'announcements' => 0];
    if ($userId <= 0 || !chat_channels_ready($conn)) {
        return $counts;
    }

    foreach (array_keys($counts) as $channel) {
        $deletedFilter = chat_column_exists($conn, 'chat_channel_messages', 'deleted_at') ? " AND messages.deleted_at IS NULL" : "";
        if (chat_conversation_controls_ready($conn)) {
            $stmt = $conn->prepare(
                "SELECT COUNT(messages.id) + COALESCE(MAX(preference.marked_unread), 0) AS total
                 FROM chat_channel_messages messages
                 LEFT JOIN chat_channel_reads reads
                   ON reads.user_id = ? AND reads.channel_name = ?
                 LEFT JOIN chat_conversation_preferences preference
                   ON preference.user_id = ?
                  AND preference.conversation_type = 'channel'
                  AND preference.conversation_key = ?
                 WHERE messages.channel_name = ?
                   AND messages.sender_id <> ?
                   AND messages.id > GREATEST(COALESCE(reads.last_read_message_id, 0), COALESCE(preference.cleared_before_message_id, 0)){$deletedFilter}"
            );
            if (!$stmt) continue;
            $stmt->bind_param('isissi', $userId, $channel, $userId, $channel, $channel, $userId);
        } else {
            $stmt = $conn->prepare(
                "SELECT COUNT(*) AS total
                 FROM chat_channel_messages messages
                 LEFT JOIN chat_channel_reads reads
                   ON reads.user_id = ? AND reads.channel_name = ?
                 WHERE messages.channel_name = ?
                   AND messages.sender_id <> ?
                   AND messages.id > COALESCE(reads.last_read_message_id, 0){$deletedFilter}"
            );
            if (!$stmt) continue;
            $stmt->bind_param('issi', $userId, $channel, $channel, $userId);
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $counts[$channel] = (int)($row['total'] ?? 0);
    }

    return $counts;
}

function get_group_unread_counts(mysqli $conn, int $userId): array {
    $counts = [];
    if ($userId <= 0 || !chat_groups_ready($conn)) {
        return $counts;
    }

    $deletedJoin = chat_column_exists($conn, 'chat_group_messages', 'deleted_at') ? " AND messages.deleted_at IS NULL" : "";
    if (chat_conversation_controls_ready($conn)) {
        $stmt = $conn->prepare(
            "SELECT membership.group_id,
                    COUNT(messages.id) + COALESCE(MAX(preference.marked_unread), 0) AS total
             FROM chat_group_members membership
             LEFT JOIN chat_conversation_preferences preference
               ON preference.user_id = ?
              AND preference.conversation_type = 'group'
              AND preference.conversation_key = CAST(membership.group_id AS CHAR)
             LEFT JOIN chat_group_messages messages
               ON messages.group_id = membership.group_id
              AND messages.sender_id <> ?
              AND messages.id > GREATEST(membership.last_read_message_id, COALESCE(preference.cleared_before_message_id, 0)){$deletedJoin}
             WHERE membership.user_id = ?
             GROUP BY membership.group_id"
        );
        if (!$stmt) return $counts;
        $stmt->bind_param('iii', $userId, $userId, $userId);
    } else {
        $stmt = $conn->prepare(
            "SELECT membership.group_id, COUNT(messages.id) AS total
             FROM chat_group_members membership
             LEFT JOIN chat_group_messages messages
               ON messages.group_id = membership.group_id
              AND messages.sender_id <> ?
              AND messages.id > membership.last_read_message_id{$deletedJoin}
             WHERE membership.user_id = ?
             GROUP BY membership.group_id"
        );
        if (!$stmt) return $counts;
        $stmt->bind_param('ii', $userId, $userId);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $counts[(string)(int)$row['group_id']] = (int)$row['total'];
    }
    $stmt->close();
    return $counts;
}

function get_unread_chat_count(mysqli $conn, int $userId): int {
    $total = get_direct_unread_chat_count($conn, $userId);
    foreach (get_channel_unread_counts($conn, $userId) as $count) {
        $total += (int)$count;
    }
    foreach (get_group_unread_counts($conn, $userId) as $count) {
        $total += (int)$count;
    }
    return $total;
}

function chat_account_label(array $user): string {
    $nickname = trim((string)($user['chat_nickname'] ?? ''));
    $fullName = trim((string)($user['full_name'] ?? ''));
    $username = trim((string)($user['username'] ?? ''));

    if ($nickname !== '') {
        return $nickname;
    }
    return $fullName !== '' ? $fullName : $username;
}

function chat_account_real_name(array $user): string {
    $fullName = trim((string)($user['full_name'] ?? ''));
    $username = trim((string)($user['username'] ?? ''));
    return $fullName !== '' ? $fullName : $username;
}

function chat_account_email_display(array $user): string {
    $email = trim((string)($user['email'] ?? ''));
    if ($email !== '') {
        return '@' . $email;
    }

    $username = trim((string)($user['username'] ?? ''));
    return $username !== '' ? '@' . $username : '@unknown';
}

function chat_account_context(array $user): string {
    $role = (string)($user['role'] ?? '');
    if ($role === 'staff') {
        return trim((string)($user['branch'] ?? '')) ?: 'Branch';
    }
    if ($role === 'department') {
        return trim((string)($user['department'] ?? '')) ?: 'Department';
    }
    return 'System Admin';
}

function chat_profile_picture_url(array $user, string $basePath = ''): string {
    if (empty($user['profile_picture'])) {
        return '';
    }

    // Message rows contain their own message ID in `id`, so sender_id must
    // take priority. This prevents message avatars from requesting the wrong
    // user's picture and displaying broken alternative text.
    $userId = (int)($user['user_id'] ?? $user['sender_id'] ?? $user['id'] ?? 0);
    if ($userId <= 0) {
        return '';
    }

    return $basePath . 'profile_picture.php?id=' . $userId
        . '&v=' . rawurlencode((string)$user['profile_picture']);
}

function chat_can_post_announcements(): bool {
    if (is_admin()) {
        return true;
    }
    return is_department() && strtolower(trim((string)current_department())) === 'admin';
}

function chat_channel_label(string $channel): string {
    return $channel === 'announcements' ? 'Announcements' : 'Public Chat';
}

function chat_user_is_group_member(mysqli $conn, int $groupId, int $userId): bool {
    if ($groupId <= 0 || $userId <= 0 || !chat_groups_ready($conn)) {
        return false;
    }

    $stmt = $conn->prepare(
        "SELECT 1 FROM chat_group_members WHERE group_id = ? AND user_id = ? LIMIT 1"
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('ii', $groupId, $userId);
    $stmt->execute();
    $exists = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();
    return $exists;
}
function chat_messenger_ready(mysqli $conn): bool {
    return chat_messages_table_exists($conn)
        && chat_channels_ready($conn)
        && chat_groups_ready($conn)
        && chat_table_exists($conn, 'chat_message_reactions')
        && chat_table_exists($conn, 'chat_typing_status')
        && chat_column_exists($conn, 'users', 'chat_nickname')
        && chat_column_exists($conn, 'users', 'profile_picture')
        && chat_column_exists($conn, 'users', 'last_chat_activity_at')
        && chat_column_exists($conn, 'chat_messages', 'edited_at')
        && chat_column_exists($conn, 'chat_messages', 'reply_to_message_id')
        && chat_column_exists($conn, 'chat_messages', 'deleted_at')
        && chat_column_exists($conn, 'chat_messages', 'deleted_by')
        && chat_column_exists($conn, 'chat_channel_messages', 'edited_at')
        && chat_column_exists($conn, 'chat_channel_messages', 'reply_to_message_id')
        && chat_column_exists($conn, 'chat_channel_messages', 'deleted_at')
        && chat_column_exists($conn, 'chat_channel_messages', 'deleted_by')
        && chat_column_exists($conn, 'chat_group_messages', 'edited_at')
        && chat_column_exists($conn, 'chat_group_messages', 'reply_to_message_id')
        && chat_column_exists($conn, 'chat_group_messages', 'deleted_at')
        && chat_column_exists($conn, 'chat_group_messages', 'deleted_by');
}

function chat_allowed_reactions(): array {
    return [
        'like' => '👍',
        'heart' => '❤️',
        'laugh' => '😂',
        'wow' => '😮',
        'sad' => '😢',
        'angry' => '😡',
    ];
}

function chat_user_is_online(?string $lastActivityAt): bool {
    if (!$lastActivityAt) return false;
    $timestamp = strtotime($lastActivityAt);
    return $timestamp !== false && $timestamp >= (time() - 120);
}

function chat_last_active_label(?string $lastActivityAt): string {
    if (!$lastActivityAt) return 'Offline';
    if (chat_user_is_online($lastActivityAt)) return 'Active now';
    $timestamp = strtotime($lastActivityAt);
    if ($timestamp === false) return 'Offline';
    $seconds = max(0, time() - $timestamp);
    if ($seconds < 3600) return 'Active ' . max(1, (int)floor($seconds / 60)) . 'm ago';
    if ($seconds < 86400) return 'Active ' . (int)floor($seconds / 3600) . 'h ago';
    if ($seconds < 604800) return 'Active ' . (int)floor($seconds / 86400) . 'd ago';
    return 'Offline';
}


function chat_conversation_controls_ready(mysqli $conn): bool {
    return chat_table_exists($conn, 'chat_conversation_preferences');
}

function chat_direct_preference_key(int $leftUserId, int $rightUserId): string {
    return min($leftUserId, $rightUserId) . ':' . max($leftUserId, $rightUserId);
}

function chat_preference_key(string $mode, int $currentUserId, int $otherUserId = 0, string $channel = '', int $groupId = 0): string {
    if ($mode === 'direct') {
        return chat_direct_preference_key($currentUserId, $otherUserId);
    }
    if ($mode === 'channel') {
        return $channel;
    }
    return (string)$groupId;
}

function chat_default_preference(): array {
    return [
        'is_archived' => 0,
        'is_muted' => 0,
        'is_restricted' => 0,
        'is_blocked' => 0,
        'marked_unread' => 0,
        'cleared_before_message_id' => 0,
    ];
}

function chat_get_preference(mysqli $conn, int $userId, string $mode, string $key): array {
    $defaults = chat_default_preference();
    if ($userId <= 0 || !in_array($mode, ['direct', 'channel', 'group'], true) || $key === '' || !chat_conversation_controls_ready($conn)) {
        return $defaults;
    }

    $stmt = $conn->prepare(
        "SELECT is_archived, is_muted, is_restricted, is_blocked, marked_unread, cleared_before_message_id
         FROM chat_conversation_preferences
         WHERE user_id = ? AND conversation_type = ? AND conversation_key = ?
         LIMIT 1"
    );
    if (!$stmt) {
        return $defaults;
    }
    $stmt->bind_param('iss', $userId, $mode, $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        return $defaults;
    }
    foreach ($defaults as $name => $value) {
        $defaults[$name] = (int)($row[$name] ?? $value);
    }
    return $defaults;
}

function chat_upsert_preference(mysqli $conn, int $userId, string $mode, string $key, array $changes): bool {
    if ($userId <= 0 || !in_array($mode, ['direct', 'channel', 'group'], true) || $key === '' || !chat_conversation_controls_ready($conn)) {
        return false;
    }
    $allowed = array_keys(chat_default_preference());
    $filtered = [];
    foreach ($changes as $column => $value) {
        if (in_array($column, $allowed, true)) {
            $filtered[$column] = max(0, (int)$value);
        }
    }
    if (!$filtered) {
        return false;
    }

    $existing = chat_get_preference($conn, $userId, $mode, $key);
    $values = array_merge($existing, $filtered);
    $stmt = $conn->prepare(
        "INSERT INTO chat_conversation_preferences
         (user_id, conversation_type, conversation_key, is_archived, is_muted, is_restricted, is_blocked, marked_unread, cleared_before_message_id)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
           is_archived = VALUES(is_archived),
           is_muted = VALUES(is_muted),
           is_restricted = VALUES(is_restricted),
           is_blocked = VALUES(is_blocked),
           marked_unread = VALUES(marked_unread),
           cleared_before_message_id = VALUES(cleared_before_message_id),
           updated_at = CURRENT_TIMESTAMP"
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param(
        'issiiiiii',
        $userId,
        $mode,
        $key,
        $values['is_archived'],
        $values['is_muted'],
        $values['is_restricted'],
        $values['is_blocked'],
        $values['marked_unread'],
        $values['cleared_before_message_id']
    );
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function chat_notifications_muted(mysqli $conn, int $userId, string $mode, string $key): bool {
    $preference = chat_get_preference($conn, $userId, $mode, $key);
    return (int)$preference['is_muted'] === 1
        || (int)$preference['is_restricted'] === 1
        || (int)$preference['is_blocked'] === 1;
}

function chat_direct_user_blocked(mysqli $conn, int $ownerUserId, int $otherUserId): bool {
    $key = chat_direct_preference_key($ownerUserId, $otherUserId);
    $preference = chat_get_preference($conn, $ownerUserId, 'direct', $key);
    return (int)$preference['is_blocked'] === 1;
}


/* ArgentSphere V26 structured ticket links. */
function chat_ticket_links_ready(mysqli $conn): bool {
    foreach (['chat_messages','chat_channel_messages','chat_group_messages'] as $table) {
        foreach (['ticket_type','ticket_id','ticket_no','ticket_title'] as $column) {
            if (!chat_column_exists($conn, $table, $column)) return false;
        }
    }
    return true;
}

function chat_ticket_url(string $type, int $id): string {
    if ($type === 'delivery') return 'ticket_details.php?id=' . $id;
    if ($type === 'request' || $type === 'service') return 'work_ticket_details.php?id=' . $id;
    return '';
}
?>
