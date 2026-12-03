<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('
    SELECT c.*, COUNT(v.id) AS jumlah_suara
    FROM candidates c
    LEFT JOIN votes v ON v.candidate_id = c.id
    WHERE c.id = ?
    GROUP BY c.id
    LIMIT 1
');
$stmt->execute([$id]);
$candidate = $stmt->fetch();

if (!$candidate) {
    set_flash('danger', 'Kandidat tidak ditemukan.');
    redirect('admin/kandidat.php');
}

$pageTitle = 'Hapus Kandidat';
$activeMenu = 'kandidat';
$breadcrumbs = [
    ['label' => 'Manajemen Kandidat', 'href' => 'admin/kandidat.php'],
    ['label' => 'Hapus Kandidat', 'href' => 'admin/kandidat_hapus.php?id=' . $id],
];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <div class="card-modern p-4" style="max-width: 600px;">
                <h2 class="h5 fw-bold text-danger mb-3"><i class="fa-solid fa-triangle-exclamation me-2"></i>Konfirmasi Hapus Kandidat</h2>

                <?php if ((int)$candidate['jumlah_suara'] > 0): ?>
                    <div class="alert alert-warning border-0">
                        Kandidat <strong><?= e($candidate['nama']) ?></strong> sudah memiliki suara masuk sehingga tidak dapat dihapus secara fisik agar riwayat hasil tetap valid. Gunakan tombol <strong>Nonaktifkan</strong> pada halaman daftar kandidat.
                    </div>
                    <a href="<?= e(base_url('admin/kandidat.php')) ?>" class="btn btn-navy">Kembali ke Daftar Kandidat</a>
                <?php else: ?>
                    <p class="mb-4">Apakah Anda yakin ingin menghapus kandidat <strong>#<?= (int)$candidate['nomor_urut'] ?> — <?= e($candidate['nama']) ?></strong> (<?= e($candidate['kelas']) ?>)? Tindakan ini tidak dapat dibatalkan.</p>
                    <form action="<?= e(base_url('actions/kandidat_process.php')) ?>" method="POST" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$candidate['id'] ?>">
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fa-solid fa-trash me-1"></i> Ya, Hapus Kandidat
                        </button>
                        <a href="<?= e(base_url('admin/kandidat.php')) ?>" class="btn btn-light border">Batal</a>
                    </form>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
