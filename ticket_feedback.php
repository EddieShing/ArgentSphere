<?php
declare(strict_types=1);
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/productivity_suite.php';
require_once 'includes/activity_logger.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: home.php'); exit; }
$type = productivity_entity_type((string)($_POST['entity_type'] ?? 'delivery'));
$id = (int)($_POST['entity_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$comments = trim((string)($_POST['comments'] ?? ''));
$redirect = $type === 'delivery' ? 'ticket_details.php?id=' . $id : 'work_ticket_details.php?id=' . $id;
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) { $_SESSION['ticket_error']='Your security token expired.'; header('Location: '.$redirect); exit; }
if (!productivity_table_exists($conn, 'ticket_feedback')) { $_SESSION['ticket_error']='Feedback is not installed. Run the v32 migration.'; header('Location: '.$redirect); exit; }
if ($rating < 1 || $rating > 5) { $_SESSION['ticket_error']='Select a rating from 1 to 5 stars.'; header('Location: '.$redirect.'#ticket-feedback'); exit; }
if ((function_exists('mb_strlen') ? mb_strlen($comments,'UTF-8') : strlen($comments)) > 1000) { $_SESSION['ticket_error']='Feedback comments are limited to 1,000 characters.'; header('Location: '.$redirect.'#ticket-feedback'); exit; }
$ticket = null;
$allowed = false;
if ($type === 'delivery') {
    $stmt=$conn->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $ticket=$stmt->get_result()->fetch_assoc(); $stmt->close();
    $allowed = $ticket && user_can_view_ticket($ticket) && productivity_can_submit_delivery_feedback($ticket);
} else {
    $ticket = work_ticket_find($conn, $id);
    $allowed = $ticket && work_ticket_normalize_module((string)$ticket['module_type']) === $type && productivity_can_submit_work_feedback($ticket);
}
if (!$allowed || !$ticket) { $_SESSION['ticket_error']='Feedback is available only to eligible participants after completion.'; header('Location: '.$redirect); exit; }
$userId=(int)current_user_id();
$ticketNo=(string)$ticket['ticket_no'];
$stmt=$conn->prepare(
    'INSERT INTO ticket_feedback (entity_type,entity_id,ticket_no,submitted_by_user_id,rating,comments)
     VALUES (?,?,?,?,?,?)
     ON DUPLICATE KEY UPDATE rating=VALUES(rating), comments=VALUES(comments), updated_at=NOW()'
);
$stmt->bind_param('sisiis',$type,$id,$ticketNo,$userId,$rating,$comments);
$stmt->execute();
$stmt->close();
log_activity($conn,'ticket_feedback_submitted',$ticketNo,'Submitted a '.$rating.'-star rating.');
$_SESSION['ticket_success']='Thank you. Your feedback was saved.';
header('Location: '.$redirect.'#ticket-feedback');
exit;
