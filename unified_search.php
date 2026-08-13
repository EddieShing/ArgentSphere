<?php
/* =====================================================================
   FILE: unified_search.php
   PURPOSE: Search Delivery, Request, and Service tickets from one page.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/unified_ticket_helper.php';
require_login();

$query = trim((string)($_GET['q'] ?? ''));
$type = unified_normalize_type((string)($_GET['type'] ?? 'all'));
$state = unified_normalize_state((string)($_GET['state'] ?? 'all'));
if ($state === 'archived' && !auth_can('records_archives')) {
    $state = 'completed';
}
$month = (int)($_GET['month'] ?? 0);
$year = (int)($_GET['year'] ?? 0);
$sort = in_array((string)($_GET['sort'] ?? 'newest'), ['newest', 'oldest'], true)
    ? (string)($_GET['sort'] ?? 'newest')
    : 'newest';
if ($month < 1 || $month > 12) $month = 0;
if ($year < 2000 || $year > ((int)date('Y') + 1)) $year = 0;
$rows = unified_fetch_results($conn, $query, $type, $state, 250, $month, $year);
if ($sort === 'oldest') {
    $rows = array_reverse($rows);
}
$counts = unified_result_counts($rows);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $filename = 'argentsphere-ticket-search-' . date('Ymd-His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo "\xEF\xBB\xBF";
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Ticket Type', 'Ticket No.', 'Title / Item', 'Route / Scope', 'Category / Method', 'Status', 'Archived', 'Last Activity']);
    foreach ($rows as $row) {
        fputcsv($output, [
            $row['module_label'],
            $row['ticket_no'],
            $row['title'],
            $row['subtitle'],
            $row['meta'],
            $row['status_label'],
            !empty($row['archived']) ? 'Yes' : 'No',
            $row['date'],
        ]);
    }
    fclose($output);
    exit();
}

$pageTitle = 'Universal Ticket Search';
require_once 'includes/header.php';

function unified_module_icon(string $module): string {
    return match ($module) {
        'request' => 'bi-inbox',
        'service' => 'bi-tools',
        default => 'bi-truck',
    };
}
?>

<div class="page-hero compact-search-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-search"></i></div>
    <div>
      <h1 class="page-title">Universal Ticket Search</h1>
      <div class="page-subtitle">Search Delivery, Request, and Service tickets using one access-aware search tool.</div>
    </div>
  </div>
  <div class="page-hero-actions">
    <a class="btn btn-outline-primary" href="records_center.php"><i class="bi bi-archive"></i> Records Center</a>
  </div>
</div>

<div class="card p-3 mb-3 unified-search-panel">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-xl-4 col-lg-5">
      <label class="form-label">Search all ticket types</label>
      <div class="input-group unified-search-input">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" class="form-control" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Ticket number, item, subject, branch, department, staff, or delivery method">
      </div>
    </div>
    <div class="col-xl-2 col-lg-2 col-md-4">
      <label class="form-label">Ticket Type</label>
      <select class="form-select" name="type">
        <option value="all" <?= $type === 'all' ? 'selected' : '' ?>>All Types</option>
        <option value="delivery" <?= $type === 'delivery' ? 'selected' : '' ?>>Delivery</option>
        <option value="request" <?= $type === 'request' ? 'selected' : '' ?>>Request</option>
        <option value="service" <?= $type === 'service' ? 'selected' : '' ?>>Service</option>
      </select>
    </div>
    <div class="col-xl-2 col-lg-2 col-md-4">
      <label class="form-label">Record State</label>
      <select class="form-select" name="state">
        <option value="all" <?= $state === 'all' ? 'selected' : '' ?>>All Records</option>
        <option value="open" <?= $state === 'open' ? 'selected' : '' ?>>Open / Active</option>
        <option value="completed" <?= $state === 'completed' ? 'selected' : '' ?>>Completed</option>
        <?php if (auth_can('records_archives')): ?><option value="archived" <?= $state === 'archived' ? 'selected' : '' ?>>Archived</option><?php endif; ?>
        <option value="closed" <?= $state === 'closed' ? 'selected' : '' ?>>Closed Records</option>
      </select>
    </div>
    <div class="col-xl-2 col-lg-2 col-md-4">
      <label class="form-label">Month</label>
      <select class="form-select" name="month"><option value="0">All Months</option><?php for ($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $month===$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select>
    </div>
    <div class="col-xl-2 col-lg-2 col-md-4">
      <label class="form-label">Year</label>
      <select class="form-select" name="year"><option value="0">All Years</option><?php for ($y=(int)date('Y');$y>=2020;$y--): ?><option value="<?= $y ?>" <?= $year===$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select>
    </div>
    <div class="col-xl-2 col-lg-2 col-md-4">
      <label class="form-label">Sort</label>
      <select class="form-select" name="sort"><option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option><option value="oldest" <?= $sort==='oldest'?'selected':'' ?>>Oldest First</option></select>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-4 d-grid">
      <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search Tickets</button>
    </div>
  </form>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="d-flex flex-wrap gap-2">
    <span class="glass-chip"><i class="bi bi-ticket-perforated"></i> <?= $counts['all'] ?> result<?= $counts['all'] === 1 ? '' : 's' ?></span>
    <span class="pill-soft"><i class="bi bi-truck"></i> <?= $counts['delivery'] ?> Delivery</span>
    <span class="pill-soft"><i class="bi bi-inbox"></i> <?= $counts['request'] ?> Request</span>
    <span class="pill-soft"><i class="bi bi-tools"></i> <?= $counts['service'] ?> Service</span>
  </div>
  <?php if (!empty($rows)): ?>
    <a class="btn btn-outline-success btn-sm" href="?<?= htmlspecialchars(http_build_query(['q' => $query, 'type' => $type, 'state' => $state, 'month' => $month, 'year' => $year, 'sort' => $sort, 'export' => 'csv'])) ?>"><i class="bi bi-file-earmark-spreadsheet"></i> Export Results</a>
  <?php endif; ?>
</div>

<div class="card p-3 unified-results-card">
  <?php if (empty($rows)): ?>
    <div class="empty-state py-5">
      <i class="bi bi-search"></i>
      <h3>No matching tickets found</h3>
      <p>Try a ticket number, branch, department, subject, item, delivery method, or staff name.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 unified-results-table">
        <thead>
          <tr>
            <th>Type</th>
            <th>Ticket</th>
            <th>Details</th>
            <th>Route / Scope</th>
            <th>Status</th>
            <th>Last Activity</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
          <tr class="clickable-row" data-href="<?= htmlspecialchars($row['url']) ?>">
            <td>
              <span class="unified-type-badge <?= htmlspecialchars($row['module']) ?>"><i class="bi <?= unified_module_icon((string)$row['module']) ?>"></i> <?= htmlspecialchars($row['module_label']) ?></span>
            </td>
            <td>
              <strong><?= htmlspecialchars($row['ticket_no']) ?></strong>
              <?php if (!empty($row['archived'])): ?><div><span class="badge bg-secondary-subtle text-secondary-emphasis border mt-1">Archived</span></div><?php endif; ?>
            </td>
            <td>
              <strong class="d-block text-break"><?= htmlspecialchars($row['title']) ?></strong>
              <span class="small text-muted text-break"><?= htmlspecialchars($row['meta']) ?></span>
            </td>
            <td><?= htmlspecialchars($row['subtitle']) ?></td>
            <td>
              <span class="badge <?= htmlspecialchars($row['status_class']) ?>"><?= htmlspecialchars($row['status_label']) ?></span>
              <?php if (!empty($row['priority_label'])): ?><div><span class="badge <?= htmlspecialchars($row['priority_class']) ?> mt-1"><?= htmlspecialchars($row['priority_label']) ?> Priority</span></div><?php endif; ?>
            </td>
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
