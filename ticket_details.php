<?php
/* =====================================================================
   FILE: ticket_details.php
   PURPOSE: Full ticket details, three-way workflow timeline, receiver
            identification, timestamps, proof attachments, and actions.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_once "includes/ticket_comment_helper.php";
require_once "includes/csrf.php";
require_once "includes/sla_helper.php";
require_once "includes/productivity_suite.php";
require_login();

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT t.*,
            creator.username AS created_by_name,
            final_user.username AS received_by_name,
            admin_receiver.username AS admin_received_account,
            admin_forwarder.username AS admin_forwarded_account,
            hub_receiver.username AS hub_received_account,
            hub_pickup.username AS hub_pickup_account,
            archiver.username AS archived_by_name,
            requester.username AS archive_requested_by_name,
            requester.full_name AS archive_requested_by_full_name,
            reviewer.username AS archive_reviewed_by_name,
            reviewer.full_name AS archive_reviewed_by_full_name,
            rejected_user.username AS rejected_by_name,
            rejected_user.full_name AS rejected_by_full_name,
            return_user.username AS return_received_by_name,
            return_user.full_name AS return_received_by_full_name
     FROM tickets t
     LEFT JOIN users creator ON t.created_by = creator.id
     LEFT JOIN users final_user ON t.received_by = final_user.id
     LEFT JOIN users admin_receiver ON t.admin_received_by = admin_receiver.id
     LEFT JOIN users admin_forwarder ON t.admin_forwarded_by = admin_forwarder.id
     LEFT JOIN users hub_receiver ON t.hub_received_by = hub_receiver.id
     LEFT JOIN users hub_pickup ON t.hub_picked_up_by = hub_pickup.id
     LEFT JOIN users archiver ON t.archived_by = archiver.id
     LEFT JOIN users requester ON t.archive_requested_by = requester.id
     LEFT JOIN users reviewer ON t.archive_reviewed_by = reviewer.id
     LEFT JOIN users rejected_user ON t.rejected_by = rejected_user.id
     LEFT JOIN users return_user ON t.return_received_by = return_user.id
     WHERE t.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$t = $result->fetch_assoc();

if (!$t) {
    die("Ticket not found.");
}

if (!user_can_view_ticket($t)) {
    die("Access denied: this ticket is outside your assigned branch or department.");
}

$followUpReady = ticket_table_column_exists($conn, 'parent_ticket_id');
$isFollowUpTicket = $followUpReady && ticket_is_followup($t);

$receivingCheckReady = ticket_table_column_exists($conn, 'receiving_check_status');
$receivingCheckStatus = $receivingCheckReady ? trim((string)($t['receiving_check_status'] ?? '')) : '';
$receivingCheckRecorded = $receivingCheckReady && ticket_receiving_check_is_recorded($t);
$receivingCheckAccount = '';
if ($receivingCheckReady && !empty($t['receiving_check_updated_by'])) {
    $checkUserStmt = $conn->prepare('SELECT username, full_name FROM users WHERE id = ?');
    $checkUserId = (int)$t['receiving_check_updated_by'];
    $checkUserStmt->bind_param('i', $checkUserId);
    $checkUserStmt->execute();
    $checkUser = $checkUserStmt->get_result()->fetch_assoc();
    $checkUserStmt->close();
    $receivingCheckAccount = trim((string)($checkUser['full_name'] ?? '')) !== ''
        ? (string)$checkUser['full_name']
        : (string)($checkUser['username'] ?? '');
}

$ticketSla = null;
$slaResolutionState = 'not_set';
$slaResponseState = 'not_set';
$slaState = 'not_set';
if (!$isFollowUpTicket && auth_can('sla')) {
    sla_initialize_delivery($conn, $id);
    $ticketSla = sla_get($conn, 'delivery', $id);
    $slaResolutionState = $ticketSla ? sla_state($ticketSla) : 'not_set';
    $slaResponseState = $ticketSla ? sla_response_state($ticketSla) : 'not_set';
    $slaState = $ticketSla ? sla_effective_state($ticketSla) : 'not_set';
}

$isThreeWay = is_three_way_ticket($t);
$isHubRoute = ticket_uses_branch_hub($t);
$hubName = ticket_branch_hub_name($t);
$deliveryBatchNo = ticket_delivery_batch_no($t);
$isArchived = ticket_is_archived($t);
$archiveRequestStatus = archive_request_status($t);
$archiveRequestPending = archive_request_is_pending($t);
$workflowStatusValid = is_valid_ticket_status((string)$t["status"]);
$canEditTicket = can_branch_edit_ticket($t);
$deliveryMethodActive = ticket_has_active_delivery_method($conn, $t);
$canUpdateDeliveryMethod = can_update_delivery_method($t);
$canCreateFollowup = $followUpReady && can_create_followup_ticket($t);
$canRequestArchive = can_branch_request_archive($t);
$canCancelArchiveRequest = can_branch_cancel_archive_request($t);
$canReviewArchiveRequest = can_review_archive_request($t);
$canRestoreTicket = can_restore_archived_ticket($t);
$canDispatchBeforeMethod = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && $t["status"] === "pending"
    && can_dispatch_ticket($t);
$canMarkTransit = $canDispatchBeforeMethod && $deliveryMethodActive;
$canHubReceive = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && can_hub_receive($t);
$canHubPickup = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && can_hub_pickup($t);
$canAdminReceive = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && $isThreeWay
    && $t["status"] === "in_transit"
    && is_ticket_intermediary_user($t);
$canUpdateReceivingCheck = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && $receivingCheckReady
    && can_update_receiving_check($t);
$canForward = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && $isThreeWay
    && $t["status"] === "admin_received"
    && is_ticket_intermediary_user($t)
    && (!$receivingCheckReady || $receivingCheckRecorded);
$canDepartmentReceive = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && $isThreeWay
    && $t["status"] === "in_transit_to_department"
    && is_final_receiver_user($t);
$canRejectDelivery = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && can_instant_reject_delivery($t);
$canConfirmReturn = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && can_confirm_returned_delivery($t);
$intermediaryLabel = ticket_intermediary_label($t);
$senderWorkflowLabel = ticket_sender_label($t);
$finalDestinationLabel = ticket_final_destination_label($t);
$directionLabel = ticket_direction_label((string)($t["direction"] ?? ""));
$finalTargetHeading = ($t["direction"] ?? "") === "branch_to_ho"
    ? "Final Target Department"
    : ((($t["direction"] ?? "") === "department_to_department") ? "Target Department" : "Final Target Branch");
$senderHeading = ($t["direction"] ?? "") === "ho_to_branch"
    ? "Ticketing Department"
    : ((($t["direction"] ?? "") === "department_to_department") ? "Sending Department" : "From (Sender)");
$canStandardReceive = !$isArchived
    && !$archiveRequestPending
    && $workflowStatusValid
    && !$isThreeWay
    && $t["status"] === "in_transit"
    && can_standard_receive($t);

$attStmt = $conn->prepare(
    "SELECT a.*, u.username AS uploaded_by_name
     FROM ticket_attachments a
     LEFT JOIN users u ON a.uploaded_by = u.id
     WHERE a.ticket_id = ?
     ORDER BY a.uploaded_at ASC"
);
$attStmt->bind_param("i", $id);
$attStmt->execute();
$attachments = $attStmt->get_result();

$ticketCommentsReady = ticket_comments_table_exists($conn);
$comments = [];
$feedbackEntityType = 'delivery';
$feedbackEntityId = $id;
$feedbackSummary = productivity_feedback_summary($conn, $feedbackEntityType, $feedbackEntityId);
$feedbackCurrent = productivity_user_feedback($conn, $feedbackEntityType, $feedbackEntityId, (int)current_user_id());
$feedbackCanSubmit = productivity_can_submit_delivery_feedback($t);
$commentCount = 0;
if ($ticketCommentsReady) {
    $commentStmt = $conn->prepare(
        "SELECT c.id, c.comment, c.created_at,
                u.username, u.full_name, u.role, u.branch, u.department
         FROM ticket_comments c
         INNER JOIN users u ON u.id = c.user_id
         WHERE c.ticket_id = ?
         ORDER BY c.id ASC"
    );
    if ($commentStmt) {
        $commentStmt->bind_param("i", $id);
        $commentStmt->execute();
        $commentResult = $commentStmt->get_result();
        while ($commentRow = $commentResult->fetch_assoc()) {
            $comments[] = $commentRow;
        }
        $commentCount = count($comments);
        $commentStmt->close();
    }
}

$parentTicket = null;
$followUpTickets = [];
$chainParentId = $id;
if ($followUpReady) {
    $parentTicketId = (int)($t['parent_ticket_id'] ?? 0);
    if ($parentTicketId > 0) {
        $parentStmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
        if ($parentStmt) {
            $parentStmt->bind_param('i', $parentTicketId);
            $parentStmt->execute();
            $candidateParent = $parentStmt->get_result()->fetch_assoc();
            $parentStmt->close();
            if ($candidateParent && user_can_view_ticket($candidateParent)) {
                $parentTicket = $candidateParent;
                $chainParentId = (int)$candidateParent['id'];
            }
        }
    }

    $followStmt = $conn->prepare('SELECT * FROM tickets WHERE parent_ticket_id = ? ORDER BY created_at ASC, id ASC');
    if ($followStmt) {
        $followStmt->bind_param('i', $chainParentId);
        $followStmt->execute();
        $followResult = $followStmt->get_result();
        while ($followRow = $followResult->fetch_assoc()) {
            if (user_can_view_ticket($followRow)) {
                $followUpTickets[] = $followRow;
            }
        }
        $followStmt->close();
    }
}

if ($isFollowUpTicket) {
    $pageTitle = 'Follow-up ' . $t['ticket_no'];
    require_once 'includes/header.php';
    $successMessage = $_SESSION['ticket_success'] ?? '';
    $errorMessage = $_SESSION['ticket_error'] ?? '';
    unset($_SESSION['ticket_success'], $_SESSION['ticket_error']);
    require 'includes/followup_ticket_view.php';
    require_once 'includes/footer.php';
    exit();
}

function fetch_branch_coords(mysqli $conn, string $branchName): array {
    $coordStmt = $conn->prepare("SELECT lat, lng FROM branch_locations WHERE LOWER(branch) = LOWER(?)");
    $coordStmt->bind_param("s", $branchName);
    $coordStmt->execute();
    $row = $coordStmt->get_result()->fetch_assoc();
    $coordStmt->close();

    if ($row) {
        return ["lat" => (float)$row["lat"], "lng" => (float)$row["lng"], "pinned" => true];
    }
    if (strcasecmp($branchName, "Head Office") === 0) {
        return ["lat" => 14.6091, "lng" => 121.0223, "pinned" => false];
    }
    return ["lat" => 14.5995, "lng" => 120.9842, "pinned" => false];
}

$senderCoords = fetch_branch_coords($conn, $t["sender_branch"]);
$receiverCoords = fetch_branch_coords($conn, $t["receiver_branch"]);
$hubCoords = $isHubRoute ? fetch_branch_coords($conn, $hubName) : null;
$mapReady = $senderCoords["pinned"] && $receiverCoords["pinned"]
    && (!$isHubRoute || ($hubCoords && $hubCoords["pinned"]));

$statusOrder = [
    "pending" => 0,
    "in_transit" => 1,
    "hub_received" => 2,
    "admin_received" => 2,
    "in_transit_to_department" => 3,
    "received" => 4,
    "rejected" => 5,
    "return_in_transit" => 5,
    "returned" => 6,
];
$currentStep = $statusOrder[$t["status"]] ?? -1;

$pageTitle = "Ticket " . $t["ticket_no"];
require_once "includes/header.php";

$successMessage = $_SESSION["ticket_success"] ?? "";
$errorMessage = $_SESSION["ticket_error"] ?? "";
unset($_SESSION["ticket_success"], $_SESSION["ticket_error"]);
?>

<?php if (isset($_GET["created"])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= isset($_GET['followup']) ? 'Follow-up ticket created successfully.' : 'Ticket created successfully.' ?></div>
<?php endif; ?>
<?php if ($successMessage !== ""): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($successMessage) ?></div>
<?php elseif (isset($_GET["updated"])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> Ticket status updated.</div>
<?php endif; ?>
<?php if ($errorMessage !== ""): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>
<?php if (!$workflowStatusValid): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle"></i>
    This ticket has an invalid workflow status caused by an outdated database status field.
    The workflow record is incomplete. Ask MIS to run <strong>System Debugger</strong> and repair the affected database fields.
  </div>
<?php endif; ?>
<?php if ($archiveRequestPending): ?>
  <div class="alert alert-warning border d-flex flex-wrap justify-content-between align-items-start gap-2">
    <div>
      <div class="fw-semibold"><i class="bi bi-shield-exclamation"></i> Archive Request Awaiting Admin Review</div>
      <div class="small">
        The ticket is already hidden from active queues and reports. Admin must approve the archive or reject it and restore the ticket to Pending.
        <?php if (!empty($t["archive_request_reason"])): ?>
          <br><strong>Branch reason:</strong> <?= htmlspecialchars($t["archive_request_reason"]) ?>
        <?php endif; ?>
      </div>
    </div>
    <?php if (is_admin_receiving_user()): ?>
      <a href="archive_requests.php" class="btn btn-warning btn-sm"><i class="bi bi-shield-check"></i> Open Review Queue</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if (in_array((string)$t['status'], ['rejected', 'return_in_transit', 'returned'], true) && trim((string)($t['rejection_reason'] ?? '')) !== ''): ?>
  <div class="alert alert-danger border d-flex flex-wrap justify-content-between align-items-start gap-3">
    <div>
      <div class="fw-semibold"><i class="bi bi-x-octagon-fill"></i> Ticket Rejected</div>
      <div class="small mt-1"><strong>Reason:</strong> <?= nl2br(htmlspecialchars((string)$t['rejection_reason'])) ?></div>
      <div class="small mt-1 text-muted">
        Rejected by <?= htmlspecialchars(trim((string)($t['rejected_by_full_name'] ?? '')) ?: (string)($t['rejected_by_name'] ?? 'Authorized receiver')) ?>
        <?= !empty($t['rejected_at']) ? 'on ' . date('M d, Y g:i A', strtotime((string)$t['rejected_at'])) : '' ?>.
      </div>
    </div>
    <span class="badge <?= ticket_status_class((string)$t['status']) ?>"><?= htmlspecialchars(ticket_status_label((string)$t['status'], $t)) ?></span>
  </div>
<?php endif; ?>

<?php if ($isArchived): ?>
  <div class="alert alert-secondary border d-flex flex-wrap justify-content-between align-items-start gap-2">
    <div>
      <div class="fw-semibold"><i class="bi bi-archive"></i> Archived Ticket</div>
      <div class="small">
        This ticket is hidden from active dashboards and receiving queues.
        <?php if (!empty($t["archive_reason"])): ?>
          <br><strong>Reason:</strong> <?= htmlspecialchars($t["archive_reason"]) ?>
        <?php endif; ?>
      </div>
    </div>
    <a href="<?= is_department() ? 'archive_requests.php' : 'view_tickets.php?visibility=archived' ?>" class="btn btn-outline-secondary btn-sm">
      <?= is_department() ? 'Archive Review History' : 'View Archived Only' ?>
    </a>
  </div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-xxl-11 col-xl-12">
    <div class="card ticket-detail-shell p-0">

      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 ticket-detail-header">
        <div>
          <div class="ticket-detail-number"><?= htmlspecialchars($t["ticket_no"]) ?></div>
          <div class="ticket-detail-meta">
          <span class="badge badge-status <?= ticket_status_class($t["status"]) ?>">
            <i class="bi <?= ticket_status_icon($t["status"]) ?>"></i>
            <?= htmlspecialchars(ticket_status_label($t["status"], $t)) ?>
          </span>
          <?php if ($ticketSla): ?>
            <span class="badge <?= sla_priority_class((string)$ticketSla['priority']) ?> ms-1"><?= htmlspecialchars(sla_priority_label((string)$ticketSla['priority'])) ?> Priority</span>
            <span class="badge <?= sla_state_class($slaState) ?> ms-1"><i class="bi <?= sla_state_icon($slaState) ?>"></i> <?= htmlspecialchars(sla_state_label($slaState)) ?></span>
          <?php endif; ?>
          <?php if ($deliveryBatchNo !== ''): ?>
            <a class="badge bg-info-subtle text-info-emphasis border ms-1 text-decoration-none" href="view_tickets.php?batch=<?= urlencode($deliveryBatchNo) ?>"><i class="bi bi-collection"></i> Batch <?= htmlspecialchars($deliveryBatchNo) ?></a>
          <?php endif; ?>
          <?php if ($isHubRoute): ?>
            <span class="badge bg-primary-subtle text-primary-emphasis border ms-1"><i class="bi bi-building"></i> Branch Hub Route: <?= htmlspecialchars($senderWorkflowLabel) ?> → <?= htmlspecialchars($hubName) ?> Hub → <?= htmlspecialchars($finalDestinationLabel) ?></span>
            <?php if (!empty($t['hub_received_at'])): ?><span class="badge bg-success-subtle text-success-emphasis border ms-1"><i class="bi bi-box-arrow-in-down"></i> Hub Drop-off Confirmed</span><?php endif; ?>
          <?php endif; ?>
          <?php if ($isThreeWay): ?>
            <span class="badge bg-light text-dark border ms-1"><?= htmlspecialchars(($t["direction"] ?? "") === "ho_to_branch" ? "Three-Step Department → Stock Management Receiving → Branch" : "Three-Step Branch → Admin Receiving → Department") ?></span>
            <?php if (!empty($t['admin_received_at'])): ?>
              <span class="badge bg-success-subtle text-success-emphasis border ms-1"><i class="bi bi-box-arrow-in-down"></i> Physically Received</span>
            <?php endif; ?>
            <?php if ($receivingCheckRecorded): ?>
              <span class="badge <?= ticket_receiving_check_class($receivingCheckStatus) ?> ms-1"><i class="bi <?= ticket_receiving_check_icon($receivingCheckStatus) ?>"></i> <?= htmlspecialchars(ticket_receiving_check_label($receivingCheckStatus)) ?></span>
            <?php endif; ?>
          <?php endif; ?>
          <?php if ($isFollowUpTicket): ?>
            <span class="badge bg-primary text-white border ms-1"><i class="bi bi-node-plus"></i> Follow-up Ticket</span>
          <?php endif; ?>
          <?php if ($parentTicket): ?>
            <a class="badge bg-primary-subtle text-primary-emphasis border ms-1 text-decoration-none" href="ticket_details.php?id=<?= (int)$parentTicket['id'] ?>"><i class="bi bi-link-45deg"></i> Parent <?= htmlspecialchars($parentTicket['ticket_no']) ?></a>
          <?php endif; ?>
          <?php if (!empty($followUpTickets)): ?>
            <span class="badge bg-info-subtle text-info-emphasis border ms-1"><i class="bi bi-diagram-2"></i> <?= count($followUpTickets) ?> linked follow-up<?= count($followUpTickets) === 1 ? '' : 's' ?></span>
          <?php endif; ?>
          <?php if ($isArchived): ?>
            <span class="badge bg-secondary ms-1"><i class="bi bi-skip-forward-fill"></i> Archived</span>
          <?php elseif ($archiveRequestPending): ?>
            <span class="badge bg-warning text-dark ms-1"><i class="bi bi-shield-exclamation"></i> Archive Review Pending</span>
          <?php elseif ($archiveRequestStatus === "rejected"): ?>
            <span class="badge bg-light text-dark border ms-1"><i class="bi bi-x-circle"></i> Archive Request Rejected</span>
          <?php endif; ?>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($canCreateFollowup): ?>
            <a href="create_followup_ticket.php?parent_id=<?= (int)$t['id'] ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-node-plus"></i> Add Follow-up</a>
          <?php endif; ?>
          <?php if ($canUpdateDeliveryMethod): ?>
            <a href="update_delivery_method.php?id=<?= (int)$t['id'] ?>" class="btn <?= $deliveryMethodActive ? 'btn-outline-primary' : 'btn-warning' ?> btn-sm"><i class="bi bi-truck"></i> <?= trim((string)$t['delivery_method']) !== '' ? 'Change Method' : 'Set Delivery Method' ?></a>
          <?php endif; ?>
          <?php if ($canEditTicket): ?>
            <a href="edit_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-primary btn-sm">
              <i class="bi bi-pencil-square"></i> Edit Ticket
            </a>
          <?php endif; ?>
          <a href="<?= $isArchived && is_department() ? 'archive_requests.php' : 'view_tickets.php' . ($isArchived ? '?visibility=archived' : '') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back to list
          </a>
        </div>
      </div>

      <div class="p-4"><div class="row g-4">
        <div class="col-lg-7 ticket-info-panel">
          <h6 class="section-title mb-3"><i class="bi bi-card-text text-primary me-1"></i> Ticket Information</h6>
          <div class="table-responsive">
            <table class="table table-borderless align-middle mb-4 ticket-info-table">
              <tr>
                <th style="width:190px;">Direction</th>
                <td><?= htmlspecialchars($directionLabel) ?></td>
              </tr>
              <?php if ($deliveryBatchNo !== ''): ?>
                <tr><th>Delivery Batch</th><td><a href="view_tickets.php?batch=<?= urlencode($deliveryBatchNo) ?>" class="text-decoration-none"><span class="badge bg-info-subtle text-info-emphasis border"><i class="bi bi-collection"></i> <?= htmlspecialchars($deliveryBatchNo) ?></span></a><div class="small text-muted mt-1">Open the batch to view every destination ticket included in the same hub drop-off.</div></td></tr>
              <?php endif; ?>
              <tr><th><?= htmlspecialchars($senderHeading) ?></th><td><?= htmlspecialchars($senderWorkflowLabel) ?></td></tr>
              <?php if ($isHubRoute): ?>
                <tr><th>Dedicated Branch Hub</th><td><span class="badge bg-primary-subtle text-primary-emphasis border"><i class="bi bi-building"></i> <?= htmlspecialchars($hubName) ?> Hub</span></td></tr>
                <tr><th>Delivery Type</th><td>Hub drop-off with destination-branch pickup</td></tr>
              <?php elseif ($isThreeWay): ?>
                <tr><th>First Receiving Point</th><td><?= htmlspecialchars($intermediaryLabel) ?></td></tr>
              <?php else: ?>
                <tr><th>Delivery Type</th><td>Direct delivery</td></tr>
              <?php endif; ?>
              <tr>
                <th><?= htmlspecialchars($finalTargetHeading) ?></th>
                <td><span class="badge bg-purple" style="background:#6f42c1;"><?= htmlspecialchars($finalDestinationLabel) ?></span></td>
              </tr>
              <tr><th>Name</th><td><?= !empty($t["ticketed_by_name"]) ? htmlspecialchars($t["ticketed_by_name"]) : "—" ?></td></tr>
              <tr>
                <th>Delivery Method</th>
                <td>
                  <?php if ($isFollowUpTicket): ?>
                    <span class="badge bg-primary-subtle text-primary-emphasis border"><i class="bi bi-link-45deg"></i> Not required — covered by parent ticket</span>
                    <?php if ($parentTicket && trim((string)($parentTicket['delivery_method'] ?? '')) !== ''): ?>
                      <div class="small text-muted mt-1">Parent method: <?= htmlspecialchars((string)$parentTicket['delivery_method']) ?></div>
                    <?php endif; ?>
                  <?php elseif (trim((string)$t['delivery_method']) === ''): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border">Not assigned yet</span>
                  <?php elseif (!$deliveryMethodActive): ?>
                    <span class="badge bg-danger-subtle text-danger-emphasis border"><?= htmlspecialchars($t['delivery_method']) ?> · Inactive</span>
                  <?php else: ?>
                    <span class="badge bg-success-subtle text-success-emphasis border"><?= htmlspecialchars($t['delivery_method']) ?></span>
                  <?php endif; ?>
                  <?php if ($canUpdateDeliveryMethod): ?><a class="small ms-2" href="update_delivery_method.php?id=<?= (int)$t['id'] ?>">Change</a><?php endif; ?>
                </td>
              </tr>
              <?php if ($parentTicket): ?><tr><th>Parent Ticket</th><td><a href="ticket_details.php?id=<?= (int)$parentTicket['id'] ?>"><?= htmlspecialchars($parentTicket['ticket_no']) ?></a></td></tr><?php endif; ?>
              <tr><th>Item Description</th><td><?= nl2br(htmlspecialchars($t["item_description"])) ?></td></tr>
              <tr><th>Quantity</th><td><?= (int)$t["quantity"] ?></td></tr>
              <?php if (productivity_column_exists($conn, 'tickets', 'assigned_to_name')): ?><tr><th>Assigned Owner</th><td><?= trim((string)($t['assigned_to_name'] ?? '')) !== '' ? htmlspecialchars((string)$t['assigned_to_name']) : '<span class="text-muted">Unassigned</span>' ?></td></tr><?php endif; ?>
              <tr><th>Created By Account</th><td><?= htmlspecialchars($t["created_by_name"] ?? "—") ?></td></tr>
              <tr><th>Date Created</th><td><?= date("M d, Y g:i A", strtotime($t["created_at"])) ?></td></tr>
              <?php if (!empty($t["updated_at"])): ?>
                <tr><th>Last Updated</th><td><?= date("M d, Y g:i A", strtotime($t["updated_at"])) ?></td></tr>
              <?php endif; ?>
              <?php if ($archiveRequestStatus !== "none"): ?>
                <tr>
                  <th>Archive Review</th>
                  <td>
                    <span class="badge <?= $archiveRequestPending ? 'bg-warning text-dark' : ($archiveRequestStatus === 'approved' ? 'bg-danger' : ($archiveRequestStatus === 'rejected' ? 'bg-secondary' : 'bg-info text-dark')) ?>">
                      <?= htmlspecialchars(archive_request_status_label($archiveRequestStatus)) ?>
                    </span>
                  </td>
                </tr>
                <tr>
                  <th>Requested By</th>
                  <td><?= htmlspecialchars($t["archive_requested_by_full_name"] ?: $t["archive_requested_by_name"] ?: "—") ?></td>
                </tr>
                <tr>
                  <th>Request Date</th>
                  <td><?= !empty($t["archive_requested_at"]) ? date("M d, Y g:i A", strtotime($t["archive_requested_at"])) : "—" ?></td>
                </tr>
                <tr><th>Request Reason</th><td><?= nl2br(htmlspecialchars($t["archive_request_reason"] ?? "—")) ?></td></tr>
                <?php if (!empty($t["archive_reviewed_at"])): ?>
                  <tr>
                    <th>Reviewed By</th>
                    <td><?= htmlspecialchars($t["archive_reviewed_by_full_name"] ?: $t["archive_reviewed_by_name"] ?: "—") ?></td>
                  </tr>
                  <tr><th>Review Date</th><td><?= date("M d, Y g:i A", strtotime($t["archive_reviewed_at"])) ?></td></tr>
                  <tr><th>Review Remarks</th><td><?= nl2br(htmlspecialchars($t["archive_review_remarks"] ?? "—")) ?></td></tr>
                <?php endif; ?>
              <?php endif; ?>
              <?php if ($isArchived): ?>
                <tr><th>Archived By</th><td><?= htmlspecialchars($t["archived_by_name"] ?? "—") ?></td></tr>
                <tr><th>Date Archived</th><td><?= !empty($t["archived_at"]) ? date("M d, Y g:i A", strtotime($t["archived_at"])) : "—" ?></td></tr>
                <tr><th>Archive Reason</th><td><?= nl2br(htmlspecialchars($t["archive_reason"] ?? "—")) ?></td></tr>
              <?php endif; ?>
            </table>
          </div>

          <?php if ($isThreeWay): ?>
            <div class="border rounded p-3 mb-4 bg-light-subtle">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                  <h6 class="mb-1"><i class="bi bi-clipboard-check text-primary"></i> First Receiving Confirmation</h6>
                  <div class="small text-muted">Visible to the sender, <?= htmlspecialchars($intermediaryLabel) ?>, and <?= htmlspecialchars($finalDestinationLabel) ?>.</div>
                </div>
                <?php if (!empty($t['admin_received_at'])): ?>
                  <span class="badge bg-success-subtle text-success-emphasis border"><i class="bi bi-check-circle-fill"></i> Physical receipt confirmed</span>
                <?php else: ?>
                  <span class="badge bg-warning-subtle text-warning-emphasis border"><i class="bi bi-hourglass-split"></i> Waiting for physical receipt</span>
                <?php endif; ?>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="small text-uppercase text-muted fw-semibold mb-1">Physical Receipt</div>
                  <?php if (!empty($t['admin_received_at'])): ?>
                    <div class="fw-semibold"><?= htmlspecialchars($t['admin_receiver_name'] ?: '—') ?></div>
                    <div class="small text-muted">Recorded by <?= htmlspecialchars($t['admin_received_account'] ?: '—') ?> · <?= date('M d, Y g:i A', strtotime($t['admin_received_at'])) ?></div>
                  <?php else: ?>
                    <div class="text-muted small">The first receiving team has not yet confirmed the physical item.</div>
                  <?php endif; ?>
                </div>
                <div class="col-md-6">
                  <div class="small text-uppercase text-muted fw-semibold mb-1">Item / Pouch Check</div>
                  <?php if (!$receivingCheckReady): ?>
                    <span class="badge bg-danger-subtle text-danger-emphasis border">Database update required</span>
                  <?php elseif ($receivingCheckRecorded): ?>
                    <div><span class="badge <?= ticket_receiving_check_class($receivingCheckStatus) ?>"><i class="bi <?= ticket_receiving_check_icon($receivingCheckStatus) ?>"></i> <?= htmlspecialchars(ticket_receiving_check_label($receivingCheckStatus)) ?></span></div>
                    <div class="small text-muted mt-1"><?= htmlspecialchars(ticket_receiving_check_description($receivingCheckStatus)) ?></div>
                    <?php if (!empty($t['receiving_check_updated_at'])): ?><div class="small text-muted mt-1">Updated by <?= htmlspecialchars($receivingCheckAccount ?: $t['admin_received_account'] ?: '—') ?> · <?= date('M d, Y g:i A', strtotime($t['receiving_check_updated_at'])) ?></div><?php endif; ?>
                    <?php if (!empty($t['receiving_check_remarks'])): ?><div class="small mt-2"><strong>Check Notes:</strong> <?= nl2br(htmlspecialchars($t['receiving_check_remarks'])) ?></div><?php endif; ?>
                  <?php elseif (!empty($t['admin_received_at'])): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border"><i class="bi bi-exclamation-circle"></i> Not recorded yet</span>
                    <div class="small text-muted mt-1">The receiving team must record the check before forwarding this ticket.</div>
                  <?php else: ?>
                    <div class="text-muted small">This will be recorded together with physical receipt.</div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($isHubRoute): ?>
            <div class="border rounded p-3 mb-4 bg-primary-subtle">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                  <h6 class="mb-1"><i class="bi bi-building text-primary"></i> Dedicated Branch Hub Handover</h6>
                  <div class="small text-muted"><?= htmlspecialchars($hubName) ?> is the controlled drop-off and pickup point for this ticket.</div>
                </div>
                <span class="badge <?= !empty($t['hub_picked_up_at']) ? 'bg-success' : (!empty($t['hub_received_at']) ? 'bg-primary' : 'bg-warning text-dark') ?>">
                  <?= !empty($t['hub_picked_up_at']) ? 'Pickup Complete' : (!empty($t['hub_received_at']) ? 'Ready for Pickup' : 'Awaiting Hub Drop-off') ?>
                </span>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="small text-uppercase text-muted fw-semibold mb-1">Hub Drop-off Receipt</div>
                  <?php if (!empty($t['hub_received_at'])): ?>
                    <div class="fw-semibold"><?= htmlspecialchars($t['hub_receiver_name'] ?: '—') ?></div>
                    <div class="small text-muted">Recorded by <?= htmlspecialchars($t['hub_received_account'] ?: '—') ?> · <?= date('M d, Y g:i A', strtotime($t['hub_received_at'])) ?></div>
                    <?php if (!empty($t['hub_receive_remarks'])): ?><div class="small mt-2"><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t['hub_receive_remarks'])) ?></div><?php endif; ?>
                  <?php else: ?>
                    <div class="text-muted small">Waiting for <?= htmlspecialchars($hubName) ?> Hub to confirm that the physical item was dropped off.</div>
                  <?php endif; ?>
                </div>
                <div class="col-md-6">
                  <div class="small text-uppercase text-muted fw-semibold mb-1">Destination Branch Pickup</div>
                  <?php if (!empty($t['hub_picked_up_at'])): ?>
                    <div class="fw-semibold"><?= htmlspecialchars($t['hub_pickup_staff_name'] ?: '—') ?></div>
                    <div class="small text-muted">Recorded by <?= htmlspecialchars($t['hub_pickup_account'] ?: '—') ?> · <?= date('M d, Y g:i A', strtotime($t['hub_picked_up_at'])) ?></div>
                    <?php if (!empty($t['hub_pickup_remarks'])): ?><div class="small mt-2"><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t['hub_pickup_remarks'])) ?></div><?php endif; ?>
                  <?php elseif (!empty($t['hub_received_at'])): ?>
                    <div class="text-primary small fw-semibold">Ready for <?= htmlspecialchars($finalDestinationLabel) ?> to assign a staff member and claim this delivery.</div>
                  <?php else: ?>
                    <div class="text-muted small">Pickup stays locked until the hub records the drop-off.</div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($followUpReady && (!empty($followUpTickets) || $parentTicket)): ?>
            <div class="linked-ticket-panel border rounded p-3 mb-4 bg-light">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div><h6 class="mb-0"><i class="bi bi-diagram-2 text-primary"></i> Linked Ticket Chain</h6><div class="small text-muted mt-1">Follow-ups are simple linked records and do not run through the delivery workflow.</div></div>
                <?php if ($canCreateFollowup): ?><a class="btn btn-outline-primary btn-sm" href="create_followup_ticket.php?parent_id=<?= (int)$t['id'] ?>"><i class="bi bi-plus-circle"></i> Add Follow-up</a><?php endif; ?>
              </div>
              <?php if ($parentTicket): ?>
                <div class="small mb-2"><span class="text-muted">Parent:</span> <a href="ticket_details.php?id=<?= (int)$parentTicket['id'] ?>"><strong><?= htmlspecialchars($parentTicket['ticket_no']) ?></strong></a> · <?= htmlspecialchars(ticket_status_label((string)$parentTicket['status'], $parentTicket)) ?></div>
              <?php endif; ?>
              <?php if (!empty($followUpTickets)): ?>
                <div class="list-group">
                  <?php foreach ($followUpTickets as $followTicket): ?>
                    <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-start gap-3 <?= (int)$followTicket['id'] === (int)$t['id'] ? 'bg-primary-subtle' : '' ?>" href="ticket_details.php?id=<?= (int)$followTicket['id'] ?>">
                      <div><strong><?= htmlspecialchars($followTicket['ticket_no']) ?></strong> <span class="badge bg-primary-subtle text-primary-emphasis border ms-1">Follow-up</span><?php if ((int)$followTicket['id'] === (int)$t['id']): ?><span class="badge bg-light text-dark border ms-1">Current</span><?php endif; ?><div class="small text-muted"><?= htmlspecialchars(mb_strimwidth((string)$followTicket['item_description'], 0, 95, '…')) ?></div></div>
                      <span class="badge <?= followup_status_class($followTicket) ?>"><?= htmlspecialchars(followup_status_label($followTicket)) ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <h6 class="section-title mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Receiving Audit Trail</h6>
          <div class="workflow-panel mb-4">
            <div class="workflow-step complete pb-4">
              <div class="fw-semibold">Ticket Created by <?= htmlspecialchars($senderWorkflowLabel) ?></div>
              <div class="small text-muted"><?= !empty($t["ticketed_by_name"]) ? htmlspecialchars($t["ticketed_by_name"]) : htmlspecialchars($t["created_by_name"] ?? "—") ?> · <?= date("M d, Y g:i A", strtotime($t["created_at"])) ?></div>
            </div>
            <div class="workflow-step <?= $currentStep >= 1 ? 'complete' : ($currentStep === 0 ? 'current' : '') ?> pb-4">
              <div class="fw-semibold"><?= htmlspecialchars($isHubRoute ? ticket_status_label('in_transit', $t) : ($isThreeWay ? ticket_status_label('in_transit', $t) : 'In Transit to Final Destination')) ?></div>
              <div class="small text-muted"><?= $t["in_transit_at"] ? date("M d, Y g:i A", strtotime($t["in_transit_at"])) : "Waiting for sender dispatch confirmation" ?></div>
            </div>
            <?php if ($isHubRoute): ?>
              <div class="workflow-step <?= in_array($t['status'], ['hub_received','received'], true) ? 'complete' : ($t['status'] === 'in_transit' ? 'current' : '') ?> pb-4">
                <div class="fw-semibold">Drop-off Confirmed by <?= htmlspecialchars($hubName) ?> Hub</div>
                <?php if (!empty($t['hub_received_at'])): ?><div class="small"><strong>Hub Receiver:</strong> <?= htmlspecialchars($t['hub_receiver_name'] ?: '—') ?><br><strong>Recorded By:</strong> <?= htmlspecialchars($t['hub_received_account'] ?: '—') ?><br><strong>Timestamp:</strong> <?= date('M d, Y g:i A', strtotime($t['hub_received_at'])) ?><?php if (!empty($t['hub_receive_remarks'])): ?><br><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t['hub_receive_remarks'])) ?><?php endif; ?></div><?php else: ?><div class="small text-muted">Waiting for the hub staff to confirm physical drop-off.</div><?php endif; ?>
              </div>
              <div class="workflow-step <?= $t['status'] === 'received' ? 'complete' : ($t['status'] === 'hub_received' ? 'current' : '') ?> pb-4">
                <div class="fw-semibold">Picked Up by <?= htmlspecialchars($finalDestinationLabel) ?></div>
                <?php if (!empty($t['hub_picked_up_at'])): ?><div class="small"><strong>Assigned Pickup Staff:</strong> <?= htmlspecialchars($t['hub_pickup_staff_name'] ?: '—') ?><br><strong>Recorded By:</strong> <?= htmlspecialchars($t['hub_pickup_account'] ?: '—') ?><br><strong>Timestamp:</strong> <?= date('M d, Y g:i A', strtotime($t['hub_picked_up_at'])) ?><?php if (!empty($t['hub_pickup_remarks'])): ?><br><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t['hub_pickup_remarks'])) ?><?php endif; ?></div><?php else: ?><div class="small text-muted">Waiting for the destination branch to assign a staff member and collect the delivery.</div><?php endif; ?>
              </div>
            <?php else: ?>
              <?php if ($isThreeWay): ?>
                <div class="workflow-step <?= $currentStep >= 2 ? 'complete' : ($currentStep === 1 ? 'current' : '') ?> pb-4">
                  <div class="fw-semibold">Received by <?= htmlspecialchars($intermediaryLabel) ?></div>
                  <?php if ($t["admin_received_at"]): ?><div class="small"><strong>Physical Receiver:</strong> <?= htmlspecialchars($t["admin_receiver_name"] ?: "—") ?><br><strong>Recorded By:</strong> <?= htmlspecialchars($t["admin_received_account"] ?: "—") ?><br><strong>Timestamp:</strong> <?= date("M d, Y g:i A", strtotime($t["admin_received_at"])) ?><?php if ($receivingCheckRecorded): ?><br><strong>Item / Pouch Check:</strong> <span class="badge <?= ticket_receiving_check_class($receivingCheckStatus) ?>"><i class="bi <?= ticket_receiving_check_icon($receivingCheckStatus) ?>"></i> <?= htmlspecialchars(ticket_receiving_check_label($receivingCheckStatus)) ?></span><?php elseif ($receivingCheckReady): ?><br><strong>Item / Pouch Check:</strong> <span class="text-warning">Not recorded</span><?php endif; ?><?php if (!empty($t["admin_receive_remarks"])): ?><br><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t["admin_receive_remarks"])) ?><?php endif; ?></div><?php else: ?><div class="small text-muted">Waiting for physical receipt confirmation.</div><?php endif; ?>
                </div>
                <div class="workflow-step <?= $currentStep >= 3 ? 'complete' : ($currentStep === 2 ? 'current' : '') ?> pb-4">
                  <div class="fw-semibold">Forwarded by <?= htmlspecialchars($intermediaryLabel) ?> to <?= htmlspecialchars($finalDestinationLabel) ?></div>
                  <?php if ($t["admin_forwarded_at"]): ?><div class="small"><strong>Forwarded By:</strong> <?= htmlspecialchars($t["admin_forwarded_account"] ?: "—") ?><br><strong>Timestamp:</strong> <?= date("M d, Y g:i A", strtotime($t["admin_forwarded_at"])) ?><?php if (!empty($t["admin_forward_remarks"])): ?><br><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t["admin_forward_remarks"])) ?><?php endif; ?></div><?php else: ?><div class="small text-muted">Waiting for the receiving team to hand over the item.</div><?php endif; ?>
                </div>
              <?php endif; ?>
              <div class="workflow-step <?= $t['status'] === 'received' ? 'complete' : (($t['status'] === 'in_transit_to_department' || (!$isThreeWay && $t['status'] === 'in_transit')) ? 'current' : '') ?> pb-4">
                <div class="fw-semibold">Final Receipt by <?= htmlspecialchars($finalDestinationLabel) ?></div>
                <?php if ($t["received_at"]): ?><div class="small"><strong>Physical Receiver:</strong> <?= htmlspecialchars($t["final_receiver_name"] ?: "—") ?><br><strong>Recorded By:</strong> <?= htmlspecialchars($t["received_by_name"] ?: "—") ?><br><strong>Timestamp:</strong> <?= date("M d, Y g:i A", strtotime($t["received_at"])) ?><?php if (!empty($t["department_receive_remarks"])): ?><br><strong>Remarks:</strong> <?= nl2br(htmlspecialchars($t["department_receive_remarks"])) ?><?php endif; ?></div><?php else: ?><div class="small text-muted">Awaiting final receipt confirmation.</div><?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-5 ticket-side-panel">
          <?php if ($ticketSla): ?>
          <?php
            $slaNowTs = time();
            $slaStartTs = strtotime((string)$ticketSla['sla_started_at']);
            $slaDueTs = strtotime((string)$ticketSla['resolution_due_at']);
            $slaTotalSeconds = max(1, $slaDueTs - $slaStartTs);
            $slaElapsedSeconds = max(0, min($slaTotalSeconds, $slaNowTs - $slaStartTs));
            $slaProgress = !empty($ticketSla['completed_at']) ? 100 : (int)round(($slaElapsedSeconds / $slaTotalSeconds) * 100);
            $slaDeltaMinutes = (int)round(abs($slaDueTs - $slaNowTs) / 60);
          ?>
          <div class="ticket-side-section mb-4 sla-ticket-card">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div><h6 class="mb-1"><i class="bi bi-stopwatch text-primary"></i> SLA Tracking</h6><div class="small text-muted">Calendar-time response and resolution targets.</div></div>
              <span class="badge <?= sla_state_class($slaState) ?>"><i class="bi <?= sla_state_icon($slaState) ?>"></i> <?= htmlspecialchars(sla_state_label($slaState)) ?></span>
            </div>
            <div class="sla-detail-grid mb-3">
              <div><small>Priority</small><strong><?= htmlspecialchars(sla_priority_label((string)$ticketSla['priority'])) ?></strong></div>
              <div><small>First Response</small><strong><?= htmlspecialchars(sla_state_label($slaResponseState)) ?></strong></div>
              <div><small>Response Due</small><strong><?= date('M d, Y g:i A', strtotime((string)$ticketSla['response_due_at'])) ?></strong></div>
              <div><small>Resolution Due</small><strong><?= date('M d, Y g:i A', $slaDueTs) ?></strong></div>
            </div>
            <div class="d-flex justify-content-between small mb-1"><span>Resolution clock</span><strong><?= $slaResolutionState === 'breached' ? 'Overdue by ' : ($slaResolutionState === 'met' || $slaResolutionState === 'missed' ? 'Completed' : 'Time remaining: ') ?><?= in_array($slaResolutionState, ['met','missed'], true) ? '' : htmlspecialchars(sla_format_duration($slaDeltaMinutes)) ?></strong></div>
            <div class="progress" style="height:8px"><div class="progress-bar <?= in_array($slaResolutionState, ['breached','missed'], true) ? 'bg-danger' : ($slaResolutionState === 'at_risk' ? 'bg-warning' : 'bg-primary') ?>" style="width:<?= max(2, min(100, $slaProgress)) ?>%"></div></div>
            <?php if (!empty($ticketSla['paused_at'])): ?><div class="alert alert-info small py-2 mt-3 mb-0"><i class="bi bi-pause-circle"></i> Resolution SLA is paused while waiting for the requester.</div><?php endif; ?>
          </div>
          <?php endif; ?>

          <div class="ticket-side-section mb-4">
            <h6><i class="bi bi-diagram-3"></i> Required Workflow</h6>
            <?php if ($isHubRoute): ?>
              <div class="small text-muted mb-2">This ticket uses a dedicated branch as a shared delivery hub:</div>
              <div class="d-flex flex-column gap-2 small">
                <div><span class="badge bg-primary">1</span> <?= htmlspecialchars($senderWorkflowLabel) ?> dispatches the assigned items to <?= htmlspecialchars($hubName) ?> Hub.</div>
                <div><span class="badge bg-info text-dark">2</span> Hub staff confirms the physical drop-off and the system notifies <?= htmlspecialchars($finalDestinationLabel) ?>.</div>
                <div><span class="badge bg-warning text-dark">3</span> <?= htmlspecialchars($finalDestinationLabel) ?> assigns a staff member to collect only its specific items.</div>
                <div><span class="badge bg-success">4</span> The destination branch records pickup from the hub and completes the ticket.</div>
              </div>
            <?php elseif ($isThreeWay): ?>
              <div class="small text-muted mb-2">This ticket follows a controlled receiving process:</div>
              <div class="d-flex flex-column gap-2 small">
                <div><span class="badge bg-primary">1</span> <?= htmlspecialchars($senderWorkflowLabel) ?> creates and dispatches the ticket.</div>
                <div><span class="badge" style="background:#6f42c1;">2</span> <?= htmlspecialchars($intermediaryLabel) ?> confirms physical receipt and records the item / pouch check.</div>
                <div><span class="badge bg-warning text-dark">3</span> <?= htmlspecialchars($intermediaryLabel) ?> forwards it to <?= htmlspecialchars($finalDestinationLabel) ?>.</div>
                <div><span class="badge bg-success">4</span> <?= htmlspecialchars($finalDestinationLabel) ?> confirms the final receipt.</div>
              </div>
            <?php else: ?>
              <div class="small text-muted">This is a direct delivery ticket. The receiving side records the physical receiver and final timestamp.</div>
            <?php endif; ?>
          </div>

          <div class="ticket-side-section mb-4">
            <h6><i class="bi bi-paperclip text-primary me-1"></i> Attachments and Proof</h6>
            <?php if ($attachments->num_rows === 0): ?>
              <p class="text-muted small mb-0">No files attached to this ticket.</p>
            <?php else: ?>
              <div class="list-group">
                <?php while ($a = $attachments->fetch_assoc()): ?>
                  <a href="download_attachment.php?id=<?= (int)$a['id'] ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                      <div class="small">
                        <i class="bi bi-file-earmark-text"></i>
                        <strong><?= htmlspecialchars($a["original_name"]) ?></strong><br>
                        <span class="text-muted">
                          <?= round($a["file_size"] / 1024, 1) ?> KB ·
                          <?= htmlspecialchars($a["uploaded_by_name"] ?? "—") ?> ·
                          <?= date("M d, Y g:i A", strtotime($a["uploaded_at"])) ?>
                        </span>
                      </div>
                      <i class="bi bi-download"></i>
                    </div>
                  </a>
                <?php endwhile; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if (in_array((string)$t['status'], ['received','returned'], true)): require __DIR__ . '/includes/ticket_feedback_panel.php'; endif; ?>

      <div class="ticket-discussion-shell mb-4" id="ticket-discussion">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h6 class="mb-1"><i class="bi bi-chat-left-text"></i> Ticket Discussion</h6>
            <div class="text-muted small">Use this section for questions, clarifications, missing details, and concerns about this ticket.</div>
          </div>
          <span class="badge bg-light text-dark border"><?= (int)$commentCount ?> comment<?= $commentCount === 1 ? '' : 's' ?></span>
        </div>

        <?php if (!$ticketCommentsReady): ?>
          <div class="alert alert-warning py-2">
            <i class="bi bi-exclamation-triangle"></i>
            Ticket discussion fields are unavailable. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.
          </div>
        <?php else: ?>
          <div class="border rounded bg-light p-3 mb-3 ticket-comments-scroll" style="max-height:420px;overflow-y:auto;">
            <?php if (empty($comments)): ?>
              <div class="text-center text-muted py-4">
                <i class="bi bi-chat-square-text fs-3"></i>
                <div class="mt-2">No comments yet.</div>
              </div>
            <?php else: ?>
              <?php foreach ($comments as $comment): ?>
                <?php
                  $commenterName = trim((string)$comment["full_name"]) !== ""
                      ? $comment["full_name"]
                      : $comment["username"];
                  if ($comment["role"] === "staff") {
                      $commenterContext = $comment["branch"];
                  } elseif ($comment["role"] === "department") {
                      $commenterContext = $comment["department"];
                  } else {
                      $commenterContext = "System Admin";
                  }
                ?>
                <div class="ticket-comment">
                  <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                    <div>
                      <strong><?= htmlspecialchars($commenterName) ?></strong>
                      <span class="text-muted small">· <?= htmlspecialchars($commenterContext) ?> · @<?= htmlspecialchars($comment["username"]) ?></span>
                    </div>
                    <span class="text-muted small text-nowrap"><?= date("M d, Y g:i A", strtotime($comment["created_at"])) ?></span>
                  </div>
                  <div class="ticket-comment-body"><?= htmlspecialchars($comment["comment"]) ?></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <?php if (auth_can_comment()): ?>
          <form method="POST" action="ticket_comment.php" data-enter-submit>
            <input type="hidden" name="ticket_id" value="<?= (int)$t["id"] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <label for="ticketComment" class="form-label">Add Comment</label>
            <textarea id="ticketComment" name="comment" class="form-control mention-enabled" data-mention-context="delivery" data-mention-id="<?= (int)$id ?>" rows="3" maxlength="3000" required data-enter-submit-input
                      placeholder="Describe the concern, clarification, missing information, or update about this ticket."></textarea>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
              <div class="small text-muted">
                Relevant branches, departments, receiving teams, and administrator accounts will be notified.
                <span class="d-block mt-1"><i class="bi bi-keyboard"></i> Enter to post. Alt+Enter adds a new line.</span>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-send"></i> Post Comment
              </button>
            </div>
          </form>
          <?php endif; ?>
        <?php endif; ?>
      </div>

      <div class="map-shell mb-4">
        <h6 class="section-title mb-3"><i class="bi bi-geo-alt text-primary me-1"></i> Delivery Tracking</h6>
        <?php if (!$mapReady): ?>
          <div class="alert alert-secondary py-2 small mb-2">
            <i class="bi bi-info-circle"></i> Approximate map only. Configure exact branch pins in Manage Branch Locations.
          </div>
        <?php endif; ?>
        <div id="trackingMap" style="height:320px;border-radius:.5rem;"></div>
      </div>

      <div class="action-zone">
        <h6 class="mb-3"><i class="bi bi-check2-square text-primary me-1"></i> Available Actions</h6>

        <?php if (!$isArchived && !$archiveRequestPending && $workflowStatusValid && $isHubRoute && $t["status"] === "pending" && is_ticket_hub_user($t) && !can_dispatch_ticket($t)): ?>
          <div class="alert alert-secondary border mb-3">
            <i class="bi bi-lock"></i>
            <strong>Hub receiving is locked.</strong>
            <?= htmlspecialchars($senderWorkflowLabel) ?> must dispatch the ticket before <?= htmlspecialchars($hubName) ?> Hub can confirm the physical drop-off.
          </div>
        <?php endif; ?>

        <?php if (!$isArchived && !$archiveRequestPending && $workflowStatusValid && $isHubRoute && $t["status"] === "in_transit" && is_final_receiver_user($t) && !is_ticket_hub_user($t)): ?>
          <div class="alert alert-info border mb-3">
            <i class="bi bi-hourglass-split"></i>
            <strong>Pickup is not ready yet.</strong>
            Wait for <?= htmlspecialchars($hubName) ?> Hub to confirm the drop-off. Your branch will be notified when the items are ready for collection.
          </div>
        <?php endif; ?>

        <?php if (!$isArchived && !$archiveRequestPending && $workflowStatusValid && $t["status"] === "pending" && $isThreeWay && is_ticket_intermediary_user($t) && !can_dispatch_ticket($t)): ?>
          <div class="alert alert-secondary border mb-3">
            <i class="bi bi-lock"></i>
            <strong><?= htmlspecialchars($intermediaryLabel) ?> is locked.</strong>
            <?= htmlspecialchars($senderWorkflowLabel) ?> must mark the ticket in transit before the receiving team can record the physical receipt.
          </div>
        <?php endif; ?>

        <?php if (!$isArchived && !$archiveRequestPending && $workflowStatusValid && $t["status"] === "pending" && !$isThreeWay && can_standard_receive($t) && !can_dispatch_ticket($t)): ?>
          <div class="alert alert-secondary border mb-3">
            <i class="bi bi-lock"></i>
            <strong>Receiving is locked.</strong>
            The sending side must mark this ticket as in transit before the receiver can complete it.
          </div>
        <?php endif; ?>

        <?php if ($canDispatchBeforeMethod && ticket_requires_delivery_method($t) && !$deliveryMethodActive): ?>
          <div class="alert alert-warning border mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><i class="bi bi-truck"></i> <strong>Delivery method required before dispatch.</strong><br><span class="small">Assign an active courier, driver, or delivery team. You may change it while the ticket remains active.</span></div>
            <?php if ($canUpdateDeliveryMethod): ?><a class="btn btn-warning" href="update_delivery_method.php?id=<?= (int)$t['id'] ?>">Set Delivery Method</a><?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($isFollowUpTicket && $canDispatchBeforeMethod): ?>
          <div class="alert alert-primary border mb-3">
            <i class="bi bi-link-45deg"></i> <strong>Follow-up ticket:</strong> no separate delivery method is required. This ticket remains linked to <?= $parentTicket ? htmlspecialchars($parentTicket['ticket_no']) : 'its parent ticket' ?>.
          </div>
        <?php endif; ?>

        <?php if ($canRejectDelivery): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border border-danger rounded p-3 mb-3"
                onsubmit="return confirm('Reject this ticket now? The sender and all affected teams will be notified immediately.');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-danger"><i class="bi bi-x-octagon-fill"></i> <?= htmlspecialchars(ticket_rejection_action_label($t)) ?></h6>
            <div class="alert alert-danger-subtle border border-danger-subtle py-2 small">
              <?php if (ticket_rejection_requires_return($t)): ?>
                This is an active physical delivery. Rejecting it immediately changes the ticket to <strong>Rejected / Returning</strong>. The original sender must confirm when the returned item arrives.
              <?php else: ?>
                The item has not been dispatched. Rejecting it closes the ticket immediately as <strong>Rejected Before Dispatch</strong>.
              <?php endif; ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
              <textarea name="rejection_reason" class="form-control" rows="3" minlength="5" maxlength="1000" required placeholder="State the exact reason, missing requirement, wrong destination, damaged item, or other issue."></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-paperclip"></i> Rejection Proof <span class="text-muted small">(optional)</span></label>
              <input type="file" name="attachments[]" class="form-control" multiple>
            </div>
            <button type="submit" name="action" value="instant_reject" class="btn btn-danger w-100"><i class="bi bi-x-circle"></i> <?= htmlspecialchars(ticket_rejection_action_label($t)) ?></button>
          </form>
        <?php endif; ?>

        <?php if ($canMarkTransit): ?>
          <form method="POST" action="receive_ticket.php" class="mb-3"
                onsubmit="return confirm('Once this ticket is marked in transit, the sender can no longer edit it. Continue?');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <div class="alert alert-info py-2 small">
              Confirm that the item has physically left the sending side. Editing and archive requests will be locked after this action.
            </div>
            <button type="submit" name="action" value="mark_transit" class="btn btn-info">
              <i class="bi bi-truck"></i>
              <?= ($isThreeWay || $isHubRoute) ? "Mark as " . htmlspecialchars(ticket_status_label("in_transit", $t)) : "Mark as In Transit" ?>
            </button>
          </form>
        <?php endif; ?>

        <?php if ($canRequestArchive): ?>
          <form method="POST" action="archive_ticket.php" class="border border-warning rounded p-3 mb-3"
                onsubmit="return confirm('Archive and hide this ticket now, then submit it for Admin review? It will be removed from active queues immediately.');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-warning-emphasis"><i class="bi bi-shield-exclamation"></i> Archive & Request Review</h6>
            <div class="small text-muted mb-3">
              This immediately skips and hides the ticket from active queues and reports. Admin will be notified to approve the archive or reject it and restore the ticket.
            </div>
            <div class="mb-3">
              <label class="form-label">Archive Request Reason <span class="text-danger">*</span></label>
              <textarea name="archive_reason" class="form-control" rows="2" maxlength="255" required
                        placeholder="Example: Wrong destination, duplicate ticket, or incomplete details"></textarea>
            </div>
            <button type="submit" name="action" value="request_archive" class="btn btn-outline-warning text-dark">
              <i class="bi bi-archive"></i> Archive & Submit for Review
            </button>
          </form>
        <?php endif; ?>

        <?php if ($canCancelArchiveRequest): ?>
          <form method="POST" action="archive_ticket.php" class="border border-warning rounded p-3 mb-3"
                onsubmit="return confirm('Cancel the pending archive request? Editing and dispatch will become available again.');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6><i class="bi bi-arrow-counterclockwise"></i> Pending Archive Request</h6>
            <div class="small text-muted mb-3">
              Admin has been notified. The ticket is hidden from active queues while the review is pending.
            </div>
            <button type="submit" name="action" value="cancel_request" class="btn btn-outline-secondary">
              <i class="bi bi-x-circle"></i> Cancel Archive Request
            </button>
          </form>
        <?php endif; ?>

        <?php if ($canReviewArchiveRequest): ?>
          <form method="POST" action="archive_ticket.php" class="border border-danger-subtle rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-danger"><i class="bi bi-shield-check"></i> Admin Archive Review</h6>
            <div class="alert alert-warning py-2 small">
              <strong>Branch reason:</strong> <?= nl2br(htmlspecialchars($t["archive_request_reason"] ?: "No reason recorded.")) ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Admin Review Remarks</label>
              <textarea name="review_remarks" class="form-control" rows="2" maxlength="255"
                        placeholder="Required when rejecting; optional when approving"></textarea>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" name="action" value="approve_archive" class="btn btn-danger"
                      onclick="return confirm('Confirm this already hidden skipped ticket as an approved archive?');">
                <i class="bi bi-archive"></i> Confirm Archive
              </button>
              <button type="submit" name="action" value="reject_archive" class="btn btn-outline-secondary"
                      onclick="return confirm('Reject this archive and restore the ticket to active Pending status?');">
                <i class="bi bi-x-circle"></i> Reject & Restore
              </button>
            </div>
          </form>
        <?php endif; ?>

        <?php if ($canRestoreTicket): ?>
          <form method="POST" action="archive_ticket.php" class="border rounded p-3 mb-3"
                onsubmit="return confirm('Restore this ticket to the active pending queue?');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6><i class="bi bi-arrow-counterclockwise"></i> Admin Restore</h6>
            <div class="small text-muted mb-3">
              Only Admin may restore an approved archived ticket. The branch will be notified and may edit it before dispatch.
            </div>
            <div class="mb-3">
              <label class="form-label">Restore Remarks</label>
              <textarea name="review_remarks" class="form-control" rows="2" maxlength="255"
                        placeholder="Optional reason for restoring this ticket"></textarea>
            </div>
            <button type="submit" name="action" value="restore" class="btn btn-primary">
              <i class="bi bi-arrow-counterclockwise"></i> Restore Ticket
            </button>
          </form>
        <?php endif; ?>

        <?php if ($canHubReceive): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border border-primary-subtle rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-primary"><i class="bi bi-building"></i> Confirm Drop-off at <?= htmlspecialchars($hubName) ?> Hub</h6>
            <div class="alert alert-info py-2 small">Verify the ticket number and assigned destination branch before accepting the physical items. This action will notify <?= htmlspecialchars($finalDestinationLabel) ?> that the delivery is ready for pickup.</div>
            <div class="mb-3"><label class="form-label">Hub Receiver Name <span class="text-danger">*</span></label><input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of the hub staff member receiving the items"></div>
            <div class="mb-3"><label class="form-label">Hub Drop-off Remarks</label><textarea name="remarks" class="form-control" rows="2" maxlength="1000" placeholder="Item count, condition, storage location, or turnover notes"></textarea></div>
            <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Drop-off Proof</label><input type="file" name="attachments[]" class="form-control" multiple></div>
            <button type="submit" name="action" value="hub_receive" class="btn btn-primary"><i class="bi bi-box-arrow-in-down"></i> Confirm Hub Drop-off</button>
          </form>
        <?php endif; ?>

        <?php if ($canHubPickup): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border border-success-subtle rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-success"><i class="bi bi-person-check"></i> Record Pickup from <?= htmlspecialchars($hubName) ?> Hub</h6>
            <div class="alert alert-success-subtle border py-2 small">Assign an actual staff member from <?= htmlspecialchars($finalDestinationLabel) ?> to collect only the items listed under this ticket.</div>
            <div class="mb-3"><label class="form-label">Assigned Pickup Staff Name <span class="text-danger">*</span></label><input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of the branch staff member collecting the items"></div>
            <div class="mb-3"><label class="form-label">Pickup Remarks</label><textarea name="remarks" class="form-control" rows="2" maxlength="1000" placeholder="Items checked, quantity received, condition, or collection notes"></textarea></div>
            <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Pickup Proof</label><input type="file" name="attachments[]" class="form-control" multiple></div>
            <button type="submit" name="action" value="hub_pickup" class="btn btn-success" onclick="return confirm('Confirm that the assigned staff member physically collected this delivery from the hub?');"><i class="bi bi-check-circle"></i> Confirm Hub Pickup &amp; Complete</button>
          </form>
        <?php endif; ?>

        <?php if ($canAdminReceive): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-primary"><?= htmlspecialchars($intermediaryLabel) ?> Confirmation</h6>
            <div class="alert alert-warning py-2 small">This confirms the physical item at the first receiving point. It does <strong>not</strong> complete the ticket.</div>
            <div class="mb-3"><label class="form-label">Physical Receiver Name <span class="text-danger">*</span></label><input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of the receiving employee"></div>
            <?php if ($receivingCheckReady): ?>
              <div class="mb-3">
                <label class="form-label">Item / Pouch Check <span class="text-danger">*</span></label>
                <select name="receiving_check_status" class="form-select" required>
                  <option value="">-- Select what happened at receiving --</option>
                  <?php foreach (ticket_receiving_check_options() as $value => $label): ?><option value="<?= htmlspecialchars($value, ENT_QUOTES) ?>"><?= htmlspecialchars($label) ?></option><?php endforeach; ?>
                </select>
                <div class="form-text">The sender and final destination will see this indicator and receive a notification.</div>
              </div>
              <div class="mb-3"><label class="form-label">Item / Pouch Check Notes</label><textarea name="receiving_check_remarks" class="form-control" rows="2" maxlength="1000" placeholder="Seal condition, reason for opening, missing contents, or other check notes"></textarea></div>
            <?php else: ?>
              <div class="alert alert-danger small">Receiving-check fields are unavailable. Ask MIS to repair the database schema before confirming receipt.</div>
            <?php endif; ?>
            <div class="mb-3"><label class="form-label"><?= htmlspecialchars($intermediaryLabel) ?> Remarks</label><textarea name="remarks" class="form-control" rows="2" placeholder="Physical receipt, condition, completeness, or turnover notes"></textarea></div>
            <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Proof of Receipt</label><input type="file" name="attachments[]" class="form-control" multiple></div>
            <button type="submit" name="action" value="intermediary_receive" class="btn btn-primary" <?= $receivingCheckReady ? '' : 'disabled' ?>><i class="bi bi-box-arrow-in-down"></i> Confirm Physical Receipt</button>
          </form>
        <?php endif; ?>

        <?php if ($canUpdateReceivingCheck): ?>
          <form method="POST" action="receive_ticket.php" class="border rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-primary"><i class="bi bi-clipboard-check"></i> Update Item / Pouch Check</h6>
            <div class="alert alert-info py-2 small">Use this when the pouch was received sealed and opened later. Updates are visible to the sender and final destination.</div>
            <div class="mb-3">
              <label class="form-label">Current Check Status <span class="text-danger">*</span></label>
              <select name="receiving_check_status" class="form-select" required>
                <?php foreach (ticket_receiving_check_options() as $value => $label): ?><option value="<?= htmlspecialchars($value, ENT_QUOTES) ?>" <?= $receivingCheckStatus === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Check Notes</label><textarea name="receiving_check_remarks" class="form-control" rows="2" maxlength="1000" placeholder="Reason for opening, seal condition, missing contents, or other notes"><?= htmlspecialchars((string)($t['receiving_check_remarks'] ?? '')) ?></textarea></div>
            <button type="submit" name="action" value="update_receiving_check" class="btn btn-outline-primary"><i class="bi bi-save"></i> Save Item / Pouch Check</button>
          </form>
        <?php endif; ?>

        <?php if (!$isArchived && !$archiveRequestPending && $workflowStatusValid && $isThreeWay && $t['status'] === 'admin_received' && is_ticket_intermediary_user($t) && $receivingCheckReady && !$receivingCheckRecorded): ?>
          <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Record the item / pouch check before forwarding this ticket.</div>
        <?php endif; ?>

        <?php if ($canForward): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6 class="text-warning-emphasis">Forward to <?= htmlspecialchars($finalDestinationLabel) ?></h6>
            <div class="mb-3"><label class="form-label">Delivery / Handover Remarks</label><textarea name="remarks" class="form-control" rows="2" placeholder="Person contacted, branch or office location, or handover note"></textarea></div>
            <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Handover Proof</label><input type="file" name="attachments[]" class="form-control" multiple></div>
            <button type="submit" name="action" value="forward_to_final" class="btn btn-warning"><i class="bi bi-send"></i> Mark as Forwarded to <?= htmlspecialchars($finalDestinationLabel) ?></button>
          </form>
        <?php endif; ?>

        <?php if ($canDepartmentReceive): ?>
          <div class="border rounded p-3 mb-3">
            <h6 class="text-success">Final Receipt — <?= htmlspecialchars($finalDestinationLabel) ?></h6>
            <div class="alert alert-light border small">Confirm the physical item only after it reaches the final destination.</div>
            <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="mb-4">
              <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
              <div class="mb-3"><label class="form-label">Physical Receiver Name <span class="text-danger">*</span></label><input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of the final receiver"></div>
              <div class="mb-3"><label class="form-label">Final Receiving Remarks</label><textarea name="remarks" class="form-control" rows="2" placeholder="Received complete, condition, or other notes"></textarea></div>
              <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Final Proof of Receipt</label><input type="file" name="attachments[]" class="form-control" multiple></div>
              <button type="submit" name="action" value="final_receive" class="btn btn-success"><i class="bi bi-check-circle"></i> Confirm Final Receipt</button>
            </form>
          </div>
        <?php endif; ?>


        <?php if ($canConfirmReturn): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border border-secondary rounded p-3 mb-3"
                onsubmit="return confirm('Confirm that the rejected item has physically returned to the original sender?');">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <h6><i class="bi bi-box-arrow-left"></i> Confirm Returned Delivery</h6>
            <div class="alert alert-warning py-2 small">Only confirm after the original sender physically receives the rejected item.</div>
            <div class="mb-3"><label class="form-label">Return Receiver Name <span class="text-danger">*</span></label><input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of the person who received the returned item"></div>
            <div class="mb-3"><label class="form-label">Return Remarks</label><textarea name="remarks" class="form-control" rows="2" maxlength="1000" placeholder="Condition, completeness, and return handover details"></textarea></div>
            <div class="mb-3"><label class="form-label"><i class="bi bi-paperclip"></i> Return Proof <span class="text-muted small">(optional)</span></label><input type="file" name="attachments[]" class="form-control" multiple></div>
            <button type="submit" name="action" value="confirm_return" class="btn btn-secondary w-100"><i class="bi bi-check2-circle"></i> Confirm Return Completed</button>
          </form>
        <?php endif; ?>

        <?php if ($canStandardReceive): ?>
          <form method="POST" action="receive_ticket.php" enctype="multipart/form-data" class="border rounded p-3 mb-3">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <div class="mb-3">
              <label class="form-label">Physical Receiver Name <span class="text-danger">*</span></label>
              <input type="text" name="receiver_name" class="form-control" maxlength="150" required placeholder="Full name of receiver">
            </div>
            <div class="mb-3">
              <label class="form-label">Receiving Remarks</label>
              <textarea name="remarks" class="form-control" rows="2" placeholder="Condition and completeness"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="bi bi-paperclip"></i> Proof of Receipt</label>
              <input type="file" name="attachments[]" class="form-control" multiple>
            </div>
            <button type="submit" name="action" value="mark_received" class="btn btn-success">
              <i class="bi bi-check-circle"></i> Mark as Received
            </button>
          </form>
        <?php endif; ?>

        <?php if ($t["status"] === "received"): ?>
          <div class="alert alert-success mb-0"><i class="bi bi-check-circle"></i> <?= $isHubRoute ? 'This hub delivery is complete. The assigned destination-branch pickup staff and timestamp are recorded.' : 'This ticket is complete. The final receiver and timestamp are recorded.' ?></div>
        <?php elseif ($t["status"] === "rejected"): ?>
          <div class="alert alert-danger mb-0"><i class="bi bi-x-octagon-fill"></i> This ticket was rejected before dispatch. The sender and affected teams were notified.</div>
        <?php elseif ($t["status"] === "return_in_transit"): ?>
          <div class="alert alert-warning mb-0"><i class="bi bi-arrow-return-left"></i> This rejected delivery is awaiting physical return confirmation from <?= htmlspecialchars($senderWorkflowLabel) ?>.</div>
        <?php elseif ($t["status"] === "returned"): ?>
          <div class="alert alert-secondary mb-0"><i class="bi bi-archive"></i> The rejected delivery was returned and the workflow is closed.</div>
        <?php elseif (!$canMarkTransit && !$canDispatchBeforeMethod && !$canRequestArchive && !$canCancelArchiveRequest && !$canReviewArchiveRequest && !$canRestoreTicket && !$canHubReceive && !$canHubPickup && !$canAdminReceive && !$canForward && !$canDepartmentReceive && !$canRejectDelivery && !$canConfirmReturn && !$canStandardReceive): ?>
          <div class="alert alert-secondary mb-0">
            <i class="bi bi-info-circle"></i>
            No workflow action is available for your account at the current stage.
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function() {
  var sender = { lat: <?= json_encode($senderCoords["lat"]) ?>, lng: <?= json_encode($senderCoords["lng"]) ?> };
  var receiver = { lat: <?= json_encode($receiverCoords["lat"]) ?>, lng: <?= json_encode($receiverCoords["lng"]) ?> };
  var hasHub = <?= $isHubRoute ? 'true' : 'false' ?>;
  var hub = hasHub ? { lat: <?= json_encode($hubCoords['lat'] ?? null) ?>, lng: <?= json_encode($hubCoords['lng'] ?? null) ?> } : null;
  var status = <?= json_encode($t["status"]) ?>;
  var senderName = <?= json_encode($senderWorkflowLabel) ?>;
  var receiverName = <?= json_encode($finalDestinationLabel) ?>;
  var hubName = <?= json_encode($hubName) ?>;

  var mapElement = document.getElementById("trackingMap");
  if (!mapElement) return;
  if (!window.L || typeof window.L.map !== "function") {
    mapElement.innerHTML = '<div class="alert alert-warning m-3 mb-0"><i class="bi bi-wifi-off"></i> Live map is temporarily unavailable. Ticket details and workflow actions remain available.</div>';
    mapElement.setAttribute("role", "status");
    console.error("ArgentSphere: Leaflet map library could not be loaded.");
    return;
  }

  var map = window.L.map("trackingMap");
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: "&copy; OpenStreetMap contributors"
  }).addTo(map);

  var senderIcon = L.divIcon({ className: "", html: '<div style="background:#198754;width:16px;height:16px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 4px rgba(0,0,0,.4)"></div>', iconSize: [16,16] });
  var receiverIcon = L.divIcon({ className: "", html: '<div style="background:#0d6efd;width:16px;height:16px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 4px rgba(0,0,0,.4)"></div>', iconSize: [16,16] });
  var hubIcon = L.divIcon({ className: "", html: '<div style="background:#6f42c1;width:20px;height:20px;border-radius:5px;border:2px solid #fff;box-shadow:0 0 5px rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px">H</div>', iconSize: [20,20] });
  var truckIcon = L.divIcon({ className: "", html: '<div style="font-size:20px;">🚚</div>', iconSize: [24,24] });

  L.marker([sender.lat, sender.lng], { icon: senderIcon }).addTo(map).bindPopup("<b>From:</b> " + senderName);
  L.marker([receiver.lat, receiver.lng], { icon: receiverIcon }).addTo(map).bindPopup("<b>Final Destination:</b> " + receiverName);
  if (hasHub && hub) {
    L.marker([hub.lat, hub.lng], { icon: hubIcon }).addTo(map).bindPopup("<b>Dedicated Branch Hub:</b> " + hubName);
  }

  var routePoints = hasHub && hub
    ? [[sender.lat, sender.lng], [hub.lat, hub.lng], [receiver.lat, receiver.lng]]
    : [[sender.lat, sender.lng], [receiver.lat, receiver.lng]];
  var routeLine = L.polyline(routePoints, {
    color: "#6c757d", weight: 3, dashArray: "6,8"
  }).addTo(map);

  var statusPoint;
  if (hasHub && hub) {
    if (status === "pending") {
      statusPoint = sender;
    } else if (status === "in_transit") {
      statusPoint = { lat: sender.lat + (hub.lat - sender.lat) * 0.55, lng: sender.lng + (hub.lng - sender.lng) * 0.55 };
    } else if (status === "hub_received") {
      statusPoint = hub;
    } else {
      statusPoint = receiver;
    }
  } else {
    var progress = status === "pending" ? 0 : (status === "in_transit" ? 0.5 : (status === "return_in_transit" ? 0.35 : 1));
    statusPoint = {
      lat: sender.lat + (receiver.lat - sender.lat) * progress,
      lng: sender.lng + (receiver.lng - sender.lng) * progress
    };
  }
  L.marker([statusPoint.lat, statusPoint.lng], { icon: truckIcon })
    .addTo(map)
    .bindPopup("<b>Status:</b> " + <?= json_encode(ticket_status_label($t["status"], $t)) ?>);

  map.fitBounds(routeLine.getBounds(), { padding: [30, 30] });
})();
</script>

<?php
$stmt->close();
$attStmt->close();
require_once "includes/footer.php";
?>
