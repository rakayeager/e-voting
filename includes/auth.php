<?php
/**
 * Authentication & Role-Based Access Control
 * Strictly separates admin_id and voter_id session keys.
 */

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0;
}

function is_voter_logged_in(): bool
{
    return isset($_SESSION['voter_id']) && (int)$_SESSION['voter_id'] > 0;
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('warning', 'Silakan login sebagai administrator untuk mengakses halaman ini.');
        redirect('login_admin.php');
    }
}

function require_voter(): void
{
    if (!is_voter_logged_in()) {
        set_flash('warning', 'Silakan login sebagai pemilih terlebih dahulu.');
        redirect('login_pemilih.php');
    }
}

function login_admin(array $admin): void
{
    session_regenerate_id(true);
    // Clear any voter session keys to prevent role mixing
    unset($_SESSION['voter_id'], $_SESSION['voter_nama'], $_SESSION['voter_kelas']);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_username'] = (string)$admin['username'];
    $_SESSION['last_activity'] = time();
}

function login_voter(array $voter): void
{
    session_regenerate_id(true);
    // Clear any admin session keys to prevent role mixing
    unset($_SESSION['admin_id'], $_SESSION['admin_username']);
    $_SESSION['voter_id'] = (int)$voter['id'];
    $_SESSION['voter_nama'] = (string)$voter['nama'];
    $_SESSION['voter_kelas'] = (string)$voter['kelas'];
    $_SESSION['last_activity'] = time();
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}
