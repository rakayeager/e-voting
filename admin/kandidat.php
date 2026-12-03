<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$electionSettings = get_election_settings($pdo);

// Fetch candidates with vote count (only used internally to prevent physical delete if votes > 0)
$candidates = $pdo->query('
    SELECT c.*, COUNT(v.id) AS jumlah_suara
    FROM candidates c
    LEFT JOIN votes v ON v.candidate_id = c.id
    GROUP BY c.id
    ORDER BY c.nomor_urut ASC
')->fetchAll();

$pageTitle = 'Manajemen Kandidat';
$activeMenu = 'kandidat';
$breadcrumbs = [['label' => 'Manajemen Kandidat', 'href' => 'admin/kandidat.php']];
$extraCss = ['assets/css/admin.css'];
$extraJs = ['assets/js/admin.js'];

require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="admin-layout">
    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php require_once dirname(__DIR__) . '/includes/admin_topbar.php'; ?>

        <main class="admin-content">
            <?php require_once dirname(__DIR__) . '/includes/alerts.php'; ?>

            <div class="card-modern p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <div>
                        <h2 class="h5 fw-bold text-navy mb-1">Daftar Kandidat Ketua Organisasi</h2>
                        <p class="small text-muted mb-0">Kelola data kandidat, foto, visi, misi, dan status keaktifan.</p>
                    </div>
                    <a href="<?= e(base_url('admin/kandidat_tambah.php')) ?>" class="btn btn-navy">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Kandidat
                    </a>
                </div>

                <?php if (empty($candidates)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-users-slash"></i>
                        <h3 class="h6 fw-bold">Belum Ada Kandidat</h3>
                        <p class="small mb-3">Silakan tambahkan minimal 3 kandidat untuk memulai pemilihan.</p>
                        <a href="<?= e(base_url('admin/kandidat_tambah.php')) ?>" class="btn btn-primary btn-sm">Tambah Kandidat</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No. Urut</th>
                                    <th>Foto</th>
                                    <th>Nama &amp; Kelas</th>
                                    <th>Visi</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates as $c): ?>
                                    <?php $photoUrl = candidate_photo_url($c['foto']); ?>
                                    <?php $hasVotes = ((int)$c['jumlah_suara']) > 0; ?>
                                    <tr>
                                        <td><span class="badge bg-navy fs-6 px-3 py-2">#<?= (int)$c['nomor_urut'] ?></span></td>
                                        <td>
                                            <?php if ($photoUrl): ?>
                                                <img src="<?= e($photoUrl) ?>" alt="<?= e($c['nama']) ?>" class="candidate-thumb">
                                            <?php else: ?>
                                                <span class="candidate-thumb-placeholder"><?= e(strtoupper(substr($c['nama'], 0, 1))) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-navy"><?= e($c['nama']) ?></div>
                                            <div class="small text-muted"><?= e($c['kelas']) ?></div>
                                        </td>
                                        <td style="max-width: 280px;">
                                            <div class="small text-truncate"><?= e($c['visi']) ?></div>
                                        </td>
                                        <td>
                                            <?php if ((int)$c['is_active'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#candidateDetailModal"
                                                    data-nomor="<?= (int)$c['nomor_urut'] ?>"
                                                    data-nama="<?= e($c['nama']) ?>"
                                                    data-kelas="<?= e($c['kelas']) ?>"
                                                    data-visi="<?= e($c['visi']) ?>"
                                                    data-misi="<?= e($c['misi']) ?>"
                                                    data-foto="<?= e($photoUrl ?? '') ?>"
                                                    title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            <a href="<?= e(base_url('admin/kandidat_edit.php?id=' . (int)$c['id'])) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="<?= e(base_url('actions/kandidat_process.php')) ?>" method="POST" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                                <button type="submit" class="btn btn-sm <?= (int)$c['is_active'] === 1 ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= (int)$c['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                    <i class="fa-solid <?= (int)$c['is_active'] === 1 ? 'fa-ban' : 'fa-check' ?>"></i>
                                                </button>
                                            </form>

                                            <?php if (!$hasVotes): ?>
                                                <a href="<?= e(base_url('admin/kandidat_hapus.php?id=' . (int)$c['id'])) ?>" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Kandidat sudah memiliki suara, gunakan Nonaktifkan">
                                                    <i class="fa-solid fa-lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="candidateDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold">Detail Kandidat <span id="modalCandNomor"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        <img id="modalCandFoto" src="" alt="Foto Kandidat" class="img-fluid rounded-3 border d-none" style="max-height: 220px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <h4 id="modalCandNama" class="fw-bold text-navy mb-1"></h4>
                        <div id="modalCandKelas" class="text-muted small mb-3"></div>
                        <h6 class="fw-bold text-primary">Visi</h6>
                        <p id="modalCandVisi" class="small mb-3" style="white-space: pre-line;"></p>
                        <h6 class="fw-bold text-primary">Misi</h6>
                        <p id="modalCandMisi" class="small mb-0" style="white-space: pre-line;"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
