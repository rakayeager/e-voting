<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM voters WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$voter = $stmt->fetch();

if (!$voter) {
    set_flash('danger', 'Data pemilih tidak ditemukan.');
    redirect('admin/pemilih.php');
}

$pageTitle = 'Edit Pemilih';
$activeMenu = 'pemilih';
$breadcrumbs = [
    ['label' => 'Manajemen Pemilih', 'href' => 'admin/pemilih.php'],
    ['label' => 'Edit Pemilih', 'href' => 'admin/pemilih_edit.php?id=' . $id],
];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4" style="max-width: 700px;">
                <h2 class="h5 fw-bold text-navy mb-4">Edit Data Pemilih</h2>

                <form action="<?= e(base_url('actions/pemilih_process.php')) ?>" method="POST" data-loading-form>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$voter['id'] ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" maxlength="100" class="form-control" id="nama" name="nama" value="<?= e($voter['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                        <input type="text" maxlength="30" class="form-control" id="kelas" name="kelas" value="<?= e($voter['kelas']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Token Login</label>
                        <input type="text" class="form-control bg-light" value="<?= e($voter['token']) ?>" readonly>
                        <div class="form-text">Token dapat diperbarui melalui menu Generator Token (selama belum memilih).</div>
                    </div>

                    <div class="mb-3">
                        <label for="rfid_uid" class="form-label fw-semibold small">UID RFID</label>
                        <input type="text" maxlength="100" class="form-control text-uppercase" id="rfid_uid" name="rfid_uid" value="<?= e($voter['rfid_uid'] ?? '') ?>" placeholder="Kosongkan untuk menghapus UID RFID">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Status Pemilihan</label>
                        <div>
                            <?php if ((int)$voter['status_memilih'] === 1): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">Sudah Memilih (Terkunci Permanen)</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">Belum Memilih</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-navy px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                        </button>
                        <a href="<?= e(base_url('admin/pemilih.php')) ?>" class="btn btn-light border">Kembali</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
