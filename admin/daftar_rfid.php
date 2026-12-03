<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$selectedVoterId = (int)($_GET['voter_id'] ?? 0);
$search = trim((string)($_GET['q'] ?? ''));

$params = [];
$whereSql = '';
if ($search !== '') {
    $whereSql = 'WHERE nama LIKE ? OR kelas LIKE ? OR rfid_uid LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
}

$stmt = $pdo->prepare("SELECT id, nama, kelas, token, rfid_uid, status_memilih FROM voters $whereSql ORDER BY kelas ASC, nama ASC");
$stmt->execute($params);
$voters = $stmt->fetchAll();

$allVoters = $pdo->query('SELECT id, nama, kelas, rfid_uid FROM voters ORDER BY kelas ASC, nama ASC')->fetchAll();

$pageTitle = 'Registrasi RFID';
$activeMenu = 'rfid';
$breadcrumbs = [['label' => 'Registrasi RFID', 'href' => 'admin/daftar_rfid.php']];
$extraCss = ['assets/css/admin.css', 'assets/css/voter.css'];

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
                        <h2 class="h6 fw-bold text-navy mb-2"><i class="fa-solid fa-id-card-clip text-primary me-2"></i>Daftarkan / Perbarui UID RFID</h2>
                        <p class="small text-muted mb-3">Pilih siswa, lalu tempelkan kartu pada RFID reader USB (keyboard-wedge) atau masukkan UID secara manual.</p>

                        <div id="adminRfidIndicator" class="rfid-status-box is-waiting mb-3 d-flex align-items-center gap-3">
                            <i class="fa-solid fa-wifi fa-rotate-90 fs-4"></i>
                            <div>
                                <div class="fw-bold small" id="adminRfidTitle">Reader Siap</div>
                                <div class="small opacity-75" id="adminRfidDesc">Klik kolom UID lalu tempelkan kartu RFID.</div>
                            </div>
                        </div>

                        <form action="<?= e(base_url('actions/rfid_process.php')) ?>" method="POST" data-loading-form>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="save_uid">

                            <div class="mb-3">
                                <label for="voter_id" class="form-label fw-semibold small">Pilih Siswa <span class="text-danger">*</span></label>
                                <select name="voter_id" id="voter_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php foreach ($allVoters as $av): ?>
                                        <option value="<?= (int)$av['id'] ?>" <?= $selectedVoterId === (int)$av['id'] ? 'selected' : '' ?>>
                                            <?= e($av['nama']) ?> (<?= e($av['kelas']) ?>) <?= !empty($av['rfid_uid']) ? '— [' . e($av['rfid_uid']) . ']' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="adminRfidInput" class="form-label fw-semibold small">UID RFID <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-barcode text-primary"></i></span>
                                    <input type="text" class="form-control text-uppercase fw-semibold" id="adminRfidInput" name="rfid_uid" maxlength="100" placeholder="Contoh: A1B2C3D4" required autofocus autocomplete="off">
                                </div>
                                <div class="form-text">UID harus unik dan tidak boleh dipakai oleh siswa lain.</div>
                            </div>

                            <button type="submit" class="btn btn-navy w-100">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan UID RFID
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card-modern p-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                            <h3 class="h6 fw-bold text-navy mb-0">Status Registrasi RFID Siswa</h3>
                            <form method="GET" class="d-flex gap-1">
                                <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Cari siswa / UID...">
                                <button type="submit" class="btn btn-sm btn-primary"><i class="fa-solid fa-search"></i></button>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>UID RFID</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($voters)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Tidak ada data siswa ditemukan.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($voters as $v): ?>
                                            <tr>
                                                <td class="fw-semibold"><?= e($v['nama']) ?></td>
                                                <td><?= e($v['kelas']) ?></td>
                                                <td>
                                                    <?php if (!empty($v['rfid_uid'])): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                            <i class="fa-solid fa-check me-1"></i><?= e($v['rfid_uid']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-muted border">Belum Terdaftar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <a href="<?= e(base_url('admin/daftar_rfid.php?voter_id=' . (int)$v['id'])) ?>" class="btn btn-sm btn-outline-primary">
                                                        Pilih
                                                    </a>
                                                    <?php if (!empty($v['rfid_uid'])): ?>
                                                        <form action="<?= e(base_url('actions/rfid_process.php')) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus UID RFID dari siswa ini?');">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="action" value="clear_uid">
                                                            <input type="hidden" name="voter_id" value="<?= (int)$v['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus UID">
                                                                <i class="fa-solid fa-unlink"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('adminRfidInput');
    const box = document.getElementById('adminRfidIndicator');
    const title = document.getElementById('adminRfidTitle');
    const desc = document.getElementById('adminRfidDesc');
    if (input && box) {
        input.addEventListener('input', function () {
            const v = input.value.trim();
            box.classList.remove('is-waiting', 'is-detected');
            if (v.length > 0) {
                box.classList.add('is-detected');
                title.textContent = 'Kartu Terbaca';
                desc.textContent = 'UID: ' + v.toUpperCase();
            } else {
                box.classList.add('is-waiting');
                title.textContent = 'Reader Siap';
                desc.textContent = 'Klik kolom UID lalu tempelkan kartu RFID.';
            }
        });
    }
});
</script>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
