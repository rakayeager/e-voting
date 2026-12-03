<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$adminId = (int)$_SESSION['admin_id'];
$stmt = $pdo->prepare('SELECT id, username, password, created_at, updated_at FROM admins WHERE id = ? LIMIT 1');
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('admin/profile.php');

    $currentPass = (string)($_POST['current_password'] ?? '');
    $newPass = (string)($_POST['new_password'] ?? '');
    $confirmPass = (string)($_POST['confirm_password'] ?? '');

    if ($currentPass === '' || $newPass === '' || $confirmPass === '') {
        set_flash('danger', 'Semua kolom password wajib diisi.');
        redirect('admin/profile.php');
    }
    if (!password_verify($currentPass, $admin['password'])) {
        set_flash('danger', 'Password saat ini tidak sesuai.');
        redirect('admin/profile.php');
    }
    if (strlen($newPass) < 8) {
        set_flash('danger', 'Password baru minimal 8 karakter.');
        redirect('admin/profile.php');
    }
    if ($newPass !== $confirmPass) {
        set_flash('danger', 'Konfirmasi password baru tidak cocok.');
        redirect('admin/profile.php');
    }

    $hash = password_hash($newPass, PASSWORD_BCRYPT);
    $upd = $pdo->prepare('UPDATE admins SET password = ? WHERE id = ?');
    $upd->execute([$hash, $adminId]);

    set_flash('success', 'Password administrator berhasil diperbarui.');
    redirect('admin/profile.php');
}

$pageTitle = 'Profil Administrator';
$activeMenu = 'profile';
$breadcrumbs = [['label' => 'Profil Admin', 'href' => 'admin/profile.php']];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-modern p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar-circle bg-navy text-white" style="width: 54px; height: 54px; font-size: 1.3rem;">
                                <?= e(strtoupper(substr($admin['username'], 0, 1))) ?>
                            </div>
                            <div>
                                <h2 class="h5 fw-bold text-navy mb-0"><?= e($admin['username']) ?></h2>
                                <span class="badge bg-primary-subtle text-primary">Administrator</span>
                            </div>
                        </div>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">ID Admin</span>
                                <span class="fw-semibold">#<?= (int)$admin['id'] ?></span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Dibuat Pada</span>
                                <span class="fw-semibold"><?= e(format_datetime($admin['created_at'])) ?></span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Diperbarui</span>
                                <span class="fw-semibold"><?= e(format_datetime($admin['updated_at'])) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card-modern p-4">
                        <h3 class="h6 fw-bold text-navy mb-3">Ubah Password</h3>
                        <form method="POST" action="<?= e(base_url('admin/profile.php')) ?>" data-loading-form>
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-semibold small">Password Saat Ini</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label fw-semibold small">Password Baru (min. 8 karakter)</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="8" required>
                            </div>
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required>
                            </div>
                            <button type="submit" class="btn btn-navy">
                                <i class="fa-solid fa-key me-1"></i> Perbarui Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
