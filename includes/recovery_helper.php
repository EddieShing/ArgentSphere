<?php
/* =====================================================================
   FILE: includes/recovery_helper.php
   PURPOSE: Account password/reset and restoration request workflow.
===================================================================== */

function recovery_table_exists(mysqli $conn): bool {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }
    $result = $conn->query("SHOW TABLES LIKE 'account_recovery_requests'");
    $exists = $result && $result->num_rows > 0;
    return $exists;
}

function recovery_request_type_label(string $type): string {
    $labels = [
        'password_reset' => 'Password Reset',
        'restore_access' => 'Account Restoration',
        'password_and_restore' => 'Password Reset & Account Restoration',
    ];
    return $labels[$type] ?? 'Account Recovery';
}

function recovery_status_label(string $status): string {
    $labels = [
        'pending' => 'Pending Review',
        'under_review' => 'Under Review',
        'approved' => 'Approved / Completed',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];
    return $labels[$status] ?? ucwords(str_replace('_', ' ', $status));
}

function recovery_complete_request(
    mysqli $conn,
    int $requestId,
    int $reviewerId,
    string $status,
    string $remarks,
    int $targetUserId = 0
): void {
    if ($requestId <= 0 || !recovery_table_exists($conn)) {
        return;
    }
    $status = in_array($status, ['approved', 'rejected', 'under_review', 'cancelled'], true)
        ? $status
        : 'approved';
    $sql = "UPDATE account_recovery_requests
            SET status = ?, reviewed_by = ?, reviewed_at = NOW(), review_remarks = ?, updated_at = NOW()
            WHERE id = ? AND status IN ('pending','under_review')";
    if ($targetUserId > 0) {
        $sql .= ' AND user_id = ?';
    }
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return;
    }
    if ($targetUserId > 0) {
        $stmt->bind_param('sisii', $status, $reviewerId, $remarks, $requestId, $targetUserId);
    } else {
        $stmt->bind_param('sisi', $status, $reviewerId, $remarks, $requestId);
    }
    $stmt->execute();
    $stmt->close();
}

function recovery_open_request_for_user(mysqli $conn, int $userId): ?array {
    if ($userId <= 0 || !recovery_table_exists($conn)) {
        return null;
    }
    $stmt = $conn->prepare(
        "SELECT * FROM account_recovery_requests
         WHERE user_id = ? AND status IN ('pending','under_review')
         ORDER BY created_at DESC LIMIT 1"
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
?>
