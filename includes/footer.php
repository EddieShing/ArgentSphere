<?php
/* =====================================================================
   FILE: includes/footer.php
   PURPOSE: Closes the v20 workspace layout and loads shared scripts.
===================================================================== */
$currentMobilePage = basename($_SERVER['PHP_SELF'] ?? '');
?>
      </div><!-- /.container-fluid -->
      <footer class="text-center footer-enhanced py-4 small">ArgentSphere Ticketing System &copy; <?= date('Y') ?></footer>
    </main>
  </div><!-- /.as-main-column -->
</div><!-- /.as-workspace-shell -->

<script src="<?= $basePath ?>assets/vendor/bootstrap/bootstrap.bundle.min.js?v=5.1.1-local"></script>
<script src="<?= $basePath ?>assets/mobile.js?v=38.0"></script>
<script src="<?= $basePath ?>assets/ui-enhancements.js?v=38.0"></script>
<script src="<?= $basePath ?>assets/ticket-mentions.js?v=32.0"></script>
<?php if ($currentMobilePage === 'feed.php'): ?><script src="<?= $basePath ?>assets/feed.js?v=39.1"></script><?php endif; ?>
<script>
(function () {
  'use strict';

  const basePath = window.argentBasePath || '<?= $basePath ?>';
  const shownPrefix = 'argentSystemNoticeShown:';

  function updateUnreadBadge(element, count) {
    if (!element) return;
    const safeCount = Math.max(0, Number(count || 0));
    element.textContent = safeCount > 99 ? '99+' : String(safeCount);
    element.classList.toggle('d-none', safeCount <= 0);
  }

  function latestNoticeForChannel(notices, channel) {
    return (Array.isArray(notices) ? notices : []).find(function (notice) {
      return notice && notice.channel === channel;
    }) || null;
  }

  function updateSystemAttention(data) {
    const counts = data && data.system_counts ? data.system_counts : { public: 0, announcements: 0 };
    const notices = data && Array.isArray(data.system_notices) ? data.system_notices : [];
    const publicCount = Number(counts.public || 0);
    const announcementCount = Number(counts.announcements || 0);
    const total = publicCount + announcementCount;
    const attention = document.getElementById('systemChannelAttention');
    if (attention) attention.classList.toggle('d-none', total <= 0);

    const publicLink = document.getElementById('systemPublicAlertLink');
    const announcementLink = document.getElementById('systemAnnouncementAlertLink');
    const publicLatest = latestNoticeForChannel(notices, 'public');
    const announcementLatest = latestNoticeForChannel(notices, 'announcements');

    if (publicLink) {
      publicLink.classList.toggle('d-none', publicCount <= 0);
      publicLink.href = basePath + (publicLatest ? publicLatest.url : 'chat.php?channel=public');
    }
    if (announcementLink) {
      announcementLink.classList.toggle('d-none', announcementCount <= 0);
      announcementLink.href = basePath + (announcementLatest ? announcementLatest.url : 'chat.php?channel=announcements');
    }
    updateUnreadBadge(document.getElementById('systemPublicAlertCount'), publicCount);
    updateUnreadBadge(document.getElementById('systemAnnouncementAlertCount'), announcementCount);
  }

  function showSystemToast(notice) {
    if (!notice || !notice.id || !window.bootstrap || !bootstrap.Toast) return;
    const storageKey = shownPrefix + String(notice.id);
    try {
      if (sessionStorage.getItem(storageKey) === '1') return;
      sessionStorage.setItem(storageKey, '1');
    } catch (error) {
      // Continue without storage when the browser blocks sessionStorage.
    }

    const container = document.getElementById('argentSystemToastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast argent-system-toast border-0 shadow-lg mb-2';
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');

    const header = document.createElement('div');
    header.className = 'toast-header';
    const icon = document.createElement('i');
    icon.className = 'bi ' + (notice.channel === 'announcements' ? 'bi-megaphone-fill text-warning' : 'bi-people-fill text-primary') + ' me-2';
    const title = document.createElement('strong');
    title.className = 'me-auto';
    title.textContent = notice.channel === 'announcements' ? 'New Announcement' : 'New Public Chat';
    const time = document.createElement('small');
    time.className = 'text-muted';
    time.textContent = notice.created_label || 'Just now';
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'btn-close ms-2 mb-1';
    close.setAttribute('data-bs-dismiss', 'toast');
    close.setAttribute('aria-label', 'Close');
    header.append(icon, title, time, close);

    const body = document.createElement('div');
    body.className = 'toast-body';
    const message = document.createElement('div');
    message.className = 'mb-2';
    message.textContent = notice.message || 'A new system message is available.';
    const action = document.createElement('a');
    action.className = 'btn btn-sm ' + (notice.channel === 'announcements' ? 'btn-warning' : 'btn-primary');
    action.href = basePath + notice.url;
    action.textContent = notice.channel === 'announcements' ? 'Open Announcement' : 'Open Public Chat';
    body.append(message, action);

    toast.append(header, body);
    container.prepend(toast);
    toast.addEventListener('hidden.bs.toast', function () { toast.remove(); });
    new bootstrap.Toast(toast, { autohide: true, delay: 12000 }).show();
  }

  function showUnseenSystemNotices(notices) {
    if (!Array.isArray(notices) || notices.length === 0) return;
    notices.slice(0, 3).reverse().forEach(showSystemToast);
  }

  function applySystemStatus(data) {
    if (!data || !data.ok) return;
    updateUnreadBadge(document.getElementById('headerNotificationUnread'), Number(data.notification_total || 0));
    updateUnreadBadge(document.getElementById('headerChatUnread'), Number(data.chat_total || 0));
    updateSystemAttention(data);
    showUnseenSystemNotices(data.system_notices || []);
  }

  async function refreshSystemStatus() {
    try {
      const response = await fetch(basePath + 'system_notification_api.php', {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      const data = await response.json();
      if (!response.ok) return;
      applySystemStatus(data);
    } catch (error) {
      // The next polling cycle retries automatically.
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const initialNotices = Array.isArray(window.argentInitialSystemNotices)
      ? window.argentInitialSystemNotices
      : [];
    showUnseenSystemNotices(initialNotices);
    setTimeout(refreshSystemStatus, 2500);
    setInterval(refreshSystemStatus, 15000);
  });
})();
</script>
</body>
</html>
