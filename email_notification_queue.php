<?php
/* =====================================================================
   FILE: email_notification_queue.php
   PURPOSE: MIS visibility and retry controls for optional email copies.
===================================================================== */
require_once 'includes/auth.php';require_once 'db.php';require_once 'includes/csrf.php';require_once 'includes/email_notification_helper.php';require_once 'includes/activity_logger.php';require_admin();
$success='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_is_valid($_POST['csrf_token']??null)){$error='The security token expired.';}else{$action=$_POST['action']??'';$id=(int)($_POST['queue_id']??0);$sent=0;
  if($action==='retry_one'&&$id>0){$sent=argent_attempt_email_queue_item($conn,$id)?1:0;$success=$sent?'Email sent.':'Retry completed but the server still could not send the email.';}
  elseif($action==='retry_pending'){$r=$conn->query("SELECT id FROM email_notification_queue WHERE status IN ('pending','failed') ORDER BY id ASC LIMIT 100");if($r){while($q=$r->fetch_assoc()){if(argent_attempt_email_queue_item($conn,(int)$q['id']))$sent++;}}$success="Retry finished. {$sent} email(s) sent.";}
  else{$error='Invalid queue action.';}
  if($error==='')log_activity($conn,'retry_email_notifications','Email Queue',$success);
 }}
$status=trim((string)($_GET['status']??'all'));$where=in_array($status,['pending','failed','sent'],true)?"WHERE q.status='".$conn->real_escape_string($status)."'":'';
$result=$conn->query("SELECT q.*,u.username,u.full_name FROM email_notification_queue q LEFT JOIN users u ON u.id=q.user_id {$where} ORDER BY q.created_at DESC LIMIT 100");
$pageTitle='Email Notification Queue';require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-envelope-check-fill"></i></div><div><h1 class="page-title">Email Notification Queue</h1><div class="page-subtitle">Monitor optional email copies while in-system notifications remain the authoritative source.</div></div></div>
  <div class="page-hero-actions"><a href="manage_users.php" class="btn btn-outline-secondary"><i class="bi bi-people"></i> Manage Users</a></div>
</div>
<?php if($success):?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<div class="card p-3 mb-3 filter-card"><div class="filter-toolbar"><div><h5><i class="bi bi-funnel text-primary me-1"></i> Queue Status</h5><p>Filter queued email copies and retry pending or failed deliveries.</p></div><form method="post"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><button name="action" value="retry_pending" class="btn btn-warning btn-sm"><i class="bi bi-arrow-repeat"></i> Retry Pending / Failed</button></form></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm <?=$status==='all'?'btn-dark':'btn-outline-dark'?>" href="?status=all">All</a><?php foreach(['pending','failed','sent'] as $s):?><a class="btn btn-sm <?=$status===$s?'btn-primary':'btn-outline-primary'?>" href="?status=<?=$s?>"><?=ucfirst($s)?></a><?php endforeach;?></div></div>
<div class="card results-card"><div class="results-card-header"><div><h5>Email Queue Records</h5><p>Latest 100 queue items with delivery status, attempts, and errors.</p></div><span class="pill-soft"><i class="bi bi-server"></i> SMTP / sendmail dependent</span></div><div class="table-responsive p-3 pt-0"><table class="table table-sm align-middle mb-0"><thead><tr><th>Date</th><th>Account</th><th>Email</th><th>Subject</th><th>Status</th><th>Attempts</th><th>Error</th><th></th></tr></thead><tbody><?php if(!$result||$result->num_rows===0):?><tr><td colspan="8"><div class="empty-state"><div class="empty-state-icon"><i class="bi bi-envelope-slash"></i></div><strong>No email queue records</strong><div class="small mt-1">Queued notification copies will appear here.</div></div></td></tr><?php else:while($q=$result->fetch_assoc()):?><tr><td class="text-nowrap"><?=date('M d, Y g:i A',strtotime($q['created_at']))?></td><td><?=htmlspecialchars($q['full_name']?:$q['username']?:'Deleted account')?></td><td><?=htmlspecialchars($q['email'])?></td><td><?=htmlspecialchars($q['subject'])?></td><td><span class="badge <?=$q['status']==='sent'?'bg-success':($q['status']==='failed'?'bg-danger':'bg-warning text-dark')?>"><?=htmlspecialchars(ucfirst($q['status']))?></span></td><td><?= (int)$q['attempts']?></td><td class="small" style="max-width:300px"><?=htmlspecialchars($q['last_error']?:'—')?></td><td><?php if($q['status']!=='sent'):?><form method="post"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><input type="hidden" name="queue_id" value="<?=(int)$q['id']?>"><button name="action" value="retry_one" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-repeat"></i> Retry</button></form><?php endif;?></td></tr><?php endwhile;endif;?></tbody></table></div></div>
<?php require_once 'includes/footer.php';?>
