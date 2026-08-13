<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/work_ticket_helper.php';
require_once __DIR__ . '/includes/notification_helper.php';
require_once __DIR__ . '/includes/activity_logger.php';
require_once __DIR__ . '/includes/sla_helper.php';
require_ticket_operator();

$id = (int)($_POST['id'] ?? 0);
$back = 'work_ticket_details.php?id=' . $id;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['work_ticket_error'] = 'Your security token expired. Reload the ticket and try again.';
    header('Location: ' . $back);
    exit;
}

$requestedStatus = trim((string)($_POST['status'] ?? ''));
$notes = trim((string)($_POST['notes'] ?? ''));
if ($id <= 0 || $requestedStatus === '') {
    $_SESSION['work_ticket_error'] = 'Invalid ticket workflow request.';
    header('Location: ' . $back);
    exit;
}

$conn->begin_transaction();
try {
    $access = work_ticket_access_where('wt');
    $sql = "SELECT wt.*, u.email AS creator_email
            FROM work_tickets wt
            LEFT JOIN users u ON u.id = wt.created_by_user_id
            WHERE wt.id = ? AND {$access['sql']} LIMIT 1 FOR UPDATE";
    $params = array_merge([$id], $access['params']);
    $types = 'i' . $access['types'];
    $lock = $conn->prepare($sql);
    if (!$lock) throw new RuntimeException('The ticket could not be locked for update.');
    work_ticket_bind($lock, $types, $params);
    $lock->execute();
    $ticket = $lock->get_result()->fetch_assoc();
    $lock->close();

    if (!$ticket || !work_ticket_can_view($ticket)) {
        throw new RuntimeException('Ticket not found or outside your assigned scope.');
    }
    if ((int)($ticket['is_archived'] ?? 0) === 1) {
        throw new RuntimeException('Archived tickets cannot be updated.');
    }

    $currentStatus = work_ticket_effective_status($ticket);
    $assignedUser = (int)current_user_id();
    $assignedName = trim((string)current_full_name()) ?: (string)current_username();

    if ($requestedStatus === 'rejected') {
        if (!work_ticket_can_reject($ticket)) {
            throw new RuntimeException('Your account cannot reject this ticket at its current stage.');
        }
        if (mb_strlen($notes) < 5) {
            throw new RuntimeException('Enter a clear rejection reason of at least five characters.');
        }
        if (mb_strlen($notes) > 1000) {
            throw new RuntimeException('The rejection reason must not exceed 1,000 characters.');
        }

        if (work_ticket_rejection_schema_ready($conn)) {
            $stmt = $conn->prepare(
                "UPDATE work_tickets
                 SET status='rejected', assigned_to_user_id=?, assigned_to_name=?,
                     rejection_reason=?, rejected_by_user_id=?, rejected_by_name=?, rejected_at=NOW(),
                     resolution_notes=CASE WHEN COALESCE(resolution_notes,'')='' THEN ? ELSE resolution_notes END, completed_at=NOW(), updated_at=NOW()
                 WHERE id=? AND status=? AND is_archived=0"
            );
            if (!$stmt) throw new RuntimeException('The rejection update could not be prepared.');
            $rawCurrentStatus = (string)$ticket['status'];
            $stmt->bind_param('ississis', $assignedUser, $assignedName, $notes, $assignedUser, $assignedName, $notes, $id, $rawCurrentStatus);
        } else {
            // Backward-compatible fallback: the ticket still works on an older
            // database and displays as Rejected through the helper functions.
            $legacyPreviousNotes = trim((string)($ticket['resolution_notes'] ?? ''));
            $legacyNotes = "[REJECTED]\nReason: {$notes}\nRejected by: {$assignedName}"
                . ($legacyPreviousNotes !== '' ? "\n\nPrevious workflow notes:\n{$legacyPreviousNotes}" : '');
            $stmt = $conn->prepare(
                "UPDATE work_tickets
                 SET status='cancelled', assigned_to_user_id=?, assigned_to_name=?,
                     resolution_notes=?, completed_at=NOW(), updated_at=NOW()
                 WHERE id=? AND status=? AND is_archived=0"
            );
            if (!$stmt) throw new RuntimeException('The compatibility rejection update could not be prepared.');
            $rawCurrentStatus = (string)$ticket['status'];
            $stmt->bind_param('issis', $assignedUser, $assignedName, $legacyNotes, $id, $rawCurrentStatus);
        }

        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            $stmt->close();
            throw new RuntimeException('Another user already changed this ticket. Refresh and review its latest status.');
        }
        $stmt->close();

        sla_sync_work_status($conn, $id, 'rejected');
        $message = "{$ticket['ticket_no']} was rejected by {$assignedName}. Reason: {$notes}";
        work_ticket_notify_source($conn, $ticket, $id, $message, 'rejected');
        log_activity($conn, 'reject_' . $ticket['module_type'] . '_ticket', (string)$ticket['ticket_no'], $message);
        $conn->commit();
        $_SESSION['work_ticket_success'] = 'Ticket rejected instantly. The requester and affected source team were notified.';
        header('Location: ' . $back . '&rejected=1');
        exit;
    }

    if (!work_ticket_can_manage($ticket)) {
        throw new RuntimeException('Only the assigned target department or an authorized administrator can update this workflow.');
    }
    if (!in_array($requestedStatus, work_ticket_allowed_transitions($currentStatus), true)) {
        throw new RuntimeException('The selected status is not a valid next step from ' . work_ticket_status_label($currentStatus) . '.');
    }

    $notesRequired = in_array($requestedStatus, ['waiting_requester', 'completed', 'cancelled'], true);
    if ($notesRequired && mb_strlen($notes) < 5) {
        throw new RuntimeException('Add a clear note of at least five characters for this workflow action.');
    }
    if (mb_strlen($notes) > 5000) {
        throw new RuntimeException('Workflow notes must not exceed 5,000 characters.');
    }

    $rawCurrentStatus = (string)$ticket['status'];
    $terminal = in_array($requestedStatus, ['completed', 'cancelled'], true);
    $completedAtSql = $terminal ? 'NOW()' : 'NULL';
    $stmt = $conn->prepare(
        "UPDATE work_tickets
         SET status=?, assigned_to_user_id=?, assigned_to_name=?,
             resolution_notes=CASE WHEN ? <> '' THEN ? ELSE resolution_notes END,
             completed_at={$completedAtSql}, updated_at=NOW()
         WHERE id=? AND status=? AND is_archived=0"
    );
    if (!$stmt) throw new RuntimeException('The workflow update could not be prepared.');
    $stmt->bind_param('sisssis', $requestedStatus, $assignedUser, $assignedName, $notes, $notes, $id, $rawCurrentStatus);
    $stmt->execute();
    if ($stmt->affected_rows !== 1) {
        $stmt->close();
        throw new RuntimeException('Another user already changed this ticket. Refresh and review its latest status.');
    }
    $stmt->close();

    sla_sync_work_status($conn, $id, $requestedStatus);
    $label = work_ticket_status_label($requestedStatus);
    $message = "{$ticket['ticket_no']} status changed to {$label} by {$assignedName}." . ($notes !== '' ? " Notes: {$notes}" : '');
    $event = $requestedStatus === 'completed' ? 'completed' : ($requestedStatus === 'cancelled' ? 'cancelled' : 'update');
    work_ticket_notify_source($conn, $ticket, $id, $message, $event);
    log_activity($conn, 'update_' . $ticket['module_type'] . '_ticket', (string)$ticket['ticket_no'], $message);

    $conn->commit();
    $_SESSION['work_ticket_success'] = 'Ticket workflow updated to ' . $label . '.';
    header('Location: ' . $back . '&updated=1');
    exit;
} catch (Throwable $error) {
    $conn->rollback();
    $_SESSION['work_ticket_error'] = $error->getMessage();
    header('Location: ' . $back . '&error=1');
    exit;
}
