<?php
// Secure bootstrap: sessions, security helpers, and common config
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    // Use secure session settings
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Require DB config
require_once __DIR__ . '/config.php';

// Set default timezone (Iraq/Baghdad)
date_default_timezone_set('Asia/Baghdad');

// Use UTF-8 everywhere
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: no-referrer-when-downgrade');

// Simple output-escaping helper
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// CSRF
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">';
}
function check_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            die('Invalid CSRF token');
        }
    }
}

// Remember-me token helpers (store hash in DB)
function generate_remember_token(): array {
    $raw = bin2hex(random_bytes(32));
    $hash = hash('sha256', $raw);
    return [$raw, $hash];
}
function remember_set_cookie(string $name, string $valueRaw, int $days = 30): void {
    $expires = time() + (86400 * $days);
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    setcookie($name, $valueRaw, [
        'expires' => $expires,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
?>
