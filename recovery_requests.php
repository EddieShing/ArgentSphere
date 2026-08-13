<?php
/* =====================================================================
   FILE: recovery_requests.php
   PURPOSE: Full-access MIS review queue for password/reset and account
            restoration requests.
===================================================================== */
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/recovery_helper.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';
require_once 'includes/activity_logger.php';
require_admin();

if (!has_full_access()) {
    header('Location: dashboard.php?error=access_denied');
    exit();
}

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = (int)($_POST['request_id'] ?? 0);
    $action = trim((string)($_POST['action'] ?? ''));
    $remarks = trim((string)($_POST['review_remarks'] ?? ''));
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'The security token expired. Refresh the page.';
    } elseif (!in_array($action, ['under_review', 'reject'], true)) {
        $error = 'Invalid review action.';
    } elseif ($action === 'reject' && $remarks === '') {
        $error = 'Enter a rejection reason.';
    } else {
        $stmt = $conn->prepare(
            "SELECT r.*, u.username, u.full_name, u.email, u.role, u.branch, u.department
             FROM account_recovery_requests r JOIN users u ON u.id = r.user_id
             WHERE r.id = ? AND r.status IN ('pending','under_review') LIMIT 1"
        );
        $stmt->bind_param('i', $requestId);
        $stmt->execute();
        $request = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$request) {
            $error = 'The recovery request was already completed or no longer exists.';
        } else {
            $newStatus = $action === 'reject' ? 'rejected' : 'under_review';
            recovery_complete_request($conn, $requestId, (int)current_user_id(), $newStatus, $remarks);
            $label = recovery_request_type_label((string)$request['request_type']);
            if ($newStatus === 'under_review') {
                $message = "Recovery request #{$requestId} ({$label}) is now under MIS review. No password has been changed yet.";
                $event = 'recovery_under_review';
                $success = 'The request is now marked Under Review.';
            } else {
                $message = "Recovery request #{$requestId} ({$label}) was rejected by MIS. Reason: {$remarks}";
                $event = 'recovery_rejected';
                $success = 'The recovery request was rejected.';
            }
            notify_target_account($conn, (int)$request['user_id'], $message, 'account_recovery_update');
            record_account_security_event($conn, (int)$request['user_id'], (int)current_user_id(), $event, $message);
            log_activity($conn, $event, (string)$request['username'], $message);
        }
    }
}

$focus = (int)($_GET['focus'] ?? 0);
$pending = $conn->query(
    "SELECT r.*, u.username, u.full_name, u.email, u.role, u.branch, u.department,
            reviewer.username AS reviewer_username, reviewer.full_name AS reviewer_full_name
     FROM account_recovery_requests r
     JOIN users u ON u.id = r.user_id
     LEFT JOIN users reviewer ON reviewer.id = r.reviewed_by
     WHERE r.status IN ('pending','under_review')
     ORDER BY FIELD(r.status,'pending','under_review'), r.created_at ASC"
);
$history = $conn->query(
    "SELECT r.*, u.username, u.full_name, u.email, u.role, u.branch, u.department,
            reviewer.username AS reviewer_username, reviewer.full_name AS reviewer_full_name
     FROM account_recovery_requests r
     JOIN users u ON u.id = r.user_id
     LEFT JOIN users reviewer ON reviewer.id = r.reviewed_by
     WHERE r.status IN ('approved','rejected','cancelled')
     ORDER BY COALESCE(r.reviewed_at,r.updated_at,r.created_at) DESC LIMIT 100"
);
$pageTitle = 'Account Recovery Requests';
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-life-preserver"></i></div><div><h1 class="page-title">Account Recovery Requests</h1><div class="page-subtitle">MIS verification and review queue. Public requests never reset accounts automatically.</div></div></div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-hourglass-split"></i> <?= $pending ? $pending->num_rows : 0 ?> open</span><a href="manage_users.php" class="btn btn-outline-secondary"><i class="bi bi-people"></i> Manage Users</a></div>
</div>
<?php if ($success !== ''): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="alert alert-warning small security-policy-card"><strong>Required verification:</strong> Confirm the requester using an approved company contact or supervisor. Do not rely only on the form email address.</div>

<div class="card p-3 mb-4">
  <div class="results-card-header p-0 pb-3 mb-2"><div><h5>Pending / Under Review</h5><p>Verify identity before approving a reset or restoration action.</p></div><span class="badge bg-danger"><?= $pending ? $pending->num_rows : 0 ?></span></div>
  <?php if (!$pending || $pending->num_rows === 0): ?><div class="text-center text-muted py-4">No open recovery requests.</div><?php else: ?>
  <div class="row g-3 mt-0">
  <?php while ($r = $pending->fetch_assoc()): $assignment = $r['role']==='department' ? $r['department'] : ($r['role']==='staff' ? $r['branch'] : 'MIS Administration'); ?>
    <div class="col-xl-6" id="request-<?= (int)$r['id'] ?>"><div class="request-card p-3 h-100 <?= $focus===(int)$r['id'] ? 'border-primary border-2' : '' ?>">
      <div class="d-flex justify-content-between gap-2"><div><strong>#<?= (int)$r['id'] ?> · <?= htmlspecialchars($r['full_name'] ?: $r['username']) ?></strong><div class="small text-muted">@<?= htmlspecialchars($r['username']) ?> · <?= htmlspecialchars($assignment) ?></div></div><span class="badge <?= $r['status']==='pending'?'bg-warning text-dark':'bg-primary' ?>"><?= htmlspecialchars(recovery_status_label($r['status'])) ?></span></div>
      <dl class="row small mt-3 mb-2"><dt class="col-4">Request</dt><dd class="col-8"><?= htmlspecialchars(recovery_request_type_label($r['request_type'])) ?></dd><dt class="col-4">Email</dt><dd class="col-8"><?= htmlspecialchars($r['request_email']) ?></dd><dt class="col-4">Submitted</dt><dd class="col-8"><?= date('M d, Y g:i A', strtotime($r['created_at'])) ?></dd><dt class="col-4">IP</dt><dd class="col-8"><?= htmlspecialchars($r['requested_ip'] ?: '—') ?></dd></dl>
      <div class="alert alert-light border small"><strong>Reason:</strong><br><?= nl2br(htmlspecialchars($r['reason'] ?: 'No reason supplied.')) ?></div>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="manage_users.php?focus=<?= (int)$r['user_id'] ?>&request=<?= (int)$r['id'] ?>&security_action=hard_reset" class="btn btn-primary btn-sm"><i class="bi bi-key-fill"></i> Hard Reset & Complete</a>
        <a href="manage_users.php?focus=<?= (int)$r['user_id'] ?>&request=<?= (int)$r['id'] ?>&security_action=restore" class="btn btn-success btn-sm"><i class="bi bi-arrow-counterclockwise"></i> Restore & Complete</a>
      </div>
      <form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(),ENT_QUOTES) ?>"><input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>"><textarea name="review_remarks" class="form-control form-control-sm mb-2" maxlength="500" placeholder="Review or rejection remarks"></textarea><div class="d-flex gap-2"><button name="action" value="under_review" class="btn btn-outline-primary btn-sm"><i class="bi bi-search"></i> Mark Under Review</button><button name="action" value="reject" class="btn btn-outline-danger btn-sm" onclick="return confirm('Reject this recovery request?');"><i class="bi bi-x-circle"></i> Reject</button></div></form>
    </div></div>
  <?php endwhile; ?>
  </div><?php endif; ?>
</div>

<div class="card p-3 results-card"><div class="results-card-header p-0 pb-3 mb-2"><div><h5>Recent Completed Requests</h5><p>Completed recovery decisions retained for audit.</p></div><span class="pill-soft"><i class="bi bi-check2-circle"></i> Review history</span></div><div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>ID</th><th>Account</th><th>Request</th><th>Status</th><th>Reviewer</th><th>Remarks</th><th>Date</th></tr></thead><tbody><?php if(!$history||$history->num_rows===0):?><tr><td colspan="7" class="text-center text-muted py-3">No completed requests.</td></tr><?php else: while($r=$history->fetch_assoc()): ?><tr><td>#<?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['full_name']?:$r['username']) ?><div class="small text-muted">@<?= htmlspecialchars($r['username']) ?></div></td><td><?= htmlspecialchars(recovery_request_type_label($r['request_type'])) ?></td><td><span class="badge <?= $r['status']==='approved'?'bg-success':($r['status']==='rejected'?'bg-danger':'bg-secondary') ?>"><?= htmlspecialchars(recovery_status_label($r['status'])) ?></span></td><td><?= htmlspecialchars($r['reviewer_full_name']?:$r['reviewer_username']?:'—') ?></td><td><?= htmlspecialchars($r['review_remarks']?:'—') ?></td><td><?= $r['reviewed_at']?date('M d, Y g:i A',strtotime($r['reviewed_at'])):'—' ?></td></tr><?php endwhile; endif; ?></tbody></table></div></div>
<?php require_once 'includes/footer.php'; ?>
