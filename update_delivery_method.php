<?php
/* =====================================================================
   FILE: update_delivery_method.php
   PURPOSE: Assign or change a delivery method separately from ticket creation.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/ticket_option_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_ticket_operator();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ticket) {
    die('Ticket not found.');
}
if (ticket_is_followup($ticket)) {
    $_SESSION['ticket_error'] = 'Follow-ups do not use a delivery method. Open the parent ticket to manage the actual delivery method.';
    header('Location: ticket_details.php?id=' . $id);
    exit();
}
if (!user_can_view_ticket($ticket) || !can_update_delivery_method($ticket)) {
    $_SESSION['ticket_error'] = 'You do not have permission to change the delivery method for this ticket.';
    header('Location: ticket_details.php?id=' . $id);
    exit();
}

$error = '';
$activeMethods = ticket_option_values($conn, 'delivery_method', true);
$currentMethod = trim((string)($ticket['delivery_method'] ?? ''));
$currentActive = $currentMethod !== '' && ticket_option_is_active($conn, 'delivery_method', $currentMethod);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } else {
        $method = trim((string)($_POST['delivery_method'] ?? ''));
        if ($method === '' && (string)$ticket['status'] !== 'pending') {
            $error = 'Choose an active delivery method. A dispatched ticket cannot have its delivery method cleared.';
        } elseif ($method !== '' && !ticket_option_is_active($conn, 'delivery_method', $method)) {
            $error = 'Select an active delivery method.';
        } else {
            $hasUpdatedBy = ticket_table_column_exists($conn, 'delivery_method_updated_by');
            $hasUpdatedAt = ticket_table_column_exists($conn, 'delivery_method_updated_at');
            if ($hasUpdatedBy && $hasUpdatedAt) {
                $update = $conn->prepare('UPDATE tickets SET delivery_method = ?, delivery_method_updated_by = ?, delivery_method_updated_at = NOW(), updated_at = NOW() WHERE id = ?');
                $userId = (int)current_user_id();
                $update->bind_param('sii', $method, $userId, $id);
            } else {
                $update = $conn->prepare('UPDATE tickets SET delivery_method = ?, updated_at = NOW() WHERE id = ?');
                $update->bind_param('si', $method, $id);
            }
            if (!$update || !$update->execute()) {
                $error = $update ? $update->error : $conn->error;
            } else {
                $update->close();
                $label = $method !== '' ? $method : 'Not assigned';
                log_activity($conn, 'update_delivery_method', (string)$ticket['ticket_no'], 'Delivery method changed from ' . ($currentMethod !== '' ? $currentMethod : 'Not assigned') . ' to ' . $label . '.');

                $message = $ticket['ticket_no'] . ' delivery method was updated to ' . $label . '.';
                $direction = (string)$ticket['direction'];
                if ($direction === 'branch_to_ho') {
                    notify_branch_users($conn, (string)$ticket['sender_branch'], $id, $message);
                    notify_department_users($conn, 'Admin', $id, $message);
                    notify_department_users($conn, (string)$ticket['dept_tag'], $id, $message);
                } elseif ($direction === 'ho_to_branch') {
                    notify_department_users($conn, (string)$ticket['dept_tag'], $id, $message);
                    notify_department_users($conn, ticket_stock_management_department(), $id, $message);
                    notify_branch_users($conn, (string)$ticket['receiver_branch'], $id, $message);
                } elseif ($direction === 'department_to_department') {
                    notify_department_users($conn, (string)$ticket['sender_branch'], $id, $message);
                    notify_department_users($conn, (string)$ticket['receiver_branch'], $id, $message);
                } else {
                    notify_branch_users($conn, (string)$ticket['sender_branch'], $id, $message);
                    notify_branch_users($conn, (string)$ticket['receiver_branch'], $id, $message);
                }

                $_SESSION['ticket_success'] = 'Delivery method updated successfully.';
                header('Location: ticket_details.php?id=' . $id);
                exit();
            }
        }
    }
}

$pageTitle = 'Delivery Method - ' . $ticket['ticket_no'];
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-truck"></i></div><div><h1 class="page-title">Set Delivery Method</h1><div class="page-subtitle"><?= htmlspecialchars($ticket['ticket_no']) ?> · choose the currently available courier, driver, or delivery team.</div></div></div>
  <div class="page-hero-actions"><a href="ticket_details.php?id=<?= $id ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Ticket</a></div>
</div>
<div class="row justify-content-center"><div class="col-xl-7"><div class="card p-4">
  <?php if ($error !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($currentMethod !== '' && !$currentActive): ?><div class="alert alert-warning"><i class="bi bi-exclamation-circle"></i> The current method <strong><?= htmlspecialchars($currentMethod) ?></strong> is inactive or unavailable. Choose another active method before dispatch.</div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="id" value="<?= $id ?>">
    <div class="mb-3"><label class="form-label">Delivery Method</label><select name="delivery_method" class="form-select">
      <option value="">-- Not assigned yet --</option>
      <?php foreach ($activeMethods as $method): ?><option value="<?= htmlspecialchars($method) ?>" <?= strcasecmp($currentMethod, $method) === 0 ? 'selected' : '' ?>><?= htmlspecialchars($method) ?></option><?php endforeach; ?>
    </select><div class="form-text">You may create the ticket first, then assign or change the delivery method while the ticket is active.</div></div>
    <div class="alert alert-info small"><i class="bi bi-info-circle"></i> A ticket cannot be marked in transit until an active delivery method is assigned.</div>
    <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Save Delivery Method</button>
  </form>
</div></div></div>
<?php require_once 'includes/footer.php'; ?>
