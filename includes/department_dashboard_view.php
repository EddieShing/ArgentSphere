<?php
/* Shared renderer for department dashboard files. Set $dept before include. */
if (!isset($dept) || trim($dept) === "") {
    die("Department dashboard is not configured.");
}

require_once __DIR__ . "/ticket_workflow.php";

$isAdminReceiving = strcasecmp($dept, "Admin") === 0;
$isStockReceiving = strcasecmp($dept, ticket_stock_management_department()) === 0;
$baseWhere = "parent_ticket_id IS NULL AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved'";
if ($isAdminReceiving) {
    $whereSql = $baseWhere . " AND (direction = 'branch_to_ho' OR (direction = 'ho_to_branch' AND LOWER(dept_tag)=LOWER('Admin')) OR (direction = 'department_to_department' AND (LOWER(sender_branch)=LOWER('Admin') OR LOWER(receiver_branch)=LOWER('Admin'))))";
    $countStmt = $conn->prepare("SELECT status, COUNT(*) AS total FROM tickets WHERE $whereSql GROUP BY status");
    $recentStmt = $conn->prepare("SELECT * FROM tickets WHERE $whereSql ORDER BY created_at DESC LIMIT 10");
} elseif ($isStockReceiving) {
    $whereSql = $baseWhere . " AND (direction = 'ho_to_branch' OR LOWER(dept_tag)=LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch)=LOWER(?)))";
    $countStmt = $conn->prepare("SELECT status, COUNT(*) AS total FROM tickets WHERE $whereSql GROUP BY status");
    $countStmt->bind_param("ss", $dept, $dept);
    $recentStmt = $conn->prepare("SELECT * FROM tickets WHERE $whereSql ORDER BY created_at DESC LIMIT 10");
    $recentStmt->bind_param("ss", $dept, $dept);
} else {
    $whereSql = $baseWhere . " AND (LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch)=LOWER(?)))";
    $countStmt = $conn->prepare("SELECT status, COUNT(*) AS total FROM tickets WHERE $whereSql GROUP BY status");
    $countStmt->bind_param("ss", $dept, $dept);
    $recentStmt = $conn->prepare("SELECT * FROM tickets WHERE $whereSql ORDER BY created_at DESC LIMIT 10");
    $recentStmt->bind_param("ss", $dept, $dept);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$statuses = ["pending", "in_transit", "admin_received", "in_transit_to_department", "received"];
$counts = array_fill_keys($statuses, 0);
while ($row = $countResult->fetch_assoc()) {
    if (isset($counts[$row["status"]])) {
        $counts[$row["status"]] = (int)$row["total"];
    }
}
$countStmt->close();

$recentStmt->execute();
$recentTickets = $recentStmt->get_result();

$pageTitle = $dept . " Department Dashboard";
require_once __DIR__ . "/header.php";
?>

<?php if (is_admin() && $archiveRequestCount > 0): ?>
  <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <i class="bi bi-shield-exclamation"></i>
      <strong><?= (int)$archiveRequestCount ?> archive request<?= $archiveRequestCount === 1 ? "" : "s" ?> awaiting review.</strong>
      The tickets are already hidden from active queues. Admin must confirm the archive or reject it and restore the ticket.
    </div>
    <a href="../archive_requests.php" class="btn btn-warning btn-sm"><i class="bi bi-shield-check"></i> Review Requests</a>
  </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div class="d-flex align-items-center gap-3">
    <div class="rounded-circle d-flex align-items-center justify-content-center"
         style="width:48px;height:48px;background:#6f42c1;">
      <i class="bi <?= $isAdminReceiving ? 'bi-box-seam' : 'bi-building' ?> text-white fs-5"></i>
    </div>
    <div>
      <h4 class="mb-0"><?= htmlspecialchars($dept) ?><?= $isAdminReceiving ? " Receiving" : " Department" ?></h4>
      <span class="text-muted small">
        <?= $isAdminReceiving
            ? "Physical intake for all Branch to Head Office deliveries"
            : "Tickets routed to this department" ?>
      </span>
    </div>
  </div>
  <a href="../view_tickets.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-check"></i> View All Tickets</a>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($statuses as $status): ?>
    <div class="col-xl col-lg-4 col-md-6">
      <a href="../view_tickets.php?status=<?= urlencode($status) ?>" class="text-decoration-none text-dark">
        <div class="card p-3 h-100">
          <div class="d-flex justify-content-between align-items-center gap-2">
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
        <tr>
          <th>Ticket No.</th>
          <th>From</th>
          <th>Route / Destination</th>
          <th>Name</th>
          <th>Delivery Method</th>
          <th>Item</th>
          <th>Status</th>
          <th>First Receiver</th>
          <th>Final Receiver</th>
          <th>Date</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentTickets->num_rows === 0): ?>
          <tr><td colspan="11" class="text-center text-muted py-4">No tickets in this queue.</td></tr>
        <?php else: ?>
          <?php while ($ticket = $recentTickets->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($ticket["ticket_no"]) ?><?php if (ticket_delivery_batch_no($ticket) !== ""): ?><div><span class="badge bg-info-subtle text-info-emphasis border mt-1"><?= htmlspecialchars(ticket_delivery_batch_no($ticket)) ?></span></div><?php endif; ?><?php if (ticket_is_followup($ticket)): ?><div><span class="badge bg-primary-subtle text-primary-emphasis border mt-1">Follow-up</span></div><?php endif; ?></td>
              <td><?= htmlspecialchars($ticket["sender_branch"]) ?></td>
              <td><?= htmlspecialchars(ticket_final_destination_label($ticket)) ?></td>
              <td><?= !empty($ticket["ticketed_by_name"]) ? htmlspecialchars($ticket["ticketed_by_name"]) : "—" ?></td>
              <td><?= ticket_is_followup($ticket) ? '<span class="badge bg-primary-subtle text-primary-emphasis border">Parent ticket</span>' : (!empty($ticket["delivery_method"]) ? htmlspecialchars($ticket["delivery_method"]) : "—") ?></td>
              <td><?= htmlspecialchars($ticket["item_description"]) ?></td>
              <td>
                <span class="badge badge-status <?= ticket_status_class($ticket["status"]) ?>"><?= htmlspecialchars(ticket_status_label($ticket["status"], $ticket)) ?></span>
                <?php if (archive_request_is_pending($ticket)): ?>
                  <span class="badge bg-warning text-dark mt-1"><i class="bi bi-shield-exclamation"></i> Archive Review Pending</span>
                <?php endif; ?>
              </td>
              <td><?= ticket_first_receiver_name($ticket) !== "" ? htmlspecialchars(ticket_first_receiver_name($ticket)) : "—" ?></td>
              <td><?= !empty($ticket["final_receiver_name"]) ? htmlspecialchars($ticket["final_receiver_name"]) : "—" ?></td>
              <td><?= date("M d, Y", strtotime($ticket["created_at"])) ?></td>
              <td><a href="../ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $recentStmt->close(); require_once __DIR__ . "/footer.php"; ?>
