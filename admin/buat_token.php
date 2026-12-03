<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

// Handle CSV Export (GET)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $rows = $pdo->query('SELECT id, nama, kelas, token, rfid_uid, status_memilih FROM voters ORDER BY kelas ASC, nama ASC')->fetchAll();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="daftar_token_pemilih_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');
    // UTF-8 BOM for Excel compatibility
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Nama', 'Kelas', 'Token', 'UID RFID', 'Status Memilih']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['nama'],
            $r['kelas'],
            $r['token'],
            $r['rfid_uid'] ?: '-',
            ((int)$r['status_memilih'] === 1) ? 'Sudah Digunakan' : 'Belum Digunakan',
        ]);
    }
    fclose($out);
    exit;
}

$voters = $pdo->query('SELECT id, nama, kelas, token, status_memilih FROM voters ORDER BY kelas ASC, nama ASC')->fetchAll();

$pageTitle = 'Generator Token';
$activeMenu = 'token';
$breadcrumbs = [['label' => 'Generator Token', 'href' => 'admin/buat_token.php']];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="row g-4 mb-4">
                <!-- Generate Single Token -->
                <div class="col-lg-6">
                    <div class="card-modern p-4 h-100">
                        <h2 class="h6 fw-bold text-navy mb-2"><i class="fa-solid fa-key text-primary me-2"></i>Generate Token Tunggal</h2>
                        <p class="small text-muted mb-3">Buat ulang token unik kriptografis untuk satu pemilih yang belum menggunakan hak pilihnya.</p>
                        <form action="<?= e(base_url('actions/token_process.php')) ?>" method="POST" data-loading-form>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="generate_single">
                            <div class="mb-3">
                                <label for="single_voter_id" class="form-label fw-semibold small">Pilih Pemilih</label>
                                <select name="voter_id" id="single_voter_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php foreach ($voters as $v): ?>
                                        <?php if ((int)$v['status_memilih'] === 0): ?>
                                            <option value="<?= (int)$v['id'] ?>"><?= e($v['nama']) ?> (<?= e($v['kelas']) ?>) — Token: <?= e($v['token']) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-navy">
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Token Baru
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Bulk Generate & Export -->
                <div class="col-lg-6">
                    <div class="card-modern p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h2 class="h6 fw-bold text-navy mb-2"><i class="fa-solid fa-layer-group text-primary me-2"></i>Generate Token Massal &amp; Ekspor</h2>
                            <p class="small text-muted mb-3">Perbarui token secara acak untuk seluruh pemilih yang belum memilih, atau unduh daftar token dalam format CSV.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <form action="<?= e(base_url('actions/token_process.php')) ?>" method="POST" onsubmit="return confirm('Generate ulang token untuk semua pemilih yang BELUM memilih? Token lama mereka akan diganti.');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="generate_bulk_unvoted">
                                <button type="submit" class="btn btn-accent">
                                    <i class="fa-solid fa-arrows-rotate me-1"></i> Generate Massal (Belum Memilih)
                                </button>
                            </form>
                            <a href="<?= e(base_url('admin/buat_token.php?export=csv')) ?>" class="btn btn-outline-success">
                                <i class="fa-solid fa-file-csv me-1"></i> Ekspor CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Token List Table -->
            <div class="card-modern p-4">
                <h3 class="h6 fw-bold text-navy mb-3">Daftar Token Pemilih</h3>
                <?php if (empty($voters)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-key"></i>
                        <p class="mb-0">Belum ada data pemilih.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Token</th>
                                    <th>Status Token</th>
                                    <th class="text-end">Salin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($voters as $i => $v): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td class="fw-semibold"><?= e($v['nama']) ?></td>
                                        <td><?= e($v['kelas']) ?></td>
                                        <td><code class="bg-light px-2 py-1 rounded border text-dark fw-bold"><?= e($v['token']) ?></code></td>
                                        <td>
                                            <?php if ((int)$v['status_memilih'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success">Sudah Digunakan</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary-subtle text-primary">Aktif / Belum Digunakan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?= e($v['token']) ?>">
                                                <i class="fa-regular fa-copy me-1"></i> Salin
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
