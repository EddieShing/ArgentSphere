<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/chat_helper.php';
require_once 'includes/profile_helper.php';
require_login();

$userId = (int)current_user_id();
$user = load_profile_user($conn, $userId);
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}

$assignment = profile_assignment($user);
$avatarUrl = chat_profile_picture_url($user);
$accountReference = 'AS-U' . str_pad((string)$userId, 6, '0', STR_PAD_LEFT);
$profileFields = [
    trim((string)($user['full_name'] ?? '')),
    trim((string)($user['email'] ?? '')),
    trim((string)($user['contact_number'] ?? '')),
    trim((string)($user['chat_nickname'] ?? '')),
    trim((string)($user['profile_picture'] ?? '')),
];
$completedProfileFields = count(array_filter($profileFields, static fn($value) => $value !== ''));
$profileCompletion = (int)round(($completedProfileFields / max(1, count($profileFields))) * 100);
$presenceLabel = chat_last_active_label($user['last_chat_activity_at'] ?? null);
$accountAgeDays = max(0, (int)floor((time() - strtotime((string)$user['created_at'])) / 86400));
$recentAccountActivity = [];
$tableCheck = $conn->query("SHOW TABLES LIKE 'activity_logs'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $activityStmt = $conn->prepare("SELECT action, target, details, created_at FROM activity_logs WHERE user_id=? ORDER BY id DESC LIMIT 6");
    if ($activityStmt) {
        $activityStmt->bind_param('i', $userId);
        $activityStmt->execute();
        $activityResult = $activityStmt->get_result();
        while ($activityRow = $activityResult->fetch_assoc()) $recentAccountActivity[] = $activityRow;
        $activityStmt->close();
    }
}
$accessLevel = current_access_level();
// Use the session's effective level so pre-migration legacy accounts are
// displayed with the same permissions that are actually being enforced.
$user['access_level'] = $accessLevel;
$permissionSummary = match ($accessLevel) {
    'full' => ['Full MIS system administration', 'All branches, departments, reports, and security controls', 'Create, update, comment, chat, notify, archive, and configure'],
    'limited' => ['Global read access across all branches and departments', 'All workspaces, Operations Center, Workspace Tools, Records, SLA, reports, notifications, and read-only Chat', 'Ticket records and Chat conversations cannot be changed'],
    'branch_access' => ['Branch-scoped active delivery, request, and service operations', 'Action Center, Branch Hub, Workspace Tools, Records Center, Universal Search, Chat, and notifications', 'Archives, Reports & Analytics, and SLA are restricted'],
    'department_access' => ['Department-scoped active delivery, request, and service operations', 'Action Center, Branch Hub Operations, Workspace Tools, Records Center, Universal Search, Chat, and notifications', 'Archives, Reports & Analytics, and SLA are restricted'],
    'large' => ['Create and update active tickets and comments', 'Use internal Chat and notifications', 'Operations Center, Workspace Tools, Records, SLA, archives, and Request/Service dashboards are restricted'],
    'medium' => ['Create and update tickets and comments', 'Use internal Chat', 'Workspaces, Operations Center, Workspace Tools, Records, notifications, and SLA are restricted'],
    'small' => ['Create and update active tickets only', 'Delivery Dashboard plus active Request and Service ticket lists', 'Comments, Chat, notifications, archives, Operations Center, Workspace Tools, Records, and SLA are restricted'],
    default => ['View assigned workspace records', 'Search, reports, notifications, SLA, and Chat within the assigned scope', 'No ticket record changes'],
};
$pageTitle = 'User Details';
require_once 'includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-person-badge-fill"></i></div><div><h1 class="page-title">User Details</h1><div class="page-subtitle">View your official ArgentSphere identity, access, assignment, and recovery information.</div></div></div>
  <div class="page-hero-actions"><a href="edit_profile.php" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i> Edit Profile</a></div>
</div>

<div class="row g-4">
  <div class="col-xl-4">
    <div class="card p-4 text-center h-100 account-create-card" style="--account-accent:#2563eb;--account-soft:#eff6ff">
      <div class="profile-avatar mx-auto mb-3" data-avatar-container>
        <?php if ($avatarUrl !== ''): ?>
          <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES) ?>"
               alt="<?= htmlspecialchars(chat_account_label($user), ENT_QUOTES) ?>"
               data-avatar-image onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
          <i class="bi bi-person-fill d-none" data-avatar-fallback></i>
        <?php else: ?>
          <i class="bi bi-person-fill" data-avatar-fallback></i>
        <?php endif; ?>
      </div>
      <h4 class="mb-1"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h4>
      <?php if (trim((string)$user['chat_nickname']) !== ''): ?>
        <div class="text-primary small mb-1">
          <i class="bi bi-chat-dots"></i> Chat name: <?= htmlspecialchars($user['chat_nickname']) ?>
        </div>
      <?php endif; ?>
      <div class="text-muted mb-3"><?= htmlspecialchars(profile_email_handle($user)) ?></div>
      <span class="badge <?= $user['account_status'] === 'active' ? 'bg-success' : 'bg-secondary' ?> align-self-center mb-3">
        <?= ucfirst(htmlspecialchars($user['account_status'])) ?> Account
      </span>
      <div class="border-top pt-3 text-start small">
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Account ID</span>
          <strong class="text-end"><?= htmlspecialchars($accountReference) ?></strong>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Role</span>
          <strong class="text-end"><?= htmlspecialchars(profile_role_label((string)$user['role'], (string)($user['access_level'] ?? 'limited'))) ?></strong>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Assigned To</span>
          <strong class="text-end"><?= htmlspecialchars($assignment) ?></strong>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Last Login</span>
          <strong class="text-end"><?= $user['last_login'] ? date('M d, Y g:i A', strtotime($user['last_login'])) : 'First login' ?></strong>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Created</span>
          <strong class="text-end"><?= date('M d, Y', strtotime($user['created_at'])) ?></strong>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card p-4 h-100">
      <h5 class="mb-3"><i class="bi bi-person-lines-fill text-primary me-1"></i> Account Information</h5>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="detail-box"><span>Full Name</span><strong><?= htmlspecialchars($user['full_name'] ?: 'Not provided') ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Internal Chat Name</span><strong><?= htmlspecialchars($user['chat_nickname'] ?: ($user['full_name'] ?: $user['username'])) ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Email Address</span><strong><?= htmlspecialchars($user['email'] ?: 'Not provided') ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Contact Number</span><strong><?= htmlspecialchars($user['contact_number'] ?: 'Not provided') ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Access Level</span><strong><?= htmlspecialchars(profile_role_label((string)$user['role'], (string)($user['access_level'] ?? 'limited'))) ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Branch / Department</span><strong><?= htmlspecialchars($assignment) ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Username</span><strong><?= htmlspecialchars($user['username']) ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Chat & Notification Email</span><strong><?= htmlspecialchars(profile_email_handle($user)) ?></strong><small class="text-muted d-block mt-1">Email notification copies: <?= (int)($user['email_notifications_enabled'] ?? 1) === 1 ? 'Enabled' : 'Disabled' ?></small></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Password Last Changed</span><strong><?= !empty($user['password_changed_at']) ? date('M d, Y g:i A', strtotime($user['password_changed_at'])) : 'Not recorded' ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Account Recovery</span><strong><?= $user['role'] === 'admin' ? 'Emergency recovery key + recovery email' : 'MIS-reviewed recovery request' ?></strong><small class="text-muted d-block mt-1">Branch and department accounts cannot directly reset passwords by email.</small></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Last Chat Activity</span><strong><?= htmlspecialchars($presenceLabel) ?></strong><small class="text-muted d-block mt-1">Presence is updated while Internal Chat is active.</small></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Profile Completion</span><strong><?= (int)$profileCompletion ?>%</strong><div class="progress mt-2" style="height:6px"><div class="progress-bar" style="width:<?= (int)$profileCompletion ?>%"></div></div></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Account Last Updated</span><strong><?= !empty($user['updated_at']) ? date('M d, Y g:i A', strtotime((string)$user['updated_at'])) : 'Not recorded' ?></strong></div>
        </div>
        <div class="col-md-6">
          <div class="detail-box"><span>Account Age</span><strong><?= (int)$accountAgeDays ?> day<?= $accountAgeDays === 1 ? '' : 's' ?></strong><small class="text-muted d-block mt-1">Created <?= date('M d, Y', strtotime((string)$user['created_at'])) ?>.</small></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mt-1">
  <div class="col-xl-7">
    <div class="card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><h5 class="mb-0"><i class="bi bi-activity text-primary"></i> Recent Account Activity</h5><?php if (auth_can_notifications()): ?><a href="notifications.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-bell"></i> Notifications</a><?php endif; ?></div>
      <?php if (!$recentAccountActivity): ?>
        <div class="empty-state py-4"><i class="bi bi-clock-history"></i><h3>No recent activity</h3><p>Account actions will appear here when activity logging is available.</p></div>
      <?php else: ?>
        <div class="profile-activity-list">
          <?php foreach ($recentAccountActivity as $activity): ?>
            <div class="profile-activity-item"><span class="profile-activity-icon"><i class="bi bi-check2-circle"></i></span><div class="min-w-0"><strong><?= htmlspecialchars(ucwords(str_replace('_',' ',(string)$activity['action']))) ?></strong><div class="text-muted small text-break"><?= htmlspecialchars(trim((string)($activity['details'] ?: $activity['target'] ?: 'Account activity recorded.'))) ?></div></div><time><?= date('M d, g:i A', strtotime((string)$activity['created_at'])) ?></time></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-xl-5">
    <div class="card p-4 h-100">
      <h5 class="mb-3"><i class="bi bi-shield-check text-success"></i> Access &amp; Quick Actions</h5>
      <div class="profile-permission-list">
        <?php foreach ($permissionSummary as $permission): ?><div><i class="bi bi-check-circle-fill text-success"></i><span><?= htmlspecialchars($permission) ?></span></div><?php endforeach; ?>
      </div>
      <?php if ((int)($user['force_password_change'] ?? 0) === 1): ?><div class="alert alert-warning py-2 mt-3 mb-0"><i class="bi bi-exclamation-triangle"></i> A password change is required for this account.</div><?php endif; ?>
      <div class="profile-quick-links mt-3"><a href="edit_profile.php" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Edit Profile</a><a href="change_password.php" class="btn btn-outline-primary"><i class="bi bi-key"></i> Password</a><?php if (auth_can('workspace_tools')): ?><a href="my_work.php" class="btn btn-outline-secondary"><i class="bi bi-person-workspace"></i> My Work</a><?php endif; ?><?php if (auth_can_chat()): ?><a href="chat.php" class="btn btn-outline-secondary"><i class="bi bi-chat-dots"></i> Chat</a><?php endif; ?></div>
    </div>
  </div>
</div>

<style>
.profile-avatar{width:110px;height:110px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#e7f1ff;color:#0d6efd;font-size:2.8rem;overflow:hidden;border:3px solid #fff;box-shadow:0 3px 12px rgba(0,0,0,.15)}
.profile-avatar img{width:100%;height:100%;object-fit:cover}
.detail-box{border:1px solid #e5e7eb;border-radius:.75rem;padding:1rem;height:100%;background:#fafbfc}
.detail-box span{display:block;color:#6c757d;font-size:.78rem;margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.04em}
.detail-box strong{display:block;word-break:break-word}
.profile-activity-list{display:flex;flex-direction:column}.profile-activity-item{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:.75rem;align-items:flex-start;padding:.8rem 0;border-bottom:1px solid #eef2f7}.profile-activity-item:last-child{border-bottom:0}.profile-activity-icon{width:34px;height:34px;border-radius:10px;background:#edf4ff;color:#2563eb;display:grid;place-items:center}.profile-activity-item strong{font-size:.82rem}.profile-activity-item time{font-size:.68rem;color:#8492a6;white-space:nowrap}.profile-permission-list{display:flex;flex-direction:column;gap:.75rem}.profile-permission-list>div{display:flex;align-items:flex-start;gap:.55rem;font-size:.82rem;color:#334155}.profile-quick-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.55rem}@media(max-width:575.98px){.profile-activity-item{grid-template-columns:auto minmax(0,1fr)}.profile-activity-item time{grid-column:2}.profile-quick-links{grid-template-columns:1fr}}
</style>
<script>
document.querySelectorAll('[data-avatar-image]').forEach(function (image) {
  image.addEventListener('error', function () {
    image.classList.add('d-none');
    const fallback = image.parentElement.querySelector('[data-avatar-fallback]');
    if (fallback) fallback.classList.remove('d-none');
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
