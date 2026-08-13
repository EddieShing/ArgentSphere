<?php
/* =====================================================================
   FILE: create_followup_ticket.php
   PURPOSE: Creates a lightweight follow-up record under an active parent
            ticket. Follow-ups do not use the delivery workflow.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/upload_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/ticket_workflow.php';
require_ticket_operator();

$parentId = (int)($_GET['parent_id'] ?? $_POST['parent_id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $parentId);
$stmt->execute();
$parent = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$parent) {
    die('Parent ticket not found.');
}
if (!ticket_table_column_exists($conn, 'parent_ticket_id')) {
    die('Follow-up ticket fields are unavailable. Ask MIS to open System Debugger and repair the database schema.');
}
if (!user_can_view_ticket($parent) || !can_create_followup_ticket($parent)) {
    $_SESSION['ticket_error'] = 'Only an authorized participant in this active ticket can add a follow-up.';
    header('Location: ticket_details.php?id=' . $parentId);
    exit();
}

$error = '';
$itemDescription = trim((string)($_POST['item_description'] ?? ''));
$quantityRaw = trim((string)($_POST['quantity'] ?? ''));
$quantity = $quantityRaw === '' ? 1 : max(1, (int)$quantityRaw);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $error = 'Your session token expired. Refresh the page and try again.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($itemDescription === '') {
        $error = 'Enter the follow-up details.';
    }

    $uploadErrors = [];
    if (!empty($_FILES['attachments']['name'][0])) {
        foreach ($_FILES['attachments']['name'] as $i => $name) {
            $singleFile = [
                'name' => $_FILES['attachments']['name'][$i],
                'type' => $_FILES['attachments']['type'][$i],
                'tmp_name' => $_FILES['attachments']['tmp_name'][$i],
                'error' => $_FILES['attachments']['error'][$i],
                'size' => $_FILES['attachments']['size'][$i],
            ];
            $uploadErrors = array_merge($uploadErrors, validate_upload($singleFile, $ALLOWED_UPLOAD_TYPES, $MAX_UPLOAD_SIZE_BYTES));
        }
    }
    if ($error === '' && !empty($uploadErrors)) {
        $error = implode(' ', $uploadErrors);
    }

    if ($error === '') {
        $ticketNo = 'TCKT-PENDING-' . bin2hex(random_bytes(8));
        $createdBy = (int)current_user_id();
        $ticketedByName = trim((string)current_full_name());
        if ($ticketedByName === '') {
            $ticketedByName = trim((string)current_username());
        }

        $conn->begin_transaction();
        try {
            /*
             * Route fields are copied only so the same parent participants
             * retain access. They are not used as a second delivery route.
             */
            $insert = $conn->prepare(
                "INSERT INTO tickets
                 (parent_ticket_id, ticket_no, direction, sender_branch, receiver_branch, dept_tag,
                  ticketed_by_name, delivery_method, item_description, quantity, priority, status, created_by)
                 VALUES (?, ?, ?, ?, ?, ?, ?, '', ?, ?, 'normal', 'pending', ?)"
            );
            if (!$insert) {
                throw new RuntimeException($conn->error);
            }
            $direction = (string)$parent['direction'];
            $sender = (string)$parent['sender_branch'];
            $receiver = (string)$parent['receiver_branch'];
            $department = (string)$parent['dept_tag'];
            $insert->bind_param(
                'isssssssii',
                $parentId,
                $ticketNo,
                $direction,
                $sender,
                $receiver,
                $department,
                $ticketedByName,
                $itemDescription,
                $quantity,
                $createdBy
            );
            if (!$insert->execute()) {
                throw new RuntimeException($insert->error);
            }
            $newTicketId = (int)$insert->insert_id;
            $insert->close();

            $ticketNo = 'TCKT-' . str_pad((string)$newTicketId, 6, '0', STR_PAD_LEFT);
            $renumber = $conn->prepare('UPDATE tickets SET ticket_no = ? WHERE id = ?');
            $renumber->bind_param('si', $ticketNo, $newTicketId);
            if (!$renumber->execute()) {
                throw new RuntimeException($renumber->error);
            }
            $renumber->close();

            if (!empty($_FILES['attachments']['name'][0])) {
                foreach ($_FILES['attachments']['name'] as $i => $name) {
                    if ($_FILES['attachments']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $singleFile = [
                        'name' => $_FILES['attachments']['name'][$i],
                        'type' => $_FILES['attachments']['type'][$i],
                        'tmp_name' => $_FILES['attachments']['tmp_name'][$i],
                        'error' => $_FILES['attachments']['error'][$i],
                        'size' => $_FILES['attachments']['size'][$i],
                    ];
                    $storedName = store_upload($singleFile, $newTicketId);
                    if (!$storedName) {
                        throw new RuntimeException('An attachment could not be stored.');
                    }
                    $fileStmt = $conn->prepare('INSERT INTO ticket_attachments (ticket_id, original_name, stored_name, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)');
                    $originalName = $singleFile['name'];
                    $fileSize = (int)$singleFile['size'];
                    $fileStmt->bind_param('issii', $newTicketId, $originalName, $storedName, $fileSize, $createdBy);
                    if (!$fileStmt->execute()) {
                        throw new RuntimeException($fileStmt->error);
                    }
                    $fileStmt->close();
                }
            }

            log_activity($conn, 'create_followup_ticket', $ticketNo, 'Added as a lightweight follow-up under ' . $parent['ticket_no'] . '.');

            $message = $ticketNo . ' was added as a follow-up under ' . $parent['ticket_no'] . '. No delivery action is required for this follow-up.';
            if ($direction === 'branch_to_ho') {
                notify_branch_users($conn, $sender, $newTicketId, $message);
                notify_department_users($conn, 'Admin', $newTicketId, $message);
                notify_department_users($conn, $department, $newTicketId, $message);
            } elseif ($direction === 'ho_to_branch') {
                notify_department_users($conn, $department, $newTicketId, $message);
                notify_department_users($conn, ticket_stock_management_department(), $newTicketId, $message);
                notify_branch_users($conn, $receiver, $newTicketId, $message);
            } elseif ($direction === 'department_to_department') {
                notify_department_users($conn, $sender, $newTicketId, $message);
                notify_department_users($conn, $receiver, $newTicketId, $message);
            } else {
                notify_branch_users($conn, $sender, $newTicketId, $message);
                notify_branch_users($conn, $receiver, $newTicketId, $message);
            }

            $conn->commit();
            header('Location: ticket_details.php?id=' . $newTicketId . '&created=1&followup=1');
            exit();
        } catch (Throwable $exception) {
            $conn->rollback();
            $error = $exception->getMessage();
        }
    }
}

$pageTitle = 'Follow-up to ' . $parent['ticket_no'];
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-node-plus"></i></div>
    <div>
      <h1 class="page-title">Add Follow-up</h1>
      <div class="page-subtitle">Add a simple update under <?= htmlspecialchars($parent['ticket_no']) ?> without creating another delivery process.</div>
    </div>
  </div>
  <div class="page-hero-actions">
    <a href="ticket_details.php?id=<?= $parentId ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Parent Ticket</a>
  </div>
</div>
<div class="row g-4 align-items-start justify-content-center">
  <div class="col-xl-8">
    <div class="card p-4">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
      <div class="alert alert-primary border">
        <i class="bi bi-link-45deg"></i>
        This will stay under <strong><?= htmlspecialchars($parent['ticket_no']) ?></strong> as a normal follow-up. It will not have a delivery method, SLA, dispatch button, receiving confirmation, map, or three-step delivery process.
      </div>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <input type="hidden" name="parent_id" value="<?= $parentId ?>">
        <div class="mb-3">
          <label class="form-label">Follow-up Details <span class="text-danger">*</span></label>
          <textarea name="item_description" class="form-control" rows="5" required placeholder="Example: Missing document, correction, additional instruction, status clarification, or another concern related to the parent ticket."><?= htmlspecialchars($itemDescription) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Quantity <span class="text-muted small">(optional)</span></label>
          <input type="number" name="quantity" class="form-control" min="1" value="<?= $quantityRaw === '' ? '' : (int)$quantity ?>" placeholder="Leave blank when not applicable">
        </div>
        <div class="mb-3">
          <label class="form-label">Attachments <span class="text-muted small">(optional)</span></label>
          <input type="file" name="attachments[]" class="form-control" multiple>
          <div class="form-text">Maximum 10MB per file.</div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Follow-up</button>
      </form>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card p-4">
      <h5 class="mb-3">Parent Ticket</h5>
      <div class="d-flex flex-column gap-3 small">
        <div><span class="text-muted">Ticket</span><br><a href="ticket_details.php?id=<?= (int)$parent['id'] ?>"><strong><?= htmlspecialchars($parent['ticket_no']) ?></strong></a></div>
        <div><span class="text-muted">Delivery Status</span><br><span class="badge <?= ticket_status_class((string)$parent['status']) ?>"><?= htmlspecialchars(ticket_status_label((string)$parent['status'], $parent)) ?></span></div>
        <div><span class="text-muted">Original Details</span><br><?= nl2br(htmlspecialchars((string)$parent['item_description'])) ?></div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
