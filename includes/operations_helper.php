<?php
/* =====================================================================
   FILE: includes/operations_helper.php
   PURPOSE: Shared role-scoped Action Center, Branch Hub Operations,
            and operations reporting helpers.
===================================================================== */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ticket_workflow.php';
require_once __DIR__ . '/work_ticket_helper.php';

function operations_table_exists(mysqli $conn, string $table): bool {
    static $cache = [];
    $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    if ($table === '') return false;
    if (array_key_exists($table, $cache)) return $cache[$table];

    $escaped = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$escaped}'");
    $cache[$table] = $result && $result->num_rows > 0;
    return $cache[$table];
}

function operations_bind(mysqli_stmt $stmt, string $types, array &$params): void {
    if ($types === '' || empty($params)) return;
    $refs = [$types];
    foreach ($params as $key => $value) {
        $refs[] = &$params[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function operations_delivery_scope(mysqli $conn, string $alias = 't'): array {
    $prefix = $alias !== '' ? $alias . '.' : '';
    $conditions = [];
    $params = [];
    $types = '';

    if (ticket_table_column_exists($conn, 'parent_ticket_id')) {
        $conditions[] = "{$prefix}parent_ticket_id IS NULL";
    }
    if (ticket_table_column_exists($conn, 'is_archived')) {
        $conditions[] = "COALESCE({$prefix}is_archived, 0) = 0";
    }
    if (ticket_table_column_exists($conn, 'is_skipped')) {
        $conditions[] = "COALESCE({$prefix}is_skipped, 0) = 0";
    }
    if (ticket_table_column_exists($conn, 'archive_request_status')) {
        $conditions[] = "COALESCE({$prefix}archive_request_status, 'none') <> 'approved'";
    }

    if (is_admin() || auth_has_global_scope()) {
        // Full and Limited Access can review operations across all branches and departments.
    } elseif (is_staff()) {
        $branch = normalize_branch(current_branch());
        $conditions[] = "(LOWER({$prefix}sender_branch) = LOWER(?) OR LOWER({$prefix}receiver_branch) = LOWER(?) OR LOWER({$prefix}hub_branch) = LOWER(?))";
        $types .= 'sss';
        $params[] = $branch;
        $params[] = $branch;
        $params[] = $branch;
    } elseif (is_department()) {
        $department = (string)current_department();
        if (strcasecmp($department, 'Admin') === 0) {
            $conditions[] = "({$prefix}direction = 'branch_to_ho' OR ({$prefix}direction = 'ho_to_branch' AND LOWER({$prefix}dept_tag) = LOWER('Admin')) OR ({$prefix}direction = 'department_to_department' AND (LOWER({$prefix}sender_branch) = LOWER('Admin') OR LOWER({$prefix}receiver_branch) = LOWER('Admin'))))";
        } elseif (strcasecmp($department, ticket_stock_management_department()) === 0) {
            $conditions[] = "({$prefix}direction = 'ho_to_branch' OR LOWER({$prefix}dept_tag) = LOWER(?) OR ({$prefix}direction = 'department_to_department' AND (LOWER({$prefix}sender_branch) = LOWER(?) OR LOWER({$prefix}receiver_branch) = LOWER(?))))";
            $types .= 'sss';
            $params[] = $department;
            $params[] = $department;
            $params[] = $department;
        } else {
            $conditions[] = "(LOWER({$prefix}dept_tag) = LOWER(?) OR ({$prefix}direction = 'department_to_department' AND (LOWER({$prefix}sender_branch) = LOWER(?) OR LOWER({$prefix}receiver_branch) = LOWER(?))))";
            $types .= 'sss';
            $params[] = $department;
            $params[] = $department;
            $params[] = $department;
        }
    }

    return [
        'sql' => $conditions ? implode(' AND ', $conditions) : '1=1',
        'types' => $types,
        'params' => $params,
    ];
}

function operations_fetch_delivery_tickets(mysqli $conn, int $limit = 800, string $extraSql = '', string $extraTypes = '', array $extraParams = []): array {
    if (!operations_table_exists($conn, 'tickets')) return [];

    $limit = max(1, min($limit, 5000));
    $scope = operations_delivery_scope($conn, 't');
    $sql = "SELECT t.* FROM tickets t WHERE {$scope['sql']}";
    if (trim($extraSql) !== '') {
        $sql .= ' AND (' . $extraSql . ')';
    }
    $sql .= " ORDER BY COALESCE(t.updated_at, t.created_at) ASC, t.id ASC LIMIT {$limit}";

    $params = array_merge($scope['params'], $extraParams);
    $types = $scope['types'] . $extraTypes;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log('ArgentSphere operations delivery query failed: ' . $conn->error . ' | SQL: ' . $sql);
        return [];
    }
    operations_bind($stmt, $types, $params);
    if (!$stmt->execute()) {
        error_log('ArgentSphere operations delivery execute failed: ' . $stmt->error);
        $stmt->close();
        return [];
    }
    $result = $stmt->get_result();
    $rows = [];
    while ($result && ($row = $result->fetch_assoc())) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}


function operations_delivery_method_ready(mysqli $conn, array $ticket): bool {
    if (!ticket_requires_delivery_method($ticket)) return true;
    $method = trim((string)($ticket['delivery_method'] ?? ''));
    if ($method === '') return false;
    static $cache = [];
    $key = strtolower($method);
    if (!array_key_exists($key, $cache)) {
        $cache[$key] = ticket_option_is_active($conn, 'delivery_method', $method);
    }
    return (bool)$cache[$key];
}

function operations_delivery_action(mysqli $conn, array $ticket): ?array {
    if (!auth_can_modify_tickets() || ticket_is_archived($ticket)) return null;

    $status = (string)($ticket['status'] ?? '');
    $ticketId = (int)($ticket['id'] ?? 0);
    $url = 'ticket_details.php?id=' . $ticketId;

    if (archive_request_is_pending($ticket)) {
        if (can_review_archive_request($ticket)) {
            return ['label' => 'Review archive request', 'icon' => 'bi-shield-check', 'tone' => 'warning', 'url' => 'archive_requests.php'];
        }
        return null;
    }

    if ($status === 'pending' && can_dispatch_ticket($ticket)) {
        if (ticket_requires_delivery_method($ticket) && !operations_delivery_method_ready($conn, $ticket)) {
            return ['label' => 'Assign delivery method', 'icon' => 'bi-truck', 'tone' => 'warning', 'url' => $url];
        }
        return ['label' => 'Dispatch delivery', 'icon' => 'bi-send-check', 'tone' => 'primary', 'url' => $url];
    }

    if ($status === 'in_transit') {
        if (ticket_uses_branch_hub($ticket) && can_hub_receive($ticket)) {
            return ['label' => 'Confirm hub drop-off', 'icon' => 'bi-building', 'tone' => 'primary', 'url' => $url];
        }
        if (is_three_way_ticket($ticket) && is_ticket_intermediary_user($ticket)) {
            return ['label' => 'Record first receiving', 'icon' => 'bi-box-arrow-in-down', 'tone' => 'primary', 'url' => $url];
        }
        if (can_standard_receive($ticket)) {
            return ['label' => 'Record final receipt', 'icon' => 'bi-check2-square', 'tone' => 'success', 'url' => $url];
        }
    }

    if ($status === 'hub_received' && can_hub_pickup($ticket)) {
        return ['label' => 'Record branch pickup', 'icon' => 'bi-box-arrow-up-right', 'tone' => 'success', 'url' => $url];
    }

    if ($status === 'admin_received' && is_ticket_intermediary_user($ticket)) {
        if (!ticket_receiving_check_is_recorded($ticket)) {
            return ['label' => 'Complete receiving check', 'icon' => 'bi-clipboard-check', 'tone' => 'warning', 'url' => $url];
        }
        return ['label' => 'Forward to final destination', 'icon' => 'bi-arrow-right-circle', 'tone' => 'primary', 'url' => $url];
    }

    if ($status === 'in_transit_to_department' && is_final_receiver_user($ticket)) {
        return ['label' => 'Record final receipt', 'icon' => 'bi-check2-square', 'tone' => 'success', 'url' => $url];
    }

    if ($status === 'return_in_transit' && can_confirm_returned_delivery($ticket)) {
        return ['label' => 'Confirm returned item', 'icon' => 'bi-arrow-return-left', 'tone' => 'danger', 'url' => $url];
    }

    return null;
}

function operations_work_action(array $ticket): ?array {
    if (!auth_can_modify_tickets() || (int)($ticket['is_archived'] ?? 0) === 1) return null;

    $status = work_ticket_effective_status($ticket);
    $module = work_ticket_normalize_module((string)($ticket['module_type'] ?? 'request'));
    $moduleLabel = $module === 'service' ? 'service' : 'request';
    $url = 'work_ticket_details.php?id=' . (int)($ticket['id'] ?? 0);
    $canManage = work_ticket_can_manage($ticket);

    $isRequester = false;
    if (is_staff()) {
        $isRequester = (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id()
            || branch_equals((string)current_branch(), (string)($ticket['source_branch'] ?? ''));
    } elseif (is_department()) {
        $isRequester = (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id();
    } elseif (is_admin()) {
        $isRequester = (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id();
    }

    if ($status === 'pending' && $canManage) {
        return ['label' => 'Review ' . $moduleLabel, 'icon' => 'bi-clipboard-check', 'tone' => 'warning', 'url' => $url];
    }
    if ($status === 'acknowledged' && $canManage) {
        return ['label' => 'Start ' . $moduleLabel, 'icon' => 'bi-play-circle', 'tone' => 'primary', 'url' => $url];
    }
    if ($status === 'in_progress' && $canManage) {
        return ['label' => 'Update active ' . $moduleLabel, 'icon' => 'bi-arrow-repeat', 'tone' => 'primary', 'url' => $url];
    }
    if ($status === 'waiting_requester' && ($isRequester || is_admin())) {
        return ['label' => 'Respond to department', 'icon' => 'bi-reply', 'tone' => 'warning', 'url' => $url];
    }

    return null;
}

function operations_priority_rank(string $priority): int {
    return match (strtolower(trim($priority))) {
        'urgent' => 4,
        'high' => 3,
        'normal' => 2,
        'low' => 1,
        default => 2,
    };
}

function operations_action_items(mysqli $conn, int $limit = 400): array {
    static $cache = [];
    $cacheKey = (int)current_user_id() . ':' . max(1, min($limit, 1000));
    if (isset($cache[$cacheKey])) return $cache[$cacheKey];

    $items = [];
    $deliveryRows = operations_fetch_delivery_tickets(
        $conn,
        min(1000, max(200, $limit * 3)),
        "t.status IN ('pending','in_transit','hub_received','admin_received','in_transit_to_department','return_in_transit')"
    );
    foreach ($deliveryRows as $ticket) {
        $action = operations_delivery_action($conn, $ticket);
        if (!$action) continue;
        $items[] = [
            'module' => 'delivery',
            'module_label' => 'Delivery',
            'ticket_no' => (string)($ticket['ticket_no'] ?? ''),
            'title' => trim((string)($ticket['item_description'] ?? '')) ?: 'Delivery ticket',
            'route' => ticket_sender_label($ticket) . ' → ' . (ticket_uses_branch_hub($ticket)
                ? ticket_branch_hub_name($ticket) . ' Hub → ' . ticket_final_destination_label($ticket)
                : ticket_final_destination_label($ticket)),
            'priority' => (string)($ticket['priority'] ?? 'normal'),
            'status' => (string)($ticket['status'] ?? ''),
            'status_label' => ticket_status_label((string)($ticket['status'] ?? ''), $ticket),
            'status_class' => ticket_status_class((string)($ticket['status'] ?? '')),
            'created_at' => (string)($ticket['created_at'] ?? ''),
            'updated_at' => (string)($ticket['updated_at'] ?? $ticket['created_at'] ?? ''),
            'action' => $action,
        ];
    }

    if (work_ticket_module_ready($conn)) {
        $access = work_ticket_access_where('wt');
        $sql = "SELECT wt.* FROM work_tickets wt WHERE wt.is_archived = 0 AND wt.status IN ('pending','acknowledged','in_progress','waiting_requester') AND {$access['sql']} ORDER BY wt.updated_at ASC LIMIT 1200";
        $params = $access['params'];
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            work_ticket_bind($stmt, $access['types'], $params);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                while ($result && ($ticket = $result->fetch_assoc())) {
                    $action = operations_work_action($ticket);
                    if (!$action) continue;
                    $module = work_ticket_normalize_module((string)$ticket['module_type']);
                    $sourceLabel = trim((string)($ticket['source_branch'] ?? ''));
                    if ($sourceLabel === '') $sourceLabel = trim((string)($ticket['source_department'] ?? ''));
                    if ($sourceLabel === '') $sourceLabel = trim((string)($ticket['created_by_name'] ?? 'Requester'));
                    $items[] = [
                        'module' => $module,
                        'module_label' => $module === 'service' ? 'Service' : 'Request',
                        'ticket_no' => (string)($ticket['ticket_no'] ?? ''),
                        'title' => trim((string)($ticket['subject'] ?? '')) ?: work_ticket_module_label($module),
                        'route' => $sourceLabel . ' → ' . trim((string)($ticket['target_department'] ?? '')),
                        'priority' => (string)($ticket['priority'] ?? 'normal'),
                        'status' => work_ticket_effective_status($ticket),
                        'status_label' => work_ticket_status_label(work_ticket_effective_status($ticket)),
                        'status_class' => work_ticket_status_class(work_ticket_effective_status($ticket)),
                        'created_at' => (string)($ticket['created_at'] ?? ''),
                        'updated_at' => (string)($ticket['updated_at'] ?? $ticket['created_at'] ?? ''),
                        'action' => $action,
                    ];
                }
            }
            $stmt->close();
        }
    }

    usort($items, static function (array $a, array $b): int {
        $priority = operations_priority_rank((string)$b['priority']) <=> operations_priority_rank((string)$a['priority']);
        if ($priority !== 0) return $priority;
        $aTime = strtotime((string)($a['updated_at'] ?: $a['created_at'])) ?: PHP_INT_MAX;
        $bTime = strtotime((string)($b['updated_at'] ?: $b['created_at'])) ?: PHP_INT_MAX;
        return $aTime <=> $bTime;
    });

    $cache[$cacheKey] = array_slice($items, 0, max(1, min($limit, 1000)));
    return $cache[$cacheKey];
}

function operations_action_summary(mysqli $conn): array {
    $items = operations_action_items($conn, 1000);
    $summary = ['total' => count($items), 'delivery' => 0, 'request' => 0, 'service' => 0, 'urgent' => 0];
    foreach ($items as $item) {
        $module = (string)($item['module'] ?? '');
        if (isset($summary[$module])) $summary[$module]++;
        if (operations_priority_rank((string)($item['priority'] ?? 'normal')) >= 4) $summary['urgent']++;
    }
    return $summary;
}

function operations_hub_summary(mysqli $conn): array {
    static $cache = [];
    $cacheKey = (int)current_user_id();
    if (isset($cache[$cacheKey])) return $cache[$cacheKey];

    $summary = ['total' => 0, 'incoming' => 0, 'ready_pickup' => 0, 'completed' => 0, 'my_hub_actions' => 0];
    if (is_department() && !auth_has_global_scope()) return $cache[$cacheKey] = $summary;

    $tickets = operations_fetch_delivery_tickets(
        $conn,
        2000,
        "t.direction = 'branch_to_branch' AND COALESCE(t.hub_branch, '') <> ''"
    );
    foreach ($tickets as $ticket) {
        $summary['total']++;
        $status = (string)($ticket['status'] ?? '');
        if ($status === 'in_transit') $summary['incoming']++;
        elseif ($status === 'hub_received') $summary['ready_pickup']++;
        elseif ($status === 'received') $summary['completed']++;
        if (($status === 'in_transit' && can_hub_receive($ticket))
            || ($status === 'hub_received' && can_hub_pickup($ticket))) {
            $summary['my_hub_actions']++;
        }
    }

    return $cache[$cacheKey] = $summary;
}

function operations_age_label(?string $date): string {
    $timestamp = $date ? strtotime($date) : false;
    if (!$timestamp) return 'Unknown age';
    $seconds = max(0, time() - $timestamp);
    if ($seconds < 3600) return max(1, (int)floor($seconds / 60)) . ' min';
    if ($seconds < 86400) return (int)floor($seconds / 3600) . ' hr';
    return (int)floor($seconds / 86400) . ' day' . ((int)floor($seconds / 86400) === 1 ? '' : 's');
}
?>
