<?php
/* =====================================================================
   FILE: logout.php
   PURPOSE: Destroys the session, shows a simple sign-out page,
            and redirects back to login.
===================================================================== */

session_start();
require_once "db.php";
require_once "includes/activity_logger.php";

$displayName = trim((string)($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'));
$username = trim((string)($_SESSION['username'] ?? ''));

if (isset($_SESSION["id"])) {
    log_activity($conn, "logout", $username, "Logged out");
}

$_SESSION = array();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="4;url=login.php">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ArgentSphere | SilverWorks — Signed Out</title>
  <link rel="icon" type="image/svg+xml" href="assets/icon-192.svg?v=2">
  <link rel="alternate icon" href="assets/icon-192.svg?v=2">
  <link href="assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
  <link href="assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet">
  <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local">
  <style>
    :root {
      --page-bg: #f4f7fb;
      --surface: #ffffff;
      --border: #dfe5ee;
      --text: #172033;
      --muted: #64748b;
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --soft-blue: #eff6ff;
    }
    *, *::before, *::after {
      box-sizing: border-box;
      animation: none !important;
      transition: none !important;
    }
    body {
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
      background: var(--page-bg);
      color: var(--text);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    }
    .logout-shell { width: min(100%, 430px); }
    .logout-card {
      padding: 36px 34px;
      text-align: center;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      box-shadow: 0 12px 32px rgba(15, 23, 42, .08);
    }
    .brand-mini { display: flex; align-items: center; justify-content: center; gap: 9px; margin-bottom: 28px; }
    .brand-mini img { width: 34px; height: 34px; }
    .brand-mini span { color: var(--primary-dark); font-size: .98rem; font-weight: 750; letter-spacing: .04em; }
    .status-icon {
      width: 64px;
      height: 64px;
      display: grid;
      place-items: center;
      margin: 0 auto 18px;
      border-radius: 50%;
      background: var(--soft-blue);
      color: var(--primary);
      font-size: 1.75rem;
    }
    h1 { margin: 0 0 9px; font-size: 1.7rem; font-weight: 720; letter-spacing: -.025em; }
    .subtitle { max-width: 340px; margin: 0 auto 18px; color: var(--muted); line-height: 1.55; font-size: .94rem; }
    .user-name { margin: 0 0 22px; color: #334155; font-size: .88rem; font-weight: 650; }
    .btn-primary {
      width: 100%;
      min-height: 48px;
      border-color: var(--primary);
      background: var(--primary);
      font-weight: 650;
    }
    .btn-primary:hover,
    .btn-primary:focus { border-color: var(--primary-dark); background: var(--primary-dark); }
    .redirect-note { margin: 14px 0 0; color: var(--muted); font-size: .8rem; }
    .footer-note { margin: 18px 0 0; text-align: center; color: #748297; font-size: .8rem; }
    @media (max-width: 480px) {
      body { align-items: flex-start; padding: 18px 12px; }
      .logout-card { padding: 30px 20px; border-radius: 14px; }
    }
  </style>
</head>
<body>
  <div class="logout-shell">
    <main class="logout-card">
      <div class="brand-mini">
        <img src="assets/logo-mark.svg?v=2" alt="ArgentSphere logo">
        <span>ARGENTSPHERE</span>
      </div>
      <div class="status-icon" aria-hidden="true">
        <i class="bi bi-check-lg"></i>
      </div>
      <h1>You're signed out</h1>
      <p class="subtitle">Your session has ended safely. You can sign in again whenever you're ready.</p>
      <p class="user-name"><?= htmlspecialchars($displayName) ?></p>
      <a class="btn btn-primary" href="login.php">Back to sign in</a>
      <p class="redirect-note">You will be redirected to sign in shortly.</p>
    </main>
    <p class="footer-note">&copy; <?= date('Y') ?> ArgentSphere</p>
  </div>
</body>
</html>
