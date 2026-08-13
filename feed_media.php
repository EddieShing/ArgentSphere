<?php
declare(strict_types=1);
/* Authenticated, audience-scoped Home feed image delivery. */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/feed_helper.php';
require_login();

$postId = max(0, (int)($_GET['id'] ?? 0));
$post = feed_find_visible_post($conn, $postId, (int)current_user_id());
if (!$post || empty($post['image_token'])) {
    http_response_code(404);
    exit('Image not found.');
}

$path = feed_media_path_from_token((string)$post['image_token']);
$mime = trim((string)($post['image_mime'] ?? ''));
if ($path === null || !is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('Image not found.');
}
if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
    $detected = upload_detect_mime($path);
    $mime = in_array($detected, ['image/jpeg', 'image/png', 'image/webp'], true) ? $detected : '';
}
if ($mime === '') {
    http_response_code(415);
    exit('Unsupported image.');
}

$size = filesize($path);
$etag = '"' . hash('sha256', $postId . ':' . (string)$size . ':' . (string)filemtime($path)) . '"';
if (trim((string)($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
    http_response_code(304);
    exit;
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . (string)$size);
header('Content-Disposition: inline; filename="feed-image-' . $postId . '.' . ($mime === 'image/png' ? 'png' : ($mime === 'image/webp' ? 'webp' : 'jpg')) . '"');
header('Cache-Control: private, max-age=86400');
header('ETag: ' . $etag);
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
