<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/notification_helper.php';
require_once __DIR__ . '/includes/csrf.php';
require_login();

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$userId = (int)current_user_id();
$fallback = auth_can_notifications() ? 'notifications.php' : 'home.php';

if ($id <= 0 || !notifications_table_exists($conn)) {
    header('Location: ' . $fallback);
    exit;
}

$stmt = $conn->prepare('SELECT ticket_id, related_user_id, type FROM notifications WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $id, $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header('Location: ' . $fallback);
    exit;
}

function notification_destination(array $row): string {
    $ticketId = (int)($row['ticket_id'] ?? 0);
    $notificationType = (string)($row['type'] ?? '');

    if ($ticketId > 0) {
        $anchor = $notificationType === 'ticket_comment' ? '#ticket-discussion' : '';
        return 'ticket_details.php?id=' . $ticketId . $anchor;
    }
    if (preg_match('/^work_ticket_(mention|comment|generated|assignment|update|rejected|cancelled|completed)_(\d+)$/', $notificationType, $workMatch)) {
        $workTicketId = (int)$workMatch[2];
        $anchor = in_array($workMatch[1], ['mention', 'comment'], true) ? '#discussion' : '';
        return 'work_ticket_details.php?id=' . $workTicketId . $anchor;
    }
    if ($notificationType === 'chat_announcement') {
        return auth_can_chat() ? 'chat.php?channel=announcements' : 'home.php?system_alert=acknowledged';
    }
    if ($notificationType === 'public_chat') {
        return auth_can_chat() ? 'chat.php?channel=public' : 'home.php?system_alert=acknowledged';
    }
    if (preg_match('/^feed_(?:like|comment|share|update)_(\d+)$/', $notificationType, $feedMatch)) {
        $postId = (int)$feedMatch[1];
        return 'feed.php?post=' . $postId . '#post-' . $postId;
    }
    if (str_starts_with($notificationType, 'chat_group_')) {
        return 'chat.php?group=' . (int)substr($notificationType, strlen('chat_group_'));
    }
    if (in_array($notificationType, ['account_recovery_request', 'account_recovery_update'], true) && is_admin()) {
        return 'recovery_requests.php';
    }
    if (in_array($notificationType, ['mis_recovery_key_rotated', 'mis_emergency_recovery'], true) && is_admin()) {
        return 'mis_recovery_settings.php';
    }
    if (in_array($notificationType, ['sla_warning', 'sla_breach', 'sla_escalation', 'sla_reminder'], true)) {
        $state = in_array($notificationType, ['sla_breach', 'sla_escalation', 'sla_reminder'], true) ? 'breached' : 'active';
        return 'sla_dashboard.php?state=' . $state;
    }
    if (str_starts_with($notificationType, 'account_')) {
        $relatedUserId = (int)($row['related_user_id'] ?? 0);
        if (is_admin()) {
            return $relatedUserId > 0
                ? 'manage_users.php?focus=' . $relatedUserId . '&security=1#user-' . $relatedUserId
                : 'manage_users.php';
        }
        return 'profile.php';
    }
    return 'notifications.php';
}

$destination = notification_destination($row);

// GET is intentionally read-only. It displays an auto-submitted CSRF form so
// opening a notification remains one click without allowing cross-site GETs
// to change database state.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?><!doctype html>
    <html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ArgentSphere | SilverWorks — Opening notification…</title></head>
    <body>
      <form id="notificationOpenForm" method="post" action="open_notification.php">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
        <noscript><button type="submit">Open notification</button></noscript>
      </form>
      <script>document.getElementById('notificationOpenForm').submit();</script>
    </body></html><?php
    exit;
}

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['ticket_error'] = 'Your security token expired. Open the notification again.';
    header('Location: ' . $fallback);
    exit;
}

$update = $conn->prepare('UPDATE notifications SET is_read = 1, read_at = COALESCE(read_at, NOW()) WHERE id = ? AND user_id = ?');
$update->bind_param('ii', $id, $userId);
$update->execute();
$update->close();

$notificationType = (string)($row['type'] ?? '');
if (in_array($notificationType, ['chat_announcement', 'public_chat'], true)) {
    $acknowledge = $conn->prepare(
        'UPDATE notifications
         SET is_read = 1, read_at = COALESCE(read_at, NOW())
         WHERE user_id = ? AND type = ? AND is_read = 0'
    );
    if ($acknowledge) {
        $acknowledge->bind_param('is', $userId, $notificationType);
        $acknowledge->execute();
        $acknowledge->close();
    }
}

header('Location: ' . $destination);
exit;
