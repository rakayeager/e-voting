<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_voter();

$voterId = (int)$_SESSION['voter_id'];
$stmt = $pdo->prepare('SELECT id, nama, kelas, status_memilih FROM voters WHERE id = ? LIMIT 1');
$stmt->execute([$voterId]);
$voter = $stmt->fetch();

if (!$voter) {
    logout_user();
    session_start();
    set_flash('danger', 'Data pemilih tidak ditemukan.');
    redirect('login_pemilih.php');
}

$voteCheck = $pdo->prepare('SELECT 1 FROM votes WHERE voter_id = ? LIMIT 1');
$voteCheck->execute([$voterId]);
$hasVoted = ((int)$voter['status_memilih'] === 1) || (bool)$voteCheck->fetchColumn();

$electionSettings = get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';

$pageTitle = 'Dashboard Pemilih';
$extraCss = ['assets/css/voter.css'];

require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4 p-md-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 border-bottom mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="brand-badge" style="width: 52px; height: 52px; font-size: 1.35rem;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Identitas Pemilih Terverifikasi</div>
                            <h1 class="h4 fw-bold text-navy mb-0"><?= e($voter['nama']) ?></h1>
                            <div class="small text-secondary">Kelas: <strong><?= e($voter['kelas']) ?></strong></div>
                        </div>
                    </div>
                    <div>
                        <span class="badge rounded-pill <?= $isOpen ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> px-3 py-2">
                            <i class="fa-solid <?= $isOpen ? 'fa-lock-open' : 'fa-lock' ?> me-1"></i>
                            Pemilihan <?= $isOpen ? 'Dibuka' : 'Ditutup' ?>
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <h2 class="h6 fw-bold text-navy mb-2">Status Hak Pilih Anda</h2>
                    <?php if ($hasVoted): ?>
                        <div class="p-4 rounded-3 bg-success-subtle border border-success-subtle text-success d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check fs-2"></i>
                            <div>
                                <div class="fw-bold fs-6">Hak pilih Anda telah digunakan.</div>
                                <div class="small">Setiap siswa hanya dapat memberikan satu suara dan pilihan tidak dapat diubah.</div>
                            </div>
                        </div>
                    <?php elseif (!$isOpen): ?>
                        <div class="p-4 rounded-3 bg-warning-subtle border border-warning-subtle text-warning-emphasis d-flex align-items-center gap-3">
                            <i class="fa-solid fa-clock fs-2"></i>
                            <div>
                                <div class="fw-bold fs-6">Pemilihan Belum Dibuka / Sudah Ditutup</div>
                                <div class="small">Bilik suara hanya dapat diakses saat status pemilihan dibuka oleh administrator.</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-4 rounded-3 bg-primary-subtle border border-primary-subtle text-primary-emphasis d-flex align-items-center gap-3">
                            <i class="fa-solid fa-person-booth fs-2"></i>
                            <div>
                                <div class="fw-bold fs-6">Hak Pilih Tersedia</div>
                                <div class="small">Anda belum menggunakan hak suara pada <strong><?= e($electionSettings['nama_pemilihan'] ?? APP_SUBTITLE) ?></strong>. Silakan masuk ke bilik suara untuk memilih tepat satu kandidat.</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-wrap gap-3 pt-2">
                    <?php if (!$hasVoted && $isOpen): ?>
                        <a href="<?= e(base_url('pemilih/kandidat.php')) ?>" class="btn btn-navy btn-lg px-4 fw-semibold">
                            <i class="fa-solid fa-person-booth me-2"></i>Menuju Bilik Suara
                        </a>
                    <?php endif; ?>
                    <a href="<?= e(base_url('logout.php')) ?>" class="btn btn-outline-danger btn-lg px-4">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
