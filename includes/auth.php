<?php
require_once __DIR__ . '/runtime_guard.php';
/* =====================================================================
   FILE: includes/auth.php
   PURPOSE: Session, access-control, and account-session security helpers.

   ROLES:
     admin      — MIS administrator, system-wide access
     department — Head Office department account
     staff      — Branch account

   ACCESS LEVELS:
     full              — MIS Administrator only; complete system control
     limited           — global read access across every branch and department
     branch_access     — operational access limited to the assigned branch
     department_access — operational access limited to the assigned department
     large             — ticket operations, comments, Chat, and notifications
     medium            — ticket operations, comments, and Chat through direct links
     small             — basic ticket creation and updating only
     view_only         — existing scoped read-only behavior retained
===================================================================== */

if (session_status() === PHP_SESSION_NONE) {
    // Auto-hardened: lock the session cookie down before it's issued.
    // - httponly: JavaScript can never read the session cookie (mitigates
    //   cookie theft via XSS).
    // - samesite=Strict: the cookie is never sent on cross-site navigation
    //   or POSTs, adding a second layer of CSRF defense.
    // - secure: only sent over HTTPS, auto-detected so this stays safe
    //   to run on plain-HTTP localhost during development too.
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

require_once __DIR__ . '/ticket_option_helper.php';

function auth_base_path(): string {
    $script = str_replace('\\', '/', (string)($_SERVER['PHP_SELF'] ?? ''));
    return preg_match('~/(branches|departments)/[^/]+$~i', $script) ? '../' : '';
}

function auth_current_script(): string {
    return basename((string)($_SERVER['PHP_SELF'] ?? ''));
}

function auth_user_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    if (array_key_exists($column, $cache)) {
        return $cache[$column];
    }

    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM users LIKE '{$escaped}'");
    $cache[$column] = $result && $result->num_rows > 0;
    return $cache[$column];
}

function auth_access_schema_is_legacy(mysqli $conn): bool {
    static $cache = [];
    $key = spl_object_id($conn);
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'access_level'");
    if (!$result || !$result->num_rows) {
        $cache[$key] = true;
        return true;
    }

    $column = $result->fetch_assoc();
    $type = strtolower((string)($column['Type'] ?? ''));
    // V16 used VARCHAR(20). V29 expands this to VARCHAR(30) before the
    // new Limited/Branch/Department/Large/Medium/Small matrix is assigned.
    $cache[$key] = preg_match('/varchar\((\d+)\)/', $type, $m)
        ? ((int)$m[1] < 30)
        : !str_contains($type, 'branch_access');
    return $cache[$key];
}

function auth_effective_access_level(mysqli $conn, ?string $level, ?string $role): string {
    $role = strtolower(trim((string)$role));
    $raw = strtolower(trim((string)$level));

    // Prevent a legacy V16 "limited" account from temporarily receiving
    // the new global Limited Access before the V29 migration is run.
    if ($role !== 'admin' && auth_access_schema_is_legacy($conn)
        && in_array($raw, ['', 'limited', 'full'], true)) {
        return $role === 'staff' ? 'branch_access' : 'department_access';
    }

    return auth_normalize_access_level($raw, $role);
}

function auth_access_levels(): array {
    return [
        'full',
        'limited',
        'branch_access',
        'department_access',
        'large',
        'medium',
        'small',
        'view_only',
    ];
}

function auth_normalize_access_level(?string $level, ?string $role = null): string {
    $role = strtolower(trim((string)$role));
    if ($role === 'admin') {
        return 'full';
    }

    $level = strtolower(trim((string)$level));
    $aliases = [
        'branch' => 'branch_access',
        'department' => 'department_access',
        'large_access' => 'large',
        'medium_access' => 'medium',
        'small_access' => 'small',
        'view-only' => 'view_only',
        'view only' => 'view_only',
    ];
    $level = $aliases[$level] ?? $level;

    // Compatibility for older installations before V29. Historical branch
    // and department "full" records are converted to their scoped access.
    if ($level === 'full') {
        return $role === 'staff' ? 'branch_access' : 'department_access';
    }
    if (!in_array($level, auth_access_levels(), true)) {
        return $role === 'staff' ? 'branch_access' : 'department_access';
    }
    if ($role === 'staff' && $level === 'department_access') {
        return 'branch_access';
    }
    if ($role === 'department' && $level === 'branch_access') {
        return 'department_access';
    }
    return $level;
}

function auth_access_level_label(string $level, ?string $role = null): string {
    $normalized = auth_normalize_access_level($level, $role);
    $labels = [
        'full' => 'Full Access',
        'limited' => 'Limited Access',
        'branch_access' => 'Branch Access',
        'department_access' => 'Department Access',
        'large' => 'Large Access',
        'medium' => 'Medium Access',
        'small' => 'Small Access',
        'view_only' => 'View-Only Access',
    ];
    return $labels[$normalized] ?? 'Branch Access';
}

function auth_capabilities(?string $level = null, ?string $role = null): array {
    $role = $role ?? (string)current_role();
    $level = auth_normalize_access_level($level ?? current_access_level(), $role);

    $base = [
        'global_scope' => false,
        'ticket_modify' => false,
        'ticket_comment' => false,
        'chat' => false,
        'chat_send' => false,
        'notifications' => false,
        'workspace_navigation' => false,
        'delivery_dashboard' => false,
        'delivery_create' => false,
        'delivery_tickets' => false,
        'delivery_archive' => false,
        'request_dashboard' => false,
        'request_create' => false,
        'request_tickets' => false,
        'request_archive' => false,
        'service_dashboard' => false,
        'service_create' => false,
        'service_tickets' => false,
        'service_archive' => false,
        'operations_action' => false,
        'operations_hub' => false,
        'reports_analytics' => false,
        'workspace_tools' => false,
        'records_center' => false,
        'universal_search' => false,
        'records_archives' => false,
        'sla' => false,
        'archive_request' => false,
    ];

    $allRead = [
        'delivery_dashboard','delivery_tickets','delivery_archive',
        'request_dashboard','request_tickets','request_archive',
        'service_dashboard','service_tickets','service_archive',
        'operations_action','operations_hub','reports_analytics',
        'workspace_navigation','workspace_tools','records_center','universal_search','records_archives',
        'chat','notifications','sla',
    ];

    if ($level === 'full') {
        foreach (array_keys($base) as $key) $base[$key] = true;
        return $base;
    }

    if ($level === 'limited') {
        foreach ($allRead as $key) $base[$key] = true;
        $base['global_scope'] = true;
        return $base;
    }

    if ($level === 'view_only') {
        foreach ($allRead as $key) $base[$key] = true;
        // Preserve the pre-V29 View-Only Chat behavior exactly as requested.
        $base['chat_send'] = true;
        return $base;
    }

    if (in_array($level, ['branch_access', 'department_access'], true)) {
        foreach (['ticket_modify','ticket_comment','chat','chat_send','notifications','workspace_navigation',
                  'delivery_dashboard','delivery_create','delivery_tickets',
                  'request_create','request_tickets','service_create','service_tickets',
                  'operations_action','workspace_tools','records_center','universal_search',
                  'archive_request'] as $key) {
            $base[$key] = true;
        }
        // Branch Access and Department Access intentionally share the
        // same menu/page matrix. Data remains scoped by role assignment.
        $base['operations_hub'] = true;
        return $base;
    }

    if ($level === 'large') {
        foreach (['ticket_modify','ticket_comment','chat','chat_send','notifications','workspace_navigation',
                  'delivery_dashboard','delivery_create','delivery_tickets',
                  'request_create','request_tickets','service_create','service_tickets',
                  'archive_request'] as $key) {
            $base[$key] = true;
        }
        return $base;
    }

    if ($level === 'medium') {
        foreach (['ticket_modify','ticket_comment','chat','chat_send',
                  'delivery_create','request_create','service_create'] as $key) {
            $base[$key] = true;
        }
        return $base;
    }

    if ($level === 'small') {
        foreach (['ticket_modify','workspace_navigation','delivery_dashboard','delivery_create','delivery_tickets',
                  'request_create','request_tickets','service_create','service_tickets',
                  'archive_request'] as $key) {
            $base[$key] = true;
        }
        return $base;
    }

    return $base;
}

function auth_can(string $capability): bool {
    $caps = auth_capabilities();
    return !empty($caps[$capability]);
}

function auth_has_global_scope(): bool { return auth_can('global_scope'); }
function auth_can_modify_tickets(): bool { return auth_can('ticket_modify'); }
function auth_can_comment(): bool { return auth_can('ticket_comment'); }
function auth_can_chat(): bool { return auth_can('chat'); }
function auth_can_send_chat(): bool { return auth_can('chat_send'); }
function auth_can_notifications(): bool { return auth_can('notifications'); }

function auth_current_visibility_is_archived(): bool {
    $visibility = strtolower(trim((string)($_GET['visibility'] ?? 'active')));
    return in_array($visibility, ['archived', 'all'], true);
}

function auth_route_allowed(string $script): bool {
    $script = basename($script);

    $always = [
        'feed.php','feed_media.php','home.php','profile.php','edit_profile.php','change_password.php','logout.php',
        'profile_picture.php','download_attachment.php','download_work_attachment.php',
        'open_notification.php',
    ];
    if (in_array($script, $always, true)) {
        // System-wide Public Chat and Announcement alerts must be
        // acknowledgeable by every authenticated ArgentSphere account.
        if ($script === 'open_notification.php') return true;
        return true;
    }

    if ($script === 'download_chat_attachment.php') return auth_can_chat();

    if ($script === 'manage_ticket_options.php') {
        // MIS manages every option group. Branch accounts may manage only
        // Staff Member Name selections assigned to their own branch; the
        // page enforces this ownership again on every write.
        return is_admin() || (is_staff() && auth_can('delivery_create'));
    }

    if (in_array($script, ['manage_users.php','recovery_requests.php','mis_recovery_settings.php',
                           'email_notification_queue.php','manage_branch_locations.php',
                           'activity_log.php','sla_settings.php','archive_requests.php'], true)) {
        return is_admin();
    }

    if (in_array($script, ['dashboard.php','gale_dashboard.php','noma_dashboard.php','_template_dashboard.php',
                           'admin_dashboard.php','accounting_dashboard.php','audit_dashboard.php',
                           'billing_collection_dashboard.php','online_dashboard.php','production_dashboard.php',
                           'stock_control_dashboard.php','treasury_dashboard.php'], true)) {
        return auth_can('delivery_dashboard');
    }
    if ($script === 'create_ticket.php') return auth_can('delivery_create');
    if ($script === 'view_tickets.php') return auth_current_visibility_is_archived() ? auth_can('delivery_archive') : auth_can('delivery_tickets');
    if (in_array($script, ['ticket_details.php','edit_ticket.php','receive_ticket.php','update_delivery_method.php',
                           'create_followup_ticket.php','followup_action.php','archive_ticket.php'], true)) {
        return auth_can('delivery_tickets') || auth_can_modify_tickets();
    }
    if ($script === 'ticket_comment.php') return auth_can_comment();

    if ($script === 'request_dashboard.php') return auth_can('request_dashboard');
    if ($script === 'create_request_ticket.php') return auth_can('request_create');
    if ($script === 'request_tickets.php') return auth_current_visibility_is_archived() ? auth_can('request_archive') : auth_can('request_tickets');
    if ($script === 'service_dashboard.php') return auth_can('service_dashboard');
    if ($script === 'create_service_ticket.php') return auth_can('service_create');
    if ($script === 'service_tickets.php') return auth_current_visibility_is_archived() ? auth_can('service_archive') : auth_can('service_tickets');

    // Protect the shared implementation pages as well as their normal wrappers.
    // This prevents direct URLs such as work_dashboard.php?module=request from
    // bypassing the access matrix.
    if (in_array($script, ['work_dashboard.php', 'work_ticket_create.php', 'work_ticket_list.php'], true)) {
        $module = strtolower(trim((string)($_GET['module'] ?? $_POST['module'] ?? 'request')));
        $module = $module === 'service' ? 'service' : 'request';
        if ($script === 'work_dashboard.php') return auth_can($module . '_dashboard');
        if ($script === 'work_ticket_create.php') return auth_can($module . '_create');
        return auth_current_visibility_is_archived() ? auth_can($module . '_archive') : auth_can($module . '_tickets');
    }
    if ($script === 'work_ticket_details.php') return auth_can('request_tickets') || auth_can('service_tickets') || auth_can_modify_tickets();
    if (in_array($script, ['work_ticket_action.php','work_ticket_archive.php'], true)) return auth_can_modify_tickets();
    if ($script === 'work_ticket_comment.php') return auth_can_comment();

    if ($script === 'action_center.php') return auth_can('operations_action');
    if ($script === 'hub_operations.php') return auth_can('operations_hub');
    if ($script === 'reports_analytics.php') return auth_can('reports_analytics');
    if ($script === 'my_work.php' || $script === 'directory.php' || $script === 'help_center.php') return auth_can('workspace_tools');
    if ($script === 'records_center.php') return auth_can('records_center');
    if ($script === 'unified_search.php') return auth_can('universal_search');
    if ($script === 'chat.php') return auth_can_chat();
    if ($script === 'notifications.php') return auth_can_notifications();
    if ($script === 'sla_dashboard.php' || $script === 'sla_monitor.php') return auth_can('sla');

    return true;
}

function auth_enforce_current_route(): void {
    if (!auth_route_allowed(auth_current_script())) {
        header('Location: ' . auth_base_path() . 'home.php?error=access_denied');
        exit();
    }
}

function auth_end_session(string $reason = ''): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();

    $location = auth_base_path() . 'login.php';
    if ($reason !== '') {
        $location .= '?reason=' . rawurlencode($reason);
    }
    header('Location: ' . $location);
    exit();
}

function auth_validate_session(mysqli $conn): array {
    $userId = (int)($_SESSION['id'] ?? 0);
    if ($userId <= 0) {
        return ['valid' => false, 'reason' => 'login_required'];
    }

    $fields = ['id', 'role', 'account_status'];
    if (auth_user_column_exists($conn, 'access_level')) {
        $fields[] = 'access_level';
    }
    if (auth_user_column_exists($conn, 'auth_version')) {
        $fields[] = 'auth_version';
    }
    if (auth_user_column_exists($conn, 'force_password_change')) {
        $fields[] = 'force_password_change';
    }

    $stmt = $conn->prepare('SELECT ' . implode(', ', $fields) . ' FROM users WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return ['valid' => true, 'force_password_change' => false];
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        return ['valid' => false, 'reason' => 'account_missing'];
    }
    if (($user['account_status'] ?? 'active') !== 'active') {
        return ['valid' => false, 'reason' => 'account_inactive'];
    }

    if (array_key_exists('auth_version', $user)) {
        $databaseVersion = max(1, (int)$user['auth_version']);
        if (!isset($_SESSION['auth_version'])) {
            $_SESSION['auth_version'] = $databaseVersion;
        } elseif ((int)$_SESSION['auth_version'] !== $databaseVersion) {
            return ['valid' => false, 'reason' => 'session_reset'];
        }
    }

    $_SESSION['access_level'] = auth_effective_access_level(
        $conn,
        (string)($user['access_level'] ?? ($_SESSION['access_level'] ?? 'limited')),
        (string)($user['role'] ?? ($_SESSION['role'] ?? ''))
    );

    return [
        'valid' => true,
        'force_password_change' => (int)($user['force_password_change'] ?? 0) === 1,
    ];
}

function require_login(): void {
    if (!isset($_SESSION['id'])) {
        header('Location: ' . auth_base_path() . 'login.php');
        exit();
    }

    global $conn;
    if (isset($conn) && $conn instanceof mysqli) {
        $state = auth_validate_session($conn);
        if (!$state['valid']) {
            auth_end_session((string)($state['reason'] ?? 'session_reset'));
        }

        $allowedDuringForcedChange = ['change_password.php', 'logout.php', 'profile_picture.php'];
        if (($state['force_password_change'] ?? false)
            && !in_array(auth_current_script(), $allowedDuringForcedChange, true)) {
            header('Location: ' . auth_base_path() . 'change_password.php?required=1');
            exit();
        }
    }
    auth_enforce_current_route();
}

function require_admin(): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . auth_base_path() . 'dashboard.php?error=access_denied');
        exit();
    }
}

function require_admin_or_department(): void {
    require_login();
    if (!in_array(($_SESSION['role'] ?? ''), ['admin', 'department'], true)) {
        header('Location: ' . auth_base_path() . 'dashboard.php?error=access_denied');
        exit();
    }
}

function require_ticket_operator(): void {
    require_login();
    if (!auth_can_modify_tickets()) {
        header('Location: ' . auth_base_path() . 'home.php?error=access_denied');
        exit();
    }
}

function current_user_id()    { return $_SESSION['id'] ?? null; }
function current_username()   { return $_SESSION['username'] ?? null; }
function current_full_name()  { return $_SESSION['full_name'] ?? current_username(); }
function current_role()       { return $_SESSION['role'] ?? null; }
function current_branch()     { return $_SESSION['branch'] ?? null; }
function current_department() { return $_SESSION['department'] ?? null; }
function current_access_level(): string {
    return auth_normalize_access_level((string)($_SESSION['access_level'] ?? 'limited'), (string)current_role());
}
function is_admin()           { return ($_SESSION['role'] ?? '') === 'admin'; }
function is_department()      { return ($_SESSION['role'] ?? '') === 'department'; }
function is_staff()           { return ($_SESSION['role'] ?? '') === 'staff'; }
function has_full_access(): bool { return is_admin() && current_access_level() === 'full'; }
function has_limited_access(): bool { return !is_admin() && current_access_level() === 'limited'; }
function is_view_only(): bool { return !is_admin() && current_access_level() === 'view_only'; }
function can_modify_ticket_data(): bool { return auth_can_modify_tickets(); }
function can_request_ticket_archive_by_access(): bool { return auth_can('archive_request'); }

function get_department_list(): array {
    global $conn;
    if (isset($conn) && $conn instanceof mysqli) {
        return ticket_option_values($conn, 'department', true);
    }
    return ticket_option_definitions()['department']['defaults'];
}

function normalize_branch($name): string {
    $name = trim(preg_replace('/\s+/', ' ', (string)$name));
    if ($name === '') {
        return '';
    }

    if (function_exists('mb_convert_case') && function_exists('mb_strtolower')) {
        return mb_convert_case(mb_strtolower($name, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }

    return ucwords(strtolower($name));
}

function branch_equals($a, $b): bool {
    $left = trim((string)$a);
    $right = trim((string)$b);

    if (function_exists('mb_strtolower')) {
        return mb_strtolower($left, 'UTF-8') === mb_strtolower($right, 'UTF-8');
    }

    return strtolower($left) === strtolower($right);
}
?>
