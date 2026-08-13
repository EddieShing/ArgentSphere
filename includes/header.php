<?php
/* =====================================================================
   FILE: includes/header.php
   PURPOSE: Shared page header, navigation, access label, and in-app
            notification bell.
===================================================================== */

require_once __DIR__ . "/notification_helper.php";
require_once __DIR__ . "/ticket_workflow.php";
require_once __DIR__ . "/chat_helper.php";
require_once __DIR__ . "/sla_helper.php";
require_once __DIR__ . "/operations_helper.php";

$scriptPath = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$basePath = (strpos($scriptPath, "/departments/") !== false || strpos($scriptPath, "/branches/") !== false)
    ? "../"
    : "";

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$currentVisibility = (string)($_GET['visibility'] ?? '');
$currentSearchState = (string)($_GET['state'] ?? 'all');
$currentChatChannel = (string)($_GET['channel'] ?? '');
$currentChatView = (string)($_GET['view'] ?? 'active');
$navGroups = [
    'feed' => ['feed.php'],
    'home' => ['home.php'],
    'delivery_dashboard' => ['dashboard.php'],
    'request_dashboard' => ['request_dashboard.php'],
    'service_dashboard' => ['service_dashboard.php'],
    'delivery_new' => ['create_ticket.php'],
    'request_new' => ['create_request_ticket.php'],
    'service_new' => ['create_service_ticket.php'],
    'delivery_tickets' => ['view_tickets.php', 'ticket_details.php', 'edit_ticket.php', 'receive_ticket.php', 'archive_ticket.php', 'create_followup_ticket.php', 'update_delivery_method.php'],
    'request_tickets' => ['request_tickets.php'],
    'service_tickets' => ['service_tickets.php'],
    'work_details' => ['work_ticket_details.php'],
    'chat' => ['chat.php'],
    'records' => ['archive_requests.php'],
    'records_center' => ['records_center.php'],
    'unified_search' => ['unified_search.php'],
    'ticket_options' => ['manage_ticket_options.php'],
    'admin' => ['manage_users.php', 'recovery_requests.php', 'mis_recovery_settings.php', 'email_notification_queue.php', 'manage_branch_locations.php', 'manage_ticket_options.php', 'activity_log.php', 'sla_settings.php', 'system_debugger.php'],
    'manage_users' => ['manage_users.php'],
    'recovery_requests' => ['recovery_requests.php'],
    'mis_recovery_settings' => ['mis_recovery_settings.php'],
    'email_queue' => ['email_notification_queue.php'],
    'branch_locations' => ['manage_branch_locations.php'],
    'sla_settings' => ['sla_settings.php'],
    'activity_log' => ['activity_log.php'],
    'system_debugger' => ['system_debugger.php'],
    'profile' => ['profile.php', 'edit_profile.php', 'change_password.php'],
    'profile_overview' => ['profile.php'],
    'edit_profile' => ['edit_profile.php'],
    'change_password' => ['change_password.php'],
    'notifications' => ['notifications.php', 'open_notification.php'],
    'sla_dashboard' => ['sla_dashboard.php'],
    'action_center' => ['action_center.php'],
    'hub_operations' => ['hub_operations.php'],
    'reports_analytics' => ['reports_analytics.php'],
    'my_work' => ['my_work.php'],
    'directory' => ['directory.php'],
    'help_center' => ['help_center.php'],
    'recurring_tickets' => ['recurring_tickets.php'],
];
$navActive = [];
foreach ($navGroups as $key => $pages) {
    $navActive[$key] = in_array($currentPage, $pages, true);
}
$workDetailModule = '';
if ($currentPage === 'work_ticket_details.php' && isset($conn) && $conn instanceof mysqli && isset($_GET['id'])) {
    $workId = (int)$_GET['id'];
    if ($workId > 0) {
        $workModuleStmt = $conn->prepare("SELECT module_type FROM work_tickets WHERE id = ? LIMIT 1");
        if ($workModuleStmt) {
            $workModuleStmt->bind_param('i', $workId);
            $workModuleStmt->execute();
            $workModuleRow = $workModuleStmt->get_result()->fetch_assoc();
            $workModuleStmt->close();
            $workDetailModule = (string)($workModuleRow['module_type'] ?? '');
        }
    }
}
$deliveryWorkspaceActive = $navActive['delivery_dashboard'] || $navActive['delivery_new'] || $navActive['delivery_tickets'] || ($currentPage === 'view_tickets.php' && $currentVisibility === 'archived') || ($currentPage === 'ticket_details.php') || ($currentPage === 'receive_ticket.php') || ($currentPage === 'archive_ticket.php');
$requestWorkspaceActive = $navActive['request_dashboard'] || $navActive['request_new'] || $navActive['request_tickets'] || (($navActive['work_details'] && $workDetailModule === 'request')) || ($currentPage === 'request_tickets.php' && $currentVisibility === 'archived');
$serviceWorkspaceActive = $navActive['service_dashboard'] || $navActive['service_new'] || $navActive['service_tickets'] || (($navActive['work_details'] && $workDetailModule === 'service')) || ($currentPage === 'service_tickets.php' && $currentVisibility === 'archived');
$quickCreateActive = $navActive['delivery_new'] || $navActive['request_new'] || $navActive['service_new'];
$ticketViewsActive = $navActive['unified_search'] || $navActive['records_center'];
$operationsCommandActive = $navActive['action_center'] || $navActive['hub_operations'];
$operationsPlanningActive = $navActive['my_work'] || $navActive['recurring_tickets'];
$operationsMonitoringActive = $navActive['sla_dashboard'] || $navActive['reports_analytics'] || $navActive['notifications'];
$collaborationCommunicationActive = $navActive['chat'] && $currentChatView === 'active';
$collaborationManagementActive = $navActive['chat'] && in_array($currentChatView, ['archived', 'restricted', 'blocked'], true);
$supportAccountActive = $navActive['help_center'] || $navActive['profile'];
$adminPeopleActive = $navActive['manage_users'] || $navActive['recovery_requests'];
$adminConfigActive = $navActive['email_queue'] || $navActive['branch_locations'] || $navActive['ticket_options'] || $navActive['sla_settings'];
$adminSecurityActive = $navActive['mis_recovery_settings'] || $navActive['activity_log'] || $navActive['system_debugger'];
$recordGroupActive = $navActive['records'] || $navActive['records_center'] || $navActive['unified_search'] || $currentVisibility === 'archived';
$showDeliveryWorkspace = auth_can('workspace_navigation') && (auth_can('delivery_dashboard') || auth_can('delivery_create') || auth_can('delivery_tickets') || auth_can('delivery_archive'));
$showRequestWorkspace = auth_can('workspace_navigation') && (auth_can('request_dashboard') || auth_can('request_create') || auth_can('request_tickets') || auth_can('request_archive'));
$showServiceWorkspace = auth_can('workspace_navigation') && (auth_can('service_dashboard') || auth_can('service_create') || auth_can('service_tickets') || auth_can('service_archive'));
$showAnyWorkspace = $showDeliveryWorkspace || $showRequestWorkspace || $showServiceWorkspace;
$showOperationsCenter = auth_can('operations_action') || auth_can('operations_hub') || auth_can('reports_analytics');
$showRecords = auth_can('records_center') || auth_can('universal_search') || auth_can('records_archives');
$showQuickCreate = auth_can('delivery_create') || auth_can('request_create') || auth_can('service_create');
$notificationCount = 0;
$recentNotifications = [];
$systemChannelCounts = ['public' => 0, 'announcements' => 0];
$systemChannelNotices = [];
$systemChannelTotal = 0;
$systemLatestByChannel = ['public' => null, 'announcements' => null];
$archiveRequestCount = 0;
$chatUnreadCount = 0;
$headerProfilePicture = '';
$slaBreachCount = 0;
$actionDueCount = 0;
$hubOperationsCount = 0;
if (isset($conn) && $conn instanceof mysqli && current_user_id()) {
    if (auth_can('sla')) {
        sla_maybe_run_monitor($conn);
        $slaBreachCount = sla_visible_breach_count($conn);
    }
    if (auth_can_notifications()) {
        $notificationCount = get_unread_notification_count($conn, (int)current_user_id());
        $recentNotifications = get_recent_notifications($conn, (int)current_user_id(), 5);
    }

    // Public Chat and Announcements are system-wide alerts. Load these for
    // every authenticated account, independently of its normal notification
    // permission, so the user still receives an attention bubble and popup.
    $systemChannelCounts = get_system_channel_notification_counts($conn, (int)current_user_id());
    $systemChannelNotices = get_recent_unread_system_channel_notifications($conn, (int)current_user_id(), 5);
    $systemChannelTotal = (int)$systemChannelCounts['public'] + (int)$systemChannelCounts['announcements'];
    foreach ($systemChannelNotices as $systemNotice) {
        $channelKey = (string)($systemNotice['channel'] ?? '');
        if (array_key_exists($channelKey, $systemLatestByChannel) && $systemLatestByChannel[$channelKey] === null) {
            $systemLatestByChannel[$channelKey] = $systemNotice;
        }
    }

    if (auth_can_chat()) {
        $chatUnreadCount = get_unread_chat_count($conn, (int)current_user_id());
    }
    if (auth_can('operations_action')) {
        $operationsActionSummary = operations_action_summary($conn);
        $actionDueCount = (int)($operationsActionSummary['total'] ?? 0);
    }
    if (auth_can('operations_hub')) {
        $operationsHubSummary = operations_hub_summary($conn);
        $hubOperationsCount = (int)($operationsHubSummary['my_hub_actions'] ?? 0);
    }

    if (chat_column_exists($conn, 'users', 'profile_picture')) {
        $profileStmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ? LIMIT 1");
        if ($profileStmt) {
            $headerUserId = (int)current_user_id();
            $profileStmt->bind_param('i', $headerUserId);
            $profileStmt->execute();
            $profileRow = $profileStmt->get_result()->fetch_assoc();
            $profileStmt->close();
            $headerProfilePicture = trim((string)($profileRow['profile_picture'] ?? ''));
        }
    }

    if (is_admin()) {
        $columnCheck = $conn->query("SHOW COLUMNS FROM tickets LIKE 'archive_request_status'");
        if ($columnCheck && $columnCheck->num_rows > 0) {
            $countResult = $conn->query(
                "SELECT COUNT(*) AS total
                 FROM tickets
                 WHERE parent_ticket_id IS NULL
                   AND status = 'pending'
                   AND archive_request_status = 'pending'"
            );
            if ($countResult) {
                $archiveRequestCount = (int)($countResult->fetch_assoc()["total"] ?? 0);
            }
        }
    }
}

$showHeaderNotificationBell = true;
$headerNotificationCount = auth_can_notifications() ? $notificationCount : $systemChannelTotal;
$headerRecentNotifications = auth_can_notifications() ? $recentNotifications : $systemChannelNotices;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#212529">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <script>
      /* Apply the saved sidebar collapse state before anything paints, so the
         sidebar never flashes open-then-closed (or closed-then-open) on page
         load. Runs on <html> because <body> does not exist yet at this point. */
      (function () {
        try {
          if (localStorage.getItem('argentsphere.sidebar.collapsed') === '1'
              && window.matchMedia('(min-width: 992px)').matches) {
            document.documentElement.classList.add('as-sidebar-collapsed');
          }
        } catch (error) {}
      })();
    </script>
    <link rel="manifest" href="<?= $basePath ?>manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="<?= $basePath ?>assets/icon-192.svg?v=2">
    <title>ArgentSphere | SilverWorks<?= isset($pageTitle) && trim((string)$pageTitle) !== '' ? ' — ' . htmlspecialchars((string)$pageTitle) : '' ?></title>

    <link href="<?= $basePath ?>assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
    <link href="<?= $basePath ?>assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local">
    <link rel="stylesheet" href="<?= $basePath ?>assets/mobile.css?v=38.0">

    <style>
        body { background: #f4f6f9; }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }

        .badge-status { padding: .42em .72em; border-radius: .45em; font-size: .78rem; white-space: nowrap; }
        .status-pending { background: #ffc107; color: #212529; }
        .status-in_transit { background: #0dcaf0; color: #062a30; }
        .status-hub_received { background: #0d6efd; color: #fff; }
        .status-admin_received { background: #6f42c1; color: #fff; }
        .status-in_transit_to_department { background: #fd7e14; color: #fff; }
        .status-received { background: #198754; color: #fff; }

        .badge-admin { background: #212529; color: #fff; }
        .badge-dept { background: #6f42c1; color: #fff; }
        .badge-staff { background: #0dcaf0; color: #000; }

        .notification-menu { width: min(390px, 92vw); max-height: 430px; overflow-y: auto; }
        .notification-item-unread { background: #f3eeff; }
        .notification-bell { position: relative; }
        .notification-count {
            position: absolute;
            top: -7px;
            right: -8px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            font-size: .68rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .system-channel-attention {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .85rem;
            border: 1px solid #f1c24b;
            background: linear-gradient(135deg, #fff9df, #fffdf5);
            box-shadow: 0 8px 24px rgba(152, 108, 0, .10);
        }
        .system-channel-attention .attention-copy { min-width: 0; }
        .system-channel-attention .attention-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
        .system-channel-alert-link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            border-radius: 999px;
            font-weight: 700;
            white-space: nowrap;
        }
        .system-channel-alert-link .badge { min-width: 1.7rem; }
        #argentSystemToastContainer {
            position: fixed;
            top: 76px;
            right: 18px;
            z-index: 1095;
            width: min(410px, calc(100vw - 32px));
            pointer-events: none;
        }
        #argentSystemToastContainer .toast { pointer-events: auto; }
        .argent-system-toast .toast-header { background: #fff8dc; }
        .argent-system-toast .toast-body { line-height: 1.45; }
        @media (max-width: 767.98px) {
            .system-channel-attention { align-items: flex-start; flex-direction: column; }
            #argentSystemToastContainer { top: 68px; right: 10px; width: calc(100vw - 20px); }
        }
        .chat-shell { min-height: 640px; }
        .chat-contact-panel, .chat-conversation-panel { min-height: 640px; }
        .chat-contact-list { max-height: 560px; overflow-y: auto; }
        .chat-contact { padding: .85rem 1rem; }
        .min-w-0 { min-width: 0; }
        .chat-contact.active { background: #0d6efd; border-color: #0d6efd; color: #fff; }
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            background: #e9ecef;
            color: #495057;
        }
        .chat-contact.active .chat-avatar { background: rgba(255,255,255,.2); color: #fff; }
        .chat-message-area {
            flex: 1 1 auto;
            height: 490px;
            overflow-y: auto;
            background: #f5f7fb;
        }
        .chat-message-row { display: flex; margin-bottom: .75rem; }
        .chat-message-row.mine { justify-content: flex-end; }
        .chat-message-row.theirs { justify-content: flex-start; }
        .chat-bubble {
            max-width: min(76%, 680px);
            padding: .65rem .8rem;
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(0,0,0,.07);
        }
        .chat-message-row.mine .chat-bubble {
            background: #0d6efd;
            color: #fff;
            border-bottom-right-radius: .25rem;
        }
        .chat-message-row.theirs .chat-bubble {
            background: #fff;
            color: #212529;
            border-bottom-left-radius: .25rem;
        }
        .chat-message-text { white-space: pre-wrap; overflow-wrap: anywhere; }
        .chat-message-time { margin-top: .35rem; font-size: .7rem; opacity: .72; text-align: right; }
        .ticket-comment {
            border-left: 3px solid #dee2e6;
            padding-left: .9rem;
        }
        .ticket-comment + .ticket-comment { margin-top: 1rem; }
        .ticket-comment-body { white-space: pre-wrap; overflow-wrap: anywhere; }

        .chat-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
        }
        .chat-channel-avatar { background: #e7f1ff; color: #0d6efd; }
        .chat-contact.active .chat-channel-avatar { background: rgba(255,255,255,.2); color: #fff; }
        .chat-channel-list .chat-contact { border-bottom: 1px solid rgba(0,0,0,.06); }
        .chat-message-row { align-items: flex-end; gap: .55rem; }
        .chat-message-avatar { width: 34px; height: 34px; }
        .chat-message-sender { font-size: .75rem; font-weight: 700; margin-bottom: .35rem; opacity: .88; }
        .chat-message-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; align-items: center; gap: .45rem; margin-top: .4rem; }
        .chat-message-time { margin-top: 0; }
        .chat-edited-label { font-size: .68rem; opacity: .72; }
        .chat-message-actions { min-height: 18px; }
        .chat-edit-button { color: inherit; font-size: .7rem; text-decoration: none; opacity: .8; }
        .chat-edit-button:hover { color: inherit; opacity: 1; }
        .chat-edit-box textarea { min-width: min(420px, 60vw); }
        .chat-message-row.mine .chat-edit-box .btn-light { color: #212529; }
        .chat-file-card {
            display: flex;
            align-items: center;
            gap: .65rem;
            margin-top: .55rem;
            padding: .6rem .7rem;
            border-radius: .65rem;
            border: 1px solid rgba(0,0,0,.12);
            background: rgba(255,255,255,.16);
            color: inherit;
            text-decoration: none;
        }
        .chat-message-row.theirs .chat-file-card { background: #f8f9fa; }
        .chat-file-card:hover { color: inherit; filter: brightness(.97); }
        .chat-file-card > i { font-size: 1.35rem; }
        .chat-file-card span { min-width: 0; display: flex; flex-direction: column; }
        .chat-file-card strong { max-width: 360px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .chat-file-card small { opacity: .72; }
        .nav-profile-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,.65);
        }

        .workflow-step {
            border-left: 3px solid #dee2e6;
            padding-left: 1rem;
            position: relative;
        }
        .workflow-step::before {
            content: "";
            position: absolute;
            left: -7px;
            top: .25rem;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #adb5bd;
        }
        .workflow-step.complete { border-left-color: #198754; }
        .workflow-step.complete::before { background: #198754; }
        .workflow-step.current { border-left-color: #6f42c1; }
        .workflow-step.current::before { background: #6f42c1; }
    </style>
    <link rel="stylesheet" href="<?= $basePath ?>assets/ui-enhancements.css?v=38.0">
    <?php if ($currentPage === 'feed.php'): ?><link rel="stylesheet" href="<?= $basePath ?>assets/feed.css?v=39.1"><?php endif; ?>
</head>
<body class="as-app-shell">

<div class="as-workspace-shell">
  <aside class="offcanvas-lg offcanvas-start as-sidebar" tabindex="-1" id="asSidebar" aria-labelledby="asSidebarLabel">
    <div class="offcanvas-header as-sidebar-mobile-header">
      <a class="as-sidebar-brand" id="asSidebarLabel" href="<?= $basePath ?>feed.php"><span class="brand-badge"><img src="<?= $basePath ?>assets/logo-mark.svg?v=1" alt="" width="20" height="20"></span><span>ArgentSphere</span></a>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#asSidebar" aria-label="Close"></button>
    </div>
    <div class="as-sidebar-inner">
      <a class="as-sidebar-brand d-none d-lg-flex" href="<?= $basePath ?>feed.php"><span class="brand-badge"><img src="<?= $basePath ?>assets/logo-mark.svg?v=1" alt="" width="20" height="20"></span><span>ArgentSphere</span></a>

      <div class="as-sidebar-account">
        <?php if ($headerProfilePicture !== ''): ?>
          <img src="<?= $basePath ?>profile_picture.php?id=<?= (int)current_user_id() ?>&v=<?= rawurlencode($headerProfilePicture) ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
          <span class="as-sidebar-account-fallback d-none"><i class="bi bi-person-fill"></i></span>
        <?php else: ?>
          <span class="as-sidebar-account-fallback"><i class="bi bi-person-fill"></i></span>
        <?php endif; ?>
        <div class="min-w-0"><strong><?= htmlspecialchars(current_full_name()) ?></strong><small><?= htmlspecialchars(is_staff() ? (string)current_branch() : (is_department() ? (string)current_department() : 'MIS Administrator')) ?></small></div>
      </div>

      <nav class="as-sidebar-nav" aria-label="Main navigation">
        <div class="as-sidebar-label">Overview</div>
        <a class="as-nav-direct <?= $navActive['feed'] ? 'active' : '' ?>" href="<?= $basePath ?>feed.php"><span><i class="bi bi-house-heart-fill"></i> Home</span></a>
        <a class="as-nav-direct <?= $navActive['home'] ? 'active' : '' ?>" href="<?= $basePath ?>home.php"><span><i class="bi bi-grid-1x2-fill"></i> Main Dashboard</span></a>

        <?php if ($showAnyWorkspace || $showQuickCreate || auth_can('universal_search') || auth_can('records_center')): ?>
          <div class="as-sidebar-label mt-3">Ticketing</div>
        <?php endif; ?>

        <?php if ($showQuickCreate): ?>
        <details class="as-nav-group" <?= $quickCreateActive ? 'open' : '' ?>>
          <summary class="<?= $quickCreateActive ? 'active' : '' ?>"><span><i class="bi bi-plus-square"></i> Quick Ticket Actions</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <?php if (auth_can('delivery_create')): ?><a class="<?= $navActive['delivery_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_ticket.php"><i class="bi bi-truck"></i><span>New Delivery Ticket</span></a><?php endif; ?>
            <?php if (auth_can('request_create')): ?><a class="<?= $navActive['request_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_request_ticket.php"><i class="bi bi-inbox"></i><span>New Request Ticket</span></a><?php endif; ?>
            <?php if (auth_can('service_create')): ?><a class="<?= $navActive['service_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_service_ticket.php"><i class="bi bi-tools"></i><span>New Service Ticket</span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if ($showDeliveryWorkspace): ?>
        <details class="as-nav-group" <?= $deliveryWorkspaceActive ? 'open' : '' ?>>
          <summary class="<?= $deliveryWorkspaceActive ? 'active' : '' ?>"><span><i class="bi bi-truck"></i> Delivery Tickets</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu">
            <?php if (auth_can('delivery_dashboard')): ?><a class="<?= $navActive['delivery_dashboard'] ? 'active' : '' ?>" href="<?= $basePath ?>dashboard.php"><span class="as-module-dot delivery"></span><span><strong>Delivery Dashboard</strong><small>Dispatch and receiving overview</small></span></a><?php endif; ?>
            <?php if (auth_can('delivery_create')): ?><a class="<?= $navActive['delivery_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_ticket.php"><span class="as-module-icon delivery"><i class="bi bi-plus-circle"></i></span><span><strong>Create Delivery</strong><small>Start a new delivery ticket</small></span></a><?php endif; ?>
            <?php if (auth_can('delivery_tickets')): ?><a class="<?= $navActive['delivery_tickets'] && $currentVisibility !== 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>view_tickets.php"><span class="as-module-icon delivery"><i class="bi bi-card-list"></i></span><span><strong>Active Deliveries</strong><small>Track current delivery records</small></span></a><?php endif; ?>
            <?php if (auth_can('delivery_archive')): ?><a class="<?= $currentPage === 'view_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>view_tickets.php?visibility=archived"><span class="as-module-icon delivery"><i class="bi bi-archive"></i></span><span><strong>Delivery Archive</strong><small>Closed and archived deliveries</small></span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if ($showRequestWorkspace): ?>
        <details class="as-nav-group" <?= $requestWorkspaceActive ? 'open' : '' ?>>
          <summary class="<?= $requestWorkspaceActive ? 'active' : '' ?>"><span><i class="bi bi-inbox"></i> Request Tickets</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu">
            <?php if (auth_can('request_dashboard')): ?><a class="<?= $navActive['request_dashboard'] ? 'active' : '' ?>" href="<?= $basePath ?>request_dashboard.php"><span class="as-module-dot request"></span><span><strong>Request Dashboard</strong><small>Requests, approvals, and workload</small></span></a><?php endif; ?>
            <?php if (auth_can('request_create')): ?><a class="<?= $navActive['request_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_request_ticket.php"><span class="as-module-icon request"><i class="bi bi-plus-circle"></i></span><span><strong>Create Request</strong><small>Send a new department request</small></span></a><?php endif; ?>
            <?php if (auth_can('request_tickets')): ?><a class="<?= ($navActive['request_tickets'] || ($navActive['work_details'] && $workDetailModule === 'request')) && $currentVisibility !== 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>request_tickets.php"><span class="as-module-icon request"><i class="bi bi-card-list"></i></span><span><strong>Active Requests</strong><small>Track open request tickets</small></span></a><?php endif; ?>
            <?php if (auth_can('request_archive')): ?><a class="<?= $currentPage === 'request_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>request_tickets.php?visibility=archived"><span class="as-module-icon request"><i class="bi bi-archive"></i></span><span><strong>Request Archive</strong><small>Closed and archived requests</small></span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if ($showServiceWorkspace): ?>
        <details class="as-nav-group" <?= $serviceWorkspaceActive ? 'open' : '' ?>>
          <summary class="<?= $serviceWorkspaceActive ? 'active' : '' ?>"><span><i class="bi bi-tools"></i> Service Tickets</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu">
            <?php if (auth_can('service_dashboard')): ?><a class="<?= $navActive['service_dashboard'] ? 'active' : '' ?>" href="<?= $basePath ?>service_dashboard.php"><span class="as-module-dot service"></span><span><strong>Service Dashboard</strong><small>Services and scheduled work</small></span></a><?php endif; ?>
            <?php if (auth_can('service_create')): ?><a class="<?= $navActive['service_new'] ? 'active' : '' ?>" href="<?= $basePath ?>create_service_ticket.php"><span class="as-module-icon service"><i class="bi bi-plus-circle"></i></span><span><strong>Create Service Ticket</strong><small>Request a department service</small></span></a><?php endif; ?>
            <?php if (auth_can('service_tickets')): ?><a class="<?= ($navActive['service_tickets'] || ($navActive['work_details'] && $workDetailModule === 'service')) && $currentVisibility !== 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>service_tickets.php"><span class="as-module-icon service"><i class="bi bi-card-list"></i></span><span><strong>Active Services</strong><small>Track open service tickets</small></span></a><?php endif; ?>
            <?php if (auth_can('service_archive')): ?><a class="<?= $currentPage === 'service_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>service_tickets.php?visibility=archived"><span class="as-module-icon service"><i class="bi bi-archive"></i></span><span><strong>Service Archive</strong><small>Closed and archived services</small></span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can('universal_search') || auth_can('records_center')): ?>
        <details class="as-nav-group" <?= $ticketViewsActive ? 'open' : '' ?>>
          <summary class="<?= $ticketViewsActive ? 'active' : '' ?>"><span><i class="bi bi-ticket-detailed"></i> Ticket Views</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <?php if (auth_can('universal_search')): ?>
              <a class="<?= $currentPage === 'unified_search.php' && $currentSearchState === 'open' ? 'active' : '' ?>" href="<?= $basePath ?>unified_search.php?state=open"><i class="bi bi-hourglass-split"></i><span>All Open Tickets</span></a>
              <a class="<?= $currentPage === 'unified_search.php' && $currentSearchState === 'completed' ? 'active' : '' ?>" href="<?= $basePath ?>unified_search.php?state=completed"><i class="bi bi-check2-circle"></i><span>Completed Tickets</span></a>
              <a class="<?= $currentPage === 'unified_search.php' && $currentSearchState === 'all' ? 'active' : '' ?>" href="<?= $basePath ?>unified_search.php"><i class="bi bi-search"></i><span>Search All Tickets</span></a>
            <?php endif; ?>
            <?php if (auth_can('records_center')): ?><a class="<?= $navActive['records_center'] ? 'active' : '' ?>" href="<?= $basePath ?>records_center.php"><i class="bi bi-collection"></i><span>Ticket Records Center</span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if ($showOperationsCenter || auth_can('workspace_tools') || auth_can('sla') || auth_can_notifications()): ?>
          <div class="as-sidebar-label mt-3">Operations</div>
        <?php endif; ?>

        <?php if (auth_can('operations_action') || auth_can('operations_hub')): ?>
        <details class="as-nav-group" <?= $operationsCommandActive ? 'open' : '' ?>>
          <summary class="<?= $operationsCommandActive ? 'active' : '' ?>"><span><i class="bi bi-command"></i> Operations Command</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <?php if (auth_can('operations_action')): ?><a class="<?= $navActive['action_center'] ? 'active' : '' ?>" href="<?= $basePath ?>action_center.php"><i class="bi bi-lightning-charge"></i><span>Action Center</span><?php if ($actionDueCount > 0): ?><span class="badge bg-danger ms-auto"><?= $actionDueCount > 99 ? '99+' : $actionDueCount ?></span><?php endif; ?></a><?php endif; ?>
            <?php if (auth_can('operations_hub')): ?><a class="<?= $navActive['hub_operations'] ? 'active' : '' ?>" href="<?= $basePath ?>hub_operations.php"><i class="bi bi-building"></i><span>Branch Hub Operations</span><?php if ($hubOperationsCount > 0): ?><span class="badge bg-primary ms-auto"><?= $hubOperationsCount > 99 ? '99+' : $hubOperationsCount ?></span><?php endif; ?></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can('workspace_tools')): ?>
        <details class="as-nav-group" <?= $operationsPlanningActive ? 'open' : '' ?>>
          <summary class="<?= $operationsPlanningActive ? 'active' : '' ?>"><span><i class="bi bi-kanban"></i> Work Planning</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <a class="<?= $navActive['my_work'] ? 'active' : '' ?>" href="<?= $basePath ?>my_work.php"><i class="bi bi-person-workspace"></i><span>My Work Queue</span></a>
            <?php if (auth_can('request_create') || auth_can('service_create')): ?><a class="<?= $navActive['recurring_tickets'] ? 'active' : '' ?>" href="<?= $basePath ?>recurring_tickets.php"><i class="bi bi-arrow-repeat"></i><span>Recurring Ticket Plans</span></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can('sla') || auth_can('reports_analytics') || auth_can_notifications()): ?>
        <details class="as-nav-group" <?= $operationsMonitoringActive ? 'open' : '' ?>>
          <summary class="<?= $operationsMonitoringActive ? 'active' : '' ?>"><span><i class="bi bi-activity"></i> Monitoring &amp; Insights</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <?php if (auth_can('sla')): ?><a class="<?= $navActive['sla_dashboard'] ? 'active' : '' ?>" href="<?= $basePath ?>sla_dashboard.php"><i class="bi bi-stopwatch"></i><span>SLA &amp; Performance</span><?php if ($slaBreachCount > 0): ?><span class="badge bg-danger ms-auto"><?= $slaBreachCount > 99 ? '99+' : $slaBreachCount ?></span><?php endif; ?></a><?php endif; ?>
            <?php if (auth_can('reports_analytics')): ?><a class="<?= $navActive['reports_analytics'] ? 'active' : '' ?>" href="<?= $basePath ?>reports_analytics.php"><i class="bi bi-bar-chart-line"></i><span>Reports &amp; Analytics</span></a><?php endif; ?>
            <?php if (auth_can_notifications()): ?><a class="<?= $navActive['notifications'] ? 'active' : '' ?>" href="<?= $basePath ?>notifications.php"><i class="bi bi-bell"></i><span>Notification Center</span><?php if ($notificationCount > 0): ?><span class="badge bg-danger ms-auto"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></span><?php endif; ?></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can_chat() || auth_can('workspace_tools')): ?>
          <div class="as-sidebar-label mt-3">Collaboration</div>
        <?php endif; ?>

        <?php if (auth_can_chat()): ?>
        <details class="as-nav-group" <?= $collaborationCommunicationActive ? 'open' : '' ?>>
          <summary class="<?= $collaborationCommunicationActive ? 'active' : '' ?>"><span><i class="bi bi-chat-dots"></i> Communication Hub</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <a class="<?= $currentPage === 'chat.php' && $currentChatChannel === '' && $currentChatView === 'active' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php"><i class="bi bi-chat-left-text"></i><span>Direct &amp; Group Chats</span><span id="headerChatUnread" class="badge bg-danger <?= $chatUnreadCount > 0 ? '' : 'd-none' ?>"><?= $chatUnreadCount > 99 ? '99+' : $chatUnreadCount ?></span></a>
            <a class="<?= $currentPage === 'chat.php' && $currentChatChannel === 'public' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php?channel=public"><i class="bi bi-megaphone"></i><span>Public Team Channel</span><?php if ((int)$systemChannelCounts['public'] > 0): ?><span class="badge bg-danger ms-auto"><?= (int)$systemChannelCounts['public'] > 99 ? '99+' : (int)$systemChannelCounts['public'] ?></span><?php endif; ?></a>
            <a class="<?= $currentPage === 'chat.php' && $currentChatChannel === 'announcements' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php?channel=announcements"><i class="bi bi-broadcast-pin"></i><span>Announcements</span><?php if ((int)$systemChannelCounts['announcements'] > 0): ?><span class="badge bg-danger ms-auto"><?= (int)$systemChannelCounts['announcements'] > 99 ? '99+' : (int)$systemChannelCounts['announcements'] ?></span><?php endif; ?></a>
          </div>
        </details>

        <details class="as-nav-group" <?= $collaborationManagementActive ? 'open' : '' ?>>
          <summary class="<?= $collaborationManagementActive ? 'active' : '' ?>"><span><i class="bi bi-chat-square-dots"></i> Conversation Management</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <a class="<?= $currentPage === 'chat.php' && $currentChatView === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php?view=archived"><i class="bi bi-archive"></i><span>Archived Conversations</span></a>
            <a class="<?= $currentPage === 'chat.php' && $currentChatView === 'restricted' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php?view=restricted"><i class="bi bi-eye-slash"></i><span>Restricted Conversations</span></a>
            <a class="<?= $currentPage === 'chat.php' && $currentChatView === 'blocked' ? 'active' : '' ?>" href="<?= $basePath ?>chat.php?view=blocked"><i class="bi bi-slash-circle"></i><span>Blocked Conversations</span></a>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can('workspace_tools')): ?>
          <a class="as-nav-direct <?= $navActive['directory'] ? 'active' : '' ?>" href="<?= $basePath ?>directory.php"><span><i class="bi bi-person-rolodex"></i> Team Directory</span></a>
        <?php endif; ?>

        <?php if ($showRecords || auth_can('workspace_tools')): ?>
          <div class="as-sidebar-label mt-3">Records &amp; Support</div>
        <?php endif; ?>

        <?php if ($showRecords): ?>
        <details class="as-nav-group" <?= $recordGroupActive ? 'open' : '' ?>>
          <summary class="<?= $recordGroupActive ? 'active' : '' ?>"><span><i class="bi bi-archive"></i> Records Center</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <?php if (auth_can('records_center')): ?><a class="<?= $navActive['records_center'] ? 'active' : '' ?>" href="<?= $basePath ?>records_center.php"><i class="bi bi-collection"></i><span>All Closed Records</span></a><?php endif; ?>
            <?php if (auth_can('records_archives')): ?>
              <a class="<?= $currentPage === 'view_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>view_tickets.php?visibility=archived"><i class="bi bi-truck"></i><span>Archived Deliveries</span></a>
              <a class="<?= $currentPage === 'request_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>request_tickets.php?visibility=archived"><i class="bi bi-inbox"></i><span>Archived Requests</span></a>
              <a class="<?= $currentPage === 'service_tickets.php' && $currentVisibility === 'archived' ? 'active' : '' ?>" href="<?= $basePath ?>service_tickets.php?visibility=archived"><i class="bi bi-tools"></i><span>Archived Services</span></a>
            <?php endif; ?>
            <?php if (is_admin()): ?><a class="<?= $navActive['records'] ? 'active' : '' ?>" href="<?= $basePath ?>archive_requests.php"><i class="bi bi-shield-check"></i><span>Archive Reviews</span><?php if ($archiveRequestCount > 0): ?><span class="badge bg-danger ms-auto"><?= $archiveRequestCount > 99 ? '99+' : $archiveRequestCount ?></span><?php endif; ?></a><?php endif; ?>
          </div>
        </details>
        <?php endif; ?>

        <?php if (auth_can('workspace_tools')): ?>
        <details class="as-nav-group" <?= $supportAccountActive ? 'open' : '' ?>>
          <summary class="<?= $supportAccountActive ? 'active' : '' ?>"><span><i class="bi bi-life-preserver"></i> Support &amp; Account</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
          <div class="as-nav-submenu compact">
            <a class="<?= $navActive['help_center'] ? 'active' : '' ?>" href="<?= $basePath ?>help_center.php"><i class="bi bi-question-circle"></i><span>Help &amp; User Guide</span></a>
            <?php if (is_staff() && auth_can('delivery_create')): ?><a class="<?= $navActive['ticket_options'] ? 'active' : '' ?>" href="<?= $basePath ?>manage_ticket_options.php?type=staff_member"><i class="bi bi-person-lines-fill"></i><span>Branch Employee Names</span></a><?php endif; ?>
            <a class="<?= $navActive['profile_overview'] ? 'active' : '' ?>" href="<?= $basePath ?>profile.php"><i class="bi bi-person-badge"></i><span>My Account Center</span></a>
            <a class="<?= $navActive['edit_profile'] ? 'active' : '' ?>" href="<?= $basePath ?>edit_profile.php"><i class="bi bi-pencil-square"></i><span>Edit My Profile</span></a>
            <a class="<?= $navActive['change_password'] ? 'active' : '' ?>" href="<?= $basePath ?>change_password.php"><i class="bi bi-key"></i><span>Change Password</span></a>
          </div>
        </details>
        <?php endif; ?>

        <?php if (is_admin()): ?>
          <div class="as-sidebar-label mt-3">Administration</div>
          <details class="as-nav-group" <?= $adminPeopleActive ? 'open' : '' ?>>
            <summary class="<?= $adminPeopleActive ? 'active' : '' ?>"><span><i class="bi bi-people"></i> Users &amp; Access</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
            <div class="as-nav-submenu compact">
              <a class="<?= $navActive['manage_users'] ? 'active' : '' ?>" href="<?= $basePath ?>manage_users.php"><i class="bi bi-people-fill"></i><span>Manage Users</span></a>
              <a class="<?= $navActive['recovery_requests'] ? 'active' : '' ?>" href="<?= $basePath ?>recovery_requests.php"><i class="bi bi-life-preserver"></i><span>Recovery Requests</span></a>
            </div>
          </details>
          <details class="as-nav-group" <?= $adminConfigActive ? 'open' : '' ?>>
            <summary class="<?= $adminConfigActive ? 'active' : '' ?>"><span><i class="bi bi-sliders"></i> System Configuration</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
            <div class="as-nav-submenu compact">
              <a class="<?= $navActive['branch_locations'] ? 'active' : '' ?>" href="<?= $basePath ?>manage_branch_locations.php"><i class="bi bi-geo-alt"></i><span>Branches &amp; Hubs</span></a>
              <a class="<?= $navActive['ticket_options'] ? 'active' : '' ?>" href="<?= $basePath ?>manage_ticket_options.php"><i class="bi bi-ui-checks-grid"></i><span>Ticket Options</span></a>
              <a class="<?= $navActive['sla_settings'] ? 'active' : '' ?>" href="<?= $basePath ?>sla_settings.php"><i class="bi bi-stopwatch"></i><span>SLA Settings</span></a>
              <a class="<?= $navActive['email_queue'] ? 'active' : '' ?>" href="<?= $basePath ?>email_notification_queue.php"><i class="bi bi-envelope-check"></i><span>Email Queue</span></a>
            </div>
          </details>
          <details class="as-nav-group" <?= $adminSecurityActive ? 'open' : '' ?>>
            <summary class="<?= $adminSecurityActive ? 'active' : '' ?>"><span><i class="bi bi-shield-lock"></i> Security &amp; Diagnostics</span><i class="bi bi-chevron-down as-nav-chevron"></i></summary>
            <div class="as-nav-submenu compact">
              <a class="<?= $navActive['mis_recovery_settings'] ? 'active' : '' ?>" href="<?= $basePath ?>mis_recovery_settings.php"><i class="bi bi-shield-lock"></i><span>MIS Recovery Security</span></a>
              <a class="<?= $navActive['activity_log'] ? 'active' : '' ?>" href="<?= $basePath ?>activity_log.php"><i class="bi bi-clock-history"></i><span>Activity Log</span></a>
              <a class="<?= $navActive['system_debugger'] ? 'active' : '' ?>" href="<?= $basePath ?>system_debugger.php"><i class="bi bi-bug"></i><span>System Debugger</span></a>
            </div>
          </details>
        <?php endif; ?>
      </nav>

      <div class="as-sidebar-footer"><a href="<?= $basePath ?>profile.php"><i class="bi bi-person-badge"></i> My Profile</a><a class="text-danger" href="<?= $basePath ?>logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></div>
    </div>
  </aside>

  <div class="as-main-column">
    <header class="as-topbar">
      <div class="d-flex align-items-center gap-2 min-w-0">
        <button class="btn as-sidebar-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#asSidebar" aria-controls="asSidebar" aria-label="Open navigation"><i class="bi bi-list"></i></button>
        <button class="btn as-sidebar-toggle d-none d-lg-grid" type="button" id="asDesktopSidebarToggle" aria-controls="asSidebar" aria-expanded="true" aria-label="Hide navigation" title="Hide or show navigation"><i class="bi bi-list"></i></button>
        <?php if ($currentPage !== 'home.php'): ?>
          <a href="<?= $basePath ?>home.php" class="as-back-btn" title="Back to Main Dashboard">
            <i class="bi bi-arrow-left"></i><span class="d-none d-sm-inline">Back to Main Dashboard</span>
          </a>
        <?php endif; ?>
        <div class="as-topbar-title"><strong><?= htmlspecialchars($pageTitle ?? 'ArgentSphere') ?></strong><small>ArgentSphere Workspace</small></div>
      </div>
      <div class="d-flex align-items-center gap-2 as-topbar-actions">
        <?php if ($showQuickCreate): ?>
        <div class="dropdown d-none d-lg-block">
          <button class="btn as-topbar-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Quick create" title="Quick Create"><i class="bi bi-plus-lg"></i></button>
          <ul class="dropdown-menu dropdown-menu-end shadow as-quick-create-menu">
            <li><h6 class="dropdown-header">Quick Create</h6></li>
            <?php if (auth_can('delivery_create')): ?><li><a class="dropdown-item" href="<?= $basePath ?>create_ticket.php"><i class="bi bi-truck me-2"></i>New Delivery Ticket</a></li><?php endif; ?>
            <?php if (auth_can('request_create')): ?><li><a class="dropdown-item" href="<?= $basePath ?>create_request_ticket.php"><i class="bi bi-inbox me-2"></i>New Request Ticket</a></li><?php endif; ?>
            <?php if (auth_can('service_create')): ?><li><a class="dropdown-item" href="<?= $basePath ?>create_service_ticket.php"><i class="bi bi-tools me-2"></i>New Service Ticket</a></li><?php endif; ?>
          </ul>
        </div>
        <?php endif; ?>
<?php if (auth_can('universal_search')): ?>
        <form class="as-global-search d-none d-md-flex" method="GET" action="<?= $basePath ?>unified_search.php" role="search">
          <i class="bi bi-search"></i>
          <input type="search" name="q" value="<?= $currentPage === 'unified_search.php' ? htmlspecialchars((string)($_GET['q'] ?? '')) : '' ?>" placeholder="Search all tickets" aria-label="Search all ticket types">
        </form>
        <a class="btn as-topbar-icon d-md-none" href="<?= $basePath ?>unified_search.php" aria-label="Search all tickets"><i class="bi bi-search"></i></a>
        <?php endif; ?>
        <?php if (auth_can('sla')): ?><a class="btn as-topbar-icon position-relative" href="<?= $basePath ?>sla_dashboard.php?state=breached" aria-label="SLA breaches" title="SLA & Performance"><i class="bi bi-stopwatch"></i><?php if ($slaBreachCount > 0): ?><span class="badge bg-danger notification-count"><?= $slaBreachCount > 99 ? '99+' : $slaBreachCount ?></span><?php endif; ?></a><?php endif; ?>
        <?php if ($showHeaderNotificationBell): ?>
        <div class="dropdown">
          <button class="btn as-topbar-icon notification-bell" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span id="headerNotificationUnread" class="badge bg-danger notification-count <?= $headerNotificationCount > 0 ? '' : 'd-none' ?>"><?= $headerNotificationCount > 99 ? '99+' : $headerNotificationCount ?></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end notification-menu p-0 shadow">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
              <strong class="small"><?= auth_can_notifications() ? 'Notifications' : 'System Alerts' ?></strong>
              <?php if (auth_can_notifications()): ?><a class="small text-decoration-none" href="<?= $basePath ?>notifications.php">View all</a><?php endif; ?>
            </div>
            <?php if (empty($headerRecentNotifications)): ?>
              <div class="px-3 py-4 text-center text-muted small">No notifications yet.</div>
            <?php else: foreach ($headerRecentNotifications as $notice): ?>
              <?php
                $noticeType = (string)($notice['type'] ?? '');
                $noticeIcon = $noticeType === 'chat_announcement'
                    ? 'bi-megaphone-fill text-warning'
                    : ($noticeType === 'public_chat'
                        ? 'bi-people-fill text-primary'
                        : (strpos($noticeType, 'account_') === 0 ? 'bi-shield-lock text-danger' : 'bi-info-circle text-primary'));
              ?>
              <a class="dropdown-item text-wrap py-3 border-bottom <?= (int)($notice['is_read'] ?? 0) === 0 ? 'notification-item-unread' : '' ?>" href="<?= $basePath ?>open_notification.php?id=<?= (int)$notice['id'] ?>">
                <div class="d-flex gap-2"><i class="bi <?= $noticeIcon ?> mt-1"></i><div><div class="small"><?= htmlspecialchars((string)$notice['message']) ?></div><div class="text-muted" style="font-size:.72rem"><?= date('M d, Y g:i A', strtotime((string)$notice['created_at'])) ?></div></div></div>
              </a>
            <?php endforeach; endif; ?>
          </div>
        </div>
        <?php endif; ?>
        <div class="dropdown">
          <button class="btn as-topbar-profile dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php if ($headerProfilePicture !== ''): ?><img src="<?= $basePath ?>profile_picture.php?id=<?= (int)current_user_id() ?>&v=<?= rawurlencode($headerProfilePicture) ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');"><i class="bi bi-person-circle d-none"></i><?php else: ?><i class="bi bi-person-circle"></i><?php endif; ?>
            <span class="d-none d-md-flex"><strong><?= htmlspecialchars(current_full_name()) ?></strong><small><?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?></small></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow"><li><a class="dropdown-item" href="<?= $basePath ?>profile.php"><i class="bi bi-person-badge me-2"></i>User Details</a></li><li><a class="dropdown-item" href="<?= $basePath ?>edit_profile.php"><i class="bi bi-pencil-square me-2"></i>Edit Profile</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="<?= $basePath ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li></ul>
        </div>
      </div>
    </header>

    <main class="as-main-content">
      <div class="container-fluid app-content page-shell">

<?php if (isset($_GET["error"]) && $_GET["error"] === "access_denied"): ?>
  <div class="alert alert-danger py-2 px-3 mb-3 small">
    <i class="bi bi-exclamation-triangle"></i> <strong>Access Denied:</strong> You do not have permission to view that page.
  </div>
<?php endif; ?>
<?php if (isset($_GET["error"]) && $_GET["error"] === "view_only"): ?>
  <div class="alert alert-warning py-2 px-3 mb-3 small">
    <i class="bi bi-eye"></i> <strong>View-Only Access:</strong> This account may review tickets, reports, notifications, and Chat but cannot create or change ticket records.
  </div>
<?php endif; ?>

<?php if (auth_has_global_scope()): ?>
  <div class="alert alert-primary access-banner py-2 px-3 mb-3 small">
    <i class="bi bi-globe2"></i> <strong>Global View:</strong>
    This Limited Access account can review data across <strong>all branches and departments</strong>. Ticket changes and Chat posting remain disabled.
  </div>
<?php elseif (is_staff()): ?>
  <div class="alert alert-info access-banner py-2 px-3 mb-3 small">
    <i class="bi bi-building"></i> <strong>Branch Access:</strong>
    You're viewing data for <strong><?= htmlspecialchars(current_branch()) ?></strong> only. Access level: <strong><?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?></strong>.
  </div>
<?php elseif (is_department()): ?>
  <div class="alert access-banner-dept py-2 px-3 mb-3 small">
    <i class="bi bi-building"></i> <strong>Department Access:</strong>
    <?php if (strcasecmp((string)current_department(), "Admin") === 0): ?>
      You're viewing the <strong>Admin Receiving queue</strong> for all incoming Branch &rarr; Head Office deliveries. Access level: <strong><?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?></strong>.
    <?php else: ?>
      You're viewing data for the <strong><?= htmlspecialchars(current_department()) ?></strong> department only. Access level: <strong><?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?></strong>.
    <?php endif; ?>
  </div>
<?php endif; ?>


<div id="systemChannelAttention" class="alert system-channel-attention py-3 px-3 mb-3 <?= $systemChannelTotal > 0 ? '' : 'd-none' ?>" role="alert">
  <div class="attention-copy">
    <div class="fw-bold"><i class="bi bi-exclamation-circle-fill text-warning me-1"></i> System messages need your attention</div>
    <div class="small text-muted">New Public Chat messages and Announcements remain visible here until opened.</div>
  </div>
  <div class="attention-actions">
    <a id="systemPublicAlertLink" class="btn btn-outline-primary btn-sm system-channel-alert-link <?= (int)$systemChannelCounts['public'] > 0 ? '' : 'd-none' ?>" href="<?= $basePath ?><?= $systemLatestByChannel['public'] ? 'open_notification.php?id=' . (int)$systemLatestByChannel['public']['id'] : 'chat.php?channel=public' ?>">
      <i class="bi bi-people-fill"></i> Public Chat <span id="systemPublicAlertCount" class="badge bg-danger"><?= (int)$systemChannelCounts['public'] > 99 ? '99+' : (int)$systemChannelCounts['public'] ?></span>
    </a>
    <a id="systemAnnouncementAlertLink" class="btn btn-warning btn-sm system-channel-alert-link <?= (int)$systemChannelCounts['announcements'] > 0 ? '' : 'd-none' ?>" href="<?= $basePath ?><?= $systemLatestByChannel['announcements'] ? 'open_notification.php?id=' . (int)$systemLatestByChannel['announcements']['id'] : 'chat.php?channel=announcements' ?>">
      <i class="bi bi-megaphone-fill"></i> Announcements <span id="systemAnnouncementAlertCount" class="badge bg-dark"><?= (int)$systemChannelCounts['announcements'] > 99 ? '99+' : (int)$systemChannelCounts['announcements'] ?></span>
    </a>
  </div>
</div>

<div id="argentSystemToastContainer" aria-live="polite" aria-atomic="true"></div>
<script>
window.argentInitialSystemNotices = <?= json_encode(array_map(static function (array $notice): array {
    return [
        'id' => (int)$notice['id'],
        'type' => (string)$notice['type'],
        'channel' => (string)$notice['channel'],
        'message' => (string)$notice['message'],
        'created_label' => date('M d, Y g:i A', strtotime((string)$notice['created_at'])),
        'url' => 'open_notification.php?id=' . (int)$notice['id'],
    ];
}, $systemChannelNotices), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
window.argentBasePath = <?= json_encode($basePath, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
</script>
