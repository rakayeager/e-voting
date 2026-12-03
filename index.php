<?php
require_once __DIR__ . '/includes/bootstrap.php';

$electionSettings = get_election_settings($pdo);
$branding = get_branding();
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
$pageTitle = 'Beranda';
$currentPage = 'home';

// Active candidates for public showcase (no vote counts exposed!)
$activeCandidates = $pdo->query('
    SELECT id, nomor_urut, nama, kelas, foto, visi, misi
    FROM candidates
    WHERE is_active = 1
    ORDER BY nomor_urut ASC
')->fetchAll();
$candidateCount = count($activeCandidates);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- HERO SECTION -->
<section class="hero-section py-5">
    <!-- School Building Silhouette Background -->
    <svg class="hero-school-silhouette" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <g fill="#ffffff">
            <!-- Ground -->
            <rect x="0" y="302" width="1440" height="18"/>
            <!-- Left & Right Trees -->
            <circle cx="95" cy="242" r="34"/>
            <circle cx="130" cy="252" r="26"/>
            <rect x="108" y="268" width="10" height="34"/>
            <circle cx="1340" cy="244" r="32"/>
            <circle cx="1305" cy="255" r="24"/>
            <rect x="1322" y="268" width="10" height="34"/>
            <!-- Left Wing -->
            <rect x="190" y="180" width="320" height="122"/>
            <polygon points="178,180 350,132 510,180"/>
            <!-- Right Wing -->
            <rect x="930" y="180" width="320" height="122"/>
            <polygon points="930,180 1090,132 1262,180"/>
            <!-- Center Main Building & Clock Tower -->
            <rect x="510" y="135" width="420" height="167"/>
            <polygon points="495,135 720,74 945,135"/>
            <rect x="688" y="38" width="64" height="44"/>
            <polygon points="680,38 720,12 760,38"/>
            <!-- Flagpole & Flag -->
            <rect x="718" y="0" width="4" height="16"/>
            <rect x="722" y="2" width="24" height="12"/>
        </g>
        <!-- Architectural Window & Door Cutouts -->
        <g fill="#0f2544" opacity="0.75">
            <!-- Clock -->
            <circle cx="720" cy="60" r="12"/>
            <!-- Center Entrance -->
            <path d="M685,302 L685,232 A35,35 0 0,1 755,232 L755,302 Z"/>
            <!-- Center Upper Windows -->
            <rect x="550" y="160" width="32" height="44" rx="4"/>
            <rect x="605" y="160" width="32" height="44" rx="4"/>
            <rect x="803" y="160" width="32" height="44" rx="4"/>
            <rect x="858" y="160" width="32" height="44" rx="4"/>
            <!-- Center Lower Windows -->
            <rect x="550" y="226" width="32" height="44" rx="4"/>
            <rect x="605" y="226" width="32" height="44" rx="4"/>
            <rect x="803" y="226" width="32" height="44" rx="4"/>
            <rect x="858" y="226" width="32" height="44" rx="4"/>
            <!-- Left Wing Windows -->
            <rect x="225" y="202" width="30" height="36" rx="3"/>
            <rect x="280" y="202" width="30" height="36" rx="3"/>
            <rect x="335" y="202" width="30" height="36" rx="3"/>
            <rect x="390" y="202" width="30" height="36" rx="3"/>
            <rect x="445" y="202" width="30" height="36" rx="3"/>
            <rect x="225" y="252" width="30" height="32" rx="3"/>
            <rect x="280" y="252" width="30" height="32" rx="3"/>
            <rect x="335" y="252" width="30" height="32" rx="3"/>
            <rect x="390" y="252" width="30" height="32" rx="3"/>
            <rect x="445" y="252" width="30" height="32" rx="3"/>
            <!-- Right Wing Windows -->
            <rect x="965" y="202" width="30" height="36" rx="3"/>
            <rect x="1020" y="202" width="30" height="36" rx="3"/>
            <rect x="1075" y="202" width="30" height="36" rx="3"/>
            <rect x="1130" y="202" width="30" height="36" rx="3"/>
            <rect x="1185" y="202" width="30" height="36" rx="3"/>
            <rect x="965" y="252" width="30" height="32" rx="3"/>
            <rect x="1020" y="252" width="30" height="32" rx="3"/>
            <rect x="1075" y="252" width="30" height="32" rx="3"/>
            <rect x="1130" y="252" width="30" height="32" rx="3"/>
            <rect x="1185" y="252" width="30" height="32" rx="3"/>
        </g>
    </svg>
    <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-25 mb-3 small">
                    <i class="fa-solid fa-shield-halved text-info"></i>
                    <span>Sistem Pemilihan Digital Terenkripsi &amp; Terintegrasi RFID</span>
                </div>

                <h1 class="display-5 fw-bold mb-3 lh-sm">
                    <?= e($electionSettings['nama_pemilihan'] ?? 'Pemilihan Ketua Organisasi Sekolah') ?>
                </h1>

                <p class="lead text-white-50 mb-4">
                    Salurkan hak suara Anda secara langsung, jujur, rahasia, dan bebas dari pemilihan ganda menggunakan <strong>Token Pemilih</strong> atau <strong>Kartu RFID Siswa</strong>.
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                    <?php if (is_voter_logged_in()): ?>
                        <a href="<?= e(base_url('pemilih/dashboard.php')) ?>" class="btn btn-accent btn-lg px-4 fw-semibold shadow">
                            <i class="fa-solid fa-person-booth me-2"></i>Lanjut ke Bilik Suara
                        </a>
                    <?php else: ?>
                        <a href="<?= e(base_url('login_pemilih.php')) ?>" class="btn btn-accent btn-lg px-4 fw-semibold shadow">
                            <i class="fa-solid fa-id-card me-2"></i>Masuk sebagai Pemilih
                        </a>
                    <?php endif; ?>

                    <?php if (is_admin_logged_in()): ?>
                        <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="btn btn-outline-light btn-lg px-4">
                            <i class="fa-solid fa-gauge-high me-2"></i>Dashboard Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= e(base_url('login_admin.php')) ?>" class="btn btn-outline-light btn-lg px-4">
                            <i class="fa-solid fa-user-shield me-2"></i>Login Administrator
                        </a>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-wrap gap-4 small text-white-50 pt-1">
                    <div>
                        <i class="fa-solid <?= $isOpen ? 'fa-circle-check text-success' : 'fa-circle-xmark text-danger' ?> me-1"></i>
                        Status: <strong class="text-white"><?= $isOpen ? 'PEMILIHAN DIBUKA' : 'PEMILIHAN DITUTUP' ?></strong>
                    </div>
                    <div>
                        <i class="fa-solid fa-users text-info me-1"></i>
                        Kandidat Aktif: <strong class="text-white"><?= $candidateCount ?> Kandidat</strong>
                    </div>
                    <div>
                        <i class="fa-solid fa-lock text-warning me-1"></i>
                        Prinsip: <strong class="text-white">1 Siswa = 1 Suara</strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-modern p-4 text-dark bg-white shadow-lg border-0">
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                        <img src="<?= e(branding_logo_url()) ?>" alt="Logo E-Voting" width="54" height="54" class="rounded-3 object-fit-cover border bg-white">
                        <div>
                            <h2 class="h6 fw-bold mb-0 text-navy"><?= e($branding['app_name']) ?></h2>
                            <small class="text-muted"><?= e($branding['app_school']) ?></small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted fw-semibold mb-2">Status Pelaksanaan</div>
                        <?php if ($isOpen): ?>
                            <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle text-success d-flex align-items-center gap-3">
                                <i class="fa-solid fa-lock-open fs-3"></i>
                                <div>
                                    <div class="fw-bold">Pemilihan Sedang Berlangsung</div>
                                    <small>Dibuka sejak <?= e(format_datetime($electionSettings['waktu_dibuka'] ?? null)) ?></small>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle text-danger d-flex align-items-center gap-3">
                                <i class="fa-solid fa-lock fs-3"></i>
                                <div>
                                    <div class="fw-bold">Pemilihan Saat Ini Ditutup</div>
                                    <small>
                                        <?= !empty($electionSettings['waktu_ditutup']) ? 'Ditutup pada ' . e(format_datetime($electionSettings['waktu_ditutup'])) : 'Menunggu pembukaan oleh panitia/admin.' ?>
                                    </small>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="p-3 rounded-3 bg-light border small text-secondary mb-0">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i>
                        <strong>Penting:</strong> Setiap siswa hanya dapat menggunakan hak pilih satu kali. Sistem secara otomatis mengunci akun setelah suara tersimpan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FLASH ALERTS -->
<div class="container mt-4">
    <?php require_once __DIR__ . '/includes/alerts.php'; ?>
</div>

<!-- CANDIDATE SHOWCASE SECTION -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
            <div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">Kenali Calon Pemimpin</span>
                <h2 class="h3 fw-bold text-navy mb-1">Profil Kandidat</h2>
                <p class="text-muted mb-0">Pelajari visi dan misi setiap kandidat sebelum menentukan pilihan Anda di bilik suara.</p>
            </div>
            <?php if ($candidateCount > 0): ?>
                <a href="<?= e(base_url('index.php')) ?>#panduan" class="btn btn-outline-primary btn-sm align-self-md-end">
                    <i class="fa-solid fa-book-open me-1"></i> Lihat Tata Cara
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($activeCandidates)): ?>
            <div class="card-modern empty-state">
                <i class="fa-solid fa-users-slash"></i>
                <h3 class="h6 fw-bold">Belum Ada Kandidat Aktif</h3>
                <p class="small mb-0">Daftar kandidat akan ditampilkan di sini setelah diaktifkan oleh panitia.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($activeCandidates as $cand): ?>
                    <?php
                    $photoUrl = candidate_photo_url($cand['foto']);
                    $numPad = str_pad((string)(int)$cand['nomor_urut'], 2, '0', STR_PAD_LEFT);
                    $cid = (int)$cand['id'];
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card-modern card-modern-hover overflow-hidden h-100 d-flex flex-column" style="border-radius: 20px;">
                            <div class="position-relative text-center" style="background: linear-gradient(135deg, #0f2544 0%, #1e3a8a 100%); padding: 1.5rem 1.25rem 3.25rem;">
                                <span class="position-absolute top-0 start-0 m-3 badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.3); font-size: 0.9rem;">
                                    <?= e($numPad) ?>
                                </span>
                            </div>

                            <div class="mx-auto bg-white rounded-circle shadow" style="width: 124px; height: 124px; margin-top: -62px; padding: 4px; position: relative; z-index: 2;">
                                <?php if ($photoUrl): ?>
                                    <img src="<?= e($photoUrl) ?>" alt="<?= e($cand['nama']) ?>" class="w-100 h-100 rounded-circle object-fit-cover">
                                <?php else: ?>
                                    <div class="w-100 h-100 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-2" style="background: linear-gradient(135deg, #1e3a8a, #2563eb);">
                                        <?= e(strtoupper(substr($cand['nama'], 0, 1))) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="p-4 pt-3 d-flex flex-column flex-grow-1">
                                <div class="text-center mb-3">
                                    <h3 class="h5 fw-bold text-navy mb-1"><?= e($cand['nama']) ?></h3>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1"><?= e($cand['kelas']) ?></span>
                                </div>

                                <ul class="nav nav-pills nav-fill gap-2 mb-2" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active rounded-pill py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#pub-visi-<?= $cid ?>" type="button" role="tab">
                                            <i class="fa-solid fa-star me-1"></i>Visi
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link rounded-pill py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#pub-misi-<?= $cid ?>" type="button" role="tab">
                                            <i class="fa-solid fa-list-check me-1"></i>Misi
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content flex-grow-1">
                                    <div class="tab-pane fade show active p-3 rounded-3 bg-light border small text-secondary" id="pub-visi-<?= $cid ?>" role="tabpanel" style="min-height: 105px;">
                                        <div style="white-space: pre-line;"><?= e($cand['visi']) ?></div>
                                    </div>
                                    <div class="tab-pane fade p-3 rounded-3 bg-light border small text-secondary" id="pub-misi-<?= $cid ?>" role="tabpanel" style="min-height: 105px;">
                                        <div style="white-space: pre-line;"><?= e($cand['misi']) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- HOW TO VOTE SECTION -->
<section id="panduan" class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">Panduan Pemilih</span>
            <h2 class="h3 fw-bold text-navy">Tata Cara Pemilihan</h2>
            <p class="text-muted mb-0">Ikuti 4 langkah mudah berikut untuk memberikan suara Anda dengan aman.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card-modern card-modern-hover p-4 h-100 bg-light-slate border-0">
                    <div class="step-badge mb-3">1</div>
                    <h3 class="h6 fw-bold text-navy">Siapkan Token / Kartu RFID</h3>
                    <p class="small text-muted mb-0">Pastikan Anda menerima token unik dari panitia atau kartu siswa RFID yang sudah terdaftar.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-modern card-modern-hover p-4 h-100 bg-light-slate border-0">
                    <div class="step-badge mb-3">2</div>
                    <h3 class="h6 fw-bold text-navy">Masuk ke Sistem</h3>
                    <p class="small text-muted mb-0">Klik tombol <strong>Masuk sebagai Pemilih</strong>, lalu masukkan Token atau tempelkan kartu RFID pada reader.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-modern card-modern-hover p-4 h-100 bg-light-slate border-0">
                    <div class="step-badge mb-3">3</div>
                    <h3 class="h6 fw-bold text-navy">Pilih Satu Kandidat</h3>
                    <p class="small text-muted mb-0">Pelajari visi dan misi masing-masing kandidat di bilik suara digital, lalu pilih tepat satu kandidat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-modern card-modern-hover p-4 h-100 bg-light-slate border-0">
                    <div class="step-badge mb-3">4</div>
                    <h3 class="h6 fw-bold text-navy">Konfirmasi &amp; Selesai</h3>
                    <p class="small text-muted mb-0">Konfirmasi pilihan Anda. Suara tersimpan permanen dan tidak dapat diubah atau diulang kembali.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-white border-top py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
        <div>&copy; <?= date('Y') ?> <strong><?= e($branding['app_name']) ?></strong> — <?= e(APP_SUBTITLE) ?></div>
        <div>rakaaird@gmail.com &bull; XII RPL 1</div>
    </div>
</footer>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
