<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$electionSettings = get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
$branding = get_branding();

$pageTitle = 'Pengaturan Pemilihan';
$activeMenu = 'pengaturan';
$breadcrumbs = [['label' => 'Pengaturan Pemilihan', 'href' => 'admin/pengaturan.php']];
$extraCss = ['assets/css/admin.css'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card-modern p-4">
                        <h2 class="h5 fw-bold text-navy mb-3">Konfigurasi Pemilihan</h2>
                        <form action="<?= e(base_url('actions/setting_process.php')) ?>" method="POST" data-loading-form>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_name">

                            <div class="mb-3">
                                <label for="nama_pemilihan" class="form-label fw-semibold small">Nama Pemilihan <span class="text-danger">*</span></label>
                                <input type="text" maxlength="150" class="form-control" id="nama_pemilihan" name="nama_pemilihan" value="<?= e($electionSettings['nama_pemilihan'] ?? '') ?>" required>
                            </div>

                            <button type="submit" class="btn btn-navy">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Nama Pemilihan
                            </button>
                        </form>

                        <hr class="my-4">

                        <h3 class="h6 fw-bold text-navy mb-3">Kontrol Status Pemilihan</h3>
                        <p class="small text-muted mb-3">
                            Saat pemilihan <strong>dibuka</strong>, pemilih dapat masuk dan memberikan suara, sementara Quick Count disembunyikan.
                            Saat pemilihan <strong>ditutup</strong>, seluruh proses voting ditolak dan Quick Count dapat diakses administrator.
                        </p>

                        <form action="<?= e(base_url('actions/setting_process.php')) ?>" method="POST" onsubmit="return confirm('Yakin ingin <?= $isOpen ? 'MENUTUP' : 'MEMBUKA' ?> pemilihan sekarang?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="target_status" value="<?= $isOpen ? 'ditutup' : 'dibuka' ?>">

                            <?php if ($isOpen): ?>
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fa-solid fa-lock me-2"></i>Tutup Pemilihan Sekarang
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fa-solid fa-lock-open me-2"></i>Buka Pemilihan Sekarang
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- Mulai Periode Pemilihan Baru (Reset) -->
                    <div class="card-modern p-4 mt-4 border-danger-subtle">
                        <h2 class="h5 fw-bold text-danger mb-2"><i class="fa-solid fa-rotate me-2"></i>Mulai Periode Pemilihan Baru (Reset)</h2>
                        <p class="small text-muted mb-3">
                            Gunakan fitur ini jika ingin menyelenggarakan pemilihan organisasi lain (misalnya OSIS ke MPK) dengan daftar pemilih yang sama.
                            <strong>Semua suara lama akan dihapus</strong> dan status memilih seluruh siswa dikembalikan ke <em>Belum Memilih</em>.
                        </p>

                        <?php if ($isOpen): ?>
                            <div class="alert alert-warning border-0 small mb-0">
                                <i class="fa-solid fa-lock me-1"></i>
                                Tutup pemilihan terlebih dahulu sebelum memulai periode pemilihan baru.
                            </div>
                        <?php else: ?>
                            <div class="mb-3">
                                <a href="<?= e(base_url('admin/hasil.php?export=csv')) ?>" class="btn btn-outline-success btn-sm">
                                    <i class="fa-solid fa-file-csv me-1"></i> Unduh Arsip Hasil (CSV) Sebelum Reset
                                </a>
                            </div>

                            <form action="<?= e(base_url('actions/setting_process.php')) ?>" method="POST" onsubmit="return confirm('PERINGATAN: Semua data suara (votes) saat ini akan dihapus permanen dan status memilih semua siswa direset menjadi 0. Pastikan Anda sudah mengunduh arsip CSV. Lanjutkan?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="reset_election">

                                <div class="mb-3">
                                    <label for="new_election_name" class="form-label fw-semibold small">Nama Pemilihan Baru (Opsional)</label>
                                    <input type="text" maxlength="150" class="form-control" id="new_election_name" name="new_election_name" placeholder="Contoh: Pemilihan Ketua MPK 2026">
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="deactivate_candidates" name="deactivate_candidates" value="1" checked>
                                    <label class="form-check-label small" for="deactivate_candidates">
                                        Nonaktifkan semua kandidat lama (agar siap diisi kandidat organisasi baru)
                                    </label>
                                </div>

                                <div class="mb-3">
                                    <label for="admin_password_confirm" class="form-label fw-semibold small">Konfirmasi Password Administrator <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="admin_password_confirm" name="admin_password" placeholder="Masukkan password admin untuk konfirmasi" required>
                                </div>

                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fa-solid fa-rotate me-1"></i> Reset &amp; Mulai Periode Baru
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Identitas & Logo Aplikasi -->
                    <div class="card-modern p-4 mt-4">
                        <h2 class="h5 fw-bold text-navy mb-2">Identitas &amp; Logo Aplikasi</h2>
                        <p class="small text-muted mb-3">Ubah teks judul aplikasi, subjudul sekolah, dan logo yang tampil di navbar, sidebar, serta halaman utama.</p>

                        <form action="<?= e(base_url('actions/setting_process.php')) ?>" method="POST" enctype="multipart/form-data" data-loading-form>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_branding">

                            <div class="mb-3">
                                <label for="app_name" class="form-label fw-semibold small">Teks Judul Aplikasi <span class="text-danger">*</span></label>
                                <input type="text" maxlength="80" class="form-control" id="app_name" name="app_name" value="<?= e($branding['app_name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="app_school" class="form-label fw-semibold small">Teks Subjudul / Identitas Sekolah <span class="text-danger">*</span></label>
                                <input type="text" maxlength="100" class="form-control" id="app_school" name="app_school" value="<?= e($branding['app_school']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="app_logo" class="form-label fw-semibold small">Upload Logo Baru (JPG/PNG/WEBP, maks 2MB)</label>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="<?= e(branding_logo_url()) ?>" alt="Logo Saat Ini" width="56" height="56" class="rounded-3 border object-fit-cover bg-white">
                                    <div class="small text-muted">Logo aktif saat ini. Unggah file baru jika ingin mengganti.</div>
                                </div>
                                <input type="file" class="form-control" id="app_logo" name="app_logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-navy">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Identitas &amp; Logo
                                </button>
                            </div>
                        </form>

                        <?php if (!empty($branding['logo'])): ?>
                            <form action="<?= e(base_url('actions/setting_process.php')) ?>" method="POST" class="mt-2" onsubmit="return confirm('Kembalikan logo ke default?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="reset_logo">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-rotate-left me-1"></i> Kembalikan Logo Default
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-modern p-4">
                        <h3 class="h6 fw-bold text-navy mb-3">Informasi Status Terkini</h3>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Status Saat Ini</span>
                                <span class="badge <?= $isOpen ? 'bg-success' : 'bg-danger' ?>"><?= $isOpen ? 'DIBUKA' : 'DITUTUP' ?></span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Waktu Dibuka</span>
                                <span class="fw-semibold"><?= e(format_datetime($electionSettings['waktu_dibuka'] ?? null)) ?></span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Waktu Ditutup</span>
                                <span class="fw-semibold"><?= e(format_datetime($electionSettings['waktu_ditutup'] ?? null)) ?></span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span class="text-muted">Diperbarui Oleh Admin ID</span>
                                <span class="fw-semibold"><?= !empty($electionSettings['updated_by']) ? '#' . (int)$electionSettings['updated_by'] : '-' ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
