<?php
/* Secure upload rules for chat file transfers and profile images. */
declare(strict_types=1);
require_once __DIR__ . '/upload_helper.php';

function chat_allowed_extensions(): array {
    return ['pdf','doc','docx','xls','xlsx','ppt','pptx','jpg','jpeg','png','gif','webp','txt','csv','zip'];
}

function chat_validate_attachment(array $file, int $maxBytes = 10485760): array {
    $all = get_allowed_upload_types();
    $subset = [];
    foreach (chat_allowed_extensions() as $extension) {
        if (isset($all[$extension])) $subset[$extension] = $all[$extension];
    }
    $errors = validate_upload($file, $subset, $maxBytes);
    return array_map(static fn(string $message): string => str_replace('Attachment:', 'Chat attachment:', $message), $errors);
}

function chat_store_attachment(array $file, string $bucket = 'messages') {
    if (chat_validate_attachment($file)) return false;
    $bucket = preg_replace('/[^a-z0-9_-]/i', '', $bucket) ?: 'messages';
    $base = __DIR__ . '/../uploads/chat/' . $bucket;
    if (!upload_prepare_directory($base)) return false;
    $extension = upload_stored_extension($file);
    $stored = bin2hex(random_bytes(24)) . ($extension !== '' ? '.' . $extension : '');
    $destination = $base . '/' . $stored;
    if (!move_uploaded_file((string)$file['tmp_name'], $destination)) return false;
    @chmod($destination, 0640);
    return $stored;
}

function chat_detect_mime(string $tmpPath): string {
    return upload_detect_mime($tmpPath) ?: 'application/octet-stream';
}

function profile_validate_image(array $file, int $maxBytes = 5242880): array {
    $allowed = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
    return validate_upload($file, $allowed, $maxBytes);
}

function profile_store_image(array $file, int $userId) {
    if (profile_validate_image($file)) return false;
    $base = __DIR__ . '/../uploads/profile_pictures';
    if (!upload_prepare_directory($base)) return false;
    $extension = upload_stored_extension($file);
    $stored = 'user_' . $userId . '_' . bin2hex(random_bytes(20)) . '.' . $extension;
    $path = $base . '/' . $stored;
    if (!move_uploaded_file((string)$file['tmp_name'], $path)) return false;
    @chmod($path, 0640);
    return $stored;
}
