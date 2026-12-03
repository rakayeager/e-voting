<?php
/**
 * Centralized Session Configuration & Timeout Management
 */

if (session_status() === PHP_SESSION_NONE) {
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => (defined('BASE_URL') && BASE_URL !== '') ? BASE_URL . '/' : '/',
        'domain'   => '',
        'secure'   => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_name('EVOTING_SESSID');
    session_start();
}

// Enforce session inactivity timeout for authenticated users
$timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 1800;
if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > $timeout) {
    $wasAdmin = isset($_SESSION['admin_id']);
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    session_start();
    $_SESSION['flash_messages'][] = [
        'type' => 'warning',
        'message' => 'Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan login kembali.',
    ];
    if ($wasAdmin) {
        header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/evoting') . '/login_admin.php');
        exit;
    }
}

if (isset($_SESSION['admin_id']) || isset($_SESSION['voter_id'])) {
    $_SESSION['last_activity'] = time();
}
