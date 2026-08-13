<?php
/* =====================================================================
   FILE: records_center.php
   PURPOSE: Unified completed and archived ticket records center.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/unified_ticket_helper.php';
require_login();

$monthFilter = (int)($_GET['month'] ?? 0);
$yearFilter = (int)($_GET['year'] ?? 0);
$sortFilter = in_array((string)($_GET['sort'] ?? 'newest'), ['newest', 'oldest'], true)
    ? (string)($_GET['sort'] ?? 'newest')
    : 'newest';
if ($monthFilter < 1 || $monthFilter > 12) $monthFilter = 0;
if ($yearFilter < 2000 || $yearFilter > ((int)date('Y') + 1)) $yearFilter = 0;

$canViewArchives = auth_can('records_archives');
$summary = unified_records_summary($conn);
$recentClosed = unified_fetch_results($conn, '', 'all', 'closed', 100, $monthFilter, $yearFilter);
if ($sortFilter === 'oldest') {
    $recentClosed = array_reverse($recentClosed);
}
$recentClosed = array_slice($recentClosed, 0, 30);
$totalCompleted = $summary['delivery_completed'] + $summary['request_completed'] + $summary['service_completed'];
$totalArchived = $summary['delivery_archived'] + $summary['request_archived'] + $summary['service_archived'];
$totalRecords = $totalCompleted + ($canViewArchives ? $totalArchived : 0);

$pageTitle = 'Records Center';
require_once 'includes/header.php';

function records_module_icon(string $module): string {
    return match ($module) {
        'request' => 'bi-inbox',
        'service' => 'bi-tools',
        default => 'bi-truck',
    };
}
?>

<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-archive-fill"></i></div>
    <div>
      <h1 class="page-title">Ticket Records Center</h1>
      <div class="page-subtitle">Review <?= $canViewArchives ? 'completed and archived' : 'completed' ?> Delivery, Request, and Service records from one access-aware page.</div>
    </div>
  </div>
  <div class="page-hero-actions">
    <a class="btn btn-outline-primary" href="unified_search.php?state=closed"><i class="bi bi-search"></i> Search Closed Records</a>
    <a class="btn btn-outline-success" href="unified_search.php?state=closed&export=csv"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
  </div>
</div>

<div class="row g-3 mb-4 records-summary-row">
  <div class="<?= $canViewArchives ? 'col-xl-3' : 'col-xl-4' ?> col-md-6">
    <a class="card p-3 records-summary-card total text-decoration-none" href="unified_search.php?state=<?= $canViewArchives ? 'closed' : 'completed' ?>" aria-label="View <?= $canViewArchives ? 'all closed records' : 'completed records' ?>">
      <div><span><?= $canViewArchives ? 'All Closed Records' : 'Completed Records' ?></span><strong><?= $totalRecords ?></strong><small><?= $canViewArchives ? 'Completed and archived tickets' : 'Accessible completed tickets' ?></small></div>
      <i class="bi bi-arrow-up-right-circle"></i>
    </a>
  </div>
  <div class="<?= $canViewArchives ? 'col-xl-3' : 'col-xl-4' ?> col-md-6">
    <a class="card p-3 records-summary-card completed text-decoration-none" href="unified_search.php?state=completed" aria-label="View completed records">
      <div><span>Completed</span><strong><?= $totalCompleted ?></strong><small>Successfully closed workflows</small></div>
      <i class="bi bi-arrow-up-right-circle"></i>
    </a>
  </div>
  <?php if ($canViewArchives): ?>
  <div class="col-xl-3 col-md-6">
    <a class="card p-3 records-summary-card archived text-decoration-none" href="unified_search.php?state=archived" aria-label="View archived records">
      <div><span>Archived</span><strong><?= $totalArchived ?></strong><small>Retained for audit and reference</small></div>
      <i class="bi bi-arrow-up-right-circle"></i>
    </a>
  </div>
  <?php endif; ?>
  <div class="<?= $canViewArchives ? 'col-xl-3' : 'col-xl-4' ?> col-md-6">
    <a class="card p-3 records-summary-card search text-decoration-none" href="unified_search.php">
      <div><span>Universal Search</span><strong><i class="bi bi-search"></i></strong><small>Search every ticket workspace</small></div>
      <i class="bi bi-arrow-up-right-circle"></i>
    </a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-4">
    <div class="card p-3 records-module-card delivery h-100">
      <div class="records-module-head"><span><i class="bi bi-truck"></i></span><div><h2>Delivery Records</h2><p>Physical dispatch and receiving history</p></div></div>
      <div class="records-module-stats">
        <a href="unified_search.php?type=delivery&state=completed"><span>Completed</span><strong><?= $summary['delivery_completed'] ?></strong></a>
        <?php if ($canViewArchives): ?><a href="view_tickets.php?visibility=archived"><span>Archived</span><strong><?= $summary['delivery_archived'] ?></strong></a><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card p-3 records-module-card request h-100">
      <div class="records-module-head"><span><i class="bi bi-inbox"></i></span><div><h2>Request Records</h2><p>Department request completion history</p></div></div>
      <div class="records-module-stats">
        <a href="unified_search.php?type=request&state=completed"><span>Completed</span><strong><?= $summary['request_completed'] ?></strong></a>
        <?php if ($canViewArchives): ?><a href="request_tickets.php?visibility=archived"><span>Archived</span><strong><?= $summary['request_archived'] ?></strong></a><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card p-3 records-module-card service h-100">
      <div class="records-module-head"><span><i class="bi bi-tools"></i></span><div><h2>Service Records</h2><p>Department service and resolution history</p></div></div>
      <div class="records-module-stats">
        <a href="unified_search.php?type=service&state=completed"><span>Completed</span><strong><?= $summary['service_completed'] ?></strong></a>
        <?php if ($canViewArchives): ?><a href="service_tickets.php?visibility=archived"><span>Archived</span><strong><?= $summary['service_archived'] ?></strong></a><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="section-header mb-2">
  <div>
    <h2 class="section-title">Recent Closed Records</h2>
    <div class="section-subtitle">Filter completed, returned, or cancelled records<?= $canViewArchives ? ', including archived records,' : '' ?> by month and year.</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="unified_search.php?<?= htmlspecialchars(http_build_query(['state' => 'closed', 'month' => $monthFilter, 'year' => $yearFilter])) ?>"><i class="bi bi-list-check"></i> View All</a>
</div>

<div class="card p-3 mb-3">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-lg-3 col-md-4">
      <label class="form-label small">Month</label>
      <select name="month" class="form-select">
        <option value="0">All Months</option>
        <?php for ($m = 1; $m <= 12; $m++): ?><option value="<?= $m ?>" <?= $monthFilter === $m ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option><?php endfor; ?>
      </select>
    </div>
    <div class="col-lg-3 col-md-4">
      <label class="form-label small">Year</label>
      <select name="year" class="form-select">
        <option value="0">All Years</option>
        <?php for ($y = (int)date('Y'); $y >= 2020; $y--): ?><option value="<?= $y ?>" <?= $yearFilter === $y ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?>
      </select>
    </div>
    <div class="col-lg-3 col-md-4">
      <label class="form-label small">Sort</label>
      <select name="sort" class="form-select">
        <option value="newest" <?= $sortFilter === 'newest' ? 'selected' : '' ?>>Newest First</option>
        <option value="oldest" <?= $sortFilter === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
      </select>
    </div>
    <div class="col-lg-3 d-flex gap-2">
      <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Apply</button>
      <a class="btn btn-outline-secondary" href="records_center.php"><i class="bi bi-arrow-counterclockwise"></i></a>
    </div>
  </form>
</div>

<div class="card p-3">
  <?php if (empty($recentClosed)): ?>
    <div class="empty-state"><i class="bi bi-archive"></i><h3>No closed records yet</h3><p>Completed and archived tickets will appear here.</p></div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Type</th><th>Ticket</th><th>Details</th><th>Status</th><th>Last Activity</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($recentClosed as $row): ?>
          <tr class="clickable-row" data-href="<?= htmlspecialchars($row['url']) ?>">
            <td><span class="unified-type-badge <?= htmlspecialchars($row['module']) ?>"><i class="bi <?= records_module_icon((string)$row['module']) ?>"></i> <?= htmlspecialchars($row['module_label']) ?></span></td>
            <td><strong><?= htmlspecialchars($row['ticket_no']) ?></strong><?php if (!empty($row['archived'])): ?><div><span class="badge bg-secondary-subtle text-secondary-emphasis border mt-1">Archived</span></div><?php endif; ?></td>
            <td><strong class="d-block"><?= htmlspecialchars($row['title']) ?></strong><span class="small text-muted"><?= htmlspecialchars($row['subtitle']) ?></span></td>
            <td><span class="badge <?= htmlspecialchars($row['status_class']) ?>"><?= htmlspecialchars($row['status_label']) ?></span></td>
            <td><?= !empty($row['date']) ? date('M d, Y g:i A', strtotime($row['date'])) : '—' ?></td>
            <td><a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars($row['url']) ?>"><i class="bi bi-arrow-right"></i></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.clickable-row').forEach(function (row) {
  row.addEventListener('click', function (event) {
    if (event.target.closest('a,button,input,select,label')) return;
    window.location.href = row.dataset.href;
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
