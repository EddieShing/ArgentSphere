<?php
/* =====================================================================
   FILE: includes/sla_helper.php
   PURPOSE: Shared SLA deadlines, warning, escalation, monitoring, and
            performance helpers for Delivery, Request, and Service tickets.
===================================================================== */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/notification_helper.php';
require_once __DIR__ . '/ticket_workflow.php';

function sla_table_exists(mysqli $conn, string $table): bool {
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }
    $safe = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$safe}'");
    $cache[$table] = $result && $result->num_rows > 0;
    return $cache[$table];
}

function sla_column_exists(mysqli $conn, string $table, string $column): bool {
    static $cache = [];
    $key = $table . '.' . $column;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }
    $tableSafe = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $columnSafe = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `{$tableSafe}` LIKE '{$columnSafe}'");
    $cache[$key] = $result && $result->num_rows > 0;
    return $cache[$key];
}

function sla_ready(mysqli $conn): bool {
    return sla_table_exists($conn, 'sla_policies')
        && sla_table_exists($conn, 'ticket_sla')
        && sla_table_exists($conn, 'sla_events')
        && sla_table_exists($conn, 'sla_monitor_runs');
}

function sla_normalize_module(string $module): string {
    $module = strtolower(trim($module));
    return in_array($module, ['delivery', 'request', 'service'], true) ? $module : 'delivery';
}

function sla_priorities(): array {
    return ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];
}

function sla_normalize_priority(string $priority): string {
    $priority = strtolower(trim($priority));
    return array_key_exists($priority, sla_priorities()) ? $priority : 'normal';
}

function sla_priority_label(string $priority): string {
    return sla_priorities()[sla_normalize_priority($priority)] ?? 'Normal';
}

function sla_priority_class(string $priority): string {
    return match (sla_normalize_priority($priority)) {
        'urgent' => 'bg-danger text-white',
        'high' => 'bg-warning text-dark',
        'low' => 'bg-light text-secondary border',
        default => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
    };
}

function sla_module_label(string $module): string {
    return match (sla_normalize_module($module)) {
        'request' => 'Request',
        'service' => 'Service',
        default => 'Delivery',
    };
}

function sla_policy_for(mysqli $conn, string $module, string $priority): array {
    $module = sla_normalize_module($module);
    $priority = sla_normalize_priority($priority);
    $fallbacks = [
        'delivery' => [
            'low' => [480, 4320, 75, 120],
            'normal' => [240, 2880, 75, 60],
            'high' => [120, 1440, 70, 30],
            'urgent' => [60, 480, 60, 15],
        ],
        'request' => [
            'low' => [480, 4320, 75, 120],
            'normal' => [240, 2880, 75, 60],
            'high' => [120, 1440, 70, 30],
            'urgent' => [60, 480, 60, 15],
        ],
        'service' => [
            'low' => [480, 5760, 75, 120],
            'normal' => [240, 4320, 75, 60],
            'high' => [120, 2160, 70, 30],
            'urgent' => [60, 720, 60, 15],
        ],
    ];
    [$responseMinutes, $resolutionMinutes, $warningPercent, $escalationMinutes] = $fallbacks[$module][$priority];
    $policy = [
        'id' => 0,
        'module_type' => $module,
        'priority' => $priority,
        'response_minutes' => $responseMinutes,
        'resolution_minutes' => $resolutionMinutes,
        'warning_percent' => $warningPercent,
        'escalation_minutes' => $escalationMinutes,
        'is_active' => 1,
    ];
    if (!sla_table_exists($conn, 'sla_policies')) {
        return $policy;
    }
    $stmt = $conn->prepare(
        "SELECT * FROM sla_policies
         WHERE module_type = ? AND priority = ? AND is_active = 1
         LIMIT 1"
    );
    if (!$stmt) {
        return $policy;
    }
    $stmt->bind_param('ss', $module, $priority);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: $policy;
}

function sla_add_minutes(string $dateTime, int $minutes): string {
    $time = new DateTimeImmutable($dateTime !== '' ? $dateTime : 'now');
    return $time->modify('+' . max(0, $minutes) . ' minutes')->format('Y-m-d H:i:s');
}

function sla_initialize_record(
    mysqli $conn,
    string $module,
    int $ticketId,
    string $ticketNo,
    string $priority,
    string $startedAt,
    ?string $firstResponseAt = null,
    ?string $completedAt = null,
    ?string $cancelledAt = null
): void {
    if ($ticketId <= 0 || !sla_ready($conn)) {
        return;
    }
    $module = sla_normalize_module($module);
    $priority = sla_normalize_priority($priority);
    $policy = sla_policy_for($conn, $module, $priority);
    $startedAt = $startedAt !== '' ? $startedAt : date('Y-m-d H:i:s');
    $responseDue = sla_add_minutes($startedAt, (int)$policy['response_minutes']);
    $resolutionDue = sla_add_minutes($startedAt, (int)$policy['resolution_minutes']);
    $policyId = (int)($policy['id'] ?? 0);

    $stmt = $conn->prepare(
        "INSERT INTO ticket_sla
            (module_type, ticket_id, ticket_no, priority, policy_id, sla_started_at,
             response_due_at, resolution_due_at, first_response_at, completed_at, cancelled_at)
         VALUES (?, ?, ?, ?, NULLIF(?,0), ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            ticket_no = VALUES(ticket_no),
            priority = VALUES(priority),
            policy_id = VALUES(policy_id)"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param(
        'sississssss',
        $module,
        $ticketId,
        $ticketNo,
        $priority,
        $policyId,
        $startedAt,
        $responseDue,
        $resolutionDue,
        $firstResponseAt,
        $completedAt,
        $cancelledAt
    );
    $stmt->execute();
    $stmt->close();
}

function sla_initialize_delivery(mysqli $conn, int $ticketId): void {
    if ($ticketId <= 0 || !sla_ready($conn) || !sla_table_exists($conn, 'tickets')) {
        return;
    }
    $priorityField = sla_column_exists($conn, 'tickets', 'priority') ? 'priority' : "'normal' AS priority";
    $returnField = sla_column_exists($conn, 'tickets', 'return_received_at') ? 'return_received_at' : 'NULL AS return_received_at';
    $rejectedField = sla_column_exists($conn, 'tickets', 'rejected_at') ? 'rejected_at' : 'NULL AS rejected_at';
    $stmt = $conn->prepare(
        "SELECT id, ticket_no, {$priorityField}, created_at, in_transit_at, received_at, {$returnField}, {$rejectedField}, status,
                is_archived, is_skipped, archive_request_status
         FROM tickets WHERE id = ? LIMIT 1"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('i', $ticketId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        return;
    }
    $cancelledAt = ((int)($row['is_archived'] ?? 0) === 1
        || (int)($row['is_skipped'] ?? 0) === 1
        || (string)($row['archive_request_status'] ?? '') === 'approved')
        ? date('Y-m-d H:i:s') : null;
    sla_initialize_record(
        $conn,
        'delivery',
        (int)$row['id'],
        (string)$row['ticket_no'],
        (string)($row['priority'] ?? 'normal'),
        (string)$row['created_at'],
        !empty($row['in_transit_at']) ? (string)$row['in_transit_at'] : null,
        in_array((string)$row['status'], ['received','returned','rejected'], true)
            ? (string)(((string)$row['status'] === 'returned'
                ? ($row['return_received_at'] ?? null)
                : ((string)$row['status'] === 'rejected' ? ($row['rejected_at'] ?? null) : ($row['received_at'] ?? null))) ?: '')
            : null,
        $cancelledAt
    );
}

function sla_initialize_work(mysqli $conn, int $ticketId): void {
    if ($ticketId <= 0 || !sla_ready($conn) || !sla_table_exists($conn, 'work_tickets')) {
        return;
    }
    $stmt = $conn->prepare(
        "SELECT id, ticket_no, module_type, priority, status, created_at, updated_at, completed_at, is_archived
         FROM work_tickets WHERE id = ? LIMIT 1"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('i', $ticketId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        return;
    }
    $firstResponseAt = !in_array((string)$row['status'], ['pending'], true)
        ? (string)($row['updated_at'] ?: $row['created_at']) : null;
    $completedAt = (string)$row['status'] === 'completed'
        ? (string)($row['completed_at'] ?: $row['updated_at']) : null;
    $cancelledAt = (in_array((string)$row['status'], ['cancelled', 'rejected'], true) || (int)$row['is_archived'] === 1)
        ? (string)($row['updated_at'] ?: date('Y-m-d H:i:s')) : null;
    sla_initialize_record(
        $conn,
        (string)$row['module_type'],
        (int)$row['id'],
        (string)$row['ticket_no'],
        (string)$row['priority'],
        (string)$row['created_at'],
        $firstResponseAt,
        $completedAt,
        $cancelledAt
    );
}

function sla_get(mysqli $conn, string $module, int $ticketId): ?array {
    if ($ticketId <= 0 || !sla_ready($conn)) {
        return null;
    }
    $module = sla_normalize_module($module);
    $stmt = $conn->prepare(
        "SELECT s.*, p.response_minutes, p.resolution_minutes, p.warning_percent, p.escalation_minutes
         FROM ticket_sla s
         LEFT JOIN sla_policies p ON p.id = s.policy_id
         WHERE s.module_type = ? AND s.ticket_id = ? LIMIT 1"
    );
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('si', $module, $ticketId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function sla_fetch_map(mysqli $conn, string $module, array $ticketIds): array {
    if (!sla_ready($conn) || empty($ticketIds)) {
        return [];
    }
    $ids = array_values(array_unique(array_filter(array_map('intval', $ticketIds), static fn($id) => $id > 0)));
    if (empty($ids)) {
        return [];
    }
    $module = sla_normalize_module($module);
    $idList = implode(',', $ids);
    $moduleSafe = $conn->real_escape_string($module);
    $result = $conn->query(
        "SELECT s.*, p.warning_percent, p.escalation_minutes
         FROM ticket_sla s
         LEFT JOIN sla_policies p ON p.id = s.policy_id
         WHERE s.module_type = '{$moduleSafe}' AND s.ticket_id IN ({$idList})"
    );
    $map = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $map[(int)$row['ticket_id']] = $row;
        }
    }
    return $map;
}

function sla_record_event(mysqli $conn, string $module, int $ticketId, string $eventType, string $details = ''): void {
    if (!sla_table_exists($conn, 'sla_events')) {
        return;
    }
    $module = sla_normalize_module($module);
    $actorId = current_user_id() ? (int)current_user_id() : null;
    $stmt = $conn->prepare(
        'INSERT INTO sla_events (module_type, ticket_id, event_type, details, actor_user_id)
         VALUES (?, ?, ?, ?, ?)'
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('sissi', $module, $ticketId, $eventType, $details, $actorId);
    $stmt->execute();
    $stmt->close();
}

function sla_sync_delivery_status(mysqli $conn, int $ticketId, string $status): void {
    if (!sla_ready($conn)) {
        return;
    }
    sla_initialize_delivery($conn, $ticketId);
    if ($status === 'in_transit') {
        $stmt = $conn->prepare(
            "UPDATE ticket_sla SET first_response_at = COALESCE(first_response_at, NOW())
             WHERE module_type = 'delivery' AND ticket_id = ?"
        );
        if ($stmt) {
            $stmt->bind_param('i', $ticketId);
            $stmt->execute();
            $changed = $stmt->affected_rows > 0;
            $stmt->close();
            if ($changed) {
                sla_record_event($conn, 'delivery', $ticketId, 'first_response', 'Delivery moved from Pending Dispatch to In Transit.');
            }
        }
    }
    if (in_array($status, ['received', 'returned', 'rejected'], true)) {
        $stmt = $conn->prepare(
            "UPDATE ticket_sla SET completed_at = COALESCE(completed_at, NOW()), paused_at = NULL
             WHERE module_type = 'delivery' AND ticket_id = ?"
        );
        if ($stmt) {
            $stmt->bind_param('i', $ticketId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, 'delivery', $ticketId, 'completed', $status === 'returned' ? 'Rejected delivery returned to its original sender.' : ($status === 'rejected' ? 'Ticket rejected before dispatch.' : 'Delivery workflow completed.'));
    }
}

function sla_sync_work_status(mysqli $conn, int $ticketId, string $status): void {
    if (!sla_ready($conn)) {
        return;
    }
    sla_initialize_work($conn, $ticketId);
    $sla = sla_get($conn, 'request', $ticketId);
    if (!$sla) {
        $sla = sla_get($conn, 'service', $ticketId);
    }
    if (!$sla) {
        return;
    }
    $module = (string)$sla['module_type'];

    if ($status !== 'pending' && empty($sla['first_response_at'])) {
        $stmt = $conn->prepare('UPDATE ticket_sla SET first_response_at = NOW() WHERE id = ? AND first_response_at IS NULL');
        if ($stmt) {
            $slaId = (int)$sla['id'];
            $stmt->bind_param('i', $slaId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, $module, $ticketId, 'first_response', 'Department acknowledged or progressed the ticket.');
    }

    $sla = sla_get($conn, $module, $ticketId) ?: $sla;
    if ($status === 'waiting_requester' && empty($sla['paused_at'])) {
        $stmt = $conn->prepare('UPDATE ticket_sla SET paused_at = NOW() WHERE id = ? AND paused_at IS NULL');
        if ($stmt) {
            $slaId = (int)$sla['id'];
            $stmt->bind_param('i', $slaId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, $module, $ticketId, 'paused', 'Resolution SLA paused while waiting for the requester.');
    } elseif ($status !== 'waiting_requester' && !empty($sla['paused_at'])) {
        $stmt = $conn->prepare(
            "UPDATE ticket_sla
             SET total_paused_minutes = total_paused_minutes + GREATEST(0, TIMESTAMPDIFF(MINUTE, paused_at, NOW())),
                 resolution_due_at = TIMESTAMPADD(MINUTE, GREATEST(0, TIMESTAMPDIFF(MINUTE, paused_at, NOW())), resolution_due_at),
                 paused_at = NULL
             WHERE id = ? AND paused_at IS NOT NULL"
        );
        if ($stmt) {
            $slaId = (int)$sla['id'];
            $stmt->bind_param('i', $slaId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, $module, $ticketId, 'resumed', 'Resolution SLA resumed and deadline was extended by the paused duration.');
    }

    if ($status === 'completed') {
        $stmt = $conn->prepare('UPDATE ticket_sla SET completed_at = COALESCE(completed_at, NOW()), paused_at = NULL WHERE id = ?');
        if ($stmt) {
            $slaId = (int)$sla['id'];
            $stmt->bind_param('i', $slaId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, $module, $ticketId, 'completed', 'Ticket completed.');
    } elseif (in_array($status, ['cancelled', 'rejected'], true)) {
        $stmt = $conn->prepare('UPDATE ticket_sla SET cancelled_at = COALESCE(cancelled_at, NOW()), paused_at = NULL WHERE id = ?');
        if ($stmt) {
            $slaId = (int)$sla['id'];
            $stmt->bind_param('i', $slaId);
            $stmt->execute();
            $stmt->close();
        }
        sla_record_event($conn, $module, $ticketId, 'cancelled', $status === 'rejected' ? 'Ticket rejected and removed from active SLA monitoring.' : 'Ticket cancelled and removed from active SLA monitoring.');
    }
}

function sla_update_priority(mysqli $conn, string $module, int $ticketId, string $priority): void {
    if (!sla_ready($conn)) {
        return;
    }
    $module = sla_normalize_module($module);
    $priority = sla_normalize_priority($priority);
    $sla = sla_get($conn, $module, $ticketId);
    if (!$sla) {
        $module === 'delivery' ? sla_initialize_delivery($conn, $ticketId) : sla_initialize_work($conn, $ticketId);
        $sla = sla_get($conn, $module, $ticketId);
    }
    if (!$sla) {
        return;
    }
    $policy = sla_policy_for($conn, $module, $priority);
    $policyId = (int)($policy['id'] ?? 0);
    $responseDue = sla_add_minutes((string)$sla['sla_started_at'], (int)$policy['response_minutes']);
    $resolutionDue = sla_add_minutes((string)$sla['sla_started_at'], (int)$policy['resolution_minutes']);
    $stmt = $conn->prepare(
        "UPDATE ticket_sla
         SET priority = ?, policy_id = NULLIF(?,0), response_due_at = ?, resolution_due_at = ?,
             response_warning_sent_at = NULL, response_breached_at = NULL,
             resolution_warning_sent_at = NULL, resolution_breached_at = NULL,
             escalation_level = 0, last_escalated_at = NULL, last_reminder_at = NULL
         WHERE module_type = ? AND ticket_id = ?"
    );
    if ($stmt) {
        $stmt->bind_param('sisssi', $priority, $policyId, $responseDue, $resolutionDue, $module, $ticketId);
        $stmt->execute();
        $stmt->close();
    }
    sla_record_event($conn, $module, $ticketId, 'priority_updated', 'SLA priority changed to ' . sla_priority_label($priority) . '.');
}

function sla_cancel_ticket(mysqli $conn, string $module, int $ticketId, string $reason = ''): void {
    if (!sla_ready($conn)) {
        return;
    }
    $module = sla_normalize_module($module);
    $stmt = $conn->prepare(
        'UPDATE ticket_sla SET cancelled_at = COALESCE(cancelled_at, NOW()), paused_at = NULL
         WHERE module_type = ? AND ticket_id = ?'
    );
    if ($stmt) {
        $stmt->bind_param('si', $module, $ticketId);
        $stmt->execute();
        $stmt->close();
    }
    sla_record_event($conn, $module, $ticketId, 'cancelled', $reason !== '' ? $reason : 'Removed from active SLA monitoring.');
}

function sla_restart_ticket(mysqli $conn, string $module, int $ticketId, string $reason = ''): void {
    if (!sla_ready($conn)) {
        return;
    }
    $module = sla_normalize_module($module);
    $sla = sla_get($conn, $module, $ticketId);
    if (!$sla) {
        $module === 'delivery' ? sla_initialize_delivery($conn, $ticketId) : sla_initialize_work($conn, $ticketId);
        $sla = sla_get($conn, $module, $ticketId);
    }
    if (!$sla) {
        return;
    }
    $policy = sla_policy_for($conn, $module, (string)$sla['priority']);
    $responseDue = sla_add_minutes(date('Y-m-d H:i:s'), (int)$policy['response_minutes']);
    $resolutionDue = sla_add_minutes(date('Y-m-d H:i:s'), (int)$policy['resolution_minutes']);
    $stmt = $conn->prepare(
        "UPDATE ticket_sla
         SET sla_started_at = NOW(), response_due_at = ?, resolution_due_at = ?,
             first_response_at = NULL, completed_at = NULL, cancelled_at = NULL,
             paused_at = NULL, total_paused_minutes = 0,
             response_warning_sent_at = NULL, response_breached_at = NULL,
             resolution_warning_sent_at = NULL, resolution_breached_at = NULL,
             escalation_level = 0, last_escalated_at = NULL, last_reminder_at = NULL
         WHERE module_type = ? AND ticket_id = ?"
    );
    if ($stmt) {
        $stmt->bind_param('sssi', $responseDue, $resolutionDue, $module, $ticketId);
        $stmt->execute();
        $stmt->close();
    }
    sla_record_event($conn, $module, $ticketId, 'restarted', $reason !== '' ? $reason : 'SLA restarted.');
}

function sla_warning_at(array $sla, string $kind = 'resolution'): ?DateTimeImmutable {
    $startField = 'sla_started_at';
    $dueField = $kind === 'response' ? 'response_due_at' : 'resolution_due_at';
    if (empty($sla[$startField]) || empty($sla[$dueField])) {
        return null;
    }
    $start = new DateTimeImmutable((string)$sla[$startField]);
    $due = new DateTimeImmutable((string)$sla[$dueField]);
    $seconds = max(0, $due->getTimestamp() - $start->getTimestamp());
    $percent = (int)($sla['warning_percent'] ?? 75);
    $percent = max(10, min(95, $percent));
    return $start->modify('+' . (int)round(($seconds * $percent) / 100) . ' seconds');
}

function sla_state(array $sla, ?DateTimeImmutable $now = null): string {
    $now = $now ?: new DateTimeImmutable('now');
    if (!empty($sla['cancelled_at'])) {
        return 'cancelled';
    }
    if (!empty($sla['completed_at'])) {
        return strtotime((string)$sla['completed_at']) <= strtotime((string)$sla['resolution_due_at']) ? 'met' : 'missed';
    }
    if (!empty($sla['paused_at'])) {
        return 'paused';
    }
    $due = !empty($sla['resolution_due_at']) ? new DateTimeImmutable((string)$sla['resolution_due_at']) : null;
    if (!$due) {
        return 'not_set';
    }
    if ($now > $due) {
        return 'breached';
    }
    $warning = sla_warning_at($sla, 'resolution');
    if ($warning && $now >= $warning) {
        return 'at_risk';
    }
    return 'on_track';
}

function sla_response_state(array $sla, ?DateTimeImmutable $now = null): string {
    $now = $now ?: new DateTimeImmutable('now');
    if (!empty($sla['cancelled_at'])) {
        return 'cancelled';
    }
    if (!empty($sla['first_response_at'])) {
        return strtotime((string)$sla['first_response_at']) <= strtotime((string)$sla['response_due_at']) ? 'met' : 'missed';
    }
    $due = !empty($sla['response_due_at']) ? new DateTimeImmutable((string)$sla['response_due_at']) : null;
    if (!$due) {
        return 'not_set';
    }
    if ($now > $due) {
        return 'breached';
    }
    $warning = sla_warning_at($sla, 'response');
    return ($warning && $now >= $warning) ? 'at_risk' : 'on_track';
}

function sla_effective_state(array $sla, ?DateTimeImmutable $now = null): string {
    $resolutionState = sla_state($sla, $now);
    $responseState = sla_response_state($sla, $now);
    if (!empty($sla['completed_at']) && $responseState === 'missed') {
        return 'missed';
    }
    if (empty($sla['completed_at'])
        && in_array($responseState, ['breached','missed'], true)
        && !in_array($resolutionState, ['breached','missed'], true)) {
        return 'breached';
    }
    return $resolutionState;
}

function sla_state_label(string $state): string {
    return match ($state) {
        'on_track' => 'On Track',
        'at_risk' => 'At Risk',
        'breached' => 'SLA Breached',
        'met' => 'SLA Met',
        'missed' => 'Completed Late',
        'paused' => 'Paused',
        'cancelled' => 'Not Monitored',
        default => 'SLA Not Set',
    };
}

function sla_state_class(string $state): string {
    return match ($state) {
        'on_track' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
        'at_risk' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'breached', 'missed' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
        'met' => 'bg-success text-white',
        'paused' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        default => 'bg-light text-secondary border',
    };
}

function sla_state_icon(string $state): string {
    return match ($state) {
        'on_track' => 'bi-clock',
        'at_risk' => 'bi-exclamation-triangle',
        'breached', 'missed' => 'bi-alarm',
        'met' => 'bi-check-circle',
        'paused' => 'bi-pause-circle',
        default => 'bi-dash-circle',
    };
}

function sla_minutes_between(?string $from, ?string $to): ?int {
    if (!$from || !$to) {
        return null;
    }
    return max(0, (int)round((strtotime($to) - strtotime($from)) / 60));
}

function sla_format_duration(?int $minutes): string {
    if ($minutes === null) {
        return '—';
    }
    if ($minutes < 60) {
        return $minutes . 'm';
    }
    $hours = intdiv($minutes, 60);
    $remaining = $minutes % 60;
    if ($hours < 24) {
        return $hours . 'h' . ($remaining > 0 ? ' ' . $remaining . 'm' : '');
    }
    $days = intdiv($hours, 24);
    $remainingHours = $hours % 24;
    return $days . 'd' . ($remainingHours > 0 ? ' ' . $remainingHours . 'h' : '');
}

function sla_get_context(mysqli $conn, string $module, int $ticketId): ?array {
    $module = sla_normalize_module($module);
    if ($module === 'delivery') {
        $stmt = $conn->prepare('SELECT * FROM tickets WHERE id = ? LIMIT 1');
    } else {
        $stmt = $conn->prepare('SELECT * FROM work_tickets WHERE id = ? LIMIT 1');
    }
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('i', $ticketId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function sla_user_ids_for_scope(mysqli $conn, string $scopeType, string $scopeValue, bool $fullOnly = false): array {
    $ids = [];
    $scopeValue = trim($scopeValue);
    if ($scopeValue === '') {
        return $ids;
    }
    $fullSql = $fullOnly && sla_column_exists($conn, 'users', 'access_level') ? " AND access_level = 'full'" : '';
    if ($scopeType === 'department') {
        $stmt = $conn->prepare("SELECT id FROM users WHERE role = 'department' AND account_status = 'active' AND LOWER(department) = LOWER(?) {$fullSql}");
    } elseif ($scopeType === 'branch') {
        $stmt = $conn->prepare("SELECT id FROM users WHERE role = 'staff' AND account_status = 'active' AND LOWER(branch) = LOWER(?) {$fullSql}");
    } else {
        return $ids;
    }
    if (!$stmt) {
        return $ids;
    }
    $stmt->bind_param('s', $scopeValue);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $ids[] = (int)$row['id'];
    }
    $stmt->close();
    return $ids;
}

function sla_full_mis_user_ids(mysqli $conn): array {
    $fullSql = sla_column_exists($conn, 'users', 'access_level') ? "AND access_level = 'full'" : '';
    $result = $conn->query("SELECT id FROM users WHERE role = 'admin' AND account_status = 'active' {$fullSql}");
    $ids = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $ids[] = (int)$row['id'];
        }
    }
    return $ids;
}

function sla_responsible_user_ids(mysqli $conn, string $module, array $ticket, bool $supervisorsOnly = false): array {
    $module = sla_normalize_module($module);
    $ids = [];
    if ($module === 'delivery') {
        $status = (string)($ticket['status'] ?? 'pending');
        $direction = (string)($ticket['direction'] ?? '');
        if ($status === 'pending') {
            if ($direction === 'ho_to_branch') {
                $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['dept_tag'] ?? ''), $supervisorsOnly);
            } elseif ($direction === 'department_to_department') {
                $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['sender_branch'] ?? ''), $supervisorsOnly);
            } else {
                $ids = sla_user_ids_for_scope($conn, 'branch', (string)($ticket['sender_branch'] ?? ''), $supervisorsOnly);
            }
        } elseif ($status === 'in_transit') {
            if (ticket_uses_branch_hub($ticket)) {
                $ids = sla_user_ids_for_scope($conn, 'branch', ticket_branch_hub_name($ticket), $supervisorsOnly);
            } elseif (is_three_way_ticket($ticket)) {
                $ids = sla_user_ids_for_scope($conn, 'department', ticket_intermediary_department($ticket), $supervisorsOnly);
            } elseif ($direction === 'department_to_department') {
                $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['receiver_branch'] ?? ''), $supervisorsOnly);
            } else {
                $ids = sla_user_ids_for_scope($conn, 'branch', (string)($ticket['receiver_branch'] ?? ''), $supervisorsOnly);
            }
        } elseif ($status === 'hub_received') {
            $ids = sla_user_ids_for_scope($conn, 'branch', (string)($ticket['receiver_branch'] ?? ''), $supervisorsOnly);
        } elseif ($status === 'admin_received') {
            $ids = sla_user_ids_for_scope($conn, 'department', ticket_intermediary_department($ticket), $supervisorsOnly);
        } elseif ($status === 'in_transit_to_department') {
            if ($direction === 'branch_to_ho') {
                $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['dept_tag'] ?? ''), $supervisorsOnly);
            } else {
                $ids = sla_user_ids_for_scope($conn, 'branch', (string)($ticket['receiver_branch'] ?? ''), $supervisorsOnly);
            }
        } elseif ($status === 'return_in_transit') {
            if ($direction === 'ho_to_branch') {
                $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['dept_tag'] ?? ''), $supervisorsOnly);
            } else {
                $ids = sla_user_ids_for_scope($conn, 'branch', (string)($ticket['sender_branch'] ?? ''), $supervisorsOnly);
            }
        }
    } else {
        if ((string)($ticket['status'] ?? '') === 'waiting_requester') {
            $creatorId = (int)($ticket['created_by_user_id'] ?? 0);
            if ($creatorId > 0 && !$supervisorsOnly) {
                $ids[] = $creatorId;
            }
        } else {
            $ids = sla_user_ids_for_scope($conn, 'department', (string)($ticket['target_department'] ?? ''), $supervisorsOnly);
        }
    }
    if ($supervisorsOnly) {
        $ids = array_merge($ids, sla_full_mis_user_ids($conn));
    }
    return array_values(array_unique(array_filter($ids, static fn($id) => $id > 0)));
}

function sla_notify_users(mysqli $conn, array $userIds, string $module, int $ticketId, string $message, string $type): int {
    $sent = 0;
    $userIds = array_merge($userIds, sla_full_mis_user_ids($conn));
    $ticketNotificationId = sla_normalize_module($module) === 'delivery' ? $ticketId : null;
    foreach (array_values(array_unique($userIds)) as $userId) {
        if (notification_insert_record($conn, (int)$userId, $ticketNotificationId, null, $message, $type) > 0) {
            $sent++;
        }
    }
    return $sent;
}

function sla_notification_message(array $sla, string $kind, string $event): string {
    $ticketNo = (string)$sla['ticket_no'];
    $moduleLabel = sla_module_label((string)$sla['module_type']);
    $due = $kind === 'response' ? (string)$sla['response_due_at'] : (string)$sla['resolution_due_at'];
    $dueLabel = date('M d, Y g:i A', strtotime($due));
    $subject = $kind === 'response' ? 'first response' : 'resolution';
    return match ($event) {
        'warning' => "SLA warning: {$moduleLabel} ticket {$ticketNo} is approaching its {$subject} deadline on {$dueLabel}.",
        'breach' => "SLA breach: {$moduleLabel} ticket {$ticketNo} missed its {$subject} deadline of {$dueLabel}. Immediate action is required.",
        'escalation' => "SLA escalation: {$moduleLabel} ticket {$ticketNo} remains overdue after its {$subject} deadline of {$dueLabel}. Supervisor review is required.",
        default => "SLA reminder: {$moduleLabel} ticket {$ticketNo} remains overdue for {$subject}.",
    };
}

function sla_monitor_claim(mysqli $conn, bool $force): bool {
    if (!sla_table_exists($conn, 'sla_monitor_runs')) {
        return false;
    }
    $conn->query("INSERT IGNORE INTO sla_monitor_runs (id, last_run_at) VALUES (1, '2000-01-01 00:00:00')");
    if ($force) {
        $stmt = $conn->prepare('UPDATE sla_monitor_runs SET last_run_at = NOW(), last_result = ? WHERE id = 1');
        $text = 'Forced monitor run started.';
        if ($stmt) {
            $stmt->bind_param('s', $text);
            $stmt->execute();
            $stmt->close();
        }
        return true;
    }
    $stmt = $conn->prepare("UPDATE sla_monitor_runs SET last_run_at = NOW(), last_result = 'Automatic monitor run started.' WHERE id = 1 AND (last_run_at IS NULL OR last_run_at < (NOW() - INTERVAL 10 MINUTE))");
    if (!$stmt) {
        return false;
    }
    $stmt->execute();
    $claimed = $stmt->affected_rows === 1;
    $stmt->close();
    return $claimed;
}

function sla_run_monitor(mysqli $conn, bool $force = false): array {
    $summary = ['checked' => 0, 'warnings' => 0, 'breaches' => 0, 'escalations' => 0, 'reminders' => 0];
    if (!sla_ready($conn) || !sla_monitor_claim($conn, $force)) {
        return $summary;
    }
    $result = $conn->query(
        "SELECT s.*, p.warning_percent, p.escalation_minutes
         FROM ticket_sla s
         LEFT JOIN sla_policies p ON p.id = s.policy_id
         WHERE s.completed_at IS NULL AND s.cancelled_at IS NULL"
    );
    if (!$result) {
        return $summary;
    }
    $now = new DateTimeImmutable('now');
    while ($sla = $result->fetch_assoc()) {
        $summary['checked']++;
        $module = (string)$sla['module_type'];
        $ticketId = (int)$sla['ticket_id'];
        $ticket = sla_get_context($conn, $module, $ticketId);
        if (!$ticket) {
            continue;
        }
        if ($module === 'delivery') {
            if (in_array((string)$ticket['status'], ['received','returned','rejected'], true)) {
                sla_sync_delivery_status($conn, $ticketId, (string)$ticket['status']);
                continue;
            }
            if ((int)($ticket['is_archived'] ?? 0) === 1 || (int)($ticket['is_skipped'] ?? 0) === 1 || (string)($ticket['archive_request_status'] ?? '') === 'approved') {
                sla_cancel_ticket($conn, $module, $ticketId, 'Archived delivery removed from active SLA monitoring.');
                continue;
            }
        } else {
            if ((string)$ticket['status'] === 'completed') {
                sla_sync_work_status($conn, $ticketId, 'completed');
                continue;
            }
            if (in_array((string)$ticket['status'], ['cancelled', 'rejected'], true) || (int)($ticket['is_archived'] ?? 0) === 1) {
                sla_cancel_ticket($conn, $module, $ticketId, 'Closed work ticket removed from active SLA monitoring.');
                continue;
            }
        }

        $responsible = sla_responsible_user_ids($conn, $module, $ticket, false);
        $supervisors = sla_responsible_user_ids($conn, $module, $ticket, true);

        if (empty($sla['first_response_at'])) {
            $responseWarningAt = sla_warning_at($sla, 'response');
            $responseDue = new DateTimeImmutable((string)$sla['response_due_at']);
            if (empty($sla['response_warning_sent_at']) && $responseWarningAt && $now >= $responseWarningAt && $now <= $responseDue) {
                $message = sla_notification_message($sla, 'response', 'warning');
                sla_notify_users($conn, $responsible, $module, $ticketId, $message, 'sla_warning');
                $conn->query('UPDATE ticket_sla SET response_warning_sent_at = NOW() WHERE id = ' . (int)$sla['id']);
                sla_record_event($conn, $module, $ticketId, 'response_warning', $message);
                $summary['warnings']++;
            }
            if (empty($sla['response_breached_at']) && $now > $responseDue) {
                $message = sla_notification_message($sla, 'response', 'breach');
                sla_notify_users($conn, array_merge($responsible, $supervisors), $module, $ticketId, $message, 'sla_breach');
                $conn->query('UPDATE ticket_sla SET response_breached_at = NOW(), last_reminder_at = NOW() WHERE id = ' . (int)$sla['id']);
                sla_record_event($conn, $module, $ticketId, 'response_breach', $message);
                $summary['breaches']++;
            }
        }

        if (!empty($sla['paused_at'])) {
            continue;
        }
        $resolutionWarningAt = sla_warning_at($sla, 'resolution');
        $resolutionDue = new DateTimeImmutable((string)$sla['resolution_due_at']);
        if (empty($sla['resolution_warning_sent_at']) && $resolutionWarningAt && $now >= $resolutionWarningAt && $now <= $resolutionDue) {
            $message = sla_notification_message($sla, 'resolution', 'warning');
            sla_notify_users($conn, $responsible, $module, $ticketId, $message, 'sla_warning');
            $conn->query('UPDATE ticket_sla SET resolution_warning_sent_at = NOW() WHERE id = ' . (int)$sla['id']);
            sla_record_event($conn, $module, $ticketId, 'resolution_warning', $message);
            $summary['warnings']++;
        }
        if (empty($sla['resolution_breached_at']) && $now > $resolutionDue) {
            $message = sla_notification_message($sla, 'resolution', 'breach');
            sla_notify_users($conn, array_merge($responsible, $supervisors), $module, $ticketId, $message, 'sla_breach');
            $conn->query('UPDATE ticket_sla SET resolution_breached_at = NOW(), escalation_level = GREATEST(escalation_level,1), last_reminder_at = NOW() WHERE id = ' . (int)$sla['id']);
            sla_record_event($conn, $module, $ticketId, 'resolution_breach', $message);
            $summary['breaches']++;
        }
        $escalationMinutes = max(1, (int)($sla['escalation_minutes'] ?? 60));
        $escalationAt = $resolutionDue->modify('+' . $escalationMinutes . ' minutes');
        if ((int)$sla['escalation_level'] < 2 && $now >= $escalationAt) {
            $message = sla_notification_message($sla, 'resolution', 'escalation');
            sla_notify_users($conn, $supervisors, $module, $ticketId, $message, 'sla_escalation');
            $conn->query('UPDATE ticket_sla SET escalation_level = 2, last_escalated_at = NOW(), last_reminder_at = NOW() WHERE id = ' . (int)$sla['id']);
            sla_record_event($conn, $module, $ticketId, 'escalated', $message);
            $summary['escalations']++;
        } elseif ($now > $resolutionDue && (!empty($sla['last_reminder_at']) && strtotime((string)$sla['last_reminder_at']) <= time() - 14400)) {
            $message = sla_notification_message($sla, 'resolution', 'reminder');
            sla_notify_users($conn, $responsible, $module, $ticketId, $message, 'sla_reminder');
            $conn->query('UPDATE ticket_sla SET last_reminder_at = NOW() WHERE id = ' . (int)$sla['id']);
            sla_record_event($conn, $module, $ticketId, 'overdue_reminder', $message);
            $summary['reminders']++;
        }
    }
    $resultText = sprintf(
        'Checked %d tickets; %d warnings, %d breaches, %d escalations, %d reminders.',
        $summary['checked'], $summary['warnings'], $summary['breaches'], $summary['escalations'], $summary['reminders']
    );
    $stmt = $conn->prepare('UPDATE sla_monitor_runs SET last_result = ? WHERE id = 1');
    if ($stmt) {
        $stmt->bind_param('s', $resultText);
        $stmt->execute();
        $stmt->close();
    }
    return $summary;
}

function sla_maybe_run_monitor(mysqli $conn): void {
    try {
        sla_run_monitor($conn, false);
    } catch (Throwable $exception) {
        error_log('ArgentSphere SLA monitor error: ' . $exception->getMessage());
    }
}

function sla_visible_breach_count(mysqli $conn): int {
    if (!sla_ready($conn)) {
        return 0;
    }
    $total = 0;
    $breachClause = "s.completed_at IS NULL AND s.cancelled_at IS NULL
        AND ((s.first_response_at IS NULL AND s.response_due_at < NOW())
             OR (s.paused_at IS NULL AND s.resolution_due_at < NOW()))";

    $deliveryWhere = [$breachClause, "s.module_type = 'delivery'", "t.parent_ticket_id IS NULL"];
    $deliveryParams = [];
    $deliveryTypes = '';
    if (is_staff() && !auth_has_global_scope()) {
        $deliveryWhere[] = '(LOWER(t.sender_branch) = LOWER(?) OR LOWER(t.receiver_branch) = LOWER(?))';
        $deliveryParams = [(string)current_branch(), (string)current_branch()];
        $deliveryTypes = 'ss';
    } elseif (is_department() && !auth_has_global_scope()) {
        $department = (string)current_department();
        if (strcasecmp($department, 'Admin') === 0) {
            $deliveryWhere[] = "(t.direction = 'branch_to_ho' OR (t.direction='ho_to_branch' AND LOWER(t.dept_tag)=LOWER('Admin')) OR (t.direction='department_to_department' AND (LOWER(t.sender_branch)=LOWER('Admin') OR LOWER(t.receiver_branch)=LOWER('Admin'))))";
        } elseif (strcasecmp($department, ticket_stock_management_department()) === 0) {
            $deliveryWhere[] = "(t.direction='ho_to_branch' OR LOWER(t.dept_tag)=LOWER(?) OR (t.direction='department_to_department' AND LOWER(t.sender_branch)=LOWER(?)))";
            array_push($deliveryParams, $department, $department);
            $deliveryTypes .= 'ss';
        } else {
            $deliveryWhere[] = "(LOWER(t.dept_tag) = LOWER(?) OR (t.direction='department_to_department' AND LOWER(t.sender_branch)=LOWER(?)))";
            array_push($deliveryParams, $department, $department);
            $deliveryTypes .= 'ss';
        }
    }
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM ticket_sla s JOIN tickets t ON t.id = s.ticket_id WHERE ' . implode(' AND ', $deliveryWhere));
    if ($stmt) {
        if ($deliveryTypes !== '') $stmt->bind_param($deliveryTypes, ...$deliveryParams);
        $stmt->execute();
        $total += (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
        $stmt->close();
    }

    if (sla_table_exists($conn, 'work_tickets')) {
        $workWhere = [$breachClause, "s.module_type IN ('request','service')"];
        $workParams = [];
        $workTypes = '';
        if (is_staff() && !auth_has_global_scope()) {
            $workWhere[] = '(wt.created_by_user_id = ? OR LOWER(wt.source_branch) = LOWER(?))';
            $workParams = [(int)current_user_id(), (string)current_branch()];
            $workTypes = 'is';
        } elseif (is_department() && !auth_has_global_scope()) {
            $workWhere[] = '(LOWER(wt.target_department) = LOWER(?) OR wt.created_by_user_id = ?)';
            $workParams = [(string)current_department(), (int)current_user_id()];
            $workTypes = 'si';
        }
        $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM ticket_sla s JOIN work_tickets wt ON wt.id = s.ticket_id WHERE ' . implode(' AND ', $workWhere));
        if ($stmt) {
            if ($workTypes !== '') $stmt->bind_param($workTypes, ...$workParams);
            $stmt->execute();
            $total += (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
            $stmt->close();
        }
    }
    return $total;
}

function sla_active_breach_count(mysqli $conn): int {
    if (!sla_ready($conn)) {
        return 0;
    }
    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM ticket_sla
         WHERE completed_at IS NULL AND cancelled_at IS NULL
           AND ((first_response_at IS NULL AND response_due_at < NOW())
                OR (paused_at IS NULL AND resolution_due_at < NOW()))"
    );
    return $result ? (int)($result->fetch_assoc()['total'] ?? 0) : 0;
}
?>
