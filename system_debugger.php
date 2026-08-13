<?php
/* =====================================================================
   FILE: system_debugger.php
   PURPOSE: Auto-debugger / go-live health check for ArgentSphere.

   WHAT THIS DOES
   - Verifies protected application files against the official SHA-256
     release manifest and displays the build-time PHP syntax result.
   - Flags dangerous one-time setup files that are still publicly
     reachable (create_admin.php, create_database.php, migrate_*.php,
     run_all_migrations.php, create_table.php) — these must be removed
     or blocked before the site goes live.
   - Confirms uploads/.htaccess is still in place and denying direct
     access to uploaded files.
   - Confirms the database connection works and that the core tables
     exist.
   - Confirms upload folders are writable by the web server.
   - Confirms session cookies are configured with httponly / samesite.
   - Confirms display_errors is off (so PHP errors never leak to end
     users) and that error logging is actually going somewhere.
   - Writes a timestamped report to logs/system_debugger.log every run,
     so you have a history of checks even if no one is watching the
     screen.

   ACCESS: Full MIS Admin only. This file intentionally requires an
   authenticated administrator session. It performs read-only health
   checks, verifies the release manifest, and never executes shell
   commands or displays database passwords.
===================================================================== */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/schema_repair.php';
require_admin();

// ---------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------

/** @var array<int, array{level:string, area:string, message:string}> */
$findings = [];
$schemaRepairNeeded = false;
$schemaRepairSuccess = (string)($_SESSION['schema_repair_success'] ?? '');
$schemaRepairError = (string)($_SESSION['schema_repair_error'] ?? '');
unset($_SESSION['schema_repair_success'], $_SESSION['schema_repair_error']);

function debugger_report(array &$findings, string $level, string $area, string $message): void {
    $findings[] = ['level' => $level, 'area' => $area, 'message' => $message];
}

function debugger_db_column_exists(mysqli $connection, string $table, string $column): bool {
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
        return false;
    }
    $escapedColumn = $connection->real_escape_string($column);
    $result = $connection->query("SHOW COLUMNS FROM `{$table}` LIKE '{$escapedColumn}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

// ---------------------------------------------------------------------
// 1. Release integrity and build-time syntax proof
//
// Production pages never invoke shell commands. The release process runs
// automated PHP syntax validation before packaging and stores SHA-256 hashes
// in a private, web-denied manifest. This page verifies those hashes without
// shell_exec/exec.
// ---------------------------------------------------------------------
$root = __DIR__;
$manifestPath = $root . '/config/release_manifest.php';
if (!is_file($manifestPath)) {
    debugger_report($findings, 'critical', 'Release integrity', 'The release integrity manifest is missing. Re-upload the official ArgentSphere release package.');
} else {
    $releaseManifest = require $manifestPath;
    if (!is_array($releaseManifest) || !is_array($releaseManifest['files'] ?? null)) {
        debugger_report($findings, 'critical', 'Release integrity', 'The release integrity manifest is invalid. Re-upload the official release package.');
    } else {
        $missingIntegrityFiles = [];
        $changedIntegrityFiles = [];
        $verifiedIntegrityFiles = 0;
        foreach ($releaseManifest['files'] as $relativePath => $expectedHash) {
            if (!is_string($relativePath) || !is_string($expectedHash)
                || str_contains($relativePath, '..') || str_starts_with($relativePath, '/')) {
                $changedIntegrityFiles[] = '[invalid manifest entry]';
                continue;
            }
            $absolutePath = $root . '/' . str_replace('\\', '/', $relativePath);
            if (!is_file($absolutePath)) {
                $missingIntegrityFiles[] = $relativePath;
                continue;
            }
            $actualHash = hash_file('sha256', $absolutePath);
            if (!is_string($actualHash) || !hash_equals($expectedHash, $actualHash)) {
                $changedIntegrityFiles[] = $relativePath;
                continue;
            }
            $verifiedIntegrityFiles++;
        }
        if ($missingIntegrityFiles) {
            debugger_report($findings, 'critical', 'Release integrity', 'Missing protected release file(s): ' . implode(', ', array_slice($missingIntegrityFiles, 0, 10)) . (count($missingIntegrityFiles) > 10 ? ', …' : '') . '.');
        }
        if ($changedIntegrityFiles) {
            debugger_report($findings, 'critical', 'Release integrity', 'Modified or corrupted protected file(s): ' . implode(', ', array_slice($changedIntegrityFiles, 0, 10)) . (count($changedIntegrityFiles) > 10 ? ', …' : '') . '. Review the change or restore the official release.');
        }
        if (!$missingIntegrityFiles && !$changedIntegrityFiles) {
            debugger_report($findings, 'ok', 'Release integrity', "Verified {$verifiedIntegrityFiles} protected files against the official SHA-256 release manifest.");
        }
        $lintCount = (int)($releaseManifest['php_lint_count'] ?? 0);
        $buildDate = (string)($releaseManifest['generated_at'] ?? 'unknown');
        if ($lintCount > 0) {
            debugger_report($findings, 'ok', 'Syntax', "The release package records {$lintCount} PHP files passing build-time syntax validation ({$buildDate}). Runtime shell execution is intentionally disabled.");
        } else {
            debugger_report($findings, 'warn', 'Syntax', 'The release manifest does not contain a build-time PHP lint result. Rebuild using the official release process.');
        }
    }
}

// ---------------------------------------------------------------------
// 2. Leftover setup / migration scripts still present inside the web root
// ---------------------------------------------------------------------
$dangerousSetupFiles = [
    'create_database.php' => 'Local/CLI database bootstrap helper. Keep it outside the public web root after setup.',
    'create_table.php'    => 'Creates the initial schema. Should not be reachable after first setup.',
    'create_admin.php'    => 'CLI-only first-administrator bootstrap. Keep it outside the public web root after setup.',
    'run_all_migrations.php' => 'Runs every database migration in sequence. It can alter the live schema and should be removed after deployment.',
    'mis_emergency_recovery.php' => 'Intentionally kept — this is the offline admin recovery flow and is meant to stay live (it is already rate-limited and keyed). Not a bug, just listed for awareness.',
];
foreach ($dangerousSetupFiles as $file => $why) {
    $path = $root . DIRECTORY_SEPARATOR . $file;
    if (is_file($path)) {
        if ($file === 'mis_emergency_recovery.php') {
            debugger_report($findings, 'info', 'Setup files', "{$file} is present. {$why}");
            continue;
        }
        debugger_report($findings, 'critical', 'Setup files', "{$file} is still present and present inside the web root. {$why} Delete it (or move it outside the web root) before going live.");
    }
}
// migrate_v*.php files as a group
$migrations = glob($root . DIRECTORY_SEPARATOR . 'migrate_v*.php') ?: [];
if ($migrations) {
    $names = array_map('basename', $migrations);
    debugger_report(
        $findings,
        'critical',
        'Setup files',
        count($migrations) . ' migration file(s) are still present inside the web root (' . implode(', ', array_slice($names, 0, 5)) . (count($names) > 5 ? ', …' : '') . '). Each one can alter your live database schema when invoked by an authorized administrator. Delete this batch, or move them outside the web root, once your database is fully migrated.'
    );
}

// ---------------------------------------------------------------------
// 3. Runtime safeguards and local front-end dependencies
// ---------------------------------------------------------------------
$requiredSafeguards = [
    'includes/runtime_guard.php' => 'Central runtime error guard',
    'assets/native-charts.js' => 'Local dashboard/report chart renderer',
    'logs/.htaccess' => 'Private runtime log protection',
    'LOCAL_SETUP/base_database.sql' => 'Latest bundled database baseline',
];
foreach ($requiredSafeguards as $relativePath => $label) {
    $absolutePath = $root . '/' . $relativePath;
    if (!is_file($absolutePath) || filesize($absolutePath) === 0) {
        debugger_report($findings, 'critical', 'Runtime safeguards', "{$label} is missing or empty ({$relativePath}). Restore it from the official release package.");
    } else {
        debugger_report($findings, 'ok', 'Runtime safeguards', "{$label} is installed.");
    }
}

$logsProtection = $root . '/logs/.htaccess';
if (is_file($logsProtection)) {
    $logsRules = (string)file_get_contents($logsProtection);
    if (!str_contains($logsRules, 'Require all denied') && !str_contains($logsRules, 'Deny from all')) {
        debugger_report($findings, 'critical', 'Runtime safeguards', 'logs/.htaccess does not appear to block direct access to private error logs.');
    }
}
if (!is_dir($root . '/logs') || !is_writable($root . '/logs')) {
    debugger_report($findings, 'critical', 'Runtime safeguards', 'The logs directory is missing or not writable. Runtime PHP errors cannot be recorded safely.');
} else {
    debugger_report($findings, 'ok', 'Runtime safeguards', 'The private logs directory is writable.');
}

$legacyChartReferences = [];
foreach (['dashboard.php', 'reports_analytics.php'] as $chartPage) {
    $chartSource = @file_get_contents($root . '/' . $chartPage);
    if (is_string($chartSource) && (str_contains($chartSource, 'google.charts') || str_contains($chartSource, 'google.visualization'))) {
        $legacyChartReferences[] = $chartPage;
    }
}
if ($legacyChartReferences) {
    debugger_report($findings, 'critical', 'Dashboard charts', 'Legacy Google Charts dependency remains in: ' . implode(', ', $legacyChartReferences) . '. Offline or restricted networks may show blank charts.');
} else {
    debugger_report($findings, 'ok', 'Dashboard charts', 'Dashboard and analytics charts use the bundled local renderer; no Google Charts runtime dependency was found.');
}

// ---------------------------------------------------------------------
// 4. Upload directory protection
// ---------------------------------------------------------------------
$htaccessPath = $root . '/uploads/.htaccess';
if (!is_file($htaccessPath)) {
    debugger_report($findings, 'critical', 'File uploads', 'uploads/.htaccess is missing. Without it, uploaded files (including ticket attachments) may be directly downloadable by URL, bypassing all ticket permission checks. Restore this file immediately.');
} else {
    $contents = (string)file_get_contents($htaccessPath);
    if (!str_contains($contents, 'Require all denied') && !str_contains($contents, 'Deny from all')) {
        debugger_report($findings, 'critical', 'File uploads', 'uploads/.htaccess exists but does not appear to deny direct access. Check it has not been edited.');
    } else {
        debugger_report($findings, 'ok', 'File uploads', 'uploads/.htaccess is present and denies direct access, as expected.');
    }
    debugger_report($findings, 'info', 'File uploads', 'Note: the .htaccess deny rule only works if the live server runs Apache with mod_authz_core/mod_access_compat enabled and AllowOverride set to honor .htaccess. On Nginx, this rule does nothing — you must add an equivalent "location /uploads/ { deny all; }" block to the Nginx server config instead.');
}

// Writability of upload dirs
foreach (['uploads/tickets', 'uploads/work_tickets', 'uploads/chat', 'uploads/profile_pictures'] as $rel) {
    $dir = $root . '/' . $rel;
    if (!is_dir($dir)) {
        debugger_report($findings, 'warn', 'File uploads', "{$rel} does not exist yet — it will be created automatically on first upload, but confirm the web server user can create directories here.");
    } elseif (!is_writable($dir)) {
        debugger_report($findings, 'critical', 'File uploads', "{$rel} is not writable by the web server process. Ticket/chat/profile uploads will fail. Fix ownership/permissions (e.g. chown to the web server user, chmod 755).");
    } else {
        debugger_report($findings, 'ok', 'File uploads', "{$rel} exists and is writable.");
    }
}

// ---------------------------------------------------------------------
// 5. Database connectivity + core table check
// ---------------------------------------------------------------------
if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_errno) {
    debugger_report($findings, 'critical', 'Database', 'Could not obtain a working database connection.');
} else {
    $databaseName = 'unknown';
    $databaseResult = $conn->query('SELECT DATABASE()');
    if ($databaseResult instanceof mysqli_result) {
        $databaseRow = $databaseResult->fetch_row();
        $databaseName = (string)($databaseRow[0] ?? 'unknown');
    }
    debugger_report($findings, 'ok', 'Database', 'Connected to database "' . $databaseName . '" successfully.');

    $coreTables = ['users', 'tickets', 'ticket_attachments', 'notifications', 'activity_logs', 'work_tickets', 'work_ticket_comments', 'work_ticket_attachments', 'ticket_feedback', 'ticket_mentions', 'recurring_ticket_schedules', 'recurring_ticket_runs', 'feed_posts', 'feed_post_likes', 'feed_comments'];
    $missing = [];
    foreach ($coreTables as $table) {
        $escaped = $conn->real_escape_string($table);
        $res = $conn->query("SHOW TABLES LIKE '{$escaped}'");
        if (!$res || $res->num_rows === 0) {
            $missing[] = $table;
        }
    }
    if ($missing) {
        debugger_report($findings, 'critical', 'Database', 'Missing expected core table(s): ' . implode(', ', $missing) . '. Repair the database from the bundled LOCAL_SETUP/base_database.sql baseline before going live.');
    } else {
        debugger_report($findings, 'ok', 'Database', 'All core tables are present.');
    }

    $requiredColumns = [
        'users' => ['access_level', 'profile_picture', 'account_status', 'last_login'],
        'tickets' => ['delivery_batch_no', 'hub_branch', 'receiving_check_status', 'assigned_to_user_id', 'assigned_to_name', 'archive_request_status'],
        'work_tickets' => ['assigned_to_user_id', 'assigned_to_name', 'recurring_schedule_id', 'origin_kind', 'completed_at'],
        'branch_locations' => ['is_delivery_hub', 'hub_notes'],
    ];
    $missingColumns = [];
    foreach ($requiredColumns as $table => $columns) {
        if (in_array($table, $missing, true)) {
            continue;
        }
        $tableCheck = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");
        if (!($tableCheck instanceof mysqli_result) || $tableCheck->num_rows === 0) {
            $missingColumns[] = $table . '.[table missing]';
            continue;
        }
        foreach ($columns as $column) {
            if (!debugger_db_column_exists($conn, $table, $column)) {
                $missingColumns[] = $table . '.' . $column;
            }
        }
    }
    if ($missingColumns) {
        debugger_report($findings, 'critical', 'Database schema', 'Missing required column(s): ' . implode(', ', array_slice($missingColumns, 0, 16)) . (count($missingColumns) > 16 ? ', …' : '') . '. Use the bundled database repair/baseline before enabling affected modules.');
    } else {
        debugger_report($findings, 'ok', 'Database schema', 'Required workflow, assignment, profile, hub, and productivity columns are present.');
    }

    if (!in_array('work_tickets', $missing, true)) {
        if (argent_work_rejection_schema_ready($conn)) {
            debugger_report($findings, 'ok', 'Ticket rejection workflow', 'Request and Service tickets have the dedicated Rejected status and complete rejection audit fields.');
        } else {
            $schemaRepairNeeded = true;
            debugger_report($findings, 'warn', 'Ticket rejection workflow', 'The existing database still uses compatibility mode for Request/Service rejection. Tickets remain rejectable and notifications still work, but run the Safe Schema Repair below to store Rejected as a dedicated audited status.');
        }
        if (argent_work_2log_schema_ready($conn)) {
            debugger_report($findings, 'ok', '2LOG Request routing', 'Request Tickets can store the selected 2LOG department/service and structured department-specific details.');
        } else {
            $schemaRepairNeeded = true;
            debugger_report($findings, 'warn', '2LOG Request routing', 'Request Tickets are running in compatibility mode. Run the Safe Schema Repair to store 2LOG service and structured field data in dedicated columns.');
        }
    }

    // Warn if using the XAMPP default credentials against what looks like a
    // real (non-localhost) deployment.
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    $looksLive = $host !== '' && !preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/i', $host);
    global $dbUser, $dbPass;
    if ($looksLive && isset($dbUser) && $dbUser === 'root' && ($dbPass ?? '') === '') {
        debugger_report($findings, 'critical', 'Database', "This request came in on host \"{$host}\" (not localhost) but the database is still using the default XAMPP root account with a blank password. Create a dedicated, least-privilege MySQL user and password for production and set them via the ARGENTSPHERE_DB_* environment variables or config/database.php.");
    }
}

// ---------------------------------------------------------------------
// 6. Runtime / php.ini posture
// ---------------------------------------------------------------------
$displayErrors = filter_var(ini_get('display_errors'), FILTER_VALIDATE_BOOLEAN);
if ($displayErrors) {
    debugger_report($findings, 'critical', 'PHP config', 'display_errors is ON. On a live server this can leak file paths, SQL, and stack traces to visitors whenever something goes wrong. Set display_errors = Off in php.ini (or via ini_set at the very top of a bootstrap file) and rely on the error log instead.');
} else {
    debugger_report($findings, 'ok', 'PHP config', 'display_errors is off — good, PHP errors will not be shown to visitors.');
}

$logErrors = filter_var(ini_get('log_errors'), FILTER_VALIDATE_BOOLEAN);
debugger_report($findings, $logErrors ? 'ok' : 'warn', 'PHP config', $logErrors
    ? 'log_errors is on — PHP runtime errors are being captured to the error log for debugging.'
    : 'log_errors is off. Turn it on so runtime errors are captured somewhere instead of disappearing silently.');

$phpVersion = PHP_VERSION;
debugger_report($findings, version_compare($phpVersion, '8.1.0', '>=') ? 'ok' : 'warn', 'PHP config', "Running PHP {$phpVersion}." . (version_compare($phpVersion, '8.1.0', '>=') ? '' : ' This codebase uses modern PHP syntax (typed properties, union types) — PHP 8.1+ is recommended.'));

foreach (['mysqli', 'mbstring', 'fileinfo'] as $ext) {
    debugger_report($findings, extension_loaded($ext) ? 'ok' : 'critical', 'PHP config', "Extension \"{$ext}\": " . (extension_loaded($ext) ? 'loaded.' : 'MISSING — required for core ArgentSphere functions.'));
}

if (extension_loaded('gd')) {
    debugger_report($findings, 'ok', 'PHP config', 'Extension "gd": loaded. Optional server-side image processing is available.');
} else {
    debugger_report($findings, 'info', 'PHP config', 'Extension "gd": not loaded. This is not a go-live blocker because ArgentSphere validates uploaded images using built-in file metadata and getimagesize(); it does not resize or render images with GD.');
}

if (extension_loaded('zip') && class_exists('ZipArchive')) {
    debugger_report($findings, 'ok', 'PHP config', 'Extension "zip": loaded. ZIP, DOCX, XLSX, and PPTX attachment inspection is available.');
} else {
    debugger_report($findings, 'info', 'PHP config', 'Extension "zip": not loaded. This is not a core-system blocker. ZIP, DOCX, XLSX, and PPTX uploads are safely disabled until ZipArchive is enabled; PDF, images, TXT, CSV, XLS, and other supported non-ZIP attachments remain available.');
}

// ---------------------------------------------------------------------
// 7. Session cookie hardening
// ---------------------------------------------------------------------
$cookieParams = session_get_cookie_params();
if (empty($cookieParams['httponly'])) {
    debugger_report($findings, 'critical', 'Session', 'Session cookie is not marked HttpOnly — JavaScript could read it, making session theft via XSS easier.');
} else {
    debugger_report($findings, 'ok', 'Session', 'Session cookie is HttpOnly.');
}
$sameSite = strtolower((string)($cookieParams['samesite'] ?? ''));
if ($sameSite !== 'strict') {
    debugger_report($findings, 'warn', 'Session', 'Session cookie SameSite is "' . ($sameSite ?: 'unset') . '". Production policy expects SameSite=Strict.');
} else {
    debugger_report($findings, 'ok', 'Session', 'Session cookie uses SameSite=Strict.');
}
$isHttpsNow = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443');
if ($isHttpsNow && empty($cookieParams['secure'])) {
    debugger_report($findings, 'warn', 'Session', 'Site is being served over HTTPS but the session cookie is not marked Secure.');
} elseif (!$isHttpsNow) {
    debugger_report($findings, 'info', 'Session', 'This request is not HTTPS. On the live domain, ArgentSphere must be served over HTTPS only — login credentials and session cookies must never travel over plain HTTP.');
} else {
    debugger_report($findings, 'ok', 'Session', 'Session cookie is Secure and the request is HTTPS.');
}

// ---------------------------------------------------------------------
// 8. Write today's findings to a log file for an audit trail
// ---------------------------------------------------------------------
$logDir = $root . '/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logLine = '[' . date('Y-m-d H:i:s') . '] ';
$counts = ['critical' => 0, 'warn' => 0, 'ok' => 0, 'info' => 0];
foreach ($findings as $f) {
    $counts[$f['level']] = ($counts[$f['level']] ?? 0) + 1;
}
$logLine .= "critical={$counts['critical']} warn={$counts['warn']} ok={$counts['ok']} info={$counts['info']} run_by=" . (string)current_username();
if (is_dir($logDir) && is_writable($logDir)) {
    @file_put_contents($logDir . '/system_debugger.log', $logLine . "\n", FILE_APPEND | LOCK_EX);
}

// ---------------------------------------------------------------------
// Render report
// ---------------------------------------------------------------------
$levelOrder = ['critical' => 0, 'warn' => 1, 'ok' => 2, 'info' => 3];
usort($findings, fn($a, $b) => $levelOrder[$a['level']] <=> $levelOrder[$b['level']]);

$pageTitle = 'System Debugger';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ArgentSphere | SilverWorks — System Debugger</title>
<link href="assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
  <link href="assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local">
<style>
body{background:#212529;color:#e9ecef;}
.card{border:0;}
.badge-critical{background:#dc3545;}
.badge-warn{background:#fd7e14;}
.badge-ok{background:#198754;}
.badge-info{background:#0d6efd;}
.finding{border-left:4px solid transparent;padding:.6rem .9rem;margin-bottom:.5rem;border-radius:.35rem;background:#2b3035;}
.finding.critical{border-left-color:#dc3545;}
.finding.warn{border-left-color:#fd7e14;}
.finding.ok{border-left-color:#198754;}
.finding.info{border-left-color:#0d6efd;}
.repair-card{background:#2b3035;border:1px solid #495057;color:#f8f9fa;}
</style>
</head>
<body>
<div class="container py-4">
  <div class="d-flex align-items-center gap-2 mb-3">
    <i class="bi bi-bug-fill fs-2 text-warning"></i>
    <div>
      <h1 class="h3 mb-0">ArgentSphere System Debugger</h1>
      <div class="text-muted small">Run at <?= htmlspecialchars(date('Y-m-d H:i:s')) ?> by <?= htmlspecialchars((string)current_username()) ?></div>
    </div>
  </div>

  <div class="row g-2 mb-4">
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><div class="fs-3 fw-bold text-danger"><?= (int)$counts['critical'] ?></div><div class="small">Critical</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><div class="fs-3 fw-bold text-warning"><?= (int)$counts['warn'] ?></div><div class="small">Warnings</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><div class="fs-3 fw-bold text-success"><?= (int)$counts['ok'] ?></div><div class="small">Passed</div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3 text-center"><div class="fs-3 fw-bold text-info"><?= (int)$counts['info'] ?></div><div class="small">Info</div></div></div>
  </div>

  <?php if ($counts['critical'] > 0): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> This system is <strong>not ready</strong> to go live — <?= (int)$counts['critical'] ?> critical issue(s) found below must be fixed first.</div>
  <?php else: ?>
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> No critical issues found. Review warnings below before launch.</div>
  <?php endif; ?>

  <?php if ($schemaRepairSuccess !== ''): ?>
    <div class="alert alert-success"><i class="bi bi-database-check"></i> <?= htmlspecialchars($schemaRepairSuccess) ?></div>
  <?php endif; ?>
  <?php if ($schemaRepairError !== ''): ?>
    <div class="alert alert-danger"><i class="bi bi-database-x"></i> <?= htmlspecialchars($schemaRepairError) ?></div>
  <?php endif; ?>

  <?php if ($schemaRepairNeeded): ?>
    <div class="card repair-card p-3 mb-3">
      <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
          <div class="fw-bold"><i class="bi bi-wrench-adjustable-circle text-warning me-1"></i> Safe Request Ticket Schema Upgrade</div>
          <div class="small text-light-emphasis mt-1">Adds the dedicated Rejected audit fields plus 2LOG service and department-specific detail columns. The repair is additive and does not delete tickets, comments, attachments, users, or Delivery records.</div>
        </div>
        <form method="post" action="system_schema_repair.php" class="m-0" onsubmit="return confirm('Create a database backup first. Run the safe additive schema repair now?');">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <button type="submit" class="btn btn-warning text-nowrap"><i class="bi bi-database-gear"></i> Run Safe Schema Repair</button>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <?php foreach ($findings as $f): ?>
    <div class="finding <?= htmlspecialchars($f['level']) ?>">
      <span class="badge badge-<?= htmlspecialchars($f['level']) ?> text-uppercase"><?= htmlspecialchars($f['level']) ?></span>
      <strong class="ms-1"><?= htmlspecialchars($f['area']) ?>:</strong>
      <?= htmlspecialchars($f['message']) ?>
    </div>
  <?php endforeach; ?>

  <div class="mt-4">
    <a href="dashboard.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>
</body>
</html>
