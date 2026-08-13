<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/profile_helper.php';
require_login();

$userId = (int)($_GET['id'] ?? 0);
if ($userId <= 0) {
    http_response_code(404);
    exit('Image not found.');
}

$hasBlob = auth_user_column_exists($conn, 'profile_picture_data')
    && auth_user_column_exists($conn, 'profile_picture_mime');

$fields = $hasBlob
    ? 'profile_picture, profile_picture_data, profile_picture_mime, profile_picture_updated_at'
    : 'profile_picture';
$stmt = $conn->prepare("SELECT {$fields} FROM users WHERE id = ? AND account_status = 'active' LIMIT 1");
if (!$stmt) {
    http_response_code(500);
    exit('Image unavailable.');
}
$stmt->bind_param('i', $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    http_response_code(404);
    exit('Image not found.');
}

function output_profile_picture_data(string $data, string $mime): void {
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        http_response_code(415);
        exit('Unsupported image.');
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . strlen($data));
    header('Cache-Control: private, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    echo $data;
    exit();
}

function output_profile_picture_file(string $path, string $preferredMime = ''): void {
    if (!is_file($path) || !is_readable($path)) {
        http_response_code(404);
        exit('Image not found.');
    }

    $mime = trim($preferredMime);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        $mime = function_exists('mime_content_type') ? (string)mime_content_type($path) : '';
    }
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        http_response_code(415);
        exit('Unsupported image.');
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($path));
    header('Cache-Control: private, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit();
}

// Existing v16 database-retained pictures continue to work.
if ($hasBlob && !empty($row['profile_picture_data'])) {
    output_profile_picture_data(
        (string)$row['profile_picture_data'],
        trim((string)($row['profile_picture_mime'] ?? ''))
    );
}

$token = trim((string)($row['profile_picture'] ?? ''));
if ($token === '') {
    http_response_code(404);
    exit('Image not found.');
}

// v16.1+: shared profile storage lives outside the replaceable app folder.
$sharedPath = profile_persistent_path_from_token($token);
if ($sharedPath !== null) {
    output_profile_picture_file($sharedPath, trim((string)($row['profile_picture_mime'] ?? '')));
}

// Backward-compatible fallback for file-based pictures from v13-v15.
$stored = basename($token);
$path = __DIR__ . '/uploads/profile_pictures/' . $stored;
if (!is_file($path)) {
    // Search sibling ArgentSphere folders under the same htdocs/web-root.
    $parent = dirname(__DIR__);
    $candidates = glob($parent . '/*/uploads/profile_pictures/' . $stored) ?: [];
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $path = $candidate;
            break;
        }
    }
}

output_profile_picture_file($path, trim((string)($row['profile_picture_mime'] ?? '')));
