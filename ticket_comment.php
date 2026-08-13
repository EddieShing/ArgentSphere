<?php
/* =====================================================================
   FILE: ticket_comment.php
   PURPOSE: Adds an auditable discussion comment to a ticket and notifies
            all relevant branch, department, Admin Receiving, and system
            administrator accounts.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/ticket_comment_helper.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/productivity_suite.php';
require_login();
if (!auth_can_comment()) {
    header('Location: home.php?error=access_denied');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_tickets.php');
    exit();
}

$ticketId = (int)($_POST['ticket_id'] ?? 0);
$comment = trim((string)($_POST['comment'] ?? ''));

if ($ticketId <= 0) {
    $_SESSION['ticket_error'] = 'Invalid ticket discussion request.';
    header('Location: view_tickets.php');
    exit();
}

$redirect = 'ticket_details.php?id=' . $ticketId . '#ticket-discussion';

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'Your session token expired. Refresh the ticket and submit the comment again.';
    header('Location: ' . $redirect);
    exit();
}

if (!ticket_comments_table_exists($conn)) {
    $_SESSION['ticket_error'] = 'Ticket discussion is not installed. Run the version 12 migration first.';
    header('Location: ' . $redirect);
    exit();
}

$stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $ticketId);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ticket || !user_can_view_ticket($ticket)) {
    $_SESSION['ticket_error'] = 'You do not have permission to comment on this ticket.';
    header('Location: view_tickets.php');
    exit();
}

if ($comment === '') {
    $_SESSION['ticket_error'] = 'Enter a comment before posting.';
    header('Location: ' . $redirect);
    exit();
}

$commentLength = function_exists('mb_strlen') ? mb_strlen($comment, 'UTF-8') : strlen($comment);
if ($commentLength > 3000) {
    $_SESSION['ticket_error'] = 'Ticket comments are limited to 3,000 characters.';
    header('Location: ' . $redirect);
    exit();
}

$userId = (int)current_user_id();
$insert = $conn->prepare(
    'INSERT INTO ticket_comments (ticket_id, user_id, comment) VALUES (?, ?, ?)'
);
if (!$insert) {
    $_SESSION['ticket_error'] = 'The ticket comment could not be prepared.';
    header('Location: ' . $redirect);
    exit();
}
$insert->bind_param('iis', $ticketId, $userId, $comment);
if (!$insert->execute()) {
    $insert->close();
    $_SESSION['ticket_error'] = 'The ticket comment could not be saved.';
    header('Location: ' . $redirect);
    exit();
}
$commentId = (int)$insert->insert_id;
$insert->close();

$authorName = trim((string)current_full_name());
if ($authorName === '') {
    $authorName = (string)current_username();
}

notify_ticket_comment_participants($conn, $ticket, $userId, $authorName, $comment);
productivity_notify_mentions($conn, 'delivery', $ticket, $commentId, $comment, $userId, $authorName);
log_activity(
    $conn,
    'ticket_comment_added',
    (string)$ticket['ticket_no'],
    'Added a ticket discussion comment. Comment content is retained on the ticket and is not duplicated in the activity log.'
);

$_SESSION['ticket_success'] = 'Your comment was added to the ticket discussion.';
header('Location: ' . $redirect);
exit();
?>
