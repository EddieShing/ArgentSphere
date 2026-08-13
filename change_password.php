<?php
/* =====================================================================
   FILE: change_password.php
   PURPOSE: Mandatory password change after an MIS hard reset or initial
            temporary password. The temporary password is never emailed.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';
require_login();

$userId = (int)current_user_id();
$error = '';

$fields = 'id, username, full_name, password, role, branch, department';
if (auth_user_column_exists($conn, 'force_password_change')) {
    $fields .= ', force_password_change';
}
if (auth_user_column_exists($conn, 'auth_version')) {
    $fields .= ', auth_version';
}
$stmt = $conn->prepare("SELECT {$fields} FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    auth_end_session('account_missing');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } else {
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if (!account_security_password_is_acceptable($newPassword)) {
            $error = 'Use a password with at least 8 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Password confirmation does not match.';
        } elseif (password_verify($newPassword, (string)$user['password'])) {
            $error = 'Choose a new password that is different from the temporary or previous password.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $securityReady = auth_user_column_exists($conn, 'force_password_change')
                && auth_user_column_exists($conn, 'auth_version')
                && auth_user_column_exists($conn, 'password_changed_at')
                && auth_user_column_exists($conn, 'password_changed_by')
                && auth_user_column_exists($conn, 'failed_login_attempts')
                && auth_user_column_exists($conn, 'last_failed_login_at')
                && auth_user_column_exists($conn, 'locked_until');

            if ($securityReady) {
                $update = $conn->prepare(
                    'UPDATE users
                     SET password = ?, force_password_change = 0,
                         password_changed_at = NOW(), password_changed_by = ?,
                         failed_login_attempts = 0, last_failed_login_at = NULL,
                         locked_until = NULL, auth_version = auth_version + 1
                     WHERE id = ?'
                );
                $update->bind_param('sii', $hash, $userId, $userId);
            } else {
                $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                $update->bind_param('si', $hash, $userId);
            }

            if ($update->execute()) {
                $update->close();

                if ($securityReady) {
                    $versionStmt = $conn->prepare('SELECT auth_version FROM users WHERE id = ?');
                    $versionStmt->bind_param('i', $userId);
                    $versionStmt->execute();
                    $versionRow = $versionStmt->get_result()->fetch_assoc();
                    $versionStmt->close();
                    $_SESSION['auth_version'] = max(1, (int)($versionRow['auth_version'] ?? 1));
                }

                $displayName = account_security_display_name($user);
                $assignment = account_security_assignment($user);
                record_account_security_event(
                    $conn,
                    $userId,
                    $userId,
                    'forced_password_completed',
                    'The account completed the required password change after an MIS reset or temporary password.'
                );
                log_activity(
                    $conn,
                    'required_password_change',
                    $user['username'],
                    'Completed the mandatory password change after an MIS-controlled reset.'
                );

                if (($user['role'] ?? '') !== 'admin') {
                    notify_mis_admins_of_account_event(
                        $conn,
                        $userId,
                        "Security notice: {$displayName} (@{$user['username']}) from {$assignment} completed the required password change at " . date('M d, Y g:i A') . ".",
                        'account_password_changed',
                        $userId
                    );
                }

                $_SESSION['ticket_success'] = 'Your password was changed successfully.';
                header('Location: dashboard.php?password_changed=1');
                exit();
            }

            $error = 'The password could not be changed. Please contact MIS.';
            $update->close();
        }
    }
}

$pageTitle = 'Required Password Change';
require_once 'includes/header.php';
?>

<div class="row justify-content-center py-4">
  <div class="col-lg-6 col-xl-5">
    <div class="card p-4 shadow-sm">
      <div class="text-center mb-3">
        <div class="rounded-circle bg-warning-subtle text-warning-emphasis d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
          <i class="bi bi-shield-lock fs-2"></i>
        </div>
        <h4 class="mb-1">Create Your New Password</h4>
        <p class="text-muted mb-0">MIS restored or initialized this account using a temporary password. Set a private password before continuing.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="alert alert-info small">
        <strong>Account:</strong> <?= htmlspecialchars(account_security_display_name($user)) ?>
        <span class="text-muted">(@<?= htmlspecialchars($user['username']) ?>)</span><br>
        Password and restoration requests are reviewed by MIS. Your saved email may receive notifications, but it cannot reset the account automatically.
      </div>

      <form method="POST" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="new_password" class="form-control" minlength="8" required autocomplete="new-password">
          <div class="form-text">Minimum of 8 characters.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" minlength="8" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-check-circle"></i> Save New Password
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
