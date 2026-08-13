<?php
declare(strict_types=1);
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/productivity_suite.php';
require_once 'includes/export_helper.php';
require_login();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !csrf_is_valid($_POST['csrf_token']??null)) { http_response_code(419); exit('Invalid security token.'); }
$context=strtolower(trim((string)($_POST['context']??''))); $format=strtolower(trim((string)($_POST['format']??'excel'))); $ids=productivity_normalize_ids((array)($_POST['ticket_ids']??[]),250);
if (!$ids || !in_array($format,['excel','pdf'],true)) { http_response_code(422); exit('Select at least one ticket and a valid format.'); }
$headers=[];$rows=[];$title='ArgentSphere Ticket Export';
if ($context==='delivery') {
 $headers=['Ticket No.','Direction','From','Destination','Item','Qty','Priority','Status','Assigned To','Created','Completed']; $title='ArgentSphere Delivery Tickets';
 foreach($ids as $id){$st=$conn->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1');$st->bind_param('i',$id);$st->execute();$t=$st->get_result()->fetch_assoc();$st->close();if(!$t||!user_can_view_ticket($t))continue;$rows[]=[
  $t['ticket_no'],ticket_direction_label((string)$t['direction']),ticket_sender_label($t),ticket_final_destination_label($t),$t['item_description'],(int)$t['quantity'],ucfirst((string)$t['priority']),ticket_status_label((string)$t['status'],$t),$t['assigned_to_name']??'',$t['created_at'],$t['received_at']??''
 ];}
} elseif(in_array($context,['request','service','work'],true)) {
 $headers=['Ticket No.','Module','2LOG Department / Service','Concern / Category','Subject','Requester','Responsible Department','Priority','Status','Assigned To','Created','Completed']; $title='ArgentSphere Request & Service Tickets';
 foreach($ids as $id){$t=work_ticket_find($conn,$id);if(!$t)continue;if($context!=='work'&&work_ticket_normalize_module((string)$t['module_type'])!==$context)continue;$rows[]=[
  $t['ticket_no'],work_ticket_module_label((string)$t['module_type']),work_ticket_request_service($t),$t['category'],$t['subject'],$t['created_by_name'],$t['target_department'],work_ticket_priority_label((string)$t['priority']),work_ticket_status_label(work_ticket_effective_status($t)),$t['assigned_to_name'],$t['created_at'],$t['completed_at']??''
 ];}
} else { http_response_code(422); exit('Invalid export context.'); }
if($format==='pdf') export_simple_pdf('argentsphere_selected_tickets_'.date('Ymd_His'),$title,$headers,$rows);
export_excel_html('argentsphere_selected_tickets_'.date('Ymd_His'),$title,$headers,$rows);
