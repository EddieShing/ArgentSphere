<?php
/* =====================================================================
   FILE: account_recovery_request.php
   PURPOSE: Public, MIS-reviewed password reset and account restoration
            request form. This page never resets an account automatically.
===================================================================== */
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/recovery_helper.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';

if (isset($_SESSION['id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$submitted = false;
$usernameValue = '';
$emailValue = '';
$typeValue = 'password_reset';
$reasonValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValue = trim((string)($_POST['username'] ?? ''));
    $emailValue = trim((string)($_POST['email'] ?? ''));
    $typeValue = trim((string)($_POST['request_type'] ?? 'password_reset'));
    $reasonValue = trim((string)($_POST['reason'] ?? ''));

    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'The request expired. Refresh the page and try again.';
    } elseif (!recovery_table_exists($conn)) {
        $error = 'Account recovery is not ready. Ask MIS to run the v16 database migration.';
    } elseif ($usernameValue === '' || $emailValue === '') {
        $error = 'Enter the account username and registered email address.';
    } elseif (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (!in_array($typeValue, ['password_reset', 'restore_access', 'password_and_restore'], true)) {
        $error = 'Select a valid recovery request type.';
    } elseif (strlen($reasonValue) > 500) {
        $error = 'The reason must not exceed 500 characters.';
    } else {
        // Generic completion prevents account enumeration.
        $stmt = $conn->prepare(
            "SELECT id, username, full_name, email, role, branch, department, account_status
             FROM users WHERE LOWER(username) = LOWER(?) AND LOWER(email) = LOWER(?) LIMIT 1"
        );
        $stmt->bind_param('ss', $usernameValue, $emailValue);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user) {
            $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
            $userId = (int)$user['id'];

            $recent = $conn->prepare(
                "SELECT COUNT(*) AS total FROM account_recovery_requests
                 WHERE (user_id = ? OR requested_ip = ?)
                   AND created_at >= (NOW() - INTERVAL 30 MINUTE)"
            );
            $recent->bind_param('is', $userId, $ip);
            $recent->execute();
            $recentCount = (int)($recent->get_result()->fetch_assoc()['total'] ?? 0);
            $recent->close();

            $open = recovery_open_request_for_user($conn, $userId);
            if (!$open && $recentCount < 3) {
                $insert = $conn->prepare(
                    "INSERT INTO account_recovery_requests
                        (user_id, request_type, request_email, reason, status, requested_ip)
                     VALUES (?, ?, ?, ?, 'pending', ?)"
                );
                $insert->bind_param('issss', $userId, $typeValue, $emailValue, $reasonValue, $ip);
                if ($insert->execute()) {
                    $requestId = (int)$insert->insert_id;
                    $display = account_security_display_name($user);
                    $assignment = account_security_assignment($user);
                    $message = "Account recovery request #{$requestId}: {$display} (@{$user['username']}) from {$assignment} requested "
                        . strtolower(recovery_request_type_label($typeValue)) . '. MIS review is required.';
                    notify_mis_admins_of_account_event($conn, $userId, $message, 'account_recovery_request');
                    record_account_security_event(
                        $conn,
                        $userId,
                        null,
                        'recovery_requested',
                        recovery_request_type_label($typeValue) . ' requested from the public recovery form.'
                    );
                    // The requester gets an email copy even when the account is inactive.
                    if (function_exists('argent_queue_email_to_address')) {
                        argent_queue_email_to_address(
                            $conn,
                            $userId,
                            $emailValue,
                            'ArgentSphere Recovery Request Received',
                            "Recovery request #{$requestId} is pending MIS review. No password has been changed yet.",
                            'account_recovery_request'
                        );
                    }
                }
                $insert->close();
            }
        }

        $submitted = true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ArgentSphere | SilverWorks — Account Recovery Request</title>
  <link href="assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
  <link href="assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet">
  <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local">
  <style>body{min-height:100vh;background:#f4f6f9}.recovery-card{max-width:720px;margin:auto;border:0;box-shadow:0 4px 18px rgba(0,0,0,.1)}</style>
</head>
<body>
<div class="container py-5">
  <div class="card recovery-card p-4 p-md-5">
    <div class="text-center mb-4">
      <i class="bi bi-life-preserver fs-1 text-primary"></i>
      <h1 class="h3 mt-2">Password / Account Restoration Request</h1>
      <p class="text-muted mb-0">Requests are reviewed by the MIS Administrator. This form does not automatically reset any account.</p>
    </div>

    <?php if ($submitted): ?>
      <div class="alert alert-success">
        <strong>Request received.</strong> When the account information matches, MIS will receive an under-review notification. Follow your company verification process before accepting a temporary password.
      </div>
      <a href="login.php" class="btn btn-primary w-100"><i class="bi bi-arrow-left"></i> Return to Login</a>
    <?php else: ?>
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" maxlength="80" required value="<?= htmlspecialchars($usernameValue) ?>"></div>
          <div class="col-md-6"><label class="form-label">Registered Email Address</label><input type="email" name="email" class="form-control" maxlength="190" required value="<?= htmlspecialchars($emailValue) ?>"></div>
          <div class="col-12"><label class="form-label">Request Type</label><select name="request_type" class="form-select" required>
            <?php foreach (['password_reset','restore_access','password_and_restore'] as $type): ?><option value="<?= $type ?>" <?= $typeValue === $type ? 'selected' : '' ?>><?= htmlspecialchars(recovery_request_type_label($type)) ?></option><?php endforeach; ?>
          </select></div>
          <div class="col-12"><label class="form-label">Reason / Verification Note</label><textarea name="reason" class="form-control" rows="4" maxlength="500" placeholder="Example: Staff replacement, forgotten password, or account locked after failed attempts."><?= htmlspecialchars($reasonValue) ?></textarea></div>
        </div>
        <div class="alert alert-warning small mt-3"><i class="bi bi-shield-lock"></i> MIS must verify the requester through an approved company process before hard reset or restoration. Never include a password in this form.</div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-send"></i> Submit for MIS Review</button>
        <a href="login.php" class="btn btn-link w-100 mt-2">Back to Login</a>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
