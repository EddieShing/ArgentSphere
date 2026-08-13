<?php
/* =====================================================================
   FILE: dashboard.php
   PURPOSE: Role-based ArgentSphere dashboard with the complete
            Branch -> Admin -> Department workflow status summary.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_once "includes/chat_helper.php";
require_login();

$userDetailStmt = $conn->prepare("SELECT id, username, full_name, profile_picture, role, branch, department, access_level, email, contact_number, account_status, last_login, created_at FROM users WHERE id = ?");
$currentUserId = (int)current_user_id();
$userDetailStmt->bind_param("i", $currentUserId);
$userDetailStmt->execute();
$dashboardUser = $userDetailStmt->get_result()->fetch_assoc();
$userDetailStmt->close();

$whereSql = " WHERE parent_ticket_id IS NULL AND COALESCE(is_archived, 0) = 0 AND COALESCE(is_skipped, 0) = 0 AND COALESCE(archive_request_status, 'none') <> 'approved'";
$params = [];
$types = "";

if (is_staff() && !auth_has_global_scope()) {
    $whereSql .= " AND (LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))";
    $branch = normalize_branch(current_branch());
    $params = [$branch, $branch, $branch];
    $types = "sss";
} elseif (is_department() && !auth_has_global_scope()) {
    $currentDept = (string)current_department();
    if (strcasecmp($currentDept, "Admin") === 0) {
        $whereSql .= " AND (direction = 'branch_to_ho' OR (direction = 'ho_to_branch' AND LOWER(dept_tag) = LOWER('Admin')) OR (direction = 'department_to_department' AND (LOWER(sender_branch) = LOWER('Admin') OR LOWER(receiver_branch) = LOWER('Admin'))))";
    } elseif (strcasecmp($currentDept, ticket_stock_management_department()) === 0) {
        $whereSql .= " AND (direction = 'ho_to_branch' OR LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
        $params = [$currentDept, $currentDept];
        $types = "ss";
    } else {
        $whereSql .= " AND (LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
        $params = [$currentDept, $currentDept];
        $types = "ss";
    }
}

$countSql = "SELECT status, COUNT(*) AS total FROM tickets" . $whereSql . " GROUP BY status";
$countStmt = $conn->prepare($countSql);
if ($types !== "") {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();

$statuses = ticket_status_values();
$counts = array_fill_keys($statuses, 0);
while ($row = $countResult->fetch_assoc()) {
    if (isset($counts[$row["status"]])) {
        $counts[$row["status"]] = (int)$row["total"];
    }
}
$countStmt->close();

$recentSql = "SELECT * FROM tickets" . $whereSql . " ORDER BY created_at DESC LIMIT 10";
$recentStmt = $conn->prepare($recentSql);
if ($types !== "") {
    $recentStmt->bind_param($types, ...$params);
}
$recentStmt->execute();
$recentTickets = $recentStmt->get_result();

// Access-based report displayed beside the animated chart.
$reportSql = "SELECT direction, sender_branch, receiver_branch, hub_branch, dept_tag FROM tickets" . $whereSql;
$reportStmt = $conn->prepare($reportSql);
if ($types !== "") {
    $reportStmt->bind_param($types, ...$params);
}
$reportStmt->execute();
$reportResult = $reportStmt->get_result();
$reportBreakdown = [];
while ($route = $reportResult->fetch_assoc()) {
    $label = 'Unassigned';
    if (auth_has_global_scope()) {
        $source = ticket_sender_label($route);
        $target = ticket_final_destination_label($route);
        $label = trim($source . ' → ' . $target, ' →');
        if ($label === '') $label = 'Unassigned';
    } elseif (is_department()) {
        $label = ticket_sender_label($route);
        if ($label === '') $label = 'Head Office';
    } elseif (is_staff()) {
        $myBranch = normalize_branch(current_branch());
        if (branch_equals($route['hub_branch'] ?? '', $myBranch)
            && !branch_equals($route['sender_branch'] ?? '', $myBranch)
            && !branch_equals($route['receiver_branch'] ?? '', $myBranch)) {
            $source = trim((string)($route['sender_branch'] ?? ''));
            $target = trim((string)($route['receiver_branch'] ?? ''));
            $label = 'Hub: ' . ($source !== '' ? $source : 'Sender') . ' → ' . ($target !== '' ? $target : 'Destination');
        } elseif (branch_equals($route['sender_branch'] ?? '', $myBranch)) {
            if (($route['direction'] ?? '') === 'branch_to_ho') {
                $target = trim((string)($route['dept_tag'] ?? ''));
                $label = 'Department: ' . ($target !== '' ? $target : 'Head Office');
            } else {
                $target = trim((string)($route['receiver_branch'] ?? ''));
                $hub = trim((string)($route['hub_branch'] ?? ''));
                $label = 'Branch: ' . ($target !== '' ? $target : 'Unassigned') . ($hub !== '' ? ' via ' . $hub . ' Hub' : '');
            }
        } else {
            $source = ticket_sender_label($route);
            $label = 'From: ' . ($source !== '' ? $source : 'Head Office');
        }
    } else {
        if (($route['direction'] ?? '') === 'branch_to_ho') {
            $target = trim((string)($route['dept_tag'] ?? ''));
            $label = 'Department: ' . ($target !== '' ? $target : 'Head Office');
        } else {
            $target = trim((string)($route['receiver_branch'] ?? ''));
            $label = 'Branch: ' . ($target !== '' ? $target : 'Unassigned');
        }
    }
    $reportBreakdown[$label] = ($reportBreakdown[$label] ?? 0) + 1;
}
$reportStmt->close();
uksort($reportBreakdown, function ($left, $right) use ($reportBreakdown) {
    $countCompare = ($reportBreakdown[$right] ?? 0) <=> ($reportBreakdown[$left] ?? 0);
    return $countCompare !== 0 ? $countCompare : strcasecmp($left, $right);
});
$reportTotalTickets = array_sum($reportBreakdown);
$reportBreakdown = array_slice($reportBreakdown, 0, 8, true);
$reportTitle = auth_has_global_scope()
    ? 'System-Wide Delivery Activity'
    : (is_department() ? 'Branch Report' : (is_staff() ? 'Branch Activity Report' : 'Department / Branch Report'));
$reportDescription = auth_has_global_scope()
    ? 'Ticket activity across all branches, hubs, and departments.'
    : (is_department()
        ? 'Ticket volume by sending branch.'
        : (is_staff() ? 'Ticket activity with connected departments and branches.' : 'Ticket volume by destination department or branch.'));

$pageTitle = "Delivery Dashboard";
require_once "includes/header.php";
?>

<?php if (isset($_GET['password_changed'])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> Your password was changed successfully.</div>
<?php endif; ?>

<?php if (is_admin() && $archiveRequestCount > 0): ?>
  <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <i class="bi bi-shield-exclamation"></i>
      <strong><?= (int)$archiveRequestCount ?> archive request<?= $archiveRequestCount === 1 ? "" : "s" ?> awaiting review.</strong>
      The tickets are already hidden from active queues. Admin must confirm the archive or reject it and restore the ticket.
    </div>
    <a href="archive_requests.php" class="btn btn-warning btn-sm"><i class="bi bi-shield-check"></i> Review Requests</a>
  </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 section-header">
  <div>
    <span class="module-eyebrow delivery"><i class="bi bi-truck"></i> Delivery Workspace</span>
    <h4 class="page-title mt-2">Delivery Dashboard</h4>
    <div class="page-subtitle">
      <?php if (is_admin() || auth_has_global_scope()): ?>
        System-wide delivery and receiving status across all branches and departments.
      <?php elseif (is_department() && strcasecmp((string)current_department(), "Admin") === 0): ?>
        Incoming Branch &rarr; Head Office Admin Receiving queue.
      <?php elseif (is_department()): ?>
        Tickets routed to <?= htmlspecialchars(current_department()) ?>.
      <?php else: ?>
        Tickets created by or delivered to <?= htmlspecialchars(current_branch()) ?>.
      <?php endif; ?>
    </div>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <?php if (auth_can('sla')): ?><a href="sla_dashboard.php?module=delivery" class="btn btn-outline-primary btn-sm"><i class="bi bi-stopwatch"></i> SLA Performance</a><?php endif; ?>
    <?php if (auth_can('delivery_create')): ?>
      <a href="create_ticket.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> New Ticket</a>
    <?php endif; ?>
  </div>
</div>

<?php
$dashboardAssignment = is_department() ? current_department() : current_branch();
$dashboardAccountType = is_admin()
    ? 'MIS Administrator'
    : (is_department() ? 'Department Account' : 'Branch Account');
$dashboardAccessLabel = is_admin()
    ? 'Full Access'
    : auth_access_level_label(current_access_level());
$dashboardLastLogin = !empty($dashboardUser['last_login'])
    ? date('M d, Y g:i A', strtotime($dashboardUser['last_login']))
    : 'First login';
$dashboardEmailLabel = trim((string)($dashboardUser['email'] ?? '')) !== ''
    ? '@' . trim((string)$dashboardUser['email'])
    : '@' . current_username();
$dashboardAvatarUrl = chat_profile_picture_url($dashboardUser);
$dashboardActiveDeliveries = (int)$counts['pending']
    + (int)$counts['in_transit']
    + (int)$counts['hub_received']
    + (int)$counts['admin_received']
    + (int)$counts['in_transit_to_department']
    + (int)$counts['return_in_transit'];
$dashboardMovingDeliveries = (int)$counts['in_transit']
    + (int)$counts['in_transit_to_department']
    + (int)$counts['return_in_transit'];
$dashboardWaitingDeliveries = (int)$counts['pending']
    + (int)$counts['hub_received']
    + (int)$counts['admin_received'];
$dashboardCompletedDeliveries = (int)$counts['received'];
$dashboardRejectedDeliveries = (int)$counts['rejected'] + (int)$counts['return_in_transit'] + (int)$counts['returned'];
$dashboardPipelineTotal = array_sum($counts);
$dashboardCompletionRate = $dashboardPipelineTotal > 0
    ? (int)round(($dashboardCompletedDeliveries / $dashboardPipelineTotal) * 100)
    : 0;
?>

<div class="dashboard-overview-grid mb-4">
<div class="dashboard-user-compact" aria-label="Current account overview">
  <div class="dashboard-user-main">
    <div class="dashboard-user-avatar">
      <?php if ($dashboardAvatarUrl !== ''): ?>
        <img src="<?= htmlspecialchars($dashboardAvatarUrl, ENT_QUOTES) ?>" alt="Profile picture"
             onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
        <i class="bi bi-person-fill d-none"></i>
      <?php else: ?>
        <i class="bi bi-person-fill"></i>
      <?php endif; ?>
    </div>
    <div class="dashboard-user-identity">
      <div class="dashboard-user-name"><?= htmlspecialchars(($dashboardUser['full_name'] ?? '') ?: current_username()) ?></div>
      <div class="dashboard-user-subline">
        <span><?= htmlspecialchars($dashboardEmailLabel) ?></span>
        <span class="dashboard-user-dot" aria-hidden="true"></span>
        <span><?= htmlspecialchars($dashboardAccountType) ?></span>
        <span class="dashboard-user-dot" aria-hidden="true"></span>
        <span><?= htmlspecialchars($dashboardAccessLabel) ?></span>
      </div>
    </div>
  </div>

  <div class="dashboard-user-meta">
    <div class="dashboard-user-meta-item" title="Assigned branch or department">
      <i class="bi bi-geo-alt"></i>
      <span><small>Assigned</small><strong><?= htmlspecialchars($dashboardAssignment) ?></strong></span>
    </div>
    <div class="dashboard-user-meta-item" title="Last successful login">
      <i class="bi bi-clock-history"></i>
      <span><small>Last login</small><strong><?= htmlspecialchars($dashboardLastLogin) ?></strong></span>
    </div>
    <span class="dashboard-user-status"><i class="bi bi-check-circle-fill"></i> Active</span>
  </div>

  <a href="profile.php" class="btn btn-outline-primary btn-sm dashboard-user-profile-btn" title="Open user details">
    <i class="bi bi-person-badge"></i><span>Profile</span>
  </a>
</div>

<a href="view_tickets.php" class="dashboard-logistics-card text-decoration-none" aria-label="Open logistics ticket statistics">
  <div class="dashboard-logistics-header">
    <div>
      <div class="dashboard-logistics-eyebrow"><i class="bi bi-truck"></i> Logistics Snapshot</div>
      <div class="dashboard-logistics-title">Live delivery movement</div>
    </div>
    <span class="dashboard-logistics-total"><?= $dashboardPipelineTotal ?> tickets</span>
  </div>

  <div class="dashboard-logistics-body">
    <div class="dashboard-logistics-progress">
      <div class="dashboard-logistics-progress-top">
        <span>Completion rate</span>
        <strong><?= $dashboardCompletionRate ?>%</strong>
      </div>
      <div class="progress" role="progressbar" aria-label="Completed logistics tickets" aria-valuenow="<?= $dashboardCompletionRate ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: <?= $dashboardCompletionRate ?>%"></div>
      </div>
    </div>

    <div class="dashboard-logistics-stats">
      <div class="dashboard-logistics-stat">
        <span class="dashboard-logistics-stat-icon moving"><i class="bi bi-truck"></i></span>
        <span><small>In movement</small><strong><?= $dashboardMovingDeliveries ?></strong></span>
      </div>
      <div class="dashboard-logistics-stat">
        <span class="dashboard-logistics-stat-icon waiting"><i class="bi bi-hourglass-split"></i></span>
        <span><small>Waiting action</small><strong><?= $dashboardWaitingDeliveries ?></strong></span>
      </div>
      <div class="dashboard-logistics-stat">
        <span class="dashboard-logistics-stat-icon completed"><i class="bi bi-check2-circle"></i></span>
        <span><small>Completed</small><strong><?= $dashboardCompletedDeliveries ?></strong></span>
      </div>
      <div class="dashboard-logistics-stat">
        <span class="dashboard-logistics-stat-icon rejected"><i class="bi bi-arrow-return-left"></i></span>
        <span><small>Rejected / Return</small><strong><?= $dashboardRejectedDeliveries ?></strong></span>
      </div>
    </div>
  </div>
</a>
</div>

<div class="row g-3 mb-4">
  <?php
    $cardConfig = [
        "pending" => ["text-warning", "Pending Dispatch"],
        "in_transit" => ["text-info", "In Transit / To Receiving Point"],
        "hub_received" => ["text-primary", "Ready for Hub Pickup"],
        "admin_received" => ["text-primary", "Received by Admin / Stock Management"],
        "in_transit_to_department" => ["text-warning", "For Final Delivery"],
        "received" => ["text-success", "Received / Complete"],
        "rejected" => ["text-danger", "Rejected Before Dispatch"],
        "return_in_transit" => ["text-danger", "Rejected / Returning"],
        "returned" => ["text-secondary", "Return Completed"],
    ];
    $kpiAccentColors = [
        "pending" => "#f4b400",
        "in_transit" => "#00b8d9",
        "hub_received" => "#0d6efd",
        "admin_received" => "#2f80ed",
        "in_transit_to_department" => "#9b51e0",
        "received" => "#198754",
        "rejected" => "#dc3545",
        "return_in_transit" => "#e55353",
        "returned" => "#6c757d",
    ];
    $kpiSoftColors = [
        "pending" => "#fff7da",
        "in_transit" => "#e0f8ff",
        "hub_received" => "#e8f1ff",
        "admin_received" => "#edf4ff",
        "in_transit_to_department" => "#f4ebff",
        "received" => "#eafaf0",
        "rejected" => "#fff0f1",
        "return_in_transit" => "#fff4f4",
        "returned" => "#f1f3f5",
    ];
  ?>
  <?php foreach ($cardConfig as $status => [$iconClass, $label]): ?>
    <div class="col-xl col-lg-4 col-md-6">
      <a href="view_tickets.php?status=<?= urlencode($status) ?>" class="text-decoration-none text-dark">
        <div class="card p-3 h-100 dashboard-kpi-card" style="--accent-strip: <?= $kpiAccentColors[$status] ?? "#2563eb" ?>; --accent-soft: <?= $kpiSoftColors[$status] ?? "#f8fafc" ?>;">
          <div class="d-flex justify-content-between align-items-center gap-3">
            <div>
              <div class="kpi-label"><?= htmlspecialchars($label) ?></div>
              <div class="kpi-value"><?= $counts[$status] ?></div>
              <div class="kpi-meta">Current tickets in this workflow stage</div>
            </div>
            <div class="kpi-icon-wrap"><i class="bi <?= ticket_status_icon($status) ?> <?= $iconClass ?>"></i></div>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<?php
$chartLabels = [
    "pending" => "Pending Dispatch",
    "in_transit" => "In Transit / To Receiving Point",
    "hub_received" => "Ready for Hub Pickup",
    "admin_received" => "Received by Admin / Stock Management",
    "in_transit_to_department" => "For Final Delivery",
    "received" => "Received / Complete",
    "rejected" => "Rejected Before Dispatch",
    "return_in_transit" => "Rejected / Returning",
    "returned" => "Return Completed",
];

$chartColors = [
    "pending" => "#f4b400",
    "in_transit" => "#00b8d9",
    "hub_received" => "#0d6efd",
    "admin_received" => "#2f80ed",
    "in_transit_to_department" => "#9b51e0",
    "received" => "#198754",
    "rejected" => "#dc3545",
    "return_in_transit" => "#e55353",
    "returned" => "#6c757d",
];

$chartRows = [];
$totalTickets = 0;
foreach ($chartLabels as $status => $label) {
    $value = (int)($counts[$status] ?? 0);
    $totalTickets += $value;
    $chartRows[] = [$label, $value];
}
?>

<div class="card shadow-sm mb-4 ticket-chart-card">
  <div class="card-body p-3 p-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
      <div>
        <h5 class="mb-1"><i class="bi bi-pie-chart-fill text-info me-1"></i> Delivery Status Distribution</h5>
        <div class="text-muted small">Live overview based on the same access restrictions applied to this dashboard.</div>
      </div>
      <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
        <i class="bi bi-box me-1"></i> Live Status Chart
      </span>
    </div>

    <div class="row g-3 align-items-center">
      <div class="col-lg-7">
        <div class="chart-motion-stage" id="ticketChartStage">
          <div class="chart-motion-glow"></div>
          <div id="ticketStatusPieChart" class="ticket-status-chart" role="img" aria-label="Donut chart of ticket statuses"></div>
        </div>
        <div id="ticketChartFallback" class="alert alert-light border text-center d-none mb-0">
          No delivery status data is available yet.
        </div>
      </div>

      <div class="col-lg-5">
        <div class="border rounded-3 p-3 h-100 bg-light-subtle">
          <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
            <div>
              <h6 class="mb-1"><i class="bi bi-bar-chart-line-fill text-primary me-1"></i> <?= htmlspecialchars($reportTitle) ?></h6>
              <div class="text-muted small"><?= htmlspecialchars($reportDescription) ?></div>
            </div>
            <span class="badge bg-white text-dark border"><?= $reportTotalTickets ?> tickets</span>
          </div>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 chart-summary-table">
              <thead>
                <tr><th>Department / Branch</th><th class="text-end">Tickets</th><th class="text-end">Share</th></tr>
              </thead>
              <tbody>
                <?php if (empty($reportBreakdown)): ?>
                  <tr><td colspan="3" class="text-center text-muted py-4">No report data available.</td></tr>
                <?php else: ?>
                  <?php foreach ($reportBreakdown as $label => $value): ?>
                    <?php $percentage = $reportTotalTickets > 0 ? ((int)$value / $reportTotalTickets) * 100 : 0; ?>
                    <tr>
                      <td class="text-break"><?= htmlspecialchars($label) ?></td>
                      <td class="text-end fw-semibold"><?= (int)$value ?></td>
                      <td class="text-end text-muted"><?= number_format($percentage, 1) ?>%</td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="small text-muted mt-3">
            <i class="bi bi-info-circle me-1"></i> The left chart shows status distribution. This report summarizes the connected departments or branches.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.ticket-chart-card{overflow:hidden;position:relative}
.ticket-chart-card::after{content:"";position:absolute;width:220px;height:220px;border-radius:50%;right:-90px;top:-110px;background:radial-gradient(circle,rgba(59,130,246,.10),transparent 70%);pointer-events:none}
.chart-motion-stage{position:relative;width:100%;height:370px;min-height:330px;display:grid;place-items:center;perspective:900px;overflow:hidden;border-radius:22px;background:radial-gradient(circle at center,rgba(37,99,235,.045),transparent 58%)}
.chart-motion-glow{position:absolute;width:64%;height:42%;border-radius:50%;left:18%;bottom:10%;background:radial-gradient(ellipse,rgba(14,165,233,.15),transparent 68%);filter:blur(18px);pointer-events:none}
.ticket-status-chart{width:100%;height:360px;min-height:320px;filter:drop-shadow(0 18px 18px rgba(15,23,42,.10));animation:chartEnter .45s ease-out both}
.chart-motion-stage:hover .ticket-status-chart{filter:drop-shadow(0 22px 20px rgba(15,23,42,.14))}
.chart-summary-table td{padding-top:.7rem;padding-bottom:.7rem}
.chart-color-dot{display:inline-block;width:11px;height:11px;margin-right:.5rem;border-radius:50%;vertical-align:0}
@keyframes chartEnter{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:767.98px){.chart-motion-stage{height:310px;min-height:290px}.ticket-status-chart{height:300px;min-height:280px}}
@media(prefers-reduced-motion:reduce){.ticket-chart-card *{scroll-behavior:auto!important}.ticket-status-chart{animation:none!important}}
</style>

<div class="section-header mb-2">
  <div>
    <h5 class="section-title">Recent Delivery Tickets</h5>
    <div class="section-subtitle">Latest active tickets visible within your current access level.</div>
  </div>
  <a href="view_tickets.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-check"></i> View All</a>
</div>

<div class="card p-3 ticket-list-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Ticket No.</th>
          <th>From</th>
          <th>Target</th>
          <th>Name</th>
          <th>Delivery Method</th>
          <th>Item</th>
          <th>Qty</th>
          <th>Status</th>
          <th>First Receiver</th>
          <th>Final Receiver</th>
          <th>Date</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentTickets->num_rows === 0): ?>
          <tr><td colspan="12" class="text-center text-muted py-4">No tickets yet.</td></tr>
        <?php else: ?>
          <?php while ($ticket = $recentTickets->fetch_assoc()): ?>
            <tr class="clickable-row" data-href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" style="cursor:pointer;">
              <td class="fw-semibold"><?= htmlspecialchars($ticket["ticket_no"]) ?><?php if (ticket_delivery_batch_no($ticket) !== ""): ?><div><span class="badge bg-info-subtle text-info-emphasis border mt-1"><?= htmlspecialchars(ticket_delivery_batch_no($ticket)) ?></span></div><?php endif; ?><?php if (ticket_is_followup($ticket)): ?><div><span class="badge bg-primary-subtle text-primary-emphasis border mt-1">Follow-up</span></div><?php endif; ?></td>
              <td><?= htmlspecialchars($ticket["sender_branch"]) ?></td>
              <td>
                <?php if (is_three_way_ticket($ticket)): ?>
                  <?= htmlspecialchars(ticket_final_destination_label($ticket)) ?>
                  <div class="small text-muted">via <?= htmlspecialchars(ticket_intermediary_label($ticket)) ?></div>
                <?php else: ?>
                  <?= htmlspecialchars($ticket["receiver_branch"]) ?>
                <?php endif; ?>
              </td>
              <td><?= !empty($ticket["ticketed_by_name"]) ? htmlspecialchars($ticket["ticketed_by_name"]) : "—" ?></td>
              <td><?= ticket_is_followup($ticket) ? '<span class="badge bg-primary-subtle text-primary-emphasis border">Parent ticket</span>' : (!empty($ticket["delivery_method"]) ? htmlspecialchars($ticket["delivery_method"]) : "—") ?></td>
              <td><?= htmlspecialchars($ticket["item_description"]) ?></td>
              <td><?= (int)$ticket["quantity"] ?></td>
              <td>
                <span class="badge badge-status <?= ticket_status_class($ticket["status"]) ?>">
                  <?= htmlspecialchars(ticket_status_label($ticket["status"], $ticket)) ?>
                </span>
                <?php if (archive_request_is_pending($ticket)): ?>
                  <span class="badge bg-warning text-dark mt-1"><i class="bi bi-shield-exclamation"></i> Archive Review Pending</span>
                <?php endif; ?>
              </td>
              <td><?= ticket_first_receiver_name($ticket) !== "" ? htmlspecialchars(ticket_first_receiver_name($ticket)) : "—" ?></td>
              <td><?= !empty($ticket["final_receiver_name"]) ? htmlspecialchars($ticket["final_receiver_name"]) : "—" ?></td>
              <td><?= date("M d, Y", strtotime($ticket["created_at"])) ?></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                  <?php if (can_branch_edit_ticket($ticket)): ?>
                    <a href="edit_ticket.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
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

<script src="assets/native-charts.js?v=38.0"></script>
<script>
(function () {
  "use strict";

  const chartRows = <?= json_encode($chartRows, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  const chartColors = <?= json_encode(array_values($chartColors), JSON_UNESCAPED_SLASHES) ?>;
  const chartElement = document.getElementById("ticketStatusPieChart");
  const fallbackElement = document.getElementById("ticketChartFallback");

  function showFallback(message) {
    if (chartElement) chartElement.classList.add("d-none");
    if (fallbackElement) {
      fallbackElement.textContent = message || "The status chart is temporarily unavailable.";
      fallbackElement.classList.remove("d-none");
    }
  }

  function drawTicketStatusChart() {
    if (!chartElement || !window.ArgentCharts) {
      showFallback("The local chart renderer could not be initialized. Please reload the page.");
      return;
    }
    if (fallbackElement) fallbackElement.classList.add("d-none");
    chartElement.classList.remove("d-none");
    window.ArgentCharts.renderDonut(chartElement, chartRows, {
      colors: chartColors,
      centerLabel: "Tickets",
      ariaLabel: "Delivery status distribution",
      emptyMessage: "No delivery status data is available yet.",
      showLegend: true,
      startAngle: -35
    });
  }

  drawTicketStatusChart();

  document.querySelectorAll(".clickable-row").forEach(function(row) {
    row.addEventListener("click", function(event) {
      if (event.target.closest("a, button, input, select, textarea")) return;
      window.location.assign(row.dataset.href);
    });
  });
})();
</script>

<?php $recentStmt->close(); require_once "includes/footer.php"; ?>
