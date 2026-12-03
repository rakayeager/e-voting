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

$voteCheck = $pdo->prepare('SELECT 1 FROM votes WHERE voter_id = ? LIMIT 1');
$voteCheck->execute([$id]);
$hasVoted = ((int)$voter['status_memilih'] === 1) || (bool)$voteCheck->fetchColumn();

$pageTitle = 'Hapus Pemilih';
$activeMenu = 'pemilih';
$breadcrumbs = [
    ['label' => 'Manajemen Pemilih', 'href' => 'admin/pemilih.php'],
    ['label' => 'Hapus Pemilih', 'href' => 'admin/pemilih_hapus.php?id=' . $id],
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
                <h2 class="h5 fw-bold text-danger mb-3"><i class="fa-solid fa-triangle-exclamation me-2"></i>Konfirmasi Hapus Pemilih</h2>

                <?php if ($hasVoted): ?>
                    <div class="alert alert-warning border-0">
                        Pemilih <strong><?= e($voter['nama']) ?></strong> sudah menggunakan hak pilih dan memiliki riwayat suara sehingga tidak dapat dihapus.
                    </div>
                    <a href="<?= e(base_url('admin/pemilih.php')) ?>" class="btn btn-navy">Kembali ke Daftar Pemilih</a>
                <?php else: ?>
                    <p class="mb-4">Apakah Anda yakin ingin menghapus pemilih <strong><?= e($voter['nama']) ?></strong> (<?= e($voter['kelas']) ?>)?</p>
                    <form action="<?= e(base_url('actions/pemilih_process.php')) ?>" method="POST" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$voter['id'] ?>">
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fa-solid fa-trash me-1"></i> Ya, Hapus Pemilih
                        </button>
                        <a href="<?= e(base_url('admin/pemilih.php')) ?>" class="btn btn-light border">Batal</a>
                    </form>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
