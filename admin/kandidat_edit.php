<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM candidates WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$candidate = $stmt->fetch();

if (!$candidate) {
    set_flash('danger', 'Kandidat tidak ditemukan.');
    redirect('admin/kandidat.php');
}

$pageTitle = 'Edit Kandidat';
$activeMenu = 'kandidat';
$breadcrumbs = [
    ['label' => 'Manajemen Kandidat', 'href' => 'admin/kandidat.php'],
    ['label' => 'Edit Kandidat', 'href' => 'admin/kandidat_edit.php?id=' . $id],
];
$extraCss = ['assets/css/admin.css'];

$photoUrl = candidate_photo_url($candidate['foto']);

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4" style="max-width: 820px;">
                <h2 class="h5 fw-bold text-navy mb-4">Edit Kandidat #<?= (int)$candidate['nomor_urut'] ?></h2>

                <form action="<?= e(base_url('actions/kandidat_process.php')) ?>" method="POST" enctype="multipart/form-data" data-loading-form>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$candidate['id'] ?>">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nomor_urut" class="form-label fw-semibold small">Nomor Urut <span class="text-danger">*</span></label>
                            <input type="number" min="1" class="form-control" id="nomor_urut" name="nomor_urut" value="<?= (int)$candidate['nomor_urut'] ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label for="nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" class="form-control" id="nama" name="nama" value="<?= e($candidate['nama']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                            <input type="text" maxlength="30" class="form-control" id="kelas" name="kelas" value="<?= e($candidate['kelas']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="foto" class="form-label fw-semibold small">Ganti Foto (Opsional, maks 2MB)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        </div>

                        <?php if ($photoUrl): ?>
                            <div class="col-12">
                                <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3 border">
                                    <img src="<?= e($photoUrl) ?>" alt="Foto saat ini" class="candidate-thumb">
                                    <div class="small">
                                        <div class="fw-semibold">Foto saat ini tersimpan</div>
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" id="hapus_foto" name="hapus_foto" value="1">
                                            <label class="form-check-label text-danger" for="hapus_foto">Hapus foto saat ini</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="col-12">
                            <label for="visi" class="form-label fw-semibold small">Visi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="visi" name="visi" rows="3" required><?= e($candidate['visi']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label for="misi" class="form-label fw-semibold small">Misi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="misi" name="misi" rows="4" required><?= e($candidate['misi']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= (int)$candidate['is_active'] === 1 ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-semibold" for="is_active">Aktifkan kandidat dalam pemilihan</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-navy px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                        </button>
                        <a href="<?= e(base_url('admin/kandidat.php')) ?>" class="btn btn-light border">Kembali</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
