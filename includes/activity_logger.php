<?php
/* =====================================================================
   FILE: includes/activity_logger.php
   PURPOSE: Central activity logging helper with complete request context.
===================================================================== */

function activity_log_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    if (array_key_exists($column, $cache)) {
        return $cache[$column];
    }
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM activity_logs LIKE '{$escaped}'");
    $cache[$column] = $result && $result->num_rows > 0;
    return $cache[$column];
}

function log_activity($conn, $action, $target = '', $details = '') {
    $userId = $_SESSION['id'] ?? null;
    $username = $_SESSION['username'] ?? 'anonymous';
    $role = $_SESSION['role'] ?? '';
    $branch = $_SESSION['branch'] ?? '';
    $dept = $_SESSION['department'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $userAgent = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500);
    $requestMethod = substr((string)($_SERVER['REQUEST_METHOD'] ?? ''), 0, 12);
    $requestUri = substr((string)($_SERVER['REQUEST_URI'] ?? ''), 0, 500);

    if (activity_log_column_exists($conn, 'user_agent')
        && activity_log_column_exists($conn, 'request_method')
        && activity_log_column_exists($conn, 'request_uri')) {
        $stmt = $conn->prepare(
            "INSERT INTO activity_logs
                (user_id, username, role, branch, department, action, target, details,
                 ip_address, user_agent, request_method, request_uri)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return;
        }
        $stmt->bind_param(
            'isssssssssss',
            $userId, $username, $role, $branch, $dept, $action, $target,
            $details, $ip, $userAgent, $requestMethod, $requestUri
        );
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO activity_logs
                (user_id, username, role, branch, department, action, target, details, ip_address)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return;
        }
        $stmt->bind_param(
            'issssssss',
            $userId, $username, $role, $branch, $dept, $action, $target, $details, $ip
        );
    }
    $stmt->execute();
    $stmt->close();
}
?>
