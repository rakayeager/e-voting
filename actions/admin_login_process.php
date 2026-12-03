<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

require_csrf('login_admin.php');

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

set_old_input(['username' => $username]);

if ($username === '' || $password === '') {
    set_flash('danger', 'Username dan password wajib diisi.');
    redirect('login_admin.php');
}

try {
    $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        set_flash('danger', 'Username atau password salah.');
        redirect('login_admin.php');
    }

    clear_old_input();
    login_admin($admin);
    set_flash('success', 'Selamat datang kembali, ' . $admin['username'] . '!');
    redirect('admin/dashboard.php');
} catch (Throwable $e) {
    error_log('Admin login error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan sistem saat login. Silakan coba lagi.');
    redirect('login_admin.php');
}
