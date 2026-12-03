<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$pageTitle = 'Login Administrator';
$currentPage = 'login_admin';
$oldUsername = old_input('username');
clear_old_input();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="card-modern p-4 p-md-5">
                    <div class="text-center mb-4">
                        <img src="<?= e(branding_logo_url()) ?>" alt="Logo" width="56" height="56" class="rounded-3 object-fit-cover mb-3">
                        <h1 class="h4 fw-bold text-navy mb-1">Login Administrator</h1>
                        <p class="small text-muted mb-0">Masuk untuk mengelola pemilihan, kandidat, pemilih, dan Quick Count.</p>
                    </div>

                    <?php require_once __DIR__ . '/includes/alerts.php'; ?>

                    <form action="<?= e(base_url('actions/admin_login_process.php')) ?>" method="POST" data-loading-form novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                                <input type="text" class="form-control" id="username" name="username" value="<?= e($oldUsername) ?>" placeholder="Masukkan username admin" required autofocus autocomplete="username">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password" aria-label="Tampilkan password">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-navy w-100 py-2 fw-semibold">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk ke Panel Admin
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="<?= e(base_url('index.php')) ?>" class="small text-decoration-none text-muted">
                            <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
