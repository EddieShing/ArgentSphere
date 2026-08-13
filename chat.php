<?php
/* =====================================================================
   FILE: chat.php
   PURPOSE: Messenger-style ArgentSphere conversations with direct and
            group chat, replies, reactions, typing status, read receipts,
            presence, announcements, and secure file transfers.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/chat_helper.php';
require_once 'includes/notification_helper.php';
require_once 'includes/csrf.php';
require_login();

$currentUserId = (int)current_user_id();
$requestedChannel = (string)($_GET['channel'] ?? '');
$requestedGroupId = (int)($_GET['group'] ?? 0);
$selectedUserId = (int)($_GET['with'] ?? 0);
$selectedChannel = in_array($requestedChannel, ['public', 'announcements'], true) ? $requestedChannel : '';
$mode = $selectedChannel !== '' ? 'channel' : ($requestedGroupId > 0 ? 'group' : 'direct');


// Visiting a system channel acknowledges all unread in-app alerts for that
// channel. The actual chat unread state is still handled by channel reads.
if ($selectedChannel !== '' && notifications_table_exists($conn)) {
    $systemNotificationType = $selectedChannel === 'announcements' ? 'chat_announcement' : 'public_chat';
    $acknowledgeSystemAlerts = $conn->prepare(
        "UPDATE notifications
         SET is_read = 1, read_at = COALESCE(read_at, NOW())
         WHERE user_id = ? AND type = ? AND is_read = 0"
    );
    if ($acknowledgeSystemAlerts) {
        $acknowledgeSystemAlerts->bind_param('is', $currentUserId, $systemNotificationType);
        $acknowledgeSystemAlerts->execute();
        $acknowledgeSystemAlerts->close();
    }
}

$chatReady = chat_messenger_ready($conn);
$chatControlsReady = chat_conversation_controls_ready($conn);
$ticketLinksReady = chat_ticket_links_ready($conn);
$chatView = trim((string)($_GET['view'] ?? 'active'));
if (!in_array($chatView, ['active', 'archived', 'restricted', 'blocked'], true)) $chatView = 'active';

$contacts = [];
$groups = [];
$channelUnread = ['public' => 0, 'announcements' => 0];
$groupUnread = [];

if ($chatReady) {
    $channelUnread = get_channel_unread_counts($conn, $currentUserId);
    $groupUnread = get_group_unread_counts($conn, $currentUserId);

    $directViewCondition = "COALESCE(pref.is_archived,0)=0 AND COALESCE(pref.is_restricted,0)=0 AND COALESCE(pref.is_blocked,0)=0";
    if ($chatView === 'archived') $directViewCondition = "COALESCE(pref.is_archived,0)=1 AND COALESCE(pref.is_restricted,0)=0 AND COALESCE(pref.is_blocked,0)=0";
    if ($chatView === 'restricted') $directViewCondition = "COALESCE(pref.is_restricted,0)=1";
    if ($chatView === 'blocked') $directViewCondition = "COALESCE(pref.is_blocked,0)=1";

    $preferenceJoin = $chatControlsReady
        ? "LEFT JOIN chat_conversation_preferences pref
             ON pref.user_id = ? AND pref.conversation_type='direct'
            AND pref.conversation_key = CONCAT(LEAST(?,u.id),':',GREATEST(?,u.id))"
        : "LEFT JOIN (SELECT NULL AS user_id, 0 AS is_archived, 0 AS is_muted, 0 AS is_restricted, 0 AS is_blocked, 0 AS marked_unread, 0 AS cleared_before_message_id) pref ON 1=0";
    $preferenceFilter = $chatControlsReady ? " AND ($directViewCondition)" : ($chatView === 'active' ? '' : ' AND 1=0');

    $stmt = $conn->prepare(
        "SELECT u.id, u.username, u.full_name, u.chat_nickname, u.profile_picture,
                u.email, u.role, u.branch, u.department, u.last_chat_activity_at,
                COALESCE(SUM(CASE
                    WHEN cm.recipient_id = ? AND cm.sender_id = u.id AND cm.is_read = 0 AND cm.deleted_at IS NULL
                         AND cm.id > COALESCE(pref.cleared_before_message_id,0) THEN 1
                    ELSE 0
                END), 0) + COALESCE(pref.marked_unread,0) AS unread_count,
                COALESCE(pref.is_archived,0) AS is_archived,
                COALESCE(pref.is_muted,0) AS is_muted,
                COALESCE(pref.is_restricted,0) AS is_restricted,
                COALESCE(pref.is_blocked,0) AS is_blocked,
                MAX(cm.created_at) AS last_message_at
         FROM users u
         LEFT JOIN chat_messages cm
           ON ((cm.sender_id = ? AND cm.recipient_id = u.id)
            OR (cm.recipient_id = ? AND cm.sender_id = u.id))
         $preferenceJoin
         WHERE u.account_status = 'active' AND u.id <> ? $preferenceFilter
         GROUP BY u.id, u.username, u.full_name, u.chat_nickname, u.profile_picture,
                  u.email, u.role, u.branch, u.department, u.last_chat_activity_at,
                  pref.is_archived, pref.is_muted, pref.is_restricted, pref.is_blocked, pref.marked_unread, pref.cleared_before_message_id
         ORDER BY (MAX(cm.created_at) IS NULL) ASC, MAX(cm.created_at) DESC,
                  COALESCE(NULLIF(u.chat_nickname, ''), NULLIF(u.full_name, ''), u.username) ASC"
    );
    if ($stmt) {
        if ($chatControlsReady) {
            $stmt->bind_param('iiiiiii', $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId, $currentUserId);
        } else {
            $stmt->bind_param('iiii', $currentUserId, $currentUserId, $currentUserId, $currentUserId);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $contacts[] = $row;
        }
        $stmt->close();
    }

    $groupViewCondition = $chatView === 'archived' ? "COALESCE(pref.is_archived,0)=1" : "COALESCE(pref.is_archived,0)=0";
    if (in_array($chatView, ['restricted','blocked'], true)) $groupViewCondition = '1=0';
    $groupPreferenceJoin = $chatControlsReady
        ? "LEFT JOIN chat_conversation_preferences pref ON pref.user_id=? AND pref.conversation_type='group' AND pref.conversation_key=CAST(g.id AS CHAR)"
        : "LEFT JOIN (SELECT NULL AS user_id, 0 AS is_archived, 0 AS is_muted) pref ON 1=0";
    $groupStmt = $conn->prepare(
        "SELECT g.id, g.group_name, g.created_by, g.created_at, g.updated_at,
                COALESCE(MAX(pref.is_archived),0) AS is_archived,
                COALESCE(MAX(pref.is_muted),0) AS is_muted,
                (SELECT COUNT(*) FROM chat_group_members member_count WHERE member_count.group_id = g.id) AS member_count,
                (SELECT MAX(group_messages.created_at) FROM chat_group_messages group_messages WHERE group_messages.group_id = g.id) AS last_message_at
         FROM chat_groups g
         INNER JOIN chat_group_members membership ON membership.group_id = g.id
         $groupPreferenceJoin
         WHERE membership.user_id = ? AND ($groupViewCondition)
         GROUP BY g.id, g.group_name, g.created_by, g.created_at, g.updated_at
         ORDER BY COALESCE(
             (SELECT MAX(group_messages_2.created_at) FROM chat_group_messages group_messages_2 WHERE group_messages_2.group_id = g.id),
             g.updated_at,
             g.created_at
         ) DESC, g.group_name ASC"
    );
    if ($groupStmt) {
        if ($chatControlsReady) $groupStmt->bind_param('ii', $currentUserId, $currentUserId);
        else $groupStmt->bind_param('i', $currentUserId);
        $groupStmt->execute();
        $groupResult = $groupStmt->get_result();
        while ($row = $groupResult->fetch_assoc()) {
            $row['unread_count'] = (int)($groupUnread[(string)(int)$row['id']] ?? 0);
            $groups[] = $row;
        }
        $groupStmt->close();
    }
}

$selectedContact = null;
foreach ($contacts as $contact) {
    if ((int)$contact['id'] === $selectedUserId) {
        $selectedContact = $contact;
        break;
    }
}

$selectedGroup = null;
foreach ($groups as $group) {
    if ((int)$group['id'] === $requestedGroupId) {
        $selectedGroup = $group;
        break;
    }
}

if ($mode === 'group' && $selectedGroup === null) {
    $mode = 'direct';
    $requestedGroupId = 0;
}

if ($mode === 'direct') {
    if ($selectedContact === null && !empty($contacts)) {
        $selectedContact = $contacts[0];
        $selectedUserId = (int)$selectedContact['id'];
    } elseif ($selectedContact === null && empty($contacts) && !empty($groups)) {
        $mode = 'group';
        $selectedGroup = $groups[0];
        $requestedGroupId = (int)$selectedGroup['id'];
    } elseif ($selectedContact === null && empty($contacts)) {
        $mode = 'channel';
        $selectedChannel = 'public';
    }
}

$sidebarCategory = $mode === 'direct'
    ? 'direct'
    : ($mode === 'group' ? 'groups' : ($selectedChannel === 'announcements' ? 'announcements' : 'public'));

$conversationKey = chat_preference_key($mode, $currentUserId, $selectedUserId, $selectedChannel, $requestedGroupId);
$conversationPreference = chat_get_preference($conn, $currentUserId, $mode, $conversationKey);
$conversationBlockedByOther = false;
if ($mode === 'direct' && $selectedUserId > 0) {
    $otherConversationPreference = chat_get_preference($conn, $selectedUserId, 'direct', chat_direct_preference_key($currentUserId, $selectedUserId));
    $conversationBlockedByOther = (int)$otherConversationPreference['is_blocked'] === 1;
}
$conversationBlocked = $mode === 'direct' && ((int)$conversationPreference['is_blocked'] === 1 || $conversationBlockedByOther);
$canChatSend = auth_can_send_chat();
$canPost = $canChatSend && !($mode === 'channel' && $selectedChannel === 'announcements' && !chat_can_post_announcements()) && !$conversationBlocked;
$pageTitle = 'Internal Chat';
require_once 'includes/header.php';

function render_chat_avatar(array $user, string $extraClass = ''): void {
    $url = chat_profile_picture_url($user);
    $label = chat_account_label($user);
    $class = trim('chat-avatar ' . $extraClass);
    echo '<div class="' . htmlspecialchars($class, ENT_QUOTES) . '" data-chat-avatar>';
    if ($url !== '') {
        echo '<img src="' . htmlspecialchars($url, ENT_QUOTES) . '" alt="' . htmlspecialchars($label, ENT_QUOTES) . '" data-chat-avatar-image onerror="this.classList.add(\'d-none\');this.nextElementSibling.classList.remove(\'d-none\');">';
        echo '<i class="bi bi-person-fill d-none" data-chat-avatar-fallback></i>';
    } else {
        echo '<i class="bi bi-person-fill" data-chat-avatar-fallback></i>';
    }
    echo '</div>';
}
?>

<div class="page-hero chat-page-hero">
  <div class="page-hero-copy">
    <div class="page-hero-icon"><i class="bi bi-chat-dots-fill"></i></div>
    <div><h1 class="page-title">Internal Chat</h1><div class="page-subtitle">Messenger-style direct and group conversations with replies, reactions, typing status, read receipts, announcements, and secure file transfers.</div></div>
  </div>
  <div class="page-hero-actions"><span class="page-stat-chip"><i class="bi bi-shield-lock"></i> ArgentSphere accounts only</span></div>
</div>

<?php if (!$chatReady): ?>
  <div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i>
    Messenger chat database components are not ready. Ask MIS to open <strong>System Debugger</strong> and repair the database schema.
  </div>
<?php else: ?>
  <?php if (!$chatControlsReady): ?>
    <div class="alert alert-warning">
      <i class="bi bi-exclamation-triangle"></i>
      Conversation controls are not ready. Ask MIS to repair the current ArgentSphere chat schema to enable Archive, Mute, Restrict, Block, Mark Unread, Delete History, media browsing, and Leave Group controls.
    </div>
  <?php endif; ?>
  <?php if (!$ticketLinksReady): ?>
    <div class="alert alert-warning">
      <i class="bi bi-ticket-perforated"></i>
      Secure ticket links in Chat are not ready. Ask MIS to repair the current ArgentSphere chat schema. Normal messages remain available.
    </div>
  <?php endif; ?>
  <div class="card overflow-hidden chat-shell premium-chat-shell" id="chatApp"
       data-mode="<?= htmlspecialchars($mode, ENT_QUOTES) ?>"
       data-selected-user="<?= (int)$selectedUserId ?>"
       data-selected-group="<?= (int)$requestedGroupId ?>"
       data-channel="<?= htmlspecialchars($selectedChannel, ENT_QUOTES) ?>"
       data-current-user="<?= $currentUserId ?>"
       data-can-post="<?= $canPost ? '1' : '0' ?>"
       data-controls-ready="<?= $chatControlsReady ? '1' : '0' ?>"
       data-ticket-links-ready="<?= $ticketLinksReady ? '1' : '0' ?>"
       data-pref-archived="<?= (int)$conversationPreference['is_archived'] ?>"
       data-pref-muted="<?= (int)$conversationPreference['is_muted'] ?>"
       data-pref-restricted="<?= (int)$conversationPreference['is_restricted'] ?>"
       data-pref-blocked="<?= (int)$conversationPreference['is_blocked'] ?>"
       data-csrf="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
    <div class="row g-0">
      <div class="col-lg-4 col-xl-3 border-end chat-contact-panel">
        <div class="p-3 border-bottom bg-light chat-search-panel">
          <label for="chatContactSearch" class="form-label small mb-1">Find a chat</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" id="chatContactSearch" class="form-control" placeholder="Name, email, group, branch, or department">
          </div>
          <div class="chat-category-picker mt-2">
            <label for="chatConversationCategory" class="form-label small mb-1">Conversation type</label>
            <select id="chatConversationCategory" class="form-select form-select-sm" aria-label="Select conversation type">
              <option value="direct" <?= $sidebarCategory === 'direct' ? 'selected' : '' ?>>Direct Messages</option>
              <option value="groups" <?= $sidebarCategory === 'groups' ? 'selected' : '' ?>>Group Chats</option>
              <option value="public" <?= $sidebarCategory === 'public' ? 'selected' : '' ?>>Public Chat</option>
              <option value="announcements" <?= $sidebarCategory === 'announcements' ? 'selected' : '' ?>>Announcements</option>
            </select>
          </div>
        </div>

        <?php if ($chatControlsReady): ?>
          <div class="chat-view-tabs px-3 py-2 border-bottom bg-white">
            <a href="chat.php?view=active" class="<?= $chatView === 'active' ? 'active' : '' ?>"><i class="bi bi-chat-left-text"></i> Chats</a>
            <a href="chat.php?view=archived" class="<?= $chatView === 'archived' ? 'active' : '' ?>"><i class="bi bi-archive"></i> Archived</a>
            <a href="chat.php?view=restricted" class="<?= $chatView === 'restricted' ? 'active' : '' ?>"><i class="bi bi-slash-circle"></i> Restricted</a>
            <a href="chat.php?view=blocked" class="<?= $chatView === 'blocked' ? 'active' : '' ?>"><i class="bi bi-slash-circle"></i> Blocked</a>
          </div>
        <?php endif; ?>

        <div class="chat-sidebar-scroll" id="chatSidebarScroll">
          <section class="chat-category-panel <?= $sidebarCategory === 'direct' ? '' : 'd-none' ?>" data-chat-category-panel="direct">
            <div class="chat-category-header">
              <div>
                <div class="chat-category-title"><i class="bi bi-person-lines-fill"></i> Direct Messages</div>
                <div class="chat-category-subtitle">Choose a person to start or continue a private conversation.</div>
              </div>
            </div>
            <div class="list-group list-group-flush chat-contact-list" id="chatContactList">
              <?php if (empty($contacts)): ?>
                <div class="p-4 text-center text-muted small">No other active accounts are available.</div>
              <?php else: ?>
                <?php foreach ($contacts as $contact): ?>
                  <?php
                    $contactId = (int)$contact['id'];
                    $label = chat_account_label($contact);
                    $realName = chat_account_real_name($contact);
                    $context = chat_account_context($contact);
                    $emailDisplay = chat_account_email_display($contact);
                    $isOnline = chat_user_is_online($contact['last_chat_activity_at'] ?? null);
                    $presenceLabel = chat_last_active_label($contact['last_chat_activity_at'] ?? null);
                    $searchText = strtolower($label . ' ' . $realName . ' ' . $contact['username'] . ' ' . $contact['email'] . ' ' . $context);
                  ?>
                  <a href="chat.php?with=<?= $contactId ?><?= $chatView !== 'active' ? '&amp;view=' . urlencode($chatView) : '' ?>"
                     class="list-group-item list-group-item-action chat-contact chat-search-item <?= $mode === 'direct' && $contactId === $selectedUserId ? 'active' : '' ?>"
                     data-contact-id="<?= $contactId ?>"
                     data-search="<?= htmlspecialchars($searchText, ENT_QUOTES) ?>">
                    <div class="d-flex align-items-center gap-2">
                      <div class="chat-avatar-wrap">
                        <?php render_chat_avatar($contact); ?>
                        <span class="chat-presence-dot <?= $isOnline ? 'online' : '' ?>" data-presence-dot-for="<?= $contactId ?>" aria-label="<?= htmlspecialchars($presenceLabel, ENT_QUOTES) ?>"></span>
                      </div>
                      <div class="min-w-0 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                          <strong class="text-truncate"><?= htmlspecialchars($label) ?></strong>
                          <span class="badge rounded-pill bg-danger chat-contact-unread <?= (int)$contact['unread_count'] > 0 ? '' : 'd-none' ?>"
                                data-unread-for="<?= $contactId ?>">
                            <?= (int)$contact['unread_count'] > 99 ? '99+' : (int)$contact['unread_count'] ?>
                          </span>
                        </div>
                        <div class="small opacity-75 text-truncate"><span data-presence-label-for="<?= $contactId ?>"><?= htmlspecialchars($presenceLabel) ?></span> · <?= htmlspecialchars($context) ?></div>
                      </div>
                    </div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <section class="chat-category-panel <?= $sidebarCategory === 'groups' ? '' : 'd-none' ?>" data-chat-category-panel="groups">
            <div class="chat-category-header">
              <div>
                <div class="chat-category-title"><i class="bi bi-people-fill"></i> Group Chats</div>
                <div class="chat-category-subtitle">Open an existing group or create a new team conversation.</div>
              </div>
              <?php if ($canChatSend): ?>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                <i class="bi bi-plus-lg"></i> New
              </button>
              <?php endif; ?>
            </div>
            <div class="list-group list-group-flush chat-group-list" id="chatGroupList">
              <?php if (empty($groups)): ?>
                <div class="px-3 py-4 text-center text-muted small">No group chats yet.</div>
              <?php else: ?>
                <?php foreach ($groups as $group): ?>
                  <?php
                    $groupId = (int)$group['id'];
                    $groupName = (string)$group['group_name'];
                    $groupSearch = strtolower($groupName . ' group chat');
                  ?>
                  <a href="chat.php?group=<?= $groupId ?><?= $chatView !== 'active' ? '&amp;view=' . urlencode($chatView) : '' ?>"
                     class="list-group-item list-group-item-action chat-contact chat-search-item <?= $mode === 'group' && $groupId === $requestedGroupId ? 'active' : '' ?>"
                     data-search="<?= htmlspecialchars($groupSearch, ENT_QUOTES) ?>">
                    <div class="d-flex align-items-center gap-2">
                      <div class="chat-avatar chat-group-avatar"><i class="bi bi-people-fill"></i></div>
                      <div class="min-w-0 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                          <strong class="text-truncate"><?= htmlspecialchars($groupName) ?></strong>
                          <span class="badge rounded-pill bg-danger chat-group-unread <?= (int)$group['unread_count'] > 0 ? '' : 'd-none' ?>"
                                data-group-unread="<?= $groupId ?>"><?= (int)$group['unread_count'] > 99 ? '99+' : (int)$group['unread_count'] ?></span>
                        </div>
                        <div class="small opacity-75 text-truncate"><?= (int)$group['member_count'] ?> participants</div>
                      </div>
                    </div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <section class="chat-category-panel <?= $sidebarCategory === 'public' ? '' : 'd-none' ?>" data-chat-category-panel="public">
            <div class="chat-category-header">
              <div>
                <div class="chat-category-title"><i class="bi bi-globe2"></i> Public Chat</div>
                <div class="chat-category-subtitle">A shared conversation visible to all active accounts.</div>
              </div>
            </div>
            <div class="list-group list-group-flush chat-channel-list">
              <a href="chat.php?channel=public"
                 class="list-group-item list-group-item-action chat-contact chat-search-item chat-channel-contact <?= $mode === 'channel' && $selectedChannel === 'public' ? 'active' : '' ?>"
                 data-search="public chat everyone group">
                <div class="d-flex align-items-center gap-2">
                  <div class="chat-avatar chat-channel-avatar"><i class="bi bi-people-fill"></i></div>
                  <div class="min-w-0 flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                      <strong>Open Public Chat</strong>
                      <span class="badge rounded-pill bg-danger chat-channel-unread <?= (int)$channelUnread['public'] > 0 ? '' : 'd-none' ?>"
                            data-channel-unread="public"><?= (int)$channelUnread['public'] > 99 ? '99+' : (int)$channelUnread['public'] ?></span>
                    </div>
                    <div class="small opacity-75 text-truncate">Visible to all active accounts</div>
                  </div>
                </div>
              </a>
            </div>
          </section>

          <section class="chat-category-panel <?= $sidebarCategory === 'announcements' ? '' : 'd-none' ?>" data-chat-category-panel="announcements">
            <div class="chat-category-header">
              <div>
                <div class="chat-category-title"><i class="bi bi-megaphone-fill"></i> Announcements</div>
                <div class="chat-category-subtitle">Official notices sent to everyone in ArgentSphere.</div>
              </div>
            </div>
            <div class="list-group list-group-flush chat-channel-list">
              <a href="chat.php?channel=announcements"
                 class="list-group-item list-group-item-action chat-contact chat-search-item chat-channel-contact <?= $mode === 'channel' && $selectedChannel === 'announcements' ? 'active' : '' ?>"
                 data-search="announcements public notice system admin">
                <div class="d-flex align-items-center gap-2">
                  <div class="chat-avatar chat-channel-avatar"><i class="bi bi-megaphone-fill"></i></div>
                  <div class="min-w-0 flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                      <strong>Open Announcements</strong>
                      <span class="badge rounded-pill bg-danger chat-channel-unread <?= (int)$channelUnread['announcements'] > 0 ? '' : 'd-none' ?>"
                            data-channel-unread="announcements"><?= (int)$channelUnread['announcements'] > 99 ? '99+' : (int)$channelUnread['announcements'] ?></span>
                    </div>
                    <div class="small opacity-75 text-truncate">Everyone is notified of new posts</div>
                  </div>
                </div>
              </a>
            </div>
          </section>
        </div>
      </div>

      <div class="col-lg-8 col-xl-9 d-flex flex-column chat-conversation-panel">
        <div class="p-3 border-bottom d-flex align-items-center gap-2 bg-white chat-conversation-header">
          <?php if ($mode === 'channel'): ?>
            <div class="chat-avatar chat-channel-avatar"><i class="bi <?= $selectedChannel === 'announcements' ? 'bi-megaphone-fill' : 'bi-people-fill' ?>"></i></div>
            <div>
              <div class="fw-semibold"><?= htmlspecialchars(chat_channel_label($selectedChannel)) ?></div>
              <div class="text-muted small">
                <?= $selectedChannel === 'announcements'
                    ? 'Official notices visible to every active ArgentSphere account.'
                    : 'A shared discussion space visible to every active ArgentSphere account.' ?>
              </div>
            </div>
          <?php elseif ($mode === 'group'): ?>
            <div class="chat-avatar chat-group-avatar"><i class="bi bi-people-fill"></i></div>
            <div>
              <div class="fw-semibold"><?= htmlspecialchars($selectedGroup['group_name']) ?></div>
              <div class="text-muted small"><?= (int)$selectedGroup['member_count'] ?> participants · Private group chat</div>
            </div>
          <?php else: ?>
            <?php
              $selectedOnline = chat_user_is_online($selectedContact['last_chat_activity_at'] ?? null);
              $selectedPresence = chat_last_active_label($selectedContact['last_chat_activity_at'] ?? null);
            ?>
            <div class="chat-avatar-wrap">
              <?php render_chat_avatar($selectedContact); ?>
              <span class="chat-presence-dot <?= $selectedOnline ? 'online' : '' ?>" id="conversationPresenceDot"></span>
            </div>
            <div>
              <div class="fw-semibold"><?= htmlspecialchars(chat_account_label($selectedContact)) ?></div>
              <div class="text-muted small"><span id="conversationPresenceLabel"><?= htmlspecialchars($selectedPresence) ?></span> · <?= htmlspecialchars(chat_account_context($selectedContact)) ?></div>
            </div>
          <?php endif; ?>
          <?php if ($chatControlsReady && $canChatSend): ?>
            <div class="ms-auto dropdown">
              <button class="btn btn-light border rounded-circle chat-options-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Conversation options">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow chat-options-menu">
                <li><button class="dropdown-item" type="button" data-chat-control="search"><i class="bi bi-search"></i> Search in conversation</button></li>
                <li><button class="dropdown-item" type="button" data-chat-control="media"><i class="bi bi-images"></i> View media &amp; files</button></li>
                <li><button class="dropdown-item" type="button" data-chat-control="mark_unread"><i class="bi bi-envelope"></i> Mark as unread</button></li>
                <li><hr class="dropdown-divider"></li>
                <li><button class="dropdown-item" type="button" data-chat-control="<?= (int)$conversationPreference['is_muted'] === 1 ? 'unmute' : 'mute' ?>"><i class="bi <?= (int)$conversationPreference['is_muted'] === 1 ? 'bi-bell' : 'bi-bell-slash' ?>"></i> <?= (int)$conversationPreference['is_muted'] === 1 ? 'Unmute notifications' : 'Mute notifications' ?></button></li>
                <?php if ($mode !== 'channel'): ?>
                  <li><button class="dropdown-item" type="button" data-chat-control="<?= (int)$conversationPreference['is_archived'] === 1 ? 'unarchive' : 'archive' ?>"><i class="bi <?= (int)$conversationPreference['is_archived'] === 1 ? 'bi-archive-fill' : 'bi-archive' ?>"></i> <?= (int)$conversationPreference['is_archived'] === 1 ? 'Move to chats' : 'Archive conversation' ?></button></li>
                <?php endif; ?>
                <?php if ($mode === 'direct'): ?>
                  <li><button class="dropdown-item" type="button" data-chat-control="<?= (int)$conversationPreference['is_restricted'] === 1 ? 'unrestrict' : 'restrict' ?>"><i class="bi bi-slash-circle"></i> <?= (int)$conversationPreference['is_restricted'] === 1 ? 'Unrestrict account' : 'Restrict account' ?></button></li>
                  <li><button class="dropdown-item text-danger" type="button" data-chat-control="<?= (int)$conversationPreference['is_blocked'] === 1 ? 'unblock' : 'block' ?>"><i class="bi bi-slash-circle"></i> <?= (int)$conversationPreference['is_blocked'] === 1 ? 'Unblock account' : 'Block account' ?></button></li>
                <?php endif; ?>
                <li><button class="dropdown-item text-danger" type="button" data-chat-control="delete_history"><i class="bi bi-trash"></i> Delete chat history for me</button></li>
                <?php if ($mode === 'group'): ?>
                  <li><hr class="dropdown-divider"></li>
                  <li><button class="dropdown-item text-danger" type="button" data-chat-control="leave_group"><i class="bi bi-box-arrow-right"></i> Leave group chat</button></li>
                <?php endif; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>

        <div class="chat-conversation-search d-none" id="chatConversationSearchBar">
          <i class="bi bi-search"></i>
          <input type="search" class="form-control form-control-sm" id="chatConversationSearchInput" placeholder="Search loaded messages">
          <span class="small text-muted" id="chatConversationSearchCount"></span>
          <button type="button" class="btn btn-sm btn-light" id="chatConversationSearchClose"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="chat-message-area p-3" id="chatMessages" aria-live="polite">
          <div class="text-center text-muted py-5" id="chatLoading">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            Loading messages…
          </div>
        </div>
        <div class="chat-typing-indicator d-none" id="chatTypingIndicator" aria-live="polite">
          <span class="chat-typing-dots"><i></i><i></i><i></i></span>
          <span id="chatTypingText"></span>
        </div>

        <?php if (!$canPost): ?>
          <div class="p-3 border-top bg-white">
            <div class="alert alert-info mb-0 py-2">
              <i class="bi bi-lock"></i>
              <?= !$canChatSend
                  ? 'Limited Access can read Chat conversations but cannot send, react, edit, unsend, create groups, or change conversation settings.'
                  : ($conversationBlocked
                  ? ($conversationBlockedByOther
                      ? 'Direct messaging is unavailable because the other account has blocked this conversation.'
                      : 'This account is blocked. Unblock it from the conversation options before sending messages.')
                  : 'Only System Admin and Admin Receiving can post announcements. All accounts can read them.') ?>
            </div>
          </div>
        <?php else: ?>
          <form id="chatSendForm" class="p-3 border-top bg-white chat-composer" enctype="multipart/form-data">
            <div class="chat-reply-composer d-none" id="chatReplyPreview">
              <div class="min-w-0">
                <strong class="d-block small" id="chatReplyLabel">Replying</strong>
                <span class="small text-muted text-truncate d-block" id="chatReplyText"></span>
              </div>
              <button type="button" class="btn btn-sm btn-link text-muted" id="chatCancelReply" aria-label="Cancel reply"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="chat-ticket-composer d-none" id="chatTicketPreview">
              <div class="chat-ticket-composer-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
              <div class="min-w-0 flex-grow-1">
                <strong class="d-block small" id="chatTicketLabel">Ticket selected</strong>
                <span class="small text-muted text-truncate d-block" id="chatTicketTitle"></span>
              </div>
              <button type="button" class="btn btn-sm btn-link text-muted" id="chatRemoveTicket" aria-label="Remove ticket"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="input-group chat-composer-input">
              <button class="btn btn-outline-secondary" type="button" id="chatEmojiButton" aria-label="Insert emoji"><i class="bi bi-emoji-smile"></i></button>
              <textarea id="chatMessageInput" class="form-control" rows="2" maxlength="4000"
                        placeholder="Type a message…"></textarea>
              <button class="btn btn-primary px-4" type="submit" id="chatSendButton">
                <i class="bi bi-send"></i> <span class="d-none d-sm-inline">Send</span>
              </button>
            </div>
            <div class="chat-emoji-picker d-none" id="chatEmojiPicker" role="group" aria-label="Emoji picker">
              <?php foreach (['😀','😂','😍','👍','❤️','🙏','👏','🎉','✅','📦','🚚','📍'] as $emoji): ?>
                <button type="button" class="chat-emoji-option" data-emoji="<?= htmlspecialchars($emoji, ENT_QUOTES) ?>"><?= htmlspecialchars($emoji) ?></button>
              <?php endforeach; ?>
            </div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <label class="btn btn-outline-secondary btn-sm mb-0" for="chatAttachmentInput">
                  <i class="bi bi-paperclip"></i> Attach File
                </label>
                <input type="file" id="chatAttachmentInput" class="d-none"
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.webp,.txt,.csv,.zip">
                <button type="button" class="btn btn-outline-primary btn-sm" id="chatInsertTicketButton"
                        data-bs-toggle="modal" data-bs-target="#chatTicketModal" <?= !$ticketLinksReady ? 'disabled title="Run the V26 migration first"' : '' ?>>
                  <i class="bi bi-ticket-perforated"></i> Insert Ticket
                </button>
                <span class="small text-muted" id="chatAttachmentName">No file selected</span>
              </div>
              <div class="small text-muted"><span id="chatCharCount">0</span>/4000</div>
            </div>
            <div class="small text-muted mt-1"><i class="bi bi-keyboard"></i> Press Enter to send. Press Alt+Enter for a new line. Maximum file size: 10MB.</div>
            <div class="alert alert-danger py-2 mt-2 mb-0 d-none" id="chatError"></div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="modal fade" id="chatMediaModal" tabindex="-1" aria-labelledby="chatMediaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="chatMediaModalLabel"><i class="bi bi-images me-1"></i> Media &amp; Files</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="chatMediaList"><div class="text-muted text-center py-4">No attachments loaded.</div></div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="chatTicketModal" tabindex="-1" aria-labelledby="chatTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="chatTicketModalLabel"><i class="bi bi-ticket-perforated-fill me-1"></i> Insert a Ticket</h5>
            <div class="small text-muted">Only tickets available to your account can be selected.</div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form class="input-group mb-3" id="chatTicketSearchForm">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="chatTicketSearchInput" placeholder="Ticket number, item, subject, branch, department, or status" autocomplete="off">
            <button class="btn btn-primary" type="submit">Search</button>
          </form>
          <div class="chat-ticket-search-list" id="chatTicketSearchResults">
            <div class="text-muted text-center py-4">Search or choose from your recent accessible tickets.</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if ($canChatSend): ?>
  <div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content">
        <form id="createGroupForm">
          <div class="modal-header">
            <h5 class="modal-title" id="createGroupModalLabel"><i class="bi bi-people-fill me-1"></i> Create Group Chat</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="groupNameInput" class="form-label">Group Name</label>
              <input type="text" id="groupNameInput" class="form-control" maxlength="120" required placeholder="Example: Noma and Billing Coordination">
            </div>
            <div class="mb-2 d-flex justify-content-between align-items-center gap-2">
              <label class="form-label mb-0">Select Participants</label>
              <span class="small text-muted"><span id="selectedParticipantCount">0</span> selected</span>
            </div>
            <div class="border rounded group-participant-list">
              <?php foreach ($contacts as $contact): ?>
                <?php
                  $participantId = (int)$contact['id'];
                  $participantLabel = chat_account_label($contact);
                ?>
                <label class="d-flex align-items-center gap-2 p-2 border-bottom group-participant-option">
                  <input class="form-check-input mt-0 group-participant-checkbox" type="checkbox" value="<?= $participantId ?>">
                  <?php render_chat_avatar($contact, 'chat-message-avatar'); ?>
                  <span class="min-w-0">
                    <strong class="d-block text-truncate"><?= htmlspecialchars($participantLabel) ?></strong>
                    <small class="text-muted d-block text-truncate"><?= htmlspecialchars(chat_account_context($contact)) ?> · <?= htmlspecialchars(chat_account_email_display($contact)) ?></small>
                  </span>
                </label>
              <?php endforeach; ?>
            </div>
            <div class="form-text">You are added to the group automatically. Only selected active accounts can view its messages and files.</div>
            <div class="alert alert-danger py-2 mt-3 mb-0 d-none" id="groupCreateError"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="createGroupButton"><i class="bi bi-plus-circle me-1"></i> Create Group</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php endif; ?>

<?php if ($chatReady): ?>
<script>
(function () {
  'use strict';

  const app = document.getElementById('chatApp');
  if (!app) return;

  // Keep the whole chat card sized to whatever room is left in the
  // viewport (any monitor / window size) so the sidebar and message
  // list scroll independently instead of pushing content off-screen.
  // Only applies at desktop widths, where the sidebar and conversation
  // sit side-by-side; on narrow screens they stack and use their own
  // bounded, independently-scrolling regions instead (see CSS).
  function fitChatShellToViewport() {
    if (window.innerWidth < 992) {
      app.style.height = '';
      return;
    }
    const top = app.getBoundingClientRect().top + window.scrollY;
    const bottomGap = 24;
    const available = window.innerHeight - top - bottomGap;
    const clamped = Math.max(480, Math.min(available, 920));
    app.style.height = clamped + 'px';
  }
  fitChatShellToViewport();
  window.addEventListener('resize', fitChatShellToViewport);
  window.addEventListener('orientationchange', fitChatShellToViewport);
  setTimeout(fitChatShellToViewport, 250);

  const conversationCategorySelect = document.getElementById('chatConversationCategory');
  const sidebarScroll = document.getElementById('chatSidebarScroll');
  const categoryPanels = Array.from(document.querySelectorAll('[data-chat-category-panel]'));

  function showSidebarCategory(category) {
    const validCategory = ['direct', 'groups', 'public', 'announcements'].includes(category) ? category : 'direct';
    categoryPanels.forEach(function (panel) {
      panel.classList.toggle('d-none', panel.dataset.chatCategoryPanel !== validCategory);
    });
    if (sidebarScroll) sidebarScroll.scrollTop = 0;
  }

  if (conversationCategorySelect) {
    conversationCategorySelect.addEventListener('change', function () {
      const category = conversationCategorySelect.value;
      if (category === 'public' || category === 'announcements') {
        window.location.href = 'chat.php?channel=' + encodeURIComponent(category);
        return;
      }
      showSidebarCategory(category);
    });
  }

  const messagesBox = document.getElementById('chatMessages');
  const form = document.getElementById('chatSendForm');
  const input = document.getElementById('chatMessageInput');
  const attachmentInput = document.getElementById('chatAttachmentInput');
  const attachmentName = document.getElementById('chatAttachmentName');
  const sendButton = document.getElementById('chatSendButton');
  const errorBox = document.getElementById('chatError');
  const charCount = document.getElementById('chatCharCount');
  const contactSearch = document.getElementById('chatContactSearch');
  const createGroupForm = document.getElementById('createGroupForm');
  const groupNameInput = document.getElementById('groupNameInput');
  const groupCreateError = document.getElementById('groupCreateError');
  const createGroupButton = document.getElementById('createGroupButton');
  const selectedParticipantCount = document.getElementById('selectedParticipantCount');
  const typingIndicator = document.getElementById('chatTypingIndicator');
  const typingText = document.getElementById('chatTypingText');
  const replyPreview = document.getElementById('chatReplyPreview');
  const replyLabel = document.getElementById('chatReplyLabel');
  const replyText = document.getElementById('chatReplyText');
  const cancelReplyButton = document.getElementById('chatCancelReply');
  const emojiButton = document.getElementById('chatEmojiButton');
  const emojiPicker = document.getElementById('chatEmojiPicker');
  const currentUserId = Number(app.dataset.currentUser);
  const selectedUserId = Number(app.dataset.selectedUser || 0);
  const selectedGroupId = Number(app.dataset.selectedGroup || 0);
  const mode = app.dataset.mode;
  const channel = app.dataset.channel;
  const csrfToken = app.dataset.csrf;
  const controlsReady = app.dataset.controlsReady === '1';
  const conversationSearchBar = document.getElementById('chatConversationSearchBar');
  const conversationSearchInput = document.getElementById('chatConversationSearchInput');
  const conversationSearchCount = document.getElementById('chatConversationSearchCount');
  const conversationSearchClose = document.getElementById('chatConversationSearchClose');
  const mediaList = document.getElementById('chatMediaList');
  const ticketLinksReady = app.dataset.ticketLinksReady === '1';
  const ticketModalElement = document.getElementById('chatTicketModal');
  const ticketSearchForm = document.getElementById('chatTicketSearchForm');
  const ticketSearchInput = document.getElementById('chatTicketSearchInput');
  const ticketSearchResults = document.getElementById('chatTicketSearchResults');
  const ticketPreview = document.getElementById('chatTicketPreview');
  const ticketLabel = document.getElementById('chatTicketLabel');
  const ticketTitle = document.getElementById('chatTicketTitle');
  const removeTicketButton = document.getElementById('chatRemoveTicket');

  let latestMessages = [];
  let fetching = false;
  let payloadSignature = '';
  let replyingTo = null;
  let selectedTicket = null;
  let typingStopTimer = null;
  let lastTypingPingAt = 0;
  let allowedReactions = {
    like: '👍', heart: '❤️', laugh: '😂', wow: '😮', sad: '😢', angry: '😡'
  };

  function attachAvatarFallback(image) {
    if (!image || image.dataset.fallbackReady === '1') return;
    image.dataset.fallbackReady = '1';
    image.addEventListener('error', function () {
      image.classList.add('d-none');
      const fallback = image.parentElement.querySelector('[data-chat-avatar-fallback]');
      if (fallback) fallback.classList.remove('d-none');
    });
  }

  document.querySelectorAll('[data-chat-avatar-image]').forEach(attachAvatarFallback);

  function showError(message) {
    if (!errorBox) return;
    errorBox.textContent = message;
    errorBox.classList.remove('d-none');
  }

  function clearError() {
    if (!errorBox) return;
    errorBox.textContent = '';
    errorBox.classList.add('d-none');
  }

  function appendConversationContext(payload) {
    payload.set('mode', mode);
    if (mode === 'channel') payload.set('channel', channel);
    else if (mode === 'group') payload.set('group_id', String(selectedGroupId));
    else payload.set('recipient_id', String(selectedUserId));
    return payload;
  }

  async function postChatAction(action, values) {
    const payload = appendConversationContext(new URLSearchParams());
    payload.set('action', action);
    payload.set('csrf_token', csrfToken);
    Object.keys(values || {}).forEach(function (key) {
      payload.set(key, String(values[key]));
    });
    const response = await fetch('chat_api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
        'Accept': 'application/json'
      },
      body: payload.toString(),
      cache: 'no-store'
    });
    const data = await response.json();
    if (!response.ok || !data.ok) throw new Error(data.error || 'The chat action could not be completed.');
    return data;
  }

  function avatarElement(url, label) {
    const avatar = document.createElement('div');
    avatar.className = 'chat-avatar chat-message-avatar';
    if (url) {
      const img = document.createElement('img');
      img.src = url;
      img.alt = label || 'Profile picture';
      const fallback = document.createElement('i');
      fallback.className = 'bi bi-person-fill d-none';
      fallback.setAttribute('data-chat-avatar-fallback', '');
      avatar.appendChild(img);
      avatar.appendChild(fallback);
      attachAvatarFallback(img);
    } else {
      const icon = document.createElement('i');
      icon.className = 'bi bi-person-fill';
      avatar.appendChild(icon);
    }
    return avatar;
  }

  function formatFileSize(bytes) {
    const value = Number(bytes || 0);
    if (value < 1024) return value + ' B';
    if (value < 1024 * 1024) return (value / 1024).toFixed(1) + ' KB';
    return (value / (1024 * 1024)).toFixed(1) + ' MB';
  }

  function messagePreview(message) {
    if (message.deleted) return 'This message was unsent.';
    const text = String(message.message || '').trim();
    if (text) return text.length > 140 ? text.slice(0, 140) + '…' : text;
    if (message.attachment_original_name) return 'Attachment: ' + message.attachment_original_name;
    if (message.ticket_reference && message.ticket_reference.ticket_no) return 'Ticket: ' + message.ticket_reference.ticket_no;
    return 'Message';
  }

  function setReply(message) {
    replyingTo = {
      id: Number(message.id),
      sender_label: message.sender_label || 'Message',
      preview: messagePreview(message)
    };
    if (replyLabel) replyLabel.textContent = 'Replying to ' + replyingTo.sender_label;
    if (replyText) replyText.textContent = replyingTo.preview;
    if (replyPreview) replyPreview.classList.remove('d-none');
    if (input) input.focus();
  }

  function clearReply() {
    replyingTo = null;
    if (replyPreview) replyPreview.classList.add('d-none');
    if (replyText) replyText.textContent = '';
  }

  function setSelectedTicket(ticket) {
    selectedTicket = ticket || null;
    if (!selectedTicket) {
      if (ticketPreview) ticketPreview.classList.add('d-none');
      if (ticketLabel) ticketLabel.textContent = 'Ticket selected';
      if (ticketTitle) ticketTitle.textContent = '';
      return;
    }
    if (ticketLabel) ticketLabel.textContent = (selectedTicket.module_label || 'Ticket') + ' · ' + (selectedTicket.ticket_no || '');
    if (ticketTitle) ticketTitle.textContent = [selectedTicket.title, selectedTicket.status].filter(Boolean).join(' · ');
    if (ticketPreview) ticketPreview.classList.remove('d-none');
    const modal = ticketModalElement && window.bootstrap ? bootstrap.Modal.getInstance(ticketModalElement) : null;
    if (modal) modal.hide();
    if (input) input.focus();
  }

  function clearSelectedTicket() {
    setSelectedTicket(null);
  }

  function renderTicketSearchResults(tickets) {
    if (!ticketSearchResults) return;
    ticketSearchResults.innerHTML = '';
    if (!Array.isArray(tickets) || tickets.length === 0) {
      const empty = document.createElement('div');
      empty.className = 'text-muted text-center py-4';
      empty.textContent = 'No accessible tickets matched your search.';
      ticketSearchResults.appendChild(empty);
      return;
    }
    tickets.forEach(function (ticket) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'chat-ticket-search-item';

      const icon = document.createElement('span');
      icon.className = 'chat-ticket-search-icon';
      icon.innerHTML = '<i class="bi bi-ticket-perforated-fill"></i>';

      const copy = document.createElement('span');
      copy.className = 'min-w-0 flex-grow-1 text-start';
      const heading = document.createElement('span');
      heading.className = 'd-flex flex-wrap align-items-center gap-2';
      const number = document.createElement('strong');
      number.textContent = ticket.ticket_no || 'Ticket';
      const module = document.createElement('span');
      module.className = 'badge text-bg-light border';
      module.textContent = ticket.module_label || ticket.type || 'Ticket';
      heading.appendChild(number);
      heading.appendChild(module);
      const title = document.createElement('span');
      title.className = 'd-block text-truncate mt-1';
      title.textContent = ticket.title || 'No title';
      const meta = document.createElement('small');
      meta.className = 'd-block text-muted text-truncate mt-1';
      meta.textContent = [ticket.subtitle, ticket.status].filter(Boolean).join(' · ');
      copy.appendChild(heading);
      copy.appendChild(title);
      copy.appendChild(meta);

      const add = document.createElement('span');
      add.className = 'chat-ticket-search-add';
      add.innerHTML = '<i class="bi bi-plus-lg"></i>';
      button.appendChild(icon);
      button.appendChild(copy);
      button.appendChild(add);
      button.addEventListener('click', function () { setSelectedTicket(ticket); });
      ticketSearchResults.appendChild(button);
    });
  }

  async function loadTicketSearch(query) {
    if (!ticketLinksReady || !ticketSearchResults) return;
    ticketSearchResults.innerHTML = '<div class="text-muted text-center py-4"><span class="spinner-border spinner-border-sm me-2"></span>Loading accessible tickets…</div>';
    try {
      const response = await fetch('chat_api.php?action=ticket_search&q=' + encodeURIComponent(query || ''), {
        headers: { 'Accept': 'application/json' }, cache: 'no-store'
      });
      const data = await response.json();
      if (!response.ok || !data.ok) throw new Error(data.error || 'Unable to load tickets.');
      renderTicketSearchResults(data.tickets || []);
    } catch (error) {
      ticketSearchResults.innerHTML = '';
      const notice = document.createElement('div');
      notice.className = 'alert alert-danger mb-0';
      notice.textContent = error.message;
      ticketSearchResults.appendChild(notice);
    }
  }

  function renderReplyPreview(message) {
    if (!message.reply_preview) return null;
    const reply = document.createElement('button');
    reply.type = 'button';
    reply.className = 'chat-reply-reference';
    reply.innerHTML = '<strong></strong><span></span>';
    reply.querySelector('strong').textContent = message.reply_preview.sender_label || 'Message';
    reply.querySelector('span').textContent = message.reply_preview.preview || 'Message';
    reply.addEventListener('click', function () {
      const target = document.querySelector('[data-message-id="' + Number(message.reply_preview.id) + '"]');
      if (!target) return;
      target.scrollIntoView({ behavior: 'smooth', block: 'center' });
      target.classList.add('chat-message-highlight');
      setTimeout(function () { target.classList.remove('chat-message-highlight'); }, 1400);
    });
    return reply;
  }

  async function startEdit(message, body, actions) {
    if (document.querySelector('.chat-edit-box')) return;
    const editor = document.createElement('div');
    editor.className = 'chat-edit-box';

    const textarea = document.createElement('textarea');
    textarea.className = 'form-control form-control-sm';
    textarea.rows = 3;
    textarea.maxLength = 4000;
    textarea.value = message.message || '';

    const buttons = document.createElement('div');
    buttons.className = 'd-flex justify-content-end gap-2 mt-2';
    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'btn btn-sm btn-outline-secondary';
    cancel.textContent = 'Cancel';
    const save = document.createElement('button');
    save.type = 'button';
    save.className = 'btn btn-sm btn-light';
    save.textContent = 'Save Edit';

    buttons.appendChild(cancel);
    buttons.appendChild(save);
    editor.appendChild(textarea);
    editor.appendChild(buttons);
    body.classList.add('d-none');
    actions.classList.add('d-none');
    body.parentNode.insertBefore(editor, body.nextSibling);
    textarea.focus();

    function cancelEdit() {
      editor.remove();
      body.classList.remove('d-none');
      actions.classList.remove('d-none');
    }
    cancel.addEventListener('click', cancelEdit);

    save.addEventListener('click', async function () {
      const newMessage = textarea.value.trim();
      if (!newMessage) {
        showError('The edited message cannot be empty.');
        return;
      }
      save.disabled = true;
      try {
        await postChatAction('edit', { message_id: message.id, message: newMessage });
        payloadSignature = '';
        await loadMessages(false);
      } catch (error) {
        showError(error.message);
        save.disabled = false;
      }
    });
  }

  async function reactToMessage(messageId, reaction) {
    try {
      await postChatAction('react', { message_id: messageId, reaction: reaction });
      payloadSignature = '';
      await loadMessages(false);
    } catch (error) {
      showError(error.message);
    }
  }

  async function unsendMessage(messageId) {
    if (!window.confirm('Unsend this message for everyone in this conversation?')) return;
    try {
      await postChatAction('unsend', { message_id: messageId });
      payloadSignature = '';
      if (replyingTo && replyingTo.id === Number(messageId)) clearReply();
      await loadMessages(false);
    } catch (error) {
      showError(error.message);
    }
  }

  function closeReactionPickers(except) {
    document.querySelectorAll('.chat-reaction-picker').forEach(function (picker) {
      if (picker !== except) picker.classList.add('d-none');
    });
  }

  function makeActionButton(iconClass, label, handler, extraClass) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'chat-action-button ' + (extraClass || '');
    button.innerHTML = '<i class="bi ' + iconClass + '"></i><span>' + label + '</span>';
    button.addEventListener('click', handler);
    return button;
  }

  function formatMessage(message) {
    const mine = Number(message.sender_id) === currentUserId;
    const wrapper = document.createElement('div');
    wrapper.className = 'chat-message-row ' + (mine ? 'mine' : 'theirs') + (message.deleted ? ' deleted' : '');
    wrapper.dataset.messageId = message.id;

    const avatar = avatarElement(message.profile_picture_url, message.sender_label);
    const bubble = document.createElement('div');
    bubble.className = 'chat-bubble';

    if (mode === 'channel' || mode === 'group') {
      const sender = document.createElement('div');
      sender.className = 'chat-message-sender';
      sender.textContent = message.sender_label + ' · ' + message.sender_context;
      bubble.appendChild(sender);
    }

    const replyReference = renderReplyPreview(message);
    if (replyReference) bubble.appendChild(replyReference);

    const body = document.createElement('div');
    body.className = 'chat-message-text';
    body.textContent = message.message || '';
    if (message.deleted) body.classList.add('chat-unsent-message');
    if (!message.message) body.classList.add('d-none');
    bubble.appendChild(body);

    if (!message.deleted && message.ticket_reference && message.ticket_reference.url) {
      const reference = message.ticket_reference;
      const ticket = document.createElement('a');
      ticket.className = 'chat-ticket-card';
      ticket.href = reference.url;
      ticket.title = 'Open ' + (reference.ticket_no || 'ticket');

      const ticketIcon = document.createElement('span');
      ticketIcon.className = 'chat-ticket-card-icon';
      ticketIcon.innerHTML = '<i class="bi bi-ticket-perforated-fill"></i>';

      const ticketCopy = document.createElement('span');
      ticketCopy.className = 'min-w-0 flex-grow-1';
      const ticketTop = document.createElement('span');
      ticketTop.className = 'd-flex flex-wrap align-items-center gap-2';
      const ticketNumber = document.createElement('strong');
      ticketNumber.textContent = reference.ticket_no || 'Ticket';
      const ticketModule = document.createElement('span');
      ticketModule.className = 'chat-ticket-module';
      ticketModule.textContent = reference.module_label || 'Ticket';
      ticketTop.appendChild(ticketNumber);
      ticketTop.appendChild(ticketModule);
      const ticketName = document.createElement('span');
      ticketName.className = 'chat-ticket-card-title';
      ticketName.textContent = reference.title || 'Open ticket details';
      ticketCopy.appendChild(ticketTop);
      ticketCopy.appendChild(ticketName);

      const openIcon = document.createElement('i');
      openIcon.className = 'bi bi-arrow-up-right-circle-fill chat-ticket-open-icon';
      ticket.appendChild(ticketIcon);
      ticket.appendChild(ticketCopy);
      ticket.appendChild(openIcon);
      bubble.appendChild(ticket);
    }

    if (message.attachment_download_url) {
      const file = document.createElement('a');
      file.className = 'chat-file-card';
      file.href = message.attachment_download_url;
      const icon = document.createElement('i');
      icon.className = 'bi bi-file-earmark-arrow-down-fill';
      const details = document.createElement('span');
      const name = document.createElement('strong');
      name.textContent = message.attachment_original_name || 'Attachment';
      const size = document.createElement('small');
      size.textContent = formatFileSize(message.attachment_size);
      details.appendChild(name);
      details.appendChild(size);
      file.appendChild(icon);
      file.appendChild(details);
      bubble.appendChild(file);
    }

    if (!message.deleted && Array.isArray(message.reactions) && message.reactions.length) {
      const reactions = document.createElement('div');
      reactions.className = 'chat-reaction-summary';
      message.reactions.forEach(function (reaction) {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'chat-reaction-chip' + (reaction.mine ? ' mine' : '');
        chip.title = reaction.mine ? 'Remove your reaction' : 'React with ' + reaction.emoji;
        chip.textContent = reaction.emoji + ' ' + Number(reaction.count || 0);
        chip.addEventListener('click', function () {
          reactToMessage(message.id, reaction.reaction);
        });
        reactions.appendChild(chip);
      });
      bubble.appendChild(reactions);
    }

    const meta = document.createElement('div');
    meta.className = 'chat-message-meta';
    const time = document.createElement('span');
    time.className = 'chat-message-time';
    time.textContent = message.created_display;
    meta.appendChild(time);

    if (message.edited_display && !message.deleted) {
      const edited = document.createElement('span');
      edited.className = 'chat-edited-label';
      edited.title = 'Edited on ' + message.edited_display;
      edited.textContent = 'Edited';
      meta.appendChild(edited);
    }

    if (message.seen_display) {
      const seen = document.createElement('span');
      seen.className = 'chat-seen-label';
      seen.textContent = message.seen_display;
      meta.appendChild(seen);
    }

    const actions = document.createElement('span');
    actions.className = 'chat-message-actions';
    if (!message.deleted) {
      actions.appendChild(makeActionButton('bi-reply-fill', 'Reply', function () { setReply(message); }));

      const reactionWrap = document.createElement('span');
      reactionWrap.className = 'chat-reaction-action';
      const picker = document.createElement('span');
      picker.className = 'chat-reaction-picker d-none';
      Object.keys(allowedReactions).forEach(function (key) {
        const option = document.createElement('button');
        option.type = 'button';
        option.title = key;
        option.textContent = allowedReactions[key];
        option.addEventListener('click', function (event) {
          event.stopPropagation();
          picker.classList.add('d-none');
          reactToMessage(message.id, key);
        });
        picker.appendChild(option);
      });
      const reactButton = makeActionButton('bi-emoji-smile', 'React', function (event) {
        event.stopPropagation();
        const willOpen = picker.classList.contains('d-none');
        closeReactionPickers(picker);
        picker.classList.toggle('d-none', !willOpen);
      });
      reactionWrap.appendChild(reactButton);
      reactionWrap.appendChild(picker);
      actions.appendChild(reactionWrap);

      if (message.can_edit) {
        actions.appendChild(makeActionButton('bi-pencil-square', 'Edit', function () {
          startEdit(message, body, actions);
        }));
      }
      if (message.can_delete) {
        actions.appendChild(makeActionButton('bi-trash', 'Unsend', function () {
          unsendMessage(message.id);
        }, 'chat-unsend-button'));
      }
    }
    meta.appendChild(actions);
    bubble.appendChild(meta);

    if (mine) {
      wrapper.appendChild(bubble);
      wrapper.appendChild(avatar);
    } else {
      wrapper.appendChild(avatar);
      wrapper.appendChild(bubble);
    }
    return wrapper;
  }

  function renderMessages(messages, forceScroll) {
    latestMessages = Array.isArray(messages) ? messages.slice() : [];
    const wasNearBottom = messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 120;
    messagesBox.innerHTML = '';
    if (!messages.length) {
      const empty = document.createElement('div');
      empty.className = 'text-center text-muted py-5 chat-empty-message';
      empty.innerHTML = '<i class="bi bi-chat-square-text fs-2"></i><div class="mt-2">No messages yet. Start the conversation.</div>';
      messagesBox.appendChild(empty);
      return;
    }
    messages.forEach(function (message) {
      messagesBox.appendChild(formatMessage(message));
    });
    if (forceScroll || wasNearBottom) messagesBox.scrollTop = messagesBox.scrollHeight;
  }

  function searchConversation() {
    if (!conversationSearchInput || !messagesBox) return;
    const query = conversationSearchInput.value.trim().toLowerCase();
    let matches = 0;
    messagesBox.querySelectorAll('.chat-message-row').forEach(function (row) {
      const visible = query === '' || row.textContent.toLowerCase().includes(query);
      row.classList.toggle('d-none', !visible);
      if (visible && query !== '') matches += 1;
    });
    if (conversationSearchCount) conversationSearchCount.textContent = query === '' ? '' : matches + ' match' + (matches === 1 ? '' : 'es');
  }

  function openConversationSearch() {
    if (!conversationSearchBar || !conversationSearchInput) return;
    conversationSearchBar.classList.remove('d-none');
    conversationSearchInput.focus();
    searchConversation();
  }

  function closeConversationSearch() {
    if (!conversationSearchBar || !conversationSearchInput) return;
    conversationSearchInput.value = '';
    conversationSearchBar.classList.add('d-none');
    searchConversation();
  }

  function buildMediaList() {
    if (!mediaList) return;
    const attachments = latestMessages.filter(function (message) {
      return !message.deleted && message.attachment_url && message.attachment_original_name;
    });
    mediaList.innerHTML = '';
    if (!attachments.length) {
      mediaList.innerHTML = '<div class="text-muted text-center py-4"><i class="bi bi-paperclip fs-3"></i><div class="mt-2">No media or files are available in the loaded conversation.</div></div>';
      return;
    }
    const list = document.createElement('div');
    list.className = 'list-group list-group-flush';
    attachments.forEach(function (message) {
      const link = document.createElement('a');
      link.href = message.attachment_url;
      link.className = 'list-group-item list-group-item-action d-flex align-items-center gap-3';
      link.innerHTML = '<span class="chat-media-icon"><i class="bi bi-file-earmark-arrow-down"></i></span><span class="min-w-0 flex-grow-1"><strong class="d-block text-truncate"></strong><small class="text-muted"></small></span><i class="bi bi-download"></i>';
      link.querySelector('strong').textContent = message.attachment_original_name;
      link.querySelector('small').textContent = (message.sender_label || 'Account') + ' · ' + (message.created_display || '') + ' · ' + formatFileSize(message.attachment_size || 0);
      list.appendChild(link);
    });
    mediaList.appendChild(list);
  }

  async function runConversationControl(operation) {
    if (!controlsReady) return;
    const confirmations = {
      delete_history: 'Delete the loaded chat history from your view? This does not delete messages for other participants.',
      restrict: 'Restrict this account? The chat will move to Restricted Chats, notifications will be muted, and read activity will be hidden.',
      block: 'Block this account? Neither side can send direct messages until you unblock the account.',
      leave_group: 'Leave this group chat? You will lose access to its messages and files.'
    };
    if (confirmations[operation] && !window.confirm(confirmations[operation])) return;

    try {
      if (operation === 'leave_group') {
        await postChatAction('leave_group', {});
        window.location.href = 'chat.php';
        return;
      }
      await postChatAction('conversation_action', { operation: operation });
      if (operation === 'mark_unread') {
        window.location.href = 'chat.php';
        return;
      }
      if (['archive','restrict','block','delete_history'].includes(operation)) {
        window.location.href = 'chat.php';
        return;
      }
      window.location.reload();
    } catch (error) {
      showError(error.message);
    }
  }

  function updateTypingIndicator(labels) {
    if (!typingIndicator || !typingText) return;
    const names = Array.isArray(labels) ? labels.filter(Boolean) : [];
    if (!names.length) {
      typingIndicator.classList.add('d-none');
      typingText.textContent = '';
      return;
    }
    if (names.length === 1) typingText.textContent = names[0] + ' is typing…';
    else if (names.length === 2) typingText.textContent = names[0] + ' and ' + names[1] + ' are typing…';
    else typingText.textContent = names[0] + ', ' + names[1] + ' and others are typing…';
    typingIndicator.classList.remove('d-none');
  }

  function updateConversationPresence(presence) {
    if (mode !== 'direct' || !presence) return;
    const label = document.getElementById('conversationPresenceLabel');
    const dot = document.getElementById('conversationPresenceDot');
    if (label) label.textContent = presence.label || 'Offline';
    if (dot) dot.classList.toggle('online', Boolean(presence.online));
  }

  async function loadMessages(forceScroll) {
    if (fetching) return;
    fetching = true;
    try {
      let url = 'chat_api.php?action=messages&mode=direct&with=' + selectedUserId;
      if (mode === 'channel') {
        url = 'chat_api.php?action=messages&mode=channel&channel=' + encodeURIComponent(channel);
      } else if (mode === 'group') {
        url = 'chat_api.php?action=messages&mode=group&group_id=' + selectedGroupId;
      }
      const response = await fetch(url, {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      const data = await response.json();
      if (!response.ok || !data.ok) throw new Error(data.error || 'Unable to load messages.');

      if (data.allowed_reactions && typeof data.allowed_reactions === 'object') {
        allowedReactions = data.allowed_reactions;
      }
      const signature = JSON.stringify(data.messages);
      if (signature !== payloadSignature) {
        renderMessages(data.messages, Boolean(forceScroll) || payloadSignature === '');
        payloadSignature = signature;
      }
      updateTypingIndicator(data.typing_labels || []);
      updateConversationPresence(data.conversation_presence || null);

      updateHeaderChatBadge(Number(data.total_unread || 0));
      if (mode === 'direct') updateContactUnread(selectedUserId, 0);
      if (mode === 'channel') updateChannelUnread(channel, 0);
      if (mode === 'group') updateGroupUnread(selectedGroupId, 0);
      Object.keys(data.channel_unread || {}).forEach(function (name) {
        if (!(mode === 'channel' && name === channel)) updateChannelUnread(name, Number(data.channel_unread[name] || 0));
      });
      Object.keys(data.group_unread || {}).forEach(function (groupId) {
        if (!(mode === 'group' && Number(groupId) === selectedGroupId)) updateGroupUnread(Number(groupId), Number(data.group_unread[groupId] || 0));
      });
      clearError();
    } catch (error) {
      if (payloadSignature === '') messagesBox.innerHTML = '<div class="alert alert-danger">' + escapeHtml(error.message) + '</div>';
    } finally {
      fetching = false;
    }
  }

  async function refreshContactCounts() {
    try {
      const response = await fetch('chat_api.php?action=contacts', {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      const data = await response.json();
      if (!response.ok || !data.ok) return;
      Object.keys(data.unread_by_user || {}).forEach(function (userId) {
        if (!(mode === 'direct' && Number(userId) === selectedUserId)) updateContactUnread(Number(userId), Number(data.unread_by_user[userId] || 0));
      });
      Object.keys(data.presence_by_user || {}).forEach(function (userId) {
        updateContactPresence(Number(userId), data.presence_by_user[userId]);
      });
      Object.keys(data.channel_unread || {}).forEach(function (name) {
        if (!(mode === 'channel' && name === channel)) updateChannelUnread(name, Number(data.channel_unread[name] || 0));
      });
      Object.keys(data.group_unread || {}).forEach(function (groupId) {
        if (!(mode === 'group' && Number(groupId) === selectedGroupId)) updateGroupUnread(Number(groupId), Number(data.group_unread[groupId] || 0));
      });
      updateHeaderChatBadge(Number(data.total_unread || 0));
    } catch (error) {
      // The next polling cycle retries automatically.
    }
  }

  function updateContactUnread(userId, count) {
    const badge = document.querySelector('[data-unread-for="' + userId + '"]');
    if (!badge) return;
    badge.textContent = count > 99 ? '99+' : String(count);
    badge.classList.toggle('d-none', count <= 0);
  }

  function updateContactPresence(userId, presence) {
    if (!presence) return;
    const dot = document.querySelector('[data-presence-dot-for="' + userId + '"]');
    const label = document.querySelector('[data-presence-label-for="' + userId + '"]');
    if (dot) {
      dot.classList.toggle('online', Boolean(presence.online));
      dot.setAttribute('aria-label', presence.label || 'Offline');
    }
    if (label) label.textContent = presence.label || 'Offline';
    if (mode === 'direct' && Number(userId) === selectedUserId) updateConversationPresence(presence);
  }

  function updateChannelUnread(name, count) {
    const badge = document.querySelector('[data-channel-unread="' + name + '"]');
    if (!badge) return;
    badge.textContent = count > 99 ? '99+' : String(count);
    badge.classList.toggle('d-none', count <= 0);
  }

  function updateGroupUnread(groupId, count) {
    const badge = document.querySelector('[data-group-unread="' + groupId + '"]');
    if (!badge) return;
    badge.textContent = count > 99 ? '99+' : String(count);
    badge.classList.toggle('d-none', count <= 0);
  }

  function updateHeaderChatBadge(count) {
    [document.getElementById('headerChatUnread'), document.getElementById('mobileChatUnread')].forEach(function (badge) {
      if (!badge) return;
      badge.textContent = count > 99 ? '99+' : String(count);
      badge.classList.toggle('d-none', count <= 0);
    });
  }

  function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value;
    return div.innerHTML;
  }

  function sendTyping(isTyping) {
    if (!form) return;
    const now = Date.now();
    if (isTyping && now - lastTypingPingAt < 1600) return;
    if (isTyping) lastTypingPingAt = now;
    postChatAction('typing', { is_typing: isTyping ? 1 : 0 }).catch(function () {});
  }

  if (removeTicketButton) removeTicketButton.addEventListener('click', clearSelectedTicket);

  if (ticketSearchForm) {
    ticketSearchForm.addEventListener('submit', function (event) {
      event.preventDefault();
      loadTicketSearch(ticketSearchInput ? ticketSearchInput.value.trim() : '');
    });
  }

  if (ticketModalElement) {
    ticketModalElement.addEventListener('shown.bs.modal', function () {
      if (ticketSearchInput) ticketSearchInput.focus();
      loadTicketSearch(ticketSearchInput ? ticketSearchInput.value.trim() : '');
    });
  }

  if (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const message = input.value.trim();
      const file = attachmentInput.files[0] || null;
      if (!message && !file && !selectedTicket) return;

      clearError();
      sendButton.disabled = true;
      try {
        const payload = appendConversationContext(new FormData());
        payload.set('action', 'send');
        payload.set('message', message);
        payload.set('csrf_token', csrfToken);
        payload.set('reply_to_message_id', replyingTo ? String(replyingTo.id) : '0');
        if (selectedTicket) {
          payload.set('ticket_type', selectedTicket.type);
          payload.set('ticket_id', String(selectedTicket.id));
        }
        if (file) payload.set('attachment', file);

        const response = await fetch('chat_api.php', {
          method: 'POST',
          headers: { 'Accept': 'application/json' },
          body: payload,
          cache: 'no-store'
        });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.error || 'Unable to send the message.');

        input.value = '';
        attachmentInput.value = '';
        attachmentName.textContent = 'No file selected';
        charCount.textContent = '0';
        clearReply();
        clearSelectedTicket();
        sendTyping(false);
        payloadSignature = '';
        await loadMessages(true);
        input.focus();
      } catch (error) {
        showError(error.message);
      } finally {
        sendButton.disabled = false;
      }
    });

    input.addEventListener('input', function () {
      charCount.textContent = String(input.value.length);
      if (input.value.trim()) {
        sendTyping(true);
        clearTimeout(typingStopTimer);
        typingStopTimer = setTimeout(function () { sendTyping(false); }, 2400);
      } else {
        clearTimeout(typingStopTimer);
        sendTyping(false);
      }
    });

    input.addEventListener('keydown', function (event) {
      if (event.key !== 'Enter' || event.isComposing || event.repeat) return;

      if (event.altKey) {
        event.preventDefault();
        const start = typeof input.selectionStart === 'number' ? input.selectionStart : input.value.length;
        const end = typeof input.selectionEnd === 'number' ? input.selectionEnd : start;
        input.setRangeText('\n', start, end, 'end');
        input.dispatchEvent(new Event('input', { bubbles: true }));
        return;
      }

      if (event.shiftKey || event.ctrlKey || event.metaKey) return;
      event.preventDefault();
      form.requestSubmit();
    });

    input.addEventListener('blur', function () {
      clearTimeout(typingStopTimer);
      sendTyping(false);
    });

    attachmentInput.addEventListener('change', function () {
      const file = attachmentInput.files[0];
      attachmentName.textContent = file ? file.name : 'No file selected';
    });
  }

  if (cancelReplyButton) cancelReplyButton.addEventListener('click', clearReply);

  if (emojiButton && emojiPicker && input) {
    emojiButton.addEventListener('click', function (event) {
      event.stopPropagation();
      emojiPicker.classList.toggle('d-none');
    });
    emojiPicker.querySelectorAll('[data-emoji]').forEach(function (button) {
      button.addEventListener('click', function () {
        const emoji = button.dataset.emoji || '';
        const start = input.selectionStart;
        const end = input.selectionEnd;
        input.setRangeText(emoji, start, end, 'end');
        input.dispatchEvent(new Event('input'));
        input.focus();
      });
    });
  }

  function filterSelectedCategory() {
    const query = contactSearch ? contactSearch.value.trim().toLowerCase() : '';
    const selectedCategory = conversationCategorySelect ? conversationCategorySelect.value : 'direct';
    document.querySelectorAll('.chat-search-item').forEach(function (item) {
      item.classList.remove('d-none');
    });
    const activePanel = document.querySelector('[data-chat-category-panel="' + selectedCategory + '"]');
    if (!activePanel) return;
    activePanel.querySelectorAll('.chat-search-item').forEach(function (item) {
      item.classList.toggle('d-none', query !== '' && !String(item.dataset.search || '').includes(query));
    });
  }

  if (contactSearch) contactSearch.addEventListener('input', filterSelectedCategory);
  if (conversationCategorySelect) conversationCategorySelect.addEventListener('change', filterSelectedCategory);

  document.querySelectorAll('[data-chat-control]').forEach(function (button) {
    button.addEventListener('click', function () {
      const operation = button.dataset.chatControl || '';
      if (operation === 'search') {
        openConversationSearch();
        return;
      }
      if (operation === 'media') {
        buildMediaList();
        const modalElement = document.getElementById('chatMediaModal');
        if (modalElement && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modalElement).show();
        return;
      }
      runConversationControl(operation);
    });
  });

  if (conversationSearchInput) conversationSearchInput.addEventListener('input', searchConversation);
  if (conversationSearchClose) conversationSearchClose.addEventListener('click', closeConversationSearch);

  document.addEventListener('click', function (event) {
    if (emojiPicker && emojiButton && !emojiPicker.contains(event.target) && !emojiButton.contains(event.target)) emojiPicker.classList.add('d-none');
    if (!event.target.closest('.chat-reaction-action')) closeReactionPickers();
  });

  document.querySelectorAll('.group-participant-checkbox').forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
      selectedParticipantCount.textContent = String(document.querySelectorAll('.group-participant-checkbox:checked').length);
    });
  });

  if (createGroupForm) {
    createGroupForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      groupCreateError.classList.add('d-none');
      const checked = Array.from(document.querySelectorAll('.group-participant-checkbox:checked'));
      const payload = new URLSearchParams();
      payload.set('action', 'create_group');
      payload.set('group_name', groupNameInput.value.trim());
      payload.set('csrf_token', csrfToken);
      checked.forEach(function (checkbox) { payload.append('participant_ids[]', checkbox.value); });

      createGroupButton.disabled = true;
      try {
        const response = await fetch('chat_api.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            'Accept': 'application/json'
          },
          body: payload.toString(),
          cache: 'no-store'
        });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.error || 'Unable to create the group chat.');
        window.location.href = 'chat.php?group=' + Number(data.group_id);
      } catch (error) {
        groupCreateError.textContent = error.message;
        groupCreateError.classList.remove('d-none');
        createGroupButton.disabled = false;
      }
    });
  }

  loadMessages(true);
  setInterval(function () { loadMessages(false); }, 3000);
  setInterval(refreshContactCounts, 6000);
})();
</script>
<?php endif; ?>

<style>
.chat-view-tabs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.35rem}
.chat-view-tabs a{display:flex;flex-direction:column;align-items:center;gap:.15rem;padding:.4rem .2rem;border-radius:.55rem;text-decoration:none;color:#64748b;font-size:.66rem;font-weight:700;text-align:center}
.chat-view-tabs a:hover,.chat-view-tabs a.active{background:#eaf2ff;color:#0d6efd}
.chat-options-button{width:38px;height:38px;display:grid;place-items:center;padding:0}
.chat-options-menu{min-width:245px}
.chat-options-menu .dropdown-item{display:flex;align-items:center;gap:.65rem;padding:.58rem .9rem;font-size:.86rem}
.chat-conversation-search{display:flex;align-items:center;gap:.55rem;padding:.55rem .8rem;border-bottom:1px solid #e8edf4;background:#f8fafc}
.chat-conversation-search .form-control{border:0;background:transparent;box-shadow:none}
.chat-media-icon{width:38px;height:38px;border-radius:.65rem;background:#eaf2ff;color:#0d6efd;display:grid;place-items:center;font-size:1.05rem}
.chat-group-avatar{background:#ede9fe;color:#6f42c1}
.chat-contact.active .chat-group-avatar{background:rgba(255,255,255,.2);color:#fff}
.chat-shell{display:flex;flex-direction:column}
.chat-shell>.row{min-height:0}
.chat-search-panel,.chat-view-tabs{flex:0 0 auto}
.chat-sidebar-scroll{overflow-y:auto;overflow-x:hidden;-webkit-overflow-scrolling:touch;background:#fff}
.chat-category-picker .form-select{font-weight:700;color:#334155;background-color:#fff;border-color:#d8e2ef}
.chat-category-picker .form-select:focus{border-color:#86b7fe;box-shadow:0 0 0 .18rem rgba(13,110,253,.12)}
.chat-category-panel{min-height:100%}
.chat-category-header{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:1rem;border-bottom:1px solid #e8edf4;background:linear-gradient(180deg,#fff 0%,#f8fbff 100%)}
.chat-category-title{display:flex;align-items:center;gap:.45rem;color:#1e293b;font-size:.84rem;font-weight:800;text-transform:uppercase;letter-spacing:.035em}
.chat-category-title i{color:#0d6efd}
.chat-category-subtitle{margin-top:.2rem;color:#64748b;font-size:.72rem;line-height:1.35}
.chat-group-list{overflow:visible}
.chat-contact-list{overflow:visible}
.chat-conversation-panel .chat-conversation-header{flex:0 0 auto}
.chat-conversation-panel .chat-message-area{overflow-y:auto}
.chat-conversation-panel .chat-composer,.chat-conversation-panel .chat-typing-indicator{flex:0 0 auto}
@media(min-width:992px){
  .chat-shell{height:clamp(480px,calc(100vh - 230px),920px)}
  .chat-shell>.row{flex:1 1 auto;height:100%}
  .chat-shell>.row>[class*="col-"]{height:100%}
  .chat-contact-panel{display:flex;flex-direction:column;height:100%;min-height:0}
  .chat-sidebar-scroll{flex:1 1 auto;min-height:0}
  .chat-conversation-panel{height:100%;min-height:0}
  .chat-conversation-panel .chat-message-area{flex:1 1 auto;min-height:0}
}
@media(max-width:991.98px){
  .chat-shell{height:auto!important}
  .chat-contact-panel{display:flex;flex-direction:column}
  .chat-sidebar-scroll{max-height:44vh}
  .chat-conversation-panel .chat-message-area{max-height:56vh}
}
.group-participant-list{max-height:360px;overflow-y:auto}
.group-participant-option{cursor:pointer}
.group-participant-option:last-child{border-bottom:0!important}
.group-participant-option:hover{background:#f8f9fa}
.chat-avatar-wrap{position:relative;display:inline-flex;flex:0 0 auto}
.chat-presence-dot{position:absolute;right:-1px;bottom:-1px;width:11px;height:11px;border-radius:50%;background:#adb5bd;border:2px solid #fff;box-shadow:0 0 0 1px rgba(15,23,42,.06)}
.chat-presence-dot.online{background:#22c55e}
.chat-contact.active .chat-presence-dot{border-color:#0d6efd}
.chat-conversation-header .chat-presence-dot{width:12px;height:12px}
.chat-bubble{position:relative}
.chat-message-row{transition:background .25s ease,border-radius .25s ease}
.chat-message-highlight{background:rgba(13,110,253,.12);border-radius:16px}
.chat-reply-reference{width:100%;display:flex;flex-direction:column;text-align:left;border:0;border-left:3px solid currentColor;border-radius:8px;background:rgba(255,255,255,.14);color:inherit;padding:.4rem .55rem;margin-bottom:.5rem;opacity:.9}
.chat-message-row.theirs .chat-reply-reference{background:#f1f5f9}
.chat-reply-reference strong{font-size:.72rem;line-height:1.2}
.chat-reply-reference span{font-size:.74rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:430px}
.chat-unsent-message{font-style:italic;opacity:.72}
.chat-message-row.deleted .chat-bubble{filter:saturate(.55)}
.chat-message-actions{display:inline-flex;align-items:center;gap:.35rem;position:relative}
.chat-action-button{display:inline-flex;align-items:center;gap:.2rem;border:0;background:transparent;color:inherit;font-size:.68rem;line-height:1;padding:2px 3px;text-decoration:none;opacity:.72}
.chat-action-button:hover{opacity:1;text-decoration:underline}
.chat-message-row.mine .chat-action-button{color:#fff}
.chat-message-row.theirs .chat-action-button{color:#475569}
.chat-unsend-button:hover{color:#dc3545!important}
.chat-reaction-action{position:relative;display:inline-flex}
.chat-reaction-picker{position:absolute;z-index:20;bottom:calc(100% + 7px);left:50%;transform:translateX(-50%);display:flex;gap:.18rem;padding:.35rem;border-radius:999px;background:#fff;box-shadow:0 10px 30px rgba(15,23,42,.2);border:1px solid #e2e8f0;white-space:nowrap}
.chat-reaction-picker button{border:0;background:transparent;border-radius:50%;width:31px;height:31px;font-size:1.05rem;line-height:1}
.chat-reaction-picker button:hover{background:#eef2ff;transform:scale(1.12)}
.chat-reaction-summary{display:flex;flex-wrap:wrap;gap:.28rem;margin-top:.45rem}
.chat-reaction-chip{border:1px solid rgba(148,163,184,.4);background:rgba(255,255,255,.85);border-radius:999px;padding:.12rem .48rem;font-size:.72rem;line-height:1.35;color:#334155}
.chat-reaction-chip.mine{border-color:#2563eb;background:#dbeafe;color:#1d4ed8}
.chat-message-row.mine .chat-reaction-chip{background:rgba(255,255,255,.94)}
.chat-seen-label{font-size:.68rem;opacity:.76}
.chat-reply-composer{display:flex;justify-content:space-between;align-items:center;gap:.75rem;border-left:3px solid #0d6efd;background:#f8fafc;border-radius:9px;padding:.5rem .7rem;margin-bottom:.55rem}
.chat-composer{position:relative}
.chat-ticket-composer{display:flex;align-items:center;gap:.7rem;border-left:3px solid #2563eb;background:#eff6ff;border-radius:10px;padding:.58rem .72rem;margin-bottom:.58rem}
.chat-ticket-composer-icon{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#dbeafe;color:#1d4ed8;flex:0 0 auto}
.chat-ticket-card{display:flex;align-items:center;gap:.65rem;margin-top:.55rem;padding:.7rem .75rem;border:1px solid rgba(96,165,250,.48);border-radius:12px;background:rgba(239,246,255,.96);color:#172554;text-decoration:none;min-width:0;transition:transform .15s ease,box-shadow .15s ease,border-color .15s ease}
.chat-ticket-card:hover{color:#172554;border-color:#2563eb;box-shadow:0 8px 24px rgba(37,99,235,.16);transform:translateY(-1px)}
.chat-ticket-card-icon{display:grid;place-items:center;width:36px;height:36px;border-radius:10px;background:#dbeafe;color:#1d4ed8;flex:0 0 auto}
.chat-ticket-card-title{display:block;font-size:.78rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:.14rem;color:#475569}
.chat-ticket-module{display:inline-flex;padding:.12rem .42rem;border-radius:999px;background:#fff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:.68rem;font-weight:700}
.chat-ticket-open-icon{color:#2563eb;flex:0 0 auto}
.chat-message-row.mine .chat-ticket-card{background:rgba(255,255,255,.96);color:#172554}
.chat-ticket-search-list{display:grid;gap:.55rem}
.chat-ticket-search-item{display:flex;align-items:center;gap:.75rem;width:100%;border:1px solid #dbe5f0;border-radius:14px;background:#fff;padding:.8rem;text-align:left;color:#172033;transition:border-color .15s ease,box-shadow .15s ease,transform .15s ease;min-width:0}
.chat-ticket-search-item:hover{border-color:#3b82f6;box-shadow:0 8px 24px rgba(15,23,42,.08);transform:translateY(-1px)}
.chat-ticket-search-icon{display:grid;place-items:center;width:40px;height:40px;border-radius:12px;background:#eff6ff;color:#2563eb;flex:0 0 auto}
.chat-ticket-search-add{display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#eff6ff;color:#2563eb;flex:0 0 auto}
.chat-emoji-picker{display:flex;flex-wrap:wrap;gap:.2rem;position:absolute;z-index:30;left:1rem;bottom:calc(100% - 4px);max-width:260px;padding:.55rem;background:#fff;border:1px solid #dee2e6;border-radius:14px;box-shadow:0 14px 34px rgba(15,23,42,.18)}
.chat-emoji-option{border:0;background:transparent;border-radius:8px;width:34px;height:34px;font-size:1.15rem}
.chat-emoji-option:hover{background:#eef2ff}
.chat-typing-indicator{display:flex;align-items:center;gap:.45rem;padding:.35rem 1rem;border-top:1px solid rgba(148,163,184,.16);background:#f8fafc;color:#64748b;font-size:.78rem}
.chat-typing-dots{display:inline-flex;gap:3px;align-items:center}
.chat-typing-dots i{display:block;width:5px;height:5px;border-radius:50%;background:#64748b;animation:chatTypingBounce 1s infinite ease-in-out}
.chat-typing-dots i:nth-child(2){animation-delay:.14s}.chat-typing-dots i:nth-child(3){animation-delay:.28s}
@keyframes chatTypingBounce{0%,60%,100%{transform:translateY(0);opacity:.45}30%{transform:translateY(-4px);opacity:1}}
@media(max-width:575.98px){.chat-action-button span{display:none}.chat-action-button{font-size:.8rem}.chat-reaction-picker{left:auto;right:0;transform:none}.chat-reply-reference span{max-width:220px}.chat-ticket-card{padding:.6rem}.chat-ticket-card-title{max-width:190px}.chat-ticket-search-item{padding:.68rem}.chat-composer-input{flex-wrap:nowrap}.chat-composer-input textarea{min-width:0}}
</style>

<?php require_once 'includes/footer.php'; ?>
