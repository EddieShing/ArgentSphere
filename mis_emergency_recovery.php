<?php
/* =====================================================================
   FILE: mis_emergency_recovery.php
   PURPOSE: Offline emergency reset for a locked/forgotten full-access MIS
            administrator using recovery-bound email and one-time key.
===================================================================== */
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/account_security.php';
require_once 'includes/notification_helper.php';

if (isset($_SESSION['id'])) { header('Location: dashboard.php'); exit(); }
$error=''; $success=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim((string)($_POST['username']??''));
    $email=trim((string)($_POST['recovery_email']??''));
    $key=strtoupper(trim((string)($_POST['recovery_key']??'')));
    $password=(string)($_POST['new_password']??'');
    $confirm=(string)($_POST['confirm_password']??'');
    $ip=trim((string)($_SERVER['REMOTE_ADDR']??''));
    if(!csrf_is_valid($_POST['csrf_token']??null)){$error='The request expired. Refresh the page.';}
    elseif($username===''||$email===''||$key===''){$error='Complete all recovery verification fields.';}
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Enter a valid recovery email.';}
    elseif(!account_security_password_is_acceptable($password)){$error='The new password must have at least 8 characters.';}
    elseif($password!==$confirm){$error='The password confirmation does not match.';}
    else {
        $rate=$conn->prepare("SELECT COUNT(*) AS total FROM mis_recovery_attempts WHERE (ip_address=? OR username=?) AND success=0 AND created_at>=(NOW()-INTERVAL 1 HOUR)");
        $rate->bind_param('ss',$ip,$username);$rate->execute();$attempts=(int)($rate->get_result()->fetch_assoc()['total']??0);$rate->close();
        if($attempts>=5){$error='Emergency recovery is temporarily blocked after repeated failed attempts. Contact the system owner.';}
        else {
            $stmt=$conn->prepare("SELECT id,username,full_name,recovery_email,role,account_status FROM users WHERE LOWER(username)=LOWER(?) AND role='admin' LIMIT 1");
            $stmt->bind_param('s',$username);$stmt->execute();$user=$stmt->get_result()->fetch_assoc();$stmt->close();
            $valid=false;$keyId=0;
            if($user && trim((string)$user['recovery_email'])!=='' && hash_equals(strtolower(trim((string)$user['recovery_email'])),strtolower($email))){
                $ks=$conn->prepare("SELECT id,key_hash FROM mis_recovery_keys WHERE user_id=? AND is_active=1 ORDER BY id DESC LIMIT 1");$ks->bind_param('i',$user['id']);$ks->execute();$kr=$ks->get_result()->fetch_assoc();$ks->close();
                if($kr && password_verify($key,(string)$kr['key_hash'])){$valid=true;$keyId=(int)$kr['id'];}
            }
            $attempt=$conn->prepare('INSERT INTO mis_recovery_attempts(username,ip_address,success) VALUES (?,?,?)');$ok=$valid?1:0;$attempt->bind_param('ssi',$username,$ip,$ok);$attempt->execute();$attempt->close();
            if(!$valid){$error='The emergency recovery information is invalid.';}
            else {
                $hash=password_hash($password,PASSWORD_DEFAULT);$uid=(int)$user['id'];
                $conn->begin_transaction();
                try{
                    $up=$conn->prepare("UPDATE users SET password=?,account_status='active',failed_login_attempts=0,last_failed_login_at=NULL,locked_until=NULL,force_password_change=0,auth_version=auth_version+1,password_changed_at=NOW(),password_changed_by=id WHERE id=? AND role='admin'");$up->bind_param('si',$hash,$uid);$up->execute();if($up->affected_rows!==1)throw new RuntimeException('Account update failed.');$up->close();
                    $ku=$conn->prepare('UPDATE mis_recovery_keys SET is_active=0,used_at=NOW(),used_ip=? WHERE id=? AND user_id=?');$ku->bind_param('sii',$ip,$keyId,$uid);$ku->execute();$ku->close();
                    record_account_security_event($conn,$uid,$uid,'mis_emergency_recovery','MIS account recovered using the offline recovery key. The key was consumed and must be rotated after login.');
                    $conn->commit();
                    create_account_notification(
                        $conn,
                        $uid,
                        $uid,
                        'Security notice: the protected MIS account was recovered using the one-time offline key from IP ' . ($ip !== '' ? $ip : '[not recorded]') . '. The key has been consumed. Rotate a replacement key immediately.',
                        'mis_emergency_recovery'
                    );
                    $success=true;
                }catch(Throwable $e){$conn->rollback();$error='Emergency recovery failed. Contact the system owner.';}
            }
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ArgentSphere | SilverWorks — MIS Emergency Recovery</title><link href="assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local" rel="stylesheet">
  <link href="assets/vendor/bootstrap/bootstrap-compat.css?v=33.1" rel="stylesheet"><link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local"><style>body{min-height:100vh;background:#212529}.card{max-width:700px;margin:auto;border:0}</style></head><body><div class="container py-5"><div class="card p-4 p-md-5"><?php if($success):?><div class="text-center"><i class="bi bi-shield-check text-success fs-1"></i><h1 class="h3">MIS Account Recovered</h1><p>The password and lock status were reset. The emergency key has been consumed. Sign in, then rotate a new key in MIS Recovery Security.</p><a href="login.php?reason=emergency_recovered" class="btn btn-primary w-100">Continue to Login</a></div><?php else:?><div class="text-center mb-3"><i class="bi bi-shield-exclamation text-danger fs-1"></i><h1 class="h3">MIS Emergency Recovery</h1><p class="text-muted">For the protected full-access MIS administrator only.</p></div><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><div class="row g-3"><div class="col-md-6"><label class="form-label">MIS Username</label><input name="username" class="form-control" required></div><div class="col-md-6"><label class="form-label">Recovery-Bound Email</label><input type="email" name="recovery_email" class="form-control" required></div><div class="col-12"><label class="form-label">Offline Emergency Recovery Key</label><input name="recovery_key" class="form-control font-monospace" required autocomplete="off"></div><div class="col-md-6"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" minlength="8" required></div><div class="col-md-6"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" minlength="8" required></div></div><div class="alert alert-warning small mt-3">The emergency key is one-time use. After recovery, sign in and immediately rotate a replacement key.</div><button class="btn btn-danger w-100"><i class="bi bi-shield-lock"></i> Recover MIS Account</button><a href="login.php" class="btn btn-link w-100 mt-2">Back to Login</a></form><?php endif;?></div></div></body></html>
