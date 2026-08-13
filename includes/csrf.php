<?php
/* =====================================================================
   FILE: includes/csrf.php
   PURPOSE: Small CSRF helper for new chat and ticket-discussion forms.
===================================================================== */

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function csrf_is_valid(?string $token): bool {
    $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
    return $sessionToken !== ''
        && is_string($token)
        && hash_equals($sessionToken, $token);
}
?>
