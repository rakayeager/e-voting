<?php
$branding = $branding ?? get_branding();
$currentPage = $currentPage ?? '';
$electionSettings = $electionSettings ?? get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= e(base_url('index.php')) ?>">
            <img src="<?= e(branding_logo_url()) ?>" alt="Logo" width="36" height="36" class="rounded-3 object-fit-cover bg-white">
            <span><?= e($branding['app_name']) ?></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-2 mt-lg-0">
                <li class="nav-item">
                    <span class="badge rounded-pill <?= $isOpen ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> px-3 py-2">
                        <i class="fa-solid <?= $isOpen ? 'fa-lock-open' : 'fa-lock' ?> me-1"></i>
                        Pemilihan <?= $isOpen ? 'Dibuka' : 'Ditutup' ?>
                    </span>
                </li>
                <?php if (is_voter_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('pemilih/dashboard.php')) ?>">
                            <i class="fa-solid fa-user-check me-1"></i> Dashboard Pemilih
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-lg-1" href="<?= e(base_url('logout.php')) ?>">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                        </a>
                    </li>
                <?php elseif (is_admin_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('admin/dashboard.php')) ?>">
                            <i class="fa-solid fa-gauge-high me-1"></i> Dashboard Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-lg-1" href="<?= e(base_url('logout.php')) ?>">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'login_pemilih' ? 'active fw-semibold' : '' ?>" href="<?= e(base_url('login_pemilih.php')) ?>">
                            <i class="fa-solid fa-id-card me-1"></i> Masuk Pemilih
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-accent btn-sm px-3 <?= $currentPage === 'login_admin' ? 'active' : '' ?>" href="<?= e(base_url('login_admin.php')) ?>">
                            <i class="fa-solid fa-user-shield me-1"></i> Login Admin
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
