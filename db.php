<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/runtime_guard.php';
/* =====================================================================
   FILE: db.php
   PURPOSE: Environment-aware, production-safe mysqli connection.
===================================================================== */

/** @return never */
function argentsphere_database_failure(string $publicMessage, string $privateMessage, bool $isLocal): void
{
    error_log('[ArgentSphere] ' . $privateMessage);
    http_response_code(503);

    if (!$isLocal) {
        exit($publicMessage);
    }

    $safeDetail = htmlspecialchars($privateMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $hasSetupAssistant = is_file(__DIR__ . '/localhost_setup.php');
    $setupAction = $hasSetupAssistant
        ? '<a class="btn" href="localhost_setup.php">Open Localhost Setup Assistant</a>'
        : '<p><strong>Next step:</strong> Import the ArgentSphere SQL database in phpMyAdmin, or use the separate Localhost Setup package.</p>';
    header('Content-Type: text/html; charset=UTF-8');
    exit('<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>ArgentSphere | SilverWorks — Local Database Setup</title>'
        . '<style>body{font-family:Arial,sans-serif;background:#f4f7fb;margin:0;color:#172033}'
        . '.wrap{max-width:760px;margin:64px auto;padding:24px}.card{background:#fff;border:1px solid #dbe3ef;'
        . 'border-radius:16px;padding:28px;box-shadow:0 12px 35px rgba(25,45,80,.08)}h1{margin-top:0}'
        . 'code{background:#eef2f7;padding:2px 6px;border-radius:5px}.detail{padding:14px;background:#fff4e5;'
        . 'border:1px solid #f4ca84;border-radius:10px;overflow-wrap:anywhere}.btn{display:inline-block;margin-top:14px;'
        . 'padding:11px 16px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:8px;font-weight:700}'
        . 'li{margin:8px 0}</style></head><body><main class="wrap"><section class="card">'
        . '<h1>Local database connection needs setup</h1>'
        . '<p>ArgentSphere is running, but XAMPP could not connect to the expected local MySQL database.</p>'
        . '<div class="detail"><strong>Local diagnostic:</strong><br>' . $safeDetail . '</div>'
        . '<ol><li>Start <strong>Apache</strong> and <strong>MySQL</strong> in XAMPP.</li>'
        . '<li>Open the local setup assistant when it is included in your package.</li>'
        . '<li>Create/import <code>silverworks_login</code>, then reload ArgentSphere.</li></ol>'
        . $setupAction
        . '</section></main></body></html>');
}

$configFile = __DIR__ . '/config/database.php';
$config = is_file($configFile) ? require $configFile : [];
if (!is_array($config)) {
    $config = [];
}

$httpHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
$hostWithoutPort = preg_replace('/:\d+$/', '', $httpHost) ?: $httpHost;
$explicitEnvironment = strtolower(trim((string)(getenv('ARGENTSPHERE_ENV') ?: '')));

$isLocalWebHost = $hostWithoutPort === 'localhost'
    || $hostWithoutPort === '127.0.0.1'
    || $hostWithoutPort === '[::1]'
    || $hostWithoutPort === '::1'
    || str_ends_with($hostWithoutPort, '.test')
    || str_ends_with($hostWithoutPort, '.local');

if ($explicitEnvironment === 'local') {
    $isLocalEnvironment = true;
} elseif ($explicitEnvironment === 'production') {
    $isLocalEnvironment = false;
} elseif (PHP_SAPI === 'cli') {
    // Safer default for cron/CLI on a live server. Local CLI may set
    // ARGENTSPHERE_ENV=local explicitly when needed.
    $isLocalEnvironment = false;
} else {
    $isLocalEnvironment = $isLocalWebHost;
}

$profile = [];
if ($isLocalEnvironment) {
    $localOverrideFile = __DIR__ . '/config/database.local.php';
    if (is_file($localOverrideFile)) {
        $localOverride = require $localOverrideFile;
        if (is_array($localOverride)) {
            $profile = $localOverride;
        }
    }

    if (!$profile) {
        $profile = isset($config['local']) && is_array($config['local'])
            ? $config['local']
            : [
                'host' => 'localhost',
                'port' => 3306,
                'database' => 'silverworks_login',
                'username' => 'root',
                'password' => '',
                'charset' => 'utf8mb4',
            ];
    }
} else {
    // Supports both the new profile format and older flat config files.
    $profile = isset($config['production']) && is_array($config['production'])
        ? $config['production']
        : $config;
}

$host = (string)(getenv('ARGENTSPHERE_DB_HOST') ?: ($profile['host'] ?? 'localhost'));
$port = (int)(getenv('ARGENTSPHERE_DB_PORT') ?: ($profile['port'] ?? 3306));
$dbUser = (string)(getenv('ARGENTSPHERE_DB_USER') ?: ($profile['username'] ?? ($isLocalEnvironment ? 'root' : '')));
$dbPass = (string)(getenv('ARGENTSPHERE_DB_PASS') !== false
    ? getenv('ARGENTSPHERE_DB_PASS')
    : ($profile['password'] ?? ''));
$dbName = (string)(getenv('ARGENTSPHERE_DB_NAME') ?: ($profile['database'] ?? 'silverworks_login'));
$charset = (string)($profile['charset'] ?? 'utf8mb4');

$credentialText = strtolower($dbName . ' ' . $dbUser . ' ' . $dbPass);
$hasPlaceholderCredential = str_contains($credentialText, 'cpanelprefix')
    || str_contains($credentialText, 'change_me')
    || str_contains($credentialText, 'replace_with')
    || str_contains($credentialText, 'your_database')
    || str_contains($credentialText, 'your_username');

if (!$isLocalEnvironment && ($dbUser === 'root' || $dbPass === '' || $hasPlaceholderCredential)) {
    argentsphere_database_failure(
        'ArgentSphere database configuration is incomplete. Contact MIS.',
        'Live database credentials are missing, insecure, or still contain placeholders.',
        false
    );
}

if (!class_exists('mysqli') || !function_exists('mysqli_report')) {
    argentsphere_database_failure(
        'ArgentSphere requires the PHP mysqli extension. Contact the hosting administrator.',
        'Required PHP mysqli extension is not enabled.',
        $isLocalEnvironment
    );
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $dbUser, $dbPass, $dbName, $port);
if ($conn->connect_error) {
    argentsphere_database_failure(
        'The system is temporarily unavailable. Please try again shortly, or contact MIS if this continues.',
        'DB connection failed for ' . $dbUser . '@' . $host . ':' . $port . '/' . $dbName . ': ' . $conn->connect_error,
        $isLocalEnvironment
    );
}

if (!$conn->set_charset($charset)) {
    argentsphere_database_failure(
        'The system database encoding could not be initialized. Contact MIS.',
        'Unable to set database charset ' . $charset . ': ' . $conn->error,
        $isLocalEnvironment
    );
}
