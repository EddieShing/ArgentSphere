<?php
/* =====================================================================
   FILE: includes/schema_repair.php
   PURPOSE: Idempotent, administrator-triggered database repairs for
            backward-compatible ArgentSphere upgrades.
===================================================================== */

declare(strict_types=1);

function argent_schema_table_exists(mysqli $conn, string $table): bool {
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) return false;
    $escaped = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$escaped}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

function argent_schema_column_exists(mysqli $conn, string $table, string $column): bool {
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) return false;
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `{$table}` LIKE '{$escaped}'");
    return $result instanceof mysqli_result && $result->num_rows > 0;
}

function argent_work_status_supports_rejected(mysqli $conn): bool {
    if (!argent_schema_table_exists($conn, 'work_tickets')) return false;
    $result = $conn->query("SHOW COLUMNS FROM work_tickets LIKE 'status'");
    $row = $result instanceof mysqli_result ? $result->fetch_assoc() : null;
    return $row && stripos((string)($row['Type'] ?? ''), "'rejected'") !== false;
}

function argent_work_rejection_schema_ready(mysqli $conn): bool {
    if (!argent_work_status_supports_rejected($conn)) return false;
    foreach (['rejection_reason', 'rejected_by_user_id', 'rejected_by_name', 'rejected_at'] as $column) {
        if (!argent_schema_column_exists($conn, 'work_tickets', $column)) return false;
    }
    return true;
}

function argent_work_2log_schema_ready(mysqli $conn): bool {
    return argent_schema_table_exists($conn, 'work_tickets')
        && argent_schema_column_exists($conn, 'work_tickets', 'request_service')
        && argent_schema_column_exists($conn, 'work_tickets', 'request_details_json');
}

/**
 * Applies only additive/backward-compatible changes. It never drops data,
 * tables, columns, or indexes. The caller must be an authenticated full MIS
 * administrator and must invoke this through a CSRF-protected POST request.
 *
 * @return array{ok:bool,changed:array<int,string>,errors:array<int,string>}
 */
function argent_apply_safe_schema_repairs(mysqli $conn): array {
    $changed = [];
    $errors = [];

    if (!argent_schema_table_exists($conn, 'work_tickets')) {
        return ['ok' => false, 'changed' => [], 'errors' => ['work_tickets table is missing. Import the current LOCAL_SETUP/base_database.sql baseline first.']];
    }

    if (!argent_work_status_supports_rejected($conn)) {
        $sql = "ALTER TABLE work_tickets MODIFY status ENUM('pending','acknowledged','in_progress','waiting_requester','completed','cancelled','rejected') NOT NULL DEFAULT 'pending'";
        if ($conn->query($sql)) {
            $changed[] = 'Added Rejected to the Request/Service ticket status workflow.';
        } else {
            $errors[] = 'Could not extend work_tickets.status: ' . $conn->error;
        }
    }

    $columns = [
        'request_service' => "VARCHAR(150) NOT NULL DEFAULT '' AFTER category",
        'request_details_json' => 'LONGTEXT NULL AFTER request_service',
        'rejection_reason' => 'TEXT NULL AFTER resolution_notes',
        'rejected_by_user_id' => 'INT(11) NULL AFTER rejection_reason',
        'rejected_by_name' => "VARCHAR(150) NOT NULL DEFAULT '' AFTER rejected_by_user_id",
        'rejected_at' => 'DATETIME NULL AFTER rejected_by_name',
    ];
    foreach ($columns as $column => $definition) {
        if (argent_schema_column_exists($conn, 'work_tickets', $column)) continue;
        if ($conn->query("ALTER TABLE work_tickets ADD COLUMN `{$column}` {$definition}")) {
            $changed[] = "Added work_tickets.{$column}.";
        } else {
            $errors[] = "Could not add work_tickets.{$column}: " . $conn->error;
        }
    }

    // Optional performance index. Duplicate-index errors are avoided by
    // checking information_schema first.
    $indexResult = $conn->query("SHOW INDEX FROM work_tickets WHERE Key_name = 'idx_work_ticket_rejected_at'");
    if ($indexResult instanceof mysqli_result && $indexResult->num_rows === 0 && argent_schema_column_exists($conn, 'work_tickets', 'rejected_at')) {
        if ($conn->query('ALTER TABLE work_tickets ADD INDEX idx_work_ticket_rejected_at (rejected_at)')) {
            $changed[] = 'Added rejection audit index.';
        } else {
            $errors[] = 'Could not add rejection audit index: ' . $conn->error;
        }
    }

    $requestIndex = $conn->query("SHOW INDEX FROM work_tickets WHERE Key_name = 'idx_work_request_service'");
    if ($requestIndex instanceof mysqli_result && $requestIndex->num_rows === 0 && argent_schema_column_exists($conn, 'work_tickets', 'request_service')) {
        if ($conn->query('ALTER TABLE work_tickets ADD INDEX idx_work_request_service (request_service)')) {
            $changed[] = 'Added 2LOG request service index.';
        } else {
            $errors[] = 'Could not add 2LOG request service index: ' . $conn->error;
        }
    }

    return ['ok' => empty($errors), 'changed' => $changed, 'errors' => $errors];
}
