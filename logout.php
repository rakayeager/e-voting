<?php
require_once __DIR__ . '/includes/bootstrap.php';

$wasAdmin = is_admin_logged_in();
logout_user();

session_start();
set_flash('info', 'Anda telah berhasil logout dari sistem.');
redirect($wasAdmin ? 'login_admin.php' : 'index.php');
