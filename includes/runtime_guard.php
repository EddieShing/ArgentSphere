<?php
declare(strict_types=1);
/* =====================================================================
   FILE: includes/runtime_guard.php
   PURPOSE: Central production-safe PHP runtime logging and fatal-error guard.
===================================================================== */

if (!defined('ARGENTSPHERE_RUNTIME_GUARD')) {
    define('ARGENTSPHERE_RUNTIME_GUARD', true);

    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    ini_set('expose_php', '0');

    $argentRuntimeRoot = dirname(__DIR__);
    $argentRuntimeLogDir = $argentRuntimeRoot . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($argentRuntimeLogDir)) {
        @mkdir($argentRuntimeLogDir, 0750, true);
    }
    if (is_dir($argentRuntimeLogDir) && is_writable($argentRuntimeLogDir)) {
        ini_set('error_log', $argentRuntimeLogDir . DIRECTORY_SEPARATOR . 'php-error.log');
    }

    try {
        $argentRequestId = bin2hex(random_bytes(8));
    } catch (Throwable $exception) {
        $argentRequestId = substr(hash('sha256', uniqid('', true)), 0, 16);
    }
    define('ARGENTSPHERE_REQUEST_ID', $argentRequestId);
    if (!headers_sent()) {
        header('X-ArgentSphere-Request-ID: ' . ARGENTSPHERE_REQUEST_ID);
    }

    /** @return bool */
    function argentsphere_runtime_expects_json(): bool
    {
        $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
        $requestedWith = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        $script = strtolower(basename((string)($_SERVER['SCRIPT_NAME'] ?? '')));
        return str_contains($accept, 'application/json')
            || $requestedWith === 'xmlhttprequest'
            || str_ends_with($script, '_api.php')
            || in_array($script, ['chat_api.php', 'mention_users_api.php', 'system_notification_api.php'], true);
    }

    function argentsphere_runtime_log(Throwable $exception, string $kind = 'uncaught'): void
    {
        $message = sprintf(
            '[ArgentSphere][%s][request:%s] %s: %s in %s:%d',
            $kind,
            ARGENTSPHERE_REQUEST_ID,
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        );
        error_log($message . "\n" . $exception->getTraceAsString());
    }

    function argentsphere_runtime_render_failure(): void
    {
        if (!headers_sent()) {
            http_response_code(500);
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        }

        if (argentsphere_runtime_expects_json()) {
            if (!headers_sent()) header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'ok' => false,
                'error' => 'A system error occurred. Please try again or contact MIS.',
                'request_id' => ARGENTSPHERE_REQUEST_ID,
            ], JSON_UNESCAPED_SLASHES);
            return;
        }

        if (!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
        $requestId = htmlspecialchars(ARGENTSPHERE_REQUEST_ID, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>ArgentSphere | SilverWorks — System Error</title><style>body{margin:0;background:#f4f6f9;color:#172033;font-family:system-ui,-apple-system,"Segoe UI",sans-serif}'
            . '.wrap{min-height:100vh;display:grid;place-items:center;padding:24px}.card{max-width:620px;background:#fff;border:1px solid #dbe3ef;border-radius:18px;padding:28px;box-shadow:0 18px 50px rgba(15,23,42,.10)}'
            . 'h1{margin:0 0 10px;font-size:1.45rem}p{line-height:1.55;color:#526078}.ref{display:inline-block;margin-top:8px;padding:7px 10px;border-radius:8px;background:#eef2f7;color:#334155;font:600 .82rem ui-monospace,monospace}</style></head>'
            . '<body><main class="wrap"><section class="card"><h1>ArgentSphere could not complete this request.</h1>'
            . '<p>Please reload the page. If the problem continues, send the reference number below to MIS so the private error log can be checked.</p>'
            . '<span class="ref">Reference: ' . $requestId . '</span></section></main></body></html>';
    }

    set_exception_handler(static function (Throwable $exception): void {
        argentsphere_runtime_log($exception);
        argentsphere_runtime_render_failure();
    });

    register_shutdown_function(static function (): void {
        $error = error_get_last();
        if (!$error || !in_array((int)$error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            return;
        }
        $exception = new ErrorException(
            (string)$error['message'],
            0,
            (int)$error['type'],
            (string)$error['file'],
            (int)$error['line']
        );
        argentsphere_runtime_log($exception, 'fatal');
        if (!headers_sent()) {
            argentsphere_runtime_render_failure();
        }
    });
}
