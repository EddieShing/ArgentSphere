<?php
/* =====================================================================
   FILE: create_ticket.php
   PURPOSE: Form + logic for creating a new delivery ticket.
            Supports branch, Head Office, and department delivery routes.
            Auto-generates ticket number like TCKT-000123.
   ROLES:
     admin      — can create branch and Head Office delivery tickets
     staff      — locked to its own branch
     department — can create Branch → Head Office, Head Office → Branch,
                  and Department → Department tickets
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

$error   = "";
$success = "";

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
         INNER JOIN users u ON u.role = 'staff' AND u.account_status = 'active'
             AND LOWER(u.branch) = LOWER(bl.branch)
         WHERE bl.is_delivery_hub = 1 AND LOWER(bl.branch) <> LOWER('Head Office')
         ORDER BY bl.branch ASC"
    );
    while ($hubRow = $hubResult->fetch_assoc()) {
        $cleanHub = normalize_branch((string)$hubRow['branch']);
        $hubList[strtolower($cleanHub)] = [
            'branch' => $cleanHub,
            'notes' => trim((string)($hubRow['hub_notes'] ?? '')),
        ];
    }
    $hubList = array_values($hubList);
}

$deptList = get_department_list();

// Branch-owned Name selections. Branch tickets see only employees assigned
// to that branch; department tickets use Head Office employees. MIS may see
// all staff options when creating a ticket on behalf of another location.
$staffOptionScope = is_staff()
    ? normalize_branch((string)current_branch())
    : (is_department() ? 'Head Office' : null);
$staffOptionRecords = ticket_option_staff_records($conn, $staffOptionScope, true);
$staffOptionConfiguredRecords = $staffOptionScope !== null
    ? ticket_option_staff_records($conn, $staffOptionScope, false)
    : [];
$hasConfiguredStaffOptions = !empty($staffOptionConfiguredRecords);
$staffOptionLabels = array_map(
    static fn(array $row): string => trim((string)($row['option_label'] ?? '')),
    $staffOptionRecords
);
$staffOptionLabels = array_values(array_filter($staffOptionLabels, static fn(string $label): bool => $label !== ''));

/* --------------------- DESTINATION TOKEN MAP --------------------- */
$branchTokenMap = [];
$branchNameTokenMap = [];
foreach ($branchList as $branchName) {
    $token = substr(hash('sha256', strtolower(trim($branchName))), 0, 16);
    $branchTokenMap[$token] = $branchName;
    $branchNameTokenMap[strtolower($branchName)] = $token;
}
$multiBranchReady = ticket_table_column_exists($conn, 'delivery_batch_no');

/* --------------------- SAVE TICKET --------------------- */
if ($_SERVER["REQUEST_METHOD"] == "POST" && !csrf_is_valid($_POST["csrf_token"] ?? null)) {
    $error = "Your session token expired. Refresh the page and try again.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $direction   = trim((string)($_POST["direction"] ?? ""));
    $otherBranch = normalize_branch((string)($_POST["other_branch"] ?? ""));
    $fromBranch  = normalize_branch((string)($_POST["from_branch"] ?? ""));
    $hubBranch   = normalize_branch((string)($_POST["hub_branch"] ?? ""));
    $itemDesc        = trim((string)($_POST["item_description"] ?? ""));
    $quantity        = (int)($_POST["quantity"] ?? 0);
    $deptTag         = trim((string)($_POST["dept_tag"] ?? ""));
    $ticketedByName  = trim((string)($_POST["ticketed_by_name"] ?? ""));
    $deliveryMethod  = "";
    $priority        = sla_normalize_priority((string)($_POST["priority"] ?? "normal"));
    $selectedDestinationTokens = $_POST['to_branches'] ?? [];
    $branchItemDescriptions = $_POST['branch_item_description'] ?? [];
    $branchQuantities = $_POST['branch_quantity'] ?? [];

    if (!is_array($selectedDestinationTokens)) $selectedDestinationTokens = [$selectedDestinationTokens];
    if (!is_array($branchItemDescriptions)) $branchItemDescriptions = [];
    if (!is_array($branchQuantities)) $branchQuantities = [];
    $selectedDestinationTokens = array_values(array_unique(array_filter(array_map('strval', $selectedDestinationTokens))));

    $allowedDirections = is_staff()
        ? ["branch_to_ho", "branch_to_branch"]
        : (is_department()
            ? ["branch_to_ho", "ho_to_branch", "department_to_department"]
            : ["branch_to_ho", "ho_to_branch", "branch_to_branch"]);
    if (!in_array($direction, $allowedDirections, true)) {
        $error = "Please select a valid ticket direction for your account.";
    }

    if ($deptTag !== "" && !in_array($deptTag, $deptList, true)) {
        $deptTag = "";
    }

    if (is_staff()) {
        $otherBranch = current_branch();
        $fromBranch  = current_branch();
    }
    if (is_department() && $direction === "ho_to_branch") {
        $deptTag = trim((string)current_department());
    }

    $uploadErrors = [];
    if (!empty($_FILES["attachments"]["name"][0])) {
        foreach ($_FILES["attachments"]["name"] as $i => $name) {
            $singleFile = [
                "name"     => $_FILES["attachments"]["name"][$i],
                "type"     => $_FILES["attachments"]["type"][$i],
                "tmp_name" => $_FILES["attachments"]["tmp_name"][$i],
                "error"    => $_FILES["attachments"]["error"][$i],
                "size"     => $_FILES["attachments"]["size"][$i],
            ];
            $uploadErrors = array_merge(
                $uploadErrors,
                validate_upload($singleFile, $ALLOWED_UPLOAD_TYPES, $MAX_UPLOAD_SIZE_BYTES)
            );
        }
    }

    $ticketPayloads = [];
    $deliveryBatchNo = '';

    if ($direction === "branch_to_branch") {
        $sender = $fromBranch;
        $deptTag = "";

        if (!$hubRoutingReady) {
            $error = "Branch-hub fields are unavailable. Open System Debugger and repair the database schema before creating a Branch Hub ticket.";
        } elseif (!$multiBranchReady) {
            $error = "Multi-branch delivery fields are unavailable. Open System Debugger and repair the database schema before creating a delivery batch.";
        } elseif ($sender === "") {
            $error = "Please choose the sending branch.";
        } elseif ($hubBranch === "") {
            $error = "Please select the dedicated Branch Hub for the drop-off and pickup.";
        } elseif (branch_equals($hubBranch, $sender)) {
            $error = "The Branch Hub must be different from the sending branch.";
        } else {
            $validHub = false;
            foreach ($hubList as $hubOption) {
                if (branch_equals($hubBranch, (string)$hubOption['branch'])) {
                    $hubBranch = (string)$hubOption['branch'];
                    $validHub = true;
                    break;
                }
            }
            if (!$validHub) {
                $error = "Select an active dedicated Branch Hub configured in Branch Locations & Hubs.";
            }
        }

        if ($error === '' && count($selectedDestinationTokens) < 1) {
            $error = "Select at least one receiving branch.";
        } elseif ($error === '' && count($selectedDestinationTokens) > 25) {
            $error = "A delivery batch may contain up to 25 receiving branches.";
        }

        if ($error === '') {
            foreach ($selectedDestinationTokens as $token) {
                if (!isset($branchTokenMap[$token])) {
                    $error = "One selected receiving branch is no longer available. Refresh the page and select again.";
                    break;
                }
                $receiver = $branchTokenMap[$token];
                if (branch_equals($receiver, $sender)) {
                    $error = "The sending branch cannot also be selected as a receiving branch.";
                    break;
                }
                if (branch_equals($receiver, $hubBranch)) {
                    $error = "The dedicated Branch Hub cannot also be selected as a destination branch.";
                    break;
                }
                $assignedItem = trim((string)($branchItemDescriptions[$token] ?? ''));
                $assignedQuantity = (int)($branchQuantities[$token] ?? 0);
                if ($assignedItem === '' || $assignedQuantity < 1) {
                    $error = "Enter the specific item and quantity assigned to " . $receiver . ".";
                    break;
                }
                $ticketPayloads[] = [
                    'sender' => $sender,
                    'receiver' => $receiver,
                    'hub_branch' => $hubBranch,
                    'dept_tag' => '',
                    'item_description' => $assignedItem,
                    'quantity' => $assignedQuantity,
                ];
            }
        }

        if ($error === '' && $ticketPayloads) {
            $deliveryBatchNo = 'BRH-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(2)));
        }
    } elseif ($direction === "department_to_department") {
        $sender = trim((string)current_department());
        $receiver = $deptTag;
        if (!is_department()) {
            $error = "Only department accounts can create a Department to Department delivery ticket.";
        } elseif ($receiver === "") {
            $error = "Please select the target department.";
        } elseif (strcasecmp($sender, $receiver) === 0) {
            $error = "The sending and target department can't be the same.";
        }
        if ($error === '') {
            $ticketPayloads[] = ['sender' => $sender, 'receiver' => $receiver, 'hub_branch' => '', 'dept_tag' => $deptTag, 'item_description' => $itemDesc, 'quantity' => $quantity];
        }
    } elseif ($direction === "branch_to_ho") {
        $sender = $otherBranch;
        $receiver = "Head Office";
        if ($sender === "") {
            $error = "Please select the sending branch.";
        } elseif ($deptTag === "") {
            $error = "Please select the final target Head Office department.";
        }
        if ($error === '') {
            $ticketPayloads[] = ['sender' => $sender, 'receiver' => $receiver, 'hub_branch' => '', 'dept_tag' => $deptTag, 'item_description' => $itemDesc, 'quantity' => $quantity];
        }
    } else {
        $sender = "Head Office";
        $receiver = $otherBranch;
        if ($receiver === "") {
            $error = "Please select the target branch.";
        } elseif ($deptTag === "") {
            $error = "Please select the ticketing Head Office department.";
        }
        if ($error === '') {
            $ticketPayloads[] = ['sender' => $sender, 'receiver' => $receiver, 'hub_branch' => '', 'dept_tag' => $deptTag, 'item_description' => $itemDesc, 'quantity' => $quantity];
        }
    }

    if ($error === "" && ($ticketedByName === "" || strlen($ticketedByName) > 150)) {
        $error = "Please enter the name of the staff member creating the ticket.";
    }
    if ($error === "" && $staffOptionScope !== null && $hasConfiguredStaffOptions
        && !ticket_option_staff_is_active_for_branch($conn, $ticketedByName, $staffOptionScope)) {
        $error = "Please select an active employee assigned to " . $staffOptionScope . " from the Name list.";
    }
    if ($error === "" && !array_key_exists($priority, sla_priorities())) {
        $error = "Please select a valid SLA priority.";
    }
    if ($error === "" && $direction !== 'branch_to_branch' && ($itemDesc === "" || $quantity < 1)) {
        $error = "Please fill in the item description and quantity.";
    }
    if ($error === "" && !$ticketPayloads) {
        $error = "No valid delivery destination was prepared.";
    }
    if ($error === "" && !empty($uploadErrors)) {
        $error = implode(" ", $uploadErrors);
    }

    if ($error === "") {
        $createdBy = (int)current_user_id();
        $createdTickets = [];
        $insertSql = $multiBranchReady
            ? "INSERT INTO tickets
               (ticket_no, delivery_batch_no, direction, sender_branch, receiver_branch, hub_branch, dept_tag,
                ticketed_by_name, delivery_method, item_description, quantity, priority, status, created_by)
               VALUES (?, NULLIF(?,''), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)"
            : "INSERT INTO tickets
               (ticket_no, direction, sender_branch, receiver_branch, hub_branch, dept_tag,
                ticketed_by_name, delivery_method, item_description, quantity, priority, status, created_by)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)";

        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare($insertSql);
            if (!$stmt) {
                throw new RuntimeException('Unable to prepare the delivery ticket insert: ' . $conn->error);
            }

            foreach ($ticketPayloads as $payload) {
                $ticketNo = "TCKT-PENDING-" . bin2hex(random_bytes(8));
                $sender = (string)$payload['sender'];
                $receiver = (string)$payload['receiver'];
                $payloadHub = (string)$payload['hub_branch'];
                $payloadDept = (string)$payload['dept_tag'];
                $payloadItem = (string)$payload['item_description'];
                $payloadQty = (int)$payload['quantity'];

                if ($multiBranchReady) {
                    $stmt->bind_param(
                        "ssssssssssisi",
                        $ticketNo, $deliveryBatchNo, $direction, $sender, $receiver, $payloadHub, $payloadDept,
                        $ticketedByName, $deliveryMethod, $payloadItem, $payloadQty, $priority, $createdBy
                    );
                } else {
                    $stmt->bind_param(
                        "sssssssssisi",
                        $ticketNo, $direction, $sender, $receiver, $payloadHub, $payloadDept,
                        $ticketedByName, $deliveryMethod, $payloadItem, $payloadQty, $priority, $createdBy
                    );
                }
                if (!$stmt->execute()) {
                    throw new RuntimeException('Error creating ticket: ' . $stmt->error);
                }

                $newTicketId = (int)$stmt->insert_id;
                $ticketNo = "TCKT-" . str_pad((string)$newTicketId, 6, "0", STR_PAD_LEFT);
                $renumber = $conn->prepare("UPDATE tickets SET ticket_no = ? WHERE id = ?");
                if (!$renumber) throw new RuntimeException('Unable to finalize the ticket number.');
                $renumber->bind_param("si", $ticketNo, $newTicketId);
                $renumber->execute();
                $renumber->close();

                sla_initialize_delivery($conn, $newTicketId);
                $createdTickets[] = [
                    'id' => $newTicketId,
                    'ticket_no' => $ticketNo,
                    'sender' => $sender,
                    'receiver' => $receiver,
                    'hub_branch' => $payloadHub,
                    'dept_tag' => $payloadDept,
                ];
            }
            $stmt->close();
            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }

        if ($error === '') {
            if (!empty($_FILES["attachments"]["name"][0])) {
                foreach ($createdTickets as $createdTicket) {
                    foreach ($_FILES["attachments"]["name"] as $i => $name) {
                        if ($_FILES["attachments"]["error"][$i] === UPLOAD_ERR_NO_FILE) continue;
                        $singleFile = [
                            "name" => $_FILES["attachments"]["name"][$i],
                            "type" => $_FILES["attachments"]["type"][$i],
                            "tmp_name" => $_FILES["attachments"]["tmp_name"][$i],
                            "error" => $_FILES["attachments"]["error"][$i],
                            "size" => $_FILES["attachments"]["size"][$i],
                        ];
                        $storedName = copy_upload_to_ticket($singleFile, (int)$createdTicket['id']);
                        if ($storedName) {
                            $fileStmt = $conn->prepare(
                                "INSERT INTO ticket_attachments
                                 (ticket_id, original_name, stored_name, file_size, uploaded_by)
                                 VALUES (?, ?, ?, ?, ?)"
                            );
                            if ($fileStmt) {
                                $ticketId = (int)$createdTicket['id'];
                                $origName = (string)$singleFile['name'];
                                $fileSize = (int)$singleFile['size'];
                                $fileStmt->bind_param("issii", $ticketId, $origName, $storedName, $fileSize, $createdBy);
                                $fileStmt->execute();
                                $fileStmt->close();
                            }
                        }
                    }
                }
            }

            foreach ($createdTickets as $createdTicket) {
                $ticketNo = (string)$createdTicket['ticket_no'];
                $newTicketId = (int)$createdTicket['id'];
                $sender = (string)$createdTicket['sender'];
                $receiver = (string)$createdTicket['receiver'];
                $payloadHub = (string)$createdTicket['hub_branch'];
                $payloadDept = (string)$createdTicket['dept_tag'];

                log_activity($conn, "create_ticket", $ticketNo,
                    "Direction: $direction | From: $sender | To: $receiver" .
                    ($payloadHub ? " | Branch Hub: $payloadHub" : "") .
                    ($deliveryBatchNo ? " | Delivery batch: $deliveryBatchNo" : "") .
                    ($payloadDept ? " | Target department: $payloadDept" : "") .
                    " | Name: $ticketedByName | Delivery method: Not assigned"
                );

                if ($direction === "branch_to_ho") {
                    notify_department_users($conn, "Admin", $newTicketId, $ticketNo . " was created for " . $payloadDept . " from " . $sender . ". Awaiting branch dispatch to Admin Receiving.");
                } elseif ($direction === "ho_to_branch") {
                    notify_department_users($conn, ticket_stock_management_department(), $newTicketId, $ticketNo . " was created by " . $payloadDept . " for " . $receiver . ". Awaiting department dispatch to Stock Management Receiving.");
                    notify_branch_users($conn, $receiver, $newTicketId, $ticketNo . " was created by " . $payloadDept . " for delivery to your branch. Stock Management will confirm and forward the item.");
                } elseif ($direction === "department_to_department") {
                    notify_department_users($conn, $receiver, $newTicketId, $ticketNo . " was created by " . $sender . " for direct delivery to your department.");
                } elseif ($direction === "branch_to_branch") {
                    notify_branch_users($conn, $payloadHub, $newTicketId, $ticketNo . " is part of delivery batch " . $deliveryBatchNo . " for hub drop-off from " . $sender . " to " . $receiver . ".");
                    notify_branch_users($conn, $receiver, $newTicketId, $ticketNo . " was assigned to your branch under batch " . $deliveryBatchNo . " via " . $payloadHub . " Hub. Wait for the Ready for Pickup notification.");
                }
            }

            if (count($createdTickets) > 1) {
                $_SESSION['ticket_success'] = count($createdTickets) . " destination tickets were created under batch " . $deliveryBatchNo . ". Each receiving branch has its own item assignment and pickup record.";
                header("Location: view_tickets.php?batch=" . urlencode($deliveryBatchNo));
            } else {
                header("Location: ticket_details.php?id=" . (int)$createdTickets[0]['id'] . "&created=1");
            }
            exit();
        }
    }
}

$pageTitle = "New Delivery Ticket";
require_once "includes/header.php";
?>

<!-- ===================== NEW TICKET FORM ===================== -->
<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-send-plus"></i></div>
    <div><h1 class="page-title">Create Delivery Ticket</h1><div class="page-subtitle">Create the route and item record first. The delivery method can be assigned afterward.</div></div>
  </div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-shield-check"></i> Access-controlled ticket creation</span></div>
</div>

<div class="row g-4 align-items-start">
  <div class="col-xl-8">
    <div class="card p-4">
      <?php if ($error !== ""): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="form-section pt-0">
          <div class="form-section-title"><span class="section-icon"><i class="bi bi-signpost-split"></i></span> Delivery Route</div>
        <div class="mb-3">
          <label class="form-label">Direction</label>
          <?php $selectedDirection = trim((string)($_POST["direction"] ?? (is_department() ? "ho_to_branch" : "branch_to_ho"))); ?>
          <select name="direction" id="directionSelect" class="form-select" required>
            <option value="branch_to_ho" <?= $selectedDirection === "branch_to_ho" ? "selected" : "" ?>>Branch &rarr; Head Office</option>
            <?php if (is_department() || is_admin()): ?>
              <option value="ho_to_branch" <?= $selectedDirection === "ho_to_branch" ? "selected" : "" ?>>Head Office Department &rarr; Branch</option>
            <?php endif; ?>
            <?php if (is_department()): ?>
              <option value="department_to_department" <?= $selectedDirection === "department_to_department" ? "selected" : "" ?>>Department &rarr; Department</option>
            <?php endif; ?>
            <?php if (is_staff() || is_admin()): ?>
              <option value="branch_to_branch" <?= $selectedDirection === "branch_to_branch" ? "selected" : "" ?>>Branch &rarr; Hub &rarr; Branch</option>
            <?php endif; ?>
          </select>
          <div class="form-text" id="directionHelp">Choose the route that matches the actual sender and final destination.</div>
        </div>

        <div class="mb-3" id="fieldHoBranch">
          <label class="form-label" id="branchInvolvedLabel">Branch involved</label>
          <?php if (is_staff()): ?>
            <input type="text" class="form-control" value="<?= htmlspecialchars(current_branch()) ?>" disabled>
            <input type="hidden" name="other_branch" value="<?= htmlspecialchars(current_branch()) ?>">
            <div class="form-text"><i class="bi bi-lock"></i> Locked to your branch.</div>
          <?php elseif (!empty($branchList)): ?>
            <select name="other_branch" class="form-select">
              <option value="">-- Select branch --</option>
              <?php foreach ($branchList as $b): ?>
                <option value="<?= htmlspecialchars($b) ?>" <?= branch_equals((string)($_POST["other_branch"] ?? ""), $b) ? "selected" : "" ?>><?= htmlspecialchars($b) ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <input type="text" name="other_branch" class="form-control" value="<?= htmlspecialchars((string)($_POST["other_branch"] ?? "")) ?>" placeholder="e.g. Branch 1">
            <div class="form-text">No branch accounts exist yet — type the branch name manually.</div>
          <?php endif; ?>
        </div>

        <?php
          $postedDestinationTokens = $_POST['to_branches'] ?? [];
          if (!is_array($postedDestinationTokens)) $postedDestinationTokens = [$postedDestinationTokens];
          $postedDestinationTokens = array_map('strval', $postedDestinationTokens);
          $postedBranchItems = is_array($_POST['branch_item_description'] ?? null) ? $_POST['branch_item_description'] : [];
          $postedBranchQuantities = is_array($_POST['branch_quantity'] ?? null) ? $_POST['branch_quantity'] : [];
        ?>
        <div id="fieldBranchToBranch" style="display:none;">
          <?php if (!$multiBranchReady): ?>
            <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle"></i> Multi-branch delivery fields are unavailable. Open <strong>System Debugger</strong> and repair the database schema.</div>
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label">From Branch (sending)</label>
            <?php if (is_staff()): ?>
              <input type="text" class="form-control" value="<?= htmlspecialchars(current_branch()) ?>" disabled>
              <input type="hidden" name="from_branch" value="<?= htmlspecialchars(current_branch()) ?>" id="fromBranchHidden">
              <div class="form-text"><i class="bi bi-lock"></i> Locked to your branch.</div>
            <?php else: ?>
              <select name="from_branch" class="form-select" id="fromBranchSelect">
                <option value="">-- Select branch --</option>
                <?php foreach ($branchList as $b): ?>
                  <option value="<?= htmlspecialchars($b) ?>" <?= branch_equals((string)($_POST["from_branch"] ?? ""), $b) ? "selected" : "" ?>><?= htmlspecialchars($b) ?></option>
                <?php endforeach; ?>
              </select>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <label class="form-label mb-0">To Branches (receiving) <span class="text-danger">*</span></label>
              <span class="badge bg-primary-subtle text-primary-emphasis border" id="selectedBranchCount">0 selected</span>
            </div>
            <div class="branch-destination-grid" id="destinationBranchList">
              <?php foreach ($branchTokenMap as $token => $branchName): ?>
                <?php $checked = in_array($token, $postedDestinationTokens, true); ?>
                <label class="branch-destination-option" data-branch-option data-branch-name="<?= htmlspecialchars($branchName, ENT_QUOTES) ?>">
                  <input type="checkbox" class="form-check-input destination-branch-checkbox"
                         name="to_branches[]" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>"
                         data-branch-name="<?= htmlspecialchars($branchName, ENT_QUOTES) ?>"
                         <?= $checked ? 'checked' : '' ?>>
                  <span><strong><?= htmlspecialchars($branchName) ?></strong><small>Receive assigned delivery</small></span>
                </label>
              <?php endforeach; ?>
            </div>
            <div class="form-text">Select every destination included in this hub drop-off. Each branch receives a separate ticket and pickup record.</div>
          </div>
        </div>

        <div class="mb-3" id="branchHubField" style="display:none;">
          <label class="form-label">Dedicated Branch Hub <span class="text-danger">*</span></label>
          <?php if (!$hubRoutingReady): ?>
            <div class="alert alert-warning py-2 mb-0">Run the V23 migration, then configure at least one dedicated hub in <strong>Branch Locations &amp; Hubs</strong>.</div>
          <?php elseif (empty($hubList)): ?>
            <div class="alert alert-warning py-2 mb-0">No dedicated Branch Hub is configured yet. Ask the administrator to mark a pinned branch as a delivery hub.</div>
          <?php else: ?>
            <select name="hub_branch" class="form-select" id="hubBranchSelect">
              <option value="">-- Select dedicated hub --</option>
              <?php foreach ($hubList as $hub): ?>
                <option value="<?= htmlspecialchars($hub['branch']) ?>"
                        data-hub-notes="<?= htmlspecialchars($hub['notes'], ENT_QUOTES) ?>"
                        <?= branch_equals((string)($_POST['hub_branch'] ?? ''), (string)$hub['branch']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($hub['branch']) ?> Hub
                </option>
              <?php endforeach; ?>
            </select>
            <div class="form-text" id="hubBranchHelp">The sending branch drops the items here. The receiving branch collects only the items assigned to it.</div>
          <?php endif; ?>
        </div>

        <?php if (is_department()): ?>
          <div class="mb-3" id="ticketingDepartmentField">
            <label class="form-label">Ticketing Head Office Department</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars((string)current_department()) ?>" disabled>
            <div class="form-text"><i class="bi bi-lock"></i> Your department is recorded as the sending department.</div>
          </div>
        <?php endif; ?>

        <div class="mb-3" id="departmentRouteField">
          <label class="form-label" id="deptTagLabel">Final Target Head Office Department <span class="text-danger">*</span></label>
          <select name="dept_tag" id="deptTagSelect" class="form-select">
            <option value="">-- Select department --</option>
            <?php foreach ($deptList as $d): ?>
              <option value="<?= htmlspecialchars($d) ?>" <?= (string)($_POST["dept_tag"] ?? "") === $d ? "selected" : "" ?>><?= htmlspecialchars($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        </div>

        <div class="form-section">
          <div class="form-section-title"><span class="section-icon"><i class="bi bi-box-seam"></i></span> Delivery Information</div>
        <div class="mb-3">
          <label class="form-label">Name <span class="text-danger">*</span></label>
          <input type="text" name="ticketed_by_name" class="form-control" maxlength="150" required
                 list="staffMemberOptions" autocomplete="off"
                 value="<?= htmlspecialchars($_POST["ticketed_by_name"] ?? "") ?>"
                 placeholder="Type an employee code or name">
          <datalist id="staffMemberOptions">
            <?php foreach ($staffOptionRecords as $staffOption): ?>
              <option value="<?= htmlspecialchars((string)$staffOption['option_label']) ?>" label="<?= htmlspecialchars((string)($staffOption['branch_name'] ?? '')) ?>"></option>
            <?php endforeach; ?>
          </datalist>
          <div class="form-text">
            <?php if ($staffOptionScope !== null): ?>
              Only active employees assigned to <strong><?= htmlspecialchars($staffOptionScope) ?></strong> are available. Manage this branch list under Ticket Options.
            <?php else: ?>
              Start typing an employee code or name. MIS can see employees from all assigned branches.
            <?php endif; ?>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">SLA Priority <span class="text-danger">*</span></label>
          <select name="priority" class="form-select" required>
            <?php $selectedPriority = sla_normalize_priority((string)($_POST['priority'] ?? 'normal')); ?>
            <?php foreach (sla_priorities() as $priorityValue => $priorityLabel): ?>
              <option value="<?= htmlspecialchars($priorityValue) ?>" <?= $selectedPriority === $priorityValue ? 'selected' : '' ?>><?= htmlspecialchars($priorityLabel) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">Priority controls the first-response deadline, resolution deadline, reminders, and escalation timing.</div>
        </div>

        <div id="singleDeliveryFields">
          <div class="mb-3">
            <label class="form-label">Item Description</label>
            <textarea name="item_description" id="singleItemDescription" class="form-control" rows="3" required placeholder="What is being delivered?"><?= htmlspecialchars((string)($_POST['item_description'] ?? '')) ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" id="singleItemQuantity" class="form-control" min="1" value="<?= max(1, (int)($_POST['quantity'] ?? 1)) ?>" required>
          </div>
        </div>

        <div id="branchAssignmentsField" style="display:none;">
          <div class="alert alert-info py-2 small">
            <i class="bi bi-boxes"></i> Enter the exact item and quantity for every selected destination. ArgentSphere creates one secured ticket per branch under the same batch number.
          </div>
          <div id="branchAssignmentsEmpty" class="border rounded-3 p-4 text-center text-muted small">
            Select at least one receiving branch above to prepare its delivery assignment.
          </div>
          <div class="branch-assignment-list" id="branchAssignmentList">
            <?php foreach ($branchTokenMap as $token => $branchName): ?>
              <?php
                $postedItem = trim((string)($postedBranchItems[$token] ?? ''));
                $postedQty = max(1, (int)($postedBranchQuantities[$token] ?? 1));
                $wasSelected = in_array($token, $postedDestinationTokens, true);
              ?>
              <div class="branch-assignment-card <?= $wasSelected ? '' : 'd-none' ?>" data-assignment-token="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
                <div class="branch-assignment-heading">
                  <div><i class="bi bi-building"></i><strong><?= htmlspecialchars($branchName) ?></strong></div>
                  <span class="badge bg-light text-dark border">Destination assignment</span>
                </div>
                <div class="row g-3">
                  <div class="col-lg-9">
                    <label class="form-label small">Specific Item / Delivery <span class="text-danger">*</span></label>
                    <textarea name="branch_item_description[<?= htmlspecialchars($token, ENT_QUOTES) ?>]"
                              class="form-control branch-assignment-item" rows="2" maxlength="2000"
                              placeholder="Items assigned only to <?= htmlspecialchars($branchName, ENT_QUOTES) ?>"
                              <?= $wasSelected ? 'required' : 'disabled' ?>><?= htmlspecialchars($postedItem) ?></textarea>
                  </div>
                  <div class="col-lg-3">
                    <label class="form-label small">Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="branch_quantity[<?= htmlspecialchars($token, ENT_QUOTES) ?>]"
                           class="form-control branch-assignment-quantity" min="1" value="<?= $postedQty ?>"
                           <?= $wasSelected ? 'required' : 'disabled' ?>>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        </div>

        <div class="form-section">
          <div class="form-section-title"><span class="section-icon"><i class="bi bi-paperclip"></i></span> Supporting Files</div>
        <div class="mb-3">
          <label class="form-label">Attachments (optional)</label>
          <input type="file" name="attachments[]" class="form-control" multiple>
          <div class="form-text">PDF, Word, Excel, PowerPoint, images, CSV, TXT, or ZIP — max 10MB per file.</div>
        </div>

        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send"></i> Create Ticket</button>
          <a href="dashboard.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card p-4 form-aside-card">
      <h5 class="mb-1"><i class="bi bi-info-circle text-primary me-1"></i> Ticket Guide</h5>
      <p class="text-muted small mb-3">Review these requirements before submitting the ticket.</p>
      <div class="form-aside-list">
        <div class="form-aside-item"><i class="bi bi-person-check"></i><div><strong>Identify the ticketing staff</strong><span>Use the actual name of the staff member operating the branch or department account.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-truck"></i><div><strong>Assign the delivery method later</strong><span>Create the ticket first, then choose or change the available courier, driver, or delivery team from the ticket page.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-paperclip"></i><div><strong>Attach supporting documents</strong><span>Up to 10MB per file for PDF, Office documents, images, CSV, TXT, or ZIP.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-stopwatch"></i><div><strong>Set the correct SLA priority</strong><span>Priority determines the first-response deadline, resolution target, reminders, and supervisor escalation.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-diagram-3"></i><div><strong>Controlled receiving routes</strong><span>Branch → Admin Receiving → Department, Department → Stock Management → Branch, or one Branch → Dedicated Hub → multiple receiving branches.</span></div></div>
        <div class="form-aside-item"><i class="bi bi-building"></i><div><strong>Branch Hub pickup</strong><span>The hub confirms each ticket in the batch. Every destination branch then records its own assigned staff pickup and final receiver.</span></div></div>
      </div>
    </div>
  </div>
</div>

<style>
.branch-destination-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:.65rem}
.branch-destination-option{display:flex;align-items:flex-start;gap:.65rem;border:1px solid #dbe4f0;border-radius:.8rem;padding:.75rem .85rem;background:#fff;cursor:pointer;transition:.15s ease}
.branch-destination-option:hover{border-color:#9fc3ff;background:#f8fbff}
.branch-destination-option:has(input:checked){border-color:#0d6efd;background:#eef5ff;box-shadow:0 0 0 2px rgba(13,110,253,.08)}
.branch-destination-option.is-unavailable{opacity:.45;cursor:not-allowed;background:#f4f6f8}
.branch-destination-option span{display:flex;flex-direction:column;line-height:1.25}
.branch-destination-option small{color:#6c7a90;font-size:.72rem;margin-top:.15rem}
.branch-assignment-list{display:grid;gap:.8rem}
.branch-assignment-card{border:1px solid #dbe4f0;border-radius:.9rem;padding:1rem;background:#fbfdff}
.branch-assignment-heading{display:flex;justify-content:space-between;align-items:center;gap:.75rem;margin-bottom:.8rem}
.branch-assignment-heading>div{display:flex;align-items:center;gap:.5rem;color:#15365f}
</style>
<script>
(function() {
  "use strict";

  var dir = document.getElementById("directionSelect");
  var hoField = document.getElementById("fieldHoBranch");
  var branchToBranchField = document.getElementById("fieldBranchToBranch");
  var otherBranch = hoField ? hoField.querySelector("select[name=other_branch], input[name=other_branch]") : null;
  var fromBranch = document.getElementById("fromBranchSelect");
  var fromBranchHidden = document.getElementById("fromBranchHidden");
  var hubField = document.getElementById("branchHubField");
  var hubBranch = document.getElementById("hubBranchSelect");
  var hubHelp = document.getElementById("hubBranchHelp");
  var departmentSelect = document.getElementById("deptTagSelect");
  var departmentField = document.getElementById("departmentRouteField");
  var ticketingDepartmentField = document.getElementById("ticketingDepartmentField");
  var departmentLabel = document.getElementById("deptTagLabel");
  var branchLabel = document.getElementById("branchInvolvedLabel");
  var directionHelp = document.getElementById("directionHelp");
  var singleDeliveryFields = document.getElementById("singleDeliveryFields");
  var branchAssignmentsField = document.getElementById("branchAssignmentsField");
  var branchAssignmentsEmpty = document.getElementById("branchAssignmentsEmpty");
  var singleItemDescription = document.getElementById("singleItemDescription");
  var singleItemQuantity = document.getElementById("singleItemQuantity");
  var selectedBranchCount = document.getElementById("selectedBranchCount");
  var destinationCheckboxes = Array.prototype.slice.call(document.querySelectorAll(".destination-branch-checkbox"));
  var isDepartmentAccount = <?= is_department() ? 'true' : 'false' ?>;

  function normalize(value) {
    return String(value || "").trim().toLowerCase();
  }

  function currentSendingBranch() {
    if (fromBranch) return fromBranch.value;
    if (fromBranchHidden) return fromBranchHidden.value;
    return "";
  }

  function refreshDestinationAvailability() {
    var sender = normalize(currentSendingBranch());
    var hub = normalize(hubBranch ? hubBranch.value : "");
    destinationCheckboxes.forEach(function(checkbox) {
      var branch = normalize(checkbox.dataset.branchName);
      var unavailable = branch !== "" && (branch === sender || branch === hub);
      checkbox.disabled = unavailable;
      var option = checkbox.closest("[data-branch-option]");
      if (option) option.classList.toggle("is-unavailable", unavailable);
      if (unavailable && checkbox.checked) checkbox.checked = false;
    });
    refreshAssignments();
  }

  function refreshAssignments() {
    var selected = 0;
    destinationCheckboxes.forEach(function(checkbox) {
      var token = checkbox.value;
      var card = document.querySelector('[data-assignment-token="' + token + '"]');
      var active = checkbox.checked && !checkbox.disabled;
      if (active) selected += 1;
      if (!card) return;
      card.classList.toggle("d-none", !active);
      card.querySelectorAll("textarea,input").forEach(function(field) {
        field.disabled = !active;
        field.required = active;
      });
    });
    if (selectedBranchCount) selectedBranchCount.textContent = selected + (selected === 1 ? " selected" : " selected");
    if (branchAssignmentsEmpty) branchAssignmentsEmpty.classList.toggle("d-none", selected > 0);
  }

  function refreshRouteFields() {
    if (!dir) return;

    var direction = dir.value;
    var isBranchToBranch = direction === "branch_to_branch";
    var isHeadOfficeToBranch = direction === "ho_to_branch";
    var isDepartmentToDepartment = direction === "department_to_department";
    var needsBranch = !isBranchToBranch && !isDepartmentToDepartment;
    var needsTargetDepartment = direction === "branch_to_ho" || isDepartmentToDepartment || (!isDepartmentAccount && isHeadOfficeToBranch);

    if (hoField) hoField.style.display = needsBranch ? "block" : "none";
    if (branchToBranchField) branchToBranchField.style.display = isBranchToBranch ? "block" : "none";
    if (hubField) hubField.style.display = isBranchToBranch ? "block" : "none";
    if (departmentField) departmentField.style.display = needsTargetDepartment ? "block" : "none";
    if (ticketingDepartmentField) ticketingDepartmentField.style.display = isHeadOfficeToBranch ? "block" : "none";
    if (singleDeliveryFields) singleDeliveryFields.style.display = isBranchToBranch ? "none" : "block";
    if (branchAssignmentsField) branchAssignmentsField.style.display = isBranchToBranch ? "block" : "none";

    if (branchLabel) branchLabel.textContent = isHeadOfficeToBranch ? "Target Branch" : "Sending Branch";
    if (departmentLabel) {
      if (isDepartmentToDepartment) {
        departmentLabel.innerHTML = 'Target Department <span class="text-danger">*</span>';
      } else if (isHeadOfficeToBranch) {
        departmentLabel.innerHTML = 'Ticketing Head Office Department <span class="text-danger">*</span>';
      } else {
        departmentLabel.innerHTML = 'Final Target Head Office Department <span class="text-danger">*</span>';
      }
    }

    if (otherBranch) otherBranch.required = needsBranch;
    if (fromBranch) fromBranch.required = isBranchToBranch;
    if (hubBranch) hubBranch.required = isBranchToBranch;
    if (singleItemDescription) {
      singleItemDescription.required = !isBranchToBranch;
      singleItemDescription.disabled = isBranchToBranch;
    }
    if (singleItemQuantity) {
      singleItemQuantity.required = !isBranchToBranch;
      singleItemQuantity.disabled = isBranchToBranch;
    }
    if (departmentSelect) {
      departmentSelect.required = needsTargetDepartment;
      departmentSelect.disabled = !needsTargetDepartment;
    }

    if (directionHelp) {
      if (direction === "branch_to_ho") {
        directionHelp.textContent = "The branch sends the item to Admin Receiving. Admin then forwards it to the selected Head Office department.";
      } else if (direction === "ho_to_branch") {
        directionHelp.textContent = "The ticketing department sends the item to Stock Management Receiving. Stock Management then forwards it to the selected branch.";
      } else if (direction === "department_to_department") {
        directionHelp.textContent = "The item goes directly from your department to the selected department.";
      } else {
        directionHelp.textContent = "Select multiple destination branches, assign each branch its specific items, and drop the complete batch at one dedicated Branch Hub.";
      }
    }

    refreshDestinationAvailability();
  }

  function refreshHubHelp() {
    if (!hubBranch || !hubHelp) return;
    var selected = hubBranch.options[hubBranch.selectedIndex];
    var notes = selected ? (selected.getAttribute("data-hub-notes") || "") : "";
    hubHelp.textContent = notes || "The sending branch drops the complete batch here. Each receiving branch collects only the ticket and items assigned to it.";
    refreshDestinationAvailability();
  }

  destinationCheckboxes.forEach(function(checkbox) {
    checkbox.addEventListener("change", refreshAssignments);
  });
  if (dir) dir.addEventListener("change", refreshRouteFields);
  if (fromBranch) fromBranch.addEventListener("change", refreshDestinationAvailability);
  if (hubBranch) hubBranch.addEventListener("change", refreshHubHelp);
  refreshRouteFields();
  refreshHubHelp();
  refreshAssignments();
})();
</script>

<?php require_once "includes/footer.php"; ?>
