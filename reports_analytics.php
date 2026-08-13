<?php
/* =====================================================================
   FILE: reports_analytics.php
   PURPOSE: Role-scoped cross-workspace operational reports with status,
            route, department, aging, completion, and CSV export views.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/sla_helper.php';
require_once 'includes/productivity_suite.php';
require_once 'includes/export_helper.php';
require_login();
if (!auth_can('reports_analytics')) {
    header('Location: home.php?error=access_denied');
    exit;
}

$range = strtolower(trim((string)($_GET['range'] ?? '30')));
$allowedRanges = ['7', '30', '90', '365', 'all'];
if (!in_array($range, $allowedRanges, true)) $range = '30';
$rangeDays = $range === 'all' ? null : (int)$range;

function reports_bind(mysqli_stmt $stmt, string $types, array &$params): void {
    if ($types === '' || !$params) return;
    $refs = [$types];
    foreach ($params as $key => $value) $refs[] = &$params[$key];
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function reports_delivery_visibility_scope(mysqli $conn, string $alias = 't'): array {
    $p = $alias !== '' ? $alias . '.' : '';
    $conditions = [];
    $params = [];
    $types = '';
    if (ticket_table_column_exists($conn, 'parent_ticket_id')) $conditions[] = "{$p}parent_ticket_id IS NULL";

    if (is_staff() && !auth_has_global_scope()) {
        $branch = normalize_branch(current_branch());
        $conditions[] = "(LOWER({$p}sender_branch)=LOWER(?) OR LOWER({$p}receiver_branch)=LOWER(?) OR LOWER({$p}hub_branch)=LOWER(?))";
        $types = 'sss';
        $params = [$branch, $branch, $branch];
    } elseif (is_department() && !auth_has_global_scope()) {
        $department = (string)current_department();
        if (strcasecmp($department, 'Admin') === 0) {
            $conditions[] = "({$p}direction='branch_to_ho' OR ({$p}direction='ho_to_branch' AND LOWER({$p}dept_tag)=LOWER('Admin')) OR ({$p}direction='department_to_department' AND (LOWER({$p}sender_branch)=LOWER('Admin') OR LOWER({$p}receiver_branch)=LOWER('Admin'))))";
        } elseif (strcasecmp($department, ticket_stock_management_department()) === 0) {
            $conditions[] = "({$p}direction='ho_to_branch' OR LOWER({$p}dept_tag)=LOWER(?) OR ({$p}direction='department_to_department' AND (LOWER({$p}sender_branch)=LOWER(?) OR LOWER({$p}receiver_branch)=LOWER(?))))";
            $types = 'sss';
            $params = [$department, $department, $department];
        } else {
            $conditions[] = "(LOWER({$p}dept_tag)=LOWER(?) OR ({$p}direction='department_to_department' AND (LOWER({$p}sender_branch)=LOWER(?) OR LOWER({$p}receiver_branch)=LOWER(?))))";
            $types = 'sss';
            $params = [$department, $department, $department];
        }
    }
    return ['sql' => $conditions ? implode(' AND ', $conditions) : '1=1', 'types' => $types, 'params' => $params];
}

function reports_increment(array &$bucket, string $key): void {
    $key = trim($key) !== '' ? trim($key) : 'Unassigned';
    $bucket[$key] = ($bucket[$key] ?? 0) + 1;
}

function reports_percent(int $value, int $total): int {
    return $total > 0 ? (int)round(($value / $total) * 100) : 0;
}

function reports_csv_row($stream, array $row): void {
    fputcsv($stream, array_map('export_spreadsheet_safe_value', $row));
}

$deliveryRows = [];
$ticketTableResult = $conn->query("SHOW TABLES LIKE 'tickets'");
if ($ticketTableResult && $ticketTableResult->num_rows > 0) {
    $scope = reports_delivery_visibility_scope($conn, 't');
    $dateSql = $rangeDays !== null ? " AND t.created_at >= DATE_SUB(NOW(), INTERVAL {$rangeDays} DAY)" : '';
    $sql = "SELECT t.* FROM tickets t WHERE {$scope['sql']}{$dateSql} ORDER BY t.created_at DESC LIMIT 10000";
    $params = $scope['params'];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        reports_bind($stmt, $scope['types'], $params);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($result && ($row = $result->fetch_assoc())) $deliveryRows[] = $row;
        }
        $stmt->close();
    }
}

$workRows = [];
if (work_ticket_module_ready($conn)) {
    $access = work_ticket_access_where('wt');
    $dateSql = $rangeDays !== null ? " AND wt.created_at >= DATE_SUB(NOW(), INTERVAL {$rangeDays} DAY)" : '';
    $sql = "SELECT wt.* FROM work_tickets wt WHERE {$access['sql']}{$dateSql} ORDER BY wt.created_at DESC LIMIT 10000";
    $params = $access['params'];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        work_ticket_bind($stmt, $access['types'], $params);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($result && ($row = $result->fetch_assoc())) $workRows[] = $row;
        }
        $stmt->close();
    }
}

$export = strtolower(trim((string)($_GET['export'] ?? '')));
if (in_array($export, ['delivery_excel','delivery_pdf','work_excel','work_pdf'], true)) {
    $isDelivery = str_starts_with($export, 'delivery_');
    $format = str_ends_with($export, '_pdf') ? 'pdf' : 'excel';
    if ($isDelivery) {
        $headers = ['Ticket No.','Batch No.','Direction','Sender','Hub','Final Destination','Item','Quantity','Priority','Status','Assigned To','Created','Completed/Received'];
        $rows = [];
        foreach ($deliveryRows as $row) {
            $rows[] = [
                $row['ticket_no'] ?? '', $row['delivery_batch_no'] ?? '', ticket_direction_label((string)($row['direction'] ?? '')),
                ticket_sender_label($row), ticket_branch_hub_name($row), ticket_final_destination_label($row),
                $row['item_description'] ?? '', $row['quantity'] ?? 0, ucfirst((string)($row['priority'] ?? 'normal')),
                ticket_status_label((string)($row['status'] ?? ''), $row), $row['assigned_to_name'] ?? '',
                $row['created_at'] ?? '', $row['received_at'] ?? '',
            ];
        }
        if ($format === 'pdf') export_simple_pdf('argentsphere_delivery_report_' . date('Ymd_His'), 'ArgentSphere Delivery Report — ' . ($range === 'all' ? 'All Records' : 'Last ' . $range . ' Days'), $headers, $rows);
        export_excel_html('argentsphere_delivery_report_' . date('Ymd_His'), 'ArgentSphere Delivery Report', $headers, $rows);
    }
    $headers = ['Ticket No.','Module','Source','2LOG Department / Service','Responsible Department','Concern / Category','Subject','Priority','Status','Assigned To','Created','Completed'];
    $rows = [];
    foreach ($workRows as $row) {
        $source = trim((string)($row['source_branch'] ?? '')) ?: (trim((string)($row['source_department'] ?? '')) ?: (string)($row['created_by_name'] ?? ''));
        $rows[] = [
            $row['ticket_no'] ?? '', work_ticket_module_label((string)($row['module_type'] ?? 'request')), $source,
            work_ticket_request_service($row), $row['target_department'] ?? '', $row['category'] ?? '', $row['subject'] ?? '', ucfirst((string)($row['priority'] ?? 'normal')),
            work_ticket_status_label(work_ticket_effective_status($row)), $row['assigned_to_name'] ?? '', $row['created_at'] ?? '', $row['completed_at'] ?? '',
        ];
    }
    if ($format === 'pdf') export_simple_pdf('argentsphere_work_report_' . date('Ymd_His'), 'ArgentSphere Request & Service Report — ' . ($range === 'all' ? 'All Records' : 'Last ' . $range . ' Days'), $headers, $rows);
    export_excel_html('argentsphere_work_report_' . date('Ymd_His'), 'ArgentSphere Request & Service Report', $headers, $rows);
}
if (in_array($export, ['delivery', 'work'], true)) {
    $filename = 'argentsphere_' . $export . '_report_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    if ($export === 'delivery') {
        reports_csv_row($out, ['Ticket No.', 'Batch No.', 'Direction', 'Sender', 'Hub', 'Final Destination', 'Item', 'Quantity', 'Priority', 'Status', 'First Receiver', 'Final Receiver', 'Created', 'Completed/Received']);
        foreach ($deliveryRows as $row) {
            reports_csv_row($out, [
                $row['ticket_no'] ?? '', $row['delivery_batch_no'] ?? '', ticket_direction_label((string)($row['direction'] ?? '')),
                ticket_sender_label($row), ticket_branch_hub_name($row), ticket_final_destination_label($row),
                $row['item_description'] ?? '', $row['quantity'] ?? 0, $row['priority'] ?? 'normal',
                ticket_status_label((string)($row['status'] ?? ''), $row), ticket_first_receiver_name($row),
                $row['final_receiver_name'] ?? '', $row['created_at'] ?? '', $row['received_at'] ?? '',
            ]);
        }
    } else {
        reports_csv_row($out, ['Ticket No.', 'Module', 'Source', '2LOG Department / Service', 'Responsible Department', 'Concern / Category', 'Subject', 'Priority', 'Status', 'Assigned To', 'Created', 'Completed']);
        foreach ($workRows as $row) {
            $source = trim((string)($row['source_branch'] ?? '')) ?: (trim((string)($row['source_department'] ?? '')) ?: (string)($row['created_by_name'] ?? ''));
            reports_csv_row($out, [
                $row['ticket_no'] ?? '', work_ticket_module_label((string)($row['module_type'] ?? 'request')), $source,
                work_ticket_request_service($row), $row['target_department'] ?? '', $row['category'] ?? '', $row['subject'] ?? '', $row['priority'] ?? 'normal',
                work_ticket_status_label(work_ticket_effective_status($row)), $row['assigned_to_name'] ?? '', $row['created_at'] ?? '', $row['completed_at'] ?? '',
            ]);
        }
    }
    fclose($out);
    exit();
}

$deliveryStatus = [];
$deliveryDirections = [];
$deliveryHubs = [];
$deliveryDestinations = [];
$deliveryAging = ['Under 1 day' => 0, '1–3 days' => 0, '4–7 days' => 0, '8+ days' => 0];
$deliveryCompleted = 0;
$deliveryRejectedOrReturned = 0;
$deliveryActive = 0;
$deliveryUrgent = 0;
foreach ($deliveryRows as $row) {
    $status = (string)($row['status'] ?? 'unknown');
    reports_increment($deliveryStatus, ticket_status_label($status, $row));
    reports_increment($deliveryDirections, ticket_direction_label((string)($row['direction'] ?? '')));
    $hub = ticket_branch_hub_name($row);
    if ($hub !== '') reports_increment($deliveryHubs, $hub);
    reports_increment($deliveryDestinations, ticket_final_destination_label($row));
    if ($status === 'received') {
        $deliveryCompleted++;
    } elseif (in_array($status, ['rejected', 'returned'], true)) {
        $deliveryRejectedOrReturned++;
    } else {
        $deliveryActive++;
        if ($status === 'return_in_transit') $deliveryRejectedOrReturned++;
        $created = strtotime((string)($row['created_at'] ?? '')) ?: time();
        $days = (int)floor(max(0, time() - $created) / 86400);
        if ($days < 1) $deliveryAging['Under 1 day']++;
        elseif ($days <= 3) $deliveryAging['1–3 days']++;
        elseif ($days <= 7) $deliveryAging['4–7 days']++;
        else $deliveryAging['8+ days']++;
    }
    if (strtolower((string)($row['priority'] ?? '')) === 'urgent') $deliveryUrgent++;
}
arsort($deliveryStatus); arsort($deliveryDirections); arsort($deliveryHubs); arsort($deliveryDestinations);
$deliveryHubs = array_slice($deliveryHubs, 0, 8, true);
$deliveryDestinations = array_slice($deliveryDestinations, 0, 8, true);

$workStats = [
    'request' => ['total' => 0, 'active' => 0, 'completed' => 0, 'status' => [], 'departments' => []],
    'service' => ['total' => 0, 'active' => 0, 'completed' => 0, 'status' => [], 'departments' => []],
];
foreach ($workRows as $row) {
    $module = work_ticket_normalize_module((string)($row['module_type'] ?? 'request'));
    $status = work_ticket_effective_status($row);
    $workStats[$module]['total']++;
    if ($status === 'completed') $workStats[$module]['completed']++;
    elseif (!in_array($status, ['cancelled','rejected'], true)) $workStats[$module]['active']++;
    reports_increment($workStats[$module]['status'], work_ticket_status_label($status));
    reports_increment($workStats[$module]['departments'], (string)($row['target_department'] ?? ''));
}
foreach (['request', 'service'] as $module) {
    arsort($workStats[$module]['status']);
    arsort($workStats[$module]['departments']);
    $workStats[$module]['departments'] = array_slice($workStats[$module]['departments'], 0, 8, true);
}

$trendGranularity = in_array($range, ['365','all'], true) ? 'month' : 'day';
$trendBuckets = [];
$trendKey = static function (string $date) use ($trendGranularity): string {
    $timestamp = strtotime($date) ?: time();
    return $trendGranularity === 'month' ? date('Y-m', $timestamp) : date('Y-m-d', $timestamp);
};
foreach ($deliveryRows as $row) {
    $key = $trendKey((string)($row['created_at'] ?? ''));
    $trendBuckets[$key] ??= ['delivery'=>0,'request'=>0,'service'=>0];
    $trendBuckets[$key]['delivery']++;
}
foreach ($workRows as $row) {
    $key = $trendKey((string)($row['created_at'] ?? ''));
    $trendBuckets[$key] ??= ['delivery'=>0,'request'=>0,'service'=>0];
    $module = work_ticket_normalize_module((string)($row['module_type'] ?? 'request'));
    $trendBuckets[$key][$module]++;
}
ksort($trendBuckets);
$trendRows = [['Period','Delivery','Requests','Services']];
foreach ($trendBuckets as $key => $counts) {
    $label = $trendGranularity === 'month' ? date('M Y', strtotime($key . '-01')) : date('M d', strtotime($key));
    $trendRows[] = [$label, (int)$counts['delivery'], (int)$counts['request'], (int)$counts['service']];
}

$visibleFeedbackRatings = [];
if (productivity_table_exists($conn, 'ticket_feedback')) {
    $deliveryIds = array_fill_keys(array_map('intval', array_column($deliveryRows, 'id')), true);
    $requestIds = [];
    $serviceIds = [];
    foreach ($workRows as $row) {
        $module = work_ticket_normalize_module((string)($row['module_type'] ?? 'request'));
        if ($module === 'service') $serviceIds[(int)$row['id']] = true; else $requestIds[(int)$row['id']] = true;
    }
    $feedbackResult = $conn->query('SELECT entity_type, entity_id, rating FROM ticket_feedback');
    if ($feedbackResult) {
        while ($feedback = $feedbackResult->fetch_assoc()) {
            $type = (string)$feedback['entity_type'];
            $id = (int)$feedback['entity_id'];
            $visible = ($type === 'delivery' && isset($deliveryIds[$id])) || ($type === 'request' && isset($requestIds[$id])) || ($type === 'service' && isset($serviceIds[$id]));
            if ($visible) $visibleFeedbackRatings[] = max(1, min(5, (int)$feedback['rating']));
        }
    }
}
$feedbackCount = count($visibleFeedbackRatings);
$feedbackAverage = $feedbackCount > 0 ? round(array_sum($visibleFeedbackRatings) / $feedbackCount, 1) : 0.0;
$feedbackDistribution = [1=>0,2=>0,3=>0,4=>0,5=>0];
foreach ($visibleFeedbackRatings as $rating) $feedbackDistribution[$rating]++;
$feedbackChartRows = [['Rating','Responses']];
for ($rating=5; $rating>=1; $rating--) $feedbackChartRows[] = [$rating . ' Star' . ($rating===1?'':'s'), $feedbackDistribution[$rating]];

$deliveryTotal = count($deliveryRows);
$workTotal = count($workRows);
$overallTotal = $deliveryTotal + $workTotal;
$slaBreaches = sla_visible_breach_count($conn);
$rangeLabel = $range === 'all' ? 'All available records' : 'Last ' . (int)$range . ' days';

$pageTitle = 'Reports & Analytics';
require_once 'includes/header.php';
?>

<style>
.report-hero{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1.25rem 1.35rem;border-radius:1rem;background:linear-gradient(135deg,#f8fafc,#eef2ff);border:1px solid #dde4f2;margin-bottom:1rem}
.report-icon{width:52px;height:52px;border-radius:1rem;display:grid;place-items:center;background:#e0e7ff;color:#4338ca;font-size:1.35rem;flex:0 0 auto}
.report-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;margin-bottom:1rem}.report-kpi{background:#fff;border:1px solid #e3e9f2;border-radius:.9rem;padding:.95rem 1rem;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.report-kpi small{display:block;font-size:.65rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;font-weight:800}.report-kpi strong{display:block;font-size:1.45rem;color:#0f172a;line-height:1.15}.report-kpi span{font-size:.72rem;color:#64748b}
.report-panel{background:#fff;border:1px solid #e3e9f2;border-radius:1rem;padding:1rem 1.1rem;box-shadow:0 2px 8px rgba(15,23,42,.04);height:100%}.report-panel h2{font-size:.95rem;font-weight:800;margin:0}.report-panel-sub{font-size:.74rem;color:#64748b;margin:.15rem 0 .8rem}
.report-row{display:grid;grid-template-columns:minmax(120px,1fr) 2fr auto;gap:.65rem;align-items:center;padding:.45rem 0;border-bottom:1px solid #f0f3f7;font-size:.78rem}.report-row:last-child{border-bottom:0}.report-bar{height:7px;border-radius:999px;background:#eef2f7;overflow:hidden}.report-bar span{display:block;height:100%;background:currentColor;border-radius:999px}.report-value{font-weight:800;color:#0f172a;min-width:32px;text-align:right}
.report-toolbar{background:#fff;border:1px solid #e3e9f2;border-radius:.9rem;padding:.8rem;margin-bottom:1rem}.report-chart{width:100%;min-height:320px}.report-chart-empty{height:320px;display:grid;place-items:center;color:#64748b}
@media(max-width:1199.98px){.report-kpis{grid-template-columns:repeat(3,minmax(120px,1fr))}}@media(max-width:767.98px){.report-kpis{grid-template-columns:repeat(2,minmax(120px,1fr))}.report-hero{align-items:flex-start}.report-row{grid-template-columns:minmax(100px,1fr) 1.5fr auto}}
</style>

<div class="report-hero">
  <div class="d-flex align-items-center gap-3 min-w-0">
    <div class="report-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
    <div class="min-w-0"><h1 class="page-title mb-1">Reports &amp; Analytics</h1><div class="page-subtitle">Role-scoped operational performance across Delivery, Requests, Services, Branch Hubs, and SLA.</div></div>
  </div>
  <span class="badge bg-primary-subtle text-primary-emphasis border px-3 py-2"><?= htmlspecialchars($rangeLabel) ?></span>
</div>

<div class="report-toolbar">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
    <form method="GET" class="d-flex flex-wrap align-items-end gap-2">
      <div><label class="form-label small fw-semibold mb-1">Reporting period</label><select class="form-select form-select-sm" name="range">
        <?php foreach (['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days', '365' => 'Last 12 months', 'all' => 'All records'] as $value => $label): ?><option value="<?= $value ?>" <?= $range === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option><?php endforeach; ?>
      </select></div>
      <button class="btn btn-primary btn-sm"><i class="bi bi-calendar-range"></i> Update Report</button>
    </form>
    <div class="d-flex flex-wrap gap-2">
      <div class="btn-group btn-group-sm"><a href="reports_analytics.php?range=<?= urlencode($range) ?>&export=delivery_excel" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> Delivery Excel</a><a href="reports_analytics.php?range=<?= urlencode($range) ?>&export=delivery_pdf" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a></div>
      <div class="btn-group btn-group-sm"><a href="reports_analytics.php?range=<?= urlencode($range) ?>&export=work_excel" class="btn btn-outline-success"><i class="bi bi-file-earmark-spreadsheet"></i> Work Excel</a><a href="reports_analytics.php?range=<?= urlencode($range) ?>&export=work_pdf" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a></div>
      <a href="reports_analytics.php?range=<?= urlencode($range) ?>&export=delivery" class="btn btn-outline-secondary btn-sm">CSV</a>
    </div>
  </div>
</div>

<div class="report-kpis">
  <div class="report-kpi"><small>Visible Records</small><strong><?= (int)$overallTotal ?></strong><span>Across all workspaces</span></div>
  <div class="report-kpi"><small>Active Deliveries</small><strong><?= (int)$deliveryActive ?></strong><span><?= (int)$deliveryUrgent ?> urgent</span></div>
  <div class="report-kpi"><small>Delivery Completion</small><strong><?= reports_percent($deliveryCompleted, $deliveryTotal) ?>%</strong><span><?= (int)$deliveryCompleted ?> of <?= (int)$deliveryTotal ?></span></div>
  <div class="report-kpi"><small>Rejected / Return Cases</small><strong><?= (int)$deliveryRejectedOrReturned ?></strong><span>Rejected, returning, or returned</span></div>
  <div class="report-kpi"><small>Active Requests / Services</small><strong><?= (int)($workStats['request']['active'] + $workStats['service']['active']) ?></strong><span><?= (int)$workTotal ?> total work tickets</span></div>
  <div class="report-kpi"><small>SLA Breaches</small><strong><?= (int)$slaBreaches ?></strong><span>Current visible breaches</span></div>
  <div class="report-kpi"><small>Closure Rating</small><strong><?= $feedbackCount > 0 ? number_format($feedbackAverage, 1) . '/5' : '—' ?></strong><span><?= (int)$feedbackCount ?> feedback response<?= $feedbackCount===1?'':'s' ?></span></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-8"><div class="report-panel"><h2>Ticket Volume Trend</h2><div class="report-panel-sub">Created tickets over time, separated by workspace.</div><?php if (count($trendRows) <= 1): ?><div class="report-chart-empty">No trend data in this period.</div><?php else: ?><div id="ticketTrendChart" class="report-chart" aria-label="Ticket volume trend chart"></div><?php endif; ?></div></div>
  <div class="col-xl-4"><div class="report-panel"><h2>Closure Feedback</h2><div class="report-panel-sub">Ratings submitted after completed tickets.</div><?php if ($feedbackCount === 0): ?><div class="report-chart-empty">No feedback submitted yet.</div><?php else: ?><div id="feedbackChart" class="report-chart" aria-label="Feedback ratings chart"></div><?php endif; ?></div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-6"><div class="report-panel"><h2>Delivery Status Distribution</h2><div class="report-panel-sub">All visible delivery records created during the selected period.</div>
    <?php if (!$deliveryStatus): ?><div class="text-muted small">No delivery records in this period.</div><?php else: foreach ($deliveryStatus as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-primary"><span style="width:<?= reports_percent((int)$count, $deliveryTotal) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
  <div class="col-xl-6"><div class="report-panel"><h2>Active Delivery Aging</h2><div class="report-panel-sub">How long currently open deliveries have remained in the workflow.</div>
    <?php foreach ($deliveryAging as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-warning"><span style="width:<?= reports_percent((int)$count, max(1, $deliveryActive)) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; ?>
  </div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-6"><div class="report-panel"><h2>Delivery Routes</h2><div class="report-panel-sub">Ticket volume by route type.</div>
    <?php if (!$deliveryDirections): ?><div class="text-muted small">No route data available.</div><?php else: foreach ($deliveryDirections as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-info"><span style="width:<?= reports_percent((int)$count, $deliveryTotal) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
  <div class="col-xl-6"><div class="report-panel"><h2>Top Delivery Destinations</h2><div class="report-panel-sub">Most frequent final receiving locations.</div>
    <?php if (!$deliveryDestinations): ?><div class="text-muted small">No destination data available.</div><?php else: $topTotal=max($deliveryDestinations); foreach ($deliveryDestinations as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-success"><span style="width:<?= reports_percent((int)$count, (int)$topTotal) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-6"><div class="report-panel"><h2>Dedicated Hub Volume</h2><div class="report-panel-sub">Branch Hub usage for Branch → Hub → Branch deliveries.</div>
    <?php if (!$deliveryHubs): ?><div class="text-muted small">No hub deliveries in this period.</div><?php else: $topHub=max($deliveryHubs); foreach ($deliveryHubs as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-primary"><span style="width:<?= reports_percent((int)$count, (int)$topHub) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
  <div class="col-xl-6"><div class="report-panel"><h2>Request Status</h2><div class="report-panel-sub"><?= (int)$workStats['request']['total'] ?> visible request tickets.</div>
    <?php if (!$workStats['request']['status']): ?><div class="text-muted small">No requests in this period.</div><?php else: foreach ($workStats['request']['status'] as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-primary"><span style="width:<?= reports_percent((int)$count, $workStats['request']['total']) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
</div>

<div class="row g-3">
  <div class="col-xl-6"><div class="report-panel"><h2>Service Status</h2><div class="report-panel-sub"><?= (int)$workStats['service']['total'] ?> visible service tickets.</div>
    <?php if (!$workStats['service']['status']): ?><div class="text-muted small">No services in this period.</div><?php else: foreach ($workStats['service']['status'] as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-info"><span style="width:<?= reports_percent((int)$count, $workStats['service']['total']) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
  <div class="col-xl-6"><div class="report-panel"><h2>Workload by Department</h2><div class="report-panel-sub">Combined Request and Service ticket volume by target department.</div>
    <?php $combinedDepartments=$workStats['request']['departments']; foreach($workStats['service']['departments'] as $label=>$count){$combinedDepartments[$label]=($combinedDepartments[$label]??0)+$count;} arsort($combinedDepartments); $combinedDepartments=array_slice($combinedDepartments,0,8,true); ?>
    <?php if (!$combinedDepartments): ?><div class="text-muted small">No department workload data available.</div><?php else: $topDepartment=max($combinedDepartments); foreach ($combinedDepartments as $label => $count): ?><div class="report-row"><span><?= htmlspecialchars($label) ?></span><div class="report-bar text-success"><span style="width:<?= reports_percent((int)$count, (int)$topDepartment) ?>%"></span></div><span class="report-value"><?= (int)$count ?></span></div><?php endforeach; endif; ?>
  </div></div>
</div>

<script src="assets/native-charts.js?v=38.0"></script>
<script>
(function(){
  'use strict';
  if (!window.ArgentCharts) {
    document.querySelectorAll('.report-chart').forEach(function (element) {
      element.textContent = 'The local chart renderer could not be initialized. Please reload the page.';
      element.classList.add('argent-chart-empty');
    });
    return;
  }

  const trendElement = document.getElementById('ticketTrendChart');
  if (trendElement) {
    window.ArgentCharts.renderLine(
      trendElement,
      <?= json_encode($trendRows, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>,
      {
        colors: ['#2563eb', '#7c3aed', '#0891b2'],
        ariaLabel: 'Ticket volume trend separated by workspace',
        emptyMessage: 'No trend data is available for this reporting period.'
      }
    );
  }

  const feedbackElement = document.getElementById('feedbackChart');
  if (feedbackElement) {
    const feedbackRows = <?= json_encode(array_slice($feedbackChartRows, 1), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
    window.ArgentCharts.renderDonut(feedbackElement, feedbackRows, {
      colors: ['#16a34a', '#65a30d', '#f59e0b', '#f97316', '#dc2626'],
      centerLabel: 'Responses',
      ariaLabel: 'Closure feedback rating distribution',
      emptyMessage: 'No feedback has been submitted yet.',
      showLegend: true,
      startAngle: -55
    });
  }
})();
</script>
<?php require_once 'includes/footer.php'; ?>
