<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/work_ticket_helper.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT a.*, wt.id AS ticket_id FROM work_ticket_attachments a JOIN work_tickets wt ON wt.id = a.work_ticket_id WHERE a.id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$file = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$file || !work_ticket_find($conn, (int)$file['ticket_id'])) { http_response_code(404); exit('Attachment not found.'); }
$path = __DIR__ . '/uploads/work_tickets/' . (int)$file['ticket_id'] . '/' . basename((string)$file['stored_name']);
if (!is_file($path)) { http_response_code(404); exit('Attachment file is missing.'); }
header('Content-Type: ' . ($file['mime_type'] ?: 'application/octet-stream'));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . str_replace('"', '', (string)$file['original_name']) . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit();
