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

$voteCheck = $pdo->prepare('SELECT created_at FROM votes WHERE voter_id = ? LIMIT 1');
$voteCheck->execute([$voterId]);
$voteRow = $voteCheck->fetch();

if ((int)$voter['status_memilih'] !== 1 || !$voteRow) {
    set_flash('warning', 'Anda belum memberikan suara.');
    redirect('pemilih/dashboard.php');
}

unset($_SESSION['vote_just_submitted']);

$pageTitle = 'Suara Berhasil Direkam';
$extraCss = ['assets/css/voter.css'];

require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4 p-md-5 text-center">
                <div class="mx-auto mb-4 rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 84px; height: 84px;">
                    <i class="fa-solid fa-circle-check fa-3x"></i>
                </div>

                <h1 class="h3 fw-bold text-navy mb-2">Suara Anda Berhasil Direkam!</h1>
                <p class="text-muted mb-4">Terima kasih telah berpartisipasi dalam pemilihan ketua organisasi sekolah.</p>

                <div class="bg-light rounded-3 p-3 border text-start small mb-4">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Nama Pemilih</span>
                        <span class="fw-semibold text-navy"><?= e($voter['nama']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Kelas</span>
                        <span class="fw-semibold"><?= e($voter['kelas']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Status Hak Pilih</span>
                        <span class="badge bg-success">Sudah Digunakan</span>
                    </div>
                    <div class="d-flex justify-content-between pt-1">
                        <span class="text-muted">Waktu Tercatat</span>
                        <span class="fw-semibold"><?= e(format_datetime($voteRow['created_at'])) ?></span>
                    </div>
                </div>

                <div class="alert alert-info border-0 small mb-4">
                    <i class="fa-solid fa-lock me-1"></i>
                    Untuk menjaga kerahasiaan, pilihan kandidat Anda tidak ditampilkan kembali dan akun Anda telah dikunci dari pemilihan ulang.
                </div>

                <a href="<?= e(base_url('logout.php')) ?>" class="btn btn-navy btn-lg px-5 fw-semibold">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout &amp; Selesai
                </a>
            </div>
        </div>
    </div>
</main>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
