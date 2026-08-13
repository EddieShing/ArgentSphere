<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/work_ticket_helper.php';
require_login();

$module = work_ticket_normalize_module((string)($module ?? $_GET['module'] ?? 'request'));
$moduleLabel = work_ticket_module_label($module);
$modulePlural = work_ticket_module_plural($module);
$pageTitle = $moduleLabel . ' Dashboard';

$counts = array_fill_keys(array_keys(work_ticket_statuses()), 0);
$recentRows = [];
$departmentRows = [];
$ready = work_ticket_module_ready($conn);

if ($ready) {
    $access = work_ticket_access_where('wt');
    $countSql = "SELECT status, resolution_notes FROM work_tickets wt WHERE wt.module_type = ? AND wt.is_archived = 0 AND {$access['sql']}";
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];
    $stmt = $conn->prepare($countSql);
    work_ticket_bind($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $effective = work_ticket_effective_status($row);
        if (array_key_exists($effective, $counts)) {
            $counts[$effective]++;
        }
    }
    $stmt->close();

    $recentSql = "SELECT wt.* FROM work_tickets wt WHERE wt.module_type = ? AND wt.is_archived = 0 AND {$access['sql']} ORDER BY wt.updated_at DESC LIMIT 8";
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];
    $stmt = $conn->prepare($recentSql);
    work_ticket_bind($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $recentRows[] = $row;
    }
    $stmt->close();

    $deptSql = "SELECT target_department, COUNT(*) AS total FROM work_tickets wt WHERE wt.module_type = ? AND wt.is_archived = 0 AND {$access['sql']} GROUP BY target_department ORDER BY total DESC, target_department ASC LIMIT 7";
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];
    $stmt = $conn->prepare($deptSql);
    work_ticket_bind($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $departmentRows[] = $row;
    }
    $stmt->close();
}

$total = array_sum($counts);
$active = $counts['pending'] + $counts['acknowledged'] + $counts['in_progress'] + $counts['waiting_requester'];
$completionRate = $total > 0 ? (int)round(($counts['completed'] / $total) * 100) : 0;

require_once 'includes/header.php';
?>

<div class="module-page-heading d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
  <div>
    <span class="module-eyebrow <?= $module === 'service' ? 'service' : 'request' ?>"><i class="bi <?= $module === 'service' ? 'bi-tools' : 'bi-inbox' ?>"></i> <?= htmlspecialchars($moduleLabel) ?> Workspace</span>
    <h1 class="page-title mt-2 mb-1"><?= htmlspecialchars($moduleLabel) ?> Dashboard</h1>
    <p class="page-subtitle mb-0"><?= $module === 'service' ? 'Track department services, scheduled work, and fulfillment progress.' : 'Track requests sent to Head Office departments from submission to completion.' ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <?php if (auth_can('sla')): ?><a class="btn btn-outline-primary" href="sla_dashboard.php?module=<?= urlencode($module) ?>"><i class="bi bi-stopwatch"></i> SLA Performance</a><?php endif; ?>
    <?php if (auth_can($module . '_create')): ?>
      <a class="btn btn-primary" href="<?= $module === 'service' ? 'create_service_ticket.php' : 'create_request_ticket.php' ?>"><i class="bi bi-plus-circle"></i> New <?= htmlspecialchars($moduleLabel) ?> Ticket</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><strong>Workspace setup is required.</strong> Run the v20 migration before using Request and Service ticketing.</div>
    <?php if (is_admin()): ?><a href="system_debugger.php" class="btn btn-warning btn-sm"><i class="bi bi-bug"></i> Open System Debugger</a><?php endif; ?>
  </div>
<?php else: ?>
  <div class="row g-3 mb-4 module-kpi-row">
    <?php
    $kpis = [
      ['label' => 'Total Tickets', 'value' => $total, 'icon' => 'bi-ticket-perforated', 'tone' => 'blue'],
      ['label' => 'Active Work', 'value' => $active, 'icon' => 'bi-activity', 'tone' => 'cyan'],
      ['label' => 'Waiting on You', 'value' => $counts['waiting_requester'], 'icon' => 'bi-person-x', 'tone' => 'amber'],
      ['label' => 'Completed', 'value' => $counts['completed'], 'icon' => 'bi-check2-circle', 'tone' => 'green'],
    ];
    foreach ($kpis as $kpi): ?>
      <div class="col-xl-3 col-md-6">
        <div class="card module-kpi-card tone-<?= htmlspecialchars($kpi['tone']) ?> h-100">
          <div class="card-body d-flex align-items-center justify-content-between gap-3">
            <div><div class="module-kpi-label"><?= htmlspecialchars($kpi['label']) ?></div><div class="module-kpi-value"><?= (int)$kpi['value'] ?></div></div>
            <span class="module-kpi-icon"><i class="bi <?= htmlspecialchars($kpi['icon']) ?>"></i></span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-xl-8">
      <div class="card h-100">
        <div class="card-body">
          <div class="section-header mb-3">
            <div><h2 class="section-title">Workflow Overview</h2><div class="section-subtitle">Current status across this <?= strtolower($moduleLabel) ?> workspace.</div></div>
            <span class="glass-chip"><i class="bi bi-percent"></i> <?= $completionRate ?>% completion</span>
          </div>
          <div class="work-status-grid">
            <?php foreach (work_ticket_statuses() as $status => $label): ?>
              <a class="work-status-card" href="<?= $module === 'service' ? 'service_tickets.php' : 'request_tickets.php' ?>?status=<?= urlencode($status) ?>">
                <span class="work-status-dot status-<?= htmlspecialchars($status) ?>"></span>
                <span><strong><?= (int)$counts[$status] ?></strong><small><?= htmlspecialchars($label) ?></small></span>
              </a>
            <?php endforeach; ?>
          </div>
          <div class="progress mt-4 module-progress" role="progressbar" aria-label="Completion rate" aria-valuenow="<?= $completionRate ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:<?= $completionRate ?>%"></div></div>
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="section-header mb-3"><div><h2 class="section-title">Department Load</h2><div class="section-subtitle">Top receiving departments.</div></div></div>
          <?php if (empty($departmentRows)): ?>
            <div class="empty-state compact"><i class="bi bi-building"></i><p>No department activity yet.</p></div>
          <?php else: ?>
            <div class="department-load-list">
              <?php foreach ($departmentRows as $row): $share = $total > 0 ? round(((int)$row['total'] / $total) * 100) : 0; ?>
                <div class="department-load-item"><div class="d-flex justify-content-between gap-3"><strong><?= htmlspecialchars($row['target_department']) ?></strong><span><?= (int)$row['total'] ?></span></div><div class="progress"><div class="progress-bar" style="width:<?= $share ?>%"></div></div></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="section-header mb-2">
    <div><h2 class="section-title">Recent <?= htmlspecialchars($modulePlural) ?></h2><div class="section-subtitle">Latest activity visible to your account.</div></div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= $module === 'service' ? 'service_tickets.php' : 'request_tickets.php' ?>">View All</a>
  </div>
  <div class="card ticket-list-card">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Ticket</th><th>Subject</th><th>Department</th><th>Priority</th><th>Status</th><th>Updated</th><th></th></tr></thead>
        <tbody>
        <?php if (empty($recentRows)): ?>
          <tr><td colspan="7"><div class="empty-state"><i class="bi bi-ticket-perforated"></i><h3>No <?= strtolower($modulePlural) ?> yet</h3><p>Create the first ticket to start this workspace.</p></div></td></tr>
        <?php else: foreach ($recentRows as $ticket): ?>
          <tr class="clickable-row" data-href="work_ticket_details.php?id=<?= (int)$ticket['id'] ?>">
            <td><strong><?= htmlspecialchars($ticket['ticket_no']) ?></strong><div class="small text-muted"><?= htmlspecialchars($ticket['created_by_name']) ?></div></td>
            <td><strong><?= htmlspecialchars($ticket['subject']) ?></strong><div class="small text-muted text-truncate" style="max-width:360px"><?php $dashboardRequestService = $module === 'request' ? work_ticket_request_service($ticket) : ''; ?><?= $dashboardRequestService !== '' ? htmlspecialchars($dashboardRequestService) . ' &middot; ' : '' ?><?= htmlspecialchars($ticket['category']) ?></div></td>
            <td><?= htmlspecialchars($ticket['target_department']) ?></td>
            <td><span class="badge <?= work_ticket_priority_class($ticket['priority']) ?>"><?= htmlspecialchars(work_ticket_priority_label($ticket['priority'])) ?></span></td>
            <td><span class="badge <?= work_ticket_status_class(work_ticket_effective_status($ticket)) ?>"><?= htmlspecialchars(work_ticket_status_label(work_ticket_effective_status($ticket))) ?></span></td>
            <td><?= date('M d, Y g:i A', strtotime($ticket['updated_at'])) ?></td>
            <td><a class="btn btn-outline-primary btn-sm" href="work_ticket_details.php?id=<?= (int)$ticket['id'] ?>"><i class="bi bi-arrow-right"></i></a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
