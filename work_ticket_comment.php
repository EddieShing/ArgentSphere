<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/notification_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/productivity_suite.php';
require_ticket_operator();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit(); }
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    header('Location: work_ticket_details.php?id=' . (int)($_POST['id'] ?? 0) . '&error=1');
    exit();
}
$id = (int)($_POST['id'] ?? 0);
$message = trim((string)($_POST['message'] ?? ''));
$ticket = work_ticket_find($conn, $id);
if (!$ticket || !work_ticket_can_comment($ticket) || $message === '') { header('Location: dashboard.php?error=access_denied'); exit(); }
$messageLength = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : strlen($message);
if ($messageLength > 5000) { header('Location: work_ticket_details.php?id=' . $id . '&error=length#discussion'); exit(); }
$userId = (int)current_user_id();
$userName = trim((string)current_full_name()) ?: (string)current_username();
$userRole = (string)current_role();
$stmt = $conn->prepare('INSERT INTO work_ticket_comments (work_ticket_id, user_id, user_name, user_role, message) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('iisss', $id, $userId, $userName, $userRole, $message);
$stmt->execute();
$commentId = (int)$stmt->insert_id;
$stmt->close();
$conn->query('UPDATE work_tickets SET updated_at = NOW() WHERE id = ' . $id);
if ($userId !== (int)$ticket['created_by_user_id']) {
    create_general_notification($conn, (int)$ticket['created_by_user_id'], "New comment on {$ticket['ticket_no']} from {$userName}.", 'work_ticket_comment_' . $id);
} else {
    work_ticket_notify_department($conn, (string)$ticket['target_department'], "New requester comment on {$ticket['ticket_no']}.");
}
productivity_notify_mentions($conn, 'work', $ticket, $commentId, $message, $userId, $userName);
log_activity($conn, 'comment_' . $ticket['module_type'] . '_ticket', $ticket['ticket_no'], 'Posted a ticket comment. Comment content is not copied into the activity log.');
header('Location: work_ticket_details.php?id=' . $id . '&commented=1#discussion');
exit();
