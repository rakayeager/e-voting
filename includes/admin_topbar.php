<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$breadcrumbs = $breadcrumbs ?? [['label' => 'Dashboard', 'href' => 'admin/dashboard.php']];
$adminUsername = $_SESSION['admin_username'] ?? 'admin';
$electionSettings = $electionSettings ?? get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
?>
<header class="admin-topbar bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarOpenBtn" aria-label="Buka Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div>
            <h1 class="h5 mb-0 fw-bold text-navy"><?= e($pageTitle) ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="<?= e(base_url('admin/dashboard.php')) ?>" class="text-decoration-none">Admin</a></li>
                    <?php foreach ($breadcrumbs as $idx => $bc): ?>
                        <?php if ($idx === count($breadcrumbs) - 1): ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= e($bc['label']) ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item"><a href="<?= e(base_url($bc['href'])) ?>" class="text-decoration-none"><?= e($bc['label']) ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <a href="<?= e(base_url('admin/pengaturan.php')) ?>" class="badge rounded-pill text-decoration-none <?= $isOpen ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1">
            <i class="fa-solid <?= $isOpen ? 'fa-circle-dot' : 'fa-circle-pause' ?>"></i>
            <span><?= $isOpen ? 'Pemilihan Dibuka' : 'Pemilihan Ditutup' ?></span>
        </a>

        <div class="dropdown">
            <button class="btn btn-light btn-sm rounded-pill d-flex align-items-center gap-2 px-3 py-1 border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar-circle-sm bg-navy text-white"><?= e(strtoupper(substr($adminUsername, 0, 1))) ?></span>
                <span class="fw-semibold small d-none d-md-inline"><?= e($adminUsername) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li><h6 class="dropdown-header">Akun Administrator</h6></li>
                <li><a class="dropdown-item" href="<?= e(base_url('admin/profile.php')) ?>"><i class="fa-solid fa-user-gear me-2 text-primary"></i>Profil & Password</a></li>
                <li><a class="dropdown-item" href="<?= e(base_url('index.php')) ?>" target="_blank"><i class="fa-solid fa-globe me-2 text-secondary"></i>Lihat Halaman Publik</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= e(base_url('logout.php')) ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>
