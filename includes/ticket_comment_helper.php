<?php
/* =====================================================================
   FILE: includes/ticket_comment_helper.php
   PURPOSE: Ticket discussion table checks and participant notifications.
===================================================================== */

require_once __DIR__ . '/notification_helper.php';
require_once __DIR__ . '/ticket_workflow.php';

function ticket_comments_table_exists(mysqli $conn): bool {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }

    $result = $conn->query("SHOW TABLES LIKE 'ticket_comments'");
    $exists = $result && $result->num_rows > 0;
    return $exists;
}

function compact_comment_preview(string $comment, int $maxLength = 110): string {
    $preview = preg_replace('/\s+/u', ' ', trim($comment));
    if ($preview === null) {
        $preview = trim($comment);
    }

    if (function_exists('mb_strlen') && mb_strlen($preview, 'UTF-8') > $maxLength) {
        return mb_substr($preview, 0, $maxLength - 1, 'UTF-8') . '…';
    }
    if (strlen($preview) > $maxLength) {
        return substr($preview, 0, $maxLength - 3) . '...';
    }
    return $preview;
}

function notify_ticket_comment_participants(
    mysqli $conn,
    array $ticket,
    int $authorId,
    string $authorName,
    string $comment
): void {
    if (!notifications_table_exists($conn)) {
        return;
    }

    $recipientIds = [];

    $addUser = static function (int $id) use (&$recipientIds, $authorId): void {
        if ($id > 0 && $id !== $authorId) {
            $recipientIds[$id] = true;
        }
    };

    $addUser((int)($ticket['created_by'] ?? 0));

    $senderBranch = trim((string)($ticket['sender_branch'] ?? ''));
    $receiverBranch = trim((string)($ticket['receiver_branch'] ?? ''));
    $hubBranch = trim((string)($ticket['hub_branch'] ?? ''));
    $department = trim((string)($ticket['dept_tag'] ?? ''));
    $direction = (string)($ticket['direction'] ?? '');

    // System administrators receive ticket discussion notifications.
    $adminResult = $conn->query("SELECT id FROM users WHERE account_status = 'active' AND role = 'admin'");
    if ($adminResult) {
        while ($row = $adminResult->fetch_assoc()) {
            $addUser((int)$row['id']);
        }
    }

    $notifyStaffBranch = static function (string $branch) use ($conn, $addUser): void {
        if ($branch === '') {
            return;
        }
        $stmt = $conn->prepare(
            "SELECT id FROM users
             WHERE account_status = 'active'
               AND role = 'staff'
               AND LOWER(branch) = LOWER(?)"
        );
        if (!$stmt) {
            return;
        }
        $stmt->bind_param('s', $branch);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $addUser((int)$row['id']);
        }
        $stmt->close();
    };

    $notifyDepartment = static function (string $departmentName) use ($conn, $addUser): void {
        if ($departmentName === '') {
            return;
        }
        $stmt = $conn->prepare(
            "SELECT id FROM users
             WHERE account_status = 'active'
               AND role = 'department'
               AND LOWER(department) = LOWER(?)"
        );
        if (!$stmt) {
            return;
        }
        $stmt->bind_param('s', $departmentName);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $addUser((int)$row['id']);
        }
        $stmt->close();
    };

    if ($direction === 'department_to_department') {
        $notifyDepartment($senderBranch);
        $notifyDepartment($receiverBranch);
    } else {
        $notifyStaffBranch($senderBranch);
        if ($receiverBranch !== '' && strcasecmp($receiverBranch, 'Head Office') !== 0) {
            $notifyStaffBranch($receiverBranch);
        }
        if ($hubBranch !== '') {
            $notifyStaffBranch($hubBranch);
        }
        if ($direction === 'branch_to_ho') {
            $notifyDepartment('Admin');
        } elseif ($direction === 'ho_to_branch') {
            $notifyDepartment(ticket_stock_management_department());
        }
        $notifyDepartment($department);
    }

    $ticketNo = (string)($ticket['ticket_no'] ?? 'ticket');
    $message = 'New discussion comment on ' . $ticketNo . ' from ' . $authorName . ': ' . compact_comment_preview($comment);

    foreach (array_keys($recipientIds) as $userId) {
        create_user_notification($conn, (int)$userId, (int)$ticket['id'], $message, 'ticket_comment');
    }
}
?>
