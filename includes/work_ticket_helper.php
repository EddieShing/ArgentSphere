<?php
/* =====================================================================
   FILE: includes/work_ticket_helper.php
   PURPOSE: Shared Request and Department Service ticket module helpers.
===================================================================== */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload_helper.php';
require_once __DIR__ . '/schema_repair.php';
require_once __DIR__ . '/request_ticket_catalog.php';

function work_ticket_table_exists(mysqli $conn, string $table = 'work_tickets'): bool {
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }
    $escaped = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$escaped}'");
    $cache[$table] = $result && $result->num_rows > 0;
    return $cache[$table];
}

function work_ticket_module_ready(mysqli $conn): bool {
    return work_ticket_table_exists($conn, 'work_tickets')
        && work_ticket_table_exists($conn, 'work_ticket_comments')
        && work_ticket_table_exists($conn, 'work_ticket_attachments');
}


function work_ticket_column_exists(mysqli $conn, string $column): bool {
    return argent_schema_column_exists($conn, 'work_tickets', $column);
}

function work_ticket_request_service(array $ticket): string {
    $service = trim((string)($ticket['request_service'] ?? ''));
    if ($service !== '') return $service;
    $metadata = request_ticket_2log_decode((string)($ticket['request_details_json'] ?? ''));
    return trim((string)($metadata['service'] ?? ''));
}

function work_ticket_request_metadata(array $ticket): array {
    return request_ticket_2log_decode((string)($ticket['request_details_json'] ?? ''));
}

function work_ticket_rejection_schema_ready(mysqli $conn): bool {
    return argent_work_rejection_schema_ready($conn);
}

function work_ticket_is_legacy_rejected(array $ticket): bool {
    return (string)($ticket['status'] ?? '') === 'cancelled'
        && str_starts_with(trim((string)($ticket['resolution_notes'] ?? '')), '[REJECTED]');
}

function work_ticket_effective_status(array $ticket): string {
    return work_ticket_is_legacy_rejected($ticket) ? 'rejected' : (string)($ticket['status'] ?? 'pending');
}

function work_ticket_rejection_reason(array $ticket): string {
    $stored = trim((string)($ticket['rejection_reason'] ?? ''));
    if ($stored !== '') return $stored;
    if (!work_ticket_is_legacy_rejected($ticket)) return '';
    $notes = trim((string)($ticket['resolution_notes'] ?? ''));
    if (preg_match('/(?:^|\R)Reason:\s*(.+?)(?:\RRejected by:|$)/s', $notes, $match)) {
        return trim((string)$match[1]);
    }
    return trim(preg_replace('/^\[REJECTED\]\s*/', '', $notes) ?? '');
}

function work_ticket_normalize_module(string $module): string {
    return strtolower(trim($module)) === 'service' ? 'service' : 'request';
}

function work_ticket_module_label(string $module): string {
    return work_ticket_normalize_module($module) === 'service' ? 'Department Service' : 'Request';
}

function work_ticket_module_plural(string $module): string {
    return work_ticket_normalize_module($module) === 'service' ? 'Department Services' : 'Requests';
}

function work_ticket_prefix(string $module): string {
    return work_ticket_normalize_module($module) === 'service' ? 'SRV' : 'REQ';
}

function work_ticket_statuses(): array {
    return [
        'pending' => 'Pending Review',
        'acknowledged' => 'Acknowledged',
        'in_progress' => 'In Progress',
        'waiting_requester' => 'Waiting for Requester',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'rejected' => 'Rejected',
    ];
}

function work_ticket_status_label(string $status): string {
    $statuses = work_ticket_statuses();
    return $statuses[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

function work_ticket_status_class(string $status): string {
    $classes = [
        'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'acknowledged' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        'in_progress' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
        'waiting_requester' => 'bg-purple-subtle text-purple-emphasis border',
        'completed' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
        'cancelled' => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
        'rejected' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
    ];
    return $classes[$status] ?? 'bg-light text-dark border';
}

function work_ticket_priority_label(string $priority): string {
    $labels = ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];
    return $labels[$priority] ?? 'Normal';
}

function work_ticket_priority_class(string $priority): string {
    $classes = [
        'low' => 'bg-light text-secondary border',
        'normal' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
        'high' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'urgent' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
    ];
    return $classes[$priority] ?? $classes['normal'];
}

function work_ticket_generate_number(mysqli $conn, string $module): string {
    $prefix = work_ticket_prefix($module);
    for ($attempt = 0; $attempt < 20; $attempt++) {
        $number = sprintf('%s-%s-%04d', $prefix, date('Ymd'), random_int(1, 9999));
        $stmt = $conn->prepare('SELECT id FROM work_tickets WHERE ticket_no = ? LIMIT 1');
        $stmt->bind_param('s', $number);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$exists) {
            return $number;
        }
    }
    return sprintf('%s-%s-%s', $prefix, date('YmdHis'), random_int(10, 99));
}

function work_ticket_source_scope(): array {
    if (is_staff()) {
        return ['role' => 'staff', 'branch' => (string)current_branch(), 'department' => ''];
    }
    if (is_department()) {
        return ['role' => 'department', 'branch' => '', 'department' => (string)current_department()];
    }
    return ['role' => 'admin', 'branch' => '', 'department' => 'MIS'];
}

function work_ticket_access_where(string $alias = 'wt'): array {
    $prefix = $alias !== '' ? $alias . '.' : '';
    if (is_admin() || auth_has_global_scope()) {
        return ['sql' => '1=1', 'types' => '', 'params' => []];
    }
    if (is_department()) {
        return [
            'sql' => "(LOWER({$prefix}target_department) = LOWER(?) OR {$prefix}created_by_user_id = ?)",
            'types' => 'si',
            'params' => [(string)current_department(), (int)current_user_id()],
        ];
    }
    return [
        'sql' => "({$prefix}created_by_user_id = ? OR LOWER({$prefix}source_branch) = LOWER(?))",
        'types' => 'is',
        'params' => [(int)current_user_id(), (string)current_branch()],
    ];
}

function work_ticket_bind(mysqli_stmt $stmt, string $types, array &$params): void {
    if ($types === '' || empty($params)) {
        return;
    }
    $refs = [];
    $refs[] = $types;
    foreach ($params as $key => $value) {
        $refs[] = &$params[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function work_ticket_find(mysqli $conn, int $id): ?array {
    if ($id <= 0 || !work_ticket_module_ready($conn)) {
        return null;
    }
    $access = work_ticket_access_where('wt');
    $sql = "SELECT wt.*, u.email AS creator_email
            FROM work_tickets wt
            LEFT JOIN users u ON u.id = wt.created_by_user_id
            WHERE wt.id = ? AND {$access['sql']} LIMIT 1";
    $params = array_merge([$id], $access['params']);
    $types = 'i' . $access['types'];
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    work_ticket_bind($stmt, $types, $params);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row || !work_ticket_can_view($row)) {
        return null;
    }
    return $row;
}

function work_ticket_can_manage(array $ticket): bool {
    if (!auth_can_modify_tickets()) {
        return false;
    }
    if (is_admin()) {
        return true;
    }
    return is_department()
        && strcasecmp((string)($ticket['target_department'] ?? ''), (string)current_department()) === 0;
}

function work_ticket_can_comment(array $ticket): bool {
    return auth_can_comment() && work_ticket_can_view($ticket);
}

function work_ticket_can_view(array $ticket): bool {
    $module = work_ticket_normalize_module((string)($ticket['module_type'] ?? 'request'));
    $isArchived = (int)($ticket['is_archived'] ?? 0) === 1;
    if ($isArchived && !auth_can($module . '_archive')) {
        return false;
    }
    if (is_admin() || auth_has_global_scope()) {
        return true;
    }
    if (is_department()) {
        return strcasecmp((string)($ticket['target_department'] ?? ''), (string)current_department()) === 0
            || (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id();
    }
    return (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id()
        || strcasecmp((string)($ticket['source_branch'] ?? ''), (string)current_branch()) === 0;
}

function work_ticket_can_archive(array $ticket): bool {
    if (!auth_can_modify_tickets() || !auth_can('archive_request')) {
        return false;
    }
    if (is_admin()) {
        return true;
    }
    $isCreator = (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id();
    return $isCreator && in_array(work_ticket_effective_status($ticket), ['pending', 'cancelled', 'rejected', 'completed'], true);
}

function work_ticket_can_reject(array $ticket): bool {
    if (!work_ticket_can_manage($ticket) || (int)($ticket['is_archived'] ?? 0) === 1) {
        return false;
    }
    return in_array(work_ticket_effective_status($ticket), ['pending', 'acknowledged', 'in_progress', 'waiting_requester'], true);
}

function work_ticket_notification_type(string $event, int $ticketId): string {
    $event = preg_replace('/[^a-z0-9_]/', '', strtolower($event)) ?: 'update';
    return 'work_ticket_' . $event . '_' . max(0, $ticketId);
}

function work_ticket_notify_user(mysqli $conn, int $userId, int $ticketId, string $message, string $event): void {
    if ($userId <= 0 || !function_exists('create_general_notification')) return;
    create_general_notification($conn, $userId, $message, work_ticket_notification_type($event, $ticketId));
}

function work_ticket_notify_source(mysqli $conn, array $ticket, int $ticketId, string $message, string $event): void {
    $notified = [];
    $creatorId = (int)($ticket['created_by_user_id'] ?? 0);
    if ($creatorId > 0) {
        work_ticket_notify_user($conn, $creatorId, $ticketId, $message, $event);
        $notified[$creatorId] = true;
    }

    if ((string)($ticket['source_role'] ?? '') === 'staff' && trim((string)($ticket['source_branch'] ?? '')) !== '') {
        $scope = (string)$ticket['source_branch'];
        $stmt = $conn->prepare("SELECT id FROM users WHERE role='staff' AND account_status='active' AND LOWER(branch)=LOWER(?)");
    } elseif (trim((string)($ticket['source_department'] ?? '')) !== '') {
        $scope = (string)$ticket['source_department'];
        $stmt = $conn->prepare("SELECT id FROM users WHERE role='department' AND account_status='active' AND LOWER(department)=LOWER(?)");
    } else {
        return;
    }
    if (!$stmt) return;
    $stmt->bind_param('s', $scope);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $userId = (int)$row['id'];
        if ($userId <= 0 || isset($notified[$userId])) continue;
        work_ticket_notify_user($conn, $userId, $ticketId, $message, $event);
        $notified[$userId] = true;
    }
    $stmt->close();
}

function work_ticket_allowed_transitions(string $status): array {
    $map = [
        'pending' => ['acknowledged', 'cancelled'],
        'acknowledged' => ['in_progress', 'waiting_requester', 'cancelled'],
        'in_progress' => ['waiting_requester', 'completed', 'cancelled'],
        'waiting_requester' => ['in_progress', 'completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
        'rejected' => [],
    ];
    return $map[$status] ?? [];
}

function work_ticket_notify_department(mysqli $conn, string $department, string $message): void {
    if (!function_exists('create_general_notification')) {
        return;
    }
    $stmt = $conn->prepare("SELECT id FROM users WHERE role = 'department' AND account_status = 'active' AND LOWER(department) = LOWER(?)");
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('s', $department);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($user = $result->fetch_assoc()) {
        create_general_notification($conn, (int)$user['id'], $message, 'work_ticket');
    }
    $stmt->close();
}

function work_ticket_store_attachment(mysqli $conn, int $ticketId, array $file): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $errors = validate_upload($file);
    if (!empty($errors)) {
        throw new RuntimeException(implode(' ', $errors));
    }
    $destDir = __DIR__ . '/../uploads/work_tickets/' . $ticketId;
    if (!upload_prepare_directory($destDir)) {
        throw new RuntimeException('Unable to create the attachment storage folder.');
    }
    $temporaryPath = (string)$file['tmp_name'];
    // Detect the server-verified MIME while the PHP temporary upload still
    // exists. move_uploaded_file() removes that temporary path on success.
    $mimeType = substr(upload_detect_mime($temporaryPath) ?: 'application/octet-stream', 0, 120);
    $ext = upload_stored_extension($file);
    $storedName = bin2hex(random_bytes(24)) . ($ext !== '' ? '.' . $ext : '');
    $destPath = $destDir . '/' . $storedName;
    if (!move_uploaded_file($temporaryPath, $destPath)) {
        throw new RuntimeException('Unable to save the attachment.');
    }
    @chmod($destPath, 0640);
    $originalName = substr(basename(str_replace('\\', '/', (string)$file['name'])), 0, 255);
    $size = (int)(filesize($destPath) ?: ($file['size'] ?? 0));
    $uploadedBy = (int)current_user_id();
    $stmt = $conn->prepare('INSERT INTO work_ticket_attachments (work_ticket_id, uploaded_by_user_id, original_name, stored_name, mime_type, file_size) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iisssi', $ticketId, $uploadedBy, $originalName, $storedName, $mimeType, $size);
    $stmt->execute();
    $stmt->close();
    return $storedName;
}
?>
