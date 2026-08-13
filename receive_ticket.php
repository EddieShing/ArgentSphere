<?php
/* =====================================================================
   FILE: receive_ticket.php
   PURPOSE: Processes secure delivery workflow actions.

   BRANCH -> HEAD OFFICE:
     Branch -> Admin Receiving -> Target Department

   HEAD OFFICE -> BRANCH:
     Ticketing Department -> Stock Management Receiving -> Branch

   BRANCH -> HUB -> BRANCH:
     Sending Branch -> Dedicated Branch Hub -> Destination Branch Pickup

===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/upload_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/sla_helper.php';
require_once 'includes/notification_helper.php';
require_ticket_operator();

function assert_ticket_status_persisted(mysqli $conn, int $ticketId, string $expectedStatus): void {
    $check = $conn->prepare('SELECT status FROM tickets WHERE id = ?');
    $check->bind_param('i', $ticketId);
    $check->execute();
    $row = $check->get_result()->fetch_assoc();
    $check->close();
    if ((string)($row['status'] ?? '') !== $expectedStatus) {
        throw new RuntimeException(
            'The workflow status could not be saved because the database schema is incomplete. Ask MIS to run System Debugger, repair the schema, and repeat this action.'
        );
    }
}

function notify_delivery_sender(mysqli $conn, array $ticket, int $ticketId, string $message): void {
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'ho_to_branch') {
        notify_department_users($conn, (string)$ticket['dept_tag'], $ticketId, $message);
    } elseif ($direction === 'department_to_department') {
        notify_department_users($conn, (string)$ticket['sender_branch'], $ticketId, $message);
    } else {
        notify_branch_users($conn, (string)$ticket['sender_branch'], $ticketId, $message);
    }
}

function notify_delivery_final_destination(mysqli $conn, array $ticket, int $ticketId, string $message): void {
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'branch_to_ho') {
        notify_department_users($conn, (string)$ticket['dept_tag'], $ticketId, $message);
    } elseif ($direction === 'department_to_department') {
        notify_department_users($conn, (string)$ticket['receiver_branch'], $ticketId, $message);
    } else {
        notify_branch_users($conn, (string)$ticket['receiver_branch'], $ticketId, $message);
    }
}


function notify_delivery_rejection_parties(mysqli $conn, array $ticket, int $ticketId, string $message): void {
    notify_delivery_sender($conn, $ticket, $ticketId, $message);
    notify_delivery_final_destination($conn, $ticket, $ticketId, $message);

    if (ticket_uses_branch_hub($ticket)) {
        $hub = ticket_branch_hub_name($ticket);
        if ($hub !== '') {
            notify_branch_users($conn, $hub, $ticketId, $message);
        }
    } elseif (is_three_way_ticket($ticket)) {
        notify_department_users($conn, ticket_intermediary_department($ticket), $ticketId, $message);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'Your session token expired. Refresh the page and try again.';
    $backId = (int)($_POST['id'] ?? 0);
    header('Location: ticket_details.php?id=' . $backId . '&error=1');
    exit();
}

$id = (int)($_POST['id'] ?? 0);
$action = trim((string)($_POST['action'] ?? ''));
$remarks = trim((string)($_POST['remarks'] ?? ''));
$receiverName = trim((string)($_POST['receiver_name'] ?? ''));
$rejectionReason = trim((string)($_POST['rejection_reason'] ?? ''));
$receivingCheckStatus = trim((string)($_POST['receiving_check_status'] ?? ''));
$receivingCheckRemarks = trim((string)($_POST['receiving_check_remarks'] ?? ''));

$stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$t = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$t) die('Ticket not found.');
if (!user_can_view_ticket($t)) die('Access denied: you cannot update this ticket.');
if (ticket_is_followup($t)) {
    $_SESSION['ticket_error'] = 'Follow-ups do not use the delivery workflow. Use the Follow-up Action panel instead.';
    header('Location: ticket_details.php?id=' . $id);
    exit();
}

$isThreeWay = is_three_way_ticket($t);
$isHubRoute = ticket_uses_branch_hub($t);
$hubName = ticket_branch_hub_name($t);
$currentUserId = (int)current_user_id();
$nowLabel = date('M d, Y g:i A');
$logDetails = '';
$successMessage = 'Ticket status updated.';
$intermediaryName = ticket_intermediary_label($t);
$intermediaryDepartment = ticket_intermediary_department($t);
$senderLabel = ticket_sender_label($t);
$finalLabel = ticket_final_destination_label($t);

$storedProofPaths = [];
$conn->begin_transaction();
try {
    // Lock the current row so two users cannot perform conflicting workflow
    // actions at the same time. All permission checks below use this fresh row.
    $lockStmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? FOR UPDATE');
    if (!$lockStmt) {
        throw new RuntimeException('The ticket could not be locked for update.');
    }
    $lockStmt->bind_param('i', $id);
    $lockStmt->execute();
    $lockedTicket = $lockStmt->get_result()->fetch_assoc();
    $lockStmt->close();
    if (!$lockedTicket) {
        throw new RuntimeException('Ticket not found.');
    }
    $t = $lockedTicket;
    if (!user_can_view_ticket($t)) {
        throw new RuntimeException('Access denied: you cannot update this ticket.');
    }

    $isThreeWay = is_three_way_ticket($t);
    $isHubRoute = ticket_uses_branch_hub($t);
    $hubName = ticket_branch_hub_name($t);
    $intermediaryName = ticket_intermediary_label($t);
    $intermediaryDepartment = ticket_intermediary_department($t);
    $senderLabel = ticket_sender_label($t);
    $finalLabel = ticket_final_destination_label($t);

    if (ticket_is_archived($t)) {
        throw new RuntimeException('Archived tickets cannot continue through the delivery workflow. Admin must restore the ticket first.');
    }
    if (archive_request_is_pending($t)) {
        throw new RuntimeException('This ticket has a pending archive request. Admin must complete the archive review before delivery actions continue.');
    }
    if (!is_valid_ticket_status((string)$t['status'])) {
        throw new RuntimeException('This ticket has an unsupported workflow status. Open System Debugger and repair the database before continuing.');
    }

    if ($action === 'mark_transit') {
        if ((string)$t['status'] !== 'pending' || !can_dispatch_ticket($t)) {
            throw new RuntimeException('Only the recorded sending branch or ticketing department can dispatch this pending ticket.');
        }
        if (ticket_requires_delivery_method($t) && !ticket_has_active_delivery_method($conn, $t)) {
            throw new RuntimeException('Assign an active delivery method before marking this ticket in transit.');
        }
        $update = $conn->prepare(
            "UPDATE tickets SET status='in_transit', in_transit_at=NOW()
             WHERE id=? AND status='pending' AND is_archived=0
               AND COALESCE(is_skipped,0)=0
               AND COALESCE(archive_request_status,'none') NOT IN ('approved','pending')"
        );
        $update->bind_param('i', $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'in_transit');
        sla_sync_delivery_status($conn, $id, 'in_transit');

        if ($isHubRoute) {
            $logDetails = "Dispatched by {$senderLabel} to dedicated {$hubName} Hub | Final destination: {$finalLabel}";
            $successMessage = "Ticket marked in transit to {$hubName} Hub.";
            notify_branch_users(
                $conn,
                $hubName,
                $id,
                $t['ticket_no'] . " is now in transit from {$senderLabel} to your hub. Final destination: {$finalLabel}."
            );
            notify_delivery_final_destination(
                $conn,
                $t,
                $id,
                $t['ticket_no'] . " is on the way to {$hubName} Hub. Wait for the Ready for Pickup notification before collecting it."
            );
        } else {
            $logDetails = $isThreeWay
                ? "Dispatched by {$senderLabel} to {$intermediaryName}"
                : "Dispatched by {$senderLabel} to {$finalLabel}";
            $successMessage = $isThreeWay ? "Ticket marked in transit to {$intermediaryName}." : 'Ticket marked in transit.';
            if ($isThreeWay) {
                notify_department_users(
                    $conn,
                    $intermediaryDepartment,
                    $id,
                    $t['ticket_no'] . " is now in transit from {$senderLabel} to {$intermediaryName}. Final destination: {$finalLabel}."
                );
            }
        }

    } elseif ($action === 'hub_receive') {
        if (!$isHubRoute || !can_hub_receive($t)) {
            throw new RuntimeException('Only the assigned dedicated Branch Hub can confirm this drop-off.');
        }
        if ($receiverName === '') {
            throw new RuntimeException('Enter the full name of the hub staff member who physically received the delivery.');
        }
        if (!ticket_table_column_exists($conn, 'hub_received_at')) {
            throw new RuntimeException('Branch-hub fields are unavailable. Repair the database schema before recording a hub receipt.');
        }

        $update = $conn->prepare(
            "UPDATE tickets SET status='hub_received', hub_receiver_name=?, hub_received_by=?,
             hub_received_at=NOW(), hub_receive_remarks=?
             WHERE id=? AND status='in_transit' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sisi', $receiverName, $currentUserId, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'hub_received');
        sla_sync_delivery_status($conn, $id, 'hub_received');

        $logDetails = "Received at dedicated {$hubName} Hub | Hub receiver: {$receiverName} | Ready for pickup by {$finalLabel}";
        $successMessage = "Hub drop-off confirmed. {$finalLabel} has been notified that the delivery is ready for pickup.";
        notify_delivery_sender(
            $conn,
            $t,
            $id,
            $t['ticket_no'] . " was received at {$hubName} Hub by {$receiverName}. It is now waiting for pickup by {$finalLabel}."
        );
        notify_delivery_final_destination(
            $conn,
            $t,
            $id,
            $t['ticket_no'] . " is ready for pickup at {$hubName} Hub. Assign a staff member from your branch and record the pickup in the ticket."
        );

    } elseif ($action === 'hub_pickup') {
        if (!$isHubRoute || !can_hub_pickup($t)) {
            throw new RuntimeException('Only the destination branch can record pickup from the assigned Branch Hub.');
        }
        if ($receiverName === '') {
            throw new RuntimeException('Enter the full name of the destination branch staff member assigned to pick up the delivery.');
        }
        if (!ticket_table_column_exists($conn, 'hub_picked_up_at')) {
            throw new RuntimeException('Branch-hub fields are unavailable. Repair the database schema before recording a hub pickup.');
        }

        $update = $conn->prepare(
            "UPDATE tickets SET status='received', hub_pickup_staff_name=?, hub_picked_up_by=?,
             hub_picked_up_at=NOW(), hub_pickup_remarks=?, final_receiver_name=?, received_by=?,
             received_at=NOW(), department_receive_remarks=?, remarks=?
             WHERE id=? AND status='hub_received' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sississi', $receiverName, $currentUserId, $remarks, $receiverName, $currentUserId, $remarks, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'received');
        sla_sync_delivery_status($conn, $id, 'received');

        $logDetails = "Picked up from {$hubName} Hub by {$finalLabel} | Assigned pickup staff: {$receiverName}";
        $successMessage = 'Hub pickup recorded. The branch-to-branch delivery is complete.';
        notify_delivery_sender(
            $conn,
            $t,
            $id,
            $t['ticket_no'] . " was picked up from {$hubName} Hub by {$finalLabel}. Assigned staff: {$receiverName}."
        );
        notify_branch_users(
            $conn,
            $hubName,
            $id,
            $t['ticket_no'] . " was collected by {$finalLabel}. Assigned pickup staff: {$receiverName}."
        );

    } elseif (in_array($action, ['admin_receive', 'intermediary_receive'], true)) {
        if (!$isThreeWay || !is_ticket_intermediary_user($t)) {
            throw new RuntimeException("Only {$intermediaryName} can confirm the physical receipt at this receiving point.");
        }
        if ((string)$t['status'] !== 'in_transit') {
            throw new RuntimeException("The sender must mark the ticket in transit before {$intermediaryName} can proceed.");
        }
        if ($receiverName === '') throw new RuntimeException("Enter the full name of the person who physically received the item at {$intermediaryName}.");
        if (!ticket_table_column_exists($conn, 'receiving_check_status')) {
            throw new RuntimeException('Receiving-check fields are unavailable. Repair the database schema before recording the first receiving confirmation.');
        }
        if (!ticket_receiving_check_is_valid($receivingCheckStatus)) {
            throw new RuntimeException('Select what happened to the item or pouch when it was physically received.');
        }

        $update = $conn->prepare(
            "UPDATE tickets SET status='admin_received', admin_receiver_name=?, admin_received_by=?,
             admin_received_at=NOW(), admin_receive_remarks=?, receiving_check_status=?,
             receiving_check_updated_by=?, receiving_check_updated_at=NOW(), receiving_check_remarks=?
             WHERE id=? AND status='in_transit' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sissisi', $receiverName, $currentUserId, $remarks, $receivingCheckStatus, $currentUserId, $receivingCheckRemarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'admin_received');
        sla_sync_delivery_status($conn, $id, 'admin_received');

        $checkLabel = ticket_receiving_check_label($receivingCheckStatus);
        $logDetails = "{$intermediaryName} physically received item | Physical receiver: {$receiverName} | Item/Pouch check: {$checkLabel} | Final destination: {$finalLabel}";
        $successMessage = "{$intermediaryName} physical receipt and item/pouch check recorded.";
        notify_delivery_sender($conn, $t, $id, $t['ticket_no'] . " was physically received by {$intermediaryName}. Physical receiver: {$receiverName}. Item/Pouch check: {$checkLabel}.");
        notify_delivery_final_destination($conn, $t, $id, $t['ticket_no'] . " was physically received by {$intermediaryName}. Item/Pouch check: {$checkLabel}. It will be forwarded to {$finalLabel}.");

    } elseif ($action === 'update_receiving_check') {
        if (!$isThreeWay || !is_ticket_intermediary_user($t)) {
            throw new RuntimeException("Only {$intermediaryName} can update the item or pouch check.");
        }
        if ((string)$t['status'] !== 'admin_received') {
            throw new RuntimeException('The item or pouch check can only be updated after physical receipt and before forwarding.');
        }
        if (!ticket_table_column_exists($conn, 'receiving_check_status')) {
            throw new RuntimeException('Receiving-check fields are unavailable. Repair the database schema before updating the item or pouch check.');
        }
        if (!ticket_receiving_check_is_valid($receivingCheckStatus)) {
            throw new RuntimeException('Select a valid item or pouch check status.');
        }

        $update = $conn->prepare(
            "UPDATE tickets SET receiving_check_status=?, receiving_check_updated_by=?,
             receiving_check_updated_at=NOW(), receiving_check_remarks=?
             WHERE id=? AND status='admin_received' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sisi', $receivingCheckStatus, $currentUserId, $receivingCheckRemarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();

        $checkLabel = ticket_receiving_check_label($receivingCheckStatus);
        $logDetails = "{$intermediaryName} updated item/pouch check to: {$checkLabel}";
        $successMessage = 'Item / pouch check updated.';
        notify_delivery_sender($conn, $t, $id, $t['ticket_no'] . " item/pouch check was updated by {$intermediaryName}: {$checkLabel}.");
        notify_delivery_final_destination($conn, $t, $id, $t['ticket_no'] . " item/pouch check was updated by {$intermediaryName}: {$checkLabel}.");

    } elseif (in_array($action, ['forward_to_department', 'forward_to_final'], true)) {
        if (!$isThreeWay || !is_ticket_intermediary_user($t)) {
            throw new RuntimeException("Only {$intermediaryName} can forward this physical delivery.");
        }
        if ((string)$t['status'] !== 'admin_received') {
            throw new RuntimeException("{$intermediaryName} must confirm physical receipt before forwarding to {$finalLabel}.");
        }
        if (ticket_table_column_exists($conn, 'receiving_check_status') && !ticket_receiving_check_is_recorded($t)) {
            throw new RuntimeException('Record whether the item or pouch stayed sealed, was opened and checked, arrived open/damaged, or is not applicable before forwarding.');
        }

        $update = $conn->prepare(
            "UPDATE tickets SET status='in_transit_to_department', admin_forwarded_by=?,
             admin_forwarded_at=NOW(), admin_forward_remarks=?
             WHERE id=? AND status='admin_received' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('isi', $currentUserId, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'in_transit_to_department');
        sla_sync_delivery_status($conn, $id, 'in_transit_to_department');

        $logDetails = "{$intermediaryName} forwarded item to {$finalLabel}";
        $successMessage = "Item forwarded to {$finalLabel}.";
        notify_delivery_final_destination($conn, $t, $id, $t['ticket_no'] . " has been forwarded by {$intermediaryName} and is ready for final receipt at {$finalLabel}.");
        notify_delivery_sender($conn, $t, $id, $t['ticket_no'] . " was forwarded by {$intermediaryName} to {$finalLabel}.");

    } elseif (in_array($action, ['department_receive', 'final_receive'], true)) {
        if (!$isThreeWay || !is_final_receiver_user($t)) {
            throw new RuntimeException('Only the recorded final destination can complete this receipt.');
        }
        if ((string)$t['status'] !== 'in_transit_to_department') {
            throw new RuntimeException("The item has not yet been forwarded by {$intermediaryName}.");
        }
        if ($receiverName === '') throw new RuntimeException("Enter the full name of the person who physically received the item at {$finalLabel}.");

        $update = $conn->prepare(
            "UPDATE tickets SET status='received', final_receiver_name=?, received_by=?, received_at=NOW(),
             department_receive_remarks=?, remarks=?
             WHERE id=? AND status='in_transit_to_department' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sissi', $receiverName, $currentUserId, $remarks, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'received');
        sla_sync_delivery_status($conn, $id, 'received');

        $logDetails = "Final receipt at {$finalLabel} | Physical receiver: {$receiverName}";
        $successMessage = 'Final receipt recorded successfully.';
        notify_delivery_sender($conn, $t, $id, $t['ticket_no'] . " was finally received at {$finalLabel}. Physical receiver: {$receiverName}.");
        notify_department_users($conn, $intermediaryDepartment, $id, $t['ticket_no'] . " was received at {$finalLabel}. Physical receiver: {$receiverName}.");

    } elseif (in_array($action, ['instant_reject', 'reject_return'], true)) {
        if (!can_instant_reject_delivery($t)) {
            throw new RuntimeException('This ticket cannot be rejected by your account at its current workflow stage.');
        }
        if ($rejectionReason === '' || mb_strlen($rejectionReason) < 5) {
            throw new RuntimeException('Provide a clear rejection reason of at least five characters.');
        }
        if (mb_strlen($rejectionReason) > 1000) {
            throw new RuntimeException('The rejection reason must not exceed 1,000 characters.');
        }

        $previousStatus = (string)$t['status'];
        $nextStatus = ticket_rejection_requires_return($t) ? 'return_in_transit' : 'rejected';
        $update = $conn->prepare(
            "UPDATE tickets SET status=?, rejection_reason=?, rejected_by=?, rejected_at=NOW(), updated_at=NOW()
             WHERE id=? AND status=? AND is_archived=0
               AND COALESCE(is_skipped,0)=0
               AND COALESCE(archive_request_status,'none') NOT IN ('approved','pending')"
        );
        if (!$update) {
            throw new RuntimeException('The rejection action could not be prepared.');
        }
        $update->bind_param('ssiis', $nextStatus, $rejectionReason, $currentUserId, $id, $previousStatus);
        $update->execute();
        if ($update->affected_rows !== 1) {
            $update->close();
            throw new RuntimeException('The ticket was already updated by another user. Refresh and review its latest status.');
        }
        $update->close();
        assert_ticket_status_persisted($conn, $id, $nextStatus);
        sla_sync_delivery_status($conn, $id, $nextStatus);

        $rejectedBy = trim((string)current_full_name()) ?: (string)current_username();
        if ($nextStatus === 'rejected') {
            $logDetails = "Ticket rejected before dispatch by {$rejectedBy} | Reason: {$rejectionReason}";
            $successMessage = 'Ticket rejected instantly. The sender and affected teams were notified.';
            $message = $t['ticket_no'] . " was rejected before dispatch by {$rejectedBy}. Reason: {$rejectionReason}";
        } else {
            $logDetails = "Delivery rejected during {$previousStatus} by {$rejectedBy} | Reason: {$rejectionReason} | Return required to {$senderLabel}";
            $successMessage = "Delivery rejected. It is now marked for return to {$senderLabel}, and all affected teams were notified.";
            $message = $t['ticket_no'] . " was rejected by {$rejectedBy} during " . ticket_status_label($previousStatus, $t) . ". It must be returned to {$senderLabel}. Reason: {$rejectionReason}";
        }
        notify_delivery_rejection_parties($conn, $t, $id, $message);

    } elseif ($action === 'confirm_return') {
        if (!can_confirm_returned_delivery($t)) {
            throw new RuntimeException('Only the original sending branch or ticketing department can confirm the returned item.');
        }
        if ($receiverName === '') throw new RuntimeException('Enter the full name of the person who received the returned item.');
        $update = $conn->prepare(
            "UPDATE tickets SET status='returned', return_receiver_name=?, return_received_by=?,
             return_received_at=NOW(), return_remarks=?
             WHERE id=? AND status='return_in_transit' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sisi', $receiverName, $currentUserId, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'returned');
        sla_sync_delivery_status($conn, $id, 'returned');

        $logDetails = "Returned item confirmed by {$senderLabel} | Physical receiver: {$receiverName}";
        $successMessage = 'Returned delivery confirmed. The rejection workflow is complete.';
        notify_delivery_final_destination($conn, $t, $id, $t['ticket_no'] . " return was confirmed by {$senderLabel}. Receiver: {$receiverName}.");
        notify_department_users($conn, $intermediaryDepartment, $id, $t['ticket_no'] . " return workflow was completed by {$senderLabel}.");

    } elseif ($action === 'mark_received') {
        if ($isThreeWay) throw new RuntimeException('This ticket must complete its receiving-point and final-destination workflow.');
        if ((string)$t['status'] !== 'in_transit') throw new RuntimeException('The sender must mark the ticket in transit before receipt.');
        if (!can_standard_receive($t)) throw new RuntimeException('Only the correct receiving side can complete this ticket.');
        if ($receiverName === '') throw new RuntimeException('Enter the full name of the physical receiver.');

        $update = $conn->prepare(
            "UPDATE tickets SET status='received', final_receiver_name=?, received_by=?, received_at=NOW(), remarks=?, department_receive_remarks=?
             WHERE id=? AND status='in_transit' AND is_archived=0
               AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        );
        $update->bind_param('sissi', $receiverName, $currentUserId, $remarks, $remarks, $id);
        $update->execute();
        if ($update->affected_rows !== 1) throw new RuntimeException('The ticket was already updated by another user.');
        $update->close();
        assert_ticket_status_persisted($conn, $id, 'received');
        sla_sync_delivery_status($conn, $id, 'received');
        $logDetails = "Direct final receipt | Physical receiver: {$receiverName}";
        $successMessage = 'Ticket received successfully.';
        notify_delivery_sender($conn, $t, $id, $t['ticket_no'] . " was received at {$finalLabel}. Physical receiver: {$receiverName}.");
    } else {
        throw new RuntimeException('Invalid ticket action.');
    }

    // Save proof files submitted with any workflow action.
    if (!empty($_FILES['attachments']['name'][0])) {
        foreach ($_FILES['attachments']['name'] as $i => $name) {
            if ($_FILES['attachments']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            $singleFile = [
                'name' => $_FILES['attachments']['name'][$i], 'type' => $_FILES['attachments']['type'][$i],
                'tmp_name' => $_FILES['attachments']['tmp_name'][$i], 'error' => $_FILES['attachments']['error'][$i],
                'size' => $_FILES['attachments']['size'][$i],
            ];
            $errors = validate_upload($singleFile, $ALLOWED_UPLOAD_TYPES, $MAX_UPLOAD_SIZE_BYTES);
            if (!empty($errors)) throw new RuntimeException(implode(' ', $errors));
            $storedName = store_upload($singleFile, $id);
            if (!$storedName) throw new RuntimeException('A proof attachment could not be stored.');
            $storedProofPaths[] = __DIR__ . '/uploads/tickets/' . $id . '/' . $storedName;
            $fileStmt = $conn->prepare('INSERT INTO ticket_attachments (ticket_id, original_name, stored_name, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)');
            $origName = $singleFile['name'];
            $fileSize = (int)$singleFile['size'];
            $fileStmt->bind_param('issii', $id, $origName, $storedName, $fileSize, $currentUserId);
            $fileStmt->execute();
            $fileStmt->close();
        }
    }

    log_activity($conn, 'status_change', (string)$t['ticket_no'], $logDetails . ' | Recorded at: ' . $nowLabel);
    $conn->commit();
    $_SESSION['ticket_success'] = $successMessage;
    header('Location: ticket_details.php?id=' . $id . '&updated=1');
    exit();
} catch (Throwable $error) {
    $conn->rollback();
    foreach ($storedProofPaths as $storedProofPath) {
        if (is_string($storedProofPath) && is_file($storedProofPath)) @unlink($storedProofPath);
    }
    $_SESSION['ticket_error'] = $error->getMessage();
    header('Location: ticket_details.php?id=' . $id . '&error=1');
    exit();
}
?>
