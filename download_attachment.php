<?php
/* =====================================================================
   FILE: download_attachment.php
   PURPOSE: Serves an uploaded ticket attachment for download.
            Files live outside direct web access (see uploads/.htaccess),
            so this is the ONLY way to retrieve them. It re-checks that
            the logged-in user's branch is actually involved in the
            parent ticket (or that they're admin) before releasing
            the file — same rule as viewing the ticket itself.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/ticket_workflow.php";
require_login();

$attachmentId = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare("SELECT a.*, t.direction, t.sender_branch, t.receiver_branch, t.dept_tag,
                                t.created_by, t.is_archived, t.archive_request_status
                         FROM ticket_attachments a
                         JOIN tickets t ON a.ticket_id = t.id
                         WHERE a.id = ?");
$stmt->bind_param("i", $attachmentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("File not found.");
}
$file = $result->fetch_assoc();
$stmt->close();

// ---- Permission check: same rule as viewing the ticket ----
if (!user_can_view_ticket($file)) {
    die("Access denied.");
}

$filePath = __DIR__ . "/uploads/tickets/" . $file["ticket_id"] . "/" . $file["stored_name"];

if (!file_exists($filePath)) {
    die("File is missing from the server.");
}

// ---- Stream the file to the browser as a download ----
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="' . basename($file["original_name"]) . '"');
header("Content-Length: " . filesize($filePath));
header("Cache-Control: must-revalidate");
readfile($filePath);
exit();
?>
