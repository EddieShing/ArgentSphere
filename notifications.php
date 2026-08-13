<?php
require_once "includes/auth.php";
require_once "db.php";
require_once "includes/csrf.php";
require_once "includes/notification_helper.php";
require_login();

$userId = (int)current_user_id();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["mark_all_read"]) && notifications_table_exists($conn)) {
    if (!csrf_is_valid($_POST["csrf_token"] ?? null)) {
        header("Location: notifications.php?error=csrf");
        exit();
    }
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
    header("Location: notifications.php?updated=1");
    exit();
}

$notifications = [];
if (notifications_table_exists($conn)) {
    $stmt = $conn->prepare(
        "SELECT n.*, t.ticket_no
         FROM notifications n
         LEFT JOIN tickets t ON t.id = n.ticket_id
         WHERE n.user_id = ?
         ORDER BY n.created_at DESC
         LIMIT 100"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    $stmt->close();
}

$pageTitle = "Notifications";
require_once "includes/header.php";
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-bell-fill"></i></div><div><h1 class="page-title">Notifications</h1><div class="page-subtitle">Ticket workflow, archive review, discussion, announcement, and account-security updates.</div></div></div>
  <div class="page-hero-actions">
  <?php if (!empty($notifications)): ?>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
      <button type="submit" name="mark_all_read" value="1" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-check2-all"></i> Mark all as read
      </button>
    </form>
  <?php endif; ?>
  </div>
</div>

<?php if (isset($_GET["updated"])): ?>
  <div class="alert alert-success py-2">All notifications were marked as read.</div>
<?php endif; ?>

<div class="card notification-list">
  <?php if (empty($notifications)): ?>
    <div class="empty-state"><div class="empty-state-icon"><i class="bi bi-bell-slash"></i></div><strong>No notifications yet</strong><div class="small mt-1">New ticket, SLA, chat, archive, and security updates will appear here.</div></div>
  <?php else: ?>
    <div class="list-group list-group-flush">
      <?php foreach ($notifications as $notice): ?>
        <a href="open_notification.php?id=<?= (int)$notice['id'] ?>"
           class="list-group-item list-group-item-action p-3 <?= (int)$notice['is_read'] === 0 ? 'notification-item-unread' : '' ?>">
          <div class="d-flex justify-content-between gap-3">
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <?php if ((int)$notice["is_read"] === 0): ?>
                  <span class="badge bg-primary">New</span>
                <?php endif; ?>
                <?php if (!empty($notice["ticket_no"])): ?>
                  <strong><?= htmlspecialchars($notice["ticket_no"]) ?></strong>
                <?php elseif (preg_match('/^work_ticket_(?:mention|comment|generated|assignment|update|rejected|cancelled|completed)_\d+$/', (string)$notice["type"])): ?>
                  <strong><i class="bi bi-kanban"></i> Request / Service Ticket</strong>
                <?php elseif (strpos((string)$notice["type"], "account_") === 0): ?>
                  <strong><i class="bi bi-shield-lock"></i> Account Security</strong>
                <?php elseif ((string)$notice["type"] === "chat_announcement"): ?>
                  <strong><i class="bi bi-megaphone-fill text-warning"></i> Announcement</strong>
                <?php elseif ((string)$notice["type"] === "public_chat"): ?>
                  <strong><i class="bi bi-people-fill text-primary"></i> Public Chat</strong>
                <?php elseif (strpos((string)$notice["type"], "feed_") === 0): ?>
                  <strong><i class="bi bi-house-heart-fill text-primary"></i> Home Feed</strong>
                <?php elseif (strpos((string)$notice["type"], "sla_") === 0): ?>
                  <strong><i class="bi bi-stopwatch"></i> SLA Alert</strong>
                <?php endif; ?>
              </div>
              <div><?= htmlspecialchars($notice["message"]) ?></div>
            </div>
            <div class="text-muted small text-nowrap"><?= date("M d, Y g:i A", strtotime($notice["created_at"])) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once "includes/footer.php"; ?>
