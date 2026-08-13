<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/sla_helper.php';
require_ticket_operator();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit(); }
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    header('Location: work_ticket_details.php?id=' . (int)($_POST['id'] ?? 0) . '&error=1');
    exit();
}
$id = (int)($_POST['id'] ?? 0);
$ticket = work_ticket_find($conn, $id);
if (!$ticket || !work_ticket_can_archive($ticket)) { header('Location: dashboard.php?error=access_denied'); exit(); }
$userId = (int)current_user_id();
$stmt = $conn->prepare('UPDATE work_tickets SET is_archived = 1, archived_at = NOW(), archived_by_user_id = ? WHERE id = ?');
$stmt->bind_param('ii', $userId, $id);
$stmt->execute();
$stmt->close();
sla_cancel_ticket($conn, (string)$ticket['module_type'], $id, 'Ticket moved to archived records.');
log_activity($conn, 'archive_' . $ticket['module_type'] . '_ticket', $ticket['ticket_no'], 'Moved to archived records.');
$destination = $ticket['module_type'] === 'service' ? 'service_tickets.php' : 'request_tickets.php';
header('Location: ' . $destination . '?visibility=archived');
exit();
