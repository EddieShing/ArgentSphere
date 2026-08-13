<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/sla_helper.php';
require_once 'includes/activity_logger.php';
require_once 'includes/csrf.php';
require_login();

if (!is_admin() || !has_full_access()) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $_SESSION['sla_error'] = 'The security token expired. Refresh the page and try again.';
        header('Location: sla_settings.php');
        exit();
    }
    if (!sla_ready($conn)) {
        $_SESSION['sla_error'] = 'Run the v21 SLA migration first.';
        header('Location: sla_settings.php');
        exit();
    }
    $action = trim((string)($_POST['action'] ?? 'save'));
    if ($action === 'run_monitor') {
        $summary = sla_run_monitor($conn, true);
        $_SESSION['sla_success'] = sprintf(
            'SLA monitor completed: %d checked, %d warnings, %d breaches, %d escalations, %d reminders.',
            $summary['checked'], $summary['warnings'], $summary['breaches'], $summary['escalations'], $summary['reminders']
        );
        log_activity($conn, 'run_sla_monitor', 'SLA Monitor', $_SESSION['sla_success']);
        header('Location: sla_settings.php');
        exit();
    }

    $policyKey = trim((string)($_POST['policy_key'] ?? 'delivery|normal'));
    [$moduleInput, $priorityInput] = array_pad(explode('|', $policyKey, 2), 2, 'normal');
    $module = sla_normalize_module($moduleInput);
    $priority = sla_normalize_priority($priorityInput);
    $policyInput = $_POST['policies'][$module][$priority] ?? [];
    $responseHours = (float)($policyInput['response_hours'] ?? 0);
    $resolutionHours = (float)($policyInput['resolution_hours'] ?? 0);
    $warningPercent = (int)($policyInput['warning_percent'] ?? 75);
    $escalationMinutes = (int)($policyInput['escalation_minutes'] ?? 60);

    if ($responseHours <= 0 || $resolutionHours <= 0 || $resolutionHours < $responseHours) {
        $_SESSION['sla_error'] = 'Resolution time must be equal to or longer than the response time.';
    } elseif ($warningPercent < 10 || $warningPercent > 95) {
        $_SESSION['sla_error'] = 'Warning threshold must be between 10% and 95%.';
    } elseif ($escalationMinutes < 1 || $escalationMinutes > 10080) {
        $_SESSION['sla_error'] = 'Escalation delay must be between 1 minute and 7 days.';
    } else {
        $responseMinutes = max(1, (int)round($responseHours * 60));
        $resolutionMinutes = max($responseMinutes, (int)round($resolutionHours * 60));
        $stmt = $conn->prepare(
            "INSERT INTO sla_policies
                (module_type, priority, response_minutes, resolution_minutes, warning_percent, escalation_minutes, is_active)
             VALUES (?, ?, ?, ?, ?, ?, 1)
             ON DUPLICATE KEY UPDATE
                response_minutes = VALUES(response_minutes),
                resolution_minutes = VALUES(resolution_minutes),
                warning_percent = VALUES(warning_percent),
                escalation_minutes = VALUES(escalation_minutes),
                is_active = 1"
        );
        if ($stmt) {
            $stmt->bind_param('ssiiii', $module, $priority, $responseMinutes, $resolutionMinutes, $warningPercent, $escalationMinutes);
            $stmt->execute();
            $stmt->close();
            $_SESSION['sla_success'] = sla_module_label($module) . ' / ' . sla_priority_label($priority) . ' SLA policy updated.';
            log_activity($conn, 'update_sla_policy', strtoupper($module) . ':' . $priority, $_SESSION['sla_success']);
        } else {
            $_SESSION['sla_error'] = 'Unable to save the SLA policy.';
        }
    }
    header('Location: sla_settings.php');
    exit();
}

$success = (string)($_SESSION['sla_success'] ?? '');
$error = (string)($_SESSION['sla_error'] ?? '');
unset($_SESSION['sla_success'], $_SESSION['sla_error']);

$policies = [];
if (sla_ready($conn)) {
    $result = $conn->query('SELECT * FROM sla_policies ORDER BY FIELD(module_type,\'delivery\',\'request\',\'service\'), FIELD(priority,\'low\',\'normal\',\'high\',\'urgent\')');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $policies[$row['module_type']][$row['priority']] = $row;
        }
    }
}
$monitorRow = null;
if (sla_table_exists($conn, 'sla_monitor_runs')) {
    $result = $conn->query('SELECT * FROM sla_monitor_runs WHERE id = 1 LIMIT 1');
    $monitorRow = $result ? $result->fetch_assoc() : null;
}

$pageTitle = 'SLA Settings';
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-sliders"></i></div>
    <div><h1 class="page-title">SLA Policies & Escalation</h1><div class="page-subtitle">Configure response deadlines, resolution targets, warning thresholds, and supervisor escalation timing.</div></div>
  </div>
  <div class="page-hero-actions"><a href="sla_dashboard.php" class="btn btn-outline-primary"><i class="bi bi-speedometer"></i> SLA Dashboard</a></div>
</div>

<?php if ($success !== ''): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if (!sla_ready($conn)): ?>
  <div class="alert alert-warning"><strong>SLA setup is not installed.</strong> Verify the database schema in <a href="system_debugger.php">System Debugger</a>, then repair the database using the current setup package.</div>
<?php else: ?>
<div class="row g-3 mb-4">
  <div class="col-xl-8">
    <div class="card"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">Policy Matrix</h2><div class="section-subtitle">All values use calendar time. Request tickets pause the resolution clock while marked Waiting for Requester.</div></div></div>
      <div class="accordion" id="slaPolicyAccordion">
      <?php foreach (['delivery','request','service'] as $module): ?>
        <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
          <h2 class="accordion-header"><button class="accordion-button <?= $module !== 'delivery' ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#sla-<?= $module ?>"><i class="bi <?= $module === 'delivery' ? 'bi-truck' : ($module === 'request' ? 'bi-inbox' : 'bi-tools') ?> me-2"></i><?= htmlspecialchars(sla_module_label($module)) ?> Policies</button></h2>
          <div id="sla-<?= $module ?>" class="accordion-collapse collapse <?= $module === 'delivery' ? 'show' : '' ?>" data-bs-parent="#slaPolicyAccordion"><div class="accordion-body p-0">
            <form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><div class="table-responsive"><table class="table align-middle mb-0">
              <thead><tr><th>Priority</th><th>First Response</th><th>Resolution</th><th>Warn At</th><th>Escalate After Breach</th><th></th></tr></thead>
              <tbody>
              <?php foreach (sla_priorities() as $priority => $label): $policy = $policies[$module][$priority] ?? sla_policy_for($conn, $module, $priority); ?>
                <tr>
                  <td><span class="badge <?= sla_priority_class($priority) ?>"><?= htmlspecialchars($label) ?></span></td>
                  <td><div class="input-group input-group-sm"><input type="number" step="0.25" min="0.25" name="policies[<?= $module ?>][<?= $priority ?>][response_hours]" class="form-control" value="<?= number_format(((int)$policy['response_minutes']) / 60, 2, '.', '') ?>"><span class="input-group-text">hours</span></div></td>
                  <td><div class="input-group input-group-sm"><input type="number" step="0.25" min="0.25" name="policies[<?= $module ?>][<?= $priority ?>][resolution_hours]" class="form-control" value="<?= number_format(((int)$policy['resolution_minutes']) / 60, 2, '.', '') ?>"><span class="input-group-text">hours</span></div></td>
                  <td><div class="input-group input-group-sm"><input type="number" min="10" max="95" name="policies[<?= $module ?>][<?= $priority ?>][warning_percent]" class="form-control" value="<?= (int)$policy['warning_percent'] ?>"><span class="input-group-text">%</span></div></td>
                  <td><div class="input-group input-group-sm"><input type="number" min="1" max="10080" name="policies[<?= $module ?>][<?= $priority ?>][escalation_minutes]" class="form-control" value="<?= (int)$policy['escalation_minutes'] ?>"><span class="input-group-text">min</span></div></td>
                  <td><button class="btn btn-primary btn-sm" name="policy_key" value="<?= $module ?>|<?= $priority ?>"><i class="bi bi-save"></i> Save</button></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table></div></form>
          </div></div>
        </div>
      <?php endforeach; ?>
      </div>
    </div></div>
  </div>
  <div class="col-xl-4">
    <div class="card mb-3"><div class="card-body p-4">
      <div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-people"></i></span><div><h2>Escalation Recipients</h2><p>Who receives overdue alerts.</p></div></div>
      <ul class="small text-muted mb-0 ps-3">
        <li>Current responsible branch or department</li>
        <li>Full-access users in the responsible department</li>
        <li>All active MIS Full Access administrators</li>
        <li>Email copies when the recipient enables email alerts</li>
      </ul>
    </div></div>
    <div class="card"><div class="card-body p-4">
      <div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-arrow-repeat"></i></span><div><h2>SLA Monitor</h2><p>Automatic warnings and escalation checks.</p></div></div>
      <dl class="small mb-3"><dt>Last Run</dt><dd><?= !empty($monitorRow['last_run_at']) ? date('M d, Y g:i A', strtotime($monitorRow['last_run_at'])) : 'Not run yet' ?></dd><dt>Last Result</dt><dd><?= htmlspecialchars((string)($monitorRow['last_result'] ?? 'Not run yet.')) ?></dd></dl>
      <form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="run_monitor"><button class="btn btn-primary w-100"><i class="bi bi-play-circle"></i> Run Monitor Now</button></form>
      <div class="alert alert-info small mt-3 mb-0">ArgentSphere also runs a throttled SLA check while users are active. For continuous monitoring, schedule <code>sla_monitor.php</code> every 5–10 minutes.</div>
    </div></div>
  </div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
