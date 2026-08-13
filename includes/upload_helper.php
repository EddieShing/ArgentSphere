<?php
/* =====================================================================
   FILE: includes/upload_helper.php
   PURPOSE: Server-verified validation and storage for ticket files.
===================================================================== */

declare(strict_types=1);

$ALLOWED_UPLOAD_TYPES = [
    'pdf'  => 'application/pdf',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls'  => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'ppt'  => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'gif'  => 'image/gif',
    'webp' => 'image/webp',
    'txt'  => 'text/plain',
    'csv'  => 'text/csv',
    'zip'  => 'application/zip',
];

$MAX_UPLOAD_SIZE_BYTES = 10 * 1024 * 1024;

function upload_zip_support_available(): bool {
    return class_exists(ZipArchive::class);
}

function upload_zip_dependent_extensions(): array {
    return ['zip', 'docx', 'xlsx', 'pptx'];
}

function get_allowed_upload_types(): array {
    $types = $GLOBALS['ALLOWED_UPLOAD_TYPES'] ?? [];
    if (!is_array($types)) return [];
    if (!upload_zip_support_available()) {
        foreach (upload_zip_dependent_extensions() as $extension) {
            unset($types[$extension]);
        }
    }
    return $types;
}

function get_max_upload_size_bytes(): int {
    return max(1, (int)($GLOBALS['MAX_UPLOAD_SIZE_BYTES'] ?? 10485760));
}

function upload_validation_rules(): array {
    $ole = ['application/x-ole-storage', 'application/cdfv2', 'application/vnd.ms-office'];
    return [
        'pdf' => ['mimes' => ['application/pdf'], 'kind' => 'pdf'],
        'jpg' => ['mimes' => ['image/jpeg'], 'kind' => 'image'],
        'jpeg' => ['mimes' => ['image/jpeg'], 'kind' => 'image', 'stored_ext' => 'jpg'],
        'png' => ['mimes' => ['image/png'], 'kind' => 'image'],
        'gif' => ['mimes' => ['image/gif'], 'kind' => 'image'],
        'webp' => ['mimes' => ['image/webp'], 'kind' => 'image'],
        'txt' => ['mimes' => ['text/plain'], 'kind' => 'text'],
        'csv' => ['mimes' => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'], 'kind' => 'text'],
        'doc' => ['mimes' => array_merge(['application/msword'], $ole), 'kind' => 'ole'],
        'xls' => ['mimes' => array_merge(['application/vnd.ms-excel'], $ole), 'kind' => 'ole'],
        'ppt' => ['mimes' => array_merge(['application/vnd.ms-powerpoint'], $ole), 'kind' => 'ole'],
        'docx' => ['mimes' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], 'kind' => 'docx'],
        'xlsx' => ['mimes' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'], 'kind' => 'xlsx'],
        'pptx' => ['mimes' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'], 'kind' => 'pptx'],
        'zip' => ['mimes' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed'], 'kind' => 'zip'],
    ];
}

function upload_detect_mime(string $path): string {
    static $cache = [];
    if (isset($cache[$path])) return $cache[$path];
    if (!function_exists('finfo_open')) return $cache[$path] = '';
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo === false) return $cache[$path] = '';
    $mime = finfo_file($finfo, $path);
    finfo_close($finfo);
    return $cache[$path] = (is_string($mime) ? strtolower(trim($mime)) : '');
}

function upload_pdf_is_valid(string $path): bool {
    $size = @filesize($path);
    if (!is_int($size) || $size < 8) return false;
    $handle = @fopen($path, 'rb');
    if (!$handle) return false;
    $head = (string)fread($handle, 8);
    $tailSize = min(4096, $size);
    fseek($handle, -$tailSize, SEEK_END);
    $tail = (string)fread($handle, $tailSize);
    fclose($handle);
    return str_starts_with($head, '%PDF-') && str_contains($tail, '%%EOF');
}

function upload_image_is_valid(string $path, string $mime): bool {
    $info = @getimagesize($path);
    if ($info === false || strtolower((string)($info['mime'] ?? '')) !== $mime) return false;
    $width = (int)($info[0] ?? 0);
    $height = (int)($info[1] ?? 0);
    return $width > 0 && $height > 0 && $width <= 12000 && $height <= 12000;
}

function upload_ole_is_valid(string $path): bool {
    $handle = @fopen($path, 'rb');
    if (!$handle) return false;
    $signature = fread($handle, 8);
    fclose($handle);
    return $signature === hex2bin('D0CF11E0A1B11AE1');
}

function upload_text_is_valid(string $path): bool {
    $sample = @file_get_contents($path, false, null, 0, 1048576);
    if (!is_string($sample) || str_contains($sample, "\0")) return false;
    return !function_exists('mb_check_encoding') || mb_check_encoding($sample, 'UTF-8');
}

function upload_zip_is_valid(string $path, string $kind): bool {
    if (!class_exists(ZipArchive::class)) return false;
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) return false;
    $valid = true;
    $total = 0;
    $hasContentTypes = false;
    $requiredPrefix = match ($kind) { 'docx' => 'word/', 'xlsx' => 'xl/', 'pptx' => 'ppt/', default => '' };
    $hasRequiredPrefix = $requiredPrefix === '';
    if ($zip->numFiles > 500) $valid = false;
    for ($i = 0; $valid && $i < $zip->numFiles; $i++) {
        $name = (string)$zip->getNameIndex($i);
        $stat = $zip->statIndex($i);
        if (!is_array($stat)
            || str_starts_with($name, '/')
            || preg_match('~(^|/)\.\.(/|$)~', $name)
            || preg_match('~^[A-Za-z]:[\\\\/]~', $name)) {
            $valid = false;
            break;
        }
        $total += (int)($stat['size'] ?? 0);
        if ($total > 50 * 1024 * 1024) { $valid = false; break; }
        if (strcasecmp($name, '[Content_Types].xml') === 0) $hasContentTypes = true;
        if ($requiredPrefix !== '' && str_starts_with($name, $requiredPrefix)) $hasRequiredPrefix = true;
        if ($kind === 'zip' && preg_match('/\.(?:php[0-9]?|phtml|phar|cgi|pl|py|jsp|asp|aspx|sh|bat|cmd|exe|dll|so)$/i', $name)) {
            $valid = false;
            break;
        }
    }
    $zip->close();
    if ($kind !== 'zip') $valid = $valid && $hasContentTypes && $hasRequiredPrefix;
    return $valid;
}

function upload_content_is_valid(string $path, string $kind, string $mime): bool {
    return match ($kind) {
        'pdf' => upload_pdf_is_valid($path),
        'image' => upload_image_is_valid($path, $mime),
        'text' => upload_text_is_valid($path),
        'ole' => upload_ole_is_valid($path),
        'zip', 'docx', 'xlsx', 'pptx' => upload_zip_is_valid($path, $kind),
        default => false,
    };
}

function validate_upload($file, $allowedUploadTypes = null, $maxUploadSizeBytes = null): array {
    if (!is_array($file)) return ['Invalid upload data received.'];
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) return [];
    $name = trim((string)($file['name'] ?? 'Attachment')) ?: 'Attachment';
    if ($error !== UPLOAD_ERR_OK) return [$name . ': upload failed (error code ' . $error . ').'];

    $tmp = (string)($file['tmp_name'] ?? '');
    $size = (int)($file['size'] ?? 0);
    $max = is_numeric($maxUploadSizeBytes) ? max(1, (int)$maxUploadSizeBytes) : get_max_upload_size_bytes();
    if ($tmp === '' || !is_uploaded_file($tmp)) return [$name . ': invalid upload source.'];
    if ($size <= 0) return [$name . ': the selected file is empty.'];
    if ($size > $max) return [$name . ': file is larger than ' . round($max / 1048576, 1) . 'MB.'];
    if (str_contains($name, "\0")) return [$name . ': invalid filename.'];

    $allowed = is_array($allowedUploadTypes) ? $allowedUploadTypes : get_allowed_upload_types();
    $extension = strtolower(pathinfo(basename(str_replace('\\', '/', $name)), PATHINFO_EXTENSION));
    if (!upload_zip_support_available() && in_array($extension, upload_zip_dependent_extensions(), true)) {
        return [$name . ': this server does not have PHP ZipArchive enabled. Use PDF, legacy DOC/XLS/PPT, image, TXT, or CSV, or ask hosting to enable the zip extension.'];
    }
    if (!upload_zip_support_available()) {
        foreach (upload_zip_dependent_extensions() as $unsupported) unset($allowed[$unsupported]);
    }
    $rules = upload_validation_rules();
    if ($extension === '' || !isset($allowed[$extension], $rules[$extension])) {
        return [$name . ': file type .' . ($extension ?: '(none)') . ' is not allowed.'];
    }

    $mime = upload_detect_mime($tmp);
    if ($mime === '') return [$name . ': the server Fileinfo extension could not verify this file.'];
    $allowedMimes = array_map('strtolower', (array)$rules[$extension]['mimes']);
    if (!in_array($mime, $allowedMimes, true)) return [$name . ': file content does not match the extension.'];
    if (!upload_content_is_valid($tmp, (string)$rules[$extension]['kind'], $mime)) {
        return [$name . ': file content is invalid, corrupted, or unsafe.'];
    }
    return [];
}

function upload_stored_extension(array $file): string {
    $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    $rule = upload_validation_rules()[$extension] ?? [];
    return (string)($rule['stored_ext'] ?? $extension);
}

function upload_prepare_directory(string $path): bool {
    if (!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) return false;
    @chmod($path, 0750);
    return true;
}

function store_upload($file, $ticketId) {
    $errors = validate_upload($file);
    if ($errors) return false;
    $destDir = __DIR__ . '/../uploads/tickets/' . (int)$ticketId;
    if (!upload_prepare_directory($destDir)) return false;
    $extension = upload_stored_extension($file);
    $storedName = bin2hex(random_bytes(24)) . ($extension !== '' ? '.' . $extension : '');
    $destPath = $destDir . '/' . $storedName;
    if (!move_uploaded_file((string)$file['tmp_name'], $destPath)) return false;
    @chmod($destPath, 0640);
    return $storedName;
}

function copy_upload_to_ticket($file, $ticketId) {
    $errors = validate_upload($file);
    if ($errors) return false;
    $destDir = __DIR__ . '/../uploads/tickets/' . (int)$ticketId;
    if (!upload_prepare_directory($destDir)) return false;
    $extension = upload_stored_extension($file);
    $storedName = bin2hex(random_bytes(24)) . ($extension !== '' ? '.' . $extension : '');
    $destPath = $destDir . '/' . $storedName;
    if (!copy((string)$file['tmp_name'], $destPath)) return false;
    @chmod($destPath, 0640);
    return $storedName;
}
