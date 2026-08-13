<?php
/* =====================================================================
   FILE: includes/profile_helper.php
   PURPOSE: Shared profile-loading and account-label helpers.
===================================================================== */

require_once __DIR__ . '/auth.php';

function load_profile_user(mysqli $conn, int $userId): ?array {
    $stmt = $conn->prepare(
        "SELECT id, username, full_name, chat_nickname, profile_picture,
                profile_picture_mime, profile_picture_updated_at,
                role, access_level, branch, department, email,
                email_notifications_enabled, recovery_email, recovery_email_bound_at,
                contact_number, account_status, last_login, last_chat_activity_at,
                password_changed_at, last_password_reset_at, force_password_change,
                created_at, updated_at
         FROM users WHERE id = ? LIMIT 1"
    );
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function profile_role_label(string $role, string $accessLevel = 'limited'): string {
    if ($role === 'admin') {
        return 'MIS Administrator - Full Access';
    }
    $type = $role === 'department' ? 'Department Account' : 'Branch Account';
    return $type . ' - ' . auth_access_level_label($accessLevel, $role);
}

function profile_assignment(array $user): string {
    if (($user['role'] ?? '') === 'department') {
        return trim((string)($user['department'] ?? '')) ?: 'Head Office';
    }
    return trim((string)($user['branch'] ?? '')) ?: 'Head Office';
}

function profile_email_handle(array $user): string {
    $email = trim((string)($user['email'] ?? ''));
    return $email !== '' ? '@' . $email : 'Email not provided';
}

/**
 * Returns a storage directory outside the replaceable ArgentSphere app folder.
 * Example: C:\\xampp\\htdocs\\argentsphere_storage\\profile_pictures
 *
 * The location may be overridden with ARGENTSPHERE_PROFILE_STORAGE.
 */
function profile_persistent_storage_root(): string {
    $configured = trim((string)getenv('ARGENTSPHERE_PROFILE_STORAGE'));
    if ($configured !== '') {
        return rtrim($configured, "\\/ ");
    }

    return dirname(__DIR__, 2)
        . DIRECTORY_SEPARATOR . 'argentsphere_storage'
        . DIRECTORY_SEPARATOR . 'profile_pictures';
}

function profile_ensure_persistent_storage(): bool {
    $root = profile_persistent_storage_root();
    if (!is_dir($root) && !@mkdir($root, 0755, true) && !is_dir($root)) {
        return false;
    }

    // Prevent direct browser access when Apache honors .htaccess.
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

function profile_extension_for_mime(string $mime): string {
    if ($mime === 'image/png') {
        return 'png';
    }
    if ($mime === 'image/webp') {
        return 'webp';
    }
    return 'jpg';
}

/**
 * Stores an image outside the versioned application folder and returns a safe
 * database token such as shared:user_7_abcd1234.jpg.
 */
function profile_store_persistent_image(string $data, string $mime, int $userId): ?string {
    if ($data === '' || $userId <= 0 || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return null;
    }
    if (!profile_ensure_persistent_storage()) {
        return null;
    }

    $extension = profile_extension_for_mime($mime);
    $filename = 'user_' . $userId . '_' . hash('sha256', $data . microtime(true) . random_bytes(8)) . '.' . $extension;
    $root = profile_persistent_storage_root();
    $finalPath = $root . DIRECTORY_SEPARATOR . $filename;
    $temporaryPath = $root . DIRECTORY_SEPARATOR . '.' . $filename . '.tmp';

    $bytes = @file_put_contents($temporaryPath, $data, LOCK_EX);
    if ($bytes === false || $bytes !== strlen($data)) {
        @unlink($temporaryPath);
        return null;
    }
    @chmod($temporaryPath, 0644);

    if (!@rename($temporaryPath, $finalPath)) {
        @unlink($temporaryPath);
        return null;
    }

    return 'shared:' . $filename;
}

function profile_persistent_path_from_token(string $token): ?string {
    if (strpos($token, 'shared:') !== 0) {
        return null;
    }

    $filename = basename(substr($token, 7));
    if ($filename === '' || $filename !== substr($token, 7)) {
        return null;
    }

    return profile_persistent_storage_root() . DIRECTORY_SEPARATOR . $filename;
}

function profile_delete_persistent_image(string $token): void {
    $path = profile_persistent_path_from_token($token);
    if ($path !== null && is_file($path)) {
        @unlink($path);
    }
}

?>
