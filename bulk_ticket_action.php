<?php
declare(strict_types=1);
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/csrf.php';
require_once 'includes/productivity_suite.php';
require_once 'includes/activity_logger.php';
require_once 'includes/sla_helper.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid($_POST['csrf_token'] ?? null)) { $_SESSION['ticket_error']='Invalid or expired security token.'; header('Location: home.php'); exit; }
$context=strtolower(trim((string)($_POST['context']??'')));
$action=strtolower(trim((string)($_POST['bulk_action']??'')));
$ids=productivity_normalize_ids((array)($_POST['ticket_ids']??[]),100);
$back=trim((string)($_POST['return_to']??''));
if (!preg_match('/^[A-Za-z0-9_?&=.%+-]+\.php(?:\?.*)?$/',$back)) $back=$context==='delivery'?'view_tickets.php':($context==='service'?'service_tickets.php':'request_tickets.php');
if (!$ids) { $_SESSION['ticket_error']='Select at least one ticket.'; header('Location: '.$back); exit; }
if (!auth_can_modify_tickets()) { $_SESSION['ticket_error']='Your account cannot modify tickets.'; header('Location: '.$back); exit; }
$updated=0; $skipped=0; $details=[];

if ($context==='delivery') {
    foreach ($ids as $id) {
        $stmt=$conn->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $ticket=$stmt->get_result()->fetch_assoc(); $stmt->close();
        if (!$ticket || !user_can_view_ticket($ticket)) { $skipped++; continue; }
        if ($action==='priority') {
            $priority=strtolower(trim((string)($_POST['priority']??'')));
            if (!in_array($priority,['low','normal','high','urgent'],true)) { $skipped++; continue; }
            $up=$conn->prepare('UPDATE tickets SET priority=?,updated_at=NOW() WHERE id=?'); $up->bind_param('si',$priority,$id); $up->execute(); $updated+=$up->affected_rows>0?1:0; $up->close();
        } elseif ($action==='assign' && productivity_column_exists($conn,'tickets','assigned_to_user_id')) {
            if (!is_admin() && !auth_has_global_scope()) { $skipped++; continue; }
            $userId=(int)($_POST['assigned_to_user_id']??0); $name='';
            if ($userId>0) { $u=$conn->prepare("SELECT full_name,username FROM users WHERE id=? AND account_status='active' LIMIT 1"); $u->bind_param('i',$userId); $u->execute(); $row=$u->get_result()->fetch_assoc(); $u->close(); if(!$row){$skipped++;continue;} $name=trim((string)$row['full_name'])?:$row['username']; }
            $up=$conn->prepare('UPDATE tickets SET assigned_to_user_id=NULLIF(?,0),assigned_to_name=?,updated_at=NOW() WHERE id=?');
            $up->bind_param('isi',$userId,$name,$id);
            $up->execute(); $wasUpdated=$up->affected_rows>0; $updated+=$wasUpdated?1:0; $up->close();
            if ($wasUpdated && $userId>0) create_user_notification($conn,$userId,$id,'You were assigned to delivery ticket '.(string)$ticket['ticket_no'].'.','ticket_assignment');
        } elseif ($action==='archive_completed' && is_admin()) {
            if (!in_array((string)$ticket['status'],['received','returned','rejected'],true)) { $skipped++; continue; }
            $actor=(int)current_user_id(); $reason='Bulk archived after completion';
            $up=$conn->prepare("UPDATE tickets SET is_archived=1,is_skipped=1,archived_by=?,archived_at=NOW(),archive_reason=?,archive_request_status='approved',updated_at=NOW() WHERE id=?");
            $up->bind_param('isi',$actor,$reason,$id); $up->execute(); $updated+=$up->affected_rows>0?1:0; $up->close();
        } else { $skipped++; continue; }
        $details[]=(string)$ticket['ticket_no'];
    }
} elseif (in_array($context,['request','service','work'],true)) {
    $module=$context==='work'?'':$context;
    foreach ($ids as $id) {
        $ticket=work_ticket_find($conn,$id);
        if (!$ticket || ($module!=='' && work_ticket_normalize_module((string)$ticket['module_type'])!==$module)) { $skipped++; continue; }
        $canManage = work_ticket_can_manage($ticket);
        if ($action==='priority') {
            if (!$canManage) { $skipped++; continue; }
            $priority=strtolower(trim((string)($_POST['priority']??'')));
            if (!in_array($priority,['low','normal','high','urgent'],true)) { $skipped++; continue; }
            $up=$conn->prepare('UPDATE work_tickets SET priority=?,updated_at=NOW() WHERE id=?'); $up->bind_param('si',$priority,$id); $up->execute(); $updated+=$up->affected_rows>0?1:0; $up->close();
        } elseif ($action==='assign') {
            if (!$canManage) { $skipped++; continue; }
            $userId=(int)($_POST['assigned_to_user_id']??0); $name='';
            if ($userId>0) { $u=$conn->prepare("SELECT full_name,username,role,department FROM users WHERE id=? AND account_status='active' LIMIT 1"); $u->bind_param('i',$userId); $u->execute(); $row=$u->get_result()->fetch_assoc(); $u->close(); if(!$row || (!is_admin() && (($row['role']??'')!=='department' || strcasecmp((string)$row['department'],(string)$ticket['target_department'])!==0))){$skipped++;continue;} $name=trim((string)$row['full_name'])?:$row['username']; }
            $up=$conn->prepare('UPDATE work_tickets SET assigned_to_user_id=NULLIF(?,0),assigned_to_name=?,updated_at=NOW() WHERE id=?');
            $up->bind_param('isi',$userId,$name,$id); $up->execute(); $wasUpdated=$up->affected_rows>0; $updated+=$wasUpdated?1:0; $up->close();
            if ($wasUpdated && $userId>0) create_general_notification($conn,$userId,'You were assigned to '.(string)$ticket['ticket_no'].'.','work_ticket_assignment_'.$id);
        } elseif ($action==='close') {
            if (!$canManage) { $skipped++; continue; }
            if (!in_array('completed',work_ticket_allowed_transitions((string)$ticket['status']),true)) { $skipped++; continue; }
            $actor=(int)current_user_id(); $name=trim((string)current_full_name())?:current_username(); $note='Closed through authorized bulk action.';
            $rawStatus=(string)$ticket['status'];
            $up=$conn->prepare("UPDATE work_tickets SET status='completed',assigned_to_user_id=?,assigned_to_name=?,resolution_notes=CASE WHEN COALESCE(resolution_notes,'')='' THEN ? ELSE resolution_notes END,completed_at=NOW(),updated_at=NOW() WHERE id=? AND status=? AND is_archived=0");
            $up->bind_param('issis',$actor,$name,$note,$id,$rawStatus); $up->execute(); $wasUpdated=$up->affected_rows>0; $updated+=$wasUpdated?1:0; $up->close();
            if ($wasUpdated) {
                sla_sync_work_status($conn,$id,'completed');
                create_general_notification($conn,(int)$ticket['created_by_user_id'],(string)$ticket['ticket_no'].' status changed to Completed.',work_ticket_notification_type('completed',$id));
            }
        } elseif ($action==='cancel') {
            if (!$canManage) { $skipped++; continue; }
            if (!in_array('cancelled',work_ticket_allowed_transitions((string)$ticket['status']),true)) { $skipped++; continue; }
            $rawStatus=(string)$ticket['status']; $note='Cancelled through authorized bulk action.';
            $up=$conn->prepare("UPDATE work_tickets SET status='cancelled',resolution_notes=CASE WHEN COALESCE(resolution_notes,'')='' THEN ? ELSE resolution_notes END,completed_at=NOW(),updated_at=NOW() WHERE id=? AND status=? AND is_archived=0"); $up->bind_param('sis',$note,$id,$rawStatus); $up->execute(); $wasUpdated=$up->affected_rows>0; $updated+=$wasUpdated?1:0; $up->close();
            if ($wasUpdated) {
                sla_sync_work_status($conn,$id,'cancelled');
                create_general_notification($conn,(int)$ticket['created_by_user_id'],(string)$ticket['ticket_no'].' status changed to Cancelled.',work_ticket_notification_type('cancelled',$id));
            }
        } elseif ($action==='archive_completed') {
            if (!in_array(work_ticket_effective_status($ticket),['completed','cancelled','rejected'],true) || !work_ticket_can_archive($ticket)) { $skipped++; continue; }
            $actor=(int)current_user_id(); $up=$conn->prepare('UPDATE work_tickets SET is_archived=1,archived_at=NOW(),archived_by_user_id=?,updated_at=NOW() WHERE id=?'); $up->bind_param('ii',$actor,$id); $up->execute(); $updated+=$up->affected_rows>0?1:0; $up->close();
        } else { $skipped++; continue; }
        $details[]=(string)$ticket['ticket_no'];
    }
} else { $_SESSION['ticket_error']='Invalid bulk-action context.'; header('Location: '.$back); exit; }

if ($updated>0) {
    log_activity($conn,'bulk_ticket_action',$context.':'.$action,'Updated '.$updated.' ticket(s): '.implode(', ',array_slice($details,0,20)));
    $_SESSION['ticket_success']='Bulk action completed for '.$updated.' ticket(s).'.($skipped?' '.$skipped.' ticket(s) were skipped because the action was not permitted or valid.':'');
} else $_SESSION['ticket_error']='No tickets were updated. Check ticket status, permissions, and the selected action.';
header('Location: '.$back); exit;
