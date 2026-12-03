<?php
$branding = $branding ?? get_branding();
$activeMenu = $activeMenu ?? 'dashboard';
$electionSettings = $electionSettings ?? get_election_settings($pdo);
$isOpen = ($electionSettings['status_pemilihan'] ?? 'ditutup') === 'dibuka';
$adminUsername = $_SESSION['admin_username'] ?? 'admin';

$menuItems = [
    ['key' => 'dashboard',  'label' => 'Dashboard',            'icon' => 'fa-gauge-high',         'href' => 'admin/dashboard.php'],
    ['key' => 'kandidat',   'label' => 'Manajemen Kandidat',   'icon' => 'fa-users-viewfinder',   'href' => 'admin/kandidat.php'],
    ['key' => 'pemilih',    'label' => 'Manajemen Pemilih',    'icon' => 'fa-user-graduate',      'href' => 'admin/pemilih.php'],
    ['key' => 'token',      'label' => 'Generator Token',      'icon' => 'fa-key',                'href' => 'admin/buat_token.php'],
    ['key' => 'rfid',       'label' => 'Registrasi RFID',      'icon' => 'fa-id-card-clip',       'href' => 'admin/daftar_rfid.php'],
    ['key' => 'pengaturan', 'label' => 'Pengaturan Pemilihan', 'icon' => 'fa-sliders',            'href' => 'admin/pengaturan.php'],
    ['key' => 'hasil',      'label' => 'Hasil Quick Count',    'icon' => 'fa-chart-column',       'href' => 'admin/hasil.php'],
];
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="d-flex align-items-center gap-2 text-decoration-none text-white">
            <img src="<?= e(branding_logo_url()) ?>" alt="Logo" width="36" height="36" class="rounded-3 object-fit-cover bg-white">
            <div>
                <div class="fw-bold lh-sm"><?= e($branding['app_name']) ?></div>
                <small class="text-white-50" style="font-size: 0.72rem;">Panel Administrator</small>
            </div>
        </a>
        <button type="button" class="btn btn-sm btn-link text-white d-lg-none ms-auto p-0" id="sidebarCloseBtn" aria-label="Tutup Menu">
            <i class="fa-solid fa-xmark fs-5"></i>
        </button>
    </div>

    <div class="sidebar-status px-3 py-2 mx-3 mt-3 rounded-3">
        <div class="d-flex align-items-center justify-content-between">
            <span class="small text-white-50">Status Pemilihan</span>
            <span class="badge <?= $isOpen ? 'bg-success' : 'bg-danger' ?> rounded-pill">
                <?= $isOpen ? 'Dibuka' : 'Ditutup' ?>
            </span>
        </div>
    </div>

    <nav class="sidebar-nav mt-3 px-2">
        <?php foreach ($menuItems as $item): ?>
            <a href="<?= e(base_url($item['href'])) ?>" class="sidebar-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>">
                <i class="fa-solid <?= e($item['icon']) ?>"></i>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>

        <hr class="border-light border-opacity-10 my-3 mx-2">

        <a href="<?= e(base_url('admin/profile.php')) ?>" class="sidebar-link <?= $activeMenu === 'profile' ? 'active' : '' ?>">
            <i class="fa-solid fa-user-gear"></i>
            <span>Profil Admin</span>
        </a>
        <a href="<?= e(base_url('logout.php')) ?>" class="sidebar-link text-danger-subtle" onclick="return confirm('Yakin ingin logout dari panel admin?');">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </nav>

    <div class="sidebar-footer mt-auto p-3 border-top border-light border-opacity-10">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-circle bg-primary text-white">
                <?= e(strtoupper(substr($adminUsername, 0, 1))) ?>
            </div>
            <div class="overflow-hidden">
                <div class="text-white fw-semibold small text-truncate"><?= e($adminUsername) ?></div>
                <div class="text-white-50" style="font-size: 0.72rem;">Administrator</div>
            </div>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>
