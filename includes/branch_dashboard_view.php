<?php
if (!isset($thisBranch) || trim($thisBranch) === "") {
    die("Branch dashboard is not configured.");
}
require_once __DIR__ . "/ticket_workflow.php";

$branch = normalize_branch($thisBranch);
$countStmt = $conn->prepare(
    "SELECT status, COUNT(*) AS total FROM tickets
     WHERE parent_ticket_id IS NULL AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved'
       AND (LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))
     GROUP BY status"
);
$countStmt->bind_param("sss", $branch, $branch, $branch);
$countStmt->execute();
$countResult = $countStmt->get_result();
$statuses = ["pending", "in_transit", "hub_received", "admin_received", "in_transit_to_department", "received"];
$counts = array_fill_keys($statuses, 0);
while ($row = $countResult->fetch_assoc()) {
    if (isset($counts[$row["status"]])) {
        $counts[$row["status"]] = (int)$row["total"];
    }
}
$countStmt->close();

$recentStmt = $conn->prepare(
    "SELECT * FROM tickets
     WHERE parent_ticket_id IS NULL AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved'
       AND (LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))
     ORDER BY created_at DESC LIMIT 10"
);
$recentStmt->bind_param("sss", $branch, $branch, $branch);
$recentStmt->execute();
$recentTickets = $recentStmt->get_result();

$pageTitle = $thisBranch . " Branch Dashboard";
require_once __DIR__ . "/header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#0dcaf0;">
      <i class="bi bi-building text-dark fs-5"></i>
    </div>
    <div>
      <h4 class="mb-0"><?= htmlspecialchars($thisBranch) ?></h4>
      <span class="text-muted small">Branch ticket and delivery notifications</span>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="../create_ticket.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> New Ticket</a>
    <a href="../view_tickets.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-check"></i> All Tickets</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($statuses as $status): ?>
    <div class="col-xl col-lg-4 col-md-6">
      <a href="../view_tickets.php?status=<?= urlencode($status) ?>" class="text-decoration-none text-dark">
        <div class="card p-3 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small"><?= htmlspecialchars(ticket_status_label($status)) ?></div>
              <div class="fs-3 fw-bold"><?= $counts[$status] ?></div>
            </div>
            <i class="bi <?= ticket_status_icon($status) ?> fs-1"></i>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Ticket No.</th><th>From</th><th>Target</th><th>Name</th><th>Delivery Method</th><th>Item</th><th>Status</th><th>First Receiver</th><th>Final Receiver</th><th>Date</th><th></th></tr>
      </thead>
      <tbody>
        <?php if ($recentTickets->num_rows === 0): ?>
          <tr><td colspan="11" class="text-center text-muted py-4">No tickets yet.</td></tr>
        <?php else: ?>
          <?php while ($ticket = $recentTickets->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($ticket["ticket_no"]) ?><?php if (ticket_delivery_batch_no($ticket) !== ""): ?><div><span class="badge bg-info-subtle text-info-emphasis border mt-1"><?= htmlspecialchars(ticket_delivery_batch_no($ticket)) ?></span></div><?php endif; ?><?php if (ticket_is_followup($ticket)): ?><div><span class="badge bg-primary-subtle text-primary-emphasis border mt-1">Follow-up</span></div><?php endif; ?></td>
              <td><?= htmlspecialchars($ticket["sender_branch"]) ?></td>
              <td>
                <?= htmlspecialchars(ticket_final_destination_label($ticket)) ?>
                <?php if (ticket_uses_branch_hub($ticket)): ?><div class="small text-muted">via <?= htmlspecialchars(ticket_branch_hub_name($ticket)) ?> Hub</div><?php endif; ?>
              </td>
              <td><?= !empty($ticket["ticketed_by_name"]) ? htmlspecialchars($ticket["ticketed_by_name"]) : "—" ?></td>
              <td><?= ticket_is_followup($ticket) ? '<span class="badge bg-primary-subtle text-primary-emphasis border">Parent ticket</span>' : (!empty($ticket["delivery_method"]) ? htmlspecialchars($ticket["delivery_method"]) : "—") ?></td>
              <td><?= htmlspecialchars($ticket["item_description"]) ?></td>
              <td>
                <span class="badge badge-status <?= ticket_status_class($ticket["status"]) ?>"><?= htmlspecialchars(ticket_status_label($ticket["status"])) ?></span>
                <?php if (archive_request_is_pending($ticket)): ?>
                  <span class="badge bg-warning text-dark mt-1"><i class="bi bi-shield-exclamation"></i> Archive Review Pending</span>
                <?php endif; ?>
              </td>
              <td><?= ticket_first_receiver_name($ticket) !== "" ? htmlspecialchars(ticket_first_receiver_name($ticket)) : "—" ?></td>
              <td><?= !empty($ticket["final_receiver_name"]) ? htmlspecialchars($ticket["final_receiver_name"]) : "—" ?></td>
              <td><?= date("M d, Y", strtotime($ticket["created_at"])) ?></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="../ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                  <?php if (can_branch_edit_ticket($ticket)): ?>
                    <a href="../edit_ticket.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $recentStmt->close(); require_once __DIR__ . "/footer.php"; ?>
