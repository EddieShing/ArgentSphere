<?php
/* =====================================================================
   FILE: archive_requests.php
   PURPOSE: Admin review queue for branch archive/hide requests.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_once "includes/csrf.php";
require_login();

if (!is_admin_receiving_user() || !has_full_access()) {
    header("Location: dashboard.php?error=access_denied");
    exit();
}

$pendingSql =
    "SELECT t.*,
            requester.username AS requested_by_username,
            requester.full_name AS requested_by_full_name
     FROM tickets t
     LEFT JOIN users requester ON requester.id = t.archive_requested_by
     WHERE t.parent_ticket_id IS NULL
       AND t.status = 'pending'
       AND t.archive_request_status = 'pending'
     ORDER BY t.archive_requested_at ASC, t.created_at ASC";
$pendingRequests = $conn->query($pendingSql);

$historySql =
    "SELECT t.*,
            requester.username AS requested_by_username,
            reviewer.username AS reviewed_by_username,
            reviewer.full_name AS reviewed_by_full_name
     FROM tickets t
     LEFT JOIN users requester ON requester.id = t.archive_requested_by
     LEFT JOIN users reviewer ON reviewer.id = t.archive_reviewed_by
     WHERE t.parent_ticket_id IS NULL
       AND t.archive_request_status IN ('approved','rejected','cancelled','restored')
     ORDER BY COALESCE(t.archive_reviewed_at, t.archive_requested_at, t.updated_at, t.created_at) DESC
     LIMIT 50";
$reviewHistory = $conn->query($historySql);

$pageTitle = "Archive Requests Only";
require_once "includes/header.php";

$successMessage = $_SESSION["ticket_success"] ?? "";
$errorMessage = $_SESSION["ticket_error"] ?? "";
unset($_SESSION["ticket_success"], $_SESSION["ticket_error"]);
?>

<?php if ($successMessage !== ""): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= htmlspecialchars($successMessage) ?></div>
<?php endif; ?>
<?php if ($errorMessage !== ""): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-shield-check"></i></div><div><h1 class="page-title">Archive Requests Only</h1><div class="page-subtitle">Review skipped tickets and decide whether each archive remains approved or is restored to active status.</div></div></div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-hourglass-split"></i> <?= $pendingRequests ? (int)$pendingRequests->num_rows : 0 ?> pending</span><a href="view_tickets.php" class="btn btn-outline-secondary"><i class="bi bi-list-check"></i> All Tickets</a></div>
</div>

<div class="alert alert-info small security-policy-card">
  <i class="bi bi-lock"></i>
  While review is pending, the ticket is excluded from Recent Tickets, active queues, dashboard totals, and operational reports. Approval confirms the archive; rejection restores the ticket to Pending.
</div>

<div class="card p-3 mb-4">
  <div class="results-card-header p-0 pb-3 mb-2">
    <div><h5>Pending Review</h5><p>Open requests already hidden from active ticketing while awaiting Admin decision.</p></div>
    <span class="badge bg-danger"><?= $pendingRequests ? (int)$pendingRequests->num_rows : 0 ?></span>
  </div>

  <?php if (!$pendingRequests || $pendingRequests->num_rows === 0): ?>
    <div class="text-center text-muted py-4">No pending skip/archive requests.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php while ($ticket = $pendingRequests->fetch_assoc()): ?>
        <div class="col-xl-6">
          <div class="request-card p-3 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
              <div>
                <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="fw-bold text-decoration-none">
                  <?= htmlspecialchars($ticket["ticket_no"]) ?>
                </a>
                <div class="small text-muted">
                  <?= htmlspecialchars($ticket["sender_branch"]) ?> &middot;
                  <?= htmlspecialchars($ticket["ticketed_by_name"] ?: $ticket["requested_by_full_name"] ?: $ticket["requested_by_username"] ?: "Branch staff") ?>
                </div>
              </div>
              <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Awaiting Review</span>
            </div>

            <dl class="row small mb-3">
              <dt class="col-sm-4">Direction</dt>
              <dd class="col-sm-8">
<?= htmlspecialchars(ticket_direction_label((string)$ticket["direction"])) ?>
              </dd>
              <dt class="col-sm-4">Destination</dt>
              <dd class="col-sm-8">
                <?= htmlspecialchars(ticket_final_destination_label($ticket)) ?>
              </dd>
              <dt class="col-sm-4">Item</dt>
              <dd class="col-sm-8"><?= htmlspecialchars($ticket["item_description"]) ?></dd>
              <dt class="col-sm-4">Requested</dt>
              <dd class="col-sm-8">
                <?= !empty($ticket["archive_requested_at"])
                    ? date("M d, Y g:i A", strtotime($ticket["archive_requested_at"]))
                    : "—" ?>
              </dd>
            </dl>

            <div class="alert alert-warning py-2 small">
              <strong>Branch reason:</strong><br>
              <?= nl2br(htmlspecialchars($ticket["archive_request_reason"] ?: "No reason recorded.")) ?>
            </div>

            <form method="POST" action="archive_ticket.php">
              <input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
              <div class="mb-3">
                <label class="form-label small">Admin Review Remarks</label>
                <textarea name="review_remarks" class="form-control" rows="2" maxlength="255"
                          placeholder="Required when rejecting; optional when approving"></textarea>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="submit" name="action" value="approve_archive" class="btn btn-danger"
                        onclick="return confirm('Confirm this already hidden skipped ticket as an approved archive?');">
                  <i class="bi bi-archive"></i> Confirm Archive
                </button>
                <button type="submit" name="action" value="reject_archive" class="btn btn-outline-secondary"
                        onclick="return confirm('Reject this archive and restore the ticket to active Pending status?');">
                  <i class="bi bi-x-circle"></i> Reject & Restore
                </button>
                <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-outline-primary">
                  <i class="bi bi-eye"></i> Review Ticket
                </a>
              </div>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<div class="card p-3 results-card">
  <div class="results-card-header p-0 pb-3 mb-2"><div><h5>Recent Archive Decisions</h5><p>Audit history of approved, rejected, cancelled, or restored archive requests.</p></div><span class="pill-soft"><i class="bi bi-clock-history"></i> Review history</span></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Ticket</th>
          <th>Branch</th>
          <th>Request Reason</th>
          <th>Decision</th>
          <th>Reviewed By</th>
          <th>Date</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$reviewHistory || $reviewHistory->num_rows === 0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No archive-review history yet.</td></tr>
        <?php else: ?>
          <?php while ($ticket = $reviewHistory->fetch_assoc()): ?>
            <?php
              $requestStatus = archive_request_status($ticket);
              $badgeClass = "bg-light text-dark border";
              if ($requestStatus === "approved") {
                  $badgeClass = "bg-danger";
              } elseif ($requestStatus === "rejected") {
                  $badgeClass = "bg-secondary";
              } elseif ($requestStatus === "cancelled") {
                  $badgeClass = "bg-info text-dark";
              } elseif ($requestStatus === "restored") {
                  $badgeClass = "bg-success";
              }
            ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($ticket["ticket_no"]) ?></td>
              <td><?= htmlspecialchars($ticket["sender_branch"]) ?></td>
              <td style="min-width:220px;"><?= htmlspecialchars($ticket["archive_request_reason"] ?: $ticket["archive_reason"] ?: "—") ?></td>
              <td>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars(archive_request_status_label($requestStatus)) ?></span>
                <?php if (!empty($ticket["archive_review_remarks"])): ?>
                  <div class="small text-muted mt-1"><?= htmlspecialchars($ticket["archive_review_remarks"]) ?></div>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($ticket["reviewed_by_full_name"] ?: $ticket["reviewed_by_username"] ?: "—") ?></td>
              <td>
                <?= !empty($ticket["archive_reviewed_at"])
                    ? date("M d, Y g:i A", strtotime($ticket["archive_reviewed_at"]))
                    : "—" ?>
              </td>
              <td>
                <a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-eye"></i> View
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once "includes/footer.php"; ?>
