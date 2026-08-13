<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/schema_repair.php';
require_once __DIR__ . '/includes/activity_logger.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: system_debugger.php');
    exit;
}
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['schema_repair_error'] = 'Security token expired. Reload System Debugger and try again.';
    header('Location: system_debugger.php');
    exit;
}

$result = argent_apply_safe_schema_repairs($conn);
if ($result['ok']) {
    $summary = $result['changed'] ? implode(' ', $result['changed']) : 'The database already has the current Request/Service workflow and 2LOG schema.';
    $_SESSION['schema_repair_success'] = $summary;
    log_activity($conn, 'safe_schema_repair', 'SYSTEM', $summary);
} else {
    $_SESSION['schema_repair_error'] = implode(' ', $result['errors']);
    log_activity($conn, 'safe_schema_repair_failed', 'SYSTEM', $_SESSION['schema_repair_error']);
}
header('Location: system_debugger.php?repaired=1');
exit;
