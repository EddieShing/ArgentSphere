<?php
/* =====================================================================
   FILE: manage_users.php
   [MIS ADMIN FULL ACCESS ONLY]
   PURPOSE: Account creation, access-level assignment, hard reset,
            deactivation/restoration, and account-security auditing.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';
require_once 'includes/recovery_helper.php';
require_once 'includes/csrf.php';
require_once 'includes/request_ticket_catalog.php';
require_admin();

// Flash messages are carried through a redirect after POST so browser
// refresh/back navigation never asks to resubmit an account-management form.
$error = trim((string)($_SESSION['manage_users_error'] ?? ''));
$success = trim((string)($_SESSION['manage_users_success'] ?? ''));
unset($_SESSION['manage_users_error'], $_SESSION['manage_users_success']);

$adminId = (int)current_user_id();
$focusUserId = (int)($_GET['focus'] ?? 0);
$focusRequestId = (int)($_GET['request'] ?? 0);
$focusAction = trim((string)($_GET['security_action'] ?? ''));
$departmentAccountOptions = array_values(array_unique(array_merge(
    get_department_list(),
    request_ticket_2log_responsible_departments()
)));
natcasesort($departmentAccountOptions);
$departmentAccountOptions = array_values($departmentAccountOptions);

function managed_user_v16(mysqli $conn, int $userId): ?array {
    $stmt = $conn->prepare(
        "SELECT id, username, full_name, email, email_notifications_enabled,
                role, access_level, branch, department, account_status,
                failed_login_attempts, locked_until, force_password_change,
                auth_version, recovery_email, recovery_email_bound_at
         FROM users WHERE id = ? LIMIT 1"
    );
    if (!$stmt) return null;
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function ensure_manageable_account_v16(?array $user, int $adminId): ?string {
    if (!$user) return 'Account not found.';
    if ((int)$user['id'] === $adminId) return 'Use MIS Recovery Security for your own administrator account.';
    if (($user['role'] ?? '') === 'admin') return 'Other MIS administrator accounts are protected and cannot be changed through this panel.';
    return null;
}

function validate_account_creation_fields(string $username, string $password, string $fullName, string $email, string $accessLevel): ?string {
    if ($username === '' || $password === '' || $fullName === '') return 'Username, full name, and temporary password are required.';
    if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) return 'Username must be 3–50 characters and may use letters, numbers, period, underscore, or hyphen.';
    if (!account_security_password_is_acceptable($password)) return 'Temporary password must contain at least 8 characters.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Enter a valid email address.';
    if (!in_array($accessLevel, auth_access_levels(), true) || $accessLevel === 'full') return 'Invalid access level selected.';
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } else {
        $action = trim((string)($_POST['action'] ?? ''));

        if (in_array($action, ['create_branch', 'create_department'], true)) {
            $username = trim((string)($_POST['username'] ?? ''));
            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $emailEnabled = isset($_POST['email_notifications_enabled']) ? 1 : 0;

            $branch = $action === 'create_branch' ? normalize_branch($_POST['branch'] ?? '') : 'Head Office';
            $department = $action === 'create_department' ? trim((string)($_POST['department'] ?? '')) : '';
            $role = $action === 'create_department' ? 'department' : 'staff';
            $accessLevel = auth_normalize_access_level((string)($_POST['access_level'] ?? ($role === 'staff' ? 'branch_access' : 'department_access')), $role);
            $validation = validate_account_creation_fields($username, $password, $fullName, $email, $accessLevel);

            if ($validation !== null) {
                $error = $validation;
            } elseif ($action === 'create_branch' && ($branch === '' || strtolower($branch) === 'head office')) {
                $error = 'Enter a branch-specific name. Head Office is reserved.';
            } elseif ($action === 'create_department' && !in_array($department, $departmentAccountOptions, true)) {
                $error = 'Invalid department selected.';
            } elseif ($emailEnabled === 1 && $email === '') {
                $error = 'Enter an email address before enabling email notifications.';
            } else {
                $check = $conn->prepare('SELECT id FROM users WHERE username = ?');
                $check->bind_param('s', $username);
                $check->execute();
                $exists = $check->get_result()->num_rows > 0;
                $check->close();
                if ($exists) {
                    $error = 'That username already exists.';
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare(
                        "INSERT INTO users
                            (username, full_name, email, email_notifications_enabled,
                             password, role, access_level, branch, department,
                             force_password_change, password_changed_at, password_changed_by,
                             last_password_reset_at, last_password_reset_by)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), ?, NOW(), ?)"
                    );
                    $stmt->bind_param(
                        'sssisssssii',
                        $username, $fullName, $email, $emailEnabled, $hashed,
                        $role, $accessLevel, $branch, $department, $adminId, $adminId
                    );
                    if ($stmt->execute()) {
                        $newUserId = (int)$stmt->insert_id;
                        $assignment = $role === 'department' ? $department : $branch;
                        record_account_security_event(
                            $conn,
                            $newUserId,
                            $adminId,
                            'account_created',
                            ucfirst($role === 'staff' ? 'branch' : 'department') . " account created for {$assignment} with " . auth_access_level_label($accessLevel, $role) . '.'
                        );
                        log_activity(
                            $conn,
                            'create_account',
                            $username,
                            "Created {$role} account for {$assignment}; access level: {$accessLevel}; email notifications: " . ($emailEnabled ? 'enabled' : 'disabled') . '. Temporary password change is required.'
                        );
                        $success = "Account \"{$username}\" created for {$assignment} with " . auth_access_level_label($accessLevel, $role) . '. The temporary password must be changed after login.';
                    } else {
                        $error = 'Error creating account: ' . $stmt->error;
                    }
                    $stmt->close();
                }
            }
        }

        if (in_array($action, ['deactivate_account', 'restore_account', 'hard_reset_account', 'update_access_level', 'delete_account'], true)) {
            $targetId = (int)($_POST['target_id'] ?? $_POST['delete_id'] ?? 0);
            $target = managed_user_v16($conn, $targetId);
            $manageError = ensure_manageable_account_v16($target, $adminId);
            if ($manageError !== null) {
                $error = $manageError;
            } elseif ($action === 'deactivate_account') {
                $reason = trim((string)($_POST['security_reason'] ?? ''));
                if ($reason === '' || strlen($reason) > 255) {
                    $error = 'Enter a deactivation reason of up to 255 characters.';
                } else {
                    $stmt = $conn->prepare("UPDATE users SET account_status = 'inactive', auth_version = auth_version + 1 WHERE id = ? AND role <> 'admin'");
                    $stmt->bind_param('i', $targetId);
                    $stmt->execute();
                    $changed = $stmt->affected_rows > 0;
                    $stmt->close();
                    if ($changed) {
                        notify_target_account($conn, $targetId, 'MIS deactivated this account. Submit an Account Restoration request or contact MIS. Reason: ' . $reason, 'account_deactivated');
                        record_account_security_event($conn, $targetId, $adminId, 'account_deactivated', $reason);
                        log_activity($conn, 'deactivate_account', $target['username'], 'Reason: ' . $reason);
                        $success = "Account \"{$target['username']}\" was deactivated and all sessions were invalidated.";
                        $focusUserId = $targetId;
                    } else $error = 'The account could not be deactivated.';
                }
            } elseif ($action === 'restore_account') {
                $reason = trim((string)($_POST['security_reason'] ?? ''));
                $requestId = (int)($_POST['recovery_request_id'] ?? 0);
                if (strlen($reason) > 255) {
                    $error = 'Restore remarks must not exceed 255 characters.';
                } else {
                    $stmt = $conn->prepare(
                        "UPDATE users SET account_status = 'active', failed_login_attempts = 0,
                         last_failed_login_at = NULL, locked_until = NULL, auth_version = auth_version + 1
                         WHERE id = ? AND role <> 'admin'"
                    );
                    $stmt->bind_param('i', $targetId);
                    $stmt->execute();
                    $stmt->close();
                    $details = $reason !== '' ? $reason : 'MIS restored and unlocked the account without changing its password.';
                    notify_target_account($conn, $targetId, 'MIS restored and unlocked this account. The existing password remains valid.', 'account_restored');
                    record_account_security_event($conn, $targetId, $adminId, 'account_restored', $details);
                    log_activity($conn, 'restore_account', $target['username'], $details);
                    if ($requestId > 0) recovery_complete_request($conn, $requestId, $adminId, 'approved', 'Account restored by MIS. ' . $details, $targetId);
                    $success = "Account \"{$target['username']}\" was restored and unlocked. The password was not changed.";
                    $focusUserId = $targetId;
                }
            } elseif ($action === 'hard_reset_account') {
                $temporaryPassword = (string)($_POST['temporary_password'] ?? '');
                $confirmPassword = (string)($_POST['confirm_temporary_password'] ?? '');
                $reason = trim((string)($_POST['security_reason'] ?? ''));
                $requestId = (int)($_POST['recovery_request_id'] ?? 0);
                if (!account_security_password_is_acceptable($temporaryPassword)) {
                    $error = 'Temporary password must contain at least 8 characters.';
                } elseif ($temporaryPassword !== $confirmPassword) {
                    $error = 'Temporary password confirmation does not match.';
                } elseif ($reason === '' || strlen($reason) > 255) {
                    $error = 'Enter a hard-reset reason of up to 255 characters.';
                } else {
                    $hash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare(
                        "UPDATE users SET password = ?, account_status = 'active', force_password_change = 1,
                         failed_login_attempts = 0, last_failed_login_at = NULL, locked_until = NULL,
                         password_changed_at = NOW(), password_changed_by = ?, last_password_reset_at = NOW(),
                         last_password_reset_by = ?, auth_version = auth_version + 1
                         WHERE id = ? AND role <> 'admin'"
                    );
                    $stmt->bind_param('siii', $hash, $adminId, $adminId, $targetId);
                    $stmt->execute();
                    $changed = $stmt->affected_rows > 0;
                    $stmt->close();
                    if ($changed) {
                        notify_target_account($conn, $targetId, 'MIS approved the password reset and restored this account. Use the temporary password provided directly by MIS, then create a new private password.', 'account_hard_reset');
                        record_account_security_event($conn, $targetId, $adminId, 'hard_reset', $reason);
                        log_activity($conn, 'hard_reset_account', $target['username'], 'Hard reset, access restoration, session invalidation, and required password change. Reason: ' . $reason);
                        if ($requestId > 0) recovery_complete_request($conn, $requestId, $adminId, 'approved', 'Password hard reset and account restored by MIS. Reason: ' . $reason, $targetId);
                        $success = "Account \"{$target['username']}\" was hard-reset and restored. Existing sessions were invalidated, and a password change is required at next login.";
                        $focusUserId = $targetId;
                    } else $error = 'The account could not be hard-reset.';
                }
            } elseif ($action === 'update_access_level') {
                $requestedLevel = strtolower(trim((string)($_POST['access_level'] ?? 'limited')));
                $targetRole = (string)($target['role'] ?? 'staff');
                $level = auth_normalize_access_level($requestedLevel, $targetRole);
                $allowedLevels = $targetRole === 'staff'
                    ? ['limited', 'branch_access', 'large', 'medium', 'small', 'view_only']
                    : ['limited', 'department_access', 'large', 'medium', 'small', 'view_only'];
                $reason = trim((string)($_POST['security_reason'] ?? ''));
                if (!in_array($level, $allowedLevels, true)) {
                    $error = 'Invalid access level for this account type.';
                } elseif ($reason === '' || strlen($reason) > 255) {
                    $error = 'Enter an access-level change reason of up to 255 characters.';
                } else {
                    $oldLevel = auth_normalize_access_level((string)$target['access_level'], $targetRole);
                    $stmt = $conn->prepare('UPDATE users SET access_level = ?, auth_version = auth_version + 1 WHERE id = ? AND role <> \'admin\'');
                    $stmt->bind_param('si', $level, $targetId);
                    $stmt->execute();
                    $stmt->close();
                    notify_target_account($conn, $targetId, 'MIS changed this account access level from ' . auth_access_level_label($oldLevel, $targetRole) . ' to ' . auth_access_level_label($level, $targetRole) . '. Reason: ' . $reason, 'account_access_changed');
                    record_account_security_event($conn, $targetId, $adminId, 'access_level_changed', "{$oldLevel} to {$level}. Reason: {$reason}");
                    log_activity($conn, 'change_access_level', $target['username'], "{$oldLevel} to {$level}. Reason: {$reason}");
                    $success = "Account \"{$target['username']}\" is now " . auth_access_level_label($level, $targetRole) . '. Existing sessions were invalidated.';
                    $focusUserId = $targetId;
                }
            } elseif ($action === 'delete_account') {
                $purgeLogs = isset($_POST['purge_logs']);
                if ($purgeLogs) {
                    $purge = $conn->prepare('DELETE FROM activity_logs WHERE user_id = ?');
                    $purge->bind_param('i', $targetId);
                    $purge->execute();
                    $purge->close();
                }
                $delete = $conn->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
                $delete->bind_param('i', $targetId);
                if ($delete->execute() && $delete->affected_rows > 0) {
                    log_activity($conn, 'delete_account', $target['username'], 'Permanently deleted' . ($purgeLogs ? ' with activity-log purge.' : '.'));
                    $success = "Account \"{$target['username']}\" was permanently deleted.";
                } else {
                    $error = 'The account could not be permanently deleted. Use Deactivate when linked records must be preserved.';
                }
                $delete->close();
            }
        }
    }

    // Post/Redirect/Get prevents ERR_CACHE_MISS and Confirm Form Resubmission
    // when the administrator refreshes, goes back, or returns to this page.
    $_SESSION['manage_users_error'] = $error;
    $_SESSION['manage_users_success'] = $success;

    $redirectParams = [];
    if ($focusUserId > 0) {
        $redirectParams['focus'] = $focusUserId;
    }
    if ($focusRequestId > 0) {
        $redirectParams['request'] = $focusRequestId;
    }
    if ($focusAction !== '') {
        $redirectParams['security_action'] = $focusAction;
    }
    if (in_array((string)($_POST['action'] ?? ''), ['create_branch', 'create_department'], true) && $error !== '') {
        $redirectParams['create'] = (string)$_POST['action'];
    }

    $redirectUrl = 'manage_users.php';
    if ($redirectParams !== []) {
        $redirectUrl .= '?' . http_build_query($redirectParams);
    }
    header('Location: ' . $redirectUrl, true, 303);
    exit();
}

$usersResult = $conn->query(
    "SELECT id, username, full_name, email, email_notifications_enabled, role, access_level,
            branch, department, account_status, last_login, created_at, password_changed_at,
            last_password_reset_at, failed_login_attempts, locked_until, force_password_change,
            recovery_email, recovery_email_bound_at
     FROM users ORDER BY role ASC, branch ASC, department ASC, username ASC"
);
$userRows = [];
if ($usersResult) {
    while ($accountRow = $usersResult->fetch_assoc()) {
        $accountRow['access_level'] = auth_effective_access_level(
            $conn,
            (string)($accountRow['access_level'] ?? 'limited'),
            (string)($accountRow['role'] ?? '')
        );
        $userRows[] = $accountRow;
    }
}

$securityEvents = [];
if (account_security_table_exists($conn, 'account_security_events')) {
    $eventResult = $conn->query(
        "SELECT e.*, target.username AS target_username, target.full_name AS target_full_name,
                actor.username AS actor_username, actor.full_name AS actor_full_name
         FROM account_security_events e
         LEFT JOIN users target ON target.id = e.target_user_id
         LEFT JOIN users actor ON actor.id = e.actor_user_id
         ORDER BY e.created_at DESC LIMIT 30"
    );
    if ($eventResult) while ($event = $eventResult->fetch_assoc()) $securityEvents[] = $event;
}

$pendingRecoveryCount = 0;
if (recovery_table_exists($conn)) {
    $r = $conn->query("SELECT COUNT(*) total FROM account_recovery_requests WHERE status IN ('pending','under_review')");
    $pendingRecoveryCount = $r ? (int)($r->fetch_assoc()['total'] ?? 0) : 0;
}

$totalAccountCount = count($userRows);
$activeAccountCount = 0;
$lockedAccountCount = 0;
$viewOnlyAccountCount = 0;
foreach ($userRows as $summaryUser) {
    if (($summaryUser['account_status'] ?? '') === 'active') $activeAccountCount++;
    if (!empty($summaryUser['locked_until']) && strtotime((string)$summaryUser['locked_until']) > time()) $lockedAccountCount++;
    if (($summaryUser['access_level'] ?? '') === 'view_only') $viewOnlyAccountCount++;
}

$pageTitle = 'Manage Users';
require_once 'includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-people-fill"></i></div>
    <div><h1 class="page-title">Manage Users & Account Security</h1><div class="page-subtitle">Create accounts, assign access levels, review recovery requests, and control account security.</div></div>
  </div>
  <div class="page-hero-actions admin-quick-actions">
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#accountCreationPanel" aria-expanded="<?= in_array((string)($_GET['create'] ?? ''), ['create_branch','create_department'], true) ? 'true' : 'false' ?>"><i class="bi bi-person-plus"></i> Create Account</button>
    <a href="recovery_requests.php" class="btn btn-outline-warning btn-sm"><i class="bi bi-life-preserver"></i> Recovery Requests <?php if ($pendingRecoveryCount): ?><span class="badge bg-danger ms-1"><?= $pendingRecoveryCount ?></span><?php endif; ?></a>
    <a href="mis_recovery_settings.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-shield-lock"></i> MIS Recovery Security</a>
    <a href="email_notification_queue.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-envelope-check"></i> Email Queue</a>
  </div>
</div>

<?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success !== ''): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="alert alert-info d-flex gap-3 align-items-start security-policy-card">
  <i class="bi bi-shield-lock fs-4"></i>
  <div><strong>Recovery and access policy</strong><div class="small mt-1">Branch and department users submit password or restoration requests for MIS review. Their email address receives notification copies but cannot directly reset the password. MIS retains Hard Reset, Restore, and Deactivate controls. MIS administrator recovery uses a separate emergency key and recovery-bound email.</div></div>
</div>

<div class="row g-3 mb-4 collapse <?= in_array((string)($_GET['create'] ?? ''), ['create_branch','create_department'], true) && $error !== '' ? 'show' : '' ?>" id="accountCreationPanel">
  <div class="col-xl-6">
    <div class="card p-4 h-100 account-create-card" style="--account-accent:#2563eb;--account-soft:#eff6ff">
      <div class="d-flex align-items-center gap-3 mb-2"><div class="account-card-icon"><i class="bi bi-building"></i></div><div><h5 class="mb-0">Create Branch Account</h5><div class="small text-muted">Branch-scoped account</div></div></div>
      <p class="text-muted small">Choose the exact access matrix required for this branch account. Branch Access is the standard scoped configuration; Full Access remains exclusive to MIS Administrators.</p>
      <form method="POST" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="create_branch">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Temporary Password</label><input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password"></div>
          <div class="col-md-6"><label class="form-label">Branch Name</label><input type="text" name="branch" class="form-control" placeholder="e.g. NOMA" required></div>
          <div class="col-md-6"><label class="form-label">Access Level</label><select name="access_level" class="form-select" required>
            <option value="branch_access" selected>Branch Access</option>
            <option value="limited">Limited Access — Global View</option>
            <option value="large">Large Access</option>
            <option value="medium">Medium Access</option>
            <option value="small">Small Access</option>
            <option value="view_only">View-Only Access</option>
          </select><div class="form-text">Branch Access is the standard branch configuration. Full Access is reserved for MIS Administrator accounts.</div></div>
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="email_notifications_enabled" value="1" id="branchEmailNotifications" checked><label class="form-check-label" for="branchEmailNotifications">Send notification copies to the account email</label></div></div>
        </div>
        <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-person-plus"></i> Create Branch Account</button>
      </form>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card p-4 h-100 account-create-card" style="--account-accent:#7c3aed;--account-soft:#f3e8ff">
      <div class="d-flex align-items-center gap-3 mb-2"><div class="account-card-icon"><i class="bi bi-building"></i></div><div><h5 class="mb-0">Create Department Account</h5><div class="small text-muted">Head Office department account</div></div></div>
      <p class="text-muted small">Includes every responsible department used by 2LOG Request routing.</p>
      <form method="POST" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="create_department">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Temporary Password</label><input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password"></div>
          <div class="col-md-6"><label class="form-label">Department</label><select name="department" class="form-select" required><option value="">-- Select Department --</option><?php foreach ($departmentAccountOptions as $department): ?><option value="<?= htmlspecialchars($department) ?>"><?= htmlspecialchars($department) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-6"><label class="form-label">Access Level</label><select name="access_level" class="form-select" required>
            <option value="department_access" selected>Department Access</option>
            <option value="limited">Limited Access — Global View</option>
            <option value="large">Large Access</option>
            <option value="medium">Medium Access</option>
            <option value="small">Small Access</option>
            <option value="view_only">View-Only Access</option>
          </select><div class="form-text">Department Access is the standard department configuration. Full Access is reserved for MIS Administrator accounts.</div></div>
          <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="email_notifications_enabled" value="1" id="departmentEmailNotifications" checked><label class="form-check-label" for="departmentEmailNotifications">Send notification copies to the account email</label></div></div>
        </div>
        <button type="submit" class="btn mt-3" style="background:#6f42c1;color:#fff"><i class="bi bi-building"></i> Create Department Account</button>
      </form>
    </div>
  </div>
</div>

<div class="row g-3 mb-3 account-summary-grid">
  <div class="col-xl-3 col-md-6"><div class="card p-3 account-summary-card"><div class="account-summary-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></div><div><div class="account-summary-value"><?= $totalAccountCount ?></div><div class="account-summary-label">Total Accounts</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="card p-3 account-summary-card"><div class="account-summary-icon bg-success-subtle text-success"><i class="bi bi-person-check"></i></div><div><div class="account-summary-value"><?= $activeAccountCount ?></div><div class="account-summary-label">Active Accounts</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="card p-3 account-summary-card"><div class="account-summary-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-life-preserver"></i></div><div><div class="account-summary-value"><?= $pendingRecoveryCount ?></div><div class="account-summary-label">Recovery Review</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="card p-3 account-summary-card"><div class="account-summary-icon bg-secondary-subtle text-secondary"><i class="bi bi-eye"></i></div><div><div class="account-summary-value"><?= $viewOnlyAccountCount ?></div><div class="account-summary-label">View-Only</div></div></div></div>
</div>

<div class="card p-3 mb-4 account-list-card">
  <div class="results-card-header p-0 pb-3 mb-3">
    <div><h5><i class="bi bi-shield-lock text-primary me-1"></i> Account Directory</h5><p>Search accounts, review security status, and open the action menu for account controls.</p></div>
    <span class="page-stat-chip"><i class="bi bi-shield-check"></i> MIS Full Access</span>
  </div>

  <div class="account-filter-bar mb-3">
    <div class="input-group account-search-box">
      <span class="input-group-text"><i class="bi bi-search"></i></span>
      <input type="search" class="form-control" id="accountSearch" placeholder="Search name, username, email, branch, or department">
    </div>
    <select class="form-select" id="accountRoleFilter" aria-label="Filter account type">
      <option value="">All Account Types</option>
      <option value="admin">MIS Admin</option>
      <option value="department">Department</option>
      <option value="staff">Branch</option>
    </select>
    <select class="form-select" id="accountStatusFilter" aria-label="Filter account status">
      <option value="">All Statuses</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
      <option value="locked">Locked</option>
    </select>
    <select class="form-select" id="accountAccessFilter" aria-label="Filter access level">
      <option value="">All Access Levels</option>
      <option value="full">Full Access</option>
      <option value="limited">Limited Access</option>
      <option value="branch_access">Branch Access</option>
      <option value="department_access">Department Access</option>
      <option value="large">Large Access</option>
      <option value="medium">Medium Access</option>
      <option value="small">Small Access</option>
      <option value="view_only">View-Only Access</option>
    </select>
    <button type="button" class="btn btn-outline-secondary" id="resetAccountFilters"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
    <span id="accountResultCount"><?= $totalAccountCount ?> account<?= $totalAccountCount === 1 ? '' : 's' ?></span>
    <?php if ($lockedAccountCount > 0): ?><span class="text-danger"><i class="bi bi-lock-fill"></i> <?= $lockedAccountCount ?> locked account<?= $lockedAccountCount === 1 ? '' : 's' ?></span><?php endif; ?>
  </div>

  <div class="table-responsive account-directory-table">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Account</th><th>Scope</th><th>Access & Security</th><th>Last Activity</th><th class="text-end">Actions</th></tr></thead>
      <tbody id="accountTableBody">
      <?php foreach ($userRows as $u):
        $locked = !empty($u['locked_until']) && strtotime((string)$u['locked_until']) > time();
        $isFocused = $focusUserId > 0 && (int)$u['id'] === $focusUserId;
        $displayName = trim((string)$u['full_name']) !== '' ? $u['full_name'] : $u['username'];
        $openRecovery = recovery_open_request_for_user($conn, (int)$u['id']);
        $assignment = $u['role'] === 'department' ? $u['department'] : ($u['role'] === 'admin' ? 'Head Office' : $u['branch']);
        $accessLevel = auth_normalize_access_level((string)$u['access_level'], (string)$u['role']);
        $searchText = strtolower(implode(' ', [$displayName, $u['username'], $u['email'], $assignment, $u['role'], $accessLevel]));
        $statusFilter = $locked ? 'locked' : (string)$u['account_status'];
      ?>
        <tr id="user-<?= (int)$u['id'] ?>"
            class="account-row <?= $isFocused ? 'table-warning' : '' ?>"
            data-search="<?= htmlspecialchars($searchText, ENT_QUOTES) ?>"
            data-role="<?= htmlspecialchars((string)$u['role'], ENT_QUOTES) ?>"
            data-status="<?= htmlspecialchars($statusFilter, ENT_QUOTES) ?>"
            data-access="<?= htmlspecialchars($accessLevel, ENT_QUOTES) ?>">
          <td>
            <div class="account-identity-cell">
              <div class="account-initial-avatar"><?= htmlspecialchars(strtoupper(substr($displayName, 0, 1))) ?></div>
              <div class="min-w-0">
                <div class="fw-semibold text-truncate"><?= htmlspecialchars($displayName) ?></div>
                <div class="text-muted small text-truncate">@<?= htmlspecialchars($u['username']) ?><?php if (trim((string)$u['email']) !== ''): ?> &middot; <?= htmlspecialchars($u['email']) ?><?php endif; ?></div>
              </div>
            </div>
          </td>
          <td>
            <div class="fw-semibold"><?= htmlspecialchars($assignment) ?></div>
            <div class="small text-muted">
              <?php if ($u['role'] === 'admin'): ?><i class="bi bi-shield-check"></i> MIS Administrator
              <?php elseif ($u['role'] === 'department'): ?><i class="bi bi-building"></i> Department Account
              <?php else: ?><i class="bi bi-building"></i> Branch Account<?php endif; ?>
            </div>
          </td>
          <td>
            <div class="d-flex flex-wrap gap-1 mb-1">
              <span class="badge <?= $accessLevel === 'full' ? 'bg-primary' : ($accessLevel === 'view_only' ? 'bg-secondary' : 'bg-info text-dark') ?>"><?= htmlspecialchars(auth_access_level_label($accessLevel, (string)$u['role'])) ?></span>
              <span class="badge <?= $u['account_status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= $u['account_status'] === 'active' ? 'Active' : 'Inactive' ?></span>
              <?php if ($locked): ?><span class="badge bg-danger"><i class="bi bi-lock-fill"></i> Locked</span><?php endif; ?>
              <?php if ($openRecovery): ?><span class="badge bg-warning text-dark"><i class="bi bi-life-preserver"></i> Recovery Review</span><?php endif; ?>
            </div>
            <div class="small text-muted"><?= (int)$u['email_notifications_enabled'] === 1 ? '<i class="bi bi-envelope-check"></i> Email alerts enabled' : '<i class="bi bi-envelope"></i> In-system alerts only' ?></div>
          </td>
          <td>
            <div class="fw-semibold small"><?= !empty($u['last_login']) ? date('M d, Y g:i A', strtotime($u['last_login'])) : 'First login pending' ?></div>
            <div class="text-muted small">Password updated <?= !empty($u['password_changed_at']) ? date('M d, Y', strtotime($u['password_changed_at'])) : '—' ?></div>
          </td>
          <td class="text-end">
            <?php if ($u['role'] !== 'admin' && (int)$u['id'] !== $adminId): ?>
              <button type="button" class="btn btn-sm btn-outline-primary manage-account-button"
                data-bs-toggle="modal" data-bs-target="#manageAccountModal"
                data-id="<?= (int)$u['id'] ?>"
                data-name="<?= htmlspecialchars($displayName, ENT_QUOTES) ?>"
                data-username="<?= htmlspecialchars((string)$u['username'], ENT_QUOTES) ?>"
                data-email="<?= htmlspecialchars((string)$u['email'], ENT_QUOTES) ?>"
                data-role="<?= htmlspecialchars((string)$u['role'], ENT_QUOTES) ?>"
                data-assignment="<?= htmlspecialchars($assignment, ENT_QUOTES) ?>"
                data-level="<?= htmlspecialchars($accessLevel, ENT_QUOTES) ?>"
                data-access-label="<?= htmlspecialchars(auth_access_level_label($accessLevel, (string)$u['role']), ENT_QUOTES) ?>"
                data-status="<?= htmlspecialchars((string)$u['account_status'], ENT_QUOTES) ?>"
                data-status-label="<?= htmlspecialchars($locked ? 'Locked' : ucfirst((string)$u['account_status']), ENT_QUOTES) ?>"
                data-locked="<?= $locked ? '1' : '0' ?>"
                data-failed-attempts="<?= (int)$u['failed_login_attempts'] ?>"
                data-last-login="<?= htmlspecialchars(!empty($u['last_login']) ? date('M d, Y g:i A', strtotime($u['last_login'])) : 'First login pending', ENT_QUOTES) ?>"
                data-password-changed="<?= htmlspecialchars(!empty($u['password_changed_at']) ? date('M d, Y g:i A', strtotime($u['password_changed_at'])) : 'Not recorded', ENT_QUOTES) ?>"
                data-last-reset="<?= htmlspecialchars(!empty($u['last_password_reset_at']) ? date('M d, Y g:i A', strtotime($u['last_password_reset_at'])) : 'No MIS reset recorded', ENT_QUOTES) ?>"
                data-email-alerts="<?= (int)$u['email_notifications_enabled'] === 1 ? 'Enabled' : 'Disabled' ?>">
                <i class="bi bi-sliders"></i> Manage
              </button>
            <?php else: ?>
              <a href="mis_recovery_settings.php" class="btn btn-sm btn-outline-dark"><i class="bi bi-shield-lock"></i> MIS Security</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <tr id="accountEmptyRow" class="d-none"><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-search fs-3 d-block mb-2"></i>No accounts match the selected filters.</td></tr>
      </tbody>
    </table>
  </div>
</div>


<div class="card p-3 security-events-card"><div class="results-card-header p-0 pb-3 mb-2"><div><h5><i class="bi bi-shield-check text-primary me-1"></i> Recent Account Security Events</h5><p>Password changes, recovery requests, access changes, lockouts, resets, restorations, and deactivations are retained.</p></div><span class="pill-soft"><i class="bi bi-clock-history"></i> Latest 30 events</span></div><?php if (empty($securityEvents)): ?><div class="text-center text-muted py-4">No account security events recorded yet.</div><?php else: ?><div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Date</th><th>Event</th><th>Target Account</th><th>Performed By</th><th>Details</th></tr></thead><tbody><?php foreach ($securityEvents as $event): ?><tr><td class="text-nowrap"><?= date('M d, Y g:i A', strtotime($event['created_at'])) ?></td><td><span class="badge bg-light text-dark border"><?= htmlspecialchars(account_security_event_label((string)$event['event_type'])) ?></span></td><td><?= htmlspecialchars(trim((string)$event['target_full_name']) !== '' ? $event['target_full_name'] : ($event['target_username'] ?: 'Deleted account')) ?></td><td><?= htmlspecialchars(trim((string)$event['actor_full_name']) !== '' ? $event['actor_full_name'] : ($event['actor_username'] ?: 'System')) ?></td><td style="min-width:260px"><?= htmlspecialchars((string)$event['details']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>

<!-- Manage Account -->
<div class="modal fade" id="manageAccountModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title"><i class="bi bi-sliders text-primary"></i> Manage Account</h5>
          <div class="small text-muted">Select a secure account action.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="manage-account-summary mb-3">
          <div class="account-detail-avatar" id="manageAccountAvatar">A</div>
          <div class="min-w-0">
            <h5 id="manageAccountName" class="mb-1 text-truncate">Account</h5>
            <div id="manageAccountMeta" class="small text-muted text-truncate">@username</div>
          </div>
          <span id="manageAccountStatus" class="badge bg-success ms-auto">Active</span>
        </div>

        <div class="manage-action-grid">
          <button type="button" class="manage-action-card" id="manageViewDetails" data-manage-target="#accountDetailsModal">
            <span class="manage-action-icon text-primary"><i class="bi bi-person-badge"></i></span>
            <span><strong>Account Details</strong><small>Review identity, scope, and security status.</small></span>
          </button>
          <a class="manage-action-card" id="manageActivityLink" href="activity_log.php">
            <span class="manage-action-icon text-info"><i class="bi bi-clock-history"></i></span>
            <span><strong>Activity History</strong><small>Open the full account activity record.</small></span>
          </a>
          <button type="button" class="manage-action-card" id="manageHardReset" data-manage-target="#hardResetModal">
            <span class="manage-action-icon text-primary"><i class="bi bi-key-fill"></i></span>
            <span><strong>Hard Reset & Restore</strong><small>Create a temporary password and invalidate sessions.</small></span>
          </button>
          <button type="button" class="manage-action-card" id="manageStatusAction" data-manage-target="#deactivateModal">
            <span class="manage-action-icon" id="manageStatusActionIcon"><i class="bi bi-person-x"></i></span>
            <span><strong id="manageStatusActionTitle">Deactivate Account</strong><small id="manageStatusActionText">Temporarily block access without deleting records.</small></span>
          </button>
          <button type="button" class="manage-action-card" id="manageAccess" data-manage-target="#accessModal">
            <span class="manage-action-icon text-primary"><i class="bi bi-gear"></i></span>
            <span><strong>Change Access Level</strong><small>Update account permissions and invalidate sessions.</small></span>
          </button>
          <button type="button" class="manage-action-card manage-action-danger" id="manageDelete" data-manage-target="#deleteModal">
            <span class="manage-action-icon text-danger"><i class="bi bi-trash"></i></span>
            <span><strong>Permanently Delete</strong><small>Use only when the account must be removed permanently.</small></span>
          </button>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Account Details -->
<div class="modal fade" id="accountDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div><h5 class="modal-title"><i class="bi bi-person-badge text-primary"></i> Account Details</h5><div class="small text-muted">Account identity, scope, access, and security summary.</div></div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="account-detail-hero mb-3"><div class="account-detail-avatar" id="detailAvatar">A</div><div><h4 id="detailName" class="mb-1">Account</h4><div id="detailUsername" class="text-muted"></div></div><span id="detailStatus" class="badge bg-success ms-auto">Active</span></div>
        <div class="row g-3 account-detail-grid">
          <div class="col-md-6"><div class="detail-tile"><span>Email Address</span><strong id="detailEmail">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Email Notifications</span><strong id="detailEmailAlerts">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Account Type</span><strong id="detailRole">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Assigned Scope</span><strong id="detailAssignment">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Access Level</span><strong id="detailAccess">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Last Login</span><strong id="detailLastLogin">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Password Changed</span><strong id="detailPasswordChanged">—</strong></div></div>
          <div class="col-md-6"><div class="detail-tile"><span>Last MIS Reset</span><strong id="detailLastReset">—</strong></div></div>
        </div>
      </div>
      <div class="modal-footer"><a id="detailActivityLink" class="btn btn-outline-primary" href="activity_log.php"><i class="bi bi-clock-history"></i> View Activity History</a><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Hard Reset -->
<div class="modal fade" id="hardResetModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST" autocomplete="off"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="hard_reset_account"><input type="hidden" name="target_id" id="hardResetId"><input type="hidden" name="recovery_request_id" id="hardResetRequestId" value="<?= $focusRequestId ?>"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-key-fill text-primary"></i> Hard Reset & Restore Account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="alert alert-warning small">Invalidates existing sessions, restores access, clears lockouts, and requires <strong id="hardResetUsername"></strong> to change the temporary password.</div><div class="mb-3"><label class="form-label">Temporary Password</label><div class="input-group"><input type="text" name="temporary_password" id="temporaryPassword" class="form-control" minlength="8" required autocomplete="off"><button type="button" class="btn btn-outline-secondary" id="generateTemporaryPassword"><i class="bi bi-shuffle"></i> Generate</button></div></div><div class="mb-3"><label class="form-label">Confirm Temporary Password</label><input type="text" name="confirm_temporary_password" id="confirmTemporaryPassword" class="form-control" minlength="8" required autocomplete="off"></div><div class="mb-3"><label class="form-label">Reset Reason</label><textarea name="security_reason" class="form-control" maxlength="255" required placeholder="Password forgotten, staff replacement, approved recovery request, or suspected unauthorized access."></textarea></div><div class="form-text">Provide the temporary password directly to the authorized representative. Do not send it through public Chat.</div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-shield-check"></i> Hard Reset & Restore</button></div></form></div></div></div>

<!-- Restore -->
<div class="modal fade" id="restoreModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="restore_account"><input type="hidden" name="target_id" id="restoreId"><input type="hidden" name="recovery_request_id" id="restoreRequestId" value="<?= $focusRequestId ?>"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-arrow-counterclockwise text-success"></i> Restore & Unlock Account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p>Restore access for <strong id="restoreUsername"></strong>?</p><p class="text-muted small">Clears failed-login lockouts and activates the account. The current password remains unchanged.</p><label class="form-label">Remarks</label><textarea name="security_reason" class="form-control" maxlength="255"></textarea></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success"><i class="bi bi-arrow-counterclockwise"></i> Restore Access</button></div></form></div></div></div>

<!-- Deactivate -->
<div class="modal fade" id="deactivateModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="deactivate_account"><input type="hidden" name="target_id" id="deactivateId"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-x text-secondary"></i> Deactivate Account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p>Deactivate <strong id="deactivateUsername"></strong> and invalidate its existing sessions?</p><label class="form-label">Reason</label><textarea name="security_reason" class="form-control" maxlength="255" required></textarea></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-outline-secondary"><i class="bi bi-person-x"></i> Deactivate</button></div></form></div></div></div>

<!-- Access -->
<div class="modal fade" id="accessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <input type="hidden" name="action" value="update_access_level">
        <input type="hidden" name="target_id" id="accessId">
        <div class="modal-header"><div><h5 class="modal-title"><i class="bi bi-gear text-primary"></i> Change Access Level</h5><div class="small text-muted">Update permissions for <strong id="accessUsername"></strong>.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Access Level</label><select name="access_level" id="accessLevelSelect" class="form-select" required></select></div>
          <div id="accessLevelGuide" class="access-level-guide mb-3"></div>
          <label class="form-label">Reason for Change</label>
          <textarea name="security_reason" class="form-control" maxlength="255" required placeholder="Example: Staff assignment changed, temporary monitoring access, or approved role update."></textarea>
          <div class="form-text">Saving invalidates the account's existing sessions so the new permission takes effect securely.</div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save Access Level</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="delete_account"><input type="hidden" name="delete_id" id="deleteId"><div class="modal-header"><h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Permanent Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="alert alert-danger small">Use Deactivate for normal staff changes. Permanent deletion may be blocked by linked records.</div><p>Delete account <strong id="deleteUsername"></strong>?</p><div class="form-check"><input class="form-check-input" type="checkbox" name="purge_logs" id="purgeLogs" value="1"><label class="form-check-label text-danger small" for="purgeLogs">Also remove activity-log entries for this account</label></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Permanently Delete</button></div></form></div></div></div>

<script>
(function(){
  'use strict';

  function byId(id){ return document.getElementById(id); }

  const manageAccountModal=byId('manageAccountModal');
  const manageActionIds=['manageViewDetails','manageHardReset','manageStatusAction','manageAccess','manageDelete'];

  function copyManageDataset(source,target){
    if(!source || !target)return;
    ['id','name','username','email','role','assignment','level','accessLabel','status','statusLabel','locked','failedAttempts','lastLogin','passwordChanged','lastReset','emailAlerts'].forEach(function(key){
      if(source.dataset[key]!==undefined)target.dataset[key]=source.dataset[key];
    });
  }

  if(manageAccountModal){
    manageAccountModal.addEventListener('show.bs.modal',function(event){
      const button=event.relatedTarget;
      if(!button)return;
      const name=button.dataset.name||button.dataset.username||'Account';
      const username=button.dataset.username||'';
      const roleLabels={department:'Department Account',staff:'Branch Account'};
      const assignment=button.dataset.assignment||'Not assigned';
      const statusLabel=button.dataset.statusLabel||'Active';
      byId('manageAccountAvatar').textContent=name.charAt(0).toUpperCase();
      byId('manageAccountName').textContent=name;
      byId('manageAccountMeta').textContent='@'+username+' · '+(roleLabels[button.dataset.role]||'Account')+' · '+assignment;
      const statusBadge=byId('manageAccountStatus');
      statusBadge.textContent=statusLabel;
      statusBadge.className='badge ms-auto '+(statusLabel.toLowerCase()==='active'?'bg-success':'bg-warning text-dark');
      manageActionIds.forEach(function(id){copyManageDataset(button,byId(id));});
      const activityLink=byId('manageActivityLink');
      if(activityLink)activityLink.href='activity_log.php?user='+encodeURIComponent(username);

      const requiresRestore=(button.dataset.status!=='active'||button.dataset.locked==='1'||Number(button.dataset.failedAttempts||0)>0);
      const statusAction=byId('manageStatusAction');
      if(statusAction){
        statusAction.dataset.manageTarget=requiresRestore?'#restoreModal':'#deactivateModal';
        byId('manageStatusActionTitle').textContent=requiresRestore?'Restore / Unlock':'Deactivate Account';
        byId('manageStatusActionText').textContent=requiresRestore?'Restore access, clear lockouts, and preserve the existing password.':'Temporarily block access without deleting records.';
        byId('manageStatusActionIcon').className='manage-action-icon '+(requiresRestore?'text-success':'text-secondary');
        byId('manageStatusActionIcon').innerHTML=requiresRestore?'<i class="bi bi-arrow-counterclockwise"></i>':'<i class="bi bi-person-x"></i>';
      }
    });

    manageActionIds.forEach(function(id){
      const action=byId(id);
      if(!action)return;
      action.addEventListener('click',function(){
        const targetSelector=action.dataset.manageTarget;
        if(!targetSelector)return;
        const targetModal=document.querySelector(targetSelector);
        if(!targetModal)return;
        const currentInstance=bootstrap.Modal.getOrCreateInstance(manageAccountModal);
        manageAccountModal.addEventListener('hidden.bs.modal',function openTarget(){
          manageAccountModal.removeEventListener('hidden.bs.modal',openTarget);
          bootstrap.Modal.getOrCreateInstance(targetModal).show(action);
        });
        currentInstance.hide();
      });
    });
  }

  function bindModal(modalId,idField,nameField,extra){
    const modal=byId(modalId);
    if(!modal)return;
    modal.addEventListener('show.bs.modal',function(event){
      const button=event.relatedTarget;
      if(!button)return;
      const idElement=byId(idField);
      const nameElement=byId(nameField);
      if(idElement) idElement.value=button.dataset.id||'';
      if(nameElement) nameElement.textContent=button.dataset.username||'';
      if(extra)extra(button);
    });
  }

  bindModal('hardResetModal','hardResetId','hardResetUsername');
  bindModal('restoreModal','restoreId','restoreUsername');
  bindModal('deactivateModal','deactivateId','deactivateUsername');
  bindModal('deleteModal','deleteId','deleteUsername');

  const accessGuides = {
    limited: '<strong>Limited Access</strong><span>Global read access to all workspaces, Operations Center, Workspace Tools, Records, notifications, SLA, reports, analytics, and Chat across every branch and department. Ticket records cannot be changed and Chat is read-only.</span>',
    branch_access: '<strong>Branch Access</strong><span>Standard branch operations: Delivery Dashboard and active deliveries; New Request/Request Tickets; New Service/Service Tickets; Action Center, branch hub tools, Workspace Tools, Records Center, Universal Search, Chat, and notifications. Archives, analytics, and SLA are hidden.</span>',
    department_access: '<strong>Department Access</strong><span>Standard department operations with the same navigation limits as Branch Access, scoped to the assigned department. Archives, analytics, and SLA are hidden.</span>',
    large: '<strong>Large Access</strong><span>Create and update tickets, post comments, use Chat, and view notifications. Operations Center, Workspace Tools, Records, SLA, archives, and Request/Service dashboards are hidden.</span>',
    medium: '<strong>Medium Access</strong><span>Create and update tickets, post comments, and use Chat. Workspaces, Operations Center, Workspace Tools, Records, notifications, and SLA are hidden.</span>',
    small: '<strong>Small Access</strong><span>Create and update active tickets only. Request and Service dashboards, archives, comments, Chat, notifications, Operations Center, Workspace Tools, Records, and SLA are hidden.</span>',
    view_only: '<strong>View-Only Access</strong><span>Retains the existing monitoring experience: dashboards, tickets, Operations Center, Workspace Tools, Records, Chat, notifications, SLA, and reports are visible within the assigned scope, but ticket records cannot be changed.</span>'
  };

  function setAccessOptions(role, selectedLevel){
    const select=byId('accessLevelSelect');
    const guide=byId('accessLevelGuide');
    if(!select || !guide)return;
    const scopedLevel=role==='staff' ? 'branch_access' : 'department_access';
    const scopedLabel=role==='staff' ? 'Branch Access' : 'Department Access';
    const options=[
      {value:scopedLevel,label:scopedLabel},
      {value:'limited',label:'Limited Access — Global View'},
      {value:'large',label:'Large Access'},
      {value:'medium',label:'Medium Access'},
      {value:'small',label:'Small Access'},
      {value:'view_only',label:'View-Only Access'}
    ];
    select.innerHTML='';
    options.forEach(function(option){
      const element=document.createElement('option');
      element.value=option.value;
      element.textContent=option.label;
      select.appendChild(element);
    });
    let normalized=selectedLevel;
    if(normalized==='full') normalized=scopedLevel;
    if(normalized==='branch_access' && role!=='staff') normalized='department_access';
    if(normalized==='department_access' && role==='staff') normalized='branch_access';
    select.value=options.some(function(option){return option.value===normalized;}) ? normalized : scopedLevel;
    function renderGuide(){ guide.innerHTML=accessGuides[select.value] || ''; }
    select.onchange=renderGuide;
    renderGuide();
  }

  bindModal('accessModal','accessId','accessUsername',function(button){
    setAccessOptions(button.dataset.role||'staff',button.dataset.level||(button.dataset.role==='department'?'department_access':'branch_access'));
  });

  const detailsModal=byId('accountDetailsModal');
  if(detailsModal){
    detailsModal.addEventListener('show.bs.modal',function(event){
      const button=event.relatedTarget;
      if(!button)return;
      const roleLabels={admin:'MIS Administrator',department:'Department Account',staff:'Branch Account'};
      const name=button.dataset.name||'Account';
      byId('detailAvatar').textContent=name.charAt(0).toUpperCase();
      byId('detailName').textContent=name;
      byId('detailUsername').textContent='@'+(button.dataset.username||'');
      byId('detailEmail').textContent=button.dataset.email||'Not provided';
      byId('detailEmailAlerts').textContent=button.dataset.emailAlerts||'Disabled';
      byId('detailRole').textContent=roleLabels[button.dataset.role]||button.dataset.role||'Account';
      byId('detailAssignment').textContent=button.dataset.assignment||'Not assigned';
      byId('detailAccess').textContent=button.dataset.accessLabel||'—';
      byId('detailStatus').textContent=button.dataset.statusLabel||'—';
      byId('detailStatus').className='badge ms-auto '+((button.dataset.statusLabel||'').toLowerCase()==='active'?'bg-success':'bg-warning text-dark');
      byId('detailLastLogin').textContent=button.dataset.lastLogin||'—';
      byId('detailPasswordChanged').textContent=button.dataset.passwordChanged||'—';
      byId('detailLastReset').textContent=button.dataset.lastReset||'—';
      byId('detailActivityLink').href='activity_log.php?user='+encodeURIComponent(button.dataset.username||'');
    });
  }

  const generate=byId('generateTemporaryPassword');
  if(generate){
    generate.addEventListener('click',function(){
      const alphabet='ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
      const bytes=new Uint32Array(14);
      window.crypto.getRandomValues(bytes);
      let password='';
      bytes.forEach(function(value){password+=alphabet[value%alphabet.length];});
      byId('temporaryPassword').value=password;
      byId('confirmTemporaryPassword').value=password;
    });
  }

  const search=byId('accountSearch');
  const roleFilter=byId('accountRoleFilter');
  const statusFilter=byId('accountStatusFilter');
  const accessFilter=byId('accountAccessFilter');
  const resetButton=byId('resetAccountFilters');
  const resultCount=byId('accountResultCount');
  const rows=Array.from(document.querySelectorAll('.account-row'));
  const emptyRow=byId('accountEmptyRow');

  function applyAccountFilters(){
    const term=(search?.value||'').trim().toLowerCase();
    const role=roleFilter?.value||'';
    const status=statusFilter?.value||'';
    const access=accessFilter?.value||'';
    let visible=0;
    rows.forEach(function(row){
      const matchesTerm=!term || (row.dataset.search||'').includes(term);
      const matchesRole=!role || row.dataset.role===role;
      const matchesStatus=!status || row.dataset.status===status;
      const matchesAccess=!access || row.dataset.access===access;
      const show=matchesTerm && matchesRole && matchesStatus && matchesAccess;
      row.classList.toggle('d-none',!show);
      if(show)visible++;
    });
    if(emptyRow)emptyRow.classList.toggle('d-none',visible!==0);
    if(resultCount)resultCount.textContent=visible+' account'+(visible===1?'':'s')+' shown';
  }

  [search,roleFilter,statusFilter,accessFilter].forEach(function(element){
    if(element)element.addEventListener(element===search?'input':'change',applyAccountFilters);
  });
  if(resetButton){
    resetButton.addEventListener('click',function(){
      if(search)search.value='';
      if(roleFilter)roleFilter.value='';
      if(statusFilter)statusFilter.value='';
      if(accessFilter)accessFilter.value='';
      applyAccountFilters();
      if(search)search.focus();
    });
  }

  <?php if ($focusUserId > 0): ?>
  const focusRow=byId('user-<?= (int)$focusUserId ?>');
  if(focusRow)focusRow.scrollIntoView({behavior:'smooth',block:'center'});
  <?php endif; ?>
  <?php if ($focusAction === 'hard_reset' && $focusUserId > 0): ?>
  const resetActionButton=document.querySelector('[data-bs-target="#hardResetModal"][data-id="<?= (int)$focusUserId ?>"]');
  if(resetActionButton)setTimeout(function(){resetActionButton.click();},250);
  <?php elseif ($focusAction === 'restore' && $focusUserId > 0): ?>
  const restoreActionButton=document.querySelector('[data-bs-target="#restoreModal"][data-id="<?= (int)$focusUserId ?>"]');
  if(restoreActionButton)setTimeout(function(){restoreActionButton.click();},250);
  <?php endif; ?>
})();
</script>

<?php require_once 'includes/footer.php'; ?>
