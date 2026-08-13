<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/productivity_suite.php';
require_once __DIR__ . '/includes/sla_helper.php';

$isCli = PHP_SAPI === 'cli';
if (!$isCli) {
    require_admin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST required.'); }
    require_once __DIR__ . '/includes/csrf.php';
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) { http_response_code(419); exit('Invalid security token.'); }
}
$summary = productivity_process_due_schedules($conn, 50);
if ($isCli) {
    echo json_encode($summary, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit($summary['errors'] ? 1 : 0);
}
$_SESSION['ticket_success'] = "Recurring scheduler processed {$summary['processed']} schedule(s) and created {$summary['created']} ticket(s).";
if ($summary['errors']) {
    foreach ($summary['errors'] as $runnerError) {
        error_log('[ArgentSphere recurring scheduler] ' . $runnerError);
    }
    $_SESSION['ticket_error'] = 'One or more recurring tickets could not be generated. Review the private PHP error log or Debug & Database Health Center.';
}
header('Location: recurring_tickets.php');
exit;
