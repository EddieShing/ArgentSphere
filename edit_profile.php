<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/activity_logger.php';
require_once 'includes/chat_helper.php';
require_once 'includes/chat_upload_helper.php';
require_once 'includes/csrf.php';
require_once 'includes/profile_helper.php';
require_once 'includes/notification_helper.php';
require_once 'includes/account_security.php';
require_login();

$error = '';
$success = '';
$userId = (int)current_user_id();
$user = load_profile_user($conn, $userId);
if (!$user) {
    auth_end_session('account_missing');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your session token expired. Refresh the page and try again.';
    } else {
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $chatNickname = trim((string)($_POST['chat_nickname'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $contact = trim((string)($_POST['contact_number'] ?? ''));
        $emailNotifications = isset($_POST['email_notifications_enabled']) ? 1 : 0;
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        $removePicture = isset($_POST['remove_profile_picture']);
        $pictureFile = $_FILES['profile_picture'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $passwordWillChange = $newPassword !== '';
        $oldEmail = trim((string)($user['email'] ?? ''));
        $emailWillChange = strcasecmp($email, $oldEmail) !== 0;
        $pictureErrors = profile_validate_image($pictureFile);

        $nicknameLength = function_exists('mb_strlen') ? mb_strlen($chatNickname, 'UTF-8') : strlen($chatNickname);
        if ($fullName === '') {
            $error = 'Full name is required.';
        } elseif ($nicknameLength > 80) {
            $error = 'Chat nickname is limited to 80 characters.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif ($emailNotifications === 1 && $email === '') {
            $error = 'Enter a valid email address before enabling email notifications.';
        } elseif (($passwordWillChange || $emailWillChange) && $currentPassword === '') {
            $error = 'Enter your current password before changing the email address or password.';
        } elseif ($passwordWillChange && !account_security_password_is_acceptable($newPassword)) {
            $error = 'New password must contain at least 8 characters.';
        } elseif ($passwordWillChange && $newPassword !== $confirmPassword) {
            $error = 'Password confirmation does not match.';
        } elseif (!empty($pictureErrors)) {
            $error = $pictureErrors[0];
        }

        $passwordRow = null;
        if ($error === '' && ($passwordWillChange || $emailWillChange)) {
            $passwordStmt = $conn->prepare(
                'SELECT password, role, branch, department, username, full_name FROM users WHERE id = ? LIMIT 1'
            );
            $passwordStmt->bind_param('i', $userId);
            $passwordStmt->execute();
            $passwordRow = $passwordStmt->get_result()->fetch_assoc();
            $passwordStmt->close();
            if (!$passwordRow || !password_verify($currentPassword, (string)$passwordRow['password'])) {
                $error = 'The current password is incorrect.';
            } elseif ($passwordWillChange && password_verify($newPassword, (string)$passwordRow['password'])) {
                $error = 'Choose a new password that is different from your current password.';
            }
        }

        $pictureData = null;
        $pictureMime = null;
        $oldPictureToken = (string)($user['profile_picture'] ?? '');
        $pictureToken = $oldPictureToken;
        $newPersistentToken = null;
        $pictureAction = 'keep';
        if ($error === '' && ($pictureFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $pictureData = file_get_contents((string)$pictureFile['tmp_name']);
            if ($pictureData === false) {
                $error = 'The profile picture could not be read.';
            } else {
                $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
                $pictureMime = $finfo ? (string)finfo_file($finfo, (string)$pictureFile['tmp_name']) : (string)($pictureFile['type'] ?? '');
                if ($finfo) {
                    finfo_close($finfo);
                }
                if (!in_array($pictureMime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    $error = 'Only JPG, PNG, and WebP profile pictures are allowed.';
                } else {
                    $pictureAction = 'replace';
                }
            }
        } elseif ($removePicture) {
            $pictureToken = '';
            $pictureAction = 'remove';
        }

        if ($error === '') {
            $conn->begin_transaction();
            try {
                $profileUpdate = $conn->prepare(
                    "UPDATE users
                     SET full_name = ?, chat_nickname = ?, email = ?, contact_number = ?,
                         email_notifications_enabled = ?
                     WHERE id = ?"
                );
                $profileUpdate->bind_param('ssssii', $fullName, $chatNickname, $email, $contact, $emailNotifications, $userId);
                if (!$profileUpdate->execute()) {
                    throw new RuntimeException('Unable to update profile information: ' . $profileUpdate->error);
                }
                $profileUpdate->close();

                if ($pictureAction === 'replace') {
                    // Store outside the replaceable app folder first. This avoids
                    // MySQL packet/BLOB limits and keeps the image when the
                    // ArgentSphere folder is renamed or replaced.
                    $newPersistentToken = profile_store_persistent_image(
                        (string)$pictureData,
                        (string)$pictureMime,
                        $userId
                    );

                    if ($newPersistentToken !== null) {
                        $pictureToken = $newPersistentToken;
                        $pictureUpdate = $conn->prepare(
                            "UPDATE users
                             SET profile_picture = ?, profile_picture_data = NULL,
                                 profile_picture_mime = ?, profile_picture_updated_at = NOW()
                             WHERE id = ?"
                        );
                        if (!$pictureUpdate) {
                            throw new RuntimeException('Unable to prepare the profile-picture update.');
                        }
                        $pictureUpdate->bind_param('ssi', $pictureToken, $pictureMime, $userId);
                        if (!$pictureUpdate->execute()) {
                            throw new RuntimeException('Unable to link the retained profile picture to the account.');
                        }
                        $pictureUpdate->close();
                    } else {
                        // Compatibility fallback for servers where the shared
                        // storage directory cannot be created. Direct string
                        // binding is more reliable than send_long_data on some
                        // XAMPP/MariaDB installations.
                        $pictureToken = 'db-' . hash('sha256', (string)$pictureData) . '-' . time();
                        $pictureUpdate = $conn->prepare(
                            "UPDATE users
                             SET profile_picture = ?, profile_picture_data = ?, profile_picture_mime = ?,
                                 profile_picture_updated_at = NOW()
                             WHERE id = ?"
                        );
                        if (!$pictureUpdate) {
                            throw new RuntimeException('Profile storage is unavailable. Ask MIS to repair the profile-picture database schema.');
                        }
                        $pictureBinary = (string)$pictureData;
                        $pictureUpdate->bind_param('sssi', $pictureToken, $pictureBinary, $pictureMime, $userId);
                        if (!$pictureUpdate->execute()) {
                            $pictureUpdate->close();
                            throw new RuntimeException('Profile storage is unavailable. Ask MIS to repair the profile-picture database schema.');
                        }
                        $pictureUpdate->close();
                    }
                } elseif ($pictureAction === 'remove') {
                    $pictureUpdate = $conn->prepare(
                        "UPDATE users
                         SET profile_picture = NULL, profile_picture_data = NULL,
                             profile_picture_mime = '', profile_picture_updated_at = NOW()
                         WHERE id = ?"
                    );
                    if (!$pictureUpdate) {
                        throw new RuntimeException('Unable to prepare the profile-picture removal.');
                    }
                    $pictureUpdate->bind_param('i', $userId);
                    if (!$pictureUpdate->execute()) {
                        throw new RuntimeException('Unable to remove the profile picture.');
                    }
                    $pictureUpdate->close();
                }

                if ($passwordWillChange) {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $passwordUpdate = $conn->prepare(
                        "UPDATE users
                         SET password = ?, force_password_change = 0,
                             password_changed_at = NOW(), password_changed_by = ?,
                             failed_login_attempts = 0, last_failed_login_at = NULL,
                             locked_until = NULL, auth_version = auth_version + 1
                         WHERE id = ?"
                    );
                    $passwordUpdate->bind_param('sii', $hash, $userId, $userId);
                    if (!$passwordUpdate->execute()) {
                        throw new RuntimeException('Unable to change the account password.');
                    }
                    $passwordUpdate->close();
                }

                $conn->commit();

                if (($pictureAction === 'replace' || $pictureAction === 'remove')
                    && $oldPictureToken !== ''
                    && $oldPictureToken !== $pictureToken) {
                    profile_delete_persistent_image($oldPictureToken);
                }

                $_SESSION['full_name'] = $fullName;

                if ($emailWillChange) {
                    record_account_security_event(
                        $conn,
                        $userId,
                        $userId,
                        'email_changed',
                        'Notification email changed from ' . ($oldEmail !== '' ? $oldEmail : '[not set]') . ' to ' . ($email !== '' ? $email : '[removed]') . '.'
                    );
                    if (!is_admin()) {
                        $eventUser = array_merge($user, ['full_name' => $fullName, 'username' => current_username()]);
                        notify_mis_admins_of_account_event(
                            $conn,
                            $userId,
                            'Security notice: ' . account_security_display_name($eventUser) . ' (@' . current_username() . ') changed the account notification email from ' . ($oldEmail !== '' ? $oldEmail : '[not set]') . ' to ' . ($email !== '' ? $email : '[removed]') . '.',
                            'account_email_changed',
                            $userId
                        );
                    }
                }

                if ($passwordWillChange) {
                    $versionStmt = $conn->prepare('SELECT auth_version FROM users WHERE id = ?');
                    $versionStmt->bind_param('i', $userId);
                    $versionStmt->execute();
                    $versionRow = $versionStmt->get_result()->fetch_assoc();
                    $versionStmt->close();
                    $_SESSION['auth_version'] = max(1, (int)($versionRow['auth_version'] ?? 1));

                    $eventUser = array_merge($user, ['full_name' => $fullName, 'username' => current_username()]);
                    $displayName = account_security_display_name($eventUser);
                    $assignment = account_security_assignment($eventUser);
                    record_account_security_event(
                        $conn,
                        $userId,
                        $userId,
                        'password_changed',
                        'The account owner changed the password through Edit Profile.'
                    );
                    if (!is_admin()) {
                        notify_mis_admins_of_account_event(
                            $conn,
                            $userId,
                            "Security notice: {$displayName} (@" . current_username() . ") from {$assignment} changed the account password at " . date('M d, Y g:i A') . '.',
                            'account_password_changed',
                            $userId
                        );
                    }
                }

                log_activity(
                    $conn,
                    'update_profile',
                    (string)current_username(),
                    ($passwordWillChange || $emailWillChange)
                        ? 'Updated profile details and changed a security-sensitive email or password field.'
                        : 'Updated profile details, email notification setting, chat nickname, or folder-independent retained profile picture.'
                );
                $success = ($passwordWillChange || $emailWillChange)
                    ? 'Profile security changes were saved. MIS was notified when required.'
                    : 'Profile changes were saved successfully.';
                $user = load_profile_user($conn, $userId);
            } catch (Throwable $exception) {
                $conn->rollback();
                if ($newPersistentToken !== null) {
                    profile_delete_persistent_image($newPersistentToken);
                }
                $error = $exception->getMessage();
            }
        }
    }
}

$avatarUrl = chat_profile_picture_url($user);
$pageTitle = 'Edit Profile';
require_once 'includes/header.php';
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-pencil-square"></i></div><div><h1 class="page-title">Edit Profile</h1><div class="page-subtitle">Update your profile details, chat identity, profile picture, email alerts, or password.</div></div></div>
  <div class="page-hero-actions"><a href="profile.php" class="btn btn-outline-secondary"><i class="bi bi-person-badge me-1"></i> View User Details</a></div>
</div>

<div class="row g-4">
  <div class="col-xl-4">
    <div class="card p-4 text-center form-aside-card">
      <div class="profile-avatar mx-auto mb-3" data-avatar-container>
        <?php if ($avatarUrl !== ''): ?>
          <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES) ?>" alt="Profile" data-avatar-image
               onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
          <i class="bi bi-person-fill d-none" data-avatar-fallback></i>
        <?php else: ?>
          <i class="bi bi-person-fill" data-avatar-fallback></i>
        <?php endif; ?>
      </div>
      <h5 class="mb-1"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h5>
      <div class="text-muted small"><?= htmlspecialchars(profile_email_handle($user)) ?></div>
      <div class="text-muted small mt-2">Profile pictures are retained in protected shared storage and remain available after replacing or renaming the ArgentSphere folder.</div>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="card p-4">
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

      <form method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Internal Chat Nickname</label>
            <input type="text" name="chat_nickname" class="form-control" value="<?= htmlspecialchars($user['chat_nickname']) ?>" maxlength="80" placeholder="Optional chat display name">
            <div class="form-text">This changes the displayed name in Internal Chat only.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            <div class="form-text">Username and account recovery are controlled by MIS.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="profile_picture" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG, or WebP. Maximum size: 5MB.</div>
            <?php if (!empty($user['profile_picture'])): ?>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_profile_picture" value="1" id="removeProfilePicture">
                <label class="form-check-label" for="removeProfilePicture">Remove current profile picture</label>
              </div>
            <?php endif; ?>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
            <div class="form-text">Displayed in Chat as @email-address and used for optional notification copies.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($user['contact_number']) ?>" maxlength="30">
          </div>
          <div class="col-12">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="email_notifications_enabled" value="1" id="emailNotifications"
                     <?= (int)($user['email_notifications_enabled'] ?? 1) === 1 ? 'checked' : '' ?>>
              <label class="form-check-label" for="emailNotifications">Send a copy of ArgentSphere notifications to my email address</label>
            </div>
            <div class="form-text">Email delivery requires PHP mail/SMTP configuration on the server. In-system notifications always remain available.</div>
          </div>
        </div>

        <hr class="my-4">
        <h6 class="mb-1"><i class="bi bi-shield-lock"></i> Change Password</h6>
        <p class="text-muted small">Leave the password fields blank to keep the current password. MIS receives a security alert when a branch or department changes its password.</p>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" autocomplete="current-password"></div>
          <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" minlength="8" autocomplete="new-password"><div class="form-text">Minimum of 8 characters.</div></div>
          <div class="col-md-4"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" minlength="8" autocomplete="new-password"></div>
        </div>

        <div class="form-actions mt-4"><button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Save Profile Changes</button><a href="profile.php" class="btn btn-outline-secondary px-4">Cancel</a></div>
      </form>
    </div>
  </div>
</div>

<style>
.profile-avatar{width:120px;height:120px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#e7f1ff;color:#0d6efd;font-size:3rem;overflow:hidden;border:3px solid #fff;box-shadow:0 3px 12px rgba(0,0,0,.15)}
.profile-avatar img{width:100%;height:100%;object-fit:cover}
</style>
<script>
document.querySelectorAll('[data-avatar-image]').forEach(function (image) {
  image.addEventListener('error', function () {
    image.classList.add('d-none');
    const fallback = image.parentElement.querySelector('[data-avatar-fallback]');
    if (fallback) fallback.classList.remove('d-none');
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
