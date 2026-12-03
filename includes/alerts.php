<?php
$flashes = get_flashes();
if (!empty($flashes)):
    foreach ($flashes as $flash):
        $type = $flash['type'] ?? 'info';
        $allowedTypes = ['success', 'danger', 'warning', 'info', 'primary'];
        if (!in_array($type, $allowedTypes, true)) {
            $type = 'info';
        }
        $icons = [
            'success' => 'fa-circle-check',
            'danger'  => 'fa-circle-exclamation',
            'warning' => 'fa-triangle-exclamation',
            'info'    => 'fa-circle-info',
            'primary' => 'fa-circle-info',
        ];
        $icon = $icons[$type] ?? 'fa-circle-info';
?>
<div class="alert alert-<?= e($type) ?> alert-dismissible fade show shadow-sm border-0 d-flex align-items-center gap-2 mb-3" role="alert">
    <i class="fa-solid <?= e($icon) ?> fs-5"></i>
    <div class="flex-grow-1"><?= e($flash['message'] ?? '') ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
<?php
    endforeach;
endif;
?>
