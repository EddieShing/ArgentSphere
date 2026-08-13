<?php
/* =====================================================================
   FILE: includes/unified_ticket_helper.php
   PURPOSE: Access-aware search and records helpers for Delivery,
            Request, and Department Service tickets.
===================================================================== */

require_once __DIR__ . '/ticket_workflow.php';
require_once __DIR__ . '/work_ticket_helper.php';
require_once __DIR__ . '/sla_helper.php';

function unified_bind_params(mysqli_stmt $stmt, string $types, array &$params): void {
    if ($types === '' || empty($params)) {
        return;
    }
    $refs = [$types];
    foreach ($params as $key => $value) {
        $refs[] = &$params[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function unified_delivery_access(): array {
    if (is_admin() || auth_has_global_scope()) {
        return ['sql' => '1=1', 'types' => '', 'params' => []];
    }
    if (is_department()) {
        $department = (string)current_department();
        if (strcasecmp($department, 'Admin') === 0) {
            return ['sql' => "(direction = 'branch_to_ho' OR (direction = 'ho_to_branch' AND LOWER(dept_tag) = LOWER('Admin')) OR (direction = 'department_to_department' AND (LOWER(sender_branch) = LOWER('Admin') OR LOWER(receiver_branch) = LOWER('Admin'))))", 'types' => '', 'params' => []];
        }
        if (strcasecmp($department, ticket_stock_management_department()) === 0) {
            return ['sql' => "(direction = 'ho_to_branch' OR LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))", 'types' => 'ss', 'params' => [$department, $department]];
        }
        return ['sql' => "(LOWER(dept_tag) = LOWER(?) OR (direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)))", 'types' => 'ss', 'params' => [$department, $department]];
    }
    return [
        'sql' => "(LOWER(sender_branch) = LOWER(?) OR LOWER(receiver_branch) = LOWER(?) OR LOWER(COALESCE(hub_branch,'')) = LOWER(?))",
        'types' => 'sss',
        'params' => [(string)current_branch(), (string)current_branch(), (string)current_branch()],
    ];
}

function unified_normalize_type(string $type): string {
    $type = strtolower(trim($type));
    return in_array($type, ['all', 'delivery', 'request', 'service'], true) ? $type : 'all';
}

function unified_normalize_state(string $state): string {
    $state = strtolower(trim($state));
    return in_array($state, ['all', 'open', 'completed', 'archived', 'closed'], true) ? $state : 'all';
}

function unified_delivery_state_clause(string $state): string {
    return match (unified_normalize_state($state)) {
        'open' => "COALESCE(is_archived,0)=0 AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved' AND status NOT IN ('received','returned','rejected')",
        'completed' => "COALESCE(is_archived,0)=0 AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved' AND status = 'received'",
        'archived' => "(COALESCE(is_archived,0)=1 OR COALESCE(is_skipped,0)=1 OR COALESCE(archive_request_status,'none')='approved')",
        'closed' => "(status IN ('received','returned','rejected') OR COALESCE(is_archived,0)=1 OR COALESCE(is_skipped,0)=1 OR COALESCE(archive_request_status,'none')='approved')",
        default => '1=1',
    };
}

function unified_work_state_clause(string $state, string $alias = 'wt'): string {
    $prefix = $alias !== '' ? $alias . '.' : '';
    return match (unified_normalize_state($state)) {
        'open' => "COALESCE({$prefix}is_archived,0)=0 AND {$prefix}status NOT IN ('completed','cancelled','rejected')",
        'completed' => "COALESCE({$prefix}is_archived,0)=0 AND {$prefix}status = 'completed'",
        'archived' => "COALESCE({$prefix}is_archived,0)=1",
        'closed' => "(COALESCE({$prefix}is_archived,0)=1 OR {$prefix}status IN ('completed','cancelled','rejected'))",
        default => '1=1',
    };
}

function unified_fetch_delivery_results(mysqli $conn, string $query, string $state, int $limit, int $month = 0, int $year = 0): array {
    $access = unified_delivery_access();
    $where = ['parent_ticket_id IS NULL', '(' . $access['sql'] . ')', '(' . unified_delivery_state_clause($state) . ')'];
    if (!auth_can('delivery_archive')) {
        $where[] = "COALESCE(is_archived,0)=0 AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'";
    }
    $params = $access['params'];
    $types = $access['types'];

    if ($query !== '') {
        $deliveryBatchSearch = ticket_table_column_exists($conn, 'delivery_batch_no') ? ', delivery_batch_no' : '';
        $where[] = "CONCAT_WS(' ', ticket_no{$deliveryBatchSearch}, sender_branch, receiver_branch, hub_branch, dept_tag, ticketed_by_name, delivery_method, item_description, priority, admin_receiver_name, hub_receiver_name, final_receiver_name, rejection_reason) LIKE ?";
        $params[] = '%' . $query . '%';
        $types .= 's';
    }
    if ($month >= 1 && $month <= 12) {
        $where[] = 'MONTH(created_at) = ?';
        $params[] = $month;
        $types .= 'i';
    }
    if ($year >= 2000 && $year <= ((int)date('Y') + 1)) {
        $where[] = 'YEAR(created_at) = ?';
        $params[] = $year;
        $types .= 'i';
    }

    $limit = max(1, min(500, $limit));
    $deliveryBatchSelect = ticket_table_column_exists($conn, 'delivery_batch_no')
        ? 'delivery_batch_no,'
        : "'' AS delivery_batch_no,";
    $sql = "SELECT id, ticket_no, {$deliveryBatchSelect} direction, sender_branch, receiver_branch, hub_branch, dept_tag,
                   ticketed_by_name, delivery_method, item_description, quantity, priority, status,
                   is_archived, is_skipped, archive_request_status, created_at,
                   COALESCE(updated_at, return_received_at, received_at, archived_at, created_at) AS sort_date
            FROM tickets
            WHERE " . implode(' AND ', $where) . "
            ORDER BY sort_date DESC, id DESC
            LIMIT {$limit}";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    unified_bind_params($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $target = ticket_final_destination_label($row);
        $source = ticket_sender_label($row);
        $archived = (int)($row['is_archived'] ?? 0) === 1
            || (int)($row['is_skipped'] ?? 0) === 1
            || (string)($row['archive_request_status'] ?? '') === 'approved';
        $rows[] = [
            'module' => 'delivery',
            'module_label' => 'Delivery',
            'id' => (int)$row['id'],
            'ticket_no' => (string)$row['ticket_no'],
            'title' => (string)$row['item_description'],
            'subtitle' => $source . ' → ' . $target,
            'meta' => trim((string)$row['delivery_method']) !== '' ? (string)$row['delivery_method'] : 'Delivery ticket',
            'status' => (string)$row['status'],
            'status_label' => ticket_status_label((string)$row['status'], $row),
            'status_class' => ticket_status_class((string)$row['status']),
            'archived' => $archived,
            'date' => (string)$row['sort_date'],
            'url' => 'ticket_details.php?id=' . (int)$row['id'],
            'priority' => (string)($row['priority'] ?? 'normal'),
            'priority_label' => sla_priority_label((string)($row['priority'] ?? 'normal')),
            'priority_class' => sla_priority_class((string)($row['priority'] ?? 'normal')),
        ];
    }
    $stmt->close();
    return $rows;
}

function unified_fetch_work_results(mysqli $conn, string $query, string $module, string $state, int $limit, int $month = 0, int $year = 0): array {
    if (!work_ticket_table_exists($conn, 'work_tickets')) {
        return [];
    }
    $module = work_ticket_normalize_module($module);
    $hasRequestService = $module === 'request' && work_ticket_column_exists($conn, 'request_service');
    $access = work_ticket_access_where('wt');
    $where = ['wt.module_type = ?', '(' . $access['sql'] . ')', '(' . unified_work_state_clause($state, 'wt') . ')'];
    if (!auth_can($module . '_archive')) {
        $where[] = 'COALESCE(wt.is_archived,0)=0';
    }
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];

    if ($query !== '') {
        $requestServiceSearch = $hasRequestService ? ', wt.request_service' : '';
        $where[] = "CONCAT_WS(' ', wt.ticket_no, wt.created_by_name, wt.source_branch, wt.source_department, wt.target_department, wt.category{$requestServiceSearch}, wt.subject, wt.description, wt.location_details, wt.assigned_to_name, wt.resolution_notes) LIKE ?";
        $params[] = '%' . $query . '%';
        $types .= 's';
    }
    if ($month >= 1 && $month <= 12) {
        $where[] = 'MONTH(wt.created_at) = ?';
        $params[] = $month;
        $types .= 'i';
    }
    if ($year >= 2000 && $year <= ((int)date('Y') + 1)) {
        $where[] = 'YEAR(wt.created_at) = ?';
        $params[] = $year;
        $types .= 'i';
    }

    $limit = max(1, min(500, $limit));
    $requestServiceSelect = $hasRequestService ? ', wt.request_service' : ", '' AS request_service";
    $sql = "SELECT wt.id, wt.ticket_no, wt.module_type, wt.created_by_name, wt.source_branch,
                   wt.source_department, wt.target_department, wt.category, wt.subject,
                   wt.priority, wt.status, wt.is_archived, wt.created_at, wt.updated_at{$requestServiceSelect}
            FROM work_tickets wt
            WHERE " . implode(' AND ', $where) . "
            ORDER BY wt.updated_at DESC, wt.id DESC
            LIMIT {$limit}";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    unified_bind_params($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $source = trim((string)$row['source_branch']);
        if ($source === '') {
            $source = trim((string)$row['source_department']);
        }
        if ($source === '') {
            $source = (string)$row['created_by_name'];
        }
        $rows[] = [
            'module' => $module,
            'module_label' => $module === 'service' ? 'Service' : 'Request',
            'id' => (int)$row['id'],
            'ticket_no' => (string)$row['ticket_no'],
            'title' => (string)$row['subject'],
            'subtitle' => $source . ' → ' . (string)$row['target_department'],
            'meta' => trim((string)($row['request_service'] ?? '')) !== ''
                ? (string)$row['request_service'] . ' · ' . (string)$row['category']
                : (string)$row['category'],
            'status' => work_ticket_effective_status($row),
            'status_label' => work_ticket_status_label(work_ticket_effective_status($row)),
            'status_class' => work_ticket_status_class(work_ticket_effective_status($row)),
            'archived' => (int)($row['is_archived'] ?? 0) === 1,
            'date' => (string)$row['updated_at'],
            'url' => 'work_ticket_details.php?id=' . (int)$row['id'],
            'priority' => (string)$row['priority'],
            'priority_label' => work_ticket_priority_label((string)$row['priority']),
            'priority_class' => work_ticket_priority_class((string)$row['priority']),
        ];
    }
    $stmt->close();
    return $rows;
}

function unified_fetch_results(mysqli $conn, string $query = '', string $type = 'all', string $state = 'all', int $limit = 200, int $month = 0, int $year = 0): array {
    $type = unified_normalize_type($type);
    $state = unified_normalize_state($state);
    $rows = [];
    if ($type === 'all' || $type === 'delivery') {
        $rows = array_merge($rows, unified_fetch_delivery_results($conn, $query, $state, $limit, $month, $year));
    }
    if ($type === 'all' || $type === 'request') {
        $rows = array_merge($rows, unified_fetch_work_results($conn, $query, 'request', $state, $limit, $month, $year));
    }
    if ($type === 'all' || $type === 'service') {
        $rows = array_merge($rows, unified_fetch_work_results($conn, $query, 'service', $state, $limit, $month, $year));
    }
    usort($rows, static function (array $a, array $b): int {
        return strtotime((string)$b['date']) <=> strtotime((string)$a['date']);
    });
    return array_slice($rows, 0, max(1, min(500, $limit)));
}

function unified_result_counts(array $rows): array {
    $counts = ['all' => count($rows), 'delivery' => 0, 'request' => 0, 'service' => 0];
    foreach ($rows as $row) {
        $module = (string)($row['module'] ?? '');
        if (isset($counts[$module])) {
            $counts[$module]++;
        }
    }
    return $counts;
}

function unified_count_delivery(mysqli $conn, string $state): int {
    $state = unified_normalize_state($state);
    if ($state === 'archived' && !auth_can('delivery_archive')) {
        return 0;
    }
    $access = unified_delivery_access();
    $params = $access['params'];
    $types = $access['types'];
    $archiveGuard = !auth_can('delivery_archive')
        ? " AND COALESCE(is_archived,0)=0 AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'approved'"
        : '';
    $sql = 'SELECT COUNT(*) AS total FROM tickets WHERE parent_ticket_id IS NULL AND (' . $access['sql'] . ') AND (' . unified_delivery_state_clause($state) . ')' . $archiveGuard;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return 0;
    }
    unified_bind_params($stmt, $types, $params);
    $stmt->execute();
    $value = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();
    return $value;
}

function unified_count_work(mysqli $conn, string $module, string $state): int {
    if (!work_ticket_table_exists($conn, 'work_tickets')) {
        return 0;
    }
    $module = work_ticket_normalize_module($module);
    $state = unified_normalize_state($state);
    if ($state === 'archived' && !auth_can($module . '_archive')) {
        return 0;
    }
    $access = work_ticket_access_where('wt');
    $params = array_merge([$module], $access['params']);
    $types = 's' . $access['types'];
    $archiveGuard = !auth_can($module . '_archive') ? ' AND COALESCE(wt.is_archived,0)=0' : '';
    $sql = "SELECT COUNT(*) AS total FROM work_tickets wt WHERE wt.module_type = ? AND ({$access['sql']}) AND (" . unified_work_state_clause($state, 'wt') . ')' . $archiveGuard;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return 0;
    }
    unified_bind_params($stmt, $types, $params);
    $stmt->execute();
    $value = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();
    return $value;
}

function unified_records_summary(mysqli $conn): array {
    return [
        'delivery_completed' => unified_count_delivery($conn, 'completed'),
        'delivery_archived' => unified_count_delivery($conn, 'archived'),
        'request_completed' => unified_count_work($conn, 'request', 'completed'),
        'request_archived' => unified_count_work($conn, 'request', 'archived'),
        'service_completed' => unified_count_work($conn, 'service', 'completed'),
        'service_archived' => unified_count_work($conn, 'service', 'archived'),
    ];
}
?>
