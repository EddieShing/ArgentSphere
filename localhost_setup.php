<?php
declare(strict_types=1);
/* =====================================================================
   ArgentSphere localhost/XAMPP setup assistant.
   This page is intentionally unavailable on live domains.
===================================================================== */

$httpHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
$hostWithoutPort = preg_replace('/:\d+$/', '', $httpHost) ?: $httpHost;
$remoteAddress = (string)($_SERVER['REMOTE_ADDR'] ?? '');
$isLocalHost = in_array($hostWithoutPort, ['localhost', '127.0.0.1', '[::1]', '::1'], true)
    || str_ends_with($hostWithoutPort, '.test')
    || str_ends_with($hostWithoutPort, '.local');
$isLocalAddress = $remoteAddress === ''
    || in_array($remoteAddress, ['127.0.0.1', '::1'], true);

if (!$isLocalHost || !$isLocalAddress) {
    http_response_code(404);
    exit('Not found.');
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('ARGENTSPHERELOCALSETUP');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

if (!isset($_SESSION['local_setup_csrf']) || !is_string($_SESSION['local_setup_csrf'])) {
    $_SESSION['local_setup_csrf'] = bin2hex(random_bytes(32));
}

/** @return array{ok:bool,message:string} */
function local_setup_test_server(string $host, int $port, string $username, string $password): array
{
    if (!class_exists('mysqli')) {
        return ['ok' => false, 'message' => 'PHP mysqli extension is not enabled.'];
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = @new mysqli($host, $username, $password, '', $port);
    if ($connection->connect_error) {
        return ['ok' => false, 'message' => $connection->connect_error];
    }
    $versionResult = $connection->query('SELECT VERSION()');
    $version = $versionResult ? (string)($versionResult->fetch_row()[0] ?? 'unknown') : 'unknown';
    $connection->close();
    return ['ok' => true, 'message' => 'Connected to MySQL/MariaDB ' . $version . '.'];
}

function local_setup_table_exists(mysqli $connection, string $table): bool
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) {
        return false;
    }
    $escaped = $connection->real_escape_string($table);
    $result = $connection->query("SHOW TABLES LIKE '{$escaped}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

function local_setup_column_exists(mysqli $connection, string $table, string $column): bool
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
        return false;
    }
    $escaped = $connection->real_escape_string($column);
    $result = $connection->query("SHOW COLUMNS FROM `{$table}` LIKE '{$escaped}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

function local_setup_index_exists(mysqli $connection, string $table, string $index): bool
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $index)) {
        return false;
    }
    $escaped = $connection->real_escape_string($index);
    $result = $connection->query("SHOW INDEX FROM `{$table}` WHERE Key_name = '{$escaped}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

function local_setup_import_sql(mysqli $connection, string $sqlFile): void
{
    $sql = file_get_contents($sqlFile);
    if (!is_string($sql) || trim($sql) === '') {
        throw new RuntimeException('The bundled database SQL file is missing or empty.');
    }

    if (!$connection->multi_query($sql)) {
        throw new RuntimeException('Database import failed: ' . $connection->error);
    }

    do {
        $result = $connection->store_result();
        if ($result instanceof mysqli_result) {
            $result->free();
        }
        if (!$connection->more_results()) {
            break;
        }
        if (!$connection->next_result()) {
            throw new RuntimeException('Database import stopped: ' . $connection->error);
        }
    } while (true);
}

/** @param list<string> $messages */
function local_setup_apply_v32(mysqli $connection, array &$messages): void
{
    $columns = [
        ['tickets', 'assigned_to_user_id', 'INT NULL AFTER `created_by`'],
        ['tickets', 'assigned_to_name', "VARCHAR(150) NOT NULL DEFAULT '' AFTER `assigned_to_user_id`"],
        ['work_tickets', 'recurring_schedule_id', 'BIGINT UNSIGNED NULL AFTER `assigned_to_name`'],
        ['work_tickets', 'origin_kind', "VARCHAR(20) NOT NULL DEFAULT 'manual' AFTER `recurring_schedule_id`"],
    ];

    foreach ($columns as [$table, $column, $definition]) {
        if (!local_setup_table_exists($connection, $table)) {
            throw new RuntimeException("Required table {$table} is missing after import.");
        }
        if (!local_setup_column_exists($connection, $table, $column)) {
            if (!$connection->query("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}")) {
                throw new RuntimeException("Unable to add {$table}.{$column}: " . $connection->error);
            }
            $messages[] = "Added {$table}.{$column}.";
        }
    }

    $queries = [
        'ticket_feedback' => "CREATE TABLE IF NOT EXISTS ticket_feedback (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            entity_type ENUM('delivery','request','service') NOT NULL,
            entity_id BIGINT UNSIGNED NOT NULL,
            ticket_no VARCHAR(40) NOT NULL,
            submitted_by_user_id INT NOT NULL,
            rating TINYINT UNSIGNED NOT NULL,
            comments VARCHAR(1000) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_ticket_feedback_user (entity_type, entity_id, submitted_by_user_id),
            INDEX idx_ticket_feedback_entity (entity_type, entity_id),
            INDEX idx_ticket_feedback_rating (rating, created_at),
            CONSTRAINT fk_ticket_feedback_user FOREIGN KEY (submitted_by_user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        'ticket_mentions' => "CREATE TABLE IF NOT EXISTS ticket_mentions (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            entity_type ENUM('delivery','request','service') NOT NULL,
            entity_id BIGINT UNSIGNED NOT NULL,
            comment_id BIGINT UNSIGNED NOT NULL,
            mentioned_user_id INT NOT NULL,
            mentioned_by_user_id INT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_ticket_mention (entity_type, entity_id, comment_id, mentioned_user_id),
            INDEX idx_ticket_mentions_user (mentioned_user_id, created_at),
            CONSTRAINT fk_ticket_mentions_user FOREIGN KEY (mentioned_user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_ticket_mentions_author FOREIGN KEY (mentioned_by_user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        'recurring_ticket_schedules' => "CREATE TABLE IF NOT EXISTS recurring_ticket_schedules (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            schedule_name VARCHAR(150) NOT NULL,
            module_type ENUM('request','service') NOT NULL,
            created_by_user_id INT NOT NULL,
            created_by_name VARCHAR(150) NOT NULL,
            cadence ENUM('daily','weekly','monthly','quarterly') NOT NULL,
            interval_count TINYINT UNSIGNED NOT NULL DEFAULT 1,
            next_run_at DATETIME NOT NULL,
            end_at DATETIME NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            template_json LONGTEXT NOT NULL,
            last_generated_at DATETIME NULL,
            last_ticket_id INT UNSIGNED NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_recurring_due (is_active, next_run_at),
            INDEX idx_recurring_owner (created_by_user_id, module_type),
            CONSTRAINT fk_recurring_owner FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_recurring_last_ticket FOREIGN KEY (last_ticket_id) REFERENCES work_tickets(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        'recurring_ticket_runs' => "CREATE TABLE IF NOT EXISTS recurring_ticket_runs (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            schedule_id BIGINT UNSIGNED NOT NULL,
            work_ticket_id INT UNSIGNED NULL,
            scheduled_for DATETIME NOT NULL,
            generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            status ENUM('created','failed','skipped') NOT NULL DEFAULT 'created',
            error_message VARCHAR(1000) NOT NULL DEFAULT '',
            INDEX idx_recurring_runs_schedule (schedule_id, generated_at),
            CONSTRAINT fk_recurring_run_schedule FOREIGN KEY (schedule_id) REFERENCES recurring_ticket_schedules(id) ON DELETE CASCADE,
            CONSTRAINT fk_recurring_run_ticket FOREIGN KEY (work_ticket_id) REFERENCES work_tickets(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    ];

    foreach ($queries as $table => $query) {
        if (!$connection->query($query)) {
            throw new RuntimeException("Unable to create {$table}: " . $connection->error);
        }
        $messages[] = "Checked {$table}.";
    }

    $indexes = [
        ['tickets', 'idx_ticket_assigned_to', '`assigned_to_user_id`'],
        ['work_tickets', 'idx_work_recurring_schedule', '`recurring_schedule_id`'],
    ];
    foreach ($indexes as [$table, $index, $columns]) {
        if (!local_setup_index_exists($connection, $table, $index)) {
            if (!$connection->query("ALTER TABLE `{$table}` ADD INDEX `{$index}` ({$columns})")) {
                throw new RuntimeException("Unable to add {$table}.{$index}: " . $connection->error);
            }
            $messages[] = "Added {$table}.{$index}.";
        }
    }
}

function local_setup_write_config(string $host, int $port, string $database, string $username, string $password): void
{
    $config = [
        'host' => $host,
        'port' => $port,
        'database' => $database,
        'username' => $username,
        'password' => $password,
        'charset' => 'utf8mb4',
    ];
    $content = "<?php\ndeclare(strict_types=1);\n/* Generated by the localhost setup assistant. */\nreturn "
        . var_export($config, true)
        . ";\n";
    $path = __DIR__ . '/config/database.local.php';
    if (file_put_contents($path, $content, LOCK_EX) === false) {
        throw new RuntimeException('Could not write config/database.local.php. Check folder permissions.');
    }
}

$defaults = [
    'db_host' => 'localhost',
    'db_port' => '3306',
    'db_name' => 'silverworks_login',
    'db_user' => 'root',
];
$values = $defaults;
$messages = [];
$errors = [];
$completed = false;

foreach (array_keys($defaults) as $key) {
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        $values[$key] = trim($_POST[$key]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!hash_equals((string)$_SESSION['local_setup_csrf'], $token)) {
        $errors[] = 'The setup security token expired. Reload and try again.';
    } elseif (!class_exists('mysqli')) {
        $errors[] = 'Enable the mysqli extension in XAMPP PHP.';
    } else {
        $dbHost = $values['db_host'];
        $dbPort = filter_var($values['db_port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $dbName = $values['db_name'];
        $dbUser = $values['db_user'];
        $dbPassword = isset($_POST['db_password']) && is_string($_POST['db_password']) ? $_POST['db_password'] : '';

        if ($dbHost === '' || $dbUser === '') {
            $errors[] = 'MySQL host and username are required.';
        }
        if ($dbPort === false) {
            $errors[] = 'MySQL port must be between 1 and 65535.';
        }
        if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $dbName)) {
            $errors[] = 'Database name may contain only letters, numbers, and underscores.';
        }

        if (!$errors) {
            mysqli_report(MYSQLI_REPORT_OFF);
            $server = @new mysqli($dbHost, $dbUser, $dbPassword, '', (int)$dbPort);
            if ($server->connect_error) {
                $errors[] = 'MySQL connection failed: ' . $server->connect_error;
            } else {
                try {
                    $escapedDatabase = str_replace('`', '``', $dbName);
                    if (!$server->query("CREATE DATABASE IF NOT EXISTS `{$escapedDatabase}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                        throw new RuntimeException('Could not create the database: ' . $server->error);
                    }
                    if (!$server->select_db($dbName)) {
                        throw new RuntimeException('Could not select the database: ' . $server->error);
                    }
                    $server->set_charset('utf8mb4');

                    if (!local_setup_table_exists($server, 'users')) {
                        local_setup_import_sql($server, __DIR__ . '/LOCAL_SETUP/base_database.sql');
                        $messages[] = 'Imported the bundled ArgentSphere base database.';
                    } else {
                        $messages[] = 'Existing ArgentSphere database detected; base data was preserved.';
                    }

                    local_setup_apply_v32($server, $messages);
                    local_setup_write_config($dbHost, (int)$dbPort, $dbName, $dbUser, $dbPassword);

                    $requiredTables = [
                        'users', 'tickets', 'ticket_attachments', 'ticket_comments',
                        'work_tickets', 'work_ticket_comments', 'work_ticket_attachments',
                        'notifications', 'activity_logs', 'ticket_options', 'branch_locations',
                        'chat_messages', 'chat_groups', 'chat_group_members', 'chat_group_messages',
                        'sla_policies', 'sla_events', 'ticket_sla',
                        'ticket_feedback', 'ticket_mentions',
                        'recurring_ticket_schedules', 'recurring_ticket_runs',
                    ];
                    $missing = [];
                    foreach ($requiredTables as $table) {
                        if (!local_setup_table_exists($server, $table)) {
                            $missing[] = $table;
                        }
                    }
                    if ($missing) {
                        throw new RuntimeException('Setup finished with missing tables: ' . implode(', ', $missing) . '. Use a clean database name to import the bundled current baseline, or restore a complete backup.');
                    }

                    $requiredColumns = [
                        'users' => ['access_level', 'profile_picture', 'account_status', 'last_login'],
                        'tickets' => ['delivery_batch_no', 'hub_branch', 'receiving_check_status', 'assigned_to_user_id', 'assigned_to_name', 'archive_request_status'],
                        'work_tickets' => ['assigned_to_user_id', 'assigned_to_name', 'recurring_schedule_id', 'origin_kind', 'completed_at'],
                        'branch_locations' => ['is_delivery_hub', 'hub_notes'],
                    ];
                    $missingColumns = [];
                    foreach ($requiredColumns as $table => $columns) {
                        foreach ($columns as $column) {
                            if (!local_setup_column_exists($server, $table, $column)) {
                                $missingColumns[] = $table . '.' . $column;
                            }
                        }
                    }
                    if ($missingColumns) {
                        throw new RuntimeException('The existing database is incomplete. Missing: ' . implode(', ', $missingColumns) . '. Use a clean database name to import the bundled current baseline, or restore a complete backup before continuing.');
                    }

                    $completed = true;
                    $_SESSION['local_setup_csrf'] = bin2hex(random_bytes(32));
                } catch (Throwable $exception) {
                    error_log('[ArgentSphere local setup] ' . $exception->getMessage());
                    $errors[] = $exception->getMessage();
                } finally {
                    $server->close();
                }
            }
        }
    }
}

$serverTest = local_setup_test_server(
    $values['db_host'],
    (int)($values['db_port'] !== '' ? $values['db_port'] : 3306),
    $values['db_user'],
    isset($_POST['db_password']) && is_string($_POST['db_password']) ? $_POST['db_password'] : ''
);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ArgentSphere | SilverWorks — Localhost Setup</title>
  <style>
    :root{font-family:Arial,sans-serif;color:#172033;background:#f4f7fb}*{box-sizing:border-box}
    body{margin:0}.wrap{max-width:860px;margin:36px auto;padding:20px}.card{background:white;border:1px solid #dce4ef;
    border-radius:16px;padding:26px;box-shadow:0 12px 32px rgba(28,48,80,.08)}h1{margin:0 0 8px}.muted{color:#667085}
    .status,.alert{padding:13px 15px;border-radius:10px;margin:16px 0}.ok{background:#eaf8ef;border:1px solid #9ad7ad}
    .bad{background:#fff0f0;border:1px solid #e6a1a1}.warn{background:#fff8e7;border:1px solid #e8c974}.grid{display:grid;
    grid-template-columns:1fr 1fr;gap:15px}.full{grid-column:1/-1}label{display:block;font-weight:700;margin-bottom:6px}
    input{width:100%;padding:11px;border:1px solid #bfc9d8;border-radius:8px;font-size:15px}.btn{border:0;border-radius:9px;
    padding:12px 17px;font-weight:700;cursor:pointer;background:#0d6efd;color:#fff;text-decoration:none;display:inline-block}.btn.secondary{background:#475467}
    ul{padding-left:22px}code{background:#eef2f7;padding:2px 6px;border-radius:5px}@media(max-width:650px){.grid{grid-template-columns:1fr}.full{grid-column:auto}}
  </style>
</head>
<body><main class="wrap"><section class="card">
  <h1>ArgentSphere Localhost Setup</h1>
  <p class="muted">Creates or validates the XAMPP database without changing your GoDaddy production credentials.</p>

  <div class="status <?= $serverTest['ok'] ? 'ok' : 'bad' ?>">
    <strong>MySQL check:</strong> <?= htmlspecialchars($serverTest['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
  </div>

  <?php if ($completed): ?>
    <div class="alert ok"><strong>Setup completed.</strong> ArgentSphere can now use the local database.</div>
    <ul><?php foreach ($messages as $message): ?><li><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li><?php endforeach; ?></ul>
    <a class="btn" href="login.php">Open ArgentSphere Login</a>
    <p class="muted">For security, do not upload the <code>LOCAL_SETUP</code> folder or this installer to GoDaddy. The live package supplied separately excludes both.</p>
  <?php else: ?>
    <?php if ($errors): ?><div class="alert bad"><strong>Setup could not finish.</strong><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if ($messages): ?><div class="alert warn"><ul><?php foreach ($messages as $message): ?><li><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <form method="post" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string)$_SESSION['local_setup_csrf'], ENT_QUOTES, 'UTF-8') ?>">
      <div class="grid">
        <div><label for="db_host">MySQL host</label><input id="db_host" name="db_host" value="<?= htmlspecialchars($values['db_host'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div><label for="db_port">MySQL port</label><input id="db_port" name="db_port" inputmode="numeric" value="<?= htmlspecialchars($values['db_port'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div><label for="db_name">Database name</label><input id="db_name" name="db_name" value="<?= htmlspecialchars($values['db_name'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div><label for="db_user">MySQL username</label><input id="db_user" name="db_user" value="<?= htmlspecialchars($values['db_user'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        <div class="full"><label for="db_password">MySQL password</label><input id="db_password" name="db_password" type="password" placeholder="Leave blank for default XAMPP root account"></div>
      </div>
      <p class="muted">Default XAMPP values are already filled in. Start Apache and MySQL before continuing. Existing ArgentSphere data will not be overwritten.</p>
      <button class="btn" type="submit" onclick="return confirm('Create or validate the local ArgentSphere database now?');">Create / Validate Local Database</button>
      <a class="btn secondary" href="login.php">Try Login</a>
    </form>
  <?php endif; ?>
</section></main></body></html>
