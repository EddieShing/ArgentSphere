<?php
declare(strict_types=1);
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/productivity_suite.php';
require_once 'includes/activity_logger.php';
require_login();
if (!auth_can('request_create') && !auth_can('service_create')) { header('Location: home.php?error=access_denied'); exit; }
$pageTitle='Recurring Tickets';
$ready=productivity_suite_ready($conn) && work_ticket_module_ready($conn);
$error='';
$form=[
 'schedule_name'=>trim((string)($_POST['schedule_name']??'')),
 'module_type'=>work_ticket_normalize_module((string)($_POST['module_type']??'request')),
 'target_department'=>trim((string)($_POST['target_department']??'')),
 'category'=>trim((string)($_POST['category']??'')),
 'subject'=>trim((string)($_POST['subject']??'')),
 'description'=>trim((string)($_POST['description']??'')),
 'priority'=>strtolower(trim((string)($_POST['priority']??'normal'))),
 'location_details'=>trim((string)($_POST['location_details']??'')),
 'preferred_lead_days'=>(int)($_POST['preferred_lead_days']??0),
 'cadence'=>strtolower(trim((string)($_POST['cadence']??'monthly'))),
 'interval_count'=>(int)($_POST['interval_count']??1),
 'next_run_at'=>trim((string)($_POST['next_run_at']??'')),
 'end_at'=>trim((string)($_POST['end_at']??'')),
];
$requestCategories=ticket_option_values($conn,'request_category',true);
$serviceCategories=ticket_option_values($conn,'service_category',true);
$categories=$form['module_type']==='service'?$serviceCategories:$requestCategories;
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_schedule'])) {
 if (!$ready) $error='Run the v32 productivity migration first.';
 elseif (!csrf_is_valid($_POST['csrf_token']??null)) $error='Your security token expired.';
 elseif (!auth_can($form['module_type'].'_create')) $error='Your access level cannot create this ticket type.';
 elseif ($form['schedule_name']==='' || $form['subject']==='' || $form['description']==='') $error='Schedule name, subject, and description are required.';
 elseif (strlen($form['schedule_name']) > 150) $error='Schedule name must be 150 characters or fewer.';
 elseif (strlen($form['subject']) > 255) $error='Subject must be 255 characters or fewer.';
 elseif (strlen($form['description']) > 10000) $error='Description must be 10,000 characters or fewer.';
 elseif (strlen($form['location_details']) > 255) $error='Service location must be 255 characters or fewer.';
 elseif (!in_array($form['target_department'],get_department_list(),true)) $error='Select a valid target department.';
 elseif (!in_array($form['category'],$categories,true)) $error='Select a valid active category.';
 elseif (!array_key_exists($form['cadence'],productivity_schedule_cadences())) $error='Select a valid cadence.';
 elseif (!in_array($form['priority'],['low','normal','high','urgent'],true)) $error='Select a valid priority.';
 elseif ($form['module_type']==='service' && $form['location_details']==='') $error='Service location is required.';
 else {
   try {
     $next=new DateTimeImmutable($form['next_run_at']!==''?$form['next_run_at']:'now');
     if ($next->getTimestamp()<time()-60) throw new RuntimeException('The first run must be now or in the future.');
     $end=null;
     if ($form['end_at']!=='') {
       $end=new DateTimeImmutable($form['end_at']);
       if ($end<=$next) throw new RuntimeException('End date must be after the first run.');
     }
     $scope=work_ticket_source_scope();
     $template=[
       'source_role'=>$scope['role'],'source_branch'=>$scope['branch'],'source_department'=>$scope['department'],
       'target_department'=>$form['target_department'],'category'=>$form['category'],'subject'=>$form['subject'],
       'description'=>$form['description'],'priority'=>$form['priority'],'location_details'=>$form['location_details'],
       'preferred_lead_days'=>max(0,min(365,$form['preferred_lead_days']))
     ];
     $json=json_encode($template,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
     $name=substr($form['schedule_name'],0,150); $module=$form['module_type']; $owner=(int)current_user_id();
     $ownerName=trim((string)current_full_name())?: (string)current_username();
     $cadence=$form['cadence']; $interval=max(1,min(12,$form['interval_count']));
     $nextText=$next->format('Y-m-d H:i:s'); $endText=$end?$end->format('Y-m-d H:i:s'):null;
     $stmt=$conn->prepare('INSERT INTO recurring_ticket_schedules (schedule_name,module_type,created_by_user_id,created_by_name,cadence,interval_count,next_run_at,end_at,template_json) VALUES (?,?,?,?,?,?,?,?,?)');
     $stmt->bind_param('ssississs',$name,$module,$owner,$ownerName,$cadence,$interval,$nextText,$endText,$json);
     $stmt->execute(); $scheduleId=(int)$stmt->insert_id; $stmt->close();
     log_activity($conn,'recurring_schedule_created','Schedule #'.$scheduleId,$name.' — '.$cadence);
     $_SESSION['ticket_success']='Recurring ticket schedule created.';
     header('Location: recurring_tickets.php'); exit;
   } catch (Throwable $e) {
     error_log('[ArgentSphere recurring schedule create] ' . $e->getMessage());
     $error = $e instanceof RuntimeException ? $e->getMessage() : 'The recurring schedule could not be saved. Review the private error log.';
   }
 }
}
$success=$_SESSION['ticket_success']??''; $sessionError=$_SESSION['ticket_error']??''; unset($_SESSION['ticket_success'],$_SESSION['ticket_error']);
$schedules=[];
if ($ready) {
 if (is_admin() || auth_has_global_scope()) $stmt=$conn->prepare('SELECT s.*, wt.ticket_no AS last_ticket_no FROM recurring_ticket_schedules s LEFT JOIN work_tickets wt ON wt.id=s.last_ticket_id ORDER BY s.is_active DESC,s.next_run_at ASC');
 else { $stmt=$conn->prepare('SELECT s.*, wt.ticket_no AS last_ticket_no FROM recurring_ticket_schedules s LEFT JOIN work_tickets wt ON wt.id=s.last_ticket_id WHERE s.created_by_user_id=? ORDER BY s.is_active DESC,s.next_run_at ASC'); $owner=(int)current_user_id(); $stmt->bind_param('i',$owner); }
 if ($stmt) { $stmt->execute(); $r=$stmt->get_result(); while($row=$r->fetch_assoc())$schedules[]=$row; $stmt->close(); }
}
require_once 'includes/header.php';
?>
<div class="page-hero"><div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-arrow-repeat"></i></div><div><h1 class="page-title">Recurring Tickets</h1><div class="page-subtitle">Automatically create Request or Service tickets on a controlled schedule.</div></div></div><?php if(is_admin()&&$ready): ?><form method="post" action="recurring_ticket_runner.php"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><button class="btn btn-outline-primary"><i class="bi bi-play-circle"></i> Run Due Schedules</button></form><?php endif; ?></div>
<?php if($success):?><div class="alert alert-success"><i class="bi bi-check-circle"></i> <?=htmlspecialchars($success)?></div><?php endif;?>
<?php if($error||$sessionError):?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?=htmlspecialchars($error?:$sessionError)?></div><?php endif;?>
<?php if(!$ready):?><div class="alert alert-warning">Recurring ticket database components are not ready. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.</div><?php else:?>
<div class="row g-3">
 <div class="col-xl-5"><div class="card"><div class="card-body p-4"><h2 class="h5 fw-bold mb-1">Create Schedule</h2><p class="text-muted small">The schedule keeps the requester and source scope of the account creating it.</p>
 <form method="post"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><input type="hidden" name="create_schedule" value="1">
 <div class="mb-3"><label class="form-label">Schedule Name</label><input class="form-control" name="schedule_name" maxlength="150" required value="<?=htmlspecialchars($form['schedule_name'])?>" placeholder="Example: Monthly inventory request"></div>
 <div class="row g-2"><div class="col-md-6"><label class="form-label">Ticket Type</label><select class="form-select" name="module_type" id="recurringModule"><?php foreach(['request'=>'Request','service'=>'Service'] as $v=>$l): if(auth_can($v.'_create')):?><option value="<?=$v?>" <?=$form['module_type']===$v?'selected':''?>><?=$l?></option><?php endif; endforeach;?></select></div><div class="col-md-6"><label class="form-label">Priority</label><select class="form-select" name="priority"><?php foreach(['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $v=>$l):?><option value="<?=$v?>" <?=$form['priority']===$v?'selected':''?>><?=$l?></option><?php endforeach;?></select></div></div>
 <div class="row g-2 mt-1"><div class="col-md-6"><label class="form-label">Target Department</label><select class="form-select" name="target_department" required><option value="">Select department</option><?php foreach(get_department_list() as $d):?><option value="<?=htmlspecialchars($d)?>" <?=$form['target_department']===$d?'selected':''?>><?=htmlspecialchars($d)?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category" id="recurringCategory" required><option value="">Select category</option><?php foreach($categories as $c):?><option value="<?=htmlspecialchars($c)?>" <?=$form['category']===$c?'selected':''?>><?=htmlspecialchars($c)?></option><?php endforeach;?></select></div></div>
 <div class="mt-3"><label class="form-label">Subject</label><input class="form-control" name="subject" maxlength="255" required value="<?=htmlspecialchars($form['subject'])?>"></div>
 <div class="mt-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" maxlength="10000" required><?=htmlspecialchars($form['description'])?></textarea></div>
 <div class="mt-3"><label class="form-label">Service Location <span class="text-muted small">(required for Service)</span></label><input class="form-control" name="location_details" maxlength="255" value="<?=htmlspecialchars($form['location_details'])?>"></div>
 <div class="row g-2 mt-1"><div class="col-md-6"><label class="form-label">Cadence</label><select class="form-select" name="cadence"><?php foreach(productivity_schedule_cadences() as $v=>$l):?><option value="<?=$v?>" <?=$form['cadence']===$v?'selected':''?>><?=$l?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Every</label><div class="input-group"><input type="number" min="1" max="12" class="form-control" name="interval_count" value="<?=max(1,$form['interval_count'])?>"><span class="input-group-text">cycle(s)</span></div></div></div>
 <div class="row g-2 mt-1"><div class="col-md-6"><label class="form-label">First Run</label><input type="datetime-local" class="form-control" name="next_run_at" required value="<?=htmlspecialchars($form['next_run_at']?:date('Y-m-d\TH:i',strtotime('+1 day')))?>"></div><div class="col-md-6"><label class="form-label">End At <span class="text-muted">optional</span></label><input type="datetime-local" class="form-control" name="end_at" value="<?=htmlspecialchars($form['end_at'])?>"></div></div>
 <div class="mt-3"><label class="form-label">Needed/Preferred Date Lead</label><div class="input-group"><input type="number" min="0" max="365" class="form-control" name="preferred_lead_days" value="<?=max(0,$form['preferred_lead_days'])?>"><span class="input-group-text">days after creation</span></div></div>
 <button class="btn btn-primary w-100 mt-3"><i class="bi bi-calendar2-plus"></i> Create Recurring Schedule</button></form></div></div></div>
 <div class="col-xl-7"><div class="card"><div class="card-body p-4"><div class="d-flex justify-content-between align-items-center"><div><h2 class="h5 fw-bold mb-1">Schedules</h2><p class="text-muted small mb-0">Use a GoDaddy cron job for unattended generation.</p></div><span class="badge bg-light text-dark border"><?=count($schedules)?> schedule(s)</span></div><hr>
 <?php if(!$schedules):?><div class="empty-state"><i class="bi bi-calendar2-x"></i><strong>No recurring schedules yet.</strong></div><?php else:?><div class="vstack gap-3"><?php foreach($schedules as $s): $template=json_decode((string)$s['template_json'],true)?:[];?><div class="border rounded-3 p-3"><div class="d-flex flex-wrap justify-content-between gap-2"><div><div class="d-flex gap-2 align-items-center"><strong><?=htmlspecialchars($s['schedule_name'])?></strong><span class="badge <?=$s['is_active']?'bg-success-subtle text-success-emphasis':'bg-secondary-subtle text-secondary-emphasis'?> border"><?=$s['is_active']?'Active':'Paused'?></span></div><div class="small text-muted mt-1"><?=htmlspecialchars(work_ticket_module_label($s['module_type']))?> · <?=htmlspecialchars(ucfirst($s['cadence']))?> every <?=(int)$s['interval_count']?> cycle(s) · Owner: <?=htmlspecialchars($s['created_by_name'])?></div></div><div class="d-flex gap-1"><form method="post" action="recurring_ticket_action.php"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><input type="hidden" name="id" value="<?=(int)$s['id']?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm btn-outline-primary"><i class="bi <?=$s['is_active']?'bi-pause':'bi-play'?>"></i></button></form><form method="post" action="recurring_ticket_action.php" onsubmit="return confirm('Delete this unused schedule? Schedules with generated-ticket history will be paused instead to preserve the audit trail.');"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token(),ENT_QUOTES)?>"><input type="hidden" name="id" value="<?=(int)$s['id']?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></div><div class="row g-2 small mt-2"><div class="col-md-6"><span class="text-muted">Template</span><div><?=htmlspecialchars((string)($template['subject']??''))?></div><div class="text-muted"><?=htmlspecialchars((string)($template['target_department']??''))?> · <?=htmlspecialchars((string)($template['category']??''))?></div></div><div class="col-md-6"><span class="text-muted">Next Run</span><div><?=date('M d, Y g:i A',strtotime($s['next_run_at']))?></div><?php if($s['last_ticket_id']):?><a class="small" href="work_ticket_details.php?id=<?=(int)$s['last_ticket_id']?>">Last generated: <?=htmlspecialchars($s['last_ticket_no']?:'#'.$s['last_ticket_id'])?></a><?php endif;?></div></div></div><?php endforeach;?></div><?php endif;?>
 <div class="alert alert-info small mt-3 mb-0"><strong>GoDaddy Cron:</strong> run <code>php -q /home/CPANEL_USER/public_html/recurring_ticket_runner.php</code> every 15 minutes. The runner creates only schedules that are due.</div>
 </div></div></div>
</div>
<?php endif;?>
<script>
(function(){
 const moduleSelect=document.getElementById('recurringModule');
 const categorySelect=document.getElementById('recurringCategory');
 if(!moduleSelect||!categorySelect)return;
 const options={request:<?= json_encode(array_values($requestCategories), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>,service:<?= json_encode(array_values($serviceCategories), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>};
 moduleSelect.addEventListener('change',function(){
   const selected=categorySelect.value;
   categorySelect.innerHTML='<option value="">Select category</option>';
   (options[moduleSelect.value]||[]).forEach(function(label){const option=document.createElement('option');option.value=label;option.textContent=label;if(label===selected)option.selected=true;categorySelect.appendChild(option);});
 });
})();
</script>
<?php require_once 'includes/footer.php';?>
