<?php
/* =====================================================================
   FILE: includes/account_security.php
   PURPOSE: Shared account-recovery, password-change notification, and
            security-audit helpers for MIS-controlled account recovery.
===================================================================== */

require_once __DIR__ . '/notification_helper.php';

function account_security_table_exists(mysqli $conn, string $table): bool {
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }

    $escaped = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$escaped}'");
    $cache[$table] = $result && $result->num_rows > 0;
    return $cache[$table];
}

function account_security_column_exists(mysqli $conn, string $table, string $column): bool {
    static $cache = [];
    $key = $table . '.' . $column;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $escapedTable = str_replace('`', '``', $table);
    $escapedColumn = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `{$escapedTable}` LIKE '{$escapedColumn}'");
    $cache[$key] = $result && $result->num_rows > 0;
    return $cache[$key];
}

function account_security_display_name(array $user): string {
    $fullName = trim((string)($user['full_name'] ?? ''));
    if ($fullName !== '') {
        return $fullName;
    }
    return trim((string)($user['username'] ?? 'Account')) ?: 'Account';
}

function account_security_assignment(array $user): string {
    if (($user['role'] ?? '') === 'department') {
        return trim((string)($user['department'] ?? '')) ?: 'Head Office';
    }
    if (($user['role'] ?? '') === 'staff') {
        return trim((string)($user['branch'] ?? '')) ?: 'Unassigned branch';
    }
    return 'MIS Administration';
}

function account_security_password_is_acceptable(string $password): bool {
    return strlen($password) >= 8;
}

function record_account_security_event(
    mysqli $conn,
    int $targetUserId,
    ?int $actorUserId,
    string $eventType,
    string $details = ''
): void {
    if ($targetUserId <= 0 || !account_security_table_exists($conn, 'account_security_events')) {
        return;
    }

    $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
    $stmt = $conn->prepare(
        "INSERT INTO account_security_events
            (target_user_id, actor_user_id, event_type, details, ip_address)
         VALUES (?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        return;
    }

    $stmt->bind_param('iisss', $targetUserId, $actorUserId, $eventType, $details, $ip);
    $stmt->execute();
    $stmt->close();
}

function notify_mis_admins_of_account_event(
    mysqli $conn,
    int $targetUserId,
    string $message,
    string $type = 'account_security',
    int $excludeUserId = 0
): void {
    if (!function_exists('create_account_notification')) {
        return;
    }

    $stmt = $conn->prepare(
        "SELECT id FROM users
         WHERE role = 'admin' AND account_status = 'active' AND COALESCE(access_level, 'full') = 'full' AND id <> ?"
    );
    if (!$stmt) {
        return;
    }

    $stmt->bind_param('i', $excludeUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($admin = $result->fetch_assoc()) {
        create_account_notification(
            $conn,
            (int)$admin['id'],
            $targetUserId,
            $message,
            $type
        );
    }
    $stmt->close();
}

function notify_target_account(
    mysqli $conn,
    int $targetUserId,
    string $message,
    string $type = 'account_security'
): void {
    if ($targetUserId <= 0 || !function_exists('create_account_notification')) {
        return;
    }

    create_account_notification($conn, $targetUserId, $targetUserId, $message, $type);
}

function account_security_event_label(string $eventType): string {
    $labels = [
        'password_changed' => 'Password Changed',
        'hard_reset' => 'Hard Reset & Restore',
        'account_restored' => 'Account Restored',
        'account_deactivated' => 'Account Deactivated',
        'account_locked' => 'Account Temporarily Locked',
        'forced_password_completed' => 'Required Password Change Completed',
        'account_created' => 'Account Created',
        'recovery_requested' => 'Recovery Requested',
        'recovery_under_review' => 'Recovery Under Review',
        'recovery_approved' => 'Recovery Approved',
        'recovery_rejected' => 'Recovery Rejected',
        'mis_emergency_recovery' => 'MIS Emergency Recovery',
        'mis_recovery_key_generated' => 'MIS Recovery Key Generated',
        'access_level_changed' => 'Access Level Changed',
        'email_changed' => 'Notification Email Changed',
    ];

    return $labels[$eventType] ?? ucwords(str_replace('_', ' ', $eventType));
}
?>
