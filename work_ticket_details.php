<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/work_ticket_helper.php';
require_once 'includes/sla_helper.php';
require_once 'includes/productivity_suite.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$ticket = work_ticket_find($conn, $id);
if (!$ticket) {
    header('Location: home.php?error=access_denied');
    exit();
}
$module = work_ticket_normalize_module((string)$ticket['module_type']);
$requestMetadata = $module === 'request' ? work_ticket_request_metadata($ticket) : [];
$requestService = $module === 'request' ? work_ticket_request_service($ticket) : '';
$requestDetailRows = is_array($requestMetadata['details'] ?? null) ? $requestMetadata['details'] : [];
$effectiveStatus = work_ticket_effective_status($ticket);
$rejectionReason = work_ticket_rejection_reason($ticket);
$canRejectTicket = work_ticket_can_reject($ticket);
$feedbackEntityType = $module;
$feedbackEntityId = $id;
$feedbackSummary = productivity_feedback_summary($conn, $feedbackEntityType, $feedbackEntityId);
$feedbackCurrent = productivity_user_feedback($conn, $feedbackEntityType, $feedbackEntityId, (int)current_user_id());
$feedbackCanSubmit = productivity_can_submit_work_feedback($ticket);
$moduleLabel = work_ticket_module_label($module);
$ticketSla = null;
$slaResolutionState = 'not_set';
$slaResponseState = 'not_set';
$slaState = 'not_set';
if (auth_can('sla')) {
    sla_initialize_work($conn, $id);
    $ticketSla = sla_get($conn, $module, $id);
    $slaResolutionState = $ticketSla ? sla_state($ticketSla) : 'not_set';
    $slaResponseState = $ticketSla ? sla_response_state($ticketSla) : 'not_set';
    $slaState = $ticketSla ? sla_effective_state($ticketSla) : 'not_set';
}
$pageTitle = $ticket['ticket_no'];
$comments = [];
$attachments = [];

$stmt = $conn->prepare('SELECT * FROM work_ticket_comments WHERE work_ticket_id = ? ORDER BY created_at ASC');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) $comments[] = $row;
$stmt->close();

$stmt = $conn->prepare('SELECT * FROM work_ticket_attachments WHERE work_ticket_id = ? ORDER BY created_at ASC');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) $attachments[] = $row;
$stmt->close();

$transitions = work_ticket_can_manage($ticket) ? work_ticket_allowed_transitions($effectiveStatus) : [];
$workSuccess = $_SESSION['work_ticket_success'] ?? '';
$workError = $_SESSION['work_ticket_error'] ?? '';
unset($_SESSION['work_ticket_success'], $_SESSION['work_ticket_error']);
require_once 'includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
  <div>
    <span class="module-eyebrow <?= $module === 'service' ? 'service' : 'request' ?>"><i class="bi <?= $module === 'service' ? 'bi-tools' : 'bi-inbox' ?>"></i> <?= htmlspecialchars($moduleLabel) ?> Ticket</span>
    <div class="d-flex flex-wrap align-items-center gap-2 mt-2"><h1 class="page-title mb-0"><?= htmlspecialchars($ticket['ticket_no']) ?></h1><span class="badge <?= work_ticket_status_class($effectiveStatus) ?>"><?= htmlspecialchars(work_ticket_status_label($effectiveStatus)) ?></span><span class="badge <?= work_ticket_priority_class($ticket['priority']) ?>"><?= htmlspecialchars(work_ticket_priority_label($ticket['priority'])) ?> Priority</span><?php if ($ticketSla): ?><span class="badge <?= sla_state_class($slaState) ?>"><i class="bi <?= sla_state_icon($slaState) ?>"></i> <?= htmlspecialchars(sla_state_label($slaState)) ?></span><?php endif; ?></div>
    <p class="page-subtitle mb-0 mt-1">Created <?= date('M d, Y g:i A', strtotime($ticket['created_at'])) ?> by <?= htmlspecialchars($ticket['created_by_name']) ?></p>
  </div>
  <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="<?= $module === 'service' ? 'service_tickets.php' : 'request_tickets.php' ?>"><i class="bi bi-arrow-left"></i> Back to Tickets</a><?php if (work_ticket_can_archive($ticket)): ?><form method="post" action="work_ticket_archive.php" onsubmit="return confirm('Archive this ticket? It will move to archived records.');"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><button class="btn btn-outline-danger"><i class="bi bi-archive"></i> Archive</button></form><?php endif; ?></div>
</div>

<?php if (isset($_GET['created'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Ticket submitted successfully.</div><?php endif; ?>
<?php if ($workSuccess !== ''): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($workSuccess) ?></div><?php elseif (isset($_GET['updated'])): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Ticket status updated.</div><?php endif; ?>
<?php if ($workError !== ''): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($workError) ?></div><?php endif; ?>
<?php if (isset($_GET['commented'])): ?><div class="alert alert-success"><i class="bi bi-chat-dots"></i> Comment added.</div><?php endif; ?>
<?php if ($effectiveStatus === 'rejected'): ?><div class="alert alert-danger border"><div class="fw-semibold"><i class="bi bi-x-octagon-fill"></i> Ticket Rejected</div><div class="small mt-1"><strong>Reason:</strong> <?= nl2br(htmlspecialchars($rejectionReason ?: 'No reason recorded.')) ?></div><?php if (!empty($ticket['rejected_at'])): ?><div class="small text-muted mt-1">Rejected <?= date('M d, Y g:i A', strtotime((string)$ticket['rejected_at'])) ?> by <?= htmlspecialchars((string)($ticket['rejected_by_name'] ?? 'Authorized department user')) ?>.</div><?php endif; ?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-xl-8">
    <div class="card mb-3"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">Ticket Information</h2><div class="section-subtitle">Complete request and routing details.</div></div></div>
      <div class="ticket-detail-grid">
        <div><span>Subject</span><strong><?= htmlspecialchars($ticket['subject']) ?></strong></div>
        <?php if ($module === 'request' && $requestService !== ''): ?><div><span>2LOG Department / Service</span><strong><?= htmlspecialchars($requestService) ?></strong></div><?php endif; ?>
        <div><span><?= $module === 'request' ? 'Concern / Request Type' : 'Category' ?></span><strong><?= htmlspecialchars($ticket['category']) ?></strong></div>
        <div><span>Responsible Department</span><strong><?= htmlspecialchars($ticket['target_department']) ?></strong></div>
        <div><span>Source</span><strong><?= htmlspecialchars($ticket['source_branch'] !== '' ? $ticket['source_branch'] : ($ticket['source_department'] !== '' ? $ticket['source_department'] : 'Head Office')) ?></strong></div>
        <?php if (!empty($ticket['preferred_date'])): ?><div><span><?= $module === 'service' ? 'Preferred Service Date' : 'Needed By' ?></span><strong><?= date('M d, Y', strtotime($ticket['preferred_date'])) ?></strong></div><?php endif; ?>
        <?php if ($module === 'service'): ?><div><span>Service Location</span><strong><?= htmlspecialchars($ticket['location_details'] ?: 'Not specified') ?></strong></div><?php endif; ?>
        <?php if ($ticket['assigned_to_name'] !== ''): ?><div><span>Assigned To</span><strong><?= htmlspecialchars($ticket['assigned_to_name']) ?></strong></div><?php endif; ?>
        <div><span>Last Updated</span><strong><?= date('M d, Y g:i A', strtotime($ticket['updated_at'])) ?></strong></div>
      </div>
      <hr>
      <h3 class="h6 fw-bold">Description</h3><div class="ticket-description"><?= nl2br(htmlspecialchars($ticket['description'])) ?></div>
      <?php if (!empty($ticket['resolution_notes']) && $effectiveStatus !== 'rejected'): ?><div class="resolution-box mt-4"><h3><i class="bi bi-check2-circle"></i> Resolution Notes</h3><p><?= nl2br(htmlspecialchars($ticket['resolution_notes'])) ?></p></div><?php endif; ?>
    </div></div>

    <?php if ($module === 'request' && !empty($requestDetailRows)): ?>
    <div class="card mb-3"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">Department-Specific Details</h2><div class="section-subtitle">Structured fields captured from the selected 2LOG route.</div></div></div>
      <div class="ticket-detail-grid">
        <?php foreach ($requestDetailRows as $detail):
          $detailLabel = trim((string)($detail['label'] ?? ''));
          $detailValue = trim((string)($detail['value'] ?? ''));
          if ($detailLabel === '' || $detailValue === '') continue;
        ?>
          <div><span><?= htmlspecialchars($detailLabel) ?></span><strong><?= nl2br(htmlspecialchars($detailValue)) ?></strong></div>
        <?php endforeach; ?>
      </div>
    </div></div>
    <?php endif; ?>

    <?php if ($effectiveStatus === 'completed'): require __DIR__ . '/includes/ticket_feedback_panel.php'; endif; ?>

    <div class="card mb-3"><div class="card-body p-4">
      <div class="section-header"><div><h2 class="section-title">Discussion</h2><div class="section-subtitle">Keep concerns and clarifications connected to this ticket number.</div></div><span class="glass-chip"><?= count($comments) ?> comments</span></div>
      <div class="work-comment-list">
        <?php if (empty($comments)): ?><div class="empty-state compact"><i class="bi bi-chat-left-text"></i><p>No discussion yet.</p></div><?php else: foreach ($comments as $comment): ?>
          <article class="work-comment"><div class="work-comment-avatar"><?= htmlspecialchars(strtoupper(substr($comment['user_name'], 0, 1))) ?></div><div><div class="d-flex flex-wrap align-items-center gap-2"><strong><?= htmlspecialchars($comment['user_name']) ?></strong><span class="badge bg-light text-secondary border"><?= htmlspecialchars(ucfirst($comment['user_role'])) ?></span><small class="text-muted"><?= date('M d, Y g:i A', strtotime($comment['created_at'])) ?></small></div><div class="mt-2"><?= nl2br(htmlspecialchars($comment['message'])) ?></div></div></article>
        <?php endforeach; endif; ?>
      </div>
      <?php if (work_ticket_can_comment($ticket)): ?>
        <form method="post" action="work_ticket_comment.php" class="mt-3" data-enter-submit>
          <input type="hidden" name="id" value="<?= $id ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <label class="form-label">Add Comment</label>
          <textarea class="form-control mention-enabled" data-mention-context="work" data-mention-id="<?= (int)$id ?>" name="message" rows="3" maxlength="5000" placeholder="Add a concern, clarification, or progress update..." required data-enter-submit-input></textarea>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
            <span class="small text-muted"><i class="bi bi-at"></i> Type <strong>@username</strong> to notify a teammate. Enter posts; Alt+Enter adds a new line.</span>
            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Post Comment</button>
          </div>
        </form>
      <?php endif; ?>
    </div></div>
  </div>

  <div class="col-xl-4">
    <?php if ($ticketSla): ?>
    <?php
      $slaNowTs = time();
      $slaStartTs = strtotime((string)$ticketSla['sla_started_at']);
      $slaDueTs = strtotime((string)$ticketSla['resolution_due_at']);
      $slaTotalSeconds = max(1, $slaDueTs - $slaStartTs);
      $slaElapsedSeconds = max(0, min($slaTotalSeconds, $slaNowTs - $slaStartTs));
      $slaProgress = !empty($ticketSla['completed_at']) ? 100 : (int)round(($slaElapsedSeconds / $slaTotalSeconds) * 100);
      $slaDeltaMinutes = (int)round(abs($slaDueTs - $slaNowTs) / 60);
    ?>
    <div class="card mb-3"><div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-start gap-2 mb-3"><div class="form-section-heading compact mb-0"><span class="form-section-icon"><i class="bi bi-stopwatch"></i></span><div><h2>SLA Tracking</h2><p>Response and resolution commitments.</p></div></div><span class="badge <?= sla_state_class($slaState) ?>"><?= htmlspecialchars(sla_state_label($slaState)) ?></span></div>
      <div class="sla-detail-grid mb-3">
        <div><small>Priority</small><strong><?= htmlspecialchars(sla_priority_label((string)$ticketSla['priority'])) ?></strong></div>
        <div><small>First Response</small><strong><?= htmlspecialchars(sla_state_label($slaResponseState)) ?></strong></div>
        <div><small>Response Due</small><strong><?= date('M d, Y g:i A', strtotime((string)$ticketSla['response_due_at'])) ?></strong></div>
        <div><small>Resolution Due</small><strong><?= date('M d, Y g:i A', $slaDueTs) ?></strong></div>
      </div>
      <div class="d-flex justify-content-between small mb-1"><span>Resolution clock</span><strong><?= $slaResolutionState === 'breached' ? 'Overdue by ' : ($slaResolutionState === 'met' || $slaResolutionState === 'missed' ? 'Completed' : 'Time remaining: ') ?><?= in_array($slaResolutionState, ['met','missed'], true) ? '' : htmlspecialchars(sla_format_duration($slaDeltaMinutes)) ?></strong></div>
      <div class="progress" style="height:8px"><div class="progress-bar <?= in_array($slaResolutionState, ['breached','missed'], true) ? 'bg-danger' : ($slaResolutionState === 'at_risk' ? 'bg-warning' : 'bg-primary') ?>" style="width:<?= max(2, min(100, $slaProgress)) ?>%"></div></div>
      <?php if (!empty($ticketSla['paused_at'])): ?><div class="alert alert-info small py-2 mt-3 mb-0"><i class="bi bi-pause-circle"></i> SLA clock paused while waiting for requester information.</div><?php endif; ?>
    </div></div>
    <?php endif; ?>

    <?php if ($canRejectTicket): ?><div class="card mb-3 border-danger"><div class="card-body p-4"><div class="form-section-heading compact"><span class="form-section-icon text-danger"><i class="bi bi-x-octagon-fill"></i></span><div><h2 class="text-danger">Instant Rejection</h2><p>Close this ticket and notify the requester immediately.</p></div></div><form method="post" action="work_ticket_action.php" onsubmit="return confirm('Reject this ticket now? The requester and source team will be notified immediately.');"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="status" value="rejected"><div class="mb-3"><label class="form-label">Rejection Reason <span class="text-danger">*</span></label><textarea name="notes" class="form-control" rows="4" minlength="5" maxlength="1000" required placeholder="State the exact reason, missing requirement, unsupported request, duplicate ticket, or other issue."></textarea></div><button class="btn btn-danger w-100"><i class="bi bi-x-circle"></i> Reject Ticket & Notify Requester</button></form></div></div><?php endif; ?>

    <?php if (!empty($transitions)): ?><div class="card mb-3"><div class="card-body p-4"><div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-arrow-repeat"></i></span><div><h2>Update Workflow</h2><p>Available department actions.</p></div></div><form method="post" action="work_ticket_action.php"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><div class="mb-3"><label class="form-label">Next Status</label><select name="status" class="form-select" required><option value="">Select next action</option><?php foreach ($transitions as $next): ?><option value="<?= htmlspecialchars($next) ?>"><?= htmlspecialchars(work_ticket_status_label($next)) ?></option><?php endforeach; ?></select></div><div class="mb-3"><label class="form-label">Update / Resolution Notes</label><textarea name="notes" class="form-control" rows="4" placeholder="Notes are required for Waiting for Requester, Completed, and Cancelled actions."></textarea></div><button class="btn btn-primary w-100"><i class="bi bi-check2-circle"></i> Save Workflow Update</button></form></div></div><?php endif; ?>

    <div class="card mb-3"><div class="card-body p-4"><div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-paperclip"></i></span><div><h2>Attachments</h2><p>Supporting files submitted with this ticket.</p></div></div><?php if (empty($attachments)): ?><div class="empty-state compact"><i class="bi bi-file-earmark"></i><p>No attachment.</p></div><?php else: ?><div class="attachment-list"><?php foreach ($attachments as $file): ?><a class="attachment-item" href="download_work_attachment.php?id=<?= (int)$file['id'] ?>"><i class="bi bi-file-earmark-arrow-down"></i><span><strong><?= htmlspecialchars($file['original_name']) ?></strong><small><?= number_format(((int)$file['file_size']) / 1024, 1) ?> KB</small></span></a><?php endforeach; ?></div><?php endif; ?></div></div>

    <div class="card"><div class="card-body p-4"><div class="form-section-heading compact"><span class="form-section-icon"><i class="bi bi-list-check"></i></span><div><h2>Workflow Timeline</h2><p>High-level progress for this ticket.</p></div></div><?php if ($effectiveStatus === 'rejected'): ?><div class="simple-timeline"><div class="simple-timeline-step complete"><span></span><div><strong>Submitted</strong></div></div><div class="simple-timeline-step complete"><span></span><div><strong class="text-danger">Rejected</strong><small>Terminal stage</small></div></div></div><?php elseif ($effectiveStatus === 'cancelled'): ?><div class="simple-timeline"><div class="simple-timeline-step complete"><span></span><div><strong>Submitted</strong></div></div><div class="simple-timeline-step complete"><span></span><div><strong>Cancelled</strong><small>Terminal stage</small></div></div></div><?php else: ?><div class="simple-timeline"><?php $allStatuses = ['pending','acknowledged','in_progress','waiting_requester','completed']; $currentIndex = array_search($effectiveStatus, $allStatuses, true); foreach ($allStatuses as $index => $item): $complete = $effectiveStatus === 'completed' ? true : ($currentIndex !== false && $index <= $currentIndex); ?><div class="simple-timeline-step <?= $complete ? 'complete' : '' ?>"><span></span><div><strong><?= htmlspecialchars(work_ticket_status_label($item)) ?></strong><?php if ($item === $effectiveStatus): ?><small>Current stage</small><?php endif; ?></div></div><?php endforeach; ?></div><?php endif; ?></div></div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
