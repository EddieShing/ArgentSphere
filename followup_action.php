<?php
/* =====================================================================
   FILE: followup_action.php
   PURPOSE: Resolves or reopens a lightweight follow-up record. This does
            not change the delivery workflow of the parent ticket.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/ticket_workflow.php';
require_ticket_operator();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_tickets.php');
    exit();
}

$id = (int)($_POST['id'] ?? 0);
$action = trim((string)($_POST['action'] ?? ''));

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'Your session token expired. Refresh the page and try again.';
    header('Location: ticket_details.php?id=' . $id);
    exit();
}

$stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ticket || !ticket_is_followup($ticket) || !user_can_view_ticket($ticket) || !can_update_followup_status($ticket)) {
    $_SESSION['ticket_error'] = 'You are not allowed to update this follow-up.';
    header('Location: ticket_details.php?id=' . $id);
    exit();
}

$parentId = (int)($ticket['parent_ticket_id'] ?? 0);
$parentTicketNo = 'the parent ticket';
if ($parentId > 0) {
    $parentStmt = $conn->prepare('SELECT ticket_no FROM tickets WHERE id = ? LIMIT 1');
    $parentStmt->bind_param('i', $parentId);
    $parentStmt->execute();
    $parentRow = $parentStmt->get_result()->fetch_assoc();
    $parentStmt->close();
    if ($parentRow) {
        $parentTicketNo = (string)$parentRow['ticket_no'];
    }
}

$conn->begin_transaction();
try {
    $currentUserId = (int)current_user_id();
    if ($action === 'resolve') {
        if (followup_is_resolved($ticket)) {
            throw new RuntimeException('This follow-up is already resolved.');
        }
        $update = $conn->prepare(
            "UPDATE tickets
             SET status = 'received', received_by = ?, received_at = NOW(), updated_at = NOW()
             WHERE id = ? AND parent_ticket_id IS NOT NULL AND status <> 'received'"
        );
        $update->bind_param('ii', $currentUserId, $id);
        if (!$update->execute() || $update->affected_rows !== 1) {
            throw new RuntimeException('The follow-up was already changed. Refresh the page and try again.');
        }
        $update->close();
        $success = 'Follow-up marked as resolved.';
        $activity = 'Resolved under ' . $parentTicketNo . '.';
        $notification = $ticket['ticket_no'] . ' was marked as resolved under ' . $parentTicketNo . '.';
    } elseif ($action === 'reopen') {
        if (!followup_is_resolved($ticket)) {
            throw new RuntimeException('This follow-up is already open.');
        }
        $update = $conn->prepare(
            "UPDATE tickets
             SET status = 'pending', received_by = NULL, received_at = NULL, updated_at = NOW()
             WHERE id = ? AND parent_ticket_id IS NOT NULL AND status = 'received'"
        );
        $update->bind_param('i', $id);
        if (!$update->execute() || $update->affected_rows !== 1) {
            throw new RuntimeException('The follow-up was already changed. Refresh the page and try again.');
        }
        $update->close();
        $success = 'Follow-up reopened.';
        $activity = 'Reopened under ' . $parentTicketNo . '.';
        $notification = $ticket['ticket_no'] . ' was reopened under ' . $parentTicketNo . '.';
    } else {
        throw new RuntimeException('Invalid follow-up action.');
    }

    log_activity($conn, 'update_followup_status', (string)$ticket['ticket_no'], $activity);

    $direction = (string)$ticket['direction'];
    $sender = (string)$ticket['sender_branch'];
    $receiver = (string)$ticket['receiver_branch'];
    $department = (string)$ticket['dept_tag'];
    if ($direction === 'branch_to_ho') {
        notify_branch_users($conn, $sender, $id, $notification);
        notify_department_users($conn, 'Admin', $id, $notification);
        notify_department_users($conn, $department, $id, $notification);
    } elseif ($direction === 'ho_to_branch') {
        notify_department_users($conn, $department, $id, $notification);
        notify_department_users($conn, ticket_stock_management_department(), $id, $notification);
        notify_branch_users($conn, $receiver, $id, $notification);
    } elseif ($direction === 'department_to_department') {
        notify_department_users($conn, $sender, $id, $notification);
        notify_department_users($conn, $receiver, $id, $notification);
    } else {
        notify_branch_users($conn, $sender, $id, $notification);
        notify_branch_users($conn, $receiver, $id, $notification);
    }

    $conn->commit();
    $_SESSION['ticket_success'] = $success;
} catch (Throwable $exception) {
    $conn->rollback();
    $_SESSION['ticket_error'] = $exception->getMessage();
}

header('Location: ticket_details.php?id=' . $id);
exit();
