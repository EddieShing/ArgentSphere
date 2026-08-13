<?php
/* Lightweight follow-up details view. Expected variables are prepared by ticket_details.php. */
require_once __DIR__ . '/ticket_workflow.php';
$followupResolved = followup_is_resolved($t);
$canUpdateFollowup = can_update_followup_status($t);
$canEditFollowup = can_branch_edit_ticket($t);
$parentUrl = $parentTicket ? 'ticket_details.php?id=' . (int)$parentTicket['id'] : 'view_tickets.php';
?>

<?php if (isset($_GET['created'])): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> Follow-up added successfully.</div>
<?php endif; ?>
<?php if ($successMessage !== ''): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($successMessage) ?></div>
<?php endif; ?>
<?php if ($errorMessage !== ''): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<div class="page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-node-plus"></i></div>
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
        <h1 class="page-title mb-0"><?= htmlspecialchars($t['ticket_no']) ?></h1>
        <span class="badge bg-primary-subtle text-primary-emphasis border"><i class="bi bi-link-45deg"></i> Follow-up</span>
        <span class="badge <?= followup_status_class($t) ?>"><i class="bi <?= followup_status_icon($t) ?>"></i> <?= htmlspecialchars(followup_status_label($t)) ?></span>
      </div>
      <div class="page-subtitle">
        <?php if ($parentTicket): ?>Linked under <?= htmlspecialchars($parentTicket['ticket_no']) ?>.<?php else: ?>Linked follow-up record.<?php endif; ?>
        This follow-up does not use the delivery workflow.
      </div>
    </div>
  </div>
  <div class="page-hero-actions">
    <?php if ($canEditFollowup): ?>
      <a href="edit_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Edit Follow-up</a>
    <?php endif; ?>
    <a href="<?= htmlspecialchars($parentUrl) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Parent Ticket</a>
  </div>
</div>

<div class="alert alert-light border d-flex gap-2 align-items-start">
  <i class="bi bi-info-circle text-primary mt-1"></i>
  <div><strong>Simple follow-up only.</strong> There is no delivery method, SLA, dispatch action, receiving confirmation, map, or three-step delivery process on this record. The original delivery continues only on the parent ticket.</div>
</div>

<div class="row g-4 align-items-start">
  <div class="col-xl-8">
    <div class="card p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
          <h5 class="mb-1"><i class="bi bi-card-text text-primary"></i> Follow-up Information</h5>
          <div class="text-muted small">A linked update or concern under the parent ticket.</div>
        </div>
        <?php if ($parentTicket): ?>
          <a href="ticket_details.php?id=<?= (int)$parentTicket['id'] ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-link-45deg"></i> Open <?= htmlspecialchars($parentTicket['ticket_no']) ?></a>
        <?php endif; ?>
      </div>

      <div class="row g-4">
        <div class="col-md-8">
          <div class="text-uppercase small fw-semibold text-muted mb-2">Follow-up Details</div>
          <div class="border rounded p-3 bg-light" style="white-space:pre-wrap;"><?= htmlspecialchars((string)$t['item_description']) ?></div>
        </div>
        <div class="col-md-4">
          <div class="d-flex flex-column gap-3 small">
            <div><span class="text-muted">Status</span><br><span class="badge <?= followup_status_class($t) ?>"><i class="bi <?= followup_status_icon($t) ?>"></i> <?= htmlspecialchars(followup_status_label($t)) ?></span></div>
            <div><span class="text-muted">Quantity</span><br><strong><?= (int)($t['quantity'] ?? 1) ?></strong></div>
            <div><span class="text-muted">Added By</span><br><strong><?= htmlspecialchars((string)($t['ticketed_by_name'] ?: ($t['created_by_name'] ?? '—'))) ?></strong></div>
            <div><span class="text-muted">Date Added</span><br><strong><?= date('M d, Y g:i A', strtotime((string)$t['created_at'])) ?></strong></div>
            <?php if (!empty($t['updated_at'])): ?><div><span class="text-muted">Last Updated</span><br><strong><?= date('M d, Y g:i A', strtotime((string)$t['updated_at'])) ?></strong></div><?php endif; ?>
            <?php if ($followupResolved && !empty($t['received_at'])): ?><div><span class="text-muted">Resolved</span><br><strong><?= date('M d, Y g:i A', strtotime((string)$t['received_at'])) ?></strong><?php if (!empty($t['received_by_name'])): ?><div class="text-muted">by <?= htmlspecialchars((string)$t['received_by_name']) ?></div><?php endif; ?></div><?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="card p-4 mb-4">
      <h5 class="mb-3"><i class="bi bi-paperclip text-primary"></i> Attachments</h5>
      <?php if ($attachments->num_rows === 0): ?>
        <div class="text-muted">No files attached to this follow-up.</div>
      <?php else: ?>
        <div class="list-group">
          <?php while ($attachment = $attachments->fetch_assoc()): ?>
            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3" href="download_attachment.php?id=<?= (int)$attachment['id'] ?>">
              <span><i class="bi bi-file-earmark"></i> <?= htmlspecialchars((string)$attachment['original_name']) ?></span>
              <span class="text-muted small"><?= round(((int)$attachment['file_size']) / 1024, 1) ?> KB</span>
            </a>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="card p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h5 class="mb-1"><i class="bi bi-chat-left-text text-primary"></i> Follow-up Discussion</h5><div class="text-muted small"><?= (int)$commentCount ?> comment<?= $commentCount === 1 ? '' : 's' ?></div></div>
      </div>
      <?php if (!$ticketCommentsReady): ?>
        <div class="alert alert-warning mb-0">Ticket discussion fields are unavailable. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.</div>
      <?php else: ?>
        <div class="border rounded bg-light p-3 mb-3 ticket-comments-scroll" style="max-height:420px;overflow-y:auto;">
          <?php if (empty($comments)): ?>
            <div class="text-center text-muted py-4"><i class="bi bi-chat-square-text fs-3"></i><div class="mt-2">No comments yet.</div></div>
          <?php else: ?>
            <?php foreach ($comments as $comment): ?>
              <?php
                $commenterName = trim((string)$comment['full_name']) !== '' ? $comment['full_name'] : $comment['username'];
                if ($comment['role'] === 'staff') {
                    $commenterContext = $comment['branch'];
                } elseif ($comment['role'] === 'department') {
                    $commenterContext = $comment['department'];
                } else {
                    $commenterContext = 'System Admin';
                }
              ?>
              <div class="ticket-comment">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                  <div><strong><?= htmlspecialchars((string)$commenterName) ?></strong><span class="text-muted small"> · <?= htmlspecialchars((string)$commenterContext) ?> · @<?= htmlspecialchars((string)$comment['username']) ?></span></div>
                  <span class="text-muted small text-nowrap"><?= date('M d, Y g:i A', strtotime((string)$comment['created_at'])) ?></span>
                </div>
                <div class="ticket-comment-body"><?= htmlspecialchars((string)$comment['comment']) ?></div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <form method="POST" action="ticket_comment.php" data-enter-submit>
          <input type="hidden" name="ticket_id" value="<?= (int)$t['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <label for="followupComment" class="form-label">Add Comment</label>
          <textarea id="followupComment" name="comment" class="form-control" rows="3" maxlength="3000" required data-enter-submit-input placeholder="Add an update, clarification, answer, or action taken for this follow-up."></textarea>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2"><span class="small text-muted"><i class="bi bi-keyboard"></i> Enter to post. Alt+Enter adds a new line.</span><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Post Comment</button></div>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card p-4 mb-4">
      <h5 class="mb-3"><i class="bi bi-diagram-2 text-primary"></i> Linked Ticket Chain</h5>
      <?php if ($parentTicket): ?>
        <a href="ticket_details.php?id=<?= (int)$parentTicket['id'] ?>" class="border rounded p-3 text-decoration-none d-block mb-3 bg-light">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div><span class="text-muted small">Parent Ticket</span><div class="fw-bold"><?= htmlspecialchars($parentTicket['ticket_no']) ?></div></div>
            <span class="badge <?= ticket_status_class((string)$parentTicket['status']) ?>"><?= htmlspecialchars(ticket_status_label((string)$parentTicket['status'], $parentTicket)) ?></span>
          </div>
        </a>
      <?php else: ?>
        <div class="alert alert-warning">The parent ticket is no longer available.</div>
      <?php endif; ?>

      <?php if (!empty($followUpTickets)): ?>
        <div class="list-group">
          <?php foreach ($followUpTickets as $followTicket): ?>
            <a class="list-group-item list-group-item-action <?= (int)$followTicket['id'] === (int)$t['id'] ? 'bg-primary-subtle' : '' ?>" href="ticket_details.php?id=<?= (int)$followTicket['id'] ?>">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div><strong><?= htmlspecialchars($followTicket['ticket_no']) ?></strong><?php if ((int)$followTicket['id'] === (int)$t['id']): ?><span class="badge bg-light text-dark border ms-1">Current</span><?php endif; ?><div class="small text-muted mt-1"><?= htmlspecialchars(mb_strimwidth((string)$followTicket['item_description'], 0, 70, '…')) ?></div></div>
                <span class="badge <?= followup_status_class($followTicket) ?>"><?= htmlspecialchars(followup_status_label($followTicket)) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="card p-4">
      <h5 class="mb-3"><i class="bi bi-check2-square text-primary"></i> Follow-up Action</h5>
      <?php if (!$canUpdateFollowup): ?>
        <div class="text-muted small">You can view this follow-up, but your account cannot change its status.</div>
      <?php elseif ($followupResolved): ?>
        <div class="alert alert-success small"><i class="bi bi-check-circle"></i> This follow-up is resolved. Reopen it only when another response or action is still needed.</div>
        <form method="POST" action="followup_action.php" onsubmit="return confirm('Reopen this follow-up?');">
          <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <button type="submit" name="action" value="reopen" class="btn btn-outline-primary w-100"><i class="bi bi-arrow-counterclockwise"></i> Reopen Follow-up</button>
        </form>
      <?php else: ?>
        <div class="alert alert-warning small"><i class="bi bi-chat-left-text"></i> Keep this follow-up open while clarification, documents, or action are still needed.</div>
        <form method="POST" action="followup_action.php" onsubmit="return confirm('Mark this follow-up as resolved?');">
          <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <button type="submit" name="action" value="resolve" class="btn btn-success w-100"><i class="bi bi-check-circle"></i> Mark Follow-up Resolved</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
