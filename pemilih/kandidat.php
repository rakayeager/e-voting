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

if ($hasVoted) {
    set_flash('info', 'Hak pilih Anda telah digunakan.');
    redirect('pemilih/sukses.php');
}

$electionSettings = get_election_settings($pdo);
if (($electionSettings['status_pemilihan'] ?? 'ditutup') !== 'dibuka') {
    set_flash('warning', 'Pemilihan sedang ditutup. Anda tidak dapat mengakses bilik suara.');
    redirect('pemilih/dashboard.php');
}

$candidates = $pdo->query('
    SELECT id, nomor_urut, nama, kelas, foto, visi, misi
    FROM candidates
    WHERE is_active = 1
    ORDER BY nomor_urut ASC
')->fetchAll();

$pageTitle = 'Bilik Suara Digital';
$extraCss = ['assets/css/voter.css'];
$extraJs = ['assets/js/voter.js'];

require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>

<main class="container py-5">
    <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                <i class="fa-solid fa-person-booth me-1"></i> Bilik Suara Digital
            </span>
            <h1 class="h3 fw-bold text-navy mb-1"><?= e($electionSettings['nama_pemilihan'] ?? APP_SUBTITLE) ?></h1>
            <p class="text-muted small mb-0">Pemilih: <strong><?= e($voter['nama']) ?></strong> (<?= e($voter['kelas']) ?>) &bull; Pilih tepat <strong>satu</strong> kandidat terbaik.</p>
        </div>
        <a href="<?= e(base_url('pemilih/dashboard.php')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <?php if (empty($candidates)): ?>
        <div class="card-modern empty-state">
            <i class="fa-solid fa-users-slash"></i>
            <h2 class="h6 fw-bold">Belum Ada Kandidat Aktif</h2>
            <p class="small mb-0">Silakan hubungi panitia pemilihan.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($candidates as $cand): ?>
                <?php
                $photoUrl = candidate_photo_url($cand['foto']);
                $numPad = str_pad((string)(int)$cand['nomor_urut'], 2, '0', STR_PAD_LEFT);
                $cid = (int)$cand['id'];
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="candidate-vote-card">
                        <div class="candidate-card-top">
                            <span class="candidate-number-pill"><?= e($numPad) ?></span>
                        </div>

                        <div class="candidate-avatar-wrap">
                            <?php if ($photoUrl): ?>
                                <img src="<?= e($photoUrl) ?>" alt="<?= e($cand['nama']) ?>">
                            <?php else: ?>
                                <div class="candidate-avatar-placeholder">
                                    <span class="fw-bold fs-2"><?= e(strtoupper(substr($cand['nama'], 0, 1))) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="px-4 pb-4 d-flex flex-column flex-grow-1">
                            <div class="text-center mb-3">
                                <h2 class="h5 fw-bold text-navy mb-1"><?= e($cand['nama']) ?></h2>
                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1"><?= e($cand['kelas']) ?></span>
                            </div>

                            <ul class="nav nav-pills nav-fill gap-2 visi-misi-pills mb-2" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#visi-<?= $cid ?>" type="button" role="tab">
                                        <i class="fa-solid fa-star me-1"></i>Visi
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#misi-<?= $cid ?>" type="button" role="tab">
                                        <i class="fa-solid fa-list-check me-1"></i>Misi
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content flex-grow-1 mb-4">
                                <div class="tab-pane fade show active visi-misi-box" id="visi-<?= $cid ?>" role="tabpanel">
                                    <div style="white-space: pre-line;"><?= e($cand['visi']) ?></div>
                                </div>
                                <div class="tab-pane fade visi-misi-box" id="misi-<?= $cid ?>" role="tabpanel">
                                    <div style="white-space: pre-line;"><?= e($cand['misi']) ?></div>
                                </div>
                            </div>

                            <button type="button"
                                    class="btn btn-vote-pill w-100 btn-choose-candidate"
                                    data-id="<?= $cid ?>"
                                    data-nomor="<?= (int)$cand['nomor_urut'] ?>"
                                    data-nama="<?= e($cand['nama']) ?>"
                                    data-kelas="<?= e($cand['kelas']) ?>"
                                    data-foto="<?= e($photoUrl ?? '') ?>">
                                <i class="fa-solid fa-check-to-slot me-2"></i>Jatuhkan Pilihan (Vote)
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- Confirmation Modal -->
<div class="modal fade" id="voteConfirmModal" tabindex="-1" aria-labelledby="voteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="fa-solid fa-shield-halved fs-2"></i>
                </div>
                <h5 class="fw-bold text-navy mb-2" id="voteConfirmLabel">Konfirmasi Pilihan</h5>

                <img id="confirmCandFoto" src="" alt="Foto Kandidat" class="rounded-circle border mb-2 d-none" style="width: 84px; height: 84px; object-fit: cover;">
                <div class="badge bg-navy rounded-pill px-3 py-1 mb-2" id="confirmCandNomor"></div>
                <h4 class="fw-bold text-navy mb-1" id="confirmCandNama"></h4>
                <div class="small text-muted mb-3" id="confirmCandKelas"></div>

                <p class="small text-secondary mb-4">
                    Suara Anda bersifat rahasia, final, dan sah. Apakah Anda yakin ingin menjatuhkan pilihan untuk kandidat ini?
                </p>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border rounded-pill flex-fill py-2 fw-semibold" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <form id="confirmVoteForm" action="<?= e(base_url('pemilih/simpan_suara.php')) ?>" method="POST" class="flex-fill" data-loading-form>
                        <?= csrf_field() ?>
                        <input type="hidden" name="candidate_id" id="confirmCandidateId" value="">
                        <button type="submit" class="btn btn-success rounded-pill w-100 py-2 fw-semibold">
                            Ya, Konfirmasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
