<?php
declare(strict_types=1);
/* =====================================================================
   FILE: includes/feed_helper.php
   PURPOSE: Internal ArgentSphere Home feed schema, visibility, media,
            queries, and notification helpers.
===================================================================== */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload_helper.php';
require_once __DIR__ . '/notification_helper.php';

function feed_schema_statements(): array
{
    return [
        "CREATE TABLE IF NOT EXISTS feed_posts (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id INT NOT NULL,
            content TEXT NOT NULL,
            audience ENUM('company','department','branch') NOT NULL DEFAULT 'company',
            author_role VARCHAR(30) NOT NULL DEFAULT '',
            author_branch VARCHAR(100) NOT NULL DEFAULT '',
            author_department VARCHAR(100) NOT NULL DEFAULT '',
            image_token VARCHAR(255) DEFAULT NULL,
            image_mime VARCHAR(100) DEFAULT NULL,
            shared_post_id BIGINT UNSIGNED DEFAULT NULL,
            is_pinned TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_feed_posts_created (is_pinned, created_at, id),
            KEY idx_feed_posts_author (user_id, created_at),
            KEY idx_feed_posts_audience (audience, author_branch, author_department, created_at),
            KEY idx_feed_posts_shared (shared_post_id),
            CONSTRAINT fk_feed_posts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_feed_posts_shared FOREIGN KEY (shared_post_id) REFERENCES feed_posts(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "CREATE TABLE IF NOT EXISTS feed_post_likes (
            post_id BIGINT UNSIGNED NOT NULL,
            user_id INT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (post_id, user_id),
            KEY idx_feed_likes_user (user_id, created_at),
            CONSTRAINT fk_feed_likes_post FOREIGN KEY (post_id) REFERENCES feed_posts(id) ON DELETE CASCADE,
            CONSTRAINT fk_feed_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        "CREATE TABLE IF NOT EXISTS feed_comments (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            post_id BIGINT UNSIGNED NOT NULL,
            user_id INT NOT NULL,
            comment_text VARCHAR(1500) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_feed_comments_post (post_id, created_at, id),
            KEY idx_feed_comments_user (user_id, created_at),
            CONSTRAINT fk_feed_comments_post FOREIGN KEY (post_id) REFERENCES feed_posts(id) ON DELETE CASCADE,
            CONSTRAINT fk_feed_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    ];
}

function feed_ensure_schema(mysqli $conn): array
{
    static $result = null;
    if (is_array($result)) {
        return $result;
    }

    $tableNames = ['feed_posts', 'feed_post_likes', 'feed_comments'];
    $statements = feed_schema_statements();
    $errors = [];
    foreach ($tableNames as $index => $tableName) {
        $escaped = $conn->real_escape_string($tableName);
        $exists = $conn->query("SHOW TABLES LIKE '{$escaped}'");
        if ($exists instanceof mysqli_result && $exists->num_rows > 0) {
            $exists->free();
            continue;
        }
        if (!$conn->query($statements[$index])) {
            $errors[] = $tableName . ': ' . $conn->error;
        }
    }

    $result = ['ready' => empty($errors), 'errors' => $errors];
    return $result;
}

function feed_module_ready(mysqli $conn): bool
{
    $schema = feed_ensure_schema($conn);
    return !empty($schema['ready']);
}

function feed_bind(mysqli_stmt $stmt, string $types, array &$params): void
{
    if ($types === '' || !$params) {
        return;
    }
    $refs = [$types];
    foreach ($params as $key => $value) {
        $refs[] = &$params[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function feed_text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function feed_text_excerpt(string $value, int $limit = 90): string
{
    $value = trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    if (feed_text_length($value) <= $limit) {
        return $value;
    }
    $excerpt = function_exists('mb_substr')
        ? mb_substr($value, 0, max(1, $limit - 1), 'UTF-8')
        : substr($value, 0, max(1, $limit - 1));
    return rtrim($excerpt) . '…';
}

function feed_can_interact(): bool
{
    // Limited Access is a global read-only account. Full MIS remains able
    // to publish, pin, and moderate the company feed.
    return is_admin() || !auth_has_global_scope();
}

function feed_current_assignment(): string
{
    if (is_staff()) {
        return trim((string)current_branch()) ?: 'Branch';
    }
    if (is_department()) {
        return trim((string)current_department()) ?: 'Head Office';
    }
    return 'MIS';
}

function feed_allowed_audiences(): array
{
    $options = ['company' => 'Everyone in ArgentSphere'];
    if (is_staff() && trim((string)current_branch()) !== '') {
        $options['branch'] = 'My branch only';
    } elseif (is_department() && trim((string)current_department()) !== '') {
        $options['department'] = 'My department only';
    }
    return $options;
}

function feed_audience_label(string $audience, array $row = []): string
{
    if ($audience === 'branch') {
        return (trim((string)($row['author_branch'] ?? '')) ?: 'Branch') . ' only';
    }
    if ($audience === 'department') {
        return (trim((string)($row['author_department'] ?? '')) ?: 'Department') . ' only';
    }
    return 'Everyone';
}

function feed_audience_icon(string $audience): string
{
    return match ($audience) {
        'branch' => 'bi-shop',
        'department' => 'bi-building',
        default => 'bi-globe2',
    };
}

function feed_visibility_where(string $alias = 'p'): array
{
    $alias = preg_replace('/[^a-zA-Z0-9_]/', '', $alias) ?: 'p';
    if (auth_has_global_scope()) {
        return ['sql' => '1 = 1', 'types' => '', 'params' => []];
    }

    if (is_staff()) {
        $branch = trim((string)current_branch());
        if ($branch !== '') {
            return [
                'sql' => "({$alias}.audience = 'company' OR ({$alias}.audience = 'branch' AND LOWER({$alias}.author_branch) = LOWER(?)))",
                'types' => 's',
                'params' => [$branch],
            ];
        }
    }

    if (is_department()) {
        $department = trim((string)current_department());
        if ($department !== '') {
            return [
                'sql' => "({$alias}.audience = 'company' OR ({$alias}.audience = 'department' AND LOWER({$alias}.author_department) = LOWER(?)))",
                'types' => 's',
                'params' => [$department],
            ];
        }
    }

    return ['sql' => "{$alias}.audience = 'company'", 'types' => '', 'params' => []];
}

function feed_row_is_visible(array $post): bool
{
    if (auth_has_global_scope()) {
        return true;
    }
    $audience = (string)($post['audience'] ?? 'company');
    if ($audience === 'company') {
        return true;
    }
    if ($audience === 'branch' && is_staff()) {
        return strcasecmp(trim((string)($post['author_branch'] ?? '')), trim((string)current_branch())) === 0;
    }
    if ($audience === 'department' && is_department()) {
        return strcasecmp(trim((string)($post['author_department'] ?? '')), trim((string)current_department())) === 0;
    }
    return false;
}

function feed_scope_where(string $scope, int $userId, string $alias = 'p'): array
{
    $scope = strtolower(trim($scope));
    if ($scope === 'mine') {
        return ['sql' => "{$alias}.user_id = ?", 'types' => 'i', 'params' => [$userId]];
    }
    if ($scope === 'company') {
        return ['sql' => "{$alias}.audience = 'company'", 'types' => '', 'params' => []];
    }
    if ($scope === 'local') {
        if (is_staff() && trim((string)current_branch()) !== '') {
            return [
                'sql' => "{$alias}.audience = 'branch' AND LOWER({$alias}.author_branch) = LOWER(?)",
                'types' => 's',
                'params' => [trim((string)current_branch())],
            ];
        }
        if (is_department() && trim((string)current_department()) !== '') {
            return [
                'sql' => "{$alias}.audience = 'department' AND LOWER({$alias}.author_department) = LOWER(?)",
                'types' => 's',
                'params' => [trim((string)current_department())],
            ];
        }
        return ['sql' => '1 = 0', 'types' => '', 'params' => []];
    }
    return ['sql' => '1 = 1', 'types' => '', 'params' => []];
}

function feed_post_select_sql(int $currentUserId): string
{
    return "SELECT
                p.*,
                u.username,
                u.full_name,
                u.role AS current_author_role,
                u.branch AS current_author_branch,
                u.department AS current_author_department,
                u.profile_picture,
                original.content AS original_content,
                original.audience AS original_audience,
                original.author_branch AS original_author_branch,
                original.author_department AS original_author_department,
                original.image_token AS original_image_token,
                original.created_at AS original_created_at,
                original_user.id AS original_user_id,
                original_user.username AS original_username,
                original_user.full_name AS original_full_name,
                original_user.role AS original_user_role,
                original_user.branch AS original_user_branch,
                original_user.department AS original_user_department,
                (SELECT COUNT(*) FROM feed_post_likes likes WHERE likes.post_id = p.id) AS like_count,
                (SELECT COUNT(*) FROM feed_comments comments WHERE comments.post_id = p.id) AS comment_count,
                (SELECT COUNT(*) FROM feed_posts shares WHERE shares.shared_post_id = p.id) AS share_count,
                EXISTS(SELECT 1 FROM feed_post_likes mine WHERE mine.post_id = p.id AND mine.user_id = {$currentUserId}) AS current_user_liked
            FROM feed_posts p
            INNER JOIN users u ON u.id = p.user_id
            LEFT JOIN feed_posts original ON original.id = p.shared_post_id
            LEFT JOIN users original_user ON original_user.id = original.user_id";
}

function feed_fetch_posts(mysqli $conn, int $userId, string $scope = 'all', int $page = 1, int $focusPostId = 0): array
{
    if (!feed_module_ready($conn)) {
        return ['posts' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
    }

    $visibility = feed_visibility_where('p');
    $scopeWhere = feed_scope_where($scope, $userId, 'p');
    $conditions = [$visibility['sql'], $scopeWhere['sql']];
    $params = array_merge($visibility['params'], $scopeWhere['params']);
    $types = $visibility['types'] . $scopeWhere['types'];

    if ($focusPostId > 0) {
        $conditions[] = 'p.id = ?';
        $params[] = $focusPostId;
        $types .= 'i';
    }

    $where = implode(' AND ', $conditions);
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM feed_posts p WHERE {$where}");
    $total = 0;
    if ($countStmt) {
        feed_bind($countStmt, $types, $params);
        if ($countStmt->execute()) {
            $total = (int)($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
        }
        $countStmt->close();
    }

    $perPage = $focusPostId > 0 ? 1 : 12;
    $pages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $offset = ($page - 1) * $perPage;
    $sql = feed_post_select_sql($userId)
        . " WHERE {$where} ORDER BY p.is_pinned DESC, p.created_at DESC, p.id DESC LIMIT {$perPage} OFFSET {$offset}";
    $stmt = $conn->prepare($sql);
    $posts = [];
    if ($stmt) {
        $queryParams = $params;
        feed_bind($stmt, $types, $queryParams);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['original_visible'] = empty($row['shared_post_id']) || feed_row_is_visible([
                    'audience' => $row['original_audience'] ?? 'company',
                    'author_branch' => $row['original_author_branch'] ?? '',
                    'author_department' => $row['original_author_department'] ?? '',
                ]);
                $posts[] = $row;
            }
        }
        $stmt->close();
    }

    return ['posts' => $posts, 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function feed_find_visible_post(mysqli $conn, int $postId, int $userId): ?array
{
    if ($postId <= 0 || !feed_module_ready($conn)) {
        return null;
    }
    $visibility = feed_visibility_where('p');
    $sql = feed_post_select_sql($userId) . " WHERE p.id = ? AND {$visibility['sql']} LIMIT 1";
    $params = array_merge([$postId], $visibility['params']);
    $types = 'i' . $visibility['types'];
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    feed_bind($stmt, $types, $params);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $post ?: null;
}

function feed_fetch_comments(mysqli $conn, array $postIds, bool $showAll = false): array
{
    $comments = [];
    $limit = $showAll ? 200 : 3;
    foreach ($postIds as $postId) {
        $postId = (int)$postId;
        if ($postId <= 0) {
            continue;
        }
        $stmt = $conn->prepare(
            "SELECT c.*, u.username, u.full_name, u.role, u.branch, u.department, u.profile_picture
             FROM feed_comments c
             INNER JOIN users u ON u.id = c.user_id
             WHERE c.post_id = ?
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT {$limit}"
        );
        if (!$stmt) {
            continue;
        }
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        $comments[$postId] = array_reverse($rows);
    }
    return $comments;
}

function feed_user_display_name(array $row, string $prefix = ''): string
{
    $name = trim((string)($row[$prefix . 'full_name'] ?? ''));
    return $name !== '' ? $name : (trim((string)($row[$prefix . 'username'] ?? '')) ?: 'ArgentSphere User');
}

function feed_user_assignment(array $row, string $prefix = ''): string
{
    $role = (string)($row[$prefix . 'role'] ?? $row[$prefix . 'current_author_role'] ?? '');
    if ($role === 'staff') {
        return trim((string)($row[$prefix . 'branch'] ?? $row[$prefix . 'current_author_branch'] ?? '')) ?: 'Branch';
    }
    if ($role === 'department') {
        return trim((string)($row[$prefix . 'department'] ?? $row[$prefix . 'current_author_department'] ?? '')) ?: 'Head Office';
    }
    return 'MIS';
}

function feed_time_ago(?string $date): string
{
    if (!$date || strtotime($date) === false) {
        return 'Just now';
    }
    $timestamp = strtotime($date);
    $seconds = max(0, time() - $timestamp);
    if ($seconds < 60) return 'Just now';
    if ($seconds < 3600) return (int)floor($seconds / 60) . 'm';
    if ($seconds < 86400) return (int)floor($seconds / 3600) . 'h';
    if ($seconds < 604800) return (int)floor($seconds / 86400) . 'd';
    return date('M j, Y', $timestamp);
}

function feed_persistent_storage_root(): string
{
    $configured = trim((string)getenv('ARGENTSPHERE_FEED_STORAGE'));
    if ($configured !== '') {
        return rtrim($configured, "\\/ ");
    }
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'argentsphere_storage' . DIRECTORY_SEPARATOR . 'feed';
}

function feed_ensure_persistent_storage(): bool
{
    $root = feed_persistent_storage_root();
    if (!is_dir($root) && !@mkdir($root, 0755, true) && !is_dir($root)) {
        return false;
    }
    $htaccess = $root . DIRECTORY_SEPARATOR . '.htaccess';
    if (!is_file($htaccess)) {
        @file_put_contents(
            $htaccess,
            "Options -Indexes\n<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Deny from all\n</IfModule>\n",
            LOCK_EX
        );
    }
    $indexFile = $root . DIRECTORY_SEPARATOR . 'index.html';
    if (!is_file($indexFile)) {
        @file_put_contents($indexFile, '', LOCK_EX);
    }
    return is_dir($root) && is_writable($root);
}

function feed_store_image(array $file, int $userId): array
{
    if ((int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'token' => null, 'mime' => null, 'error' => ''];
    }
    $allowed = array_fill_keys(['jpg', 'jpeg', 'png', 'webp'], true);
    $errors = validate_upload($file, $allowed, 5 * 1024 * 1024);
    if ($errors) {
        return ['ok' => false, 'token' => null, 'mime' => null, 'error' => implode(' ', $errors)];
    }
    if (!feed_ensure_persistent_storage()) {
        return ['ok' => false, 'token' => null, 'mime' => null, 'error' => 'Feed image storage is not writable. Contact MIS.'];
    }

    $mime = upload_detect_mime((string)$file['tmp_name']);
    $extension = match ($mime) {
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => 'jpg',
    };
    $filename = 'post_' . $userId . '_' . bin2hex(random_bytes(24)) . '.' . $extension;
    $path = feed_persistent_storage_root() . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file((string)$file['tmp_name'], $path)) {
        return ['ok' => false, 'token' => null, 'mime' => null, 'error' => 'The image could not be saved. Try again or contact MIS.'];
    }
    @chmod($path, 0640);
    return ['ok' => true, 'token' => 'shared:' . $filename, 'mime' => $mime, 'error' => ''];
}

function feed_media_path_from_token(?string $token): ?string
{
    $token = trim((string)$token);
    if (!str_starts_with($token, 'shared:')) {
        return null;
    }
    $raw = substr($token, 7);
    $filename = basename($raw);
    if ($filename === '' || $filename !== $raw) {
        return null;
    }
    return feed_persistent_storage_root() . DIRECTORY_SEPARATOR . $filename;
}

function feed_delete_media(?string $token): void
{
    $path = feed_media_path_from_token($token);
    if ($path !== null && is_file($path)) {
        @unlink($path);
    }
}

function feed_notify_post_author(mysqli $conn, array $post, int $actorId, string $verb): void
{
    $authorId = (int)($post['user_id'] ?? 0);
    if ($authorId <= 0 || $authorId === $actorId || !notifications_table_exists($conn)) {
        return;
    }
    $actorName = trim((string)current_full_name()) ?: (trim((string)current_username()) ?: 'A user');
    $postId = (int)($post['id'] ?? 0);
    $events = [
        'like' => 'liked',
        'comment' => 'commented on',
        'share' => 'shared',
    ];
    $event = isset($events[$verb]) ? $verb : 'update';
    $messageVerb = $events[$verb] ?? 'interacted with';
    $message = feed_text_excerpt("{$actorName} {$messageVerb} your Home feed post.", 480);
    notification_insert_record($conn, $authorId, null, $actorId, $message, 'feed_' . $event . '_' . $postId);
}

function feed_share_audience_allowed(array $originalPost, string $audience): bool
{
    if (!isset(feed_allowed_audiences()[$audience])) {
        return false;
    }
    $originalAudience = (string)($originalPost['audience'] ?? 'company');
    if ($originalAudience === 'company') {
        return true;
    }
    return $originalAudience === $audience;
}

?>
