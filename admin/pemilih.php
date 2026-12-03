<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$search = trim((string)($_GET['q'] ?? ''));
$filterKelas = trim((string)($_GET['kelas'] ?? ''));
$filterStatus = (string)($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

// Distinct classes for filter dropdown
$classes = $pdo->query('SELECT DISTINCT kelas FROM voters ORDER BY kelas ASC')->fetchAll(PDO::FETCH_COLUMN);

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(nama LIKE ? OR token LIKE ? OR rfid_uid LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($filterKelas !== '') {
    $where[] = 'kelas = ?';
    $params[] = $filterKelas;
}
if ($filterStatus === '0' || $filterStatus === '1') {
    $where[] = 'status_memilih = ?';
    $params[] = (int)$filterStatus;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM voters $whereSql");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listSql = "SELECT * FROM voters $whereSql ORDER BY kelas ASC, nama ASC LIMIT $perPage OFFSET $offset";
$listStmt = $pdo->prepare($listSql);
$listStmt->execute($params);
$voters = $listStmt->fetchAll();

$pageTitle = 'Manajemen Pemilih';
$activeMenu = 'pemilih';
$breadcrumbs = [['label' => 'Manajemen Pemilih', 'href' => 'admin/pemilih.php']];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h2 class="h5 fw-bold text-navy mb-1">Daftar Pemilih (Siswa)</h2>
                        <p class="small text-muted mb-0">Total ditemukan: <strong><?= $totalRows ?></strong> pemilih.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 no-print">
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-print me-1"></i> Cetak Daftar
                        </button>
                        <a href="<?= e(base_url('admin/pemilih_tambah.php')) ?>" class="btn btn-navy btn-sm">
                            <i class="fa-solid fa-user-plus me-1"></i> Tambah Pemilih
                        </a>
                    </div>
                </div>

                <!-- Filter & Search -->
                <form method="GET" action="<?= e(base_url('admin/pemilih.php')) ?>" class="row g-2 mb-4 no-print">
                    <div class="col-md-4">
                        <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="Cari nama, token, atau UID RFID...">
                    </div>
                    <div class="col-md-3">
                        <select name="kelas" class="form-select form-select-sm">
                            <option value="">-- Semua Kelas --</option>
                            <?php foreach ($classes as $kls): ?>
                                <option value="<?= e($kls) ?>" <?= $filterKelas === $kls ? 'selected' : '' ?>><?= e($kls) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="0" <?= $filterStatus === '0' ? 'selected' : '' ?>>Belum Memilih</option>
                            <option value="1" <?= $filterStatus === '1' ? 'selected' : '' ?>>Sudah Memilih</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="fa-solid fa-magnifying-glass me-1"></i>Filter</button>
                        <a href="<?= e(base_url('admin/pemilih.php')) ?>" class="btn btn-light btn-sm border" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
                    </div>
                </form>

                <?php if (empty($voters)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-user-slash"></i>
                        <h3 class="h6 fw-bold">Data Pemilih Tidak Ditemukan</h3>
                        <p class="small mb-3">Tidak ada pemilih yang sesuai dengan filter atau belum ada data pemilih.</p>
                        <a href="<?= e(base_url('admin/pemilih_tambah.php')) ?>" class="btn btn-primary btn-sm">Tambah Pemilih</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Token</th>
                                    <th>Status RFID</th>
                                    <th>Status Pemilihan</th>
                                    <th class="text-end no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($voters as $idx => $v): ?>
                                    <tr>
                                        <td><?= $offset + $idx + 1 ?></td>
                                        <td class="fw-semibold text-navy"><?= e($v['nama']) ?></td>
                                        <td><?= e($v['kelas']) ?></td>
                                        <td>
                                            <code class="bg-light px-2 py-1 rounded border text-dark fw-semibold"><?= e($v['token']) ?></code>
                                            <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-secondary no-print" data-copy-text="<?= e($v['token']) ?>" title="Salin Token">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <?php if (!empty($v['rfid_uid'])): ?>
                                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                    <i class="fa-solid fa-id-card me-1"></i><?= e($v['rfid_uid']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">Belum Terdaftar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ((int)$v['status_memilih'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="fa-solid fa-check-circle me-1"></i>Sudah Memilih
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                    <i class="fa-regular fa-clock me-1"></i>Belum Memilih
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap no-print">
                                            <a href="<?= e(base_url('admin/daftar_rfid.php?voter_id=' . (int)$v['id'])) ?>" class="btn btn-sm btn-outline-info" title="Kelola RFID">
                                                <i class="fa-solid fa-id-card-clip"></i>
                                            </a>
                                            <a href="<?= e(base_url('admin/pemilih_edit.php?id=' . (int)$v['id'])) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <?php if ((int)$v['status_memilih'] === 0): ?>
                                                <a href="<?= e(base_url('admin/pemilih_hapus.php?id=' . (int)$v['id'])) ?>" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Pemilih sudah memilih dan tidak dapat dihapus">
                                                    <i class="fa-solid fa-lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Navigasi halaman pemilih" class="mt-3 no-print">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                    <?php
                                    $qStr = http_build_query([
                                        'q' => $search,
                                        'kelas' => $filterKelas,
                                        'status' => $filterStatus,
                                        'page' => $p,
                                    ]);
                                    ?>
                                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= e(base_url('admin/pemilih.php?' . $qStr)) ?>"><?= $p ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
