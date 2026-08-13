<?php
/* =====================================================================
   FILE: manage_ticket_options.php
   PURPOSE: Central management of editable ticket-form selections.
            MIS manages all groups. Branch accounts manage only the Staff
            Members assigned to their own branch.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';
require_once 'includes/ticket_option_helper.php';

if (!is_admin() && !(is_staff() && auth_can('delivery_create'))) {
    header('Location: home.php?error=access_denied');
    exit();
}

$pageTitle = 'Ticket Options';
$error = '';
$success = '';
$definitions = ticket_option_definitions();
$isBranchManager = is_staff();
$availableDefinitions = $isBranchManager
    ? ['staff_member' => $definitions['staff_member']]
    : $definitions;
if (!$isBranchManager) {
    $availableDefinitions['access_levels'] = [
        'label' => 'Access Levels',
        'singular' => 'Account Access Level',
    ];
}
$defaultType = $isBranchManager ? 'staff_member' : 'delivery_method';
$selectedType = trim((string)($_GET['type'] ?? $_POST['option_type'] ?? $defaultType));
if (!isset($availableDefinitions[$selectedType])) {
    $selectedType = $defaultType;
}

$ready = ticket_options_table_exists($conn);
$accessLevelReady = auth_user_column_exists($conn, 'access_level');
$branchScopeReady = $ready && ticket_options_support_branch_scope($conn);
$seededOptionCount = (!$isBranchManager && $ready)
    ? ticket_option_seed_missing_defaults($conn, (int)current_user_id())
    : 0;
if ($seededOptionCount > 0) {
    $success = $seededOptionCount . ' complete 2LOG selections were added to Ticket Options.';
}

function ticket_options_clean_branch(string $branch): string {
    return trim(preg_replace('/\s+/', ' ', $branch));
}

function ticket_options_branch_list(mysqli $conn): array {
    $branches = [];
    $result = $conn->query(
        "SELECT DISTINCT branch FROM users
         WHERE role = 'staff' AND account_status = 'active'
           AND TRIM(COALESCE(branch,'')) <> ''
         ORDER BY branch ASC"
    );
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $branch = ticket_options_clean_branch((string)($row['branch'] ?? ''));
            if ($branch !== '') {
                $branches[strtolower($branch)] = $branch;
            }
        }
    }
    // Allows MIS to maintain Head Office employees used by department tickets.
    $branches['head office'] = 'Head Office';
    natcasesort($branches);
    return array_values($branches);
}

function ticket_options_canonical_branch(array $branches, string $requested): string {
    $requested = ticket_options_clean_branch($requested);
    foreach ($branches as $branch) {
        if (strcasecmp($branch, $requested) === 0) {
            return $branch;
        }
    }
    return '';
}


function ticket_options_allowed_access_levels(string $role): array {
    if ($role === 'staff') {
        return ['limited', 'branch_access', 'large', 'medium', 'small', 'view_only'];
    }
    if ($role === 'department') {
        return ['limited', 'department_access', 'large', 'medium', 'small', 'view_only'];
    }
    return ['full'];
}

function ticket_options_account_assignment(array $user): string {
    if (($user['role'] ?? '') === 'staff') {
        return trim((string)($user['branch'] ?? '')) ?: 'Unassigned Branch';
    }
    if (($user['role'] ?? '') === 'department') {
        return trim((string)($user['department'] ?? '')) ?: 'Head Office';
    }
    return 'MIS Administration';
}

function option_cascade_rename(mysqli $conn, string $type, string $oldLabel, string $newLabel): void {
    if ($type === 'delivery_method') {
        $stmt = $conn->prepare('UPDATE tickets SET delivery_method = ? WHERE LOWER(delivery_method) = LOWER(?)');
        $stmt->bind_param('ss', $newLabel, $oldLabel);
        $stmt->execute();
        $stmt->close();
        return;
    }

    if ($type === 'department') {
        $authVersionColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'auth_version'");
        $userDepartmentUpdate = ($authVersionColumn && $authVersionColumn->num_rows > 0)
            ? "UPDATE users SET department = ?, auth_version = auth_version + 1 WHERE role = 'department' AND LOWER(department) = LOWER(?)"
            : "UPDATE users SET department = ? WHERE role = 'department' AND LOWER(department) = LOWER(?)";
        $queries = [
            $userDepartmentUpdate,
            "UPDATE tickets SET dept_tag = ? WHERE LOWER(dept_tag) = LOWER(?)",
            "UPDATE tickets SET sender_branch = ? WHERE direction = 'department_to_department' AND LOWER(sender_branch) = LOWER(?)",
            "UPDATE tickets SET receiver_branch = ? WHERE direction = 'department_to_department' AND LOWER(receiver_branch) = LOWER(?)",
        ];
        foreach ($queries as $sql) {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ss', $newLabel, $oldLabel);
            $stmt->execute();
            $stmt->close();
        }
        $workTable = $conn->query("SHOW TABLES LIKE 'work_tickets'");
        if ($workTable && $workTable->num_rows > 0) {
            foreach ([
                'UPDATE work_tickets SET source_department = ? WHERE LOWER(source_department) = LOWER(?)',
                'UPDATE work_tickets SET target_department = ? WHERE LOWER(target_department) = LOWER(?)',
            ] as $sql) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $newLabel, $oldLabel);
                $stmt->execute();
                $stmt->close();
            }
        }
        return;
    }

    if (in_array($type, ['request_category', 'service_category'], true)) {
        $workTable = $conn->query("SHOW TABLES LIKE 'work_tickets'");
        if ($workTable && $workTable->num_rows > 0) {
            $module = $type === 'request_category' ? 'request' : 'service';
            $stmt = $conn->prepare("UPDATE work_tickets SET category = ? WHERE module_type = ? AND LOWER(category) = LOWER(?)");
            $stmt->bind_param('sss', $newLabel, $module, $oldLabel);
            $stmt->execute();
            $stmt->close();
        }
        return;
    }

    $definition = ticket_option_definitions()[$type] ?? [];
    if (($definition['section'] ?? '') === '2log_concerns' && trim((string)($definition['request_service'] ?? '')) !== '') {
        $workTable = $conn->query("SHOW TABLES LIKE 'work_tickets'");
        $serviceColumn = $workTable && $workTable->num_rows > 0
            ? $conn->query("SHOW COLUMNS FROM work_tickets LIKE 'request_service'")
            : false;
        if ($serviceColumn && $serviceColumn->num_rows > 0) {
            $service = (string)$definition['request_service'];
            $stmt = $conn->prepare(
                "UPDATE work_tickets SET category = ?
                 WHERE module_type = 'request' AND LOWER(request_service) = LOWER(?)
                   AND LOWER(category) = LOWER(?)"
            );
            $stmt->bind_param('sss', $newLabel, $service, $oldLabel);
            $stmt->execute();
            $stmt->close();
        }
    }
}

$branchList = ticket_options_branch_list($conn);
$currentBranch = $isBranchManager ? ticket_options_clean_branch((string)current_branch()) : '';
$branchFilter = $isBranchManager
    ? $currentBranch
    : ticket_options_canonical_branch($branchList, (string)($_GET['branch'] ?? $_POST['branch_filter'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedType === 'access_levels') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } elseif (!is_admin()) {
        $error = 'Only the MIS Administrator may change account access levels.';
    } elseif (!$accessLevelReady) {
        $error = 'The access-level database fields are unavailable. Open System Debugger and repair the database schema.';
    } else {
        $action = trim((string)($_POST['action'] ?? ''));
        $targetUserId = (int)($_POST['user_id'] ?? 0);
        $requestedLevel = strtolower(trim((string)($_POST['access_level'] ?? '')));
        $reason = trim((string)($_POST['security_reason'] ?? ''));

        if ($action !== 'update_access_level' || $targetUserId <= 0) {
            $error = 'Invalid access-level update request.';
        } elseif ($reason === '' || mb_strlen($reason) > 255) {
            $error = 'Enter a reason for the access-level change, up to 255 characters.';
        } else {
            $targetStmt = $conn->prepare(
                'SELECT id, username, full_name, role, access_level, branch, department, account_status
                 FROM users WHERE id = ? LIMIT 1'
            );
            if (!$targetStmt) {
                $error = 'Unable to load the selected account.';
            } else {
                $targetStmt->bind_param('i', $targetUserId);
                $targetStmt->execute();
                $target = $targetStmt->get_result()->fetch_assoc();
                $targetStmt->close();

                if (!$target) {
                    $error = 'Account not found.';
                } elseif ((string)$target['role'] === 'admin') {
                    $error = 'MIS Administrator accounts are permanently assigned to Full Access.';
                } else {
                    $targetRole = (string)$target['role'];
                    $newLevel = auth_normalize_access_level($requestedLevel, $targetRole);
                    $allowedLevels = ticket_options_allowed_access_levels($targetRole);
                    $oldLevel = auth_normalize_access_level((string)$target['access_level'], $targetRole);

                    if (!in_array($newLevel, $allowedLevels, true)) {
                        $error = 'The selected access level is not valid for this account type.';
                    } elseif ($newLevel === $oldLevel) {
                        $success = 'No access-level change was needed for ' . ((string)$target['full_name'] ?: (string)$target['username']) . '.';
                    } else {
                        $hasAuthVersion = auth_user_column_exists($conn, 'auth_version');
                        $sql = $hasAuthVersion
                            ? "UPDATE users SET access_level = ?, auth_version = auth_version + 1 WHERE id = ? AND role <> 'admin'"
                            : "UPDATE users SET access_level = ? WHERE id = ? AND role <> 'admin'";
                        $update = $conn->prepare($sql);
                        if (!$update) {
                            $error = 'Unable to prepare the access-level update.';
                        } else {
                            $update->bind_param('si', $newLevel, $targetUserId);
                            $update->execute();
                            $changed = $update->affected_rows > 0;
                            $update->close();

                            if (!$changed) {
                                $error = 'The account access level could not be updated.';
                            } else {
                                $oldLabel = auth_access_level_label($oldLevel, $targetRole);
                                $newLabel = auth_access_level_label($newLevel, $targetRole);
                                $accountLabel = trim((string)$target['full_name']) ?: (string)$target['username'];
                                notify_target_account(
                                    $conn,
                                    $targetUserId,
                                    'MIS changed this account access level from ' . $oldLabel . ' to ' . $newLabel . '. Reason: ' . $reason,
                                    'account_access_changed'
                                );
                                record_account_security_event(
                                    $conn,
                                    $targetUserId,
                                    (int)current_user_id(),
                                    'access_level_changed',
                                    $oldLevel . ' to ' . $newLevel . '. Reason: ' . $reason
                                );
                                log_activity(
                                    $conn,
                                    'change_access_level_ticket_options',
                                    (string)$target['username'],
                                    $oldLevel . ' to ' . $newLevel . '. Reason: ' . $reason
                                );
                                $success = $accountLabel . ' is now assigned to ' . $newLabel . '.'
                                    . ($hasAuthVersion ? ' Existing sessions were invalidated so the new access applies immediately.' : ' The new access applies on the next page request.');
                            }
                        }
                    }
                }
            }
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $ready) {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } else {
        $action = trim((string)($_POST['action'] ?? ''));
        $type = trim((string)($_POST['option_type'] ?? ''));
        $id = (int)($_POST['id'] ?? 0);
        $isStaffType = $type === 'staff_member';
        $selectedType = isset($availableDefinitions[$type]) ? $type : $selectedType;

        if ($isBranchManager && $type !== 'staff_member') {
            $error = 'Branch accounts may manage only their own Staff Member Name selections.';
        } elseif (!isset($availableDefinitions[$type])) {
            $error = 'Invalid option group.';
        } elseif ($action === 'add' && !ticket_option_group_allows_add($type)) {
            $error = 'This system-linked option group does not allow additional selections.';
        } elseif ($isStaffType && !$branchScopeReady) {
            $error = 'The branch-staff option fields are unavailable. Open System Debugger and repair the database schema.';
        }

        $staffCode = '';
        $staffName = '';
        $staffBranch = '';
        if ($error === '' && $isStaffType) {
            $staffCode = trim(preg_replace('/\s+/', ' ', (string)($_POST['staff_code'] ?? '')));
            $staffName = trim(preg_replace('/\s+/', ' ', (string)($_POST['staff_name'] ?? '')));
            $label = ticket_option_format_staff($staffCode, $staffName);
            $staffBranch = $isBranchManager
                ? $currentBranch
                : ticket_options_canonical_branch($branchList, (string)($_POST['staff_branch'] ?? ''));
            if (in_array($action, ['add', 'update'], true) && $staffBranch === '') {
                $error = 'Select the branch where this employee is assigned.';
            }
        } else {
            $label = trim(preg_replace('/\s+/', ' ', (string)($_POST['option_label'] ?? '')));
        }

        $sortOrder = max(0, min(9999, (int)($_POST['sort_order'] ?? 0)));

        if ($error === '' && $isStaffType && in_array($action, ['add', 'update'], true) && $staffName === '') {
            $error = 'Enter the employee name.';
        } elseif ($error === '' && $isStaffType && in_array($action, ['add', 'update'], true) && $staffCode === '') {
            $error = 'Enter the employee code.';
        } elseif ($error === '' && in_array($action, ['add', 'update'], true) && ($label === '' || mb_strlen($label) > 150)) {
            $error = 'Enter a selection label of up to 150 characters.';
        }

        if ($error === '') {
            try {
                $conn->begin_transaction();
                $actorId = (int)current_user_id();

                if ($action === 'add') {
                    if ($isStaffType) {
                        $existing = $conn->prepare(
                            "SELECT id, is_active FROM ticket_options
                             WHERE option_type = ? AND LOWER(option_label) = LOWER(?)
                               AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))
                             LIMIT 1"
                        );
                        $existing->bind_param('sss', $type, $label, $staffBranch);
                    } else {
                        $existing = $conn->prepare(
                            "SELECT id, is_active FROM ticket_options
                             WHERE option_type = ? AND LOWER(option_label) = LOWER(?) LIMIT 1"
                        );
                        $existing->bind_param('ss', $type, $label);
                    }
                    $existing->execute();
                    $row = $existing->get_result()->fetch_assoc();
                    $existing->close();

                    if ($row) {
                        if ($isStaffType) {
                            $restore = $conn->prepare('UPDATE ticket_options SET is_active = 1, sort_order = ?, branch_name = ?, updated_by = ? WHERE id = ?');
                            $rowId = (int)$row['id'];
                            $restore->bind_param('isii', $sortOrder, $staffBranch, $actorId, $rowId);
                        } else {
                            $restore = $conn->prepare('UPDATE ticket_options SET is_active = 1, sort_order = ?, updated_by = ? WHERE id = ?');
                            $rowId = (int)$row['id'];
                            $restore->bind_param('iii', $sortOrder, $actorId, $rowId);
                        }
                        $restore->execute();
                        $restore->close();
                        $success = 'The existing selection was reactivated.';
                    } else {
                        if ($isStaffType) {
                            $insert = $conn->prepare(
                                'INSERT INTO ticket_options (option_type, option_label, branch_name, is_active, sort_order, created_by, updated_by)
                                 VALUES (?, ?, ?, 1, ?, ?, ?)'
                            );
                            $insert->bind_param('sssiii', $type, $label, $staffBranch, $sortOrder, $actorId, $actorId);
                        } else {
                            $insert = $conn->prepare(
                                'INSERT INTO ticket_options (option_type, option_label, is_active, sort_order, created_by, updated_by)
                                 VALUES (?, ?, 1, ?, ?, ?)'
                            );
                            $insert->bind_param('ssiii', $type, $label, $sortOrder, $actorId, $actorId);
                        }
                        if (!$insert->execute()) {
                            throw new RuntimeException($insert->error);
                        }
                        $insert->close();
                        $success = 'Selection added successfully.';
                    }
                    $details = $isStaffType ? $label . ' | Branch: ' . $staffBranch : $label;
                    log_activity($conn, 'add_ticket_option', $definitions[$type]['singular'], $details);
                } elseif ($action === 'update') {
                    $fetch = $conn->prepare('SELECT * FROM ticket_options WHERE id = ? AND option_type = ? LIMIT 1');
                    $fetch->bind_param('is', $id, $type);
                    $fetch->execute();
                    $current = $fetch->get_result()->fetch_assoc();
                    $fetch->close();
                    if (!$current) {
                        throw new RuntimeException('Selection not found.');
                    }

                    $currentBranchScope = ticket_options_clean_branch((string)($current['branch_name'] ?? ''));
                    if ($isBranchManager && ($type !== 'staff_member' || strcasecmp($currentBranchScope, $currentBranch) !== 0)) {
                        throw new RuntimeException('You may edit only employees assigned to your own branch.');
                    }

                    $oldLabel = (string)$current['option_label'];
                    if (ticket_option_label_is_locked($type, $oldLabel) && strcasecmp($oldLabel, $label) !== 0) {
                        throw new RuntimeException('This system-linked selection cannot be renamed. You may change its display order or active status.');
                    }

                    if ($isStaffType) {
                        $duplicate = $conn->prepare(
                            "SELECT id FROM ticket_options
                             WHERE option_type = ? AND LOWER(option_label) = LOWER(?)
                               AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))
                               AND id <> ? LIMIT 1"
                        );
                        $duplicate->bind_param('sssi', $type, $label, $staffBranch, $id);
                    } else {
                        $duplicate = $conn->prepare(
                            'SELECT id FROM ticket_options WHERE option_type = ? AND LOWER(option_label) = LOWER(?) AND id <> ? LIMIT 1'
                        );
                        $duplicate->bind_param('ssi', $type, $label, $id);
                    }
                    $duplicate->execute();
                    $duplicateRow = $duplicate->get_result()->fetch_assoc();
                    $duplicate->close();
                    if ($duplicateRow) {
                        throw new RuntimeException('Another selection already uses that label in the same branch.');
                    }

                    if (!$isStaffType) {
                        option_cascade_rename($conn, $type, $oldLabel, $label);
                        $update = $conn->prepare('UPDATE ticket_options SET option_label = ?, sort_order = ?, updated_by = ? WHERE id = ?');
                        $update->bind_param('siii', $label, $sortOrder, $actorId, $id);
                    } else {
                        $update = $conn->prepare('UPDATE ticket_options SET option_label = ?, branch_name = ?, sort_order = ?, updated_by = ? WHERE id = ?');
                        $update->bind_param('ssiii', $label, $staffBranch, $sortOrder, $actorId, $id);
                    }
                    if (!$update->execute()) {
                        throw new RuntimeException($update->error);
                    }
                    $update->close();
                    $details = $oldLabel . ' -> ' . $label;
                    if ($isStaffType) {
                        $details .= ' | Branch: ' . $currentBranchScope . ' -> ' . $staffBranch;
                    }
                    log_activity($conn, 'update_ticket_option', $definitions[$type]['singular'], $details);
                    $success = 'Selection updated successfully.';
                } elseif ($action === 'toggle') {
                    $fetch = $conn->prepare('SELECT * FROM ticket_options WHERE id = ? AND option_type = ? LIMIT 1');
                    $fetch->bind_param('is', $id, $type);
                    $fetch->execute();
                    $current = $fetch->get_result()->fetch_assoc();
                    $fetch->close();
                    if (!$current) {
                        throw new RuntimeException('Selection not found.');
                    }

                    $currentBranchScope = ticket_options_clean_branch((string)($current['branch_name'] ?? ''));
                    if ($isBranchManager && ($type !== 'staff_member' || strcasecmp($currentBranchScope, $currentBranch) !== 0)) {
                        throw new RuntimeException('You may update only employees assigned to your own branch.');
                    }

                    $newState = (int)$current['is_active'] === 1 ? 0 : 1;
                    if ($newState === 0 && ticket_option_is_protected($type, (string)$current['option_label'])) {
                        throw new RuntimeException('This receiving department is required by the delivery workflow and cannot be deactivated.');
                    }
                    if ($newState === 0 && ticket_option_group_requires_one_active($type)) {
                        $remaining = $conn->prepare(
                            'SELECT COUNT(*) AS total FROM ticket_options
                             WHERE option_type = ? AND is_active = 1 AND id <> ?'
                        );
                        $remaining->bind_param('si', $type, $id);
                        $remaining->execute();
                        $remainingCount = (int)($remaining->get_result()->fetch_assoc()['total'] ?? 0);
                        $remaining->close();
                        if ($remainingCount < 1) {
                            throw new RuntimeException('At least one active selection is required in this option group.');
                        }
                    }
                    $toggle = $conn->prepare('UPDATE ticket_options SET is_active = ?, updated_by = ? WHERE id = ?');
                    $toggle->bind_param('iii', $newState, $actorId, $id);
                    $toggle->execute();
                    $toggle->close();
                    $details = (string)$current['option_label'] . ' -> ' . ($newState ? 'Active' : 'Inactive');
                    if ($type === 'staff_member') {
                        $details .= ' | Branch: ' . $currentBranchScope;
                    }
                    log_activity($conn, 'toggle_ticket_option', $definitions[$type]['singular'], $details);
                    $success = 'Selection status updated.';
                } else {
                    throw new RuntimeException('Invalid management action.');
                }

                $conn->commit();
            } catch (Throwable $exception) {
                $conn->rollback();
                $error = $exception->getMessage();
            }
        }
    }
}

$rows = [];
$accessRows = [];
$accessSearch = trim((string)($_GET['access_q'] ?? ''));
$accessRoleFilter = in_array((string)($_GET['access_role'] ?? 'all'), ['all', 'admin', 'department', 'staff'], true)
    ? (string)($_GET['access_role'] ?? 'all')
    : 'all';
$accessStatusFilter = in_array((string)($_GET['access_status'] ?? 'active'), ['all', 'active', 'inactive'], true)
    ? (string)($_GET['access_status'] ?? 'active')
    : 'active';

if ($selectedType === 'access_levels' && is_admin() && $accessLevelReady) {
    $accessResult = $conn->query(
        "SELECT id, username, full_name, email, role, access_level, branch, department, account_status
         FROM users
         ORDER BY CASE role WHEN 'admin' THEN 1 WHEN 'department' THEN 2 ELSE 3 END,
                  full_name ASC, username ASC"
    );
    if ($accessResult) {
        while ($account = $accessResult->fetch_assoc()) {
            $account['access_level'] = auth_effective_access_level(
                $conn,
                (string)($account['access_level'] ?? ''),
                (string)($account['role'] ?? '')
            );
            $haystack = strtolower(implode(' ', [
                (string)($account['username'] ?? ''),
                (string)($account['full_name'] ?? ''),
                (string)($account['email'] ?? ''),
                (string)($account['branch'] ?? ''),
                (string)($account['department'] ?? ''),
            ]));
            if ($accessSearch !== '' && strpos($haystack, strtolower($accessSearch)) === false) {
                continue;
            }
            if ($accessRoleFilter !== 'all' && (string)$account['role'] !== $accessRoleFilter) {
                continue;
            }
            if ($accessStatusFilter !== 'all' && (string)$account['account_status'] !== $accessStatusFilter) {
                continue;
            }
            $accessRows[] = $account;
        }
    }
} elseif ($ready) {
    if ($isBranchManager && $selectedType === 'staff_member' && !$branchScopeReady) {
        // Do not expose legacy global staff entries to a branch account before
        // V31 has added enforceable branch ownership.
        $rows = [];
    } elseif ($selectedType === 'staff_member' && $branchScopeReady) {
        if ($isBranchManager || $branchFilter !== '') {
            $scope = $isBranchManager ? $currentBranch : $branchFilter;
            $stmt = $conn->prepare(
                "SELECT * FROM ticket_options
                 WHERE option_type = ?
                   AND LOWER(TRIM(COALESCE(branch_name,''))) = LOWER(TRIM(?))
                 ORDER BY sort_order ASC, option_label ASC"
            );
            $stmt->bind_param('ss', $selectedType, $scope);
        } else {
            $stmt = $conn->prepare(
                "SELECT * FROM ticket_options WHERE option_type = ?
                 ORDER BY branch_name ASC, sort_order ASC, option_label ASC"
            );
            $stmt->bind_param('s', $selectedType);
        }
    } else {
        $stmt = $conn->prepare('SELECT * FROM ticket_options WHERE option_type = ? ORDER BY sort_order ASC, option_label ASC');
        $stmt->bind_param('s', $selectedType);
    }
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
    }
}

$pageDataReady = $selectedType === 'access_levels' ? $accessLevelReady : $ready;
$optionSectionLabels = [
    'core' => 'Core Ticket Options',
    '2log_services' => '2LOG Department / Service',
    '2log_concerns' => '2LOG Concern Dropdowns',
    '2log_fields' => '2LOG Dropdown & Multiple-Selection Choices',
    'security' => 'Account Security',
];
$groupedDefinitions = [];
foreach ($availableDefinitions as $type => $definition) {
    $section = (string)($definition['section'] ?? ($type === 'access_levels' ? 'security' : 'core'));
    $groupedDefinitions[$section][$type] = $definition;
}
$selectedDefinition = $availableDefinitions[$selectedType] ?? [];

require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi <?= $selectedType === 'access_levels' ? 'bi-shield-lock-fill' : 'bi-ui-checks-grid' ?>"></i></div><div><h1 class="page-title">Ticket Options</h1><div class="page-subtitle"><?= $isBranchManager ? 'Manage the employee Name selections assigned to your branch.' : ($selectedType === 'access_levels' ? 'Review and change the current access level of Branch and Department accounts.' : 'Central management for editable choices used in Delivery, Request, and Service tickets.') ?></div></div></div>
</div>

<?php if (!$pageDataReady): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> <?php if ($selectedType === 'access_levels'): ?>Account access-level fields are unavailable. Open <strong>System Debugger</strong> and repair the database schema.<?php else: ?>Required ticket-option fields are unavailable. Open <strong>System Debugger</strong> and repair the database schema.<?php endif; ?></div>
<?php else: ?>
  <?php if ($error !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success !== ''): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <?php if ($selectedType !== 'access_levels' && !$branchScopeReady): ?>
    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Employee branch assignment fields are unavailable. Open <strong>System Debugger</strong> and repair the database schema.</div>
  <?php endif; ?>

  <?php if ($isBranchManager): ?>
    <div class="alert alert-info border-0"><i class="bi bi-shield-check"></i> You are managing employees for <strong><?= htmlspecialchars($currentBranch ?: 'your assigned branch') ?></strong>. Employees from other branches are not visible and cannot be changed from this account.</div>
  <?php elseif ($selectedType === 'access_levels'): ?>
    <div class="alert alert-light border small"><i class="bi bi-gear"></i> Access Levels is available only to MIS. Administrator accounts remain protected at Full Access; Branch and Department accounts can be reassigned whenever operational permissions change.</div>
  <?php else: ?>
    <div class="alert alert-light border small"><i class="bi bi-ui-checks-grid"></i> All ticket-form selections are centralized here, including every 2LOG Department / Service, Concern dropdown, conditional dropdown, and multiple-selection list. Workflow statuses and responsible-department routing remain system-controlled.</div>
    <div class="alert alert-light border small"><i class="bi bi-building"></i> Branch destination choices still come from <strong>active Branch accounts</strong> in Manage Users, while dedicated hubs remain under Branch Locations &amp; Hubs.</div>
  <?php endif; ?>

  <?php if ($selectedType === 'staff_member'): ?>
    <div class="alert alert-light border small"><i class="bi bi-person-badge"></i> Each employee must have an Employee Code, Employee Name, and assigned Branch. The Delivery ticket Name field shows only employees assigned to the ticket creator's branch.</div>
  <?php endif; ?>

  <?php if (!$isBranchManager): ?>
    <div class="card p-3 mb-3">
      <form method="get" class="row g-2 align-items-end">
        <div class="col-xl-9 col-lg-8"><label class="form-label">Option Group</label><select name="type" class="form-select">
          <?php foreach ($optionSectionLabels as $sectionKey => $sectionLabel): ?>
            <?php if (empty($groupedDefinitions[$sectionKey])) continue; ?>
            <optgroup label="<?= htmlspecialchars($sectionLabel) ?>">
              <?php foreach ($groupedDefinitions[$sectionKey] as $type => $definition): ?><option value="<?= htmlspecialchars($type) ?>" <?= $selectedType === $type ? 'selected' : '' ?>><?= htmlspecialchars($definition['label']) ?></option><?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
        </select></div>
        <div class="col-xl-3 col-lg-4"><button class="btn btn-primary w-100"><i class="bi bi-folder2-open"></i> Open Option Group</button></div>
      </form>
      <?php if ($selectedType !== 'access_levels'): ?><div class="d-flex flex-wrap gap-2 mt-3"><span class="badge bg-primary-subtle text-primary-emphasis border"><?= htmlspecialchars(($optionSectionLabels[(string)($selectedDefinition['section'] ?? 'core')] ?? 'Ticket Options')) ?></span><?php if (!empty($selectedDefinition['input_type'])): ?><span class="badge bg-light text-dark border"><?= htmlspecialchars($selectedDefinition['input_type'] === 'multiselect' ? 'Multiple Selection' : 'Dropdown Selection') ?></span><?php endif; ?></div><?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($selectedType === 'access_levels'): ?>
    <div class="alert alert-warning border-0"><i class="bi bi-shield-lock-fill"></i> Access-level changes apply system-wide. Saving a new level invalidates the account's existing sessions so the updated permissions take effect immediately.</div>

    <div class="card p-3 mb-3">
      <form method="get" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="access_levels">
        <div class="col-lg-5"><label class="form-label">Search Account</label><input type="search" name="access_q" class="form-control" value="<?= htmlspecialchars($accessSearch) ?>" placeholder="Name, username, email, branch, or department"></div>
        <div class="col-lg-3 col-md-5"><label class="form-label">Account Type</label><select name="access_role" class="form-select"><option value="all" <?= $accessRoleFilter === 'all' ? 'selected' : '' ?>>All Account Types</option><option value="admin" <?= $accessRoleFilter === 'admin' ? 'selected' : '' ?>>MIS Administrator</option><option value="department" <?= $accessRoleFilter === 'department' ? 'selected' : '' ?>>Department</option><option value="staff" <?= $accessRoleFilter === 'staff' ? 'selected' : '' ?>>Branch</option></select></div>
        <div class="col-lg-2 col-md-4"><label class="form-label">Status</label><select name="access_status" class="form-select"><option value="all" <?= $accessStatusFilter === 'all' ? 'selected' : '' ?>>All</option><option value="active" <?= $accessStatusFilter === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $accessStatusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
        <div class="col-lg-2 col-md-3 d-flex gap-2"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Apply</button><a class="btn btn-outline-secondary" href="manage_ticket_options.php?type=access_levels"><i class="bi bi-arrow-counterclockwise"></i></a></div>
      </form>
    </div>

    <div class="card p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h5 class="mb-1">Account Access Levels</h5><div class="text-muted small">MIS may change Branch and Department account permissions without opening Manage Users.</div></div><span class="badge bg-light text-dark border"><?= count($accessRows) ?> accounts</span></div>
      <?php if (empty($accessRows)): ?>
        <div class="text-center text-muted py-5">No accounts match the selected filters.</div>
      <?php else: ?>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Account</th><th>Account Type</th><th>Assigned Location</th><th>Current Access</th><th>Status</th><th style="width:150px">Action</th></tr></thead><tbody>
        <?php foreach ($accessRows as $account): ?>
          <?php
            $accountRole = (string)$account['role'];
            $accountLevel = auth_normalize_access_level((string)$account['access_level'], $accountRole);
            $allowedAccountLevels = ticket_options_allowed_access_levels($accountRole);
            $roleLabel = $accountRole === 'admin' ? 'MIS Administrator' : ($accountRole === 'department' ? 'Department Account' : 'Branch Account');
            $accountName = trim((string)$account['full_name']) ?: (string)$account['username'];
          ?>
          <tr id="access-user-<?= (int)$account['id'] ?>">
            <td><strong><?= htmlspecialchars($accountName) ?></strong><div class="small text-muted">@<?= htmlspecialchars((string)$account['username']) ?><?= trim((string)$account['email']) !== '' ? ' · ' . htmlspecialchars((string)$account['email']) : '' ?></div></td>
            <td><span class="badge <?= $accountRole === 'admin' ? 'bg-primary' : ($accountRole === 'department' ? 'bg-info text-dark' : 'bg-secondary') ?>"><?= htmlspecialchars($roleLabel) ?></span></td>
            <td><?= htmlspecialchars(ticket_options_account_assignment($account)) ?></td>
            <td><span class="badge bg-primary-subtle text-primary-emphasis border"><?= htmlspecialchars(auth_access_level_label($accountLevel, $accountRole)) ?></span></td>
            <td><span class="badge <?= (string)$account['account_status'] === 'active' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>"><?= ucfirst(htmlspecialchars((string)$account['account_status'])) ?></span></td>
            <td><?php if ($accountRole === 'admin'): ?><span class="small text-muted"><i class="bi bi-lock-fill"></i> Protected</span><?php else: ?><button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#editAccess<?= (int)$account['id'] ?>"><i class="bi bi-pencil-square"></i> Edit Access</button><?php endif; ?></td>
          </tr>
          <?php if ($accountRole !== 'admin'): ?>
          <tr class="collapse" id="editAccess<?= (int)$account['id'] ?>"><td colspan="6" class="bg-light">
            <form method="post" class="row g-2 align-items-end">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="update_access_level"><input type="hidden" name="option_type" value="access_levels"><input type="hidden" name="user_id" value="<?= (int)$account['id'] ?>">
              <div class="col-lg-4"><label class="form-label small">New Access Level</label><select name="access_level" class="form-select" required><?php foreach ($allowedAccountLevels as $levelOption): ?><option value="<?= htmlspecialchars($levelOption) ?>" <?= $accountLevel === $levelOption ? 'selected' : '' ?>><?= htmlspecialchars(auth_access_level_label($levelOption, $accountRole)) ?></option><?php endforeach; ?></select></div>
              <div class="col-lg-6"><label class="form-label small">Reason for Change</label><input type="text" name="security_reason" class="form-control" maxlength="255" placeholder="Required for the security audit trail" required></div>
              <div class="col-lg-2"><button class="btn btn-primary w-100"><i class="bi bi-shield-check"></i> Save Access</button></div>
            </form>
          </td></tr>
          <?php endif; ?>
        <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  <?php else: ?>

  <?php if ($selectedType === 'staff_member' && !$isBranchManager && $branchScopeReady): ?>
    <div class="card p-3 mb-3">
      <form method="get" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="staff_member">
        <div class="col-md-8"><label class="form-label">Filter Employees by Branch</label><select name="branch" class="form-select"><option value="">All Branches</option><?php foreach ($branchList as $branch): ?><option value="<?= htmlspecialchars($branch) ?>" <?= strcasecmp($branchFilter, $branch) === 0 ? 'selected' : '' ?>><?= htmlspecialchars($branch) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i> Apply Branch Filter</button></div>
      </form>
    </div>
  <?php endif; ?>

  <div class="row g-3 align-items-start">
    <div class="col-xl-4">
      <div class="card p-4 sticky-xl-top" style="top:92px">
        <h5 class="mb-1"><?= ticket_option_group_allows_add($selectedType) ? 'Add ' . htmlspecialchars($availableDefinitions[$selectedType]['singular']) : 'About This Option Group' ?></h5>
        <p class="text-muted small"><?= htmlspecialchars((string)($selectedDefinition['description'] ?? 'New selections are active immediately.')) ?></p>
        <?php if ($selectedType === 'staff_member' && !$branchScopeReady): ?>
          <div class="alert alert-warning small mb-0">The V31 migration is required before employees can be assigned to branches.</div>
        <?php elseif (!ticket_option_group_allows_add($selectedType)): ?>
          <div class="alert alert-info small mb-0"><i class="bi bi-lock"></i> This list is tied to conditional routing. You may change display order or active status, but new selections cannot be added.</div>
        <?php else: ?>
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="option_type" value="<?= htmlspecialchars($selectedType) ?>">
            <input type="hidden" name="branch_filter" value="<?= htmlspecialchars($branchFilter) ?>">
            <?php if ($selectedType === 'staff_member'): ?>
              <?php if ($isBranchManager): ?>
                <div class="mb-3"><label class="form-label">Assigned Branch</label><input type="text" class="form-control" value="<?= htmlspecialchars($currentBranch) ?>" disabled><input type="hidden" name="staff_branch" value="<?= htmlspecialchars($currentBranch) ?>"></div>
              <?php else: ?>
                <div class="mb-3"><label class="form-label">Assigned Branch</label><select class="form-select" name="staff_branch" required><option value="">-- Select branch --</option><?php foreach ($branchList as $branch): ?><option value="<?= htmlspecialchars($branch) ?>" <?= strcasecmp($branchFilter, $branch) === 0 ? 'selected' : '' ?>><?= htmlspecialchars($branch) ?></option><?php endforeach; ?></select></div>
              <?php endif; ?>
              <div class="mb-3"><label class="form-label">Employee Code</label><input type="text" class="form-control" name="staff_code" maxlength="60" placeholder="e.g. EMP-1024" required></div>
              <div class="mb-3"><label class="form-label">Employee Name</label><input type="text" class="form-control" name="staff_name" maxlength="150" placeholder="e.g. Juan Dela Cruz" required></div>
              <div class="form-text mb-3">The Delivery ticket selector displays the employee as “Code — Name”.</div>
            <?php else: ?>
              <div class="mb-3"><label class="form-label">Selection Name</label><input type="text" class="form-control" name="option_label" maxlength="150" required></div>
            <?php endif; ?>
            <div class="mb-3"><label class="form-label">Display Order</label><input type="number" class="form-control" name="sort_order" min="0" max="9999" value="100"></div>
            <button class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add Selection</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-xl-8">
      <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="mb-1"><?= htmlspecialchars($availableDefinitions[$selectedType]['label']) ?></h5><div class="text-muted small">Inactive selections remain visible on old tickets but cannot be selected on new tickets.</div></div><span class="badge bg-light text-dark border"><?= count($rows) ?> options</span></div>
        <?php if (empty($rows)): ?>
          <div class="text-center text-muted py-5">No selections found<?= $selectedType === 'staff_member' && $branchFilter !== '' ? ' for ' . htmlspecialchars($branchFilter) : '' ?>.</div>
        <?php else: ?>
          <div class="table-responsive"><table class="table align-middle"><thead><tr><?php if ($selectedType === 'staff_member'): ?><th>Employee Code</th><th>Employee Name</th><th>Assigned Branch</th><?php else: ?><th>Name</th><?php endif; ?><th style="width:90px">Order</th><th style="width:110px">Status</th><th style="width:210px">Actions</th></tr></thead><tbody>
          <?php foreach ($rows as $row): ?>
            <?php
              $protected = ticket_option_is_protected($selectedType, (string)$row['option_label']);
              $lockedLabel = ticket_option_label_is_locked($selectedType, (string)$row['option_label']);
              $staffParts = $selectedType === 'staff_member' ? ticket_option_split_staff((string)$row['option_label']) : ['code' => '', 'name' => ''];
              $rowBranch = ticket_options_clean_branch((string)($row['branch_name'] ?? ''));
            ?>
            <tr>
              <?php if ($selectedType === 'staff_member'): ?>
                <td><strong><?= htmlspecialchars($staffParts['code']) ?></strong></td>
                <td><?= htmlspecialchars($staffParts['name']) ?></td>
                <td><span class="badge bg-primary-subtle text-primary-emphasis border"><?= htmlspecialchars($rowBranch !== '' ? $rowBranch : 'Unassigned') ?></span></td>
              <?php else: ?>
                <td><strong><?= htmlspecialchars($row['option_label']) ?></strong><?php if ($protected): ?><div class="small text-muted"><i class="bi bi-lock"></i> Required receiving department</div><?php elseif ($lockedLabel): ?><div class="small text-muted"><i class="bi bi-diagram-3"></i> System-linked label</div><?php endif; ?></td>
              <?php endif; ?>
              <td><?= (int)$row['sort_order'] ?></td>
              <td><span class="badge <?= (int)$row['is_active'] === 1 ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>"><?= (int)$row['is_active'] === 1 ? 'Active' : 'Inactive' ?></span></td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                  <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#editOption<?= (int)$row['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                  <form method="post" onsubmit="return confirm('<?= (int)$row['is_active'] === 1 ? 'Deactivate this selection?' : 'Reactivate this selection?' ?>');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="option_type" value="<?= htmlspecialchars($selectedType) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="branch_filter" value="<?= htmlspecialchars($branchFilter) ?>">
                    <button class="btn btn-sm <?= (int)$row['is_active'] === 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" <?= $protected && (int)$row['is_active'] === 1 ? 'disabled' : '' ?>><?= (int)$row['is_active'] === 1 ? 'Deactivate' : 'Activate' ?></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr class="collapse" id="editOption<?= (int)$row['id'] ?>"><td colspan="<?= $selectedType === 'staff_member' ? 6 : 4 ?>" class="bg-light">
              <form method="post" class="row g-2 align-items-end">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="option_type" value="<?= htmlspecialchars($selectedType) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="branch_filter" value="<?= htmlspecialchars($branchFilter) ?>">
                <?php if ($selectedType === 'staff_member'): ?>
                  <div class="col-md-2"><label class="form-label small">Employee Code</label><input type="text" name="staff_code" class="form-control" maxlength="60" value="<?= htmlspecialchars($staffParts['code']) ?>" required></div>
                  <div class="col-md-3"><label class="form-label small">Employee Name</label><input type="text" name="staff_name" class="form-control" maxlength="150" value="<?= htmlspecialchars($staffParts['name']) ?>" required></div>
                  <?php if ($isBranchManager): ?>
                    <div class="col-md-3"><label class="form-label small">Assigned Branch</label><input type="text" class="form-control" value="<?= htmlspecialchars($currentBranch) ?>" disabled><input type="hidden" name="staff_branch" value="<?= htmlspecialchars($currentBranch) ?>"></div>
                  <?php else: ?>
                    <div class="col-md-3"><label class="form-label small">Assigned Branch</label><select name="staff_branch" class="form-select" required><?php foreach ($branchList as $branch): ?><option value="<?= htmlspecialchars($branch) ?>" <?= strcasecmp($rowBranch, $branch) === 0 ? 'selected' : '' ?>><?= htmlspecialchars($branch) ?></option><?php endforeach; ?></select></div>
                  <?php endif; ?>
                <?php else: ?>
                  <div class="col-md-7"><label class="form-label small">Selection Name</label><input type="text" name="option_label" class="form-control" maxlength="150" value="<?= htmlspecialchars($row['option_label']) ?>" <?= $lockedLabel ? 'readonly' : '' ?> required></div>
                <?php endif; ?>
                <div class="col-md-2"><label class="form-label small">Display Order</label><input type="number" name="sort_order" class="form-control" min="0" max="9999" value="<?= (int)$row['sort_order'] ?>"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
              </form>
            </td></tr>
          <?php endforeach; ?>
          </tbody></table></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
