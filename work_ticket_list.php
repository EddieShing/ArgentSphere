<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/sla_helper.php';
require_once 'includes/csrf.php';
require_once 'includes/productivity_suite.php';
require_login();

$module = work_ticket_normalize_module((string)($module ?? $_GET['module'] ?? 'request'));
$moduleLabel = work_ticket_module_label($module);
$modulePlural = work_ticket_module_plural($module);
$pageTitle = 'All ' . $modulePlural;
$ready = work_ticket_module_ready($conn);
$departmentOptions = $module === 'request'
    ? request_ticket_2log_responsible_departments()
    : get_department_list();
$hasRequestServiceColumn = $ready && work_ticket_column_exists($conn, 'request_service');

$status = trim((string)($_GET['status'] ?? ''));
$department = trim((string)($_GET['department'] ?? ''));
$priority = trim((string)($_GET['priority'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));
$visibility = ($_GET['visibility'] ?? 'active') === 'archived' ? 'archived' : 'active';
if (!auth_can($module . '_archive')) {
    $visibility = 'active';
}
$month = (int)($_GET['month'] ?? 0);
$year = (int)($_GET['year'] ?? 0);
$sort = in_array((string)($_GET['sort'] ?? 'newest'), ['newest','oldest'], true) ? (string)($_GET['sort'] ?? 'newest') : 'newest';
if ($month < 1 || $month > 12) $month = 0;
if ($year < 2000 || $year > ((int)date('Y') + 1)) $year = 0;
$rows = [];

if ($ready) {
    $access = work_ticket_access_where('wt');
    $conditions = ['wt.module_type = ?', $visibility === 'archived' ? 'wt.is_archived = 1' : 'wt.is_archived = 0', $access['sql']];
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];

    if ($status !== '' && array_key_exists($status, work_ticket_statuses())) {
        if ($status === 'rejected' && !work_ticket_rejection_schema_ready($conn)) {
            $conditions[] = "wt.status='cancelled' AND wt.resolution_notes LIKE '[REJECTED]%'";
        } elseif ($status === 'cancelled' && !work_ticket_rejection_schema_ready($conn)) {
            $conditions[] = "wt.status='cancelled' AND COALESCE(wt.resolution_notes,'') NOT LIKE '[REJECTED]%'";
        } else {
            $conditions[] = 'wt.status = ?';
            $params[] = $status;
            $types .= 's';
        }
    }
    if ($department !== '') {
        $conditions[] = 'LOWER(wt.target_department) = LOWER(?)';
        $params[] = $department;
        $types .= 's';
    }
    if (in_array($priority, ['low', 'normal', 'high', 'urgent'], true)) {
        $conditions[] = 'wt.priority = ?';
        $params[] = $priority;
        $types .= 's';
    }
    if ($search !== '') {
        $searchFields = 'wt.ticket_no LIKE ? OR wt.subject LIKE ? OR wt.description LIKE ? OR wt.created_by_name LIKE ? OR wt.category LIKE ?';
        if ($module === 'request' && $hasRequestServiceColumn) $searchFields .= ' OR wt.request_service LIKE ?';
        $conditions[] = '(' . $searchFields . ')';
        $like = '%' . $search . '%';
        for ($i = 0; $i < 5; $i++) {
            $params[] = $like;
            $types .= 's';
        }
        if ($module === 'request' && $hasRequestServiceColumn) {
            $params[] = $like;
            $types .= 's';
        }
    }
    if ($month > 0) { $conditions[] = 'MONTH(wt.created_at) = ?'; $params[] = $month; $types .= 'i'; }
    if ($year > 0) { $conditions[] = 'YEAR(wt.created_at) = ?'; $params[] = $year; $types .= 'i'; }

    $sql = 'SELECT wt.* FROM work_tickets wt WHERE ' . implode(' AND ', $conditions) . ($sort === 'oldest' ? ' ORDER BY wt.updated_at ASC' : ' ORDER BY wt.updated_at DESC') . ' LIMIT 250';
    $stmt = $conn->prepare($sql);
    work_ticket_bind($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
}

$workSlaMap = auth_can('sla') ? sla_fetch_map($conn, $module, array_column($rows, 'id')) : [];
$canBulkManageWork = auth_can_modify_tickets() && (is_admin() || is_department());
$bulkAssignUsers = $canBulkManageWork
    ? productivity_active_users($conn, is_department() && !is_admin() ? (string)current_department() : '')
    : [];
$canBulkArchiveWork = auth_can_modify_tickets() && auth_can('archive_request');
$returnTo = ($module === 'service' ? 'service_tickets.php' : 'request_tickets.php') . (!empty($_GET) ? '?' . http_build_query($_GET) : '');
$successMessage = $_SESSION['ticket_success'] ?? '';
$errorMessage = $_SESSION['ticket_error'] ?? '';
unset($_SESSION['ticket_success'], $_SESSION['ticket_error']);

require_once 'includes/header.php';
?>
<div class="module-page-heading d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
  <div>
    <span class="module-eyebrow <?= $module === 'service' ? 'service' : 'request' ?>"><i class="bi <?= $module === 'service' ? 'bi-tools' : 'bi-inbox' ?>"></i> <?= htmlspecialchars($moduleLabel) ?> Workspace</span>
    <h1 class="page-title mt-2 mb-1"><?= $visibility === 'archived' ? 'Archived ' : 'All ' ?><?= htmlspecialchars($modulePlural) ?></h1>
    <p class="page-subtitle mb-0">Search, filter, and review <?= strtolower($modulePlural) ?> visible to your account.</p>
  </div>
  <div class="d-flex gap-2">
    <?php if (auth_can($module . '_dashboard')): ?><a class="btn btn-outline-secondary" href="<?= $module === 'service' ? 'service_dashboard.php' : 'request_dashboard.php' ?>"><i class="bi bi-grid"></i> Dashboard</a><?php endif; ?>
    <?php if (auth_can($module . '_create') && $visibility === 'active'): ?><a class="btn btn-primary" href="<?= $module === 'service' ? 'create_service_ticket.php' : 'create_request_ticket.php' ?>"><i class="bi bi-plus-circle"></i> New Ticket</a><?php endif; ?>
  </div>
</div>
<?php if ($successMessage !== ''): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($successMessage) ?></div><?php endif; ?>
<?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($errorMessage) ?></div><?php endif; ?>

<?php if (!$ready): ?>
  <div class="alert alert-warning">Workspace ticket tables are unavailable. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.</div>
<?php else: ?>
  <div class="card mb-3"><div class="card-body p-3">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-xl-4 col-md-6"><label class="form-label small">Search</label><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="search" name="q" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Ticket number, subject, requester, category"></div></div>
      <div class="col-xl-2 col-md-3"><label class="form-label small">Status</label><select name="status" class="form-select"><option value="">All statuses</option><?php foreach (work_ticket_statuses() as $value => $label): ?><option value="<?= $value ?>" <?= $status === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option><?php endforeach; ?></select></div>
      <div class="col-xl-2 col-md-3"><label class="form-label small">Priority</label><select name="priority" class="form-select"><option value="">All priorities</option><?php foreach (['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $value=>$label): ?><option value="<?= $value ?>" <?= $priority === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
      <div class="col-xl-2 col-md-6"><label class="form-label small"><?= $module === 'request' ? 'Responsible Department' : 'Department' ?></label><select name="department" class="form-select"><option value="">All departments</option><?php foreach ($departmentOptions as $item): ?><option value="<?= htmlspecialchars($item) ?>" <?= $department === $item ? 'selected' : '' ?>><?= htmlspecialchars($item) ?></option><?php endforeach; ?></select></div>
      <div class="col-xl-2 col-md-4"><label class="form-label small">Month</label><select name="month" class="form-select"><option value="0">All months</option><?php for ($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $month===$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select></div>
      <div class="col-xl-2 col-md-4"><label class="form-label small">Year</label><select name="year" class="form-select"><option value="0">All years</option><?php for ($y=(int)date('Y');$y>=2020;$y--): ?><option value="<?= $y ?>" <?= $year===$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select></div>
      <div class="col-xl-2 col-md-4"><label class="form-label small">Sort</label><select name="sort" class="form-select"><option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest first</option><option value="oldest" <?= $sort==='oldest'?'selected':'' ?>>Oldest first</option></select></div>
      <div class="col-xl-2 col-md-6 d-flex gap-2"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Filter</button><a class="btn btn-outline-secondary" href="<?= $module === 'service' ? 'service_tickets.php' : 'request_tickets.php' ?><?= $visibility === 'archived' ? '?visibility=archived' : '' ?>"><i class="bi bi-arrow-counterclockwise"></i></a></div>
      <?php if ($visibility === 'archived'): ?><input type="hidden" name="visibility" value="archived"><?php endif; ?>
    </form>
  </div></div>

  <div class="d-flex justify-content-between align-items-center mb-2"><span class="text-muted small"><strong><?= count($rows) ?></strong> ticket<?= count($rows) === 1 ? '' : 's' ?> shown</span><?php if (auth_can($module . '_archive')): ?><a class="small text-decoration-none" href="<?= $module === 'service' ? 'service_tickets.php' : 'request_tickets.php' ?>?visibility=<?= $visibility === 'archived' ? 'active' : 'archived' ?>"><i class="bi bi-archive"></i> View <?= $visibility === 'archived' ? 'active tickets' : 'archived records' ?></a><?php endif; ?></div>

  <form method="post" id="workBulkForm">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
    <input type="hidden" name="context" value="<?= htmlspecialchars($module) ?>">
    <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo, ENT_QUOTES) ?>">
    <div class="card p-3 mb-3 border-primary-subtle"><div class="d-flex flex-wrap align-items-end gap-2">
      <?php if ($canBulkManageWork || $canBulkArchiveWork): ?>
      <div><label class="form-label small mb-1">Bulk Action</label><select name="bulk_action" class="form-select form-select-sm">
        <?php if ($canBulkManageWork): ?><option value="priority">Set Priority</option><option value="assign">Assign Owner</option><option value="close">Close Eligible</option><option value="cancel">Cancel Eligible</option><?php endif; ?>
        <?php if ($canBulkArchiveWork): ?><option value="archive_completed">Archive Completed</option><?php endif; ?>
      </select></div>
      <?php if ($canBulkManageWork): ?><div><label class="form-label small mb-1">Priority</label><select name="priority" class="form-select form-select-sm"><?php foreach(['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $v=>$l): ?><option value="<?= $v ?>"><?= $l ?></option><?php endforeach; ?></select></div>
      <div style="min-width:230px"><label class="form-label small mb-1">Assign To</label><select name="assigned_to_user_id" class="form-select form-select-sm"><option value="0">Unassigned</option><?php foreach($bulkAssignUsers as $user): $name=trim((string)$user['full_name'])?:$user['username']; ?><option value="<?= (int)$user['id'] ?>"><?= htmlspecialchars($name) ?> — <?= htmlspecialchars($user['department']?:($user['branch']?:ucfirst($user['role']))) ?></option><?php endforeach; ?></select></div><?php endif; ?>
      <button formaction="bulk_ticket_action.php" class="btn btn-primary btn-sm"><i class="bi bi-lightning-charge"></i> Apply</button>
      <?php endif; ?>
      <button formaction="ticket_export.php" name="format" value="excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</button>
      <button formaction="ticket_export.php" name="format" value="pdf" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
      <span class="small text-muted ms-auto"><?= $canBulkManageWork ? 'Close only applies where the normal workflow permits completion.' : 'Select tickets to export or archive eligible completed records.' ?></span>
    </div></div>
  <div class="card ticket-list-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th style="width:38px"><input class="form-check-input" type="checkbox" id="selectAllWork" aria-label="Select all visible tickets"></th><th>Ticket</th><th>Subject / Category</th><th>Requester</th><th>Department</th><th>Priority</th><th>Status</th><?php if (auth_can('sla')): ?><th>SLA</th><?php endif; ?><th>Last Update</th><th></th></tr></thead>
    <tbody>
    <?php if (empty($rows)): ?><tr><td colspan="<?= auth_can('sla') ? 10 : 9 ?>"><div class="empty-state"><i class="bi bi-search"></i><h3>No matching tickets</h3><p>Try adjusting the filters or create a new <?= strtolower($moduleLabel) ?> ticket.</p></div></td></tr>
    <?php else: foreach ($rows as $ticket): ?>
      <tr class="clickable-row" data-href="work_ticket_details.php?id=<?= (int)$ticket['id'] ?>">
        <td><input class="form-check-input ticket-select" type="checkbox" name="ticket_ids[]" value="<?= (int)$ticket['id'] ?>" onclick="event.stopPropagation()" aria-label="Select <?= htmlspecialchars($ticket['ticket_no']) ?>"></td>
        <td><strong><?= htmlspecialchars($ticket['ticket_no']) ?></strong><div class="small text-muted"><?= date('M d, Y', strtotime($ticket['created_at'])) ?></div></td>
        <td><strong><?= htmlspecialchars($ticket['subject']) ?></strong><?php $rowRequestService = $module === 'request' ? work_ticket_request_service($ticket) : ''; if ($rowRequestService !== ''): ?><div class="small text-muted"><?= htmlspecialchars($rowRequestService) ?> &middot; <?= htmlspecialchars($ticket['category']) ?></div><?php else: ?><div class="small text-muted"><?= htmlspecialchars($ticket['category']) ?></div><?php endif; ?></td>
        <td><?= htmlspecialchars($ticket['created_by_name']) ?><div class="small text-muted"><?= htmlspecialchars($ticket['source_branch'] !== '' ? $ticket['source_branch'] : ($ticket['source_department'] !== '' ? $ticket['source_department'] : 'Head Office')) ?></div></td>
        <td><?= htmlspecialchars($ticket['target_department']) ?><?php if (trim((string)$ticket['assigned_to_name']) !== ''): ?><div class="small text-muted"><i class="bi bi-person-check"></i> <?= htmlspecialchars($ticket['assigned_to_name']) ?></div><?php endif; ?></td>
        <td><span class="badge <?= work_ticket_priority_class($ticket['priority']) ?>"><?= htmlspecialchars(work_ticket_priority_label($ticket['priority'])) ?></span></td>
        <td><span class="badge <?= work_ticket_status_class(work_ticket_effective_status($ticket)) ?>"><?= htmlspecialchars(work_ticket_status_label(work_ticket_effective_status($ticket))) ?></span></td>
        <?php if (auth_can('sla')): ?><td><?php $rowSla = $workSlaMap[(int)$ticket['id']] ?? null; $rowSlaState = $rowSla ? sla_effective_state($rowSla) : 'not_set'; ?><span class="badge <?= sla_state_class($rowSlaState) ?>"><i class="bi <?= sla_state_icon($rowSlaState) ?>"></i> <?= htmlspecialchars(sla_state_label($rowSlaState)) ?></span></td><?php endif; ?>
        <td><?= date('M d, Y g:i A', strtotime($ticket['updated_at'])) ?></td>
        <td><a class="btn btn-outline-primary btn-sm" href="work_ticket_details.php?id=<?= (int)$ticket['id'] ?>"><i class="bi bi-eye"></i></a></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
  </form>
  <script>document.getElementById('selectAllWork')?.addEventListener('change',function(){document.querySelectorAll('#workBulkForm .ticket-select').forEach(cb=>cb.checked=this.checked);});</script>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
