<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/sla_helper.php';

$isCli = PHP_SAPI === 'cli';
if (!$isCli) {
    require_login();
    if (!is_admin() || !has_full_access()) {
        http_response_code(403);
        exit('Access denied.');
    }
}
$summary = sla_run_monitor($conn, true);
$output = sprintf(
    'SLA monitor completed: %d checked, %d warnings, %d breaches, %d escalations, %d reminders.',
    $summary['checked'], $summary['warnings'], $summary['breaches'], $summary['escalations'], $summary['reminders']
);
if ($isCli) {
    echo $output . PHP_EOL;
    exit;
}
header('Content-Type: text/plain; charset=UTF-8');
echo $output;
