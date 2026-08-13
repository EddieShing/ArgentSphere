<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/productivity_suite.php';
require_once __DIR__ . '/includes/activity_logger.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'Invalid or expired security token.';
    header('Location: recurring_tickets.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$action = strtolower(trim((string)($_POST['action'] ?? '')));
$stmt = $conn->prepare('SELECT * FROM recurring_ticket_schedules WHERE id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$schedule || (!is_admin() && (int)$schedule['created_by_user_id'] !== (int)current_user_id())) {
    $_SESSION['ticket_error'] = 'You do not have access to that recurring schedule.';
    header('Location: recurring_tickets.php');
    exit;
}

if ($action === 'toggle') {
    $active = (int)$schedule['is_active'] === 1 ? 0 : 1;
    $stmt = $conn->prepare('UPDATE recurring_ticket_schedules SET is_active=? WHERE id=?');
    $stmt->bind_param('ii', $active, $id);
    $stmt->execute();
    $stmt->close();
    log_activity($conn, 'recurring_schedule_toggled', 'Schedule #' . $id, $active ? 'Activated recurring schedule.' : 'Paused recurring schedule.');
    $_SESSION['ticket_success'] = $active ? 'Recurring schedule activated.' : 'Recurring schedule paused.';
} elseif ($action === 'delete') {
    $history = 0;
    $count = $conn->prepare('SELECT COUNT(*) FROM recurring_ticket_runs WHERE schedule_id=?');
    if ($count) {
        $count->bind_param('i', $id);
        $count->execute();
        $count->bind_result($history);
        $count->fetch();
        $count->close();
    }
    if ($history > 0 || !empty($schedule['last_ticket_id'])) {
        $stmt = $conn->prepare('UPDATE recurring_ticket_schedules SET is_active=0 WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        log_activity($conn, 'recurring_schedule_preserved', 'Schedule #' . $id, 'Paused instead of deleting because generation history exists.');
        $_SESSION['ticket_success'] = 'This schedule has generated-ticket history, so it was paused instead of deleted to preserve the audit trail.';
    } else {
        $stmt = $conn->prepare('DELETE FROM recurring_ticket_schedules WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        log_activity($conn, 'recurring_schedule_deleted', 'Schedule #' . $id, (string)$schedule['schedule_name']);
        $_SESSION['ticket_success'] = 'Unused recurring schedule deleted.';
    }
} else {
    $_SESSION['ticket_error'] = 'Invalid recurring schedule action.';
}

header('Location: recurring_tickets.php');
exit;
