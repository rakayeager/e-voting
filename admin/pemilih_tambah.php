<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$pageTitle = 'Tambah Pemilih';
$activeMenu = 'pemilih';
$breadcrumbs = [
    ['label' => 'Manajemen Pemilih', 'href' => 'admin/pemilih.php'],
    ['label' => 'Tambah Pemilih', 'href' => 'admin/pemilih_tambah.php'],
];
$extraCss = ['assets/css/admin.css'];

$oldNama  = old_input('nama');
$oldKelas = old_input('kelas');
$oldRfid  = old_input('rfid_uid');
clear_old_input();

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4" style="max-width: 700px;">
                <h2 class="h5 fw-bold text-navy mb-2">Form Tambah Pemilih Baru</h2>
                <p class="small text-muted mb-4">Token unik kriptografis akan dibuat secara otomatis oleh sistem menggunakan <code>random_bytes()</code>.</p>

                <form action="<?= e(base_url('actions/pemilih_process.php')) ?>" method="POST" data-loading-form>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="create">

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" maxlength="100" class="form-control" id="nama" name="nama" value="<?= e($oldNama) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                        <input type="text" maxlength="30" class="form-control" id="kelas" name="kelas" value="<?= e($oldKelas) ?>" placeholder="Contoh: XII RPL 1" required>
                    </div>

                    <div class="mb-4">
                        <label for="rfid_uid" class="form-label fw-semibold small">UID RFID (Opsional)</label>
                        <input type="text" maxlength="100" class="form-control text-uppercase" id="rfid_uid" name="rfid_uid" value="<?= e($oldRfid) ?>" placeholder="Kosongkan jika belum ada kartu RFID">
                        <div class="form-text">Anda juga dapat mendaftarkan UID RFID nanti melalui menu Registrasi RFID.</div>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-navy px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pemilih
                        </button>
                        <a href="<?= e(base_url('admin/pemilih.php')) ?>" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
