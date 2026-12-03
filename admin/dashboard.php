<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$electionSettings = get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';

// Real-time statistics from database
$voterStats = $pdo->query('
    SELECT
        COUNT(*) AS total_pemilih,
        COALESCE(SUM(CASE WHEN status_memilih = 1 THEN 1 ELSE 0 END), 0) AS sudah_memilih
    FROM voters
')->fetch();

$totalPemilih = (int)($voterStats['total_pemilih'] ?? 0);
$sudahMemilih = (int)($voterStats['sudah_memilih'] ?? 0);
$belumMemilih = max(0, $totalPemilih - $sudahMemilih);
$partisipasi = $totalPemilih > 0 ? round(($sudahMemilih / $totalPemilih) * 100, 1) : 0.0;

$totalSuaraMasuk = (int)$pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
$totalKandidat = (int)$pdo->query('SELECT COUNT(*) FROM candidates')->fetchColumn();
$kandidatAktif = (int)$pdo->query('SELECT COUNT(*) FROM candidates WHERE is_active = 1')->fetchColumn();

// Voter distribution per class
$kelasStats = $pdo->query('
    SELECT
        kelas,
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN status_memilih = 1 THEN 1 ELSE 0 END), 0) AS sudah
    FROM voters
    GROUP BY kelas
    ORDER BY kelas ASC
')->fetchAll();

// Candidate summary (NO vote counts shown!)
$candidates = $pdo->query('
    SELECT id, nomor_urut, nama, kelas, foto, is_active
    FROM candidates
    ORDER BY nomor_urut ASC
')->fetchAll();

// Recent voting timestamps (anonymous — does not expose candidate choice or voter identity)
$recentActivities = $pdo->query('
    SELECT created_at
    FROM votes
    ORDER BY created_at DESC, id DESC
    LIMIT 5
')->fetchAll();

$pageTitle = 'Dashboard Administrator';
$activeMenu = 'dashboard';
$breadcrumbs = [['label' => 'Dashboard', 'href' => 'admin/dashboard.php']];
$extraCss = ['assets/css/admin.css'];
$extraJs = ['assets/js/admin.js', 'assets/js/charts.js'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <!-- Election Banner -->
            <div class="card-modern p-4 mb-4 bg-navy text-white border-0">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <div class="small text-white-50 text-uppercase fw-semibold mb-1">Pemilihan Aktif</div>
                        <h2 class="h4 fw-bold mb-1"><?= e($electionSettings['nama_pemilihan'] ?? 'Pemilihan Ketua Organisasi') ?></h2>
                        <div class="small text-white-50">
                            Status:
                            <span class="badge <?= $isOpen ? 'bg-success' : 'bg-danger' ?> ms-1">
                                <?= $isOpen ? 'DIBUKA' : 'DITUTUP' ?>
                            </span>
                            <?php if ($isOpen && !empty($electionSettings['waktu_dibuka'])): ?>
                                &bull; Dibuka sejak <?= e(format_datetime($electionSettings['waktu_dibuka'])) ?>
                            <?php elseif (!$isOpen && !empty($electionSettings['waktu_ditutup'])): ?>
                                &bull; Ditutup pada <?= e(format_datetime($electionSettings['waktu_ditutup'])) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= e(base_url('admin/pengaturan.php')) ?>" class="btn btn-light btn-sm fw-semibold">
                            <i class="fa-solid fa-sliders me-1"></i> Kelola Status
                        </a>
                        <?php if (!$isOpen): ?>
                            <a href="<?= e(base_url('admin/hasil.php')) ?>" class="btn btn-accent btn-sm fw-semibold">
                                <i class="fa-solid fa-chart-column me-1"></i> Lihat Quick Count
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-semibold">Total Pemilih</div>
                                <div class="fs-3 fw-bold text-navy mt-1"><?= $totalPemilih ?></div>
                                <div class="small text-muted mt-1">Terdaftar di database</div>
                            </div>
                            <span class="stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-users"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-semibold">Sudah Memilih</div>
                                <div class="fs-3 fw-bold text-success mt-1"><?= $sudahMemilih ?></div>
                                <div class="small text-muted mt-1">Total suara masuk: <strong><?= $totalSuaraMasuk ?></strong></div>
                            </div>
                            <span class="stat-icon bg-success-subtle text-success"><i class="fa-solid fa-check-to-slot"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-semibold">Belum Memilih</div>
                                <div class="fs-3 fw-bold text-warning mt-1"><?= $belumMemilih ?></div>
                                <div class="small text-muted mt-1">Partisipasi: <strong><?= number_format($partisipasi, 1) ?>%</strong></div>
                            </div>
                            <span class="stat-icon bg-warning-subtle text-warning"><i class="fa-solid fa-hourglass-half"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-semibold">Jumlah Kandidat</div>
                                <div class="fs-3 fw-bold text-navy mt-1"><?= $totalKandidat ?></div>
                                <div class="small text-muted mt-1">Kandidat aktif: <strong><?= $kandidatAktif ?></strong></div>
                            </div>
                            <span class="stat-icon bg-info-subtle text-info"><i class="fa-solid fa-user-tie"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="card-modern p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold text-navy mb-0">Grafik Partisipasi Pemilih</h3>
                            <span class="badge bg-primary-subtle text-primary"><?= number_format($partisipasi, 1) ?>%</span>
                        </div>
                        <div style="height: 250px; position: relative;">
                            <canvas id="participationChart"></canvas>
                        </div>
                        <div class="row text-center mt-3 pt-3 border-top small">
                            <div class="col-6 border-end">
                                <div class="text-muted">Sudah Memilih</div>
                                <div class="fw-bold text-success fs-5"><?= $sudahMemilih ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Belum Memilih</div>
                                <div class="fw-bold text-secondary fs-5"><?= $belumMemilih ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card-modern p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold text-navy mb-0">Distribusi Pemilih per Kelas</h3>
                            <span class="small text-muted"><?= count($kelasStats) ?> kelas</span>
                        </div>
                        <?php if (empty($kelasStats)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-chart-bar"></i>
                                <p class="mb-0">Belum ada data pemilih per kelas.</p>
                            </div>
                        <?php else: ?>
                            <div style="height: 295px; position: relative;">
                                <canvas id="classDistributionChart"></canvas>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Candidate Summary & Recent Activity -->
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card-modern p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold text-navy mb-0">Ringkasan Kandidat</h3>
                            <a href="<?= e(base_url('admin/kandidat.php')) ?>" class="btn btn-sm btn-outline-primary">Kelola Kandidat</a>
                        </div>
                        <?php if (empty($candidates)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-users-slash"></i>
                                <p class="mb-0">Belum ada kandidat terdaftar.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kandidat</th>
                                            <th>Kelas</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($candidates as $cand): ?>
                                            <?php $photoUrl = candidate_photo_url($cand['foto']); ?>
                                            <tr>
                                                <td><span class="badge bg-navy rounded-pill px-2">#<?= (int)$cand['nomor_urut'] ?></span></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if ($photoUrl): ?>
                                                            <img src="<?= e($photoUrl) ?>" alt="<?= e($cand['nama']) ?>" class="candidate-thumb">
                                                        <?php else: ?>
                                                            <span class="candidate-thumb-placeholder"><?= e(strtoupper(substr($cand['nama'], 0, 1))) ?></span>
                                                        <?php endif; ?>
                                                        <span class="fw-semibold"><?= e($cand['nama']) ?></span>
                                                    </div>
                                                </td>
                                                <td><?= e($cand['kelas']) ?></td>
                                                <td>
                                                    <?php if ((int)$cand['is_active'] === 1): ?>
                                                        <span class="badge bg-success-subtle text-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-modern p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold text-navy mb-0">Aktivitas Suara Terbaru</h3>
                            <span class="badge bg-light text-dark border">Anonim</span>
                        </div>
                        <?php if (empty($recentActivities)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox"></i>
                                <p class="mb-0">Belum ada suara masuk yang tercatat.</p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recentActivities as $act): ?>
                                    <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success-subtle text-success rounded-circle p-2">
                                                <i class="fa-solid fa-check"></i>
                                            </span>
                                            <span class="small fw-medium">Satu suara sah tercatat</span>
                                        </div>
                                        <span class="small text-muted"><?= e(format_datetime($act['created_at'])) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <div class="mt-3 pt-2 border-top small text-muted">
                            <i class="fa-solid fa-shield-halved text-primary me-1"></i>
                            Perolehan suara per kandidat disembunyikan selama pemilihan berlangsung.
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
window.EVOTING_DASHBOARD_DATA = {
    sudahMemilih: <?= $sudahMemilih ?>,
    belumMemilih: <?= $belumMemilih ?>,
    kelasLabels: <?= json_encode(array_column($kelasStats, 'kelas')) ?>,
    kelasSudah: <?= json_encode(array_map('intval', array_column($kelasStats, 'sudah'))) ?>,
    kelasTotal: <?= json_encode(array_map('intval', array_column($kelasStats, 'total'))) ?>
};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
