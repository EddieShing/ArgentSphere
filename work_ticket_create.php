<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/request_ticket_catalog.php';
require_once 'includes/notification_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/sla_helper.php';
require_ticket_operator();

$module = work_ticket_normalize_module((string)($module ?? $_GET['module'] ?? 'request'));
$moduleLabel = work_ticket_module_label($module);
$pageTitle = 'New ' . $moduleLabel . ' Ticket';
$ready = work_ticket_module_ready($conn);
$error = '';

$is2LogRequest = $module === 'request';
$requestCatalog = $is2LogRequest ? request_ticket_2log_catalog() : [];
$postedRequestFields = is_array($_POST['request_fields'] ?? null) ? $_POST['request_fields'] : [];
$categories = $module === 'service'
    ? ticket_option_values($conn, 'service_category', true)
    : [];

$form = [
    'request_service' => trim((string)($_POST['request_service'] ?? '')),
    'target_department' => trim((string)($_POST['target_department'] ?? '')),
    'category' => trim((string)($_POST['category'] ?? '')),
    'subject' => trim((string)($_POST['subject'] ?? '')),
    'description' => trim((string)($_POST['description'] ?? '')),
    'priority' => strtolower(trim((string)($_POST['priority'] ?? 'normal'))),
    'preferred_date' => trim((string)($_POST['preferred_date'] ?? '')),
    'location_details' => trim((string)($_POST['location_details'] ?? '')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ready && !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $error = 'Your session token expired. Refresh the page and try again.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $ready) {
    $requestRoute = null;
    $validatedRequestDetails = [];
    if ($is2LogRequest) {
        $requestRoute = request_ticket_2log_find($form['request_service'], $form['category']);
        if ($requestRoute) {
            $form['target_department'] = (string)$requestRoute['responsible_department'];
            $detailValidation = request_ticket_2log_validate_details($requestRoute, $postedRequestFields);
            if (!$detailValidation['ok']) {
                $error = $detailValidation['error'];
            } else {
                $validatedRequestDetails = $detailValidation['details'];
            }
        }
    }

    if ($error !== '') {
        // Preserve the first structured validation error.
    } elseif ($is2LogRequest && !$requestRoute) {
        $error = 'Please select a valid 2LOG department and concern.';
    } elseif (!$is2LogRequest && !in_array($form['target_department'], get_department_list(), true)) {
        $error = 'Please select a valid target department.';
    } elseif (!$is2LogRequest && !in_array($form['category'], $categories, true)) {
        $error = 'Please select an active category.';
    } elseif ($form['subject'] === '' || $form['description'] === '') {
        $error = $is2LogRequest ? 'Subject and explanation are required.' : 'Subject and description are required.';
    } elseif (!in_array($form['priority'], ['low', 'normal', 'high', 'urgent'], true)) {
        $error = 'Please select a valid priority.';
    } elseif ($module === 'service' && $form['location_details'] === '') {
        $error = 'Service location or branch area is required.';
    } elseif ($is2LogRequest && !empty($requestRoute['attachment_required'])
        && (!isset($_FILES['attachment']) || (int)($_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
        $error = 'A supporting attachment is required for the selected 2LOG concern.';
    } else {
        $ticketNo = work_ticket_generate_number($conn, $module);
        $scope = work_ticket_source_scope();
        $createdBy = (int)current_user_id();
        $createdByName = trim((string)current_full_name()) !== '' ? (string)current_full_name() : (string)current_username();
        $preferredDate = $form['preferred_date'] !== '' ? $form['preferred_date'] : null;
        $requestDetailsJson = '';
        $storedDescription = $form['description'];
        if ($is2LogRequest && $requestRoute) {
            $requestDetailsJson = request_ticket_2log_encode(
                $form['request_service'],
                $form['category'],
                $requestRoute,
                $validatedRequestDetails
            );
            if (!work_ticket_column_exists($conn, 'request_service') || !work_ticket_column_exists($conn, 'request_details_json')) {
                $storedDescription .= "\n\n" . request_ticket_2log_summary(
                    $form['request_service'],
                    $form['category'],
                    $validatedRequestDetails
                );
            }
        }

        $ticketId = 0;
        $conn->begin_transaction();
        try {
            $has2LogColumns = $is2LogRequest
                && work_ticket_column_exists($conn, 'request_service')
                && work_ticket_column_exists($conn, 'request_details_json');
            $stmt = $has2LogColumns
                ? $conn->prepare(
                    'INSERT INTO work_tickets
                     (ticket_no, module_type, created_by_user_id, created_by_name, source_role, source_branch, source_department,
                      target_department, category, request_service, request_details_json, subject, description, priority, preferred_date, location_details)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )
                : $conn->prepare(
                    'INSERT INTO work_tickets
                     (ticket_no, module_type, created_by_user_id, created_by_name, source_role, source_branch, source_department,
                      target_department, category, subject, description, priority, preferred_date, location_details)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
            if (!$stmt) {
                throw new RuntimeException('Unable to prepare the ticket record.');
            }
            if ($has2LogColumns) {
                $stmt->bind_param(
                    'ssisssssssssssss',
                    $ticketNo,
                    $module,
                    $createdBy,
                    $createdByName,
                    $scope['role'],
                    $scope['branch'],
                    $scope['department'],
                    $form['target_department'],
                    $form['category'],
                    $form['request_service'],
                    $requestDetailsJson,
                    $form['subject'],
                    $storedDescription,
                    $form['priority'],
                    $preferredDate,
                    $form['location_details']
                );
            } else {
                $stmt->bind_param(
                    'ssisssssssssss',
                    $ticketNo,
                    $module,
                    $createdBy,
                    $createdByName,
                    $scope['role'],
                    $scope['branch'],
                    $scope['department'],
                    $form['target_department'],
                    $form['category'],
                    $form['subject'],
                    $storedDescription,
                    $form['priority'],
                    $preferredDate,
                    $form['location_details']
                );
            }
            if (!$stmt->execute()) {
                throw new RuntimeException($stmt->error ?: 'Unable to create ticket.');
            }
            $ticketId = (int)$stmt->insert_id;
            $stmt->close();

            if (isset($_FILES['attachment'])) {
                work_ticket_store_attachment($conn, $ticketId, $_FILES['attachment']);
            }

            $conn->commit();
        } catch (Throwable $exception) {
            $conn->rollback();
            $error = $exception->getMessage();
        }

        if ($error === '' && $ticketId > 0) {
            sla_initialize_work($conn, $ticketId);
            $message = "New {$moduleLabel} ticket {$ticketNo} was submitted to {$form['target_department']}.";
            try {
                work_ticket_notify_department($conn, $form['target_department'], $message);
            } catch (Throwable $notificationError) {
                error_log('ArgentSphere work-ticket notification error: ' . $notificationError->getMessage());
            }
            try {
                log_activity($conn, 'create_' . $module . '_ticket', $ticketNo, $form['subject']);
            } catch (Throwable $activityError) {
                error_log('ArgentSphere work-ticket activity-log error: ' . $activityError->getMessage());
            }
            header('Location: work_ticket_details.php?id=' . $ticketId . '&created=1');
            exit();
        }
    }
}

require_once 'includes/header.php';
?>
<div class="module-page-heading d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
  <div>
    <span class="module-eyebrow <?= $module === 'service' ? 'service' : 'request' ?>"><i class="bi <?= $module === 'service' ? 'bi-tools' : 'bi-inbox' ?>"></i> <?= htmlspecialchars($moduleLabel) ?> Workspace</span>
    <h1 class="page-title mt-2 mb-1">New <?= htmlspecialchars($moduleLabel) ?> Ticket</h1>
    <p class="page-subtitle mb-0"><?= $module === 'service' ? 'Request a department service, schedule work, or report a service requirement.' : 'Send a structured request directly to the correct Head Office department.' ?></p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= $module === 'service' ? 'service_dashboard.php' : 'request_dashboard.php' ?>"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">Request and Service ticket tables are unavailable. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.</div>
<?php else: ?>
  <?php if ($error !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="work-ticket-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
    <div class="row g-3">
      <div class="col-xl-8">
        <div class="card mb-3"><div class="card-body p-4">
          <div class="form-section-heading"><span class="form-section-icon"><i class="bi bi-diagram-3"></i></span><div><h2>Routing Information</h2><p>Choose where this ticket should be handled.</p></div></div>
          <?php if ($is2LogRequest): ?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="requestService">Department / Service <span class="text-danger">*</span></label><select name="request_service" id="requestService" class="form-select" required><option value="">Select 2LOG department</option><?php foreach (array_keys($requestCatalog) as $service): ?><option value="<?= htmlspecialchars($service) ?>" <?= $form['request_service'] === $service ? 'selected' : '' ?>><?= htmlspecialchars($service) ?></option><?php endforeach; ?></select></div>
              <div class="col-md-6"><label class="form-label" for="requestConcern">Concern / Request Type <span class="text-danger">*</span></label><select name="category" id="requestConcern" class="form-select" required><option value="">Select concern</option></select></div>
              <div class="col-12"><label class="form-label" for="responsibleDepartmentDisplay">Responsible Department</label><div class="input-group"><span class="input-group-text"><i class="bi bi-diagram-3"></i></span><input id="responsibleDepartmentDisplay" class="form-control" value="<?= htmlspecialchars($form['target_department']) ?>" readonly><input type="hidden" name="target_department" id="responsibleDepartment" value="<?= htmlspecialchars($form['target_department']) ?>"></div><div class="form-text">Automatically assigned from the approved 2LOG routing map.</div></div>
            </div>
          <?php else: ?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Target Department <span class="text-danger">*</span></label><select name="target_department" class="form-select" required><option value="">Select department</option><?php foreach (get_department_list() as $department): ?><option value="<?= htmlspecialchars($department) ?>" <?= $form['target_department'] === $department ? 'selected' : '' ?>><?= htmlspecialchars($department) ?></option><?php endforeach; ?></select></div>
              <div class="col-md-6"><label class="form-label">Service Category <span class="text-danger">*</span></label><select name="category" class="form-select" required><option value="">Select category</option><?php foreach ($categories as $category): ?><option value="<?= htmlspecialchars($category) ?>" <?= $form['category'] === $category ? 'selected' : '' ?>><?= htmlspecialchars($category) ?></option><?php endforeach; ?></select></div>
            </div>
          <?php endif; ?>
        </div></div>

        <?php if ($is2LogRequest): ?>
        <div class="card mb-3" id="request2logDetailsCard"><div class="card-body p-4">
          <div class="form-section-heading"><span class="form-section-icon"><i class="bi bi-ui-checks-grid"></i></span><div><h2>Department-Specific Details</h2><p>Fields change automatically based on the selected 2LOG concern.</p></div></div>
          <div class="row g-3" id="request2logFields"><div class="col-12 text-muted small">Select a department and concern to show the required details.</div></div>
        </div></div>
        <?php endif; ?>

        <div class="card mb-3"><div class="card-body p-4">
          <div class="form-section-heading"><span class="form-section-icon"><i class="bi bi-card-text"></i></span><div><h2>Ticket Details</h2><p>Provide enough information for the department to act without unnecessary follow-up.</p></div></div>
          <div class="mb-3"><label class="form-label">Subject <span class="text-danger">*</span></label><input type="text" name="subject" class="form-control" maxlength="255" value="<?= htmlspecialchars($form['subject']) ?>" placeholder="Brief and specific ticket subject" required></div>
          <div class="mb-3"><label class="form-label"><?= $is2LogRequest ? 'Explanation' : 'Description' ?> <span class="text-danger">*</span></label><textarea name="description" class="form-control" rows="7" maxlength="10000" placeholder="Explain what is needed, why it is needed, and any important references." required><?= htmlspecialchars($form['description']) ?></textarea></div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Priority</label><select name="priority" class="form-select"><?php foreach (['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $value=>$label): ?><option value="<?= $value ?>" <?= $form['priority'] === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label"><?= $module === 'service' ? 'Preferred Service Date' : 'Needed By' ?></label><input type="date" name="preferred_date" class="form-control" value="<?= htmlspecialchars($form['preferred_date']) ?>"></div>
          </div>
          <?php if ($module === 'service'): ?><div class="mt-3"><label class="form-label">Service Location / Branch Area <span class="text-danger">*</span></label><input type="text" name="location_details" class="form-control" maxlength="255" value="<?= htmlspecialchars($form['location_details']) ?>" placeholder="Example: Noma branch stockroom, Head Office 12th floor" required></div><?php endif; ?>
        </div></div>
      </div>
      <div class="col-xl-4">
        <div class="card sticky-xl-top work-submit-card" style="top:92px"><div class="card-body p-4">
          <div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-paperclip"></i></span><div><h2>Attachment</h2><p>Supporting file for the selected concern.</p></div></div>
          <label class="form-label" for="workTicketAttachment">Supporting File <span id="requestAttachmentRequired" class="text-danger d-none">*</span></label>
          <input type="file" id="workTicketAttachment" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.txt,.csv,.zip">
          <div class="form-text">Maximum 10MB. Documents, images, CSV, text, and ZIP are supported.</div>
          <hr>
          <div class="ticket-submit-summary"><div><i class="bi bi-person"></i><span>Requested by</span><strong><?= htmlspecialchars((string)current_full_name()) ?></strong></div><div><i class="bi bi-building"></i><span>Source</span><strong><?= htmlspecialchars(is_staff() ? (string)current_branch() : (is_department() ? (string)current_department() : 'Head Office')) ?></strong></div><div><i class="bi bi-stopwatch"></i><span>SLA Tracking</span><strong>Based on selected priority</strong></div></div>
          <div class="alert alert-info small py-2 mt-3 mb-0"><i class="bi bi-info-circle"></i> ArgentSphere will warn the responsible department before the deadline and escalate overdue tickets to supervisors and MIS.</div>
          <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-send"></i> Submit <?= htmlspecialchars($moduleLabel) ?> Ticket</button>
        </div></div>
      </div>
    </div>
  </form>
  <?php if ($is2LogRequest): ?>
  <script>
  (function () {
    const catalog = <?= json_encode(request_ticket_2log_client_catalog(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const postedFields = <?= json_encode($postedRequestFields, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const postedConcern = <?= json_encode($form['category'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const serviceSelect = document.getElementById('requestService');
    const concernSelect = document.getElementById('requestConcern');
    const targetInput = document.getElementById('responsibleDepartment');
    const targetDisplay = document.getElementById('responsibleDepartmentDisplay');
    const fieldsRoot = document.getElementById('request2logFields');
    const attachmentInput = document.getElementById('workTicketAttachment');
    const attachmentRequired = document.getElementById('requestAttachmentRequired');

    let fieldNodes = [];

    function makeField(field) {
      const column = document.createElement('div');
      column.className = field.type === 'textarea' ? 'col-12' : 'col-md-6';
      column.dataset.requestFieldKey = field.key;
      const label = document.createElement('label');
      label.className = 'form-label';
      label.textContent = field.label + (field.required ? ' *' : '');
      column.appendChild(label);
      const controls = [];
      if (field.type === 'multiselect') {
        const group = document.createElement('div');
        group.className = 'border rounded-3 p-3 bg-light-subtle d-grid gap-2';
        const posted = Object.prototype.hasOwnProperty.call(postedFields, field.key)
          ? (Array.isArray(postedFields[field.key]) ? postedFields[field.key].map(String) : [String(postedFields[field.key])])
          : [];
        (field.options || []).forEach(function (value, index) {
          const row = document.createElement('label');
          row.className = 'form-check mb-0';
          const checkbox = document.createElement('input');
          checkbox.className = 'form-check-input';
          checkbox.type = 'checkbox';
          checkbox.name = 'request_fields[' + field.key + '][]';
          checkbox.value = value;
          checkbox.checked = posted.includes(String(value));
          checkbox.id = 'requestField_' + field.key + '_' + index;
          const text = document.createElement('span');
          text.className = 'form-check-label ms-1';
          text.textContent = value;
          row.appendChild(checkbox);
          row.appendChild(text);
          group.appendChild(row);
          controls.push(checkbox);
        });
        column.appendChild(group);
      } else {
        let control;
        if (field.type === 'select') {
        control = document.createElement('select');
        control.className = 'form-select';
        const blank = document.createElement('option');
        blank.value = '';
        blank.textContent = 'Select ' + field.label.toLowerCase();
        control.appendChild(blank);
        (field.options || []).forEach(function (value) {
          const option = document.createElement('option');
          option.value = value;
          option.textContent = value;
          control.appendChild(option);
        });
        } else if (field.type === 'textarea') {
          control = document.createElement('textarea');
          control.className = 'form-control';
          control.rows = 4;
          control.maxLength = 5000;
        } else {
          control = document.createElement('input');
          control.className = 'form-control';
          control.type = ['date', 'number', 'email'].includes(field.type) ? field.type : 'text';
          if (field.type === 'number') control.step = 'any';
          if (field.type === 'text' || field.type === 'email') control.maxLength = 500;
        }
        control.name = 'request_fields[' + field.key + ']';
        control.required = Boolean(field.required);
        if (field.placeholder) control.placeholder = field.placeholder;
        if (Object.prototype.hasOwnProperty.call(postedFields, field.key) && !Array.isArray(postedFields[field.key])) {
          control.value = postedFields[field.key];
        } else if (field.key === 'area' && field.placeholder) {
          control.value = field.placeholder;
          control.readOnly = true;
        }
        column.appendChild(control);
        controls.push(control);
      }
      const record = { field: field, node: column, controls: controls };
      fieldNodes.push(record);
      controls.forEach(function (control) {
        control.addEventListener('change', refreshFieldVisibility);
      });
      return column;
    }

    function fieldCurrentValue(key) {
      const record = fieldNodes.find(function (item) { return item.field.key === key; });
      if (!record) return '';
      if (record.field.type === 'multiselect') {
        return record.controls.filter(function (control) { return control.checked; }).map(function (control) { return control.value; });
      }
      return record.controls.length ? record.controls[0].value : '';
    }

    function fieldIsVisible(field) {
      const rules = field.show_when || {};
      return Object.keys(rules).every(function (dependencyKey) {
        const allowed = Array.isArray(rules[dependencyKey]) ? rules[dependencyKey].map(String) : [String(rules[dependencyKey])];
        const current = fieldCurrentValue(dependencyKey);
        return Array.isArray(current)
          ? current.some(function (value) { return allowed.includes(String(value)); })
          : allowed.includes(String(current));
      });
    }

    function refreshFieldVisibility() {
      fieldNodes.forEach(function (record) {
        const visible = fieldIsVisible(record.field);
        record.node.classList.toggle('d-none', !visible);
        record.controls.forEach(function (control) {
          control.disabled = !visible;
          control.required = visible && Boolean(record.field.required) && record.field.type !== 'multiselect';
        });
      });
    }

    function renderRoute() {
      const service = catalog[serviceSelect.value];
      const concern = service && service.concerns ? service.concerns[concernSelect.value] : null;
      fieldsRoot.replaceChildren();
      fieldNodes = [];
      if (!concern) {
        targetInput.value = '';
        targetDisplay.value = '';
        attachmentInput.required = false;
        attachmentRequired.classList.add('d-none');
        const empty = document.createElement('div');
        empty.className = 'col-12 text-muted small';
        empty.textContent = 'Select a department and concern to show the required details.';
        fieldsRoot.appendChild(empty);
        return;
      }
      targetInput.value = concern.responsibleDepartment;
      targetDisplay.value = concern.responsibleDepartment;
      attachmentInput.required = Boolean(concern.attachmentRequired);
      attachmentRequired.classList.toggle('d-none', !concern.attachmentRequired);
      if (!concern.fields.length) {
        const empty = document.createElement('div');
        empty.className = 'col-12 text-muted small';
        empty.textContent = 'No additional department-specific fields are required for this concern.';
        fieldsRoot.appendChild(empty);
      } else {
        concern.fields.forEach(function (field) { fieldsRoot.appendChild(makeField(field)); });
        refreshFieldVisibility();
      }
    }

    function renderConcerns(preferred) {
      const service = catalog[serviceSelect.value];
      concernSelect.replaceChildren();
      const blank = document.createElement('option');
      blank.value = '';
      blank.textContent = 'Select concern';
      concernSelect.appendChild(blank);
      if (service && service.concerns) {
        Object.keys(service.concerns).forEach(function (name) {
          const option = document.createElement('option');
          option.value = name;
          option.textContent = name;
          concernSelect.appendChild(option);
        });
      }
      concernSelect.value = preferred && service && service.concerns[preferred] ? preferred : '';
      renderRoute();
    }

    serviceSelect.addEventListener('change', function () { renderConcerns(''); });
    concernSelect.addEventListener('change', renderRoute);
    renderConcerns(postedConcern);
  }());
  </script>
  <?php endif; ?>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
