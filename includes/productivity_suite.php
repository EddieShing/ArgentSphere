<?php
/* =====================================================================
   FILE: includes/productivity_suite.php
   PURPOSE: Shared helpers for feedback, mentions, recurring tickets,
            bulk actions, assignment, and productivity reporting.
===================================================================== */

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/notification_helper.php';
require_once __DIR__ . '/work_ticket_helper.php';
require_once __DIR__ . '/ticket_workflow.php';

function productivity_table_exists(mysqli $conn, string $table): bool {
    static $cache = [];
    $key = spl_object_id($conn) . ':' . $table;
    if (array_key_exists($key, $cache)) return $cache[$key];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) return false;
    $escaped = $conn->real_escape_string($table);
    $result = $conn->query("SHOW TABLES LIKE '{$escaped}'");
    return $cache[$key] = ($result && $result->num_rows > 0);
}

function productivity_column_exists(mysqli $conn, string $table, string $column): bool {
    static $cache = [];
    $key = spl_object_id($conn) . ':' . $table . ':' . $column;
    if (array_key_exists($key, $cache)) return $cache[$key];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) return false;
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `{$table}` LIKE '{$escaped}'");
    return $cache[$key] = ($result && $result->num_rows > 0);
}

function productivity_suite_ready(mysqli $conn): bool {
    return productivity_table_exists($conn, 'ticket_feedback')
        && productivity_table_exists($conn, 'ticket_mentions')
        && productivity_table_exists($conn, 'recurring_ticket_schedules');
}

function productivity_entity_type(string $type): string {
    $type = strtolower(trim($type));
    return in_array($type, ['delivery', 'request', 'service'], true) ? $type : 'delivery';
}

function productivity_normalize_ids(array $rawIds, int $limit = 100): array {
    $ids = [];
    foreach ($rawIds as $raw) {
        $id = filter_var($raw, FILTER_VALIDATE_INT);
        if ($id !== false && $id > 0) $ids[(int)$id] = true;
        if (count($ids) >= $limit) break;
    }
    return array_keys($ids);
}

function productivity_feedback_summary(mysqli $conn, string $type, int $entityId): array {
    $empty = ['count' => 0, 'average' => 0.0, 'distribution' => [1=>0,2=>0,3=>0,4=>0,5=>0], 'entries' => []];
    if ($entityId <= 0 || !productivity_table_exists($conn, 'ticket_feedback')) return $empty;
    $type = productivity_entity_type($type);
    $stmt = $conn->prepare(
        'SELECT f.rating, f.comments, f.created_at, u.username, u.full_name
         FROM ticket_feedback f
         LEFT JOIN users u ON u.id = f.submitted_by_user_id
         WHERE f.entity_type = ? AND f.entity_id = ?
         ORDER BY f.created_at DESC'
    );
    if (!$stmt) return $empty;
    $stmt->bind_param('si', $type, $entityId);
    $stmt->execute();
    $result = $stmt->get_result();
    $sum = 0;
    while ($row = $result->fetch_assoc()) {
        $rating = max(1, min(5, (int)$row['rating']));
        $empty['distribution'][$rating]++;
        $sum += $rating;
        $empty['entries'][] = $row;
    }
    $stmt->close();
    $empty['count'] = count($empty['entries']);
    $empty['average'] = $empty['count'] > 0 ? round($sum / $empty['count'], 1) : 0.0;
    return $empty;
}

function productivity_user_feedback(mysqli $conn, string $type, int $entityId, int $userId): ?array {
    if ($entityId <= 0 || $userId <= 0 || !productivity_table_exists($conn, 'ticket_feedback')) return null;
    $type = productivity_entity_type($type);
    $stmt = $conn->prepare('SELECT * FROM ticket_feedback WHERE entity_type = ? AND entity_id = ? AND submitted_by_user_id = ? LIMIT 1');
    if (!$stmt) return null;
    $stmt->bind_param('sii', $type, $entityId, $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function productivity_can_submit_delivery_feedback(array $ticket): bool {
    if (!in_array((string)($ticket['status'] ?? ''), ['received', 'returned'], true)) return false;
    $userId = (int)current_user_id();
    if ($userId <= 0) return false;
    if ((int)($ticket['created_by'] ?? 0) === $userId) return true;
    if (is_staff()) {
        $branch = (string)current_branch();
        return branch_equals($branch, (string)($ticket['sender_branch'] ?? ''))
            || branch_equals($branch, (string)($ticket['receiver_branch'] ?? ''));
    }
    if (is_department()) {
        $department = (string)current_department();
        return strcasecmp($department, (string)($ticket['dept_tag'] ?? '')) === 0
            || (($ticket['direction'] ?? '') === 'department_to_department'
                && (strcasecmp($department, (string)($ticket['sender_branch'] ?? '')) === 0
                    || strcasecmp($department, (string)($ticket['receiver_branch'] ?? '')) === 0));
    }
    return false;
}

function productivity_can_submit_work_feedback(array $ticket): bool {
    return (string)($ticket['status'] ?? '') === 'completed'
        && (int)($ticket['created_by_user_id'] ?? 0) === (int)current_user_id();
}

function productivity_extract_mentions(string $message): array {
    if (!preg_match_all('/(?<![A-Za-z0-9._-])@([A-Za-z0-9._-]{2,50})/u', $message, $matches)) return [];
    $users = [];
    foreach ($matches[1] as $username) {
        // A full stop commonly terminates a sentence after a mention; it is
        // not treated as part of the username unless another valid username
        // character follows it.
        $username = rtrim((string)$username, '.');
        if (strlen($username) < 2) continue;
        $key = strtolower($username);
        if (!isset($users[$key])) $users[$key] = $username;
    }
    return array_values($users);
}

function productivity_target_has_global_scope(array $user): bool {
    if (strtolower((string)($user['role'] ?? '')) === 'admin') return true;
    return strtolower((string)($user['access_level'] ?? '')) === 'limited';
}

function productivity_target_can_view_delivery(array $user, array $ticket): bool {
    if (productivity_target_has_global_scope($user)) return true;
    $role = strtolower((string)($user['role'] ?? ''));
    if ($role === 'staff') {
        $branch = (string)($user['branch'] ?? '');
        return branch_equals($branch, (string)($ticket['sender_branch'] ?? ''))
            || branch_equals($branch, (string)($ticket['receiver_branch'] ?? ''))
            || branch_equals($branch, (string)($ticket['hub_branch'] ?? ''))
            || (int)($ticket['created_by'] ?? 0) === (int)($user['id'] ?? 0);
    }
    if ($role === 'department') {
        $department = (string)($user['department'] ?? '');
        $direction = (string)($ticket['direction'] ?? '');
        if (strcasecmp($department, (string)($ticket['dept_tag'] ?? '')) === 0) return true;
        if ($direction === 'department_to_department') {
            return strcasecmp($department, (string)($ticket['sender_branch'] ?? '')) === 0
                || strcasecmp($department, (string)($ticket['receiver_branch'] ?? '')) === 0;
        }
        if ($direction === 'branch_to_ho' && strcasecmp($department, 'Admin') === 0) return true;
        if ($direction === 'ho_to_branch' && strcasecmp($department, ticket_stock_management_department()) === 0) return true;
    }
    return false;
}

function productivity_target_can_view_work(array $user, array $ticket): bool {
    if (productivity_target_has_global_scope($user)) return true;
    if ((int)($ticket['created_by_user_id'] ?? 0) === (int)($user['id'] ?? 0)) return true;
    $role = strtolower((string)($user['role'] ?? ''));
    if ($role === 'department') {
        return strcasecmp((string)($user['department'] ?? ''), (string)($ticket['target_department'] ?? '')) === 0;
    }
    if ($role === 'staff') {
        return strcasecmp((string)($user['branch'] ?? ''), (string)($ticket['source_branch'] ?? '')) === 0;
    }
    return false;
}

function productivity_find_mention_users(mysqli $conn, string $context, array $ticket, string $query = '', int $limit = 10): array {
    $query = trim($query);
    $like = '%' . $query . '%';
    $sql = "SELECT id, username, full_name, role, branch, department, access_level
            FROM users
            WHERE account_status = 'active' AND id <> ?";
    $types = 'i';
    $params = [(int)current_user_id()];
    if ($query !== '') {
        $sql .= ' AND (username LIKE ? OR full_name LIKE ?)';
        $types .= 'ss';
        $params[] = $like;
        $params[] = $like;
    }
    $sql .= ' ORDER BY full_name ASC, username ASC LIMIT ' . max(1, min(20, $limit));
    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    $refs = [$types];
    foreach ($params as $key => $value) $refs[] = &$params[$key];
    call_user_func_array([$stmt, 'bind_param'], $refs);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($user = $result->fetch_assoc()) {
        $allowed = $context === 'delivery'
            ? productivity_target_can_view_delivery($user, $ticket)
            : productivity_target_can_view_work($user, $ticket);
        if ($allowed) $rows[] = $user;
    }
    $stmt->close();
    return $rows;
}

function productivity_notify_mentions(
    mysqli $conn,
    string $context,
    array $ticket,
    int $commentId,
    string $message,
    int $authorId,
    string $authorName
): int {
    if (!productivity_table_exists($conn, 'ticket_mentions')) return 0;
    $usernames = productivity_extract_mentions($message);
    if (!$usernames) return 0;
    $count = 0;
    foreach ($usernames as $username) {
        $stmt = $conn->prepare("SELECT id, username, full_name, role, branch, department, access_level FROM users WHERE account_status='active' AND LOWER(username)=LOWER(?) LIMIT 1");
        if (!$stmt) continue;
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$user || (int)$user['id'] === $authorId) continue;
        $allowed = $context === 'delivery'
            ? productivity_target_can_view_delivery($user, $ticket)
            : productivity_target_can_view_work($user, $ticket);
        if (!$allowed) continue;
        $entityType = $context === 'delivery' ? 'delivery' : work_ticket_normalize_module((string)($ticket['module_type'] ?? 'request'));
        $entityId = (int)($ticket['id'] ?? 0);
        $mentionedUserId = (int)$user['id'];
        $insert = $conn->prepare(
            'INSERT IGNORE INTO ticket_mentions
             (entity_type, entity_id, comment_id, mentioned_user_id, mentioned_by_user_id)
             VALUES (?, ?, ?, ?, ?)'
        );
        if ($insert) {
            $insert->bind_param('siiii', $entityType, $entityId, $commentId, $mentionedUserId, $authorId);
            $insert->execute();
            $wasInserted = $insert->affected_rows > 0;
            $insert->close();
            if (!$wasInserted) continue;
        }
        $ticketNo = (string)($ticket['ticket_no'] ?? 'ticket');
        $notice = $authorName . ' mentioned you in ' . $ticketNo . '.';
        if ($context === 'delivery') {
            create_user_notification($conn, $mentionedUserId, $entityId, $notice, 'ticket_mention');
        } else {
            create_general_notification($conn, $mentionedUserId, $notice, 'work_ticket_mention_' . $entityId);
        }
        $count++;
    }
    return $count;
}

function productivity_active_users(mysqli $conn, string $department = ''): array {
    $sql = "SELECT id, username, full_name, role, branch, department FROM users WHERE account_status='active'";
    $params = [];
    $types = '';
    if ($department !== '') {
        $sql .= " AND (role='admin' OR (role='department' AND LOWER(department)=LOWER(?)))";
        $params[] = $department;
        $types .= 's';
    }
    $sql .= ' ORDER BY full_name ASC, username ASC';
    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    if ($types !== '') $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    $stmt->close();
    return $rows;
}

function productivity_schedule_cadences(): array {
    return ['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly'];
}

function productivity_compute_next_run(DateTimeImmutable $from, string $cadence, int $intervalCount = 1): DateTimeImmutable {
    $intervalCount = max(1, min(12, $intervalCount));
    return match ($cadence) {
        'weekly' => $from->modify('+' . $intervalCount . ' week'),
        'monthly' => $from->modify('+' . $intervalCount . ' month'),
        'quarterly' => $from->modify('+' . (3 * $intervalCount) . ' month'),
        default => $from->modify('+' . $intervalCount . ' day'),
    };
}

function productivity_process_due_schedules(mysqli $conn, int $limit = 20): array {
    $summary = ['processed' => 0, 'created' => 0, 'errors' => []];
    if (!productivity_table_exists($conn, 'recurring_ticket_schedules') || !work_ticket_module_ready($conn)) return $summary;
    $limit = max(1, min(100, $limit));
    $result = $conn->query(
        "SELECT * FROM recurring_ticket_schedules
         WHERE is_active=1 AND next_run_at <= NOW() AND (end_at IS NULL OR end_at >= NOW())
         ORDER BY next_run_at ASC LIMIT {$limit}"
    );
    if (!$result) return $summary;
    while ($schedule = $result->fetch_assoc()) {
        $summary['processed']++;
        $scheduleId = (int)$schedule['id'];
        $fresh = null;
        try {
            $conn->begin_transaction();
            $lock = $conn->prepare('SELECT * FROM recurring_ticket_schedules WHERE id=? FOR UPDATE');
            $lock->bind_param('i', $scheduleId);
            $lock->execute();
            $fresh = $lock->get_result()->fetch_assoc();
            $lock->close();
            if (!$fresh || (int)$fresh['is_active'] !== 1 || strtotime((string)$fresh['next_run_at']) > time()) {
                $conn->rollback();
                continue;
            }
            $ownerCheck = $conn->prepare("SELECT account_status FROM users WHERE id=? LIMIT 1");
            $ownerId = (int)$fresh['created_by_user_id'];
            $ownerCheck->bind_param('i', $ownerId);
            $ownerCheck->execute();
            $owner = $ownerCheck->get_result()->fetch_assoc();
            $ownerCheck->close();
            if (!$owner || strtolower((string)$owner['account_status']) !== 'active') {
                $disable = $conn->prepare('UPDATE recurring_ticket_schedules SET is_active=0 WHERE id=?');
                $disable->bind_param('i', $scheduleId);
                $disable->execute();
                $disable->close();
                $skip = $conn->prepare("INSERT INTO recurring_ticket_runs (schedule_id, scheduled_for, generated_at, status, error_message) VALUES (?,?,NOW(),'skipped','Schedule owner is inactive.')");
                $scheduledFor = (string)$fresh['next_run_at'];
                $skip->bind_param('is', $scheduleId, $scheduledFor);
                $skip->execute();
                $skip->close();
                $conn->commit();
                continue;
            }

            $template = json_decode((string)$fresh['template_json'], true, 512, JSON_THROW_ON_ERROR);
            $module = work_ticket_normalize_module((string)$fresh['module_type']);
            $ticketNo = work_ticket_generate_number($conn, $module);
            $createdBy = (int)$fresh['created_by_user_id'];
            $createdByName = (string)$fresh['created_by_name'];
            $sourceRole = (string)($template['source_role'] ?? 'admin');
            $sourceBranch = (string)($template['source_branch'] ?? '');
            $sourceDepartment = (string)($template['source_department'] ?? '');
            $targetDepartment = (string)($template['target_department'] ?? '');
            $category = (string)($template['category'] ?? 'General');
            $subject = (string)($template['subject'] ?? 'Recurring ticket');
            $description = (string)($template['description'] ?? 'Automatically generated recurring ticket.');
            $priority = in_array(($template['priority'] ?? ''), ['low','normal','high','urgent'], true) ? $template['priority'] : 'normal';
            $location = (string)($template['location_details'] ?? '');
            $leadDays = max(0, min(365, (int)($template['preferred_lead_days'] ?? 0)));
            $preferredDate = $leadDays > 0 ? date('Y-m-d', strtotime('+' . $leadDays . ' days')) : null;
            $insert = $conn->prepare(
                'INSERT INTO work_tickets
                 (ticket_no,module_type,created_by_user_id,created_by_name,source_role,source_branch,source_department,
                  target_department,category,subject,description,priority,preferred_date,location_details,recurring_schedule_id,origin_kind)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,\'recurring\')'
            );
            $insert->bind_param(
                'ssisssssssssssi',
                $ticketNo, $module, $createdBy, $createdByName, $sourceRole, $sourceBranch, $sourceDepartment,
                $targetDepartment, $category, $subject, $description, $priority, $preferredDate, $location, $scheduleId
            );
            $insert->execute();
            $ticketId = (int)$insert->insert_id;
            $insert->close();
            $runAt = new DateTimeImmutable((string)$fresh['next_run_at']);
            $next = productivity_compute_next_run($runAt, (string)$fresh['cadence'], (int)$fresh['interval_count']);
            $nextText = $next->format('Y-m-d H:i:s');
            $remainActive = empty($fresh['end_at']) || $next->getTimestamp() <= strtotime((string)$fresh['end_at']);
            $activeValue = $remainActive ? 1 : 0;
            $update = $conn->prepare('UPDATE recurring_ticket_schedules SET last_generated_at=NOW(), last_ticket_id=?, next_run_at=?, is_active=? WHERE id=?');
            $update->bind_param('isii', $ticketId, $nextText, $activeValue, $scheduleId);
            $update->execute();
            $update->close();
            $run = $conn->prepare('INSERT INTO recurring_ticket_runs (schedule_id, work_ticket_id, scheduled_for, generated_at, status) VALUES (?,?,?,NOW(),\'created\')');
            $scheduledFor = (string)$fresh['next_run_at'];
            $run->bind_param('iis', $scheduleId, $ticketId, $scheduledFor);
            $run->execute();
            $run->close();
            $conn->commit();
            try {
                if (function_exists('sla_initialize_work')) sla_initialize_work($conn, $ticketId);
                work_ticket_notify_department($conn, $targetDepartment, "Recurring {$module} ticket {$ticketNo} was generated automatically.");
            } catch (Throwable $postCommitError) {
                error_log('[ArgentSphere recurring post-create] ' . $postCommitError->getMessage());
            }
            $summary['created']++;
        } catch (Throwable $error) {
            try { $conn->rollback(); } catch (Throwable $ignored) {}
            $summary['errors'][] = 'Schedule #' . $scheduleId . ': ' . $error->getMessage();
            $fail = $conn->prepare('INSERT INTO recurring_ticket_runs (schedule_id, scheduled_for, generated_at, status, error_message) VALUES (?,NOW(),NOW(),\'failed\',?)');
            if ($fail) {
                $message = substr($error->getMessage(), 0, 1000);
                $fail->bind_param('is', $scheduleId, $message);
                $fail->execute();
                $fail->close();
            }
        }
    }
    return $summary;
}
?>
