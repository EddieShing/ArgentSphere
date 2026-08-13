<?php
/* =====================================================================
   FILE: mis_recovery_settings.php
   PURPOSE: Bind MIS recovery email and rotate the offline emergency key.
===================================================================== */
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/account_security.php';
require_once 'includes/notification_helper.php';
require_once 'includes/activity_logger.php';
require_admin();

$success = '';
$error = '';
$generatedKey = '';
$userId = (int)current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = (string)($_POST['current_password'] ?? '');
    $recoveryEmail = trim((string)($_POST['recovery_email'] ?? ''));
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'The security token expired. Refresh the page.';
    } elseif (!filter_var($recoveryEmail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid recovery email address.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM users WHERE id = ? AND role = \'admin\' LIMIT 1');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row || !password_verify($currentPassword, (string)$row['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $conn->begin_transaction();
            try {
                $update = $conn->prepare('UPDATE users SET recovery_email = ?, recovery_email_bound_at = NOW() WHERE id = ?');
                $update->bind_param('si', $recoveryEmail, $userId);
                $update->execute();
                $update->close();
                $revoke = $conn->prepare('UPDATE mis_recovery_keys SET is_active = 0, revoked_at = NOW() WHERE user_id = ? AND is_active = 1');
                $revoke->bind_param('i', $userId);
                $revoke->execute();
                $revoke->close();
                $raw = strtoupper(bin2hex(random_bytes(16)));
                $generatedKey = implode('-', str_split($raw, 4));
                $hash = password_hash($generatedKey, PASSWORD_DEFAULT);
                $hint = substr($generatedKey, -9);
                $insert = $conn->prepare('INSERT INTO mis_recovery_keys (user_id,key_hash,key_hint,is_active,created_by) VALUES (?,?,?,1,?)');
                $insert->bind_param('issi', $userId, $hash, $hint, $userId);
                if (!$insert->execute()) { throw new RuntimeException($insert->error); }
                $insert->close();
                record_account_security_event($conn,$userId,$userId,'mis_recovery_key_generated','Recovery email bound and emergency key rotated.');
                log_activity($conn,'mis_recovery_key_generated',current_username(),'Rotated the MIS emergency recovery key and recovery email binding.');
                $conn->commit();
                notify_mis_admins_of_account_event(
                    $conn,
                    $userId,
                    'Security notice: ' . current_full_name() . ' (@' . current_username() . ') rotated the protected MIS emergency recovery key and recovery-email binding. The key value is never included in notifications.',
                    'mis_recovery_key_rotated',
                    $userId
                );
                $success = 'Recovery security was updated. Save the new emergency key now.';
            } catch (Throwable $e) {
                $conn->rollback();
                $generatedKey = '';
                $error = 'Could not update recovery security: '.$e->getMessage();
            }
        }
    }
}
$stmt = $conn->prepare('SELECT username, email, recovery_email, recovery_email_bound_at FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i',$userId); $stmt->execute(); $settings=$stmt->get_result()->fetch_assoc(); $stmt->close();
$keyStmt=$conn->prepare('SELECT key_hint,created_at FROM mis_recovery_keys WHERE user_id=? AND is_active=1 ORDER BY id DESC LIMIT 1');
$keyStmt->bind_param('i',$userId);$keyStmt->execute();$activeKey=$keyStmt->get_result()->fetch_assoc();$keyStmt->close();
$pageTitle='MIS Recovery Security'; require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-shield-lock-fill"></i></div><div><h1 class="page-title">MIS Recovery Security</h1><div class="page-subtitle">Manage offline emergency recovery for the protected full-access MIS administrator account.</div></div></div>
  <div class="page-hero-actions"><a href="manage_users.php" class="btn btn-outline-secondary"><i class="bi bi-people"></i> Manage Users</a></div>
</div>
<div class="row justify-content-center"><div class="col-xl-9">
<?php if($success):?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<?php if($generatedKey!==''):?><div class="alert alert-warning security-policy-card"><h5><i class="bi bi-key-fill me-1"></i> Save This Emergency Recovery Key Now</h5><p class="small">It is displayed only on this page load. Store it offline with authorized company records. Never place it in Chat or email.</p><div class="bg-dark text-white p-3 rounded-4 fw-bold fs-5 text-break user-select-all"><?=htmlspecialchars($generatedKey)?></div></div><?php endif;?>
<div class="row g-4">
  <div class="col-lg-5"><div class="card p-4 h-100 form-aside-card"><div class="form-section-title"><span class="section-icon"><i class="bi bi-link-45deg"></i></span> Current Recovery Binding</div><dl class="row mb-0"><dt class="col-sm-5">MIS Username</dt><dd class="col-sm-7"><?=htmlspecialchars($settings['username'])?></dd><dt class="col-sm-5">Recovery Email</dt><dd class="col-sm-7"><?=htmlspecialchars($settings['recovery_email']?:'Not bound')?></dd><dt class="col-sm-5">Bound At</dt><dd class="col-sm-7"><?=$settings['recovery_email_bound_at']?date('M d, Y g:i A',strtotime($settings['recovery_email_bound_at'])):'—'?></dd><dt class="col-sm-5">Active Key Hint</dt><dd class="col-sm-7"><?=htmlspecialchars($activeKey['key_hint']??'No active key')?></dd></dl><div class="security-note mt-3"><i class="bi bi-shield-check"></i> The emergency key is one-time use and separate from normal branch or department recovery requests.</div></div></div>
  <div class="col-lg-7"><div class="card p-4"><div class="form-section-title"><span class="section-icon"><i class="bi bi-arrow-repeat"></i></span> Bind Email & Rotate Emergency Key</div><p class="text-muted small">Rotating immediately revokes the previous emergency key and creates a new offline recovery credential.</p><form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><div class="mb-3"><label class="form-label">Recovery Email</label><input type="email" name="recovery_email" class="form-control" required value="<?=htmlspecialchars($settings['recovery_email']?:$settings['email'])?>"></div><div class="mb-3"><label class="form-label">Current MIS Password</label><input type="password" name="current_password" class="form-control" required autocomplete="current-password"></div><div class="alert alert-danger small"><i class="bi bi-exclamation-triangle"></i> Save the new key immediately. The old key stops working after rotation.</div><button class="btn btn-danger px-4" onclick="return confirm('Rotate the MIS emergency recovery key? The current key will stop working.');"><i class="bi bi-arrow-repeat"></i> Save & Rotate Key</button></form></div></div>
</div>
</div></div>
<?php require_once 'includes/footer.php'; ?>
