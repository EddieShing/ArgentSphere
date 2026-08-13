<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/unified_ticket_helper.php';
require_once 'includes/operations_helper.php';
require_login();

$type = unified_normalize_type((string)($_GET['type'] ?? 'all'));
$query = trim((string)($_GET['q'] ?? ''));
$results = unified_fetch_results($conn, $query, $type, 'open', 150);
$actionSummary = operations_action_summary($conn);

$moduleCounts = ['delivery' => 0, 'request' => 0, 'service' => 0];
foreach ($results as $row) {
    $module = (string)($row['module'] ?? '');
    if (isset($moduleCounts[$module])) $moduleCounts[$module]++;
}

$pageTitle = 'My Work Queue';
require_once 'includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-person-workspace"></i></div>
    <div><h1 class="page-title">My Work Queue</h1><div class="page-subtitle">One role-scoped list of open delivery, request, and service tickets visible to your account.</div></div>
  </div>
  <div class="page-hero-actions"><a href="action_center.php" class="btn btn-primary"><i class="bi bi-lightning-charge"></i> Actions Due: <?= (int)($actionSummary['total'] ?? 0) ?></a></div>
</div>

<div class="row g-3 mb-3">
  <?php foreach ([['delivery','truck','Delivery'],['request','inbox','Requests'],['service','tools','Services']] as [$key,$icon,$label]): ?>
    <div class="col-6 col-lg-4"><div class="card p-3 h-100"><div class="d-flex justify-content-between align-items-center gap-2"><div><div class="text-muted small text-uppercase fw-bold"><?= htmlspecialchars($label) ?></div><div class="fs-3 fw-bold"><?= (int)$moduleCounts[$key] ?></div></div><span class="module-kpi-icon"><i class="bi bi-<?= $icon ?>"></i></span></div></div></div>
  <?php endforeach; ?>
</div>

<div class="card p-3 mb-3">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-md-6"><label class="form-label">Search my visible work</label><input type="search" name="q" class="form-control" value="<?= htmlspecialchars($query) ?>" placeholder="Ticket number, subject, branch, item, or status"></div>
    <div class="col-md-3"><label class="form-label">Workspace</label><select name="type" class="form-select"><option value="all">All workspaces</option><option value="delivery" <?= $type==='delivery'?'selected':'' ?>>Delivery</option><option value="request" <?= $type==='request'?'selected':'' ?>>Requests</option><option value="service" <?= $type==='service'?'selected':'' ?>>Services</option></select></div>
    <div class="col-md-3 d-grid"><button class="btn btn-primary"><i class="bi bi-search"></i> Filter Queue</button></div>
  </form>
</div>

<div class="card results-card">
  <div class="table-responsive responsive-table-shell">
    <table class="table table-hover align-middle mb-0 adaptive-table">
      <thead><tr><th>Workspace</th><th>Ticket</th><th>Details</th><th>Status</th><th>Priority</th><th>Updated</th><th class="text-end">Action</th></tr></thead>
      <tbody>
      <?php if (!$results): ?>
        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-check2-circle"></i><h3>No open work found</h3><p>Your current filters do not contain any visible open tickets.</p></div></td></tr>
      <?php else: foreach ($results as $item): ?>
        <tr>
          <td data-label="Workspace"><span class="badge bg-light text-dark border"><?= htmlspecialchars((string)$item['module_label']) ?></span></td>
          <td data-label="Ticket"><strong><?= htmlspecialchars((string)$item['ticket_no']) ?></strong></td>
          <td data-label="Details"><div class="fw-semibold text-break"><?= htmlspecialchars((string)$item['title']) ?></div><small class="text-muted text-break"><?= htmlspecialchars((string)$item['subtitle']) ?></small></td>
          <td data-label="Status"><span class="badge <?= htmlspecialchars((string)$item['status_class']) ?>"><?= htmlspecialchars((string)$item['status_label']) ?></span></td>
          <td data-label="Priority"><span class="badge <?= htmlspecialchars((string)$item['priority_class']) ?>"><?= htmlspecialchars((string)$item['priority_label']) ?></span></td>
          <td data-label="Updated" class="text-nowrap"><?= !empty($item['date']) && strtotime((string)$item['date']) ? date('M d, Y g:i A', strtotime((string)$item['date'])) : '—' ?></td>
          <td data-label="Action" class="text-end"><a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars((string)$item['url']) ?>"><i class="bi bi-box-arrow-up-right"></i> Open</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
