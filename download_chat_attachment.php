<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_login();
if (!auth_can_chat()) {
    http_response_code(403);
    exit('Access denied.');
}

$messageId = (int)($_GET['id'] ?? 0);
$source = (string)($_GET['source'] ?? 'direct');
$currentUserId = (int)current_user_id();

if ($messageId <= 0 || !in_array($source, ['direct', 'channel', 'group'], true)) {
    http_response_code(404);
    exit('File not found.');
}

if ($source === 'direct') {
    $stmt = $conn->prepare(
        "SELECT attachment_original_name, attachment_stored_name, attachment_mime, attachment_size
         FROM chat_messages
         WHERE id = ? AND deleted_at IS NULL AND (sender_id = ? OR recipient_id = ?)
         LIMIT 1"
    );
    if ($stmt) {
        $stmt->bind_param('iii', $messageId, $currentUserId, $currentUserId);
    }
    $bucket = 'direct';
} elseif ($source === 'group') {
    $stmt = $conn->prepare(
        "SELECT messages.attachment_original_name, messages.attachment_stored_name,
                messages.attachment_mime, messages.attachment_size
         FROM chat_group_messages messages
         INNER JOIN chat_group_members membership ON membership.group_id = messages.group_id
         WHERE messages.id = ? AND messages.deleted_at IS NULL AND membership.user_id = ?
         LIMIT 1"
    );
    if ($stmt) {
        $stmt->bind_param('ii', $messageId, $currentUserId);
    }
    $bucket = 'group';
} else {
    $stmt = $conn->prepare(
        "SELECT attachment_original_name, attachment_stored_name, attachment_mime, attachment_size
         FROM chat_channel_messages
         WHERE id = ? AND deleted_at IS NULL
         LIMIT 1"
    );
    if ($stmt) {
        $stmt->bind_param('i', $messageId);
    }
    $bucket = 'channel';
}

if (!$stmt) {
    http_response_code(404);
    exit('File not found.');
}
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stored = basename((string)($row['attachment_stored_name'] ?? ''));
$original = trim((string)($row['attachment_original_name'] ?? ''));
if (!$row || $stored === '' || $original === '') {
    http_response_code(404);
    exit('File not found.');
}

$path = __DIR__ . '/uploads/chat/' . $bucket . '/' . $stored;
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}

$downloadName = preg_replace('/[^A-Za-z0-9._()\- ]/', '_', basename($original));
if ($downloadName === '') {
    $downloadName = 'chat_attachment';
}
$mime = trim((string)($row['attachment_mime'] ?? '')) ?: 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . addslashes($downloadName) . '"; filename*=UTF-8\'\'' . rawurlencode($downloadName));
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit();
?>
