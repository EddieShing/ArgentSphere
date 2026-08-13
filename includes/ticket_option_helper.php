<?php
/* =====================================================================
   FILE: includes/ticket_option_helper.php
   PURPOSE: Configurable active/inactive selections used by Delivery,
            Request, and Service ticket forms.
===================================================================== */

require_once __DIR__ . '/request_ticket_catalog.php';

function ticket_option_definitions(): array {
    $definitions = [
        'delivery_method' => [
            'label' => 'Delivery Methods',
            'singular' => 'Delivery Method',
            'section' => 'core',
            'defaults' => [
                'ADL',
                'DRIVER-EDWIN',
                'DRIVER-EUGENE',
                'DRIVER-GILBERT',
                'LGT',
                'LOG',
                'MR. SPEEDY',
                'OFFICE STAFF',
                'PMMD',
                'SC / BS',
                'SCD',
                'W EXRESS / DHL',
            ],
        ],
        'department' => [
            'label' => 'Head Office Departments',
            'singular' => 'Department',
            'section' => 'core',
            'defaults' => [
                'Billing & Collection',
                'Admin',
                'Audit',
                'Accounting',
                'Treasury',
                'Stock Control / Stock Management',
                'Production',
                'Online',
                'Marketing & Creatives',
                'BT (Branch Transfer)',
                'MIS',
            ],
        ],
        'request_category' => [
            'label' => 'Request Categories',
            'singular' => 'Request Category',
            'section' => 'core',
            'defaults' => [
                'Supplies / Materials',
                'Document / Certificate',
                'Approval / Authorization',
                'System / Account Access',
                'Data / Report',
                'Marketing Collateral',
                'Branch Transfer',
                'Finance / Billing Concern',
                'Other Request',
            ],
        ],
        'service_category' => [
            'label' => 'Service Categories',
            'singular' => 'Service Category',
            'section' => 'core',
            'defaults' => [
                'IT Support',
                'Facilities / Maintenance',
                'Marketing & Creatives',
                'Administrative Support',
                'Stock / Inventory Support',
                'Branch Transfer Support',
                'Equipment / Technical Service',
                'Other Service',
            ],
        ],
        'staff_member' => [
            'label' => 'Staff Members (Employee Code, Name & Branch)',
            'singular' => 'Staff Member',
            'defaults' => [],
            'section' => 'core',
        ],
    ];
    return array_merge($definitions, request_ticket_2log_option_definitions());
}

/* ---------------------------------------------------------------------
   Staff member selections are stored as a single option_label using the
   format "EMPLOYEE CODE — Full Name". V31 adds branch_name so each branch
   owns and maintains only its own Name selections.
--------------------------------------------------------------------- */
function ticket_option_format_staff(string $code, string $name): string {
    $code = trim(preg_replace('/\s+/', ' ', $code));
    $name = trim(preg_replace('/\s+/', ' ', $name));
    if ($code === '') {
        return $name;
    }
    if ($name === '') {
        return $code;
    }
    return $code . ' — ' . $name;
}

function ticket_option_split_staff(string $label): array {
    $label = trim($label);
    $parts = preg_split('/\s*—\s*/', $label, 2);
    if (count($parts) === 2 && trim($parts[0]) !== '') {
        return ['code' => trim($parts[0]), 'name' => trim($parts[1])];
    }
    return ['code' => '', 'name' => $label];
}

function ticket_option_type_is_valid(string $type): bool {
    return array_key_exists($type, ticket_option_definitions());
}

function ticket_options_table_exists(mysqli $conn): bool {
    $result = $conn->query("SHOW TABLES LIKE 'ticket_options'");
    return $result && $result->num_rows > 0;
}

function ticket_option_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    $key = spl_object_id($conn) . ':' . $column;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }
    if (!ticket_options_table_exists($conn)) {
        return $cache[$key] = false;
    }
    $safe = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM ticket_options LIKE '{$safe}'");
    return $cache[$key] = (bool)($result && $result->num_rows > 0);
}

function ticket_options_support_branch_scope(mysqli $conn): bool {
    return ticket_option_column_exists($conn, 'branch_name');
}

function ticket_option_group_has_rows(mysqli $conn, string $type): bool {
    if (!ticket_options_table_exists($conn) || !ticket_option_type_is_valid($type)) return false;
    $stmt = $conn->prepare('SELECT id FROM ticket_options WHERE option_type = ? LIMIT 1');
    if (!$stmt) return false;
    $stmt->bind_param('s', $type);
    $stmt->execute();
    $hasRows = (bool)$stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $hasRows;
}

/**
 * Adds only missing option groups. Existing rows, active states, labels, and
 * display orders are preserved. This lets upgraded installations receive the
 * complete 2LOG configuration without a destructive migration.
 */
function ticket_option_seed_missing_defaults(mysqli $conn, ?int $actorId = null): int {
    if (!ticket_options_table_exists($conn)) return 0;
    $existingTypes = [];
    $result = $conn->query('SELECT DISTINCT option_type FROM ticket_options');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $existingTypes[(string)$row['option_type']] = true;
        }
    }

    $insert = $conn->prepare(
        'INSERT IGNORE INTO ticket_options
         (option_type, option_label, is_active, sort_order, created_by, updated_by)
         VALUES (?, ?, 1, ?, ?, ?)'
    );
    if (!$insert) return 0;
    $actor = ($actorId ?? 0) > 0 ? (int)$actorId : null;
    $inserted = 0;
    foreach (ticket_option_definitions() as $type => $definition) {
        $defaults = array_values(is_array($definition['defaults'] ?? null) ? $definition['defaults'] : []);
        if (isset($existingTypes[$type]) || !$defaults) continue;
        foreach ($defaults as $index => $label) {
            $label = trim((string)$label);
            if ($label === '') continue;
            $sortOrder = ($index + 1) * 10;
            $insert->bind_param('ssiii', $type, $label, $sortOrder, $actor, $actor);
            if ($insert->execute()) $inserted += max(0, $insert->affected_rows);
        }
    }
    $insert->close();
    return $inserted;
}

/**
 * Returns option labels. For staff_member, pass a branch to restrict the
 * Name selector to that branch. Existing callers remain backward-compatible.
 */
function ticket_option_values(
    mysqli $conn,
    string $type,
    bool $activeOnly = true,
    ?string $branch = null
): array {
    $definitions = ticket_option_definitions();
    if (!isset($definitions[$type])) {
        return [];
    }

    if (!ticket_options_table_exists($conn)) {
        return $definitions[$type]['defaults'];
    }
    if (!ticket_option_group_has_rows($conn, $type)) {
        return $definitions[$type]['defaults'];
    }
    if ($type === 'staff_member' && $branch !== null && !ticket_options_support_branch_scope($conn)) {
        // Before V31, staff options have no ownership information. Do not
        // expose a global list to a branch-scoped form.
        return [];
    }

    $sql = 'SELECT option_label FROM ticket_options WHERE option_type = ?';
    $params = [$type];
    $types = 's';

    if ($type === 'staff_member' && $branch !== null && ticket_options_support_branch_scope($conn)) {
        $sql .= " AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))";
        $params[] = trim($branch);
        $types .= 's';
    }
    if ($activeOnly) {
        $sql .= ' AND is_active = 1';
    }
    $sql .= ' ORDER BY sort_order ASC, option_label ASC';

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return $definitions[$type]['defaults'];
    }
    if ($types === 'ss') {
        $typeParam = (string)$params[0];
        $branchParam = (string)$params[1];
        $stmt->bind_param('ss', $typeParam, $branchParam);
    } else {
        $typeParam = (string)$params[0];
        $stmt->bind_param('s', $typeParam);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $values = [];
    while ($row = $result->fetch_assoc()) {
        $label = trim((string)($row['option_label'] ?? ''));
        if ($label !== '') {
            $values[] = $label;
        }
    }
    $stmt->close();

    return !empty($values) ? $values : ($activeOnly ? [] : $definitions[$type]['defaults']);
}

/**
 * Returns staff records with their assigned branch for Ticket Options and
 * branch-aware ticket selectors.
 */
function ticket_option_staff_records(
    mysqli $conn,
    ?string $branch = null,
    bool $activeOnly = true
): array {
    if (!ticket_options_table_exists($conn)) {
        return [];
    }

    $hasBranch = ticket_options_support_branch_scope($conn);
    if ($branch !== null && !$hasBranch) {
        return [];
    }
    $branchField = $hasBranch ? "COALESCE(branch_name,'') AS branch_name" : "'' AS branch_name";
    $sql = "SELECT id, option_label, {$branchField}, is_active, sort_order
            FROM ticket_options WHERE option_type = 'staff_member'";
    $params = [];
    $types = '';

    if ($branch !== null && $hasBranch) {
        $sql .= " AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))";
        $params[] = trim($branch);
        $types .= 's';
    }
    if ($activeOnly) {
        $sql .= ' AND is_active = 1';
    }
    $sql .= ' ORDER BY branch_name ASC, sort_order ASC, option_label ASC';

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    if ($types !== '') {
        $branchParam = (string)$params[0];
        $stmt->bind_param('s', $branchParam);
    }
    $stmt->execute();
    $rows = [];
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

function ticket_option_staff_is_active_for_branch(
    mysqli $conn,
    string $label,
    string $branch
): bool {
    $label = trim($label);
    $branch = trim($branch);
    if ($label === '' || $branch === '' || !ticket_options_table_exists($conn)) {
        return false;
    }

    if (!ticket_options_support_branch_scope($conn)) {
        return false;
    }

    $stmt = $conn->prepare(
        "SELECT id FROM ticket_options
         WHERE option_type = 'staff_member'
           AND LOWER(option_label) = LOWER(?)
           AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))
           AND is_active = 1
         LIMIT 1"
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('ss', $label, $branch);
    $stmt->execute();
    $active = (bool)$stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $active;
}

function ticket_option_is_active(mysqli $conn, string $type, string $label): bool {
    $label = trim($label);
    if ($label === '' || !ticket_option_type_is_valid($type)) {
        return false;
    }

    if (!ticket_options_table_exists($conn)) {
        foreach (ticket_option_definitions()[$type]['defaults'] as $default) {
            if (strcasecmp($default, $label) === 0) {
                return true;
            }
        }
        return false;
    }

    $stmt = $conn->prepare(
        'SELECT id FROM ticket_options
         WHERE option_type = ? AND LOWER(option_label) = LOWER(?) AND is_active = 1
         LIMIT 1'
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('ss', $type, $label);
    $stmt->execute();
    $active = (bool)$stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $active;
}

function ticket_option_is_protected(string $type, string $label): bool {
    if ($type !== 'department') {
        return false;
    }
    return in_array(strtolower(trim($label)), [
        'admin',
        'stock control / stock management',
    ], true);
}

function ticket_option_label_is_locked(string $type, string $label): bool {
    if (ticket_option_is_protected($type, $label)) return true;
    $definition = ticket_option_definitions()[$type] ?? [];
    if (empty($definition['lock_default_labels'])) return false;
    foreach (($definition['defaults'] ?? []) as $default) {
        if (strcasecmp(trim((string)$default), trim($label)) === 0) return true;
    }
    return false;
}

function ticket_option_group_allows_add(string $type): bool {
    $definition = ticket_option_definitions()[$type] ?? [];
    return !array_key_exists('allow_add', $definition) || (bool)$definition['allow_add'];
}

function ticket_option_group_requires_one_active(string $type): bool {
    return !empty(ticket_option_definitions()[$type]['require_one_active']);
}
?>
