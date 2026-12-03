<?php
/**
 * CSRF Protection Utilities
 */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function require_csrf(string $redirectFallback = 'index.php'): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        set_flash('danger', 'Metode permintaan tidak valid.');
        redirect($redirectFallback);
    }

    $token = $_POST['csrf_token'] ?? null;
    if (!verify_csrf_token($token)) {
        set_flash('danger', 'Sesi keamanan (CSRF) tidak valid atau kedaluwarsa. Silakan coba lagi.');
        redirect($redirectFallback);
    }
}
