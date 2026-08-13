<?php
/* =====================================================================
   FILE: login.php
   PURPOSE: Username/password login with temporary lockout and MIS-based
            account recovery. Email is never used to reset access.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';

if (isset($_SESSION['id'])) {
    header('Location: feed.php');
    exit();
}

$error = '';
$notice = '';
$username = trim((string)($_POST['username'] ?? ''));
$reason = trim((string)($_GET['reason'] ?? ''));
$reasonMessages = [
    'session_reset' => 'Your previous session was ended by an MIS security reset. Sign in using the latest password provided by MIS.',
    'account_inactive' => 'This account is inactive. Contact the MIS administrator to restore access.',
    'account_missing' => 'The account is no longer available. Contact the MIS administrator.',
    'password_changed' => 'Password changed successfully. Sign in using your new password.',
    'emergency_recovered' => 'MIS emergency recovery completed. Sign in using the new password, then rotate the emergency recovery key.',
];
if (isset($reasonMessages[$reason])) {
    $notice = $reasonMessages[$reason];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');

    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Refresh the page and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $securityReady = auth_user_column_exists($conn, 'auth_version')
            && auth_user_column_exists($conn, 'force_password_change')
            && auth_user_column_exists($conn, 'failed_login_attempts')
            && auth_user_column_exists($conn, 'last_failed_login_at')
            && auth_user_column_exists($conn, 'locked_until');

        $fields = 'id, username, full_name, password, role, branch, department, account_status';
        if (auth_user_column_exists($conn, 'access_level')) {
            $fields .= ', access_level';
        }
        if ($securityReady) {
            $fields .= ', auth_version, force_password_change, failed_login_attempts, locked_until';
        }

        $stmt = $conn->prepare("SELECT {$fields} FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $error = 'Invalid username or password.';
        } elseif (($user['account_status'] ?? 'active') !== 'active') {
            $error = 'This account is inactive. Contact the MIS administrator for account restoration.';
        } else {
            $isLocked = false;
            if ($securityReady && !empty($user['locked_until'])) {
                $lockedTimestamp = strtotime((string)$user['locked_until']);
                if ($lockedTimestamp !== false && $lockedTimestamp > time()) {
                    $isLocked = true;
                } else {
                    $clearExpired = $conn->prepare(
                        'UPDATE users SET failed_login_attempts = 0, locked_until = NULL WHERE id = ?'
                    );
                    $clearExpired->bind_param('i', $user['id']);
                    $clearExpired->execute();
                    $clearExpired->close();
                    $user['failed_login_attempts'] = 0;
                    $user['locked_until'] = null;
                }
            }

            if ($isLocked) {
                $error = 'This account is temporarily locked after repeated failed logins. Contact MIS or try again later.';
            } elseif (password_verify($password, (string)$user['password'])) {
                session_regenerate_id(true);
                $_SESSION['id'] = (int)$user['id'];
                $_SESSION['username'] = (string)$user['username'];
                $_SESSION['full_name'] = trim((string)$user['full_name']) !== '' ? (string)$user['full_name'] : (string)$user['username'];
                $_SESSION['role'] = (string)$user['role'];
                $_SESSION['branch'] = (string)$user['branch'];
                $_SESSION['department'] = (string)($user['department'] ?? '');
                $_SESSION['access_level'] = auth_effective_access_level($conn, (string)($user['access_level'] ?? 'limited'), (string)$user['role']);
                if ($securityReady) {
                    $_SESSION['auth_version'] = max(1, (int)($user['auth_version'] ?? 1));
                }

                if ($securityReady) {
                    $loginUpdate = $conn->prepare(
                        'UPDATE users
                         SET last_login = NOW(), failed_login_attempts = 0,
                             last_failed_login_at = NULL, locked_until = NULL
                         WHERE id = ?'
                    );
                } else {
                    $loginUpdate = $conn->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
                }
                $loginUpdate->bind_param('i', $user['id']);
                $loginUpdate->execute();
                $loginUpdate->close();

                log_activity($conn, 'login', $user['username'], 'Logged in successfully');

                if ($securityReady && (int)($user['force_password_change'] ?? 0) === 1) {
                    header('Location: change_password.php?required=1');
                } else {
                    header('Location: feed.php');
                }
                exit();
            } else {
                if ($securityReady) {
                    $currentAttempts = max(0, (int)($user['failed_login_attempts'] ?? 0));
                    $newAttempts = $currentAttempts + 1;
                    $lockAccount = $newAttempts >= 5;

                    if ($lockAccount) {
                        $update = $conn->prepare(
                            'UPDATE users
                             SET failed_login_attempts = ?, last_failed_login_at = NOW(),
                                 locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                             WHERE id = ?'
                        );
                        $update->bind_param('ii', $newAttempts, $user['id']);
                    } else {
                        $update = $conn->prepare(
                            'UPDATE users
                             SET failed_login_attempts = ?, last_failed_login_at = NOW()
                             WHERE id = ?'
                        );
                        $update->bind_param('ii', $newAttempts, $user['id']);
                    }
                    $update->execute();
                    $update->close();

                    if ($lockAccount && $currentAttempts < 5) {
                        $targetName = account_security_display_name($user);
                        $assignment = account_security_assignment($user);
                        $message = "Security alert: {$targetName} (@{$user['username']}) from {$assignment} was temporarily locked after repeated failed password attempts.";
                        notify_mis_admins_of_account_event(
                            $conn,
                            (int)$user['id'],
                            $message,
                            'account_locked'
                        );
                        record_account_security_event(
                            $conn,
                            (int)$user['id'],
                            null,
                            'account_locked',
                            'Temporarily locked for 15 minutes after five failed login attempts.'
                        );
                    }
                }

                $error = 'Invalid username or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ArgentSphere | SilverWorks — Sign In</title>
  <link rel="icon" type="image/svg+xml" href="assets/icon-192.svg?v=2">
  <link rel="alternate icon" href="assets/icon-192.svg?v=2">
  <link href="assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
  <link href="assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet">
  <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local">
  <style>
    :root {
      --page-bg: #ffffff;
      --surface: #ffffff;
      --story-bg: #f7f9fd;
      --border: #d8dee8;
      --text: #111827;
      --muted: #64748b;
      --primary: #1467e8;
      --primary-dark: #0d55c6;
      --soft-blue: #eff6ff;
    }
    *, *::before, *::after {
      box-sizing: border-box;
      animation: none !important;
      transition: none !important;
    }
    html, body { min-height: 100%; }
    body {
      min-height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
      background: var(--page-bg);
      color: var(--text);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    a { color: inherit; }
    .auth-main {
      min-height: 0;
      flex: 1 0 auto;
      display: grid;
      grid-template-columns: minmax(0, 1fr) 520px;
      border-bottom: 1px solid var(--border);
    }
    .story-panel {
      min-width: 0;
      min-height: 690px;
      display: grid;
      grid-template-rows: auto minmax(360px, 1fr) auto;
      gap: 10px;
      padding: 34px 40px 38px;
      overflow: hidden;
      border-right: 1px solid var(--border);
      background: var(--story-bg);
    }
    .brand-lockup { display: inline-flex; align-items: center; gap: 12px; width: fit-content; }
    .brand-lockup img { width: 46px; height: 46px; display: block; }
    .brand-lockup strong {
      display: block;
      margin: 0;
      color: var(--primary-dark);
      font-size: 1.03rem;
      font-weight: 800;
      letter-spacing: .045em;
    }
    .brand-lockup span {
      display: block;
      margin-top: 1px;
      color: var(--muted);
      font-size: .76rem;
    }
    .hero-stage { min-height: 0; display: flex; align-items: center; justify-content: center; }
    .hero-stage img {
      width: min(73%, 680px);
      max-height: 61vh;
      display: block;
      object-fit: contain;
      filter: drop-shadow(0 22px 30px rgba(30, 64, 175, .08));
    }
    .story-message { max-width: 470px; }
    .story-message h1 {
      margin: 0;
      color: #101828;
      font-size: clamp(2.45rem, 3.3vw, 3.55rem);
      font-weight: 760;
      letter-spacing: -.05em;
      line-height: 1.02;
    }
    .story-message h1 span { color: var(--primary); }
    .story-message p {
      max-width: 410px;
      margin: 15px 0 0;
      color: var(--muted);
      font-size: .96rem;
      line-height: 1.6;
    }
    .signin-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 42px;
      background: var(--surface);
    }
    .signin-wrap { width: min(100%, 392px); }
    .mobile-brand { display: none; }
    .signin-header { margin-bottom: 25px; }
    .signin-header .eyebrow {
      display: block;
      margin-bottom: 8px;
      color: var(--primary-dark);
      font-size: .75rem;
      font-weight: 750;
      letter-spacing: .075em;
      text-transform: uppercase;
    }
    .signin-header h2 {
      margin: 0;
      color: var(--text);
      font-size: 1.55rem;
      font-weight: 740;
      letter-spacing: -.025em;
    }
    .signin-header p { margin: 7px 0 0; color: var(--muted); font-size: .9rem; }
    .alert { margin-bottom: 16px; border: 1px solid transparent; border-radius: 10px; font-size: .86rem; }
    .input-label {
      display: block;
      margin-bottom: 7px;
      color: #334155;
      font-size: .83rem;
      font-weight: 650;
    }
    .input-group-text,
    .form-control,
    .password-toggle {
      min-height: 52px;
      background: #fff;
      border-color: #cfd6e1;
    }
    .input-group-text {
      border-right: 0;
      color: #718096;
      padding-inline: 15px 12px;
    }
    .form-control { border-left: 0; padding-left: 4px; font-size: .91rem; }
    .form-control::placeholder { color: #8894a7; }
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: none;
    }
    .input-group:focus-within {
      border-radius: .375rem;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, .14);
    }
    .input-group:focus-within .input-group-text,
    .input-group:focus-within .password-toggle { border-color: var(--primary); }
    .password-toggle {
      border-left: 0;
      color: #64748b;
      padding-inline: 14px;
    }
    .password-toggle:hover,
    .password-toggle:focus { background: var(--soft-blue); color: var(--primary-dark); }
    .btn-login {
      min-height: 50px;
      border: 1px solid var(--primary);
      border-radius: 10px;
      background: var(--primary);
      font-size: .92rem;
      font-weight: 700;
    }
    .btn-login:hover,
    .btn-login:focus { background: var(--primary-dark); border-color: var(--primary-dark); }
    .forgot-link {
      display: block;
      width: fit-content;
      margin: 15px auto 0;
      color: var(--primary-dark);
      font-size: .84rem;
      font-weight: 600;
      text-decoration: none;
    }
    .forgot-link:hover,
    .forgot-link:focus { text-decoration: underline; }
    .support-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 30px 0 20px;
      color: #94a3b8;
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .06em;
    }
    .support-divider::before,
    .support-divider::after { content: ""; flex: 1; height: 1px; background: #e3e8ef; }
    .btn-recovery {
      min-height: 46px;
      border: 1px solid var(--primary);
      border-radius: 10px;
      color: var(--primary-dark);
      background: #fff;
      font-size: .88rem;
      font-weight: 700;
    }
    .btn-recovery:hover,
    .btn-recovery:focus { color: #fff; border-color: var(--primary); background: var(--primary); }
    .emergency-link {
      display: block;
      width: fit-content;
      margin: 15px auto 0;
      color: var(--primary-dark);
      font-size: .8rem;
      font-weight: 600;
      text-decoration: none;
    }
    .emergency-link:hover,
    .emergency-link:focus { text-decoration: underline; }
    .security-note {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      margin-top: 28px;
      color: var(--muted);
      font-size: .76rem;
    }
    .auth-footer {
      min-height: 78px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      padding: 18px 40px;
      color: #748297;
      background: #fff;
      font-size: .76rem;
    }
    .auth-footer strong { color: #475569; font-weight: 700; }
    .footer-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px 18px; }
    @media (min-width: 821px) and (min-height: 768px) {
      html, body { height: 100%; }
      body { overflow: hidden; }
      .auth-main { flex: 1 1 auto; }
      .story-panel { min-height: 0; }
    }
    @media (max-width: 1120px) {
      .auth-main { grid-template-columns: minmax(0, 1fr) 460px; }
      .story-panel { padding-inline: 30px; }
      .hero-stage img { width: min(84%, 610px); }
      .signin-panel { padding-inline: 34px; }
    }
    @media (max-width: 820px) {
      .auth-main { display: block; }
      .story-panel {
        min-height: auto;
        display: block;
        padding: 22px 24px 28px;
        border-right: 0;
        border-bottom: 1px solid var(--border);
      }
      .brand-lockup { margin-bottom: 24px; }
      .hero-stage { display: none; }
      .story-message { max-width: 560px; }
      .story-message h1 { font-size: clamp(2rem, 8vw, 2.8rem); }
      .story-message p { margin-top: 10px; }
      .signin-panel { padding: 38px 24px 44px; }
      .auth-footer { align-items: flex-start; padding-inline: 24px; }
    }
    @media (max-width: 560px) {
      .story-panel { display: none; }
      .signin-panel { min-height: calc(100vh - 96px); align-items: flex-start; padding: 28px 20px 38px; }
      .mobile-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 38px; }
      .mobile-brand img { width: 42px; height: 42px; }
      .mobile-brand strong { display: block; color: var(--primary-dark); font-size: .96rem; letter-spacing: .04em; }
      .mobile-brand span { display: block; color: var(--muted); font-size: .72rem; }
      .signin-header h2 { font-size: 1.42rem; }
      .auth-footer { min-height: 96px; display: block; padding: 18px 20px; text-align: center; }
      .footer-meta { justify-content: center; margin-top: 8px; }
    }
  </style>
</head>
<body>
  <main class="auth-main">
    <section class="story-panel" aria-labelledby="storyTitle">
      <div class="brand-lockup">
        <img src="assets/logo-mark.svg?v=2" alt="ArgentSphere logo">
        <div>
          <strong>ARGENTSPHERE</strong>
          <span>SilverWorks workspace</span>
        </div>
      </div>

      <div class="hero-stage">
        <img src="assets/login-workspace-hero.webp?v=1" alt="SilverWorks team collaborating through the ArgentSphere workspace">
      </div>

      <div class="story-message">
        <h1 id="storyTitle">One workspace.<br>Every request <span>in sync.</span></h1>
        <p>Keep SilverWorks teams connected across tickets, approvals, deliveries, and daily operations.</p>
      </div>
    </section>

    <section class="signin-panel" aria-labelledby="signinTitle">
      <div class="signin-wrap">
        <div class="mobile-brand">
          <img src="assets/logo-mark.svg?v=2" alt="ArgentSphere logo">
          <div><strong>ARGENTSPHERE</strong><span>SilverWorks workspace</span></div>
        </div>

        <header class="signin-header">
          <span class="eyebrow">Secure workspace</span>
          <h2 id="signinTitle">Sign in to ArgentSphere</h2>
          <p>Use your assigned SilverWorks account.</p>
        </header>

      <?php if ($notice !== ''): ?>
        <div class="alert alert-info py-2 px-3" role="status"><?= htmlspecialchars($notice) ?></div>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 px-3" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="mb-3">
          <label class="input-label" for="usernameField">Username</label>
          <div class="input-group">
            <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
            <input type="text" id="usernameField" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required autofocus autocomplete="username" placeholder="Enter your username">
          </div>
        </div>
        <div class="mb-4">
          <label class="input-label" for="passwordField">Password</label>
          <div class="input-group">
            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
            <input type="password" id="passwordField" name="password" class="form-control" required autocomplete="current-password" placeholder="Enter your password">
            <button class="btn password-toggle" type="button" id="togglePassword" aria-label="Show password" title="Show password">
              <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
          Sign in
        </button>
      </form>

      <a class="forgot-link" href="account_recovery_request.php">Forgot password or account locked?</a>

      <div class="support-divider"><span>Account support</span></div>

      <a href="account_recovery_request.php" class="btn btn-recovery w-100">Request account recovery</a>
      <a class="emergency-link" href="mis_emergency_recovery.php">Administrator emergency recovery</a>

      <div class="security-note">
        <i class="bi bi-shield-check" aria-hidden="true"></i>
        <span>Authorized SilverWorks accounts only</span>
      </div>
      </div>
    </section>
  </main>

  <footer class="auth-footer">
    <div><strong>ArgentSphere</strong> &copy; <?= date('Y') ?> SilverWorks</div>
    <div class="footer-meta">
      <span>Ticketing WorkDesk System</span>
      <span>Secure internal access</span>
    </div>
  </footer>

<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js?v=5.1.1-local"></script>
<script>
(function(){
  const passwordField = document.getElementById('passwordField');
  const toggleButton = document.getElementById('togglePassword');
  if (passwordField && toggleButton) {
    toggleButton.addEventListener('click', function () {
      const isPassword = passwordField.getAttribute('type') === 'password';
      passwordField.setAttribute('type', isPassword ? 'text' : 'password');
      const icon = toggleButton.querySelector('i');
      if (icon) {
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
      }
      const label = isPassword ? 'Hide password' : 'Show password';
      toggleButton.setAttribute('aria-label', label);
      toggleButton.setAttribute('title', label);
    });
  }
})();
</script>
</body>
</html>
