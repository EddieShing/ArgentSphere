<?php
/* =====================================================================
   FILE: system_notification_api.php
   PURPOSE: Lightweight polling endpoint for system-wide Public Chat and
            Announcement alerts shown throughout ArgentSphere.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/notification_helper.php';
require_once 'includes/chat_helper.php';
require_login();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$userId = (int)current_user_id();
$counts = get_system_channel_notification_counts($conn, $userId);
$notices = get_recent_unread_system_channel_notifications($conn, $userId, 5);

$payloadNotices = [];
foreach ($notices as $notice) {
    $payloadNotices[] = [
        'id' => (int)$notice['id'],
        'type' => (string)$notice['type'],
        'channel' => (string)$notice['channel'],
        'message' => (string)$notice['message'],
        'created_at' => (string)$notice['created_at'],
        'created_label' => date('M d, Y g:i A', strtotime((string)$notice['created_at'])),
        'url' => 'open_notification.php?id=' . (int)$notice['id'],
    ];
}

$response = [
    'ok' => true,
    'system_counts' => $counts,
    'system_total' => (int)$counts['public'] + (int)$counts['announcements'],
    'system_notices' => $payloadNotices,
    'notification_total' => auth_can_notifications()
        ? get_unread_notification_count($conn, $userId)
        : ((int)$counts['public'] + (int)$counts['announcements']),
    'chat_total' => auth_can_chat() ? get_unread_chat_count($conn, $userId) : 0,
];

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
exit();
