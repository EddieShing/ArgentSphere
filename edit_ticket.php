<?php
/* =====================================================================
   FILE: edit_ticket.php
   PURPOSE: Allows a branch account to correct its own pending ticket.
            Editing is permanently locked once dispatch/in-transit starts.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/csrf.php";
require_once "includes/upload_helper.php";
require_once "includes/activity_logger.php";
require_once "includes/notification_helper.php";
require_once "includes/ticket_workflow.php";
require_once "includes/sla_helper.php";
require_ticket_operator();

if (!is_staff() && !is_department()) {
    header("Location: dashboard.php?error=access_denied");
    exit();
}

$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$error = "";

$stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ticket) {
    die("Ticket not found.");
}
$isFollowUpTicket = ticket_is_followup($ticket);

if (!user_can_view_ticket($ticket) || !can_branch_edit_ticket($ticket)) {
    if (ticket_is_archived($ticket)) {
        $_SESSION["ticket_error"] = "Only Admin can restore this archived ticket before it can be edited.";
    } elseif (archive_request_is_pending($ticket)) {
        $_SESSION["ticket_error"] = "This ticket is archived and under Admin review. Only Admin can reject and restore it before editing becomes available again.";
    } else {
        $_SESSION["ticket_error"] = "This ticket can no longer be edited. Editing is available only before it is marked in transit.";
    }
    header("Location: ticket_details.php?id=" . $id);
    exit();
}

$branchResult = $conn->query(
    "SELECT DISTINCT branch FROM users
     WHERE role = 'staff' AND account_status = 'active' AND branch <> 'Head Office'
     ORDER BY branch ASC"
);
$branchList = [];
while ($row = $branchResult->fetch_assoc()) {
    $clean = normalize_branch($row["branch"]);
    $branchList[strtolower($clean)] = $clean;
}
foreach ([(string)($ticket['sender_branch'] ?? ''), (string)($ticket['receiver_branch'] ?? '')] as $existingBranch) {
    if ($existingBranch !== '' && strcasecmp($existingBranch, 'Head Office') !== 0) {
        $clean = normalize_branch($existingBranch);
        $branchList[strtolower($clean)] = $clean;
    }
}
$branchList = array_values($branchList);
sort($branchList);

$hubRoutingReady = ticket_table_column_exists($conn, 'hub_branch');
$hubColumnCheck = $conn->query("SHOW COLUMNS FROM branch_locations LIKE 'is_delivery_hub'");
$hubRoutingReady = $hubRoutingReady && $hubColumnCheck && $hubColumnCheck->num_rows > 0;
$hubList = [];
if ($hubRoutingReady) {
    $hubResult = $conn->query(
        "SELECT DISTINCT bl.branch, bl.hub_notes
         FROM branch_locations bl
         INNER JOIN users u ON u.role='staff' AND u.account_status='active' AND LOWER(u.branch)=LOWER(bl.branch)
         WHERE bl.is_delivery_hub=1 AND LOWER(bl.branch)<>LOWER('Head Office')
         ORDER BY bl.branch ASC"
    );
    while ($hubRow = $hubResult->fetch_assoc()) {
        $cleanHub = normalize_branch((string)$hubRow['branch']);
        $hubList[strtolower($cleanHub)] = ['branch' => $cleanHub, 'notes' => trim((string)($hubRow['hub_notes'] ?? ''))];
    }
    if (!empty($ticket['hub_branch'])) {
        $existingHub = normalize_branch((string)$ticket['hub_branch']);
        if (!isset($hubList[strtolower($existingHub)])) {
            $hubList[strtolower($existingHub)] = ['branch' => $existingHub, 'notes' => 'Previously assigned hub'];
        }
    }
    $hubList = array_values($hubList);
}

$deptList = get_department_list();
$staffOptionScope = is_staff() ? normalize_branch((string)current_branch()) : 'Head Office';
$staffOptionRecords = ticket_option_staff_records($conn, $staffOptionScope, true);
$staffOptionConfiguredRecords = ticket_option_staff_records($conn, $staffOptionScope, false);
$hasConfiguredStaffOptions = !empty($staffOptionConfiguredRecords);
$staffOptionLabels = array_map(
    static fn(array $row): string => trim((string)($row['option_label'] ?? '')),
    $staffOptionRecords
);
$staffOptionLabels = array_values(array_filter($staffOptionLabels, static fn(string $label): bool => $label !== ''));
$currentTicketDepartment = trim((string)($ticket['dept_tag'] ?? ''));
if ($currentTicketDepartment !== '' && !in_array($currentTicketDepartment, $deptList, true)) {
    $deptList[] = $currentTicketDepartment;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !csrf_is_valid($_POST["csrf_token"] ?? null)) {
    $error = "Your session token expired. Refresh the page and try again.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $direction = trim($_POST["direction"] ?? "");
    $otherBranch = normalize_branch($_POST["other_branch"] ?? "");
    $toBranch = normalize_branch($_POST["to_branch"] ?? "");
    $hubBranch = normalize_branch($_POST["hub_branch"] ?? "");
    $deptTag = trim($_POST["dept_tag"] ?? "");
    $ticketedByName = trim($_POST["ticketed_by_name"] ?? "");
    $priority = sla_normalize_priority((string)($_POST["priority"] ?? ($ticket["priority"] ?? "normal")));
    $itemDescription = trim($_POST["item_description"] ?? "");
    $quantity = (int)($_POST["quantity"] ?? 0);

    if ($isFollowUpTicket) {
        // Follow-ups are simple linked records. Route fields remain only
        // for access control and are never treated as another delivery.
        $direction = (string)$ticket['direction'];
        $sender = (string)$ticket['sender_branch'];
        $receiver = (string)$ticket['receiver_branch'];
        $hubBranch = (string)($ticket['hub_branch'] ?? '');
        $deptTag = (string)$ticket['dept_tag'];
        $ticketedByName = (string)$ticket['ticketed_by_name'];
        $priority = (string)$ticket['priority'];
    } else {
        $allowedDirections = is_department()
            ? ["branch_to_ho", "ho_to_branch", "department_to_department"]
            : ["branch_to_ho", "branch_to_branch"];
        if (!in_array($direction, $allowedDirections, true)) {
            $error = "Please select a valid ticket direction for your account.";
        }

        if ($deptTag !== "" && !in_array($deptTag, $deptList, true)) {
            $deptTag = "";
        }

        if (is_department()) {
            $hubBranch = "";
            $currentDept = trim((string)current_department());

            if ($direction === "branch_to_ho") {
                $sender = $otherBranch;
                $receiver = "Head Office";
                if ($sender === "") {
                    $error = "Please select the sending branch.";
                } elseif ($deptTag === "") {
                    $error = "Please select the final target Head Office department.";
                }
            } elseif ($direction === "department_to_department") {
                $sender = $currentDept;
                $receiver = $deptTag;
                if ($receiver === "") {
                    $error = "Please select the target department.";
                } elseif (strcasecmp($sender, $receiver) === 0) {
                    $error = "The sending and target department can't be the same.";
                }
            } else {
                $direction = "ho_to_branch";
                $sender = "Head Office";
                $receiver = $otherBranch;
                $deptTag = $currentDept;
                if ($receiver === "") {
                    $error = "Please select the target branch.";
                }
            }
        } else {
            $ownBranch = normalize_branch(current_branch());
            if ($direction === "branch_to_branch") {
                $sender = $ownBranch;
                $receiver = $toBranch;
                $deptTag = "";
                if (!$hubRoutingReady) {
                    $error = "Branch-hub fields are unavailable. Open System Debugger and repair the database schema before editing a Branch Hub route.";
                } elseif ($receiver === "") {
                    $error = "Please select the receiving branch.";
                } elseif (branch_equals($sender, $receiver)) {
                    $error = "The sending and receiving branch cannot be the same.";
                } elseif ($hubBranch === "") {
                    $error = "Please select the dedicated Branch Hub.";
                } elseif (branch_equals($hubBranch, $sender) || branch_equals($hubBranch, $receiver)) {
                    $error = "The Branch Hub must be different from the sending and receiving branch.";
                } else {
                    $validHub = false;
                    foreach ($hubList as $hubOption) {
                        if (branch_equals($hubBranch, (string)$hubOption['branch'])) {
                            $hubBranch = (string)$hubOption['branch'];
                            $validHub = true;
                            break;
                        }
                    }
                    if (!$validHub) $error = "Select an active dedicated Branch Hub.";
                }
            } else {
                $direction = "branch_to_ho";
                $sender = $ownBranch;
                $receiver = "Head Office";
                $hubBranch = "";
                if ($deptTag === "") {
                    $error = "Please select the final target Head Office department.";
                }
            }
        }
    }

    if ($error === "" && ($ticketedByName === "" || strlen($ticketedByName) > 150)) {
        $error = "Please enter the name of the staff member responsible for the ticket.";
    }
    $nameChanged = strcasecmp($ticketedByName, (string)($ticket['ticketed_by_name'] ?? '')) !== 0;
    if ($error === "" && !$isFollowUpTicket && $nameChanged && $hasConfiguredStaffOptions
        && !ticket_option_staff_is_active_for_branch($conn, $ticketedByName, $staffOptionScope)) {
        $error = "Please select an active employee assigned to " . $staffOptionScope . " from the Name list.";
    }
    if ($error === "" && !array_key_exists($priority, sla_priorities())) {
        $error = "Please select a valid SLA priority.";
    }
    if ($error === "" && ($itemDescription === "" || $quantity < 1)) {
        $error = "Please complete the item description and quantity.";
    }

    $uploadErrors = [];
    if (!empty($_FILES["attachments"]["name"][0])) {
        foreach ($_FILES["attachments"]["name"] as $i => $name) {
            $singleFile = [
                "name" => $_FILES["attachments"]["name"][$i],
                "type" => $_FILES["attachments"]["type"][$i],
                "tmp_name" => $_FILES["attachments"]["tmp_name"][$i],
                "error" => $_FILES["attachments"]["error"][$i],
                "size" => $_FILES["attachments"]["size"][$i],
            ];
            $uploadErrors = array_merge(
                $uploadErrors,
                validate_upload($singleFile, $ALLOWED_UPLOAD_TYPES, $MAX_UPLOAD_SIZE_BYTES)
            );
        }
    }
    if ($error === "" && !empty($uploadErrors)) {
        $error = implode(" ", $uploadErrors);
    }

    if ($error === "") {
        $conn->begin_transaction();

        try {
            $update = $conn->prepare(
                "UPDATE tickets
                 SET direction = ?, sender_branch = ?, receiver_branch = ?, hub_branch = ?, dept_tag = ?,
                     ticketed_by_name = ?, item_description = ?,
                     quantity = ?, priority = ?, updated_at = NOW()
                 WHERE id = ? AND status = 'pending' AND is_archived = 0
                   AND COALESCE(is_skipped, 0) = 0
                   AND COALESCE(archive_request_status, 'none') <> 'approved'"
            );
            $update->bind_param(
                "sssssssisi",
                $direction,
                $sender,
                $receiver,
                $hubBranch,
                $deptTag,
                $ticketedByName,
                $itemDescription,
                $quantity,
                $priority,
                $id
            );
            $update->execute();
            if ($update->affected_rows !== 1) {
                throw new RuntimeException(
                    "The ticket was already dispatched, archived, or changed by another user. Refresh the ticket before trying again."
                );
            }
            $update->close();

            $addedFiles = 0;
            if (!empty($_FILES["attachments"]["name"][0])) {
                foreach ($_FILES["attachments"]["name"] as $i => $name) {
                    if ($_FILES["attachments"]["error"][$i] === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }

                    $singleFile = [
                        "name" => $_FILES["attachments"]["name"][$i],
                        "type" => $_FILES["attachments"]["type"][$i],
                        "tmp_name" => $_FILES["attachments"]["tmp_name"][$i],
                        "error" => $_FILES["attachments"]["error"][$i],
                        "size" => $_FILES["attachments"]["size"][$i],
                    ];
                    $storedName = store_upload($singleFile, $id);
                    if (!$storedName) {
                        throw new RuntimeException("An attachment could not be stored.");
                    }

                    $fileStmt = $conn->prepare(
                        "INSERT INTO ticket_attachments
                         (ticket_id, original_name, stored_name, file_size, uploaded_by)
                         VALUES (?, ?, ?, ?, ?)"
                    );
                    $originalName = $singleFile["name"];
                    $fileSize = (int)$singleFile["size"];
                    $uploadedBy = (int)current_user_id();
                    $fileStmt->bind_param("issii", $id, $originalName, $storedName, $fileSize, $uploadedBy);
                    if (!$fileStmt->execute()) {
                        throw new RuntimeException("An attachment record could not be saved.");
                    }
                    $fileStmt->close();
                    $addedFiles++;
                }
            }

            $changes = [];
            $fieldsToCompare = [
                "direction" => $direction,
                "sender_branch" => $sender,
                "receiver_branch" => $receiver,
                "hub_branch" => $hubBranch,
                "dept_tag" => $deptTag,
                "ticketed_by_name" => $ticketedByName,
                "item_description" => $itemDescription,
                "quantity" => $quantity,
                "priority" => $priority,
            ];
            foreach ($fieldsToCompare as $field => $newValue) {
                if ((string)($ticket[$field] ?? "") !== (string)$newValue) {
                    $changes[] = $field;
                }
            }
            if ($addedFiles > 0) {
                $changes[] = $addedFiles . " attachment(s) added";
            }

            $editorScope = is_department() ? (string)current_department() : (string)current_branch();
            log_activity(
                $conn,
                $isFollowUpTicket ? "edit_followup" : "edit_ticket",
                $ticket["ticket_no"],
                ($isFollowUpTicket ? "Follow-up updated by " : "Pending ticket updated by sender ") . $editorScope . ". Changes: " . (empty($changes) ? "form resaved" : implode(", ", $changes))
            );

            $updateMessage = $isFollowUpTicket
                ? $ticket["ticket_no"] . " follow-up details were updated under its parent ticket."
                : $ticket["ticket_no"] . " delivery details were updated by " . $editorScope . ".";
            if ($direction === "branch_to_ho") {
                notify_branch_users($conn, $sender, $id, $updateMessage);
                notify_department_users($conn, "Admin", $id, $updateMessage);
                notify_department_users($conn, $deptTag, $id, $updateMessage);
            } elseif ($direction === "ho_to_branch") {
                notify_department_users($conn, $deptTag, $id, $updateMessage);
                notify_department_users($conn, ticket_stock_management_department(), $id, $updateMessage);
                notify_branch_users($conn, $receiver, $id, $updateMessage);
            } elseif ($direction === "department_to_department") {
                notify_department_users($conn, $sender, $id, $updateMessage);
                notify_department_users($conn, $receiver, $id, $updateMessage);
            } else {
                notify_branch_users($conn, $sender, $id, $updateMessage);
                notify_branch_users($conn, $hubBranch, $id, $updateMessage . " Dedicated hub: " . $hubBranch . ".");
                notify_branch_users($conn, $receiver, $id, $updateMessage . " Pickup hub: " . $hubBranch . ".");
            }

            if (!$isFollowUpTicket) {
                sla_update_priority($conn, 'delivery', $id, $priority);
            }
            $conn->commit();
            $_SESSION["ticket_success"] = $isFollowUpTicket
                ? "Follow-up updated successfully."
                : "Ticket updated successfully. You can continue editing until it is marked in transit.";
            header("Location: ticket_details.php?id=" . $id . "&edited=1");
            exit();
        } catch (Throwable $exception) {
            $conn->rollback();
            $error = $exception->getMessage();
        }
    }

    // Keep submitted values visible after validation errors.
    $ticket["direction"] = $direction;
    $ticket["sender_branch"] = $sender ?? $ticket["sender_branch"];
    $ticket["receiver_branch"] = $receiver ?? $ticket["receiver_branch"];
    $ticket["hub_branch"] = $hubBranch ?? ($ticket["hub_branch"] ?? "");
    $ticket["dept_tag"] = $deptTag;
    $ticket["ticketed_by_name"] = $ticketedByName;
    $ticket["item_description"] = $itemDescription;
    $ticket["quantity"] = $quantity;
    $ticket["priority"] = $priority;
}

$attStmt = $conn->prepare(
    "SELECT id, original_name, file_size, uploaded_at
     FROM ticket_attachments
     WHERE ticket_id = ?
     ORDER BY uploaded_at ASC"
);
$attStmt->bind_param("i", $id);
$attStmt->execute();
$attachments = $attStmt->get_result();

$pageTitle = "Edit " . $ticket["ticket_no"];
require_once "includes/header.php";
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-pencil-square"></i></div><div><h1 class="page-title">Edit <?= htmlspecialchars($ticket["ticket_no"]) ?></h1><div class="page-subtitle"><?= $isFollowUpTicket ? 'Update the linked follow-up details.' : 'Correct ticket details before the sending side marks it in transit.' ?></div></div></div>
  <div class="page-hero-actions"><a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Ticket</a></div>
</div>

<div class="row g-4 justify-content-center align-items-start">
  <div class="col-xl-8">
    <div class="card p-4">

      <div class="alert alert-warning py-2 small">
        <i class="bi bi-lock"></i>
        <?php if ($isFollowUpTicket): ?>This is a simple follow-up under the parent ticket. Only the follow-up details, quantity, and attachments can be changed while it is open. It does not use the delivery workflow.<?php else: ?>Route and item details are editable only while the ticket is <strong>Pending Dispatch</strong>. The delivery method is managed separately from the ticket page.<?php endif; ?>
      </div>

      <?php if ($error !== ""): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>">

        <?php
          $selectedEditDirection = trim((string)($ticket["direction"] ?? (is_department() ? "ho_to_branch" : "branch_to_ho")));
          $selectedRouteBranch = (string)($_POST["other_branch"] ?? (
              $selectedEditDirection === "branch_to_ho" ? ($ticket["sender_branch"] ?? "") : ($ticket["receiver_branch"] ?? "")
          ));
        ?>
        <?php if ($isFollowUpTicket): ?>
          <div class="alert alert-primary border"><i class="bi bi-link-45deg"></i> This follow-up remains linked to its parent ticket. No route or delivery settings are shown here.</div>
          <input type="hidden" name="direction" value="<?= htmlspecialchars((string)$ticket['direction']) ?>">
          <input type="hidden" name="other_branch" value="<?= htmlspecialchars((string)($ticket['direction'] === 'branch_to_ho' ? $ticket['sender_branch'] : $ticket['receiver_branch'])) ?>">
          <input type="hidden" name="to_branch" value="<?= htmlspecialchars((string)$ticket['receiver_branch']) ?>">
          <input type="hidden" name="dept_tag" value="<?= htmlspecialchars((string)$ticket['dept_tag']) ?>">
          <input type="hidden" name="ticketed_by_name" value="<?= htmlspecialchars((string)$ticket['ticketed_by_name']) ?>">
          <input type="hidden" name="priority" value="<?= htmlspecialchars((string)$ticket['priority']) ?>">
        <?php else: ?>
        <div class="mb-3">
          <label class="form-label">Direction</label>
          <select name="direction" id="directionSelect" class="form-select" required>
            <option value="branch_to_ho" <?= $selectedEditDirection === "branch_to_ho" ? "selected" : "" ?>>Branch → Head Office</option>
            <?php if (is_department()): ?>
              <option value="ho_to_branch" <?= $selectedEditDirection === "ho_to_branch" ? "selected" : "" ?>>Head Office Department → Branch</option>
              <option value="department_to_department" <?= $selectedEditDirection === "department_to_department" ? "selected" : "" ?>>Department → Department</option>
            <?php endif; ?>
            <?php if (is_staff()): ?>
              <option value="branch_to_branch" <?= $selectedEditDirection === "branch_to_branch" ? "selected" : "" ?>>Branch → Hub → Branch</option>
            <?php endif; ?>
          </select>
          <div class="form-text" id="directionHelp">Choose the route that matches the actual sender and final destination.</div>
        </div>

        <?php if (is_department()): ?>
          <div class="mb-3" id="fieldDepartmentBranch">
            <label class="form-label" id="departmentBranchLabel">Target Branch</label>
            <select name="other_branch" id="otherBranchSelect" class="form-select">
              <option value="">-- Select branch --</option>
              <?php foreach ($branchList as $branchName): ?>
                <option value="<?= htmlspecialchars($branchName) ?>" <?= branch_equals($selectedRouteBranch, $branchName) ? "selected" : "" ?>><?= htmlspecialchars($branchName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3" id="ticketingDepartmentField">
            <label class="form-label">Ticketing Head Office Department</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars((string)current_department()) ?>" disabled>
            <div class="form-text"><i class="bi bi-lock"></i> Your department is recorded as the sending department.</div>
          </div>
        <?php else: ?>
          <div class="mb-3" id="fieldHoBranch">
            <label class="form-label">Sending Branch</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars(current_branch()) ?>" disabled>
            <div class="form-text"><i class="bi bi-lock"></i> Locked to your branch account.</div>
          </div>
          <div class="row" id="fieldBranchToBranch" style="display:none;">
            <div class="col-md-6 mb-3">
              <label class="form-label">From Branch (sending)</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars(current_branch()) ?>" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">To Branch (receiving)</label>
              <select name="to_branch" id="toBranchSelect" class="form-select">
                <option value="">-- Select branch --</option>
                <?php foreach ($branchList as $branchName): ?>
                  <?php if (!branch_equals($branchName, current_branch())): ?>
                    <option value="<?= htmlspecialchars($branchName) ?>" <?= branch_equals($ticket["receiver_branch"], $branchName) ? "selected" : "" ?>><?= htmlspecialchars($branchName) ?></option>
                  <?php endif; ?>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="mb-3" id="branchHubField" style="display:none;">
            <label class="form-label">Dedicated Branch Hub <span class="text-danger">*</span></label>
            <?php if (!$hubRoutingReady): ?>
              <div class="alert alert-warning py-2 mb-0">Run the V23 migration before editing this route.</div>
            <?php elseif (empty($hubList)): ?>
              <div class="alert alert-warning py-2 mb-0">No active dedicated Branch Hub is configured.</div>
            <?php else: ?>
              <select name="hub_branch" id="hubBranchSelect" class="form-select">
                <option value="">-- Select dedicated hub --</option>
                <?php foreach ($hubList as $hub): ?>
                  <option value="<?= htmlspecialchars($hub['branch']) ?>" data-hub-notes="<?= htmlspecialchars($hub['notes'], ENT_QUOTES) ?>" <?= branch_equals((string)($ticket['hub_branch'] ?? ''), (string)$hub['branch']) ? 'selected' : '' ?>><?= htmlspecialchars($hub['branch']) ?> Hub</option>
                <?php endforeach; ?>
              </select>
              <div class="form-text" id="hubBranchHelp">The sending branch drops the item here; the destination branch collects its assigned delivery.</div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="mb-3" id="departmentRouteField">
          <label class="form-label" id="deptTagLabel">Final Target Head Office Department <span class="text-danger">*</span></label>
          <select name="dept_tag" id="deptTagSelect" class="form-select">
            <option value="">-- Select department --</option>
            <?php foreach ($deptList as $department): ?>
              <option value="<?= htmlspecialchars($department) ?>" <?= (string)$ticket["dept_tag"] === $department ? "selected" : "" ?>><?= htmlspecialchars($department) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <?php endif; ?>

        <?php if (!$isFollowUpTicket): ?>
          <div class="mb-3">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="ticketed_by_name" class="form-control" maxlength="150" required
                   list="staffMemberOptions" autocomplete="off"
                   value="<?= htmlspecialchars($ticket["ticketed_by_name"]) ?>"
                   placeholder="Type an employee code or name">
            <datalist id="staffMemberOptions">
              <?php foreach ($staffOptionRecords as $staffOption): ?>
                <option value="<?= htmlspecialchars((string)$staffOption['option_label']) ?>" label="<?= htmlspecialchars((string)($staffOption['branch_name'] ?? '')) ?>"></option>
              <?php endforeach; ?>
            </datalist>
            <div class="form-text">Only active employees assigned to <strong><?= htmlspecialchars($staffOptionScope) ?></strong> are available. Existing historical names remain unchanged unless you select a replacement.</div>
          </div>

          <div class="mb-3">
            <label class="form-label">SLA Priority <span class="text-danger">*</span></label>
            <select name="priority" class="form-select" required>
              <?php foreach (sla_priorities() as $priorityValue => $priorityLabel): ?>
                <option value="<?= htmlspecialchars($priorityValue) ?>" <?= sla_normalize_priority((string)($ticket['priority'] ?? 'normal')) === $priorityValue ? 'selected' : '' ?>><?= htmlspecialchars($priorityLabel) ?></option>
              <?php endforeach; ?>
            </select>
            <div class="form-text">Priority updates the response, resolution, reminder, and escalation deadlines while the ticket is still pending.</div>
          </div>
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label"><?= $isFollowUpTicket ? 'Follow-up Details' : 'Item Description' ?></label>
          <textarea name="item_description" class="form-control" rows="4" required><?= htmlspecialchars($ticket["item_description"]) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" class="form-control" min="1" required value="<?= (int)$ticket["quantity"] ?>">
        </div>

        <?php if ($attachments->num_rows > 0): ?>
          <div class="mb-3">
            <label class="form-label">Existing Attachments</label>
            <div class="list-group">
              <?php while ($attachment = $attachments->fetch_assoc()): ?>
                <a class="list-group-item list-group-item-action small" href="download_attachment.php?id=<?= (int)$attachment['id'] ?>">
                  <i class="bi bi-file-earmark"></i> <?= htmlspecialchars($attachment["original_name"]) ?>
                  <span class="text-muted">(<?= round($attachment["file_size"] / 1024, 1) ?> KB)</span>
                </a>
              <?php endwhile; ?>
            </div>
            <div class="form-text">Existing files are preserved. Additional files may be added below.</div>
          </div>
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label"><i class="bi bi-paperclip"></i> Add Attachments (optional)</label>
          <input type="file" name="attachments[]" class="form-control" multiple>
          <div class="form-text">PDF, Word, Excel, PowerPoint, images, CSV, TXT, or ZIP — max 10MB per file.</div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> Save Changes</button>
          <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card p-4 form-aside-card">
      <h5 class="mb-1"><i class="bi bi-lock text-warning me-1"></i> Editing Rules</h5>
      <p class="text-muted small mb-3"><?= $isFollowUpTicket ? 'Follow-up editing remains available while its status is Open.' : 'Ticket editing remains available only during Pending Dispatch.' ?></p>
      <div class="form-aside-list">
        <div class="form-aside-item"><i class="bi bi-hourglass-split"></i><div><strong><?= $isFollowUpTicket ? 'Open follow-ups only' : 'Pending tickets only' ?></strong><span><?= $isFollowUpTicket ? 'Resolved follow-ups must be reopened before editing.' : 'After dispatch, ticket information becomes locked for audit integrity.' ?></span></div></div>
        <div class="form-aside-item"><i class="bi bi-file-earmark-check"></i><div><strong>Attachments are preserved</strong><span>Existing files remain linked while new supporting files may be added.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-clock-history"></i><div><strong>Changes are recorded</strong><span>Every saved edit is added to the ArgentSphere activity log.</span></div></div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  "use strict";

  var direction = document.getElementById("directionSelect");
  var staffHoBranch = document.getElementById("fieldHoBranch");
  var branchToBranch = document.getElementById("fieldBranchToBranch");
  var toBranch = document.getElementById("toBranchSelect");
  var hubField = document.getElementById("branchHubField");
  var hubBranch = document.getElementById("hubBranchSelect");
  var hubHelp = document.getElementById("hubBranchHelp");
  var departmentBranch = document.getElementById("fieldDepartmentBranch");
  var departmentBranchSelect = document.getElementById("otherBranchSelect");
  var departmentBranchLabel = document.getElementById("departmentBranchLabel");
  var ticketingDepartmentField = document.getElementById("ticketingDepartmentField");
  var departmentField = document.getElementById("departmentRouteField");
  var department = document.getElementById("deptTagSelect");
  var departmentLabel = document.getElementById("deptTagLabel");
  var directionHelp = document.getElementById("directionHelp");
  var isDepartmentAccount = <?= is_department() ? 'true' : 'false' ?>;

  function refreshFields() {
    if (!direction) return;

    var route = direction.value;
    var isBranchToBranch = route === "branch_to_branch";
    var isHeadOfficeToBranch = route === "ho_to_branch";
    var isDepartmentToDepartment = route === "department_to_department";
    var needsDepartmentBranch = isDepartmentAccount && !isDepartmentToDepartment;
    var needsTargetDepartment = route === "branch_to_ho" || isDepartmentToDepartment;

    if (staffHoBranch) staffHoBranch.style.display = isBranchToBranch ? "none" : "block";
    if (branchToBranch) branchToBranch.style.display = isBranchToBranch ? "flex" : "none";
    if (toBranch) toBranch.required = isBranchToBranch;
    if (hubField) hubField.style.display = isBranchToBranch ? "block" : "none";
    if (hubBranch) hubBranch.required = isBranchToBranch;

    if (departmentBranch) departmentBranch.style.display = needsDepartmentBranch ? "block" : "none";
    if (departmentBranchSelect) departmentBranchSelect.required = needsDepartmentBranch;
    if (departmentBranchLabel) departmentBranchLabel.textContent = isHeadOfficeToBranch ? "Target Branch" : "Sending Branch";
    if (ticketingDepartmentField) ticketingDepartmentField.style.display = isHeadOfficeToBranch ? "block" : "none";

    if (departmentField) departmentField.style.display = needsTargetDepartment ? "block" : "none";
    if (department) {
      department.required = needsTargetDepartment;
      department.disabled = !needsTargetDepartment;
    }
    if (departmentLabel) {
      departmentLabel.innerHTML = isDepartmentToDepartment
        ? 'Target Department <span class="text-danger">*</span>'
        : 'Final Target Head Office Department <span class="text-danger">*</span>';
    }

    if (directionHelp) {
      if (route === "branch_to_ho") {
        directionHelp.textContent = "The branch sends the item to Admin Receiving. Admin then forwards it to the selected Head Office department.";
      } else if (route === "ho_to_branch") {
        directionHelp.textContent = "Your department sends the item to Stock Management Receiving. Stock Management then forwards it to the selected branch.";
      } else if (route === "department_to_department") {
        directionHelp.textContent = "The item goes directly from your department to the selected department.";
      } else {
        directionHelp.textContent = "Your branch drops the item at the selected dedicated hub. The destination branch is notified when pickup is ready.";
      }
    }
  }

  function refreshHubHelp() {
    if (!hubBranch || !hubHelp) return;
    var option = hubBranch.options[hubBranch.selectedIndex];
    var notes = option ? (option.getAttribute("data-hub-notes") || "") : "";
    hubHelp.textContent = notes || "The sending branch drops the item here; the destination branch collects its assigned delivery.";
  }

  if (direction) direction.addEventListener("change", refreshFields);
  if (hubBranch) hubBranch.addEventListener("change", refreshHubHelp);
  refreshFields();
  refreshHubHelp();
})();
</script>

<?php
$attStmt->close();
require_once "includes/footer.php";
?>
