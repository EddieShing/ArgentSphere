<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/sla_helper.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/work_ticket_helper.php';
require_login();

$moduleFilter = strtolower(trim((string)($_GET['module'] ?? 'all')));
if (!in_array($moduleFilter, ['all','delivery','request','service'], true)) {
    $moduleFilter = 'all';
}
$stateFilter = strtolower(trim((string)($_GET['state'] ?? 'active')));
if (!in_array($stateFilter, ['active','breached','at_risk','completed'], true)) {
    $stateFilter = 'active';
}
$rows = [];

function sla_dashboard_bind(mysqli_stmt $stmt, string $types, array &$params): void {
    if ($types === '' || empty($params)) return;
    $refs = [$types];
    foreach ($params as $key => $value) $refs[] = &$params[$key];
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

if (sla_ready($conn)) {
    if ($moduleFilter === 'all' || $moduleFilter === 'delivery') {
        $where = ["s.module_type = 'delivery'", "t.parent_ticket_id IS NULL"];
        $params = [];
        $types = '';
        if (is_staff() && !auth_has_global_scope()) {
            $where[] = '(LOWER(t.sender_branch) = LOWER(?) OR LOWER(t.receiver_branch) = LOWER(?))';
            $params = [(string)current_branch(), (string)current_branch()];
            $types = 'ss';
        } elseif (is_department() && !auth_has_global_scope()) {
            $department = (string)current_department();
            if (strcasecmp($department, 'Admin') === 0) {
                $where[] = "(t.direction = 'branch_to_ho' OR (t.direction='ho_to_branch' AND LOWER(t.dept_tag)=LOWER('Admin')) OR (t.direction='department_to_department' AND (LOWER(t.sender_branch)=LOWER('Admin') OR LOWER(t.receiver_branch)=LOWER('Admin'))))";
            } elseif (strcasecmp($department, ticket_stock_management_department()) === 0) {
                $where[] = "(t.direction='ho_to_branch' OR LOWER(t.dept_tag)=LOWER(?) OR (t.direction='department_to_department' AND LOWER(t.sender_branch)=LOWER(?)))";
                array_push($params, $department, $department);
                $types .= 'ss';
            } else {
                $where[] = "(LOWER(t.dept_tag) = LOWER(?) OR (t.direction='department_to_department' AND LOWER(t.sender_branch)=LOWER(?)))";
                array_push($params, $department, $department);
                $types .= 'ss';
            }
        }
        $sql = "SELECT s.*, t.status AS ticket_status, t.item_description AS title,
                       t.sender_branch, t.receiver_branch, t.dept_tag, t.direction,
                       t.is_archived, t.is_skipped, t.archive_request_status,
                       'delivery' AS module_name
                FROM ticket_sla s JOIN tickets t ON t.id = s.ticket_id
                WHERE " . implode(' AND ', $where) . ' ORDER BY s.resolution_due_at ASC';
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            sla_dashboard_bind($stmt, $types, $params);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['target_scope'] = ticket_final_destination_label($row);
                $row['source_scope'] = ticket_sender_label($row);
                $row['url'] = 'ticket_details.php?id=' . (int)$row['ticket_id'];
                $rows[] = $row;
            }
            $stmt->close();
        }
    }

    if (($moduleFilter === 'all' || in_array($moduleFilter, ['request','service'], true)) && work_ticket_table_exists($conn, 'work_tickets')) {
        $modules = $moduleFilter === 'all' ? ['request','service'] : [$moduleFilter];
        foreach ($modules as $module) {
            $access = work_ticket_access_where('wt');
            $params = array_merge([$module], $access['params']);
            $types = 's' . $access['types'];
            $sql = "SELECT s.*, wt.status AS ticket_status, wt.subject AS title,
                           wt.source_branch, wt.source_department, wt.target_department,
                           wt.is_archived, wt.created_by_name, wt.module_type AS module_name
                    FROM ticket_sla s JOIN work_tickets wt ON wt.id = s.ticket_id
                    WHERE s.module_type = ? AND ({$access['sql']})
                    ORDER BY s.resolution_due_at ASC";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                sla_dashboard_bind($stmt, $types, $params);
                $stmt->execute();
                $result = $stmt->get_result();
                while ($row = $result->fetch_assoc()) {
                    $row['target_scope'] = $row['target_department'];
                    $row['source_scope'] = $row['source_branch'] !== '' ? $row['source_branch'] : ($row['source_department'] !== '' ? $row['source_department'] : $row['created_by_name']);
                    $row['url'] = 'work_ticket_details.php?id=' . (int)$row['ticket_id'];
                    $rows[] = $row;
                }
                $stmt->close();
            }
        }
    }
}

$now = new DateTimeImmutable('now');
$summary = ['active'=>0,'on_track'=>0,'at_risk'=>0,'breached'=>0,'paused'=>0,'completed'=>0,'met'=>0,'missed'=>0];
$visibleRows = [];
$performance = [];
foreach ($rows as $row) {
    $state = sla_state($row, $now);
    $responseState = sla_response_state($row, $now);
    $effectiveState = sla_effective_state($row, $now);
    $row['sla_state'] = $state;
    $row['response_state'] = $responseState;
    $row['effective_state'] = $effectiveState;
    $isCompleted = in_array($state, ['met','missed'], true);
    if ($isCompleted) {
        $summary['completed']++;
        $summary[$effectiveState]++;
        $scope = trim((string)$row['target_scope']) !== '' ? (string)$row['target_scope'] : 'Unassigned';
        if (!isset($performance[$scope])) {
            $performance[$scope] = ['total'=>0,'met'=>0,'missed'=>0,'response_minutes'=>0,'response_count'=>0,'resolution_minutes'=>0,'resolution_count'=>0];
        }
        $performance[$scope]['total']++;
        $performance[$scope][$effectiveState]++;
        $responseMinutes = sla_minutes_between((string)$row['sla_started_at'], $row['first_response_at'] ?: null);
        if ($responseMinutes !== null) {
            $performance[$scope]['response_minutes'] += $responseMinutes;
            $performance[$scope]['response_count']++;
        }
        $resolutionMinutes = sla_minutes_between((string)$row['sla_started_at'], $row['completed_at'] ?: null);
        if ($resolutionMinutes !== null) {
            $performance[$scope]['resolution_minutes'] += $resolutionMinutes;
            $performance[$scope]['resolution_count']++;
        }
    } elseif (!in_array($state, ['cancelled','not_set'], true)) {
        $summary['active']++;
        if (isset($summary[$effectiveState])) $summary[$effectiveState]++;
    }

    $include = match ($stateFilter) {
        'breached' => in_array($effectiveState, ['breached','missed'], true),
        'at_risk' => $effectiveState === 'at_risk',
        'completed' => $isCompleted,
        default => !$isCompleted && !in_array($state, ['cancelled','not_set'], true),
    };
    if ($include) $visibleRows[] = $row;
}

uasort($performance, static function ($a, $b) {
    $aCompliance = $a['total'] > 0 ? $a['met'] / $a['total'] : 0;
    $bCompliance = $b['total'] > 0 ? $b['met'] / $b['total'] : 0;
    return $aCompliance <=> $bCompliance;
});
$completedCount = $summary['completed'];
$complianceRate = $completedCount > 0 ? (int)round(($summary['met'] / $completedCount) * 100) : 100;

$visibleTicketIndex = [];
foreach ($rows as $row) {
    $visibleTicketIndex[(string)$row['module_type'] . ':' . (int)$row['ticket_id']] = $row;
}
$recentSlaEvents = [];
if (sla_table_exists($conn, 'sla_events') && !empty($visibleTicketIndex)) {
    $eventResult = $conn->query("SELECT * FROM sla_events ORDER BY created_at DESC LIMIT 150");
    if ($eventResult) {
        while ($event = $eventResult->fetch_assoc()) {
            $key = (string)$event['module_type'] . ':' . (int)$event['ticket_id'];
            if (isset($visibleTicketIndex[$key])) {
                $event['ticket'] = $visibleTicketIndex[$key];
                $recentSlaEvents[] = $event;
                if (count($recentSlaEvents) >= 20) break;
            }
        }
    }
}

$pageTitle = 'SLA & Performance';
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-stopwatch"></i></div><div><h1 class="page-title">SLA & Performance</h1><div class="page-subtitle">Monitor response deadlines, overdue tickets, escalations, and department compliance.</div></div></div>
  <div class="page-hero-actions"><?php if (is_admin() && has_full_access()): ?><a href="sla_settings.php" class="btn btn-outline-primary"><i class="bi bi-sliders"></i> SLA Settings</a><?php endif; ?></div>
</div>

<?php if (!sla_ready($conn)): ?>
  <div class="alert alert-warning"><strong>SLA setup is not installed.</strong> <?php if (is_admin()): ?><a href="system_debugger.php">Open System Debugger</a> and repair the database using the current setup package.<?php else: ?>Ask MIS to repair the database schema.<?php endif; ?></div>
<?php else: ?>
<div class="row g-3 mb-4">
  <?php $cards = [
    ['Active SLA', $summary['active'], 'bi-activity', '#2563eb', '#eff6ff'],
    ['At Risk', $summary['at_risk'], 'bi-exclamation-triangle', '#d97706', '#fff7ed'],
    ['Breached', $summary['breached'], 'bi-alarm', '#dc2626', '#fef2f2'],
    ['SLA Compliance', $complianceRate . '%', 'bi-check2-circle', '#16a34a', '#f0fdf4'],
  ]; foreach ($cards as [$label,$value,$icon,$accent,$soft]): ?>
  <div class="col-xl-3 col-md-6"><div class="card p-3 dashboard-kpi-card h-100" style="--accent-strip:<?= $accent ?>;--accent-soft:<?= $soft ?>"><div class="d-flex justify-content-between align-items-center"><div><div class="kpi-label"><?= htmlspecialchars($label) ?></div><div class="kpi-value"><?= htmlspecialchars((string)$value) ?></div></div><div class="kpi-icon-wrap"><i class="bi <?= $icon ?>" style="color:<?= $accent ?>"></i></div></div></div></div>
  <?php endforeach; ?>
</div>

<div class="card mb-4"><div class="card-body p-3">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label small">Ticket Workspace</label><select name="module" class="form-select"><option value="all">All Workspaces</option><?php foreach (['delivery'=>'Delivery','request'=>'Request','service'=>'Service'] as $value=>$label): ?><option value="<?= $value ?>" <?= $moduleFilter === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label small">SLA View</label><select name="state" class="form-select"><option value="active" <?= $stateFilter==='active'?'selected':'' ?>>Active SLA Tickets</option><option value="at_risk" <?= $stateFilter==='at_risk'?'selected':'' ?>>At Risk</option><option value="breached" <?= $stateFilter==='breached'?'selected':'' ?>>Breached / Completed Late</option><option value="completed" <?= $stateFilter==='completed'?'selected':'' ?>>Completed SLA Results</option></select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Apply</button><a href="sla_dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a></div>
  </form>
</div></div>

<div class="row g-3 mb-4">
  <div class="col-xl-8">
    <div class="card h-100"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">SLA Ticket Monitor</h2><div class="section-subtitle">Tickets are ordered by the nearest resolution deadline.</div></div><span class="glass-chip"><?= count($visibleRows) ?> tickets</span></div>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Ticket</th><th>Workspace</th><th>Target</th><th>Priority</th><th>Response</th><th>Resolution SLA</th><th>Deadline</th></tr></thead>
        <tbody>
        <?php if (empty($visibleRows)): ?><tr><td colspan="7"><div class="empty-state compact"><i class="bi bi-stopwatch"></i><p>No SLA tickets match this view.</p></div></td></tr><?php else: foreach (array_slice($visibleRows, 0, 100) as $row): ?>
          <tr class="clickable-row" data-href="<?= htmlspecialchars($row['url']) ?>">
            <td><a class="fw-bold text-decoration-none" href="<?= htmlspecialchars($row['url']) ?>"><?= htmlspecialchars($row['ticket_no']) ?></a><div class="small text-muted text-truncate" style="max-width:260px"><?= htmlspecialchars($row['title']) ?></div></td>
            <td><?= htmlspecialchars(sla_module_label($row['module_type'])) ?></td>
            <td><?= htmlspecialchars($row['target_scope']) ?></td>
            <td><span class="badge <?= sla_priority_class($row['priority']) ?>"><?= htmlspecialchars(sla_priority_label($row['priority'])) ?></span></td>
            <td><span class="badge <?= sla_state_class($row['response_state']) ?>"><?= htmlspecialchars(sla_state_label($row['response_state'])) ?></span></td>
            <td><span class="badge <?= sla_state_class($row['sla_state']) ?>"><i class="bi <?= sla_state_icon($row['sla_state']) ?>"></i> <?= htmlspecialchars(sla_state_label($row['sla_state'])) ?></span></td>
            <td><strong><?= date('M d, Y g:i A', strtotime($row['resolution_due_at'])) ?></strong><?php if (!empty($row['paused_at'])): ?><div class="small text-info">Clock paused</div><?php endif; ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table></div>
    </div></div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">Department Performance</h2><div class="section-subtitle">Compliance based on completed visible tickets.</div></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Department / Scope</th><th class="text-end">Compliance</th><th class="text-end">Avg. Resolution</th></tr></thead><tbody>
      <?php if (empty($performance)): ?><tr><td colspan="3" class="text-center text-muted py-4">No completed SLA data yet.</td></tr><?php else: foreach ($performance as $scope=>$data): $rate=$data['total']>0?(int)round(($data['met']/$data['total'])*100):100; $avg=$data['resolution_count']>0?(int)round($data['resolution_minutes']/$data['resolution_count']):null; ?>
        <tr><td><strong><?= htmlspecialchars($scope) ?></strong><div class="small text-muted"><?= (int)$data['total'] ?> completed</div></td><td class="text-end"><span class="badge <?= $rate>=90?'bg-success':($rate>=75?'bg-warning text-dark':'bg-danger') ?>"><?= $rate ?>%</span></td><td class="text-end"><?= htmlspecialchars(sla_format_duration($avg)) ?></td></tr>
      <?php endforeach; endif; ?>
      </tbody></table></div>
    </div></div>
  </div>
</div>

<div class="card mb-4"><div class="card-body p-4">
  <div class="section-header"><div><h2 class="section-title">Recent SLA Activity</h2><div class="section-subtitle">Warnings, breaches, pauses, completions, and escalations retained for audit.</div></div><span class="glass-chip"><i class="bi bi-clock-history"></i> Latest 20 events</span></div>
  <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Date</th><th>Ticket</th><th>Event</th><th>Details</th></tr></thead><tbody>
  <?php if (empty($recentSlaEvents)): ?><tr><td colspan="4" class="text-center text-muted py-4">No SLA events are available yet.</td></tr><?php else: foreach ($recentSlaEvents as $event): $eventTicket=$event['ticket']; ?>
    <tr><td class="text-nowrap"><?= date('M d, Y g:i A', strtotime($event['created_at'])) ?></td><td><a class="fw-semibold text-decoration-none" href="<?= htmlspecialchars($eventTicket['url']) ?>"><?= htmlspecialchars($eventTicket['ticket_no']) ?></a><div class="small text-muted"><?= htmlspecialchars(sla_module_label($event['module_type'])) ?></div></td><td><span class="badge <?= strpos((string)$event['event_type'], 'breach') !== false || (string)$event['event_type'] === 'escalated' ? 'bg-danger' : (strpos((string)$event['event_type'], 'warning') !== false ? 'bg-warning text-dark' : 'bg-light text-dark border') ?>"><?= htmlspecialchars(ucwords(str_replace('_',' ',(string)$event['event_type']))) ?></span></td><td><?= htmlspecialchars((string)$event['details']) ?></td></tr>
  <?php endforeach; endif; ?>
  </tbody></table></div>
</div></div>
<script>document.querySelectorAll('.clickable-row').forEach(function(row){row.addEventListener('click',function(e){if(e.target.closest('a,button'))return;window.location=row.dataset.href;});});</script>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
