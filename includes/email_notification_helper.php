<?php
/* =====================================================================
   FILE: includes/email_notification_helper.php
   PURPOSE: Optional email delivery for in-system notifications.

   The notification is always retained in ArgentSphere. Email delivery uses
   PHP mail() and therefore requires SMTP/sendmail configuration on the web
   server. Failed email attempts remain in email_notification_queue for MIS.
===================================================================== */

function argent_email_queue_exists(mysqli $conn): bool {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }
    $result = $conn->query("SHOW TABLES LIKE 'email_notification_queue'");
    $exists = $result && $result->num_rows > 0;
    return $exists;
}

function argent_email_user_columns_ready(mysqli $conn): bool {
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    $email = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    $enabled = $conn->query("SHOW COLUMNS FROM users LIKE 'email_notifications_enabled'");
    $ready = $email && $email->num_rows > 0 && $enabled && $enabled->num_rows > 0;
    return $ready;
}

function argent_email_from_address(): string {
    $configured = trim((string)(getenv('ARGENTSPHERE_FROM_EMAIL') ?: ''));
    return filter_var($configured, FILTER_VALIDATE_EMAIL)
        ? $configured
        : 'no-reply@argentsphere.local';
}

function argent_email_from_name(): string {
    $configured = trim((string)(getenv('ARGENTSPHERE_FROM_NAME') ?: ''));
    return $configured !== '' ? str_replace(["\r", "\n"], '', $configured) : 'ArgentSphere';
}

function argent_email_subject(string $type, string $message): string {
    $labels = [
        'archive_request' => 'Archive Review Notification',
        'account_security' => 'Account Security Notification',
        'account_locked' => 'Account Lock Security Alert',
        'account_password_changed' => 'Password Change Security Alert',
        'account_recovery_request' => 'Account Recovery Request',
        'account_recovery_update' => 'Account Recovery Update',
        'account_email_changed' => 'Account Email Security Alert',
        'account_access_changed' => 'Account Access Security Alert',
        'account_hard_reset' => 'Account Hard Reset Notification',
        'account_restored' => 'Account Restoration Notification',
        'account_deactivated' => 'Account Deactivation Notification',
        'mis_recovery_key_rotated' => 'MIS Recovery Key Security Alert',
        'mis_emergency_recovery' => 'MIS Emergency Recovery Alert',
        'announcement' => 'System Announcement',
        'sla_warning' => 'SLA Warning',
        'sla_breach' => 'SLA Breach Alert',
        'sla_escalation' => 'SLA Supervisor Escalation',
        'sla_reminder' => 'Overdue SLA Reminder',
    ];
    $subject = $labels[$type] ?? 'ArgentSphere Notification';
    if (preg_match('/\b((?:TCKT|REQ|SRV)-[A-Z0-9-]+)\b/i', $message, $match)) {
        $subject .= ' - ' . strtoupper($match[1]);
    }
    return $subject;
}


function argent_queue_email_to_address(
    mysqli $conn,
    ?int $userId,
    string $email,
    string $subject,
    string $message,
    string $type = 'general'
): void {
    if (!argent_email_queue_exists($conn)) {
        return;
    }
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return;
    }
    $subject = trim(str_replace(["\r", "\n"], '', $subject));
    if ($subject === '') {
        $subject = argent_email_subject($type, $message);
    }
    $body = "ArgentSphere Notification\n\n" . $message
        . "\n\nThis is an automated security message. Never send passwords through email or public chat.";
    $duplicate = $conn->prepare(
        "SELECT id FROM email_notification_queue
         WHERE email = ? AND subject = ? AND message = ?
           AND created_at >= (NOW() - INTERVAL 2 MINUTE) LIMIT 1"
    );
    if ($duplicate) {
        $duplicate->bind_param('sss', $email, $subject, $body);
        $duplicate->execute();
        $exists = $duplicate->get_result()->num_rows > 0;
        $duplicate->close();
        if ($exists) {
            return;
        }
    }
    $insert = $conn->prepare(
        "INSERT INTO email_notification_queue
            (user_id, notification_id, email, subject, message, status, attempts)
         VALUES (?, NULL, ?, ?, ?, 'pending', 0)"
    );
    if (!$insert) {
        return;
    }
    $insert->bind_param('isss', $userId, $email, $subject, $body);
    if ($insert->execute()) {
        $queueId = (int)$insert->insert_id;
        $insert->close();
        argent_attempt_email_queue_item($conn, $queueId);
        return;
    }
    $insert->close();
}

function argent_queue_email_for_user(
    mysqli $conn,
    int $userId,
    string $message,
    string $type = 'general',
    ?int $notificationId = null
): void {
    if ($userId <= 0 || !argent_email_queue_exists($conn) || !argent_email_user_columns_ready($conn)) {
        return;
    }

    $stmt = $conn->prepare(
        "SELECT email, email_notifications_enabled, account_status
         FROM users WHERE id = ? LIMIT 1"
    );
    if (!$stmt) {
        return;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $email = trim((string)($user['email'] ?? ''));
    $allowInactive = in_array($type, ['account_recovery_request', 'account_recovery_update', 'account_deactivated'], true);
    if (((($user['account_status'] ?? 'active') !== 'active') && !$allowInactive)
        || (int)($user['email_notifications_enabled'] ?? 0) !== 1
        || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $subject = argent_email_subject($type, $message);
    $body = "ArgentSphere Notification\n\n" . $message
        . "\n\nSign in to ArgentSphere to review the complete record."
        . "\n\nThis is an automated notification. Do not send passwords through email or public chat.";

    $duplicate = $conn->prepare(
        "SELECT id FROM email_notification_queue
         WHERE user_id = ? AND email = ? AND subject = ? AND message = ?
           AND created_at >= (NOW() - INTERVAL 2 MINUTE)
         LIMIT 1"
    );
    if ($duplicate) {
        $duplicate->bind_param('isss', $userId, $email, $subject, $body);
        $duplicate->execute();
        $exists = $duplicate->get_result()->num_rows > 0;
        $duplicate->close();
        if ($exists) {
            return;
        }
    }

    $insert = $conn->prepare(
        "INSERT INTO email_notification_queue
            (user_id, notification_id, email, subject, message, status, attempts)
         VALUES (?, ?, ?, ?, ?, 'pending', 0)"
    );
    if (!$insert) {
        return;
    }
    $insert->bind_param('iisss', $userId, $notificationId, $email, $subject, $body);
    if (!$insert->execute()) {
        $insert->close();
        return;
    }
    $queueId = (int)$insert->insert_id;
    $insert->close();

    argent_attempt_email_queue_item($conn, $queueId);
}

function argent_attempt_email_queue_item(mysqli $conn, int $queueId): bool {
    if ($queueId <= 0 || !argent_email_queue_exists($conn)) {
        return false;
    }

    $stmt = $conn->prepare(
        "SELECT id, email, subject, message, status, attempts
         FROM email_notification_queue WHERE id = ? LIMIT 1"
    );
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('i', $queueId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row || ($row['status'] ?? '') === 'sent') {
        return false;
    }

    $to = str_replace(["\r", "\n"], '', trim((string)$row['email']));
    $subject = str_replace(["\r", "\n"], '', trim((string)$row['subject']));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || $subject === '') {
        $error = 'Invalid destination email or subject.';
        $update = $conn->prepare(
            "UPDATE email_notification_queue
             SET status = 'failed', attempts = attempts + 1, last_error = ?, last_attempt_at = NOW()
             WHERE id = ?"
        );
        if ($update) {
            $update->bind_param('si', $error, $queueId);
            $update->execute();
            $update->close();
        }
        return false;
    }

    $fromEmail = argent_email_from_address();
    $fromName = argent_email_from_name();
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $fromName . ' <' . $fromEmail . '>',
        'Reply-To: ' . $fromEmail,
        'X-Mailer: ArgentSphere/PHP',
    ];

    $sent = false;
    $lastError = '';
    try {
        $sent = @mail($to, $subject, (string)$row['message'], implode("\r\n", $headers));
        if (!$sent) {
            $lastError = 'PHP mail() returned false. Configure SMTP/sendmail on the server.';
        }
    } catch (Throwable $exception) {
        $lastError = $exception->getMessage();
    }

    if ($sent) {
        $update = $conn->prepare(
            "UPDATE email_notification_queue
             SET status = 'sent', attempts = attempts + 1, last_error = NULL,
                 last_attempt_at = NOW(), sent_at = NOW()
             WHERE id = ?"
        );
        if ($update) {
            $update->bind_param('i', $queueId);
            $update->execute();
            $update->close();
        }
        return true;
    }

    $update = $conn->prepare(
        "UPDATE email_notification_queue
         SET status = 'failed', attempts = attempts + 1, last_error = ?, last_attempt_at = NOW()
         WHERE id = ?"
    );
    if ($update) {
        $update->bind_param('si', $lastError, $queueId);
        $update->execute();
        $update->close();
    }
    return false;
}
?>
