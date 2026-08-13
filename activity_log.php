<?php
/* =====================================================================
   FILE: activity_log.php
   [MIS FULL ACCESS ONLY]
   PURPOSE: Filterable security/activity records, limited to 100 records
            per filter with expandable full details for each activity.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_admin();

$filterRole = trim((string)($_GET['role'] ?? ''));
$filterUser = trim((string)($_GET['user'] ?? ''));
$filterAction = trim((string)($_GET['action'] ?? ''));
$filterDateFrom = trim((string)($_GET['date_from'] ?? ''));
$filterDateTo = trim((string)($_GET['date_to'] ?? ''));
$requestedTab = isset($_GET['tab']) && is_string($_GET['tab'])
    ? $_GET['tab']
    : 'all';
$activeTab = in_array($requestedTab, ['all', 'branch', 'department'], true)
    ? $requestedTab
    : 'all';

$hasExtendedContext = false;
$columnCheck = $conn->query("SHOW COLUMNS FROM activity_logs LIKE 'user_agent'");
$hasExtendedContext = $columnCheck && $columnCheck->num_rows > 0;

$sql = "SELECT l.*, u.full_name AS current_full_name, u.email AS current_email,
               u.access_level AS current_access_level, u.account_status AS current_account_status
        FROM activity_logs l
        LEFT JOIN users u ON u.id = l.user_id
        WHERE 1=1";
$params = [];
$types = '';

if ($activeTab === 'branch') {
    $sql .= " AND l.role = 'staff'";
} elseif ($activeTab === 'department') {
    $sql .= " AND l.role = 'department'";
} elseif ($filterRole !== '') {
    $sql .= ' AND l.role = ?';
    $params[] = $filterRole;
    $types .= 's';
}
if ($filterUser !== '') {
    $sql .= ' AND (l.username LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
    $search = '%' . $filterUser . '%';
    array_push($params, $search, $search, $search);
    $types .= 'sss';
}
if ($filterAction !== '') {
    $sql .= ' AND l.action = ?';
    $params[] = $filterAction;
    $types .= 's';
}
if ($filterDateFrom !== '') {
    $sql .= ' AND l.created_at >= ?';
    $params[] = $filterDateFrom . ' 00:00:00';
    $types .= 's';
}
if ($filterDateTo !== '') {
    $sql .= ' AND l.created_at <= ?';
    $params[] = $filterDateTo . ' 23:59:59';
    $types .= 's';
}
$sql .= ' ORDER BY l.created_at DESC LIMIT 100';

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$logs = $stmt->get_result();

$countAll = (int)($conn->query('SELECT COUNT(*) c FROM activity_logs')->fetch_assoc()['c'] ?? 0);
$countBranch = (int)($conn->query("SELECT COUNT(*) c FROM activity_logs WHERE role='staff'")->fetch_assoc()['c'] ?? 0);
$countDept = (int)($conn->query("SELECT COUNT(*) c FROM activity_logs WHERE role='department'")->fetch_assoc()['c'] ?? 0);
$actionTypes = $conn->query('SELECT DISTINCT action FROM activity_logs ORDER BY action ASC');

function activity_role_label(string $role): string {
    if ($role === 'admin') return 'MIS Admin';
    if ($role === 'department') return 'Department';
    if ($role === 'staff') return 'Branch';
    return $role !== '' ? ucfirst($role) : 'System';
}
function activity_assignment(array $log): string {
    if (($log['role'] ?? '') === 'department') return trim((string)($log['department'] ?? '')) ?: 'Head Office';
    if (($log['role'] ?? '') === 'staff') return trim((string)($log['branch'] ?? '')) ?: 'Unassigned Branch';
    return 'Head Office';
}
function activity_filter_url(string $tab): string {
    $query = $_GET;
    $query['tab'] = $tab;
    if ($tab !== 'all') unset($query['role']);
    return 'activity_log.php?' . http_build_query($query);
}

$pageTitle = 'Activity Log';
require_once 'includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-clock-history"></i></div><div><h1 class="page-title">Activity Log</h1><div class="page-subtitle">Review up to 100 records per filter and open each entry for complete technical details.</div></div></div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-shield-lock"></i> MIS Full Access Only</span></div>
</div>

<ul class="nav nav-tabs mb-3 activity-tabs">
  <li class="nav-item"><a class="nav-link <?= $activeTab === 'all' ? 'active' : '' ?>" href="<?= htmlspecialchars(activity_filter_url('all')) ?>">All Activity <span class="badge bg-secondary ms-1"><?= $countAll ?></span></a></li>
  <li class="nav-item"><a class="nav-link <?= $activeTab === 'branch' ? 'active' : '' ?>" href="<?= htmlspecialchars(activity_filter_url('branch')) ?>">Branch Activity <span class="badge bg-info text-dark ms-1"><?= $countBranch ?></span></a></li>
  <li class="nav-item"><a class="nav-link <?= $activeTab === 'department' ? 'active' : '' ?>" href="<?= htmlspecialchars(activity_filter_url('department')) ?>">Department Activity <span class="badge ms-1" style="background:#6f42c1;color:#fff;"><?= $countDept ?></span></a></li>
</ul>

<div class="card p-3 mb-3 filter-card">
  <div class="filter-toolbar"><div><h5><i class="bi bi-funnel text-primary me-1"></i> Activity Filters</h5><p>Filter by account role, user, action, or date range.</p></div><a href="activity_log.php?tab=<?= htmlspecialchars($activeTab) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i> Reset</a></div>
  <form method="GET" class="row g-3 align-items-end">
    <input type="hidden" name="tab" value="<?= htmlspecialchars($activeTab) ?>">
    <?php if ($activeTab === 'all'): ?>
      <div class="col-xl-2 col-md-4"><label class="form-label small">Role</label><select name="role" class="form-select form-select-sm"><option value="">All</option><option value="admin" <?= $filterRole === 'admin' ? 'selected' : '' ?>>MIS Admin</option><option value="department" <?= $filterRole === 'department' ? 'selected' : '' ?>>Department</option><option value="staff" <?= $filterRole === 'staff' ? 'selected' : '' ?>>Branch</option></select></div>
    <?php endif; ?>
    <div class="col-xl-2 col-md-4"><label class="form-label small">User / Email</label><input type="text" name="user" class="form-control form-control-sm" value="<?= htmlspecialchars($filterUser) ?>" placeholder="Search user, name, email..."></div>
    <div class="col-xl-2 col-md-4"><label class="form-label small">Action</label><select name="action" class="form-select form-select-sm"><option value="">All Actions</option><?php while ($at = $actionTypes->fetch_assoc()): ?><option value="<?= htmlspecialchars($at['action']) ?>" <?= $filterAction === $at['action'] ? 'selected' : '' ?>><?= htmlspecialchars($at['action']) ?></option><?php endwhile; ?></select></div>
    <div class="col-xl-2 col-md-4"><label class="form-label small">From Date</label><input type="date" name="date_from" class="form-control form-control-sm" value="<?= htmlspecialchars($filterDateFrom) ?>"></div>
    <div class="col-xl-2 col-md-4"><label class="form-label small">To Date</label><input type="date" name="date_to" class="form-control form-control-sm" value="<?= htmlspecialchars($filterDateTo) ?>"></div>
    <div class="col-xl-2 col-md-4"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Filter</button></div>
  </form>
</div>

<div class="card results-card">
  <div class="results-card-header"><div><h5>Activity Records</h5><p>Click a row to expand the complete account and request context.</p></div><span class="pill-soft"><i class="bi bi-list-ul"></i> Maximum 100 records</span></div>
  <div class="table-responsive p-3 pt-0">
    <table class="table table-hover table-sm align-middle mb-0 activity-table">
      <thead><tr><th style="width:34px"></th><th>#</th><th>Date / Time</th><th>User</th><th>Role</th><th>Branch / Dept</th><th>Action</th><th>Target</th><th>IP Address</th></tr></thead>
      <tbody>
      <?php if ($logs->num_rows === 0): ?>
        <tr><td colspan="9" class="text-center text-muted py-4">No activity records found.</td></tr>
      <?php else: ?>
        <?php while ($log = $logs->fetch_assoc()): $detailId = 'activity-detail-' . (int)$log['id']; ?>
          <tr class="activity-summary-row" data-detail-id="<?= $detailId ?>" tabindex="0" role="button" aria-expanded="false">
            <td><i class="bi bi-chevron-right activity-chevron"></i></td>
            <td class="text-muted small"><?= (int)$log['id'] ?></td>
            <td class="small text-nowrap"><?= date('M d, Y g:i:s A', strtotime($log['created_at'])) ?></td>
            <td><strong><?= htmlspecialchars($log['username']) ?></strong><?php if (!empty($log['current_full_name'])): ?><div class="small text-muted"><?= htmlspecialchars($log['current_full_name']) ?></div><?php endif; ?></td>
            <td><span class="badge <?= $log['role'] === 'admin' ? 'bg-dark' : ($log['role'] === 'department' ? 'bg-primary' : 'bg-info text-dark') ?>"><?= htmlspecialchars(activity_role_label((string)$log['role'])) ?></span></td>
            <td class="small"><?= htmlspecialchars(activity_assignment($log)) ?></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($log['action']) ?></span></td>
            <td class="small text-break"><?= htmlspecialchars($log['target'] ?: '—') ?></td>
            <td class="small text-muted"><?= htmlspecialchars($log['ip_address'] ?: '—') ?></td>
          </tr>
          <tr id="<?= $detailId ?>" class="activity-detail-row d-none">
            <td colspan="9">
              <div class="border rounded p-3 bg-light-subtle activity-detail-panel">
                <div class="row g-3 small">
                  <div class="col-lg-4"><span class="detail-label">Activity ID</span><strong>#<?= (int)$log['id'] ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Exact Timestamp</span><strong><?= htmlspecialchars((string)$log['created_at']) ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Account Status Now</span><strong><?= htmlspecialchars($log['current_account_status'] ?: 'Account deleted or unavailable') ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Username</span><strong><?= htmlspecialchars($log['username']) ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Full Name</span><strong><?= htmlspecialchars($log['current_full_name'] ?: 'Not available') ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Email</span><strong><?= htmlspecialchars($log['current_email'] ?: 'Not available') ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Role / Access</span><strong><?= htmlspecialchars(activity_role_label((string)$log['role'])) ?><?= !empty($log['current_access_level']) ? ' / ' . htmlspecialchars(auth_access_level_label((string)$log['current_access_level'], (string)$log['role'])) : '' ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">Assignment</span><strong><?= htmlspecialchars(activity_assignment($log)) ?></strong></div>
                  <div class="col-lg-4"><span class="detail-label">IP Address</span><strong><?= htmlspecialchars($log['ip_address'] ?: 'Not recorded') ?></strong></div>
                  <div class="col-lg-6"><span class="detail-label">Action</span><strong><?= htmlspecialchars($log['action']) ?></strong></div>
                  <div class="col-lg-6"><span class="detail-label">Target</span><strong><?= htmlspecialchars($log['target'] ?: 'No target recorded') ?></strong></div>
                  <div class="col-12"><span class="detail-label">Full Activity Details</span><div class="border rounded bg-white p-2 text-break"><?= nl2br(htmlspecialchars($log['details'] ?: 'No additional details recorded.')) ?></div></div>
                  <?php if ($hasExtendedContext): ?>
                    <div class="col-lg-3"><span class="detail-label">Request Method</span><strong><?= htmlspecialchars($log['request_method'] ?: 'Not recorded') ?></strong></div>
                    <div class="col-lg-9"><span class="detail-label">Request URI</span><strong class="text-break"><?= htmlspecialchars($log['request_uri'] ?: 'Not recorded') ?></strong></div>
                    <div class="col-12"><span class="detail-label">Browser / Device User Agent</span><div class="text-break"><?= htmlspecialchars($log['user_agent'] ?: 'Not recorded') ?></div></div>
                  <?php endif; ?>
                </div>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
.activity-summary-row{cursor:pointer}.activity-summary-row:focus{outline:2px solid #0d6efd;outline-offset:-2px}.activity-chevron{display:inline-block;transition:transform .18s ease}.activity-summary-row[aria-expanded="true"] .activity-chevron{transform:rotate(90deg)}.detail-label{display:block;color:#6c757d;font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;margin-bottom:.2rem}
</style>
<script>
(function(){
  function toggle(row){
    const detail=document.getElementById(row.dataset.detailId||'');
    if(!detail)return;
    const opening=detail.classList.contains('d-none');
    detail.classList.toggle('d-none',!opening);
    row.setAttribute('aria-expanded',opening?'true':'false');
  }
  document.querySelectorAll('.activity-summary-row').forEach(function(row){
    row.addEventListener('click',function(){toggle(row);});
    row.addEventListener('keydown',function(event){if(event.key==='Enter'||event.key===' '){event.preventDefault();toggle(row);}});
  });
})();
</script>

<?php $stmt->close(); require_once 'includes/footer.php'; ?>
