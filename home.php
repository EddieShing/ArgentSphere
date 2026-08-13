<?php
/* =====================================================================
   FILE: home.php
   PURPOSE: Dedicated Main Dashboard / landing hub. Unlike dashboard.php
            (which is the Delivery workspace dashboard), this page gives
            a single-glance overview of every workspace and option in
            ArgentSphere: Delivery, Requests, Services, SLA & Performance,
            Chat, Records, Search, and (for admins) System Administration
            — plus cross-module KPIs, quick actions, and a unified
            recent-activity feed.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_once "includes/work_ticket_helper.php";
require_once "includes/chat_helper.php";
require_once "includes/sla_helper.php";
require_once "includes/operations_helper.php";
require_login();

$currentUserId = (int)current_user_id();

/**
 * Read the actual table columns once so this dashboard can remain usable
 * while an installation is between migrations. A failed optional dashboard
 * query must never take the whole system offline.
 */
function home_table_columns(mysqli $conn, string $table): array {
    static $cache = [];
    $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    if ($table === '') return [];
    if (isset($cache[$table])) return $cache[$table];

    $columns = [];
    $result = $conn->query("SHOW COLUMNS FROM `{$table}`");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $columns[(string)$row['Field']] = true;
        }
        $result->free();
    } else {
        error_log('ArgentSphere home.php: could not inspect ' . $table . ' columns: ' . $conn->error);
    }

    $cache[$table] = $columns;
    return $columns;
}

function home_select_column(array $columns, string $column, string $fallbackSql): string {
    return isset($columns[$column]) ? "`{$column}`" : $fallbackSql . " AS `{$column}`";
}

/* --------------------------------------------------------------------
   DELIVERY workspace: role-scoped counts + recent tickets
-------------------------------------------------------------------- */
$ticketColumns = home_table_columns($conn, 'tickets');
$deliveryConditions = [];
$deliveryParams = [];
$deliveryTypes = '';

if (isset($ticketColumns['parent_ticket_id'])) {
    $deliveryConditions[] = 'parent_ticket_id IS NULL';
}
if (isset($ticketColumns['is_archived'])) {
    $deliveryConditions[] = 'COALESCE(is_archived, 0) = 0';
}
if (isset($ticketColumns['is_skipped'])) {
    $deliveryConditions[] = 'COALESCE(is_skipped, 0) = 0';
}
if (isset($ticketColumns['archive_request_status'])) {
    $deliveryConditions[] = "COALESCE(archive_request_status, 'none') <> 'approved'";
}

if (is_staff() && !auth_has_global_scope()) {
    $branch = normalize_branch(current_branch());
    $branchPredicates = [];

    foreach (['sender_branch', 'receiver_branch', 'hub_branch'] as $column) {
        if (isset($ticketColumns[$column])) {
            $branchPredicates[] = "LOWER(`{$column}`) = LOWER(?)";
            $deliveryParams[] = $branch;
            $deliveryTypes .= 's';
        }
    }

    // Never expose unrestricted delivery data if an old/corrupt schema is
    // missing all branch ownership columns.
    $deliveryConditions[] = $branchPredicates
        ? '(' . implode(' OR ', $branchPredicates) . ')'
        : '1 = 0';
} elseif (is_department() && !auth_has_global_scope()) {
    $currentDept = (string)current_department();
    if (strcasecmp($currentDept, 'Admin') === 0) {
        $deliveryConditions[] = "(direction = 'branch_to_ho' OR (direction = 'ho_to_branch' AND LOWER(dept_tag) = LOWER('Admin')) OR (direction = 'department_to_department' AND (LOWER(sender_branch) = LOWER('Admin') OR LOWER(receiver_branch) = LOWER('Admin'))))";
    } elseif (strcasecmp($currentDept, ticket_stock_management_department()) === 0) {
        $deliveryConditions[] = "(direction = 'ho_to_branch' OR LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
        $deliveryParams = [$currentDept, $currentDept];
        $deliveryTypes = 'ss';
    } else {
        $deliveryConditions[] = "(LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))";
        $deliveryParams = [$currentDept, $currentDept];
        $deliveryTypes = 'ss';
    }
}

$deliveryWhere = $deliveryConditions ? ' WHERE ' . implode(' AND ', $deliveryConditions) : '';
$deliveryCounts = array_fill_keys(ticket_status_values(), 0);

$deliveryCountSql = 'SELECT status, COUNT(*) AS total FROM tickets' . $deliveryWhere . ' GROUP BY status';
$stmt = $conn->prepare($deliveryCountSql);
if ($stmt instanceof mysqli_stmt) {
    if ($deliveryTypes !== '') {
        $stmt->bind_param($deliveryTypes, ...$deliveryParams);
    }
    if ($stmt->execute()) {
        $res = $stmt->get_result();
        while ($res && ($row = $res->fetch_assoc())) {
            if (isset($deliveryCounts[$row['status']])) {
                $deliveryCounts[$row['status']] = (int)$row['total'];
            }
        }
    } else {
        error_log('ArgentSphere home.php delivery count execute failed: ' . $stmt->error);
    }
    $stmt->close();
} else {
    error_log('ArgentSphere home.php delivery count prepare failed: ' . $conn->error . ' | SQL: ' . $deliveryCountSql);
}

$deliveryTotal = array_sum($deliveryCounts);
$deliveryActive = $deliveryTotal
    - ($deliveryCounts['received'] ?? 0)
    - ($deliveryCounts['rejected'] ?? 0)
    - ($deliveryCounts['returned'] ?? 0);
$recentActivity = [];

$recentSelect = [
    home_select_column($ticketColumns, 'id', '0'),
    home_select_column($ticketColumns, 'ticket_no', "''"),
    home_select_column($ticketColumns, 'item_description', "''"),
    home_select_column($ticketColumns, 'status', "''"),
    home_select_column($ticketColumns, 'created_at', 'NULL'),
    home_select_column($ticketColumns, 'sender_branch', "''"),
    home_select_column($ticketColumns, 'receiver_branch', "''"),
    home_select_column($ticketColumns, 'hub_branch', "''"),
    home_select_column($ticketColumns, 'dept_tag', "''"),
    home_select_column($ticketColumns, 'direction', "''"),
];
$recentOrderColumn = isset($ticketColumns['created_at']) ? '`created_at`' : '`id`';
$recentDeliverySql = 'SELECT ' . implode(', ', $recentSelect)
    . ' FROM tickets' . $deliveryWhere
    . ' ORDER BY ' . $recentOrderColumn . ' DESC LIMIT 6';

$recentDeliveryStmt = $conn->prepare($recentDeliverySql);
if ($recentDeliveryStmt instanceof mysqli_stmt) {
    if ($deliveryTypes !== '') {
        $recentDeliveryStmt->bind_param($deliveryTypes, ...$deliveryParams);
    }

    if ($recentDeliveryStmt->execute()) {
        $rr = $recentDeliveryStmt->get_result();
        while ($rr && ($row = $rr->fetch_assoc())) {
            $itemDescription = trim((string)($row['item_description'] ?? ''));
            $senderBranch = (string)($row['sender_branch'] ?? '');
            $receiverBranch = (string)($row['receiver_branch'] ?? '');

            $recentActivity[] = [
                'module' => 'delivery',
                'label' => 'Delivery',
                'icon' => 'bi-truck',
                'tone' => 'delivery',
                'ticket_no' => (string)($row['ticket_no'] ?? ''),
                'title' => $itemDescription !== '' ? $itemDescription : 'Delivery ticket',
                'meta' => htmlspecialchars($senderBranch) . ' &rarr; '
                    . (ticket_uses_branch_hub($row)
                        ? htmlspecialchars(ticket_branch_hub_name($row)) . ' Hub &rarr; ' . htmlspecialchars(ticket_final_destination_label($row))
                        : htmlspecialchars(is_three_way_ticket($row) ? ticket_final_destination_label($row) : $receiverBranch)),
                'status_label' => ticket_status_label((string)($row['status'] ?? ''), $row),
                'status_class' => ticket_status_class((string)($row['status'] ?? '')),
                'date' => (string)($row['created_at'] ?? ''),
                'url' => 'ticket_details.php?id=' . (int)($row['id'] ?? 0),
            ];
        }
    } else {
        error_log('ArgentSphere home.php recent delivery execute failed: ' . $recentDeliveryStmt->error);
    }
    $recentDeliveryStmt->close();
} else {
    error_log('ArgentSphere home.php recent delivery prepare failed: ' . $conn->error . ' | SQL: ' . $recentDeliverySql);
}

/* --------------------------------------------------------------------
   REQUEST + SERVICE workspaces (shared work_tickets table)
-------------------------------------------------------------------- */
$workReady = work_ticket_module_ready($conn);
$statusKeys = array_keys(work_ticket_statuses());
$moduleCounts = [
    "request" => array_fill_keys($statusKeys, 0),
    "service" => array_fill_keys($statusKeys, 0),
];

if ($workReady) {
    $access = work_ticket_access_where('wt');

    foreach (['request', 'service'] as $mod) {
        $sql = "SELECT status, resolution_notes FROM work_tickets wt WHERE wt.module_type = ? AND wt.is_archived = 0 AND {$access['sql']}";
        $params = array_merge([$mod], $access['params']);
        $types = 's' . $access['types'];
        $stmt = $conn->prepare($sql);

        if (!($stmt instanceof mysqli_stmt)) {
            error_log('ArgentSphere home.php work ticket count prepare failed: ' . $conn->error . ' | SQL: ' . $sql);
            continue;
        }

        work_ticket_bind($stmt, $types, $params);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($res && ($row = $res->fetch_assoc())) {
                $effectiveStatus = work_ticket_effective_status($row);
                if (isset($moduleCounts[$mod][$effectiveStatus])) {
                    $moduleCounts[$mod][$effectiveStatus]++;
                }
            }
        } else {
            error_log('ArgentSphere home.php work ticket count execute failed: ' . $stmt->error);
        }
        $stmt->close();
    }

    $sql = "SELECT id, ticket_no, subject, module_type, status, updated_at, target_department FROM work_tickets wt WHERE wt.is_archived = 0 AND {$access['sql']} ORDER BY wt.updated_at DESC LIMIT 6";
    $params = $access['params'];
    $types = $access['types'];
    $stmt = $conn->prepare($sql);

    if ($stmt instanceof mysqli_stmt) {
        work_ticket_bind($stmt, $types, $params);
        if ($stmt->execute()) {
            $res = $stmt->get_result();
            while ($res && ($row = $res->fetch_assoc())) {
                $recentActivity[] = [
                    'module' => $row['module_type'],
                    'label' => work_ticket_module_label($row['module_type']),
                    'icon' => $row['module_type'] === 'service' ? 'bi-tools' : 'bi-inbox',
                    'tone' => $row['module_type'] === 'service' ? 'service' : 'request',
                    'ticket_no' => $row['ticket_no'],
                    'title' => $row['subject'],
                    'meta' => 'To: ' . htmlspecialchars($row['target_department']),
                    'status_label' => work_ticket_status_label(work_ticket_effective_status($row)),
                    'status_class' => work_ticket_status_class(work_ticket_effective_status($row)),
                    'date' => $row['updated_at'],
                    'url' => 'work_ticket_details.php?id=' . (int)$row['id'],
                ];
            }
        } else {
            error_log('ArgentSphere home.php recent work ticket execute failed: ' . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log('ArgentSphere home.php recent work ticket prepare failed: ' . $conn->error . ' | SQL: ' . $sql);
    }
}

$requestTotal = array_sum($moduleCounts["request"]);
$requestActive = $requestTotal - ($moduleCounts["request"]["completed"] ?? 0) - ($moduleCounts["request"]["cancelled"] ?? 0) - ($moduleCounts["request"]["rejected"] ?? 0);
$serviceTotal = array_sum($moduleCounts["service"]);
$serviceActive = $serviceTotal - ($moduleCounts["service"]["completed"] ?? 0) - ($moduleCounts["service"]["cancelled"] ?? 0) - ($moduleCounts["service"]["rejected"] ?? 0);

usort($recentActivity, function ($a, $b) {
    return strtotime((string)($b['date'] ?? '')) <=> strtotime((string)($a['date'] ?? ''));
});
$recentActivity = array_slice($recentActivity, 0, 8);

$dashboardAssignment = is_department() ? current_department() : (is_staff() ? current_branch() : null);
$dashboardAccountType = is_admin() ? "MIS Administrator" : (is_department() ? "Department Account" : "Branch Account");

$homeActionSummary = operations_action_summary($conn);
$homeHubSummary = operations_hub_summary($conn);

$hour = (int)date("G");
$greeting = $hour < 12 ? "Good morning" : ($hour < 18 ? "Good afternoon" : "Good evening");

$pageTitle = "Main Dashboard";
require_once "includes/header.php";
?>

<style>
.hub-hero{background:linear-gradient(135deg,#0f2743 0%,#183a63 55%,#1f2f57 100%);border-radius:1.1rem;padding:1.9rem 2rem;color:#fff;position:relative;overflow:hidden;isolation:isolate;margin-bottom:1.5rem}
.hub-hero::after{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at top right,rgba(255,255,255,.12),transparent 60%);pointer-events:none;z-index:0}
.hub-hero>*{position:relative;z-index:1}
.hub-hero-eyebrow{display:inline-flex;align-items:center;gap:.4rem;padding:.32rem .68rem;border-radius:999px;background:rgba(255,255,255,.14);font-size:.7rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
.hub-hero h1{font-size:1.85rem;font-weight:820;margin:.6rem 0 .25rem;letter-spacing:-.03em;position:relative}
.hub-hero p{opacity:.85;margin:0;font-size:.92rem;position:relative;max-width:640px}
.hub-kpi-strip{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;margin-top:1.4rem;position:relative;z-index:3;pointer-events:auto}
.hub-kpi-pill{display:flex;flex-direction:column;justify-content:center;min-height:72px;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.14);border-radius:.85rem;padding:.75rem 2rem .75rem .9rem;backdrop-filter:blur(2px);color:#fff;text-decoration:none;cursor:pointer;position:relative;z-index:4;pointer-events:auto;touch-action:manipulation;-webkit-tap-highlight-color:rgba(255,255,255,.12);transition:transform .15s ease,background .15s ease,border-color .15s ease,box-shadow .15s ease}
.hub-kpi-pill:hover{background:rgba(255,255,255,.17);border-color:rgba(255,255,255,.28);box-shadow:0 10px 24px rgba(3,14,31,.18);color:#fff;transform:translateY(-2px)}
.hub-kpi-pill:active{transform:translateY(0)}
.hub-kpi-pill:focus-visible{outline:3px solid rgba(255,255,255,.8);outline-offset:3px}
.hub-kpi-pill .kpi-num{font-size:1.5rem;font-weight:800;line-height:1}
.hub-kpi-pill .kpi-lbl{font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;opacity:.78;margin-top:.3rem}
.hub-kpi-pill .kpi-link-icon{position:absolute;top:.72rem;right:.72rem;font-size:.78rem;opacity:.58;transition:transform .15s ease,opacity .15s ease}
.hub-kpi-pill:hover .kpi-link-icon{opacity:1;transform:translate(2px,-2px)}
.hub-kpi-pill>*{pointer-events:none}

.hub-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:1rem;margin-bottom:1.75rem}
.hub-card{position:relative;display:flex;flex-direction:column;gap:.65rem;padding:1.15rem 1.25rem;border-radius:1rem;background:#fff;border:1px solid #e7edf5;box-shadow:0 1px 3px rgba(15,23,42,.05);text-decoration:none;color:inherit;transition:transform .15s ease,box-shadow .15s ease,border-color .15s ease}
.hub-card:hover{transform:translateY(-3px);box-shadow:0 14px 26px rgba(15,23,42,.1);border-color:#cddcee;color:inherit}
.hub-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:.5rem}
.hub-card-icon{width:44px;height:44px;border-radius:.85rem;display:grid;place-items:center;font-size:1.25rem;flex:0 0 auto}
.hub-card-icon.delivery{background:#e4f6ff;color:#0891b2}
.hub-card-icon.request{background:#e8f0ff;color:#2563eb}
.hub-card-icon.service{background:#f1ebff;color:#7c3aed}
.hub-card-icon.sla{background:#fff2e0;color:#c2670c}
.hub-card-icon.chat{background:#e6f9ee;color:#15803d}
.hub-card-icon.records{background:#eef1f5;color:#475569}
.hub-card-icon.search{background:#eef1f5;color:#475569}
.hub-card-icon.admin{background:#f4e8ff;color:#7e22ce}
.hub-card-icon.action{background:#fff1e6;color:#c2410c}
.hub-card-icon.hubops{background:#e0f2fe;color:#0369a1}
.hub-card-icon.reports{background:#e8eaff;color:#4338ca}
.hub-card-icon.notifications{background:#ffe9ee;color:#be123c}
.hub-card-icon.mywork{background:#fff0e6;color:#c2410c}
.hub-card-icon.directory{background:#e8f7ff;color:#0369a1}
.hub-card-icon.help{background:#ecfdf3;color:#15803d}
.hub-card-icon.profile{background:#f1ebff;color:#6d28d9}
.hub-card-title{font-size:1.02rem;font-weight:780;margin:0}
.hub-card-desc{font-size:.8rem;color:#64748b;margin:0;line-height:1.35}
.hub-card-badge{font-size:.68rem;font-weight:800;padding:.28em .58em;border-radius:999px}
.hub-card-stats{display:flex;gap:1rem;margin-top:.15rem}
.hub-card-stats .stat{display:flex;flex-direction:column}
.hub-card-stats .stat b{font-size:1.15rem;font-weight:800;color:#101828;line-height:1}
.hub-card-stats .stat span{font-size:.66rem;color:#8896a8;text-transform:uppercase;letter-spacing:.04em;margin-top:.2rem}
.hub-card-footer{margin-top:auto;padding-top:.55rem;border-top:1px dashed #edf1f6;font-size:.76rem;font-weight:700;color:#2563eb;display:flex;align-items:center;gap:.35rem}
.hub-card.admin-card{background:linear-gradient(180deg,#fbf7ff,#fff)}

.hub-section-title{font-size:1rem;font-weight:800;margin:0 0 .9rem}
.hub-quick-actions{display:flex;flex-wrap:wrap;gap:.6rem;margin-bottom:1.75rem}

.hub-activity-item{display:flex;align-items:flex-start;gap:.85rem;padding:.8rem .2rem;border-bottom:1px solid #f0f3f8}
.hub-activity-item:last-child{border-bottom:none}
.hub-activity-icon{width:36px;height:36px;border-radius:.65rem;display:grid;place-items:center;flex:0 0 auto;font-size:1rem}
.hub-activity-icon.delivery{background:#e4f6ff;color:#0891b2}
.hub-activity-icon.request{background:#e8f0ff;color:#2563eb}
.hub-activity-icon.service{background:#f1ebff;color:#7c3aed}
.hub-activity-title{font-weight:700;font-size:.86rem;color:#101828}
.hub-activity-meta{font-size:.76rem;color:#8896a8;margin-top:.1rem}
.hub-activity-date{font-size:.72rem;color:#98a4b3;white-space:nowrap}
@media(max-width:575.98px){.hub-hero{padding:1.5rem 1.3rem}.hub-activity-date{display:none}}
</style>

<div class="hub-hero">
  <span class="hub-hero-eyebrow"><i class="bi bi-grid-1x2-fill"></i> Main Dashboard</span>
  <h1><?= $greeting ?>, <?= htmlspecialchars(current_full_name()) ?>.</h1>
  <p>
    You're signed in as <strong><?= htmlspecialchars($dashboardAccountType) ?></strong><?= $dashboardAssignment ? ' &middot; ' . htmlspecialchars($dashboardAssignment) : '' ?>
    &middot; <?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?>.
    Here's everything happening across ArgentSphere in one place.
  </p>
  <div class="hub-kpi-strip" aria-label="Dashboard shortcuts">
    <?php if (auth_can('delivery_dashboard') || auth_can('delivery_tickets')): ?>
      <a class="hub-kpi-pill" href="<?= auth_can('delivery_dashboard') ? 'dashboard.php' : 'view_tickets.php' ?>" aria-label="Open Delivery">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$deliveryActive ?></div><div class="kpi-lbl">Active Deliveries</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can('request_dashboard') || auth_can('request_tickets')): ?>
      <a class="hub-kpi-pill" href="<?= auth_can('request_dashboard') ? 'request_dashboard.php' : 'request_tickets.php' ?>" aria-label="Open Requests">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$requestActive ?></div><div class="kpi-lbl">Active Requests</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can('service_dashboard') || auth_can('service_tickets')): ?>
      <a class="hub-kpi-pill" href="<?= auth_can('service_dashboard') ? 'service_dashboard.php' : 'service_tickets.php' ?>" aria-label="Open Services">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$serviceActive ?></div><div class="kpi-lbl">Active Services</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can('operations_action')): ?>
      <a class="hub-kpi-pill" href="action_center.php" aria-label="Open actions due">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$homeActionSummary['total'] ?></div><div class="kpi-lbl">Actions Due</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can('operations_hub')): ?>
      <a class="hub-kpi-pill" href="hub_operations.php" aria-label="Open deliveries ready at the branch hub">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$homeHubSummary['ready_pickup'] ?></div><div class="kpi-lbl">Ready at Hub</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can('sla')): ?>
      <a class="hub-kpi-pill" href="sla_dashboard.php?state=breached" aria-label="Open breached SLA tickets">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$slaBreachCount ?></div><div class="kpi-lbl">SLA Breaches</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can_chat()): ?>
      <a class="hub-kpi-pill" href="chat.php" aria-label="Open unread chats">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$chatUnreadCount ?></div><div class="kpi-lbl">Unread Chats</div>
      </a>
    <?php endif; ?>
    <?php if (auth_can_notifications()): ?>
      <a class="hub-kpi-pill" href="notifications.php" aria-label="Open notifications">
        <i class="bi bi-arrow-up-right kpi-link-icon" aria-hidden="true"></i><div class="kpi-num"><?= (int)$notificationCount ?></div><div class="kpi-lbl">Notifications</div>
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if (is_admin() && $archiveRequestCount > 0): ?>
  <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><i class="bi bi-shield-exclamation"></i> <strong><?= (int)$archiveRequestCount ?></strong> archive request<?= $archiveRequestCount === 1 ? "" : "s" ?> awaiting review.</div>
    <a href="archive_requests.php" class="btn btn-warning btn-sm"><i class="bi bi-shield-check"></i> Review Requests</a>
  </div>
<?php endif; ?>

<?php if (auth_can('delivery_create') || auth_can('request_create') || auth_can('service_create') || auth_can('operations_action') || auth_can('workspace_tools') || auth_can_chat() || auth_can('universal_search')): ?>
<div class="hub-quick-actions">
  <?php if (auth_can('delivery_create')): ?><a href="create_ticket.php" class="btn btn-primary btn-sm"><i class="bi bi-truck"></i> New Delivery Ticket</a><?php endif; ?>
  <?php if (auth_can('request_create')): ?><a href="create_request_ticket.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-inbox"></i> New Request Ticket</a><?php endif; ?>
  <?php if (auth_can('service_create')): ?><a href="create_service_ticket.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-tools"></i> New Service Ticket</a><?php endif; ?>
  <?php if (auth_can('operations_action')): ?><a href="action_center.php" class="btn btn-outline-warning btn-sm"><i class="bi bi-lightning-charge"></i> Open Action Center</a><?php endif; ?>
  <?php if (auth_can('workspace_tools')): ?><a href="my_work.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-workspace"></i> My Work Queue</a><?php endif; ?>
  <?php if (auth_can_chat()): ?><a href="chat.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-chat-dots"></i> Open Chat</a><?php endif; ?>
  <?php if (auth_can('universal_search')): ?><a href="unified_search.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Search Everything</a><?php endif; ?>
</div>
<?php endif; ?>

<h2 class="hub-section-title">All Workspaces &amp; Options</h2>
<div class="hub-grid">

  <?php if (auth_can('delivery_dashboard')): ?>
  <a class="hub-card" href="dashboard.php">
    <div class="hub-card-top">
      <span class="hub-card-icon delivery"><i class="bi bi-truck"></i></span>
      <?php if ($deliveryCounts["pending"] > 0): ?><span class="hub-card-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= (int)$deliveryCounts["pending"] ?> pending</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Delivery Workspace</h3>
      <p class="hub-card-desc">Dispatch and receiving workflow between branches, admin, and departments.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$deliveryTotal ?></b><span>Total</span></div>
      <div class="stat"><b><?= (int)$deliveryActive ?></b><span>Active</span></div>
      <div class="stat"><b><?= (int)$deliveryCounts["received"] ?></b><span>Received</span></div>
    </div>
    <div class="hub-card-footer">Open Delivery Dashboard <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('request_dashboard') || auth_can('request_tickets')): ?>
  <a class="hub-card" href="<?= auth_can('request_dashboard') ? 'request_dashboard.php' : 'request_tickets.php' ?>">
    <div class="hub-card-top">
      <span class="hub-card-icon request"><i class="bi bi-inbox"></i></span>
      <?php if (($moduleCounts["request"]["pending"] ?? 0) > 0): ?><span class="hub-card-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= (int)$moduleCounts["request"]["pending"] ?> pending</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Request Workspace</h3>
      <p class="hub-card-desc">Department requests, approvals, and fulfillment progress.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$requestTotal ?></b><span>Total</span></div>
      <div class="stat"><b><?= (int)$requestActive ?></b><span>Active</span></div>
      <div class="stat"><b><?= (int)($moduleCounts["request"]["completed"] ?? 0) ?></b><span>Completed</span></div>
    </div>
    <div class="hub-card-footer"><?= auth_can('request_dashboard') ? 'Open Request Dashboard' : 'Open Request Tickets' ?> <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('service_dashboard') || auth_can('service_tickets')): ?>
  <a class="hub-card" href="<?= auth_can('service_dashboard') ? 'service_dashboard.php' : 'service_tickets.php' ?>">
    <div class="hub-card-top">
      <span class="hub-card-icon service"><i class="bi bi-tools"></i></span>
      <?php if (($moduleCounts["service"]["pending"] ?? 0) > 0): ?><span class="hub-card-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= (int)$moduleCounts["service"]["pending"] ?> pending</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Services Workspace</h3>
      <p class="hub-card-desc">Department services, scheduled work, and completion tracking.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$serviceTotal ?></b><span>Total</span></div>
      <div class="stat"><b><?= (int)$serviceActive ?></b><span>Active</span></div>
      <div class="stat"><b><?= (int)($moduleCounts["service"]["completed"] ?? 0) ?></b><span>Completed</span></div>
    </div>
    <div class="hub-card-footer"><?= auth_can('service_dashboard') ? 'Open Services Dashboard' : 'Open Service Tickets' ?> <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('sla')): ?>
  <a class="hub-card" href="sla_dashboard.php">
    <div class="hub-card-top">
      <span class="hub-card-icon sla"><i class="bi bi-stopwatch"></i></span>
      <?php if ($slaBreachCount > 0): ?><span class="hub-card-badge bg-danger-subtle text-danger-emphasis border border-danger-subtle"><?= (int)$slaBreachCount ?> breached</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">SLA &amp; Performance</h3>
      <p class="hub-card-desc">Response and resolution timers across every ticket module.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$slaBreachCount ?></b><span>Breaches</span></div>
    </div>
    <div class="hub-card-footer">Open SLA Dashboard <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can_chat()): ?>
  <a class="hub-card" href="chat.php">
    <div class="hub-card-top">
      <span class="hub-card-icon chat"><i class="bi bi-chat-dots"></i></span>
      <?php if ($chatUnreadCount > 0): ?><span class="hub-card-badge bg-danger-subtle text-danger-emphasis border border-danger-subtle"><?= (int)$chatUnreadCount ?> unread</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Chat</h3>
      <p class="hub-card-desc">Direct messages, channels, and ticket-linked group discussions.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$chatUnreadCount ?></b><span>Unread</span></div>
    </div>
    <div class="hub-card-footer">Open Chat <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('operations_action')): ?>
  <a class="hub-card" href="action_center.php">
    <div class="hub-card-top">
      <span class="hub-card-icon action"><i class="bi bi-lightning-charge-fill"></i></span>
      <?php if (($homeActionSummary['total'] ?? 0) > 0): ?><span class="hub-card-badge bg-danger-subtle text-danger-emphasis border border-danger-subtle"><?= (int)$homeActionSummary['total'] ?> waiting</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Action Center</h3>
      <p class="hub-card-desc">A single queue for every delivery, request, and service ticket that requires your account's action.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$homeActionSummary['delivery'] ?></b><span>Delivery</span></div>
      <div class="stat"><b><?= (int)$homeActionSummary['request'] ?></b><span>Requests</span></div>
      <div class="stat"><b><?= (int)$homeActionSummary['service'] ?></b><span>Services</span></div>
    </div>
    <div class="hub-card-footer">Open Action Center <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('operations_hub')): ?>
  <a class="hub-card" href="hub_operations.php">
    <div class="hub-card-top">
      <span class="hub-card-icon hubops"><i class="bi bi-building"></i></span>
      <?php if (($homeHubSummary['ready_pickup'] ?? 0) > 0): ?><span class="hub-card-badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= (int)$homeHubSummary['ready_pickup'] ?> ready</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Branch Hub Operations</h3>
      <p class="hub-card-desc">Dedicated control center for hub drop-offs, multi-branch pickup queues, and completed collections.</p>
    </div>
    <div class="hub-card-stats">
      <div class="stat"><b><?= (int)$homeHubSummary['incoming'] ?></b><span>Incoming</span></div>
      <div class="stat"><b><?= (int)$homeHubSummary['ready_pickup'] ?></b><span>Ready</span></div>
      <div class="stat"><b><?= (int)$homeHubSummary['completed'] ?></b><span>Completed</span></div>
    </div>
    <div class="hub-card-footer">Open Hub Operations <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('reports_analytics')): ?>
  <a class="hub-card" href="reports_analytics.php">
    <div class="hub-card-top"><span class="hub-card-icon reports"><i class="bi bi-bar-chart-line-fill"></i></span></div>
    <div>
      <h3 class="hub-card-title">Reports &amp; Analytics</h3>
      <p class="hub-card-desc">Cross-workspace performance, delivery aging, hub volume, department workload, and CSV exports.</p>
    </div>
    <div class="hub-card-footer">Open Reports &amp; Analytics <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can_notifications()): ?>
  <a class="hub-card" href="notifications.php">
    <div class="hub-card-top">
      <span class="hub-card-icon notifications"><i class="bi bi-bell-fill"></i></span>
      <?php if ($notificationCount > 0): ?><span class="hub-card-badge bg-danger-subtle text-danger-emphasis border border-danger-subtle"><?= (int)$notificationCount ?> unread</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">Notification Center</h3>
      <p class="hub-card-desc">Review ticket updates, receiving alerts, mentions, and system notices in one dedicated page.</p>
    </div>
    <div class="hub-card-footer">Open Notification Center <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('records_center')): ?>
  <a class="hub-card" href="records_center.php">
    <div class="hub-card-top"><span class="hub-card-icon records"><i class="bi bi-collection"></i></span></div>
    <div>
      <h3 class="hub-card-title">Records Center</h3>
      <p class="hub-card-desc"><?= auth_can('records_archives') ? 'Archived and completed records' : 'Accessible completed records' ?> across delivery, request, and service.</p>
    </div>
    <div class="hub-card-footer">Open Records Center <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('universal_search')): ?>
  <a class="hub-card" href="unified_search.php">
    <div class="hub-card-top"><span class="hub-card-icon search"><i class="bi bi-search"></i></span></div>
    <div>
      <h3 class="hub-card-title">Universal Search</h3>
      <p class="hub-card-desc">Search every ticket type at once by number, name, item, or status.</p>
    </div>
    <div class="hub-card-footer">Open Search <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('workspace_tools')): ?>
  <a class="hub-card" href="my_work.php">
    <div class="hub-card-top"><span class="hub-card-icon mywork"><i class="bi bi-person-workspace"></i></span><?php if (($homeActionSummary['total'] ?? 0) > 0): ?><span class="hub-card-badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= (int)$homeActionSummary['total'] ?> due</span><?php endif; ?></div>
    <div><h3 class="hub-card-title">My Work Queue</h3><p class="hub-card-desc">A role-scoped list of every open delivery, request, and service ticket visible to your account.</p></div>
    <div class="hub-card-footer">Open My Work Queue <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('workspace_tools')): ?>
  <a class="hub-card" href="directory.php">
    <div class="hub-card-top"><span class="hub-card-icon directory"><i class="bi bi-person-rolodex"></i></span></div>
    <div><h3 class="hub-card-title">Team Directory</h3><p class="hub-card-desc">Find branch, department, and MIS accounts and start a direct internal conversation.</p></div>
    <div class="hub-card-footer">Open Team Directory <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <?php if (auth_can('workspace_tools')): ?>
  <a class="hub-card" href="help_center.php">
    <div class="hub-card-top"><span class="hub-card-icon help"><i class="bi bi-question-circle-fill"></i></span></div>
    <div><h3 class="hub-card-title">Help &amp; User Guide</h3><p class="hub-card-desc">Quick references for delivery routes, hub pickup, ticket actions, chat ticket links, and records.</p></div>
    <div class="hub-card-footer">Open Help Center <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

  <a class="hub-card" href="profile.php">
    <div class="hub-card-top"><span class="hub-card-icon profile"><i class="bi bi-person-badge-fill"></i></span></div>
    <div><h3 class="hub-card-title">My Account Center</h3><p class="hub-card-desc">Review your identity, assignment, access, security, notification settings, and recent account information.</p></div>
    <div class="hub-card-footer">Open My Profile <i class="bi bi-arrow-right"></i></div>
  </a>

  <?php if (is_admin()): ?>
  <a class="hub-card admin-card" href="manage_users.php">
    <div class="hub-card-top">
      <span class="hub-card-icon admin"><i class="bi bi-shield-lock"></i></span>
      <?php if ($archiveRequestCount > 0): ?><span class="hub-card-badge bg-danger-subtle text-danger-emphasis border border-danger-subtle"><?= (int)$archiveRequestCount ?> to review</span><?php endif; ?>
    </div>
    <div>
      <h3 class="hub-card-title">System Administration</h3>
      <p class="hub-card-desc">Users, recovery requests, branch locations, ticket options, SLA settings, and the activity log.</p>
    </div>
    <div class="hub-card-footer">Open Administration <i class="bi bi-arrow-right"></i></div>
  </a>
  <?php endif; ?>

</div>

<div class="section-header mb-2">
  <div>
    <h2 class="section-title">Recent Activity</h2>
    <div class="section-subtitle">Latest updates across every workspace visible to your account.</div>
  </div>
</div>
<div class="card p-2">
  <?php if (empty($recentActivity)): ?>
    <div class="empty-state"><i class="bi bi-inbox"></i><h3>No activity yet</h3><p>New tickets and updates across all workspaces will appear here.</p></div>
  <?php else: ?>
    <?php foreach ($recentActivity as $item): ?>
      <a class="hub-activity-item text-decoration-none text-reset" href="<?= htmlspecialchars($item["url"]) ?>">
        <span class="hub-activity-icon <?= htmlspecialchars($item["tone"]) ?>"><i class="bi <?= htmlspecialchars($item["icon"]) ?>"></i></span>
        <div class="flex-grow-1 min-w-0">
          <div class="hub-activity-title"><?= htmlspecialchars($item["label"]) ?> &middot; <?= htmlspecialchars($item["ticket_no"]) ?> &mdash; <?= htmlspecialchars($item["title"]) ?></div>
          <div class="hub-activity-meta"><?= $item["meta"] ?> &middot; <span class="badge <?= htmlspecialchars($item["status_class"]) ?>"><?= htmlspecialchars($item["status_label"]) ?></span></div>
        </div>
        <div class="hub-activity-date"><?= !empty($item['date']) && strtotime((string)$item['date']) !== false ? date('M d, Y g:i A', strtotime((string)$item['date'])) : 'Date unavailable' ?></div>
      </a>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require_once "includes/footer.php"; ?>
