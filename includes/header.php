<?php
// UniLib Layout Header

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/flash.php';

// Default page variables if not set
$pageTitle = isset($pageTitle) ? $pageTitle . " — " . SITE_NAME : SITE_NAME;
$isDarkTheme = isset($isDarkTheme) ? $isDarkTheme : false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS — Mempermudah pencarian dan peminjaman buku santri dan mahasiswa.">
    <meta name="theme-color" content="#4F6EF7">
    <title><?= e($pageTitle) ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/images/favicon.svg">
    
    <!-- Design System Style Assets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/tokens.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/base.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/components.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/navbar.css?v=<?= time() ?>">
    
    <?php if (isset($extraCss)): ?>
        <?php foreach ($extraCss as $cssFile): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= $cssFile ?>?v=<?= time() ?>">
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Immediate theme check to prevent flash of light mode (FOUC) -->
    <script>
        (function() {
            const saved = localStorage.getItem('unilib-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = <?= json_encode($isDarkTheme) ?> || saved === 'dark' || (!saved && prefersDark);
            if (isDark) {
                document.documentElement.classList.add('theme-dark');
            } else {
                document.documentElement.classList.remove('theme-dark');
            }
        })();
    </script>
</head>
<body class="<?= $isDarkTheme ? 'theme-dark' : '' ?>">

    <!-- Main Navigation Bar -->
    <?php if (!isset($hideNavbar) || !$hideNavbar): ?>
        <?php include __DIR__ . '/navbar.php'; ?>
    <?php endif; ?>
