<?php
/* =====================================================================
   FILE: archive_ticket.php
   PURPOSE: Immediate skip/hide with mandatory Admin review.

   SECURITY RULES:
     - Only a full-access sending branch may skip a pending ticket.
     - The ticket is immediately removed from active queues and Recent Tickets.
     - Full-access MIS/Admin reviewers are notified and retain the full record.
     - Approval confirms the archive. Rejection restores the ticket to Pending.
     - No ticket, attachment, comment, or activity record is deleted.
===================================================================== */
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/activity_logger.php';
require_once 'includes/notification_helper.php';
require_once 'includes/ticket_workflow.php';
require_once 'includes/csrf.php';
require_once 'includes/sla_helper.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit(); }
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'The security token expired. Refresh the ticket and try again.';
    header('Location: dashboard.php');
    exit();
}
$id=(int)($_POST['id']??0);$action=trim((string)($_POST['action']??''));$reason=trim((string)($_POST['archive_reason']??''));$reviewRemarks=trim((string)($_POST['review_remarks']??''));
$stmt=$conn->prepare('SELECT * FROM tickets WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();$ticket=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$ticket){die('Ticket not found.');}if(!user_can_view_ticket($ticket)){die('Access denied: you cannot manage this ticket.');}
$currentUserId=(int)current_user_id();$currentName=trim((string)current_full_name())?:current_username();
$conn->begin_transaction();
try{
 if($action==='archive')$action='request_archive';
 if($action==='request_archive'){
  if(!can_branch_request_archive($ticket))throw new RuntimeException('Only a full-access sending branch can archive a pending ticket that is not already under review.');
  if($reason===''||strlen($reason)>255)throw new RuntimeException('Enter a clear archive reason of up to 255 characters.');
  $up=$conn->prepare("UPDATE tickets SET is_archived=1,is_skipped=1,skipped_by=?,skipped_at=NOW(),archived_by=?,archived_at=NOW(),archive_reason=?,archive_request_status='pending',archive_requested_by=?,archive_requested_at=NOW(),archive_request_reason=?,archive_reviewed_by=NULL,archive_reviewed_at=NULL,archive_review_remarks=NULL,updated_at=NOW() WHERE id=? AND status='pending' AND is_archived=0 AND COALESCE(is_skipped,0)=0 AND COALESCE(archive_request_status,'none')<>'pending'");
  $up->bind_param('iisisi',$currentUserId,$currentUserId,$reason,$currentUserId,$reason,$id);$up->execute();if($up->affected_rows!==1)throw new RuntimeException('The ticket was dispatched, archived, or changed by another user.');$up->close();
  sla_cancel_ticket($conn, 'delivery', $id, 'Ticket immediately archived and hidden pending Admin review.');
  log_activity($conn,'request_ticket_archive',$ticket['ticket_no'],'Ticket immediately skipped and hidden by branch pending Admin review. Reason: '.$reason);
  notify_archive_reviewers($conn,$id,$ticket['ticket_no'].' was immediately skipped/hidden by '.$ticket['sender_branch'].' through '.$currentName.'. Review and approval are required. Reason: '.$reason);
  $conn->commit();$_SESSION['ticket_success']='Ticket archived and hidden from active queues. It is now under Admin review and remains permanently recorded.';header('Location: view_tickets.php?visibility=archived');exit();
 }
 if($action==='cancel_request'){
  throw new RuntimeException('A submitted archive cannot be cancelled by the branch. Admin must approve it or reject and restore the ticket.');
 }
 if($action==='approve_archive'){
  if(!can_review_archive_request($ticket))throw new RuntimeException('This archive request is not available for full-access Admin approval.');
  if(strlen($reviewRemarks)>255)throw new RuntimeException('Admin remarks must not exceed 255 characters.');
  $up=$conn->prepare("UPDATE tickets SET is_archived=1,is_skipped=1,archive_request_status='approved',archive_reviewed_by=?,archive_reviewed_at=NOW(),archive_review_remarks=?,updated_at=NOW() WHERE id=? AND status='pending' AND archive_request_status='pending' AND (is_archived=1 OR COALESCE(is_skipped,0)=1)");$up->bind_param('isi',$currentUserId,$reviewRemarks,$id);$up->execute();if($up->affected_rows!==1)throw new RuntimeException('The request was already reviewed or changed.');$up->close();
  sla_cancel_ticket($conn, 'delivery', $id, 'Admin approved the archived delivery ticket.');
  log_activity($conn,'approve_ticket_archive',$ticket['ticket_no'],'Admin confirmed the already hidden skipped ticket. Branch reason: '.($ticket['archive_request_reason']??'').($reviewRemarks!==''?' | Remarks: '.$reviewRemarks:''));
  notify_branch_users($conn,$ticket['sender_branch'],$id,$ticket['ticket_no'].' archive was approved by Admin. It remains under Archived Only and is excluded from active ticket reports.');
  $conn->commit();$_SESSION['ticket_success']='Archive confirmed. The skipped ticket remains hidden from active queues and reports.';header('Location: archive_requests.php?reviewed=approved');exit();
 }
 if($action==='reject_archive'){
  if(!can_review_archive_request($ticket))throw new RuntimeException('This archive request is not available for full-access Admin rejection.');
  if($reviewRemarks===''||strlen($reviewRemarks)>255)throw new RuntimeException('Enter the rejection reason, up to 255 characters.');
  $up=$conn->prepare("UPDATE tickets SET is_archived=0,is_skipped=0,archive_request_status='rejected',archive_reviewed_by=?,archive_reviewed_at=NOW(),archive_review_remarks=?,updated_at=NOW() WHERE id=? AND status='pending' AND archive_request_status='pending' AND (is_archived=1 OR COALESCE(is_skipped,0)=1)");$up->bind_param('isi',$currentUserId,$reviewRemarks,$id);$up->execute();if($up->affected_rows!==1)throw new RuntimeException('The request was already reviewed or changed.');$up->close();
  sla_restart_ticket($conn, 'delivery', $id, 'Archive request rejected; SLA restarted from restoration time.');
  log_activity($conn,'reject_ticket_archive',$ticket['ticket_no'],'Admin rejected the archive and restored the ticket to active Pending status. Reason: '.$reviewRemarks);
  notify_branch_users($conn,$ticket['sender_branch'],$id,$ticket['ticket_no'].' archive was rejected by Admin and restored to active Pending status. Reason: '.$reviewRemarks);
  $conn->commit();$_SESSION['ticket_success']='Archive rejected. The ticket was restored and may be corrected or dispatched.';header('Location: archive_requests.php?reviewed=rejected');exit();
 }
 if($action==='restore'){
  if(!can_restore_archived_ticket($ticket))throw new RuntimeException('Only a full-access Admin reviewer can restore this archived pending ticket.');
  if(strlen($reviewRemarks)>255)throw new RuntimeException('Restore remarks must not exceed 255 characters.');
  $up=$conn->prepare("UPDATE tickets SET is_archived=0,is_skipped=0,archive_request_status='restored',archive_reviewed_by=?,archive_reviewed_at=NOW(),archive_review_remarks=?,updated_at=NOW() WHERE id=? AND status='pending' AND (is_archived=1 OR COALESCE(is_skipped,0)=1 OR archive_request_status='approved')");$up->bind_param('isi',$currentUserId,$reviewRemarks,$id);$up->execute();if($up->affected_rows!==1)throw new RuntimeException('The ticket is no longer archived or was changed.');$up->close();
  sla_restart_ticket($conn, 'delivery', $id, 'Archived delivery restored; SLA restarted from restoration time.');
  log_activity($conn,'restore_ticket',$ticket['ticket_no'],'Archived ticket restored by Admin.'.($reviewRemarks!==''?' Remarks: '.$reviewRemarks:''));
  notify_branch_users($conn,$ticket['sender_branch'],$id,$ticket['ticket_no'].' was restored by Admin and is active again.');
  $conn->commit();$_SESSION['ticket_success']='Skipped ticket restored. The branch may edit it or mark it in transit.';header('Location: ticket_details.php?id='.$id);exit();
 }
 throw new RuntimeException('Invalid archive action.');
}catch(Throwable $e){$conn->rollback();$_SESSION['ticket_error']=$e->getMessage();header('Location: ticket_details.php?id='.$id.'&error=1');exit();}
?>
