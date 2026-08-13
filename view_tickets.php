<?php
/* =====================================================================
   FILE: view_tickets.php
   PURPOSE: Ticket list with role-based visibility and three-way status.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_once "includes/sla_helper.php";
require_once "includes/csrf.php";
require_once "includes/productivity_suite.php";
require_login();

$statusFilter = trim($_GET["status"] ?? "");
$directionFilter = trim($_GET["direction"] ?? "");
$search = trim($_GET["search"] ?? "");
$batchFilter = trim((string)($_GET["batch"] ?? ""));
$batchColumnReady = ticket_table_column_exists($conn, 'delivery_batch_no');
if (!$batchColumnReady) $batchFilter = "";
$priorityFilter = sla_normalize_priority((string)($_GET["priority"] ?? "normal"));
$priorityRequested = trim((string)($_GET["priority"] ?? ""));
$visibilityFilter = trim($_GET["visibility"] ?? "active");
$monthFilter = (int)($_GET["month"] ?? 0);
$yearFilter = (int)($_GET["year"] ?? 0);
$sortFilter = trim((string)($_GET["sort"] ?? "newest"));

$allowedStatuses = ticket_status_values();
$allowedDirections = ["branch_to_ho", "ho_to_branch", "branch_to_branch", "department_to_department"];
$displayStatuses = ["pending", "in_transit", "hub_received", "admin_received", "in_transit_to_department", "received"];
$allowedVisibility = ["active", "archived", "all"];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = "";
}
if (!in_array($directionFilter, $allowedDirections, true)) {
    $directionFilter = "";
}
if (!in_array($visibilityFilter, $allowedVisibility, true)) {
    $visibilityFilter = "active";
}
if (!auth_can('delivery_archive')) {
    $visibilityFilter = 'active';
}
if ($monthFilter < 1 || $monthFilter > 12) $monthFilter = 0;
if ($yearFilter < 2000 || $yearFilter > ((int)date('Y') + 1)) $yearFilter = 0;
if (!in_array($sortFilter, ['newest','oldest'], true)) $sortFilter = 'newest';
if ($priorityRequested !== '' && !array_key_exists($priorityRequested, sla_priorities())) {
    $priorityRequested = '';
}
if (is_department() && !auth_has_global_scope() && !is_admin_receiving_user()) {
    $visibilityFilter = "active";
}

$sql = "SELECT * FROM tickets WHERE parent_ticket_id IS NULL";
$params = [];
$types = "";

if (is_staff() && !auth_has_global_scope()) {
    $ownBranch = normalize_branch(current_branch());
    $ownUserId = (int)current_user_id();

    if ($visibilityFilter === "archived") {
        $sql .= " AND (COALESCE(is_archived, 0) = 1 OR COALESCE(is_skipped, 0) = 1 OR COALESCE(archive_request_status, 'none') = 'approved') AND (created_by = ? OR LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))";
        array_push($params, $ownUserId, $ownBranch, $ownBranch, $ownBranch);
        $types .= "isss";
    } elseif ($visibilityFilter === "all") {
        $sql .= " AND ((COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved' AND (LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?)))
                   OR ((COALESCE(is_archived, 0) = 1 OR COALESCE(is_skipped, 0) = 1 OR COALESCE(archive_request_status, 'none') = 'approved') AND (created_by = ? OR LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))))";
        array_push($params, $ownBranch, $ownBranch, $ownBranch, $ownUserId, $ownBranch, $ownBranch, $ownBranch);
        $types .= "sssisss";
    } else {
        $sql .= " AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved' AND (LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))";
        array_push($params, $ownBranch, $ownBranch, $ownBranch);
        $types .= "sss";
    }
} elseif (is_department() && !auth_has_global_scope()) {
    if (is_admin_receiving_user() && $visibilityFilter === "archived") {
        $sql .= " AND (COALESCE(is_archived, 0) = 1 OR COALESCE(is_skipped, 0) = 1 OR COALESCE(archive_request_status, 'none') IN ('pending','approved'))";
    } else {
        $sql .= " AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') NOT IN ('pending','approved')";
        $currentDept = (string)current_department();
        if (strcasecmp($currentDept, "Admin") === 0) {
            $sql .= " AND (direction = 'branch_to_ho'
                       OR (direction = 'ho_to_branch' AND LOWER(dept_tag) = LOWER('Admin'))
                       OR (direction = 'department_to_department' AND (LOWER(sender_branch) = LOWER('Admin') OR LOWER(receiver_branch) = LOWER('Admin'))))";
        } elseif (strcasecmp($currentDept, ticket_stock_management_department()) === 0) {
            $sql .= " AND (direction = 'ho_to_branch'
                       OR LOWER(dept_tag) = LOWER(?)
                       OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
            array_push($params, $currentDept, $currentDept);
            $types .= "ss";
        } else {
            $sql .= " AND (LOWER(dept_tag) = LOWER(?)
                       OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
            array_push($params, $currentDept, $currentDept);
            $types .= "ss";
        }
    }
} else {
    if ($visibilityFilter === "archived") {
        $sql .= " AND (COALESCE(is_archived, 0) = 1 OR COALESCE(is_skipped, 0) = 1 OR COALESCE(archive_request_status, 'none') = 'approved')";
    } elseif ($visibilityFilter === "active") {
        $sql .= " AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved'";
    }
}

if ($statusFilter !== "") {
    $sql .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}
if ($directionFilter !== "") {
    $sql .= " AND direction = ?";
    $params[] = $directionFilter;
    $types .= "s";
}
if ($priorityRequested !== "") {
    $sql .= " AND priority = ?";
    $params[] = $priorityRequested;
    $types .= "s";
}
if ($monthFilter > 0) {
    $sql .= " AND MONTH(created_at) = ?";
    $params[] = $monthFilter;
    $types .= "i";
}
if ($yearFilter > 0) {
    $sql .= " AND YEAR(created_at) = ?";
    $params[] = $yearFilter;
    $types .= "i";
}
if ($batchFilter !== "") {
    $sql .= " AND delivery_batch_no = ?";
    $params[] = $batchFilter;
    $types .= "s";
}
if ($search !== "") {
    $searchFields = "ticket_no LIKE ? OR item_description LIKE ? OR dept_tag LIKE ? OR sender_branch LIKE ? OR receiver_branch LIKE ? OR COALESCE(hub_branch,'') LIKE ? OR ticketed_by_name LIKE ? OR delivery_method LIKE ?";
    if ($batchColumnReady) $searchFields .= " OR COALESCE(delivery_batch_no,'') LIKE ?";
    $sql .= " AND (" . $searchFields . ")";
    $like = "%" . $search . "%";
    array_push($params, $like, $like, $like, $like, $like, $like, $like, $like);
    $types .= "ssssssss";
    if ($batchColumnReady) {
        $params[] = $like;
        $types .= "s";
    }
}
$sql .= $sortFilter === "oldest" ? " ORDER BY created_at ASC" : " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$tickets = $stmt->get_result();
$ticketSlaIds = [];
while ($ticketSlaRow = $tickets->fetch_assoc()) { $ticketSlaIds[] = (int)$ticketSlaRow['id']; }
$tickets->data_seek(0);
$ticketSlaMap = auth_can('sla') ? sla_fetch_map($conn, 'delivery', $ticketSlaIds) : [];

$pageTitle = $visibilityFilter === "archived" ? "Archived Deliveries" : "Delivery Tickets";
require_once "includes/header.php";

$successMessage = $_SESSION["ticket_success"] ?? "";
$errorMessage = $_SESSION["ticket_error"] ?? "";
unset($_SESSION["ticket_success"], $_SESSION["ticket_error"]);
$resultCount = $tickets->num_rows;
$bulkAssignUsers = (is_admin() || auth_has_global_scope()) && productivity_column_exists($conn, 'tickets', 'assigned_to_user_id') ? productivity_active_users($conn) : [];
$returnTo = 'view_tickets.php' . (!empty($_GET) ? '?' . http_build_query($_GET) : '');
$hasFilters = $statusFilter !== "" || $directionFilter !== "" || $priorityRequested !== "" || $search !== "" || $batchFilter !== "" || $visibilityFilter !== "active" || $monthFilter > 0 || $yearFilter > 0 || $sortFilter !== "newest";
?>

<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi <?= $visibilityFilter === 'archived' ? 'bi-archive-fill' : 'bi-list-check' ?>"></i></div>
    <div>
      <h1 class="page-title"><?= $visibilityFilter === 'archived' ? 'Archived Deliveries' : 'Delivery Tickets' ?></h1>
      <div class="page-subtitle"><?= $visibilityFilter === 'archived' ? 'Review skipped and archived ticket records retained for audit.' : 'Search, filter, review, and manage active delivery tickets.' ?></div>
    </div>
  </div>
  <div class="page-hero-actions">
    <span class="page-stat-chip"><i class="bi bi-ticket-perforated"></i> <?= (int)$resultCount ?> result<?= $resultCount === 1 ? '' : 's' ?></span>
    <?php if (auth_can('delivery_create')): ?>
      <a href="create_ticket.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> New Ticket</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($successMessage !== ""): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($successMessage) ?></div>
<?php endif; ?>
<?php if ($errorMessage !== ""): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>
<?php if ($batchFilter !== ''): ?>
  <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><i class="bi bi-boxes"></i> Showing all destination tickets under batch <strong><?= htmlspecialchars($batchFilter) ?></strong>.</div>
    <a href="view_tickets.php" class="btn btn-sm btn-outline-primary">Show All Tickets</a>
  </div>
<?php endif; ?>

<div class="card p-3 mb-3 filter-card">
  <div class="filter-toolbar">
    <div><h5><i class="bi bi-funnel me-1 text-primary"></i> Ticket Filters</h5><p>Refine the list using workflow, month, year, direction, priority, or keyword search.</p></div>
    <?php if ($hasFilters): ?><a href="view_tickets.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i> Clear Filters</a><?php endif; ?>
  </div>
  <form method="GET" class="row g-3 align-items-end">
    <?php if ($batchFilter !== ''): ?><input type="hidden" name="batch" value="<?= htmlspecialchars($batchFilter, ENT_QUOTES) ?>"><?php endif; ?>
    <?php if (auth_can('delivery_archive') && (!is_department() || is_admin_receiving_user())): ?>
      <div class="col-lg-2 col-md-4">
        <label class="form-label small">Ticket View</label>
        <select name="visibility" class="form-select form-select-sm">
          <option value="active" <?= $visibilityFilter === "active" ? "selected" : "" ?>>Active Tickets</option>
          <option value="archived" <?= $visibilityFilter === "archived" ? "selected" : "" ?>>Archived Only</option>
          <option value="all" <?= $visibilityFilter === "all" ? "selected" : "" ?>>Active + Archived</option>
        </select>
      </div>
    <?php endif; ?>
    <div class="<?= is_department() ? 'col-lg-3' : 'col-lg-2' ?> col-md-4">
      <label class="form-label small">Status</label>
      <select name="status" class="form-select form-select-sm">
        <option value="">All Statuses</option>
        <?php foreach ($displayStatuses as $status): ?>
          <option value="<?= htmlspecialchars($status) ?>" <?= $statusFilter === $status ? "selected" : "" ?>>
            <?= htmlspecialchars(ticket_status_label($status)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="<?= is_department() ? 'col-lg-3' : 'col-lg-2' ?> col-md-4">
      <label class="form-label small">Direction</label>
      <select name="direction" class="form-select form-select-sm">
        <option value="">All Directions</option>
        <option value="branch_to_ho" <?= $directionFilter === "branch_to_ho" ? "selected" : "" ?>>Branch &rarr; Head Office</option>
        <option value="ho_to_branch" <?= $directionFilter === "ho_to_branch" ? "selected" : "" ?>>Head Office Department &rarr; Branch</option>
        <option value="department_to_department" <?= $directionFilter === "department_to_department" ? "selected" : "" ?>>Department &rarr; Department</option>
        <option value="branch_to_branch" <?= $directionFilter === "branch_to_branch" ? "selected" : "" ?>>Branch &rarr; Branch</option>
      </select>
    </div>
    <div class="col-lg-2 col-md-4">
      <label class="form-label small">Priority</label>
      <select name="priority" class="form-select form-select-sm">
        <option value="">All Priorities</option>
        <?php foreach (sla_priorities() as $value => $label): ?><option value="<?= htmlspecialchars($value) ?>" <?= $priorityRequested === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-lg-2 col-md-4">
      <label class="form-label small">Month</label>
      <select name="month" class="form-select form-select-sm"><option value="0">All Months</option><?php for ($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $monthFilter===$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select>
    </div>
    <div class="col-lg-2 col-md-4">
      <label class="form-label small">Year</label>
      <select name="year" class="form-select form-select-sm"><option value="0">All Years</option><?php for ($y=(int)date('Y');$y>=2020;$y--): ?><option value="<?= $y ?>" <?= $yearFilter===$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select>
    </div>
    <div class="col-lg-2 col-md-4">
      <label class="form-label small">Sort Date</label>
      <select name="sort" class="form-select form-select-sm"><option value="newest" <?= $sortFilter==='newest'?'selected':'' ?>>Newest First</option><option value="oldest" <?= $sortFilter==='oldest'?'selected':'' ?>>Oldest First</option></select>
    </div>
    <div class="col-lg-4 col-md-8">
      <label class="form-label small">Search ticket, item, branch, department, name, or delivery method</label>
      <input type="text" name="search" class="form-control form-control-sm" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-lg-2">
      <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Filter</button>
    </div>
  </form>
</div>

<form method="post" id="deliveryBulkForm">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
  <input type="hidden" name="context" value="delivery">
  <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo, ENT_QUOTES) ?>">
  <div class="card p-3 mb-3 border-primary-subtle">
    <div class="d-flex flex-wrap align-items-end gap-2">
      <?php if (auth_can_modify_tickets()): ?>
      <div><label class="form-label small mb-1">Bulk Action</label><select name="bulk_action" class="form-select form-select-sm">
        <option value="priority">Set Priority</option>
        <?php if ($bulkAssignUsers): ?><option value="assign">Assign Owner</option><?php endif; ?>
        <?php if (is_admin()): ?><option value="archive_completed">Archive Completed</option><?php endif; ?>
      </select></div>
      <div><label class="form-label small mb-1">Priority</label><select name="priority" class="form-select form-select-sm"><?php foreach(['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $v=>$l): ?><option value="<?= $v ?>"><?= $l ?></option><?php endforeach; ?></select></div>
      <?php if ($bulkAssignUsers): ?><div style="min-width:230px"><label class="form-label small mb-1">Assign To</label><select name="assigned_to_user_id" class="form-select form-select-sm"><option value="0">Unassigned</option><?php foreach($bulkAssignUsers as $user): $name=trim((string)$user['full_name'])?:$user['username']; ?><option value="<?= (int)$user['id'] ?>"><?= htmlspecialchars($name) ?> — <?= htmlspecialchars($user['department']?:($user['branch']?:ucfirst($user['role']))) ?></option><?php endforeach; ?></select></div><?php endif; ?>
      <button formaction="bulk_ticket_action.php" class="btn btn-primary btn-sm"><i class="bi bi-lightning-charge"></i> Apply</button>
      <?php endif; ?>
      <button formaction="ticket_export.php" name="format" value="excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</button>
      <button formaction="ticket_export.php" name="format" value="pdf" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
      <span class="small text-muted ms-auto"><i class="bi bi-check2-square"></i> Select up to 100 tickets.</span>
    </div>
  </div>

<div class="card results-card">
  <div class="results-card-header">
    <div><h5><?= $visibilityFilter === 'archived' ? 'Archived Ticket Records' : 'Ticket Results' ?></h5><p>Click any row to open the complete ticket details and activity.</p></div>
    <span class="pill-soft"><i class="bi bi-eye"></i> <?= (int)$resultCount ?> visible</span>
  </div>
  <div class="table-responsive p-3 pt-0">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th style="width:38px"><input class="form-check-input" type="checkbox" id="selectAllDelivery" aria-label="Select all visible tickets"></th>
          <th>Ticket No.</th>
          <th>From</th>
          <th>Route / Destination</th>
          <th>Name</th>
          <th>Delivery Method</th>
          <th>Item</th>
          <th>Qty</th>
          <th>Status</th>
          <th>First Receiver</th>
          <th>Final Receiver</th>
          <?php if (auth_can('sla')): ?><th>SLA</th><?php endif; ?>
          <th>Date Created</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if ($tickets->num_rows === 0): ?>
          <tr><td colspan="<?= auth_can('sla') ? 14 : 13 ?>"><div class="empty-state"><div class="empty-state-icon"><i class="bi bi-inbox"></i></div><strong>No tickets found</strong><div class="small mt-1">Adjust your filters or create a new ticket.</div></div></td></tr>
        <?php else: ?>
          <?php while ($ticket = $tickets->fetch_assoc()): ?>
            <tr class="clickable-row" data-href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" style="cursor:pointer;">
              <td><input class="form-check-input ticket-select" type="checkbox" name="ticket_ids[]" value="<?= (int)$ticket['id'] ?>" aria-label="Select <?= htmlspecialchars($ticket['ticket_no']) ?>" onclick="event.stopPropagation()"></td>
              <td class="fw-semibold"><a class="ticket-number-link" href="ticket_details.php?id=<?= (int)$ticket['id'] ?>"><?= htmlspecialchars($ticket["ticket_no"]) ?></a><?php if (ticket_delivery_batch_no($ticket) !== ""): ?><div><span class="badge bg-info-subtle text-info-emphasis border mt-1"><?= htmlspecialchars(ticket_delivery_batch_no($ticket)) ?></span></div><?php endif; ?><?php if (ticket_is_followup($ticket)): ?><div><span class="badge bg-primary-subtle text-primary-emphasis border mt-1">Follow-up</span></div><?php endif; ?></td>
              <td><?= htmlspecialchars($ticket["sender_branch"]) ?></td>
              <td>
                <?php if (is_three_way_ticket($ticket)): ?>
                  <div><?= htmlspecialchars(ticket_intermediary_label($ticket)) ?></div>
                  <div class="small text-muted">Final: <?= htmlspecialchars(ticket_final_destination_label($ticket)) ?></div>
                <?php else: ?>
                  <?= htmlspecialchars($ticket["receiver_branch"]) ?>
                <?php endif; ?>
              </td>
              <td><?= !empty($ticket["ticketed_by_name"]) ? htmlspecialchars($ticket["ticketed_by_name"]) : '<span class="text-muted small">—</span>' ?></td>
              <td><?= ticket_is_followup($ticket) ? '<span class="badge bg-primary-subtle text-primary-emphasis border">Parent ticket</span>' : (!empty($ticket["delivery_method"]) ? htmlspecialchars($ticket["delivery_method"]) : '<span class="text-muted small">—</span>') ?></td>
              <td style="min-width:180px;"><?= htmlspecialchars($ticket["item_description"]) ?></td>
              <td><?= (int)$ticket["quantity"] ?></td>
              <td>
                <span class="badge badge-status <?= ticket_status_class($ticket["status"]) ?>">
                  <?= htmlspecialchars(ticket_status_label($ticket["status"], $ticket)) ?>
                </span>
                <?php if (ticket_is_skipped($ticket) && archive_request_is_pending($ticket)): ?>
                  <span class="badge bg-warning text-dark mt-1"><i class="bi bi-shield-exclamation"></i> Archived — Under Review</span>
                <?php elseif (ticket_is_skipped($ticket)): ?>
                  <span class="badge bg-secondary mt-1"><i class="bi bi-archive-fill"></i> Archived</span>
                <?php elseif (archive_request_status($ticket) === "rejected"): ?>
                  <span class="badge bg-light text-dark border mt-1"><i class="bi bi-x-circle"></i> Archive Request Rejected</span>
                <?php endif; ?>
              </td>
              <td>
                <?= ticket_first_receiver_name($ticket) !== ''
                    ? htmlspecialchars(ticket_first_receiver_name($ticket))
                    : '<span class="text-muted small">—</span>' ?>
                <?php if (ticket_receiving_check_is_recorded($ticket)): ?>
                  <div class="mt-1"><span class="badge <?= ticket_receiving_check_class((string)$ticket['receiving_check_status']) ?>"><i class="bi <?= ticket_receiving_check_icon((string)$ticket['receiving_check_status']) ?>"></i> <?= htmlspecialchars(ticket_receiving_check_label((string)$ticket['receiving_check_status'])) ?></span></div>
                <?php elseif (!empty($ticket['admin_received_at'])): ?>
                  <div class="small text-warning mt-1">Check not recorded</div>
                <?php endif; ?>
              </td>
              <td>
                <?= !empty($ticket["final_receiver_name"])
                    ? htmlspecialchars($ticket["final_receiver_name"])
                    : '<span class="text-muted small">—</span>' ?>
              </td>
              <?php if (auth_can('sla')): ?>
              <td>
                <?php $rowSla = $ticketSlaMap[(int)$ticket['id']] ?? null; $rowSlaState = $rowSla ? sla_effective_state($rowSla) : 'not_set'; ?>
                <span class="badge <?= sla_state_class($rowSlaState) ?>"><i class="bi <?= sla_state_icon($rowSlaState) ?>"></i> <?= htmlspecialchars(sla_state_label($rowSlaState)) ?></span>
                <?php if ($rowSla): ?><div class="mt-1"><span class="badge <?= sla_priority_class((string)$rowSla['priority']) ?>"><?= htmlspecialchars(sla_priority_label((string)$rowSla['priority'])) ?></span></div><?php endif; ?>
                <?php if ($rowSla && !empty($rowSla['resolution_due_at']) && !in_array($rowSlaState, ['met','missed','cancelled'], true)): ?><div class="small text-muted mt-1"><?= date('M d, g:i A', strtotime($rowSla['resolution_due_at'])) ?></div><?php endif; ?>
              </td>
              <?php endif; ?>
              <td><?= date("M d, Y", strtotime($ticket["created_at"])) ?></td>
              <td>
                <div class="d-flex flex-wrap gap-1">
                  <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-eye"></i> View
                  </a>
                  <?php if (can_branch_edit_ticket($ticket)): ?>
                    <a href="edit_ticket.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-primary">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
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
</form>
<script>document.getElementById('selectAllDelivery')?.addEventListener('change',function(){document.querySelectorAll('#deliveryBulkForm .ticket-select').forEach(cb=>cb.checked=this.checked);});</script>

<script>
document.querySelectorAll(".clickable-row").forEach(function(row) {
  row.addEventListener("click", function(event) {
    if (event.target.closest("a")) return;
    window.location = row.dataset.href;
  });
});
</script>

<?php $stmt->close(); require_once "includes/footer.php"; ?>
