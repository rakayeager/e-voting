<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$electionSettings = get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';

// Block CSV export & data queries if election is still open
if (!$isOpen) {
    $totalPemilih = (int)$pdo->query('SELECT COUNT(*) FROM voters')->fetchColumn();
    $totalSuaraMasuk = (int)$pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();

    $results = $pdo->query('
        SELECT
            c.id,
            c.nomor_urut,
            c.nama,
            c.kelas,
            c.foto,
            c.is_active,
            COUNT(v.id) AS jumlah_suara
        FROM candidates c
        LEFT JOIN votes v ON v.candidate_id = c.id
        GROUP BY c.id
        ORDER BY jumlah_suara DESC, c.nomor_urut ASC
    ')->fetchAll();

    $totalSuaraSah = 0;
    $maxVotes = 0;
    foreach ($results as $r) {
        $v = (int)$r['jumlah_suara'];
        $totalSuaraSah += $v;
        if ($v > $maxVotes) {
            $maxVotes = $v;
        }
    }

    $leaders = [];
    if ($maxVotes > 0) {
        foreach ($results as $r) {
            if ((int)$r['jumlah_suara'] === $maxVotes) {
                $leaders[] = $r;
            }
        }
    }
    $isTie = count($leaders) > 1;

    // CSV Export when election is closed
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="hasil_quick_count_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Nomor Urut', 'Nama Kandidat', 'Kelas', 'Status', 'Jumlah Suara', 'Persentase (%)']);
        foreach ($results as $r) {
            $v = (int)$r['jumlah_suara'];
            $pct = $totalSuaraSah > 0 ? round(($v / $totalSuaraSah) * 100, 1) : 0.0;
            fputcsv($out, [
                $r['nomor_urut'],
                $r['nama'],
                $r['kelas'],
                ((int)$r['is_active'] === 1) ? 'Aktif' : 'Nonaktif',
                $v,
                number_format($pct, 1),
            ]);
        }
        fclose($out);
        exit;
    }
}

$pageTitle = 'Hasil Quick Count';
$activeMenu = 'hasil';
$breadcrumbs = [['label' => 'Hasil Quick Count', 'href' => 'admin/hasil.php']];
$extraCss = ['assets/css/admin.css'];
$extraJs = ['assets/js/charts.js'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <?php if ($isOpen): ?>
                <div class="card-modern p-5 text-center" style="max-width: 680px; margin: 2rem auto;">
                    <div class="mx-auto mb-3 rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                        <i class="fa-solid fa-lock fa-2x"></i>
                    </div>
                    <h2 class="h4 fw-bold text-navy mb-2">Hasil Quick Count Belum Tersedia</h2>
                    <p class="text-muted mb-4">
                        Demi menjaga netralitas dan kerahasiaan selama proses pemungutan suara, hasil perolehan suara hanya dapat dilihat setelah status pemilihan diubah menjadi <strong>DITUTUP</strong>.
                    </p>
                    <a href="<?= e(base_url('admin/pengaturan.php')) ?>" class="btn btn-navy">
                        <i class="fa-solid fa-sliders me-1"></i> Ke Pengaturan Pemilihan
                    </a>
                </div>
            <?php else: ?>
                <!-- Header Actions -->
                <div class="card-modern p-4 mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">Pemilihan Ditutup &bull; Hasil Resmi</span>
                            <h2 class="h4 fw-bold text-navy mb-1"><?= e($electionSettings['nama_pemilihan'] ?? APP_SUBTITLE) ?></h2>
                            <div class="small text-muted">
                                Ditutup pada: <strong><?= e(format_datetime($electionSettings['waktu_ditutup'] ?? null)) ?></strong>
                                &bull; Total Suara Sah: <strong><?= $totalSuaraSah ?> suara</strong>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 no-print">
                            <a href="<?= e(base_url('admin/hasil.php?export=csv')) ?>" class="btn btn-outline-success btn-sm">
                                <i class="fa-solid fa-file-csv me-1"></i> Ekspor CSV
                            </a>
                            <button type="button" onclick="window.print()" class="btn btn-navy btn-sm">
                                <i class="fa-solid fa-print me-1"></i> Cetak Laporan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Winner / Tie Spotlight -->
                <?php if ($totalSuaraSah === 0): ?>
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="fa-solid fa-circle-info me-2"></i>Belum ada suara yang masuk dalam pemilihan ini.
                    </div>
                <?php elseif ($isTie): ?>
                    <div class="card-modern p-4 mb-4 border-warning bg-warning-subtle bg-opacity-25">
                        <div class="d-flex align-items-center gap-3">
                            <span class="stat-icon bg-warning text-dark"><i class="fa-solid fa-scale-balanced"></i></span>
                            <div>
                                <div class="small fw-bold text-warning-emphasis text-uppercase">Hasil Seri (Draw) — <?= $maxVotes ?> Suara</div>
                                <h3 class="h5 fw-bold text-navy mb-1">Terdapat <?= count($leaders) ?> Kandidat dengan Suara Terbanyak Sama</h3>
                                <div class="small text-secondary">
                                    <?= e(implode(', ', array_map(fn($l) => '#' . $l['nomor_urut'] . ' ' . $l['nama'] . ' (' . $l['kelas'] . ')', $leaders))) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif (!empty($leaders)): ?>
                    <?php
                    $winner = $leaders[0];
                    $winPct = $totalSuaraSah > 0 ? round(((int)$winner['jumlah_suara'] / $totalSuaraSah) * 100, 1) : 0.0;
                    $winPhoto = candidate_photo_url($winner['foto']);
                    ?>
                    <div class="card-modern p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0f2544 0%, #059669 100%);">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                            <div class="d-flex align-items-center gap-3">
                                <?php if ($winPhoto): ?>
                                    <img src="<?= e($winPhoto) ?>" alt="<?= e($winner['nama']) ?>" class="rounded-circle border border-3 border-white shadow" style="width: 78px; height: 78px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="rounded-circle border border-3 border-white bg-white bg-opacity-25 d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 78px; height: 78px;">
                                        <?= e(strtoupper(substr($winner['nama'], 0, 1))) ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-2">
                                        <i class="fa-solid fa-trophy me-1"></i> Perolehan Suara Terbanyak
                                    </span>
                                    <h3 class="h4 fw-bold mb-0">#<?= (int)$winner['nomor_urut'] ?> — <?= e($winner['nama']) ?></h3>
                                    <div class="small text-white-50"><?= e($winner['kelas']) ?></div>
                                </div>
                            </div>
                            <div class="text-md-end bg-white bg-opacity-10 rounded-3 px-4 py-3 border border-white border-opacity-25">
                                <div class="display-6 fw-bold lh-1"><?= (int)$winner['jumlah_suara'] ?> <span class="fs-6 fw-normal">Suara</span></div>
                                <div class="small text-white-50 mt-1"><?= number_format($winPct, 1) ?>% dari <?= $totalSuaraSah ?> suara sah</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Candidate Results Table -->
                <div class="card-modern p-4 mb-4">
                    <h3 class="h6 fw-bold text-navy mb-3">Rincian Perolehan Suara Kandidat</h3>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No. Urut</th>
                                    <th>Kandidat</th>
                                    <th>Kelas</th>
                                    <th>Jumlah Suara</th>
                                    <th style="min-width: 200px;">Persentase</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $r): ?>
                                    <?php
                                    $votes = (int)$r['jumlah_suara'];
                                    $pct = $totalSuaraSah > 0 ? round(($votes / $totalSuaraSah) * 100, 1) : 0.0;
                                    $isLeader = ($maxVotes > 0 && $votes === $maxVotes);
                                    $photoUrl = candidate_photo_url($r['foto']);
                                    ?>
                                    <tr class="<?= $isLeader ? 'table-success' : '' ?>">
                                        <td><span class="badge bg-navy px-2 py-1">#<?= (int)$r['nomor_urut'] ?></span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($photoUrl): ?>
                                                    <img src="<?= e($photoUrl) ?>" alt="<?= e($r['nama']) ?>" class="candidate-thumb">
                                                <?php else: ?>
                                                    <span class="candidate-thumb-placeholder"><?= e(strtoupper(substr($r['nama'], 0, 1))) ?></span>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold text-navy"><?= e($r['nama']) ?></div>
                                                    <?php if ((int)$r['is_active'] === 0): ?>
                                                        <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= e($r['kelas']) ?></td>
                                        <td class="fw-bold fs-6"><?= $votes ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 10px;">
                                                    <div class="progress-bar <?= $isLeader ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span class="small fw-semibold" style="min-width: 48px;"><?= number_format($pct, 1) ?>%</span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($isLeader && $isTie): ?>
                                                <span class="badge bg-warning text-dark"><i class="fa-solid fa-scale-balanced me-1"></i>Seri Teratas</span>
                                            <?php elseif ($isLeader): ?>
                                                <span class="badge bg-success"><i class="fa-solid fa-trophy me-1"></i>Suara Terbanyak</span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card-modern p-4 h-100">
                            <h3 class="h6 fw-bold text-navy mb-3">Grafik Batang Perolehan Suara</h3>
                            <div style="height: 290px; position: relative;">
                                <canvas id="quickCountBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card-modern p-4 h-100">
                            <h3 class="h6 fw-bold text-navy mb-3">Proporsi Suara (%)</h3>
                            <div style="height: 290px; position: relative;">
                                <canvas id="quickCountDoughnutChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                $chartLabels = array_map(fn($r) => '#' . $r['nomor_urut'] . ' ' . $r['nama'], $results);
                $chartVotes = array_map(fn($r) => (int)$r['jumlah_suara'], $results);
                ?>
                <script>
                window.EVOTING_QUICKCOUNT_DATA = {
                    labels: <?= json_encode($chartLabels) ?>,
                    votes: <?= json_encode($chartVotes) ?>
                };
                </script>
                <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
