<?php
$branding = get_branding();
$pageTitle = $pageTitle ?? $branding['app_name'];
$bodyClass = $bodyClass ?? 'bg-light-slate';
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e($branding['app_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(base_url('assets/css/style.css')) ?>" rel="stylesheet">
    <?php foreach ($extraCss as $cssFile): ?>
        <link href="<?= e(base_url($cssFile)) ?>" rel="stylesheet">
    <?php endforeach; ?>
    <link href="<?= e(base_url('assets/css/responsive.css')) ?>" rel="stylesheet">
</head>
<body class="<?= e($bodyClass) ?>">
