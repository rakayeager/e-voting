<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_voter_logged_in()) {
    redirect('pemilih/dashboard.php');
}

$electionSettings = get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
$activeTab = $activeTab ?? (($_GET['tab'] ?? '') === 'rfid' ? 'rfid' : 'token');
$pageTitle = 'Login Pemilih';
$currentPage = 'login_pemilih';
$extraCss = ['assets/css/voter.css'];
$extraJs = ['assets/js/rfid.js'];

$oldToken = old_input('token');
$oldRfid = old_input('rfid_uid');
clear_old_input();

$closedWinnerNotice = $_SESSION['closed_winner_notice'] ?? null;
unset($_SESSION['closed_winner_notice']);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card-modern p-4 p-md-5">
                    <div class="text-center mb-4">
                        <img src="<?= e(branding_logo_url()) ?>" alt="Logo" width="56" height="56" class="rounded-3 object-fit-cover mb-3">
                        <h1 class="h4 fw-bold text-navy mb-1">Portal Login Pemilih</h1>
                        <p class="small text-muted mb-2"><?= e($electionSettings['nama_pemilihan'] ?? APP_SUBTITLE) ?></p>
                        <span class="badge rounded-pill <?= $isOpen ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> px-3 py-2">
                            <i class="fa-solid <?= $isOpen ? 'fa-lock-open' : 'fa-lock' ?> me-1"></i>
                            Status Pemilihan: <?= $isOpen ? 'DIBUKA' : 'DITUTUP' ?>
                        </span>
                    </div>

                    <?php require_once __DIR__ . '/includes/alerts.php'; ?>

                    <?php if (!empty($closedWinnerNotice) && !$isOpen): ?>
                        <?php
                        $sum = $closedWinnerNotice['summary'] ?? [];
                        $leaders = $sum['leaders'] ?? [];
                        $isTie = !empty($sum['is_tie']);
                        $totalSah = (int)($sum['total_suara_sah'] ?? 0);
                        ?>
                        <div class="p-3 rounded-4 border border-success bg-success-subtle bg-opacity-50 mb-4">
                            <div class="d-flex align-items-center gap-2 text-success fw-bold small mb-2">
                                <i class="fa-solid fa-trophy"></i>
                                <span>Hasil Sementara/Akhir Pemilihan (Anda Sudah Memilih)</span>
                            </div>
                            <p class="small text-secondary mb-3">
                                Halo <strong><?= e($closedWinnerNotice['voter_nama'] ?? '') ?></strong>, pemilihan telah ditutup dan Anda sudah menggunakan hak pilih. Berikut kandidat dengan perolehan suara terbanyak:
                            </p>

                            <?php if (empty($leaders)): ?>
                                <div class="small text-muted">Belum ada suara sah yang tercatat.</div>
                            <?php elseif ($isTie): ?>
                                <div class="p-3 rounded-3 bg-white border">
                                    <div class="fw-bold text-warning-emphasis small mb-1"><i class="fa-solid fa-scale-balanced me-1"></i>Hasil Seri (<?= (int)$sum['max_votes'] ?> Suara)</div>
                                    <div class="small text-navy fw-semibold">
                                        <?= e(implode(', ', array_map(fn($l) => '#' . $l['nomor_urut'] . ' ' . $l['nama'] . ' (' . $l['kelas'] . ')', $leaders))) ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php $topCand = $leaders[0]; ?>
                                <?php $topPhoto = candidate_photo_url($topCand['foto'] ?? null); ?>
                                <div class="p-3 rounded-3 bg-white border d-flex align-items-center gap-3">
                                    <?php if ($topPhoto): ?>
                                        <img src="<?= e($topPhoto) ?>" alt="<?= e($topCand['nama']) ?>" class="rounded-circle border" style="width: 58px; height: 58px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-navy text-white d-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0" style="width: 58px; height: 58px;">
                                            <?= e(strtoupper(substr($topCand['nama'], 0, 1))) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-grow-1">
                                        <span class="badge bg-success mb-1">Suara Terbanyak #<?= (int)$topCand['nomor_urut'] ?></span>
                                        <div class="fw-bold text-navy"><?= e($topCand['nama']) ?></div>
                                        <div class="small text-muted"><?= e($topCand['kelas']) ?> &bull; <strong><?= (int)$topCand['jumlah_suara'] ?> suara</strong> (<?= number_format((float)$topCand['persentase'], 1) ?>% dari <?= $totalSah ?> suara)</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php elseif (!$isOpen): ?>
                        <div class="alert alert-warning border-0 small mb-4">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                            Pemilihan saat ini sedang <strong>ditutup</strong>. Anda tidak dapat masuk ke bilik suara sampai administrator membuka pemilihan.
                        </div>
                    <?php endif; ?>

                    <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3 mb-4" id="voterLoginTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold <?= $activeTab === 'token' ? 'active' : '' ?>" id="tab-token-btn" data-bs-toggle="pill" data-bs-target="#tab-token" type="button" role="tab" aria-selected="<?= $activeTab === 'token' ? 'true' : 'false' ?>">
                                <i class="fa-solid fa-key me-1"></i> Login Token
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold <?= $activeTab === 'rfid' ? 'active' : '' ?>" id="tab-rfid-btn" data-bs-toggle="pill" data-bs-target="#tab-rfid" type="button" role="tab" aria-selected="<?= $activeTab === 'rfid' ? 'true' : 'false' ?>">
                                <i class="fa-solid fa-id-card-clip me-1"></i> Login RFID
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="voterLoginTabContent">
                        <!-- TAB 1: LOGIN TOKEN -->
                        <div class="tab-pane fade <?= $activeTab === 'token' ? 'show active' : '' ?>" id="tab-token" role="tabpanel">
                            <form action="<?= e(base_url('actions/voter_login_process.php')) ?>" method="POST" data-loading-form novalidate>
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label for="tokenInput" class="form-label fw-semibold small">Kode Token Pemilih</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light"><i class="fa-solid fa-key text-primary"></i></span>
                                        <input type="text" class="form-control text-uppercase fw-semibold" id="tokenInput" name="token" value="<?= e($oldToken) ?>" placeholder="Contoh: EV001A" maxlength="64" required <?= $activeTab === 'token' ? 'autofocus' : '' ?> autocomplete="off">
                                    </div>
                                    <div class="form-text">Masukkan token unik yang diberikan oleh panitia pemilihan.</div>
                                </div>
                                <button type="submit" class="btn btn-navy btn-lg w-100 fw-semibold">
                                    <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk dengan Token
                                </button>
                            </form>
                        </div>

                        <!-- TAB 2: LOGIN RFID -->
                        <div class="tab-pane fade <?= $activeTab === 'rfid' ? 'show active' : '' ?>" id="tab-rfid" role="tabpanel">
                            <div id="rfidStatusBox" class="rfid-status-box is-waiting mb-3 d-flex align-items-center gap-3">
                                <i id="rfidStatusIcon" class="fa-solid fa-wifi fa-rotate-90 fs-3"></i>
                                <div>
                                    <div id="rfidStatusTitle" class="fw-bold small">Menunggu Kartu RFID...</div>
                                    <div id="rfidStatusDesc" class="small opacity-75">Tempelkan kartu pada RFID reader USB atau ketik UID secara manual.</div>
                                </div>
                            </div>

                            <form id="rfidLoginForm" action="<?= e(base_url('actions/voter_rfid_process.php')) ?>" method="POST" data-loading-form novalidate>
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label for="rfidUidInput" class="form-label fw-semibold small">UID Kartu RFID</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light"><i class="fa-solid fa-id-card text-primary"></i></span>
                                        <input type="text" class="form-control text-uppercase fw-semibold" id="rfidUidInput" name="rfid_uid" value="<?= e($oldRfid) ?>" placeholder="Tempelkan kartu atau ketik UID" maxlength="100" required <?= $activeTab === 'rfid' ? 'autofocus' : '' ?> autocomplete="off">
                                    </div>
                                    <div class="form-text">Mendukung RFID Reader USB (keyboard-wedge) maupun input UID manual.</div>
                                </div>

                                <button type="submit" id="rfidSubmitBtn" class="btn btn-accent btn-lg w-100 fw-semibold">
                                    <i class="fa-solid fa-fingerprint me-2"></i>Verifikasi &amp; Masuk
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top d-flex justify-content-between align-items-center small">
                        <a href="<?= e(base_url('index.php')) ?>" class="text-decoration-none text-muted">
                            <i class="fa-solid fa-arrow-left me-1"></i>Beranda
                        </a>
                        <span class="text-muted"><i class="fa-solid fa-lock me-1"></i>1 Siswa = 1 Suara</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
