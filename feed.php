<?php
declare(strict_types=1);
/* =====================================================================
   FILE: feed.php
   PURPOSE: ArgentSphere Home — an internal company feed for posts,
            images, comments, likes, reshares, and pinned updates.
===================================================================== */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/feed_helper.php';
require_once __DIR__ . '/includes/activity_logger.php';
require_login();

$currentUserId = (int)current_user_id();
$schemaState = feed_ensure_schema($conn);
$feedReady = !empty($schemaState['ready']);

function feed_set_flash(string $type, string $message): void
{
    $_SESSION['feed_flash'] = ['type' => $type, 'message' => $message];
}

function feed_redirect_to(string $anchor = '', array $query = []): void
{
    $url = 'feed.php';
    if ($query) {
        $url .= '?' . http_build_query($query);
    }
    if ($anchor !== '') {
        $url .= '#' . preg_replace('/[^a-zA-Z0-9_-]/', '', $anchor);
    }
    header('Location: ' . $url);
    exit();
}

function feed_action_post(mysqli $conn, int $userId, int $postId): ?array
{
    return feed_find_visible_post($conn, $postId, $userId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$feedReady) {
        feed_set_flash('danger', 'The Home feed database is not ready. Ask MIS to run the bundled feed migration.');
        feed_redirect_to();
    }
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        feed_set_flash('danger', 'Your security token expired. Refresh the page and try again.');
        feed_redirect_to();
    }
    if (!feed_can_interact()) {
        feed_set_flash('warning', 'This account has read-only access to the Home feed.');
        feed_redirect_to();
    }

    $action = strtolower(trim((string)($_POST['action'] ?? '')));
    $postId = (int)($_POST['post_id'] ?? 0);

    if ($action === 'create_post') {
        $content = trim((string)($_POST['content'] ?? ''));
        $audience = strtolower(trim((string)($_POST['audience'] ?? 'company')));
        $allowedAudiences = feed_allowed_audiences();

        if (!isset($allowedAudiences[$audience])) {
            feed_set_flash('danger', 'Select a valid post audience.');
            feed_redirect_to('feed-composer');
        }
        if (feed_text_length($content) > 5000) {
            feed_set_flash('danger', 'Posts can contain up to 5,000 characters.');
            feed_redirect_to('feed-composer');
        }

        $media = feed_store_image($_FILES['post_image'] ?? [], $currentUserId);
        if (empty($media['ok'])) {
            feed_set_flash('danger', (string)$media['error']);
            feed_redirect_to('feed-composer');
        }
        if ($content === '' && empty($media['token'])) {
            feed_set_flash('danger', 'Write something or attach an image before posting.');
            feed_redirect_to('feed-composer');
        }

        $role = (string)current_role();
        $branch = trim((string)current_branch());
        $department = trim((string)current_department());
        $imageToken = $media['token'];
        $imageMime = $media['mime'];
        $stmt = $conn->prepare(
            'INSERT INTO feed_posts
                (user_id, content, audience, author_role, author_branch, author_department, image_token, image_mime)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        if (!$stmt) {
            feed_delete_media($imageToken);
            feed_set_flash('danger', 'The post could not be prepared. Try again or contact MIS.');
            feed_redirect_to('feed-composer');
        }
        $stmt->bind_param('isssssss', $currentUserId, $content, $audience, $role, $branch, $department, $imageToken, $imageMime);
        if (!$stmt->execute()) {
            $stmt->close();
            feed_delete_media($imageToken);
            feed_set_flash('danger', 'The post could not be published. Try again.');
            feed_redirect_to('feed-composer');
        }
        $newPostId = (int)$stmt->insert_id;
        $stmt->close();
        log_activity($conn, 'feed_post_created', 'FEED-' . $newPostId, 'Published to ' . $audience . ' audience');
        feed_set_flash('success', 'Your post is now live.');
        feed_redirect_to('post-' . $newPostId);
    }

    if ($action === 'toggle_like') {
        $post = feed_action_post($conn, $currentUserId, $postId);
        if (!$post) {
            feed_set_flash('danger', 'That post is no longer available.');
            feed_redirect_to();
        }
        $check = $conn->prepare('SELECT 1 FROM feed_post_likes WHERE post_id = ? AND user_id = ? LIMIT 1');
        $check->bind_param('ii', $postId, $currentUserId);
        $check->execute();
        $liked = (bool)$check->get_result()->fetch_row();
        $check->close();
        if ($liked) {
            $stmt = $conn->prepare('DELETE FROM feed_post_likes WHERE post_id = ? AND user_id = ?');
        } else {
            $stmt = $conn->prepare('INSERT IGNORE INTO feed_post_likes (post_id, user_id) VALUES (?, ?)');
        }
        $stmt->bind_param('ii', $postId, $currentUserId);
        $stmt->execute();
        $stmt->close();
        if (!$liked) {
            feed_notify_post_author($conn, $post, $currentUserId, 'like');
        }
        feed_redirect_to('post-' . $postId);
    }

    if ($action === 'add_comment') {
        $post = feed_action_post($conn, $currentUserId, $postId);
        $comment = trim((string)($_POST['comment_text'] ?? ''));
        if (!$post) {
            feed_set_flash('danger', 'That post is no longer available.');
            feed_redirect_to();
        }
        if ($comment === '' || feed_text_length($comment) > 1500) {
            feed_set_flash('danger', 'Comments must contain 1 to 1,500 characters.');
            feed_redirect_to('post-' . $postId);
        }
        $stmt = $conn->prepare('INSERT INTO feed_comments (post_id, user_id, comment_text) VALUES (?, ?, ?)');
        $stmt->bind_param('iis', $postId, $currentUserId, $comment);
        $stmt->execute();
        $commentId = (int)$stmt->insert_id;
        $stmt->close();
        feed_notify_post_author($conn, $post, $currentUserId, 'comment');
        log_activity($conn, 'feed_comment_created', 'FEED-' . $postId, 'Comment ' . $commentId . ' added');
        feed_redirect_to('post-' . $postId);
    }

    if ($action === 'share_post') {
        $visiblePost = feed_action_post($conn, $currentUserId, $postId);
        if (!$visiblePost) {
            feed_set_flash('danger', 'That post is no longer available.');
            feed_redirect_to();
        }
        $originalId = (int)($visiblePost['shared_post_id'] ?? 0) ?: $postId;
        $original = feed_action_post($conn, $currentUserId, $originalId);
        $note = trim((string)($_POST['share_note'] ?? ''));
        $audience = strtolower(trim((string)($_POST['audience'] ?? 'company')));
        if (!$original || !feed_share_audience_allowed($original, $audience)) {
            feed_set_flash('danger', 'That audience cannot be used for this shared post.');
            feed_redirect_to('post-' . $postId);
        }
        if (feed_text_length($note) > 2000) {
            feed_set_flash('danger', 'Share notes can contain up to 2,000 characters.');
            feed_redirect_to('post-' . $postId);
        }

        $role = (string)current_role();
        $branch = trim((string)current_branch());
        $department = trim((string)current_department());
        $stmt = $conn->prepare(
            'INSERT INTO feed_posts
                (user_id, content, audience, author_role, author_branch, author_department, shared_post_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('isssssi', $currentUserId, $note, $audience, $role, $branch, $department, $originalId);
        $stmt->execute();
        $newPostId = (int)$stmt->insert_id;
        $stmt->close();
        feed_notify_post_author($conn, $original, $currentUserId, 'share');
        log_activity($conn, 'feed_post_shared', 'FEED-' . $originalId, 'Shared as FEED-' . $newPostId);
        feed_set_flash('success', 'Post shared to your audience.');
        feed_redirect_to('post-' . $newPostId);
    }

    if ($action === 'delete_post') {
        $post = feed_action_post($conn, $currentUserId, $postId);
        if (!$post || ((int)$post['user_id'] !== $currentUserId && !is_admin())) {
            feed_set_flash('danger', 'You do not have permission to delete that post.');
            feed_redirect_to();
        }
        $imageToken = (string)($post['image_token'] ?? '');
        $stmt = $conn->prepare('DELETE FROM feed_posts WHERE id = ?');
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        $stmt->close();
        feed_delete_media($imageToken);
        log_activity($conn, 'feed_post_deleted', 'FEED-' . $postId, is_admin() ? 'Deleted by MIS moderation' : 'Deleted by author');
        feed_set_flash('success', 'Post deleted.');
        feed_redirect_to();
    }

    if ($action === 'delete_comment') {
        $commentId = (int)($_POST['comment_id'] ?? 0);
        $stmt = $conn->prepare('SELECT post_id, user_id FROM feed_comments WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $commentId);
        $stmt->execute();
        $commentRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $commentPostId = (int)($commentRow['post_id'] ?? 0);
        $visiblePost = feed_action_post($conn, $currentUserId, $commentPostId);
        if (!$commentRow || !$visiblePost || ((int)$commentRow['user_id'] !== $currentUserId && !is_admin())) {
            feed_set_flash('danger', 'You do not have permission to delete that comment.');
            feed_redirect_to();
        }
        $stmt = $conn->prepare('DELETE FROM feed_comments WHERE id = ?');
        $stmt->bind_param('i', $commentId);
        $stmt->execute();
        $stmt->close();
        log_activity($conn, 'feed_comment_deleted', 'FEED-' . $commentPostId, 'Comment ' . $commentId . ' deleted');
        feed_redirect_to('post-' . $commentPostId);
    }

    if ($action === 'toggle_pin') {
        if (!is_admin()) {
            feed_set_flash('danger', 'Only MIS can pin company updates.');
            feed_redirect_to();
        }
        $post = feed_action_post($conn, $currentUserId, $postId);
        if (!$post) {
            feed_set_flash('danger', 'That post is no longer available.');
            feed_redirect_to();
        }
        $pinned = (int)$post['is_pinned'] === 1 ? 0 : 1;
        $stmt = $conn->prepare('UPDATE feed_posts SET is_pinned = ? WHERE id = ?');
        $stmt->bind_param('ii', $pinned, $postId);
        $stmt->execute();
        $stmt->close();
        log_activity($conn, $pinned ? 'feed_post_pinned' : 'feed_post_unpinned', 'FEED-' . $postId, 'Company feed moderation');
        feed_set_flash('success', $pinned ? 'Post pinned to the top of Home.' : 'Post unpinned.');
        feed_redirect_to('post-' . $postId);
    }

    feed_set_flash('danger', 'Unknown feed action.');
    feed_redirect_to();
}

$flash = $_SESSION['feed_flash'] ?? null;
unset($_SESSION['feed_flash']);

$scope = strtolower(trim((string)($_GET['scope'] ?? 'all')));
if (!in_array($scope, ['all', 'company', 'local', 'mine'], true)) {
    $scope = 'all';
}
$page = max(1, (int)($_GET['page'] ?? 1));
$focusPostId = max(0, (int)($_GET['post'] ?? 0));
$feedResult = $feedReady
    ? feed_fetch_posts($conn, $currentUserId, $scope, $page, $focusPostId)
    : ['posts' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
$posts = $feedResult['posts'];
$postIds = array_map(static fn(array $post): int => (int)$post['id'], $posts);
$commentsByPost = $feedReady ? feed_fetch_comments($conn, $postIds, $focusPostId > 0) : [];
$allowedAudiences = feed_allowed_audiences();
$audienceUiLabels = [
    'company' => 'Everyone',
    'branch' => 'My branch',
    'department' => 'My department',
];
$audienceUiDescriptions = [
    'company' => 'All ArgentSphere users',
    'branch' => 'People in your branch',
    'department' => 'People in your department',
];

$myPostCount = 0;
$myCommentCount = 0;
if ($feedReady) {
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM feed_posts WHERE user_id = ?');
    $stmt->bind_param('i', $currentUserId);
    $stmt->execute();
    $myPostCount = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM feed_comments WHERE user_id = ?');
    $stmt->bind_param('i', $currentUserId);
    $stmt->execute();
    $myCommentCount = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();
}

$localFilterLabel = is_staff() ? 'My Branch' : (is_department() ? 'My Department' : 'Local');
$scopeLabels = [
    'all' => 'All Updates',
    'company' => 'Company',
    'local' => $localFilterLabel,
    'mine' => 'My Posts',
];
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<div class="feed-page" id="feed-top">
  <?php if (is_array($flash) && !empty($flash['message'])): ?>
    <div class="alert alert-<?= htmlspecialchars((string)($flash['type'] ?? 'info'), ENT_QUOTES) ?> alert-dismissible fade show feed-flash" role="alert">
      <?= htmlspecialchars((string)$flash['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (!$feedReady): ?>
    <div class="alert alert-danger d-flex align-items-start gap-3">
      <i class="bi bi-database-exclamation fs-4"></i>
      <div><strong>Home feed setup is incomplete.</strong><div class="small mt-1">MIS should import <code>LOCAL_SETUP/argent_feed_migration.sql</code>, then reload this page.</div></div>
    </div>
  <?php endif; ?>

  <div class="feed-welcome">
    <div>
      <span class="feed-eyebrow"><i class="bi bi-house-heart-fill"></i> ArgentSphere Home</span>
      <h1>Stay connected with your team.</h1>
      <p>Share updates, recognize good work, and keep everyone in the loop—inside one secure workspace.</p>
    </div>
    <a href="home.php" class="btn btn-light btn-sm feed-dashboard-link"><i class="bi bi-grid-1x2-fill"></i> Main Dashboard</a>
  </div>

  <div class="feed-layout">
    <aside class="feed-left-column">
      <section class="feed-side-card feed-profile-card">
        <div class="feed-profile-cover"></div>
        <div class="feed-profile-body">
          <span class="feed-avatar feed-avatar-xl">
            <img src="profile_picture.php?id=<?= $currentUserId ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');">
            <i class="bi bi-person-fill d-none"></i>
          </span>
          <h2><?= htmlspecialchars((string)current_full_name()) ?></h2>
          <p><?= htmlspecialchars(feed_current_assignment()) ?> &middot; <?= htmlspecialchars(auth_access_level_label(current_access_level(), current_role())) ?></p>
          <a href="profile.php" class="feed-profile-link">View my profile <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="feed-profile-stats">
          <div><strong><?= $myPostCount ?></strong><span>Posts</span></div>
          <div><strong><?= $myCommentCount ?></strong><span>Comments</span></div>
        </div>
      </section>

      <nav class="feed-side-card feed-filter-card" aria-label="Feed filters">
        <h2>Browse Home</h2>
        <?php foreach ($scopeLabels as $scopeKey => $scopeLabel): ?>
          <?php if ($scopeKey === 'local' && !isset($allowedAudiences['branch']) && !isset($allowedAudiences['department'])) continue; ?>
          <a class="<?= $scope === $scopeKey ? 'active' : '' ?>" href="feed.php?scope=<?= urlencode($scopeKey) ?>">
            <i class="bi <?= $scopeKey === 'all' ? 'bi-collection-fill' : ($scopeKey === 'company' ? 'bi-globe2' : ($scopeKey === 'mine' ? 'bi-person-lines-fill' : 'bi-geo-alt-fill')) ?>"></i>
            <span><?= htmlspecialchars($scopeLabel) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    </aside>

    <main class="feed-center-column">
      <?php if ($focusPostId > 0): ?>
        <a href="feed.php" class="feed-back-link"><i class="bi bi-arrow-left"></i> Back to all updates</a>
      <?php endif; ?>

      <section class="feed-composer-card" id="feed-composer">
        <div class="feed-composer-heading">
          <span class="feed-avatar">
            <img src="profile_picture.php?id=<?= $currentUserId ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');">
            <i class="bi bi-person-fill d-none"></i>
          </span>
          <div><strong>Create a post</strong><span>Share an update with your team</span></div>
        </div>

        <?php if (feed_can_interact() && $feedReady): ?>
        <form method="post" enctype="multipart/form-data" class="feed-composer-form" data-feed-form data-feed-loading-label="Posting…">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
          <input type="hidden" name="action" value="create_post">
          <label class="visually-hidden" for="feedPostContent">What's on your mind?</label>
          <textarea id="feedPostContent" name="content" rows="3" maxlength="5000" placeholder="What's on your mind, <?= htmlspecialchars(explode(' ', trim((string)current_full_name()))[0] ?: 'there') ?>?" data-feed-autogrow data-feed-counter="feedPostCounter"></textarea>
          <div class="feed-image-preview d-none" id="feedImagePreviewWrap">
            <img id="feedImagePreview" alt="Selected post image preview">
            <button type="button" id="feedImageRemove" class="btn btn-sm btn-light" aria-label="Remove selected image"><i class="bi bi-x-lg"></i></button>
          </div>
          <div class="feed-composer-toolbar">
            <label class="feed-upload-button" for="feedPostImage"><i class="bi bi-image-fill"></i><span>Photo</span></label>
            <input class="visually-hidden" type="file" id="feedPostImage" name="post_image" accept="image/jpeg,image/png,image/webp" data-feed-image-input>
            <?php $defaultAudienceKey = (string)(array_key_first($allowedAudiences) ?? 'company'); ?>
            <div class="dropdown feed-audience-picker" data-feed-audience-picker>
              <input type="hidden" name="audience" value="<?= htmlspecialchars($defaultAudienceKey) ?>" data-feed-audience-value>
              <button class="feed-audience-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Choose post audience">
                <i class="bi <?= htmlspecialchars(feed_audience_icon($defaultAudienceKey)) ?>" data-feed-audience-icon></i>
                <span data-feed-audience-label><?= htmlspecialchars($audienceUiLabels[$defaultAudienceKey] ?? ($allowedAudiences[$defaultAudienceKey] ?? 'Audience')) ?></span>
                <i class="bi bi-chevron-down feed-audience-chevron"></i>
              </button>
              <ul class="dropdown-menu feed-audience-menu">
                <?php foreach ($allowedAudiences as $audienceKey => $audienceLabel): ?>
                <li>
                  <button type="button" class="dropdown-item <?= $audienceKey === $defaultAudienceKey ? 'active' : '' ?>" data-feed-audience-option data-value="<?= htmlspecialchars($audienceKey) ?>" data-label="<?= htmlspecialchars($audienceUiLabels[$audienceKey] ?? $audienceLabel) ?>" data-icon="<?= htmlspecialchars(feed_audience_icon($audienceKey)) ?>">
                    <i class="bi <?= htmlspecialchars(feed_audience_icon($audienceKey)) ?>"></i>
                    <span><strong><?= htmlspecialchars($audienceUiLabels[$audienceKey] ?? $audienceLabel) ?></strong><small><?= htmlspecialchars($audienceUiDescriptions[$audienceKey] ?? $audienceLabel) ?></small></span>
                    <i class="bi bi-check2 feed-audience-check"></i>
                  </button>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
            <span class="feed-character-count" id="feedPostCounter">0 / 5,000</span>
            <button type="submit" class="btn btn-primary feed-post-button"><i class="bi bi-send-fill"></i> Post</button>
          </div>
        </form>
        <?php else: ?>
          <div class="feed-readonly-note"><i class="bi bi-eye-fill"></i><span>This account can read Home updates but cannot publish or interact.</span></div>
        <?php endif; ?>
      </section>

      <div class="feed-mobile-filters" aria-label="Feed filters">
        <?php foreach ($scopeLabels as $scopeKey => $scopeLabel): ?>
          <?php if ($scopeKey === 'local' && !isset($allowedAudiences['branch']) && !isset($allowedAudiences['department'])) continue; ?>
          <a class="<?= $scope === $scopeKey ? 'active' : '' ?>" href="feed.php?scope=<?= urlencode($scopeKey) ?>"><?= htmlspecialchars($scopeLabel) ?></a>
        <?php endforeach; ?>
      </div>

      <?php if (!$posts): ?>
        <section class="feed-empty-card">
          <span><i class="bi bi-chat-square-heart"></i></span>
          <h2><?= $focusPostId > 0 ? 'Post not available' : 'No posts here yet' ?></h2>
          <p><?= $focusPostId > 0 ? 'It may have been deleted or shared with a different audience.' : 'Be the first to share an update with your ArgentSphere team.' ?></p>
        </section>
      <?php endif; ?>

      <?php foreach ($posts as $post):
        $postId = (int)$post['id'];
        $authorName = feed_user_display_name($post);
        $assignment = feed_user_assignment($post);
        $postComments = $commentsByPost[$postId] ?? [];
        $canManagePost = (int)$post['user_id'] === $currentUserId || is_admin();
        $isShared = (int)($post['shared_post_id'] ?? 0) > 0;
        $shareSourceAudience = $isShared ? (string)($post['original_audience'] ?? '') : (string)$post['audience'];
        $shareAudienceOptions = [];
        foreach ($allowedAudiences as $audienceKey => $audienceLabel) {
            if ($shareSourceAudience === 'company' || $shareSourceAudience === $audienceKey) {
                $shareAudienceOptions[$audienceKey] = $audienceLabel;
            }
        }
        $canSharePost = feed_can_interact()
            && (!$isShared || !empty($post['original_visible']))
            && !empty($shareAudienceOptions);
      ?>
      <article class="feed-post-card <?= (int)$post['is_pinned'] === 1 ? 'is-pinned' : '' ?>" id="post-<?= $postId ?>">
        <?php if ((int)$post['is_pinned'] === 1): ?>
          <div class="feed-pinned-label"><i class="bi bi-pin-angle-fill"></i> Pinned update</div>
        <?php endif; ?>
        <header class="feed-post-header">
          <span class="feed-avatar">
            <img src="profile_picture.php?id=<?= (int)$post['user_id'] ?>" alt="<?= htmlspecialchars($authorName) ?>" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');">
            <i class="bi bi-person-fill d-none"></i>
          </span>
          <div class="feed-post-author">
            <strong><?= htmlspecialchars($authorName) ?></strong>
            <span><?= htmlspecialchars($assignment) ?> &middot; <time datetime="<?= htmlspecialchars((string)$post['created_at']) ?>" title="<?= htmlspecialchars(date('M d, Y g:i A', strtotime((string)$post['created_at']))) ?>"><?= htmlspecialchars(feed_time_ago((string)$post['created_at'])) ?></time> &middot; <i class="bi <?= feed_audience_icon((string)$post['audience']) ?>"></i> <?= htmlspecialchars(feed_audience_label((string)$post['audience'], $post)) ?></span>
          </div>
          <?php if ($canManagePost): ?>
          <div class="dropdown feed-post-menu">
            <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Post actions"><i class="bi bi-three-dots"></i></button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <?php if (is_admin()): ?>
              <li><form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="toggle_pin"><input type="hidden" name="post_id" value="<?= $postId ?>"><button class="dropdown-item" type="submit"><i class="bi bi-pin-angle me-2"></i><?= (int)$post['is_pinned'] === 1 ? 'Unpin post' : 'Pin to top' ?></button></form></li>
              <?php endif; ?>
              <li><form method="post" data-feed-confirm="Delete this post? This cannot be undone."><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="delete_post"><input type="hidden" name="post_id" value="<?= $postId ?>"><button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash3 me-2"></i>Delete post</button></form></li>
            </ul>
          </div>
          <?php endif; ?>
        </header>

        <?php if (trim((string)$post['content']) !== ''): ?>
          <div class="feed-post-text"><?= nl2br(htmlspecialchars((string)$post['content'])) ?></div>
        <?php endif; ?>

        <?php if ($isShared): ?>
          <?php if (!empty($post['original_visible']) && !empty($post['original_user_id'])): ?>
          <div class="feed-shared-post">
            <div class="feed-shared-author">
              <span class="feed-avatar feed-avatar-sm"><img src="profile_picture.php?id=<?= (int)$post['original_user_id'] ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');"><i class="bi bi-person-fill d-none"></i></span>
              <div><strong><?= htmlspecialchars(feed_user_display_name($post, 'original_')) ?></strong><span><?= htmlspecialchars(feed_user_assignment($post, 'original_user_')) ?> &middot; <?= htmlspecialchars(feed_time_ago((string)$post['original_created_at'])) ?></span></div>
            </div>
            <?php if (trim((string)$post['original_content']) !== ''): ?><div class="feed-shared-text"><?= nl2br(htmlspecialchars((string)$post['original_content'])) ?></div><?php endif; ?>
            <?php if (!empty($post['original_image_token'])): ?><img class="feed-post-image feed-shared-image" src="feed_media.php?id=<?= (int)$post['shared_post_id'] ?>" alt="Shared post image" loading="lazy"><?php endif; ?>
          </div>
          <?php else: ?>
          <div class="feed-shared-unavailable"><i class="bi bi-shield-lock"></i> The original post is no longer available to this audience.</div>
          <?php endif; ?>
        <?php elseif (!empty($post['image_token'])): ?>
          <img class="feed-post-image" src="feed_media.php?id=<?= $postId ?>" alt="Image shared by <?= htmlspecialchars($authorName) ?>" loading="lazy">
        <?php endif; ?>

        <div class="feed-post-stats">
          <span><?= (int)$post['like_count'] > 0 ? '<i class="bi bi-hand-thumbs-up-fill"></i> ' . (int)$post['like_count'] : '' ?></span>
          <span><?php if ((int)$post['comment_count'] > 0): ?><?= (int)$post['comment_count'] ?> comment<?= (int)$post['comment_count'] === 1 ? '' : 's' ?><?php endif; ?><?php if ((int)$post['share_count'] > 0): ?><?= (int)$post['comment_count'] > 0 ? ' · ' : '' ?><?= (int)$post['share_count'] ?> share<?= (int)$post['share_count'] === 1 ? '' : 's' ?><?php endif; ?></span>
        </div>

        <div class="feed-post-actions <?= $canSharePost ? '' : 'feed-actions-two' ?>">
          <?php if (feed_can_interact()): ?>
          <form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="toggle_like"><input type="hidden" name="post_id" value="<?= $postId ?>"><button type="submit" class="<?= (int)$post['current_user_liked'] === 1 ? 'active' : '' ?>"><i class="bi <?= (int)$post['current_user_liked'] === 1 ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' ?>"></i> Like</button></form>
          <button type="button" data-feed-focus-comment="comment-input-<?= $postId ?>"><i class="bi bi-chat-left-text"></i> Comment</button>
          <?php if ($canSharePost): ?><button type="button" data-bs-toggle="collapse" data-bs-target="#share-post-<?= $postId ?>" aria-expanded="false"><i class="bi bi-share"></i> Share</button><?php endif; ?>
          <?php else: ?>
          <span class="feed-action-readonly"><i class="bi bi-eye"></i> Read-only</span>
          <?php endif; ?>
        </div>

        <?php if ($canSharePost): ?>
        <div class="collapse feed-share-panel" id="share-post-<?= $postId ?>">
          <form method="post" data-feed-form data-feed-loading-label="Sharing…">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="share_post"><input type="hidden" name="post_id" value="<?= $postId ?>">
            <textarea name="share_note" rows="2" maxlength="2000" placeholder="Add your thoughts (optional)…" data-feed-autogrow data-feed-counter="shareCounter<?= $postId ?>"></textarea>
            <div class="feed-share-toolbar">
              <?php $defaultShareAudienceKey = (string)(array_key_first($shareAudienceOptions) ?? 'company'); ?>
              <div class="dropdown feed-audience-picker feed-audience-picker-share" data-feed-audience-picker>
                <input type="hidden" name="audience" value="<?= htmlspecialchars($defaultShareAudienceKey) ?>" data-feed-audience-value>
                <button class="feed-audience-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Choose share audience">
                  <i class="bi <?= htmlspecialchars(feed_audience_icon($defaultShareAudienceKey)) ?>" data-feed-audience-icon></i>
                  <span data-feed-audience-label><?= htmlspecialchars($audienceUiLabels[$defaultShareAudienceKey] ?? ($shareAudienceOptions[$defaultShareAudienceKey] ?? 'Audience')) ?></span>
                  <i class="bi bi-chevron-down feed-audience-chevron"></i>
                </button>
                <ul class="dropdown-menu feed-audience-menu">
                  <?php foreach ($shareAudienceOptions as $audienceKey => $audienceLabel): ?>
                  <li>
                    <button type="button" class="dropdown-item <?= $audienceKey === $defaultShareAudienceKey ? 'active' : '' ?>" data-feed-audience-option data-value="<?= htmlspecialchars($audienceKey) ?>" data-label="<?= htmlspecialchars($audienceUiLabels[$audienceKey] ?? $audienceLabel) ?>" data-icon="<?= htmlspecialchars(feed_audience_icon($audienceKey)) ?>">
                      <i class="bi <?= htmlspecialchars(feed_audience_icon($audienceKey)) ?>"></i>
                      <span><strong><?= htmlspecialchars($audienceUiLabels[$audienceKey] ?? $audienceLabel) ?></strong><small><?= htmlspecialchars($audienceUiDescriptions[$audienceKey] ?? $audienceLabel) ?></small></span>
                      <i class="bi bi-check2 feed-audience-check"></i>
                    </button>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <span id="shareCounter<?= $postId ?>">0 / 2,000</span>
              <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-share-fill"></i> Share now</button>
            </div>
          </form>
        </div>
        <?php endif; ?>

        <?php if ($postComments): ?>
        <div class="feed-comments">
          <?php if ($focusPostId === 0 && (int)$post['comment_count'] > count($postComments)): ?><a class="feed-view-comments" href="feed.php?post=<?= $postId ?>#post-<?= $postId ?>">View all <?= (int)$post['comment_count'] ?> comments</a><?php endif; ?>
          <?php foreach ($postComments as $comment):
            $commentName = feed_user_display_name($comment);
            $canDeleteComment = (int)$comment['user_id'] === $currentUserId || is_admin();
          ?>
          <div class="feed-comment">
            <span class="feed-avatar feed-avatar-sm"><img src="profile_picture.php?id=<?= (int)$comment['user_id'] ?>" alt="<?= htmlspecialchars($commentName) ?>" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');"><i class="bi bi-person-fill d-none"></i></span>
            <div class="feed-comment-content"><div class="feed-comment-bubble"><strong><?= htmlspecialchars($commentName) ?></strong><p><?= nl2br(htmlspecialchars((string)$comment['comment_text'])) ?></p></div><div class="feed-comment-meta"><?= htmlspecialchars(feed_time_ago((string)$comment['created_at'])) ?><?php if ($canDeleteComment): ?> &middot; <form method="post" data-feed-confirm="Delete this comment?"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="delete_comment"><input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>"><button type="submit">Delete</button></form><?php endif; ?></div></div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (feed_can_interact()): ?>
        <form method="post" class="feed-comment-form" data-feed-form data-feed-compact-submit data-feed-loading-label="Sending…">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>"><input type="hidden" name="action" value="add_comment"><input type="hidden" name="post_id" value="<?= $postId ?>">
          <span class="feed-avatar feed-avatar-sm"><img src="profile_picture.php?id=<?= $currentUserId ?>" alt="Profile" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-grid');"><i class="bi bi-person-fill d-none"></i></span>
          <div class="feed-comment-entry"><label class="visually-hidden" for="comment-input-<?= $postId ?>">Write a comment</label><textarea id="comment-input-<?= $postId ?>" name="comment_text" rows="1" maxlength="1500" placeholder="Write a comment…" required data-feed-autogrow></textarea><button type="submit" class="feed-comment-submit" aria-label="Post comment"><i class="bi bi-send-fill"></i></button></div>
        </form>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>

      <?php if ($focusPostId === 0 && (int)$feedResult['pages'] > 1): ?>
      <nav class="feed-pagination" aria-label="Feed pages">
        <?php if ((int)$feedResult['page'] > 1): ?><a href="feed.php?<?= http_build_query(['scope' => $scope, 'page' => (int)$feedResult['page'] - 1]) ?>"><i class="bi bi-arrow-left"></i> Newer</a><?php else: ?><span></span><?php endif; ?>
        <span>Page <?= (int)$feedResult['page'] ?> of <?= (int)$feedResult['pages'] ?></span>
        <?php if ((int)$feedResult['page'] < (int)$feedResult['pages']): ?><a href="feed.php?<?= http_build_query(['scope' => $scope, 'page' => (int)$feedResult['page'] + 1]) ?>">Older <i class="bi bi-arrow-right"></i></a><?php else: ?><span></span><?php endif; ?>
      </nav>
      <?php endif; ?>
    </main>

    <aside class="feed-right-column">
      <section class="feed-side-card feed-about-card">
        <span class="feed-side-icon"><i class="bi bi-stars"></i></span>
        <h2>Home is for your team</h2>
        <p>Post work updates, team wins, reminders, helpful ideas, and moments worth celebrating.</p>
      </section>
      <section class="feed-side-card feed-guidelines-card">
        <h2>Posting guidelines</h2>
        <ul>
          <li><i class="bi bi-check-circle-fill"></i><span>Keep posts respectful and work-appropriate.</span></li>
          <li><i class="bi bi-shield-check"></i><span>Choose the right audience before posting.</span></li>
          <li><i class="bi bi-lock-fill"></i><span>Do not share passwords or sensitive client data.</span></li>
        </ul>
      </section>
      <section class="feed-side-card feed-quicklinks-card">
        <h2>Quick links</h2>
        <?php if (auth_can('workspace_tools')): ?><a href="directory.php"><span><i class="bi bi-people-fill"></i> Team Directory</span><i class="bi bi-chevron-right"></i></a><?php endif; ?>
        <?php if (auth_can_chat()): ?><a href="chat.php"><span><i class="bi bi-chat-dots-fill"></i> Open Chat</span><i class="bi bi-chevron-right"></i></a><?php endif; ?>
        <a href="home.php"><span><i class="bi bi-grid-1x2-fill"></i> Main Dashboard</span><i class="bi bi-chevron-right"></i></a>
      </section>
    </aside>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
