<?php
declare(strict_types=1);
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/productivity_suite.php';
require_login();
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, max-age=0');
if (!auth_can_comment()) { http_response_code(403); echo json_encode(['ok'=>false,'users'=>[]]); exit; }
$context = strtolower(trim((string)($_GET['context'] ?? '')));
$id = (int)($_GET['id'] ?? 0);
$query = substr(trim((string)($_GET['q'] ?? '')), 0, 50);
if ($id <= 0 || !in_array($context, ['delivery','work'], true)) { http_response_code(422); echo json_encode(['ok'=>false,'users'=>[]]); exit; }
$ticket = null;
if ($context === 'delivery') {
    $stmt = $conn->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $ticket = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$ticket || !user_can_view_ticket($ticket)) $ticket = null;
} else {
    $ticket = work_ticket_find($conn, $id);
}
if (!$ticket) { http_response_code(404); echo json_encode(['ok'=>false,'users'=>[]]); exit; }
$users = productivity_find_mention_users($conn, $context, $ticket, $query, 10);
$out = [];
foreach ($users as $user) {
    $name = trim((string)($user['full_name'] ?? '')) ?: (string)$user['username'];
    $contextLabel = (string)($user['role'] ?? '');
    if (($user['role'] ?? '') === 'staff') $contextLabel = (string)($user['branch'] ?? 'Branch');
    elseif (($user['role'] ?? '') === 'department') $contextLabel = (string)($user['department'] ?? 'Department');
    elseif (($user['role'] ?? '') === 'admin') $contextLabel = 'MIS Administrator';
    $out[] = ['username'=>(string)$user['username'], 'name'=>$name, 'context'=>$contextLabel];
}
echo json_encode(['ok'=>true,'users'=>$out], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
