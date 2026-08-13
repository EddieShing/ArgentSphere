<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/chat_helper.php';
require_login();

$query = trim((string)($_GET['q'] ?? ''));
$scope = trim((string)($_GET['scope'] ?? 'all'));
if (!in_array($scope, ['all','branch','department','admin'], true)) $scope = 'all';

$where = ["u.account_status='active'"];
$params = [];
$types = '';
if ($query !== '') {
    $where[] = "CONCAT_WS(' ',u.full_name,u.chat_nickname,u.username,u.email,u.branch,u.department,u.role) LIKE ?";
    $params[] = '%' . $query . '%';
    $types .= 's';
}
if ($scope === 'branch') $where[] = "u.role='staff'";
elseif ($scope === 'department') $where[] = "u.role='department'";
elseif ($scope === 'admin') $where[] = "u.role='admin'";

$sql = "SELECT u.id,u.username,u.full_name,u.chat_nickname,u.profile_picture,u.email,u.contact_number,u.role,u.branch,u.department,u.last_chat_activity_at FROM users u WHERE " . implode(' AND ', $where) . " ORDER BY FIELD(u.role,'admin','department','staff'),COALESCE(NULLIF(u.branch,''),NULLIF(u.department,''),'MIS'),COALESCE(NULLIF(u.full_name,''),u.username) LIMIT 300";
$stmt = $conn->prepare($sql);
if ($stmt && $types !== '') {
    $refs = [$types]; foreach ($params as $k => $v) $refs[] = &$params[$k]; call_user_func_array([$stmt,'bind_param'],$refs);
}
$users = [];
if ($stmt) { $stmt->execute(); $result=$stmt->get_result(); while($row=$result->fetch_assoc()) $users[]=$row; $stmt->close(); }

$pageTitle = 'Team Directory';
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-person-rolodex"></i></div><div><h1 class="page-title">Team Directory</h1><div class="page-subtitle">Find active branch, department, and MIS accounts and open a direct internal chat.</div></div></div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-people"></i> <?= count($users) ?> active accounts</span></div>
</div>
<div class="card p-3 mb-3">
  <form class="row g-2 align-items-end" method="GET">
    <div class="col-md-7"><label class="form-label">Search people or assignments</label><input class="form-control" type="search" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Name, email, branch, department, or username"></div>
    <div class="col-md-3"><label class="form-label">Account type</label><select class="form-select" name="scope"><option value="all">All active accounts</option><option value="branch" <?= $scope==='branch'?'selected':'' ?>>Branch accounts</option><option value="department" <?= $scope==='department'?'selected':'' ?>>Department accounts</option><option value="admin" <?= $scope==='admin'?'selected':'' ?>>MIS administrators</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-search"></i> Search</button></div>
  </form>
</div>
<div class="directory-grid">
<?php foreach ($users as $user): $online=chat_user_is_online($user['last_chat_activity_at']??null); $assignment=chat_account_context($user); $avatar=chat_profile_picture_url($user); ?>
  <article class="directory-card">
    <div class="directory-card-top">
      <div class="directory-avatar-wrap">
        <div class="directory-avatar"><?php if($avatar!==''): ?><img src="<?= htmlspecialchars($avatar,ENT_QUOTES) ?>" alt="Profile" onerror="this.remove();this.nextElementSibling.classList.remove('d-none')"><i class="bi bi-person-fill d-none"></i><?php else: ?><i class="bi bi-person-fill"></i><?php endif; ?></div>
        <span class="directory-presence <?= $online?'online':'' ?>"></span>
      </div>
      <span class="badge bg-light text-dark border"><?= htmlspecialchars(ucfirst((string)$user['role'])) ?></span>
    </div>
    <h2><?= htmlspecialchars(chat_account_label($user)) ?></h2>
    <?php if(chat_account_label($user)!==chat_account_real_name($user)): ?><div class="directory-real-name"><?= htmlspecialchars(chat_account_real_name($user)) ?></div><?php endif; ?>
    <div class="directory-meta"><i class="bi bi-building"></i> <?= htmlspecialchars($assignment) ?></div>
    <div class="directory-meta"><i class="bi bi-envelope"></i> <?= htmlspecialchars((string)($user['email'] ?: 'Email not provided')) ?></div>
    <div class="directory-meta"><i class="bi bi-circle-fill <?= $online?'text-success':'text-secondary' ?>"></i> <?= htmlspecialchars(chat_last_active_label($user['last_chat_activity_at']??null)) ?></div>
    <div class="directory-actions"><?php if((int)$user['id']!==(int)current_user_id()): ?><a class="btn btn-primary btn-sm" href="chat.php?with=<?= (int)$user['id'] ?>"><i class="bi bi-chat-dots"></i> Message</a><?php else: ?><a class="btn btn-outline-primary btn-sm" href="profile.php"><i class="bi bi-person-badge"></i> My Profile</a><?php endif; ?></div>
  </article>
<?php endforeach; ?>
<?php if(!$users): ?><div class="card p-5 text-center text-muted"><i class="bi bi-person-x fs-2"></i><div class="mt-2">No active accounts match the selected filters.</div></div><?php endif; ?>
</div>
<style>
.directory-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,260px),1fr));gap:1rem}.directory-card{background:#fff;border:1px solid #e3eaf3;border-radius:18px;padding:1rem;box-shadow:0 2px 9px rgba(15,23,42,.045);min-width:0}.directory-card-top{display:flex;align-items:flex-start;justify-content:space-between}.directory-avatar-wrap{position:relative}.directory-avatar{width:58px;height:58px;border-radius:16px;background:#e8f0ff;color:#2563eb;display:grid;place-items:center;font-size:1.5rem;overflow:hidden}.directory-avatar img{width:100%;height:100%;object-fit:cover}.directory-presence{position:absolute;right:-3px;bottom:-3px;width:15px;height:15px;border-radius:50%;background:#94a3b8;border:3px solid #fff}.directory-presence.online{background:#22c55e}.directory-card h2{font-size:1rem;margin:.8rem 0 .1rem;overflow-wrap:anywhere}.directory-real-name{font-size:.76rem;color:#64748b;margin-bottom:.55rem}.directory-meta{display:flex;align-items:flex-start;gap:.45rem;color:#64748b;font-size:.76rem;margin:.35rem 0;overflow-wrap:anywhere}.directory-meta i{flex:0 0 auto}.directory-actions{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.8rem;padding-top:.8rem;border-top:1px solid #eef2f7}
</style>
<?php require_once 'includes/footer.php'; ?>
