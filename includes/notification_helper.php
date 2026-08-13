<?php
/* =====================================================================
   FILE: includes/notification_helper.php
   PURPOSE: In-app notifications, MIS full-access copies, and optional
            email delivery through the server's PHP mail configuration.
===================================================================== */

require_once __DIR__ . '/email_notification_helper.php';

function notifications_table_exists(mysqli $conn): bool {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }
    $result = $conn->query("SHOW TABLES LIKE 'notifications'");
    $exists = $result && $result->num_rows > 0;
    return $exists;
}

function notification_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    if (array_key_exists($column, $cache)) {
        return $cache[$column];
    }
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM notifications LIKE '{$escaped}'");
    $cache[$column] = $result && $result->num_rows > 0;
    return $cache[$column];
}

function notification_user_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    if (array_key_exists($column, $cache)) {
        return $cache[$column];
    }
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM users LIKE '{$escaped}'");
    $cache[$column] = $result && $result->num_rows > 0;
    return $cache[$column];
}

function notification_user_is_full_admin(mysqli $conn, int $userId): bool {
    if ($userId <= 0) {
        return false;
    }
    $fields = notification_user_column_exists($conn, 'access_level')
        ? 'role, access_level'
        : "role, 'full' AS access_level";
    $stmt = $conn->prepare("SELECT {$fields} FROM users WHERE id = ? LIMIT 1");
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row && ($row['role'] ?? '') === 'admin'
        && strtolower((string)($row['access_level'] ?? 'full')) === 'full';
}

function notification_insert_record(
    mysqli $conn,
    int $userId,
    ?int $ticketId,
    ?int $relatedUserId,
    string $message,
    string $type
): int {
    if ($userId <= 0 || !notifications_table_exists($conn)) {
        return 0;
    }

    $ticketSql = $ticketId === null ? 'ticket_id IS NULL' : 'ticket_id = ?';
    $checkSql = "SELECT id FROM notifications
                 WHERE user_id = ? AND {$ticketSql} AND type = ? AND message = ?
                   AND created_at >= (NOW() - INTERVAL 2 MINUTE)
                 LIMIT 1";
    $check = $conn->prepare($checkSql);
    if ($check) {
        if ($ticketId === null) {
            $check->bind_param('iss', $userId, $type, $message);
        } else {
            $check->bind_param('iiss', $userId, $ticketId, $type, $message);
        }
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();
        $check->close();
        if ($existing) {
            return (int)$existing['id'];
        }
    }

    if (notification_column_exists($conn, 'related_user_id')) {
        $stmt = $conn->prepare(
            'INSERT INTO notifications (user_id, ticket_id, related_user_id, type, message)
             VALUES (?, ?, ?, ?, ?)'
        );
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param('iiiss', $userId, $ticketId, $relatedUserId, $type, $message);
    } else {
        $stmt = $conn->prepare(
            'INSERT INTO notifications (user_id, ticket_id, type, message)
             VALUES (?, ?, ?, ?)'
        );
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param('iiss', $userId, $ticketId, $type, $message);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return 0;
    }
    $notificationId = (int)$stmt->insert_id;
    $stmt->close();

    // Public Chat and Announcement alerts are internal system notices.
    // Do not create an email storm when a message is broadcast to every
    // ArgentSphere account; users receive the persistent bubble and popup.
    if (!in_array($type, ['public_chat', 'chat_announcement'], true)
        && !str_starts_with($type, 'feed_')) {
        argent_queue_email_for_user($conn, $userId, $message, $type, $notificationId);
    }
    return $notificationId;
}

function notification_mirror_to_full_mis(
    mysqli $conn,
    int $originalRecipientId,
    ?int $ticketId,
    ?int $relatedUserId,
    string $message,
    string $type
): void {
    if (!notifications_table_exists($conn)) {
        return;
    }
    // Private/group Chat membership notifications remain participant-only.
    // Full MIS receives all operational and security notifications, not private conversation access.
    if (strpos($type, 'chat_group_') === 0 || $type === 'direct_chat') {
        return;
    }

    $accessCondition = notification_user_column_exists($conn, 'access_level')
        ? "AND access_level = 'full'"
        : '';
    $stmt = $conn->prepare(
        "SELECT id FROM users
         WHERE role = 'admin' AND account_status = 'active' {$accessCondition} AND id <> ?"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('i', $originalRecipientId);
    $stmt->execute();
    $admins = $stmt->get_result();
    while ($admin = $admins->fetch_assoc()) {
        notification_insert_record(
            $conn,
            (int)$admin['id'],
            $ticketId,
            $relatedUserId,
            $message,
            $type
        );
    }
    $stmt->close();
}

function create_user_notification(
    mysqli $conn,
    int $userId,
    int $ticketId,
    string $message,
    string $type = 'ticket_update'
): void {
    $notificationId = notification_insert_record($conn, $userId, $ticketId, null, $message, $type);
    if ($notificationId > 0) {
        notification_mirror_to_full_mis($conn, $userId, $ticketId, null, $message, $type);
    }
}

function notify_branch_users(mysqli $conn, string $branch, int $ticketId, string $message): void {
    if (!notifications_table_exists($conn)) {
        return;
    }
    $stmt = $conn->prepare(
        "SELECT id FROM users
         WHERE role = 'staff' AND account_status = 'active' AND LOWER(branch) = LOWER(?)"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('s', $branch);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($user = $result->fetch_assoc()) {
        create_user_notification($conn, (int)$user['id'], $ticketId, $message);
    }
    $stmt->close();
}

function notify_department_users(mysqli $conn, string $department, int $ticketId, string $message): void {
    if (!notifications_table_exists($conn)) {
        return;
    }
    $stmt = $conn->prepare(
        "SELECT id FROM users
         WHERE role = 'department' AND account_status = 'active' AND LOWER(department) = LOWER(?)"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('s', $department);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($user = $result->fetch_assoc()) {
        create_user_notification($conn, (int)$user['id'], $ticketId, $message);
    }
    $stmt->close();
}

function notify_archive_reviewers(mysqli $conn, int $ticketId, string $message): void {
    if (!notifications_table_exists($conn)) {
        return;
    }
    $accessCondition = notification_user_column_exists($conn, 'access_level')
        ? "AND access_level = 'full'"
        : '';
    $result = $conn->query(
        "SELECT id FROM users
         WHERE account_status = 'active' {$accessCondition}
           AND (role = 'admin' OR (role = 'department' AND LOWER(department) = LOWER('Admin')))"
    );
    if (!$result) {
        return;
    }
    while ($user = $result->fetch_assoc()) {
        notification_insert_record($conn, (int)$user['id'], $ticketId, null, $message, 'archive_request');
    }
}

function create_general_notification(
    mysqli $conn,
    int $userId,
    string $message,
    string $type = 'general'
): void {
    $notificationId = notification_insert_record($conn, $userId, null, null, $message, $type);
    if ($notificationId > 0) {
        notification_mirror_to_full_mis($conn, $userId, null, null, $message, $type);
    }
}

function create_account_notification(
    mysqli $conn,
    int $userId,
    int $relatedUserId,
    string $message,
    string $type = 'account_security'
): void {
    $notificationId = notification_insert_record($conn, $userId, null, $relatedUserId, $message, $type);
    if ($notificationId > 0) {
        notification_mirror_to_full_mis($conn, $userId, null, $relatedUserId, $message, $type);
    }
}

function notify_all_active_users_general(
    mysqli $conn,
    int $excludeUserId,
    string $message,
    string $type = 'general'
): void {
    if (!notifications_table_exists($conn)) {
        return;
    }
    $stmt = $conn->prepare("SELECT id FROM users WHERE account_status = 'active' AND id <> ?");
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('i', $excludeUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($user = $result->fetch_assoc()) {
        create_general_notification($conn, (int)$user['id'], $message, $type);
    }
    $stmt->close();
}

function get_system_channel_notification_counts(mysqli $conn, int $userId): array {
    $counts = ['public' => 0, 'announcements' => 0];
    if ($userId <= 0 || !notifications_table_exists($conn)) {
        return $counts;
    }

    $stmt = $conn->prepare(
        "SELECT type, COUNT(*) AS total
         FROM notifications
         WHERE user_id = ? AND is_read = 0
           AND type IN ('public_chat', 'chat_announcement')
         GROUP BY type"
    );
    if (!$stmt) {
        return $counts;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        if ((string)$row['type'] === 'chat_announcement') {
            $counts['announcements'] = (int)$row['total'];
        } elseif ((string)$row['type'] === 'public_chat') {
            $counts['public'] = (int)$row['total'];
        }
    }
    $stmt->close();
    return $counts;
}

function get_recent_unread_system_channel_notifications(mysqli $conn, int $userId, int $limit = 5): array {
    if ($userId <= 0 || !notifications_table_exists($conn)) {
        return [];
    }
    $limit = max(1, min(10, $limit));
    $stmt = $conn->prepare(
        "SELECT id, type, message, created_at
         FROM notifications
         WHERE user_id = ? AND is_read = 0
           AND type IN ('public_chat', 'chat_announcement')
         ORDER BY created_at DESC, id DESC
         LIMIT {$limit}"
    );
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $row['channel'] = (string)$row['type'] === 'chat_announcement' ? 'announcements' : 'public';
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

function get_unread_notification_count(mysqli $conn, int $userId): int {
    if ($userId <= 0 || !notifications_table_exists($conn)) {
        return 0;
    }
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0');
    if (!$stmt) {
        return 0;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($row['total'] ?? 0);
}

function get_recent_notifications(mysqli $conn, int $userId, int $limit = 5): array {
    if ($userId <= 0 || !notifications_table_exists($conn)) {
        return [];
    }
    $limit = max(1, min(10, $limit));
    $stmt = $conn->prepare(
        "SELECT n.*, t.ticket_no
         FROM notifications n
         LEFT JOIN tickets t ON t.id = n.ticket_id
         WHERE n.user_id = ?
         ORDER BY n.created_at DESC
         LIMIT {$limit}"
    );
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}
?>
