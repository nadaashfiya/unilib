<?php
// UniLib Global Navigation Component
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <a href="<?= BASE_URL ?>/index.php" class="nav-logo" aria-label="Beranda Perpustakaan UNIMUS">
        <img src="<?= BASE_URL ?>/assets/images/unimus_logo.png" alt="UNIMUS" style="height:30px;width:30px;object-fit:contain;border-radius:var(--r-full);">
        <span>UNIMUS</span> Asrama
    </a>

    <ul class="nav-links">
        <?php if (is_admin_logged_in()): ?>
            <li><a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-link <?= $current_page==='dashboard.php'?'active':'' ?>">Panel Admin</a></li>
            <li><a href="<?= BASE_URL ?>/catalog.php"         class="nav-link <?= $current_page==='catalog.php'  ?'active':'' ?>">Katalog Publik</a></li>
        <?php else: ?>
            <li><a href="<?= BASE_URL ?>/catalog.php"       class="nav-link <?= $current_page==='catalog.php'  ?'active':'' ?>">Katalog Buku</a></li>
            <li><a href="<?= BASE_URL ?>/index.php#how-it-works" class="nav-link">Cara Pinjam</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="<?= BASE_URL ?>/dashboard.php" class="nav-link <?= $current_page==='dashboard.php'?'active':'' ?>">Dasbor</a></li>
                <li><a href="<?= BASE_URL ?>/history.php"   class="nav-link <?= $current_page==='history.php'  ?'active':'' ?>">Riwayat</a></li>
                <li><a href="<?= BASE_URL ?>/profile.php"   class="nav-link <?= $current_page==='profile.php'  ?'active':'' ?>">Profil</a></li>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Mobile drawer CTAs -->
        <li class="nav-cta-mobile">
            <?php if (is_admin_logged_in()): ?>
                <a href="<?= BASE_URL ?>/admin/logout.php" class="btn btn-secondary">Keluar</a>
            <?php elseif (is_logged_in()): ?>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-secondary">Keluar</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/admin/login.php" class="btn btn-ghost" style="color:var(--blue);">Akses Admin</a>
                <a href="<?= BASE_URL ?>/login.php"       class="btn btn-ghost">Masuk</a>
                <a href="<?= BASE_URL ?>/register.php"    class="btn btn-primary">Daftar Akun</a>
            <?php endif; ?>
        </li>
    </ul>

    <div class="nav-cta">
        <!-- Theme Toggle -->
        <button id="theme-toggle" class="theme-toggle" title="Ganti tema" aria-label="Ganti tema terang/gelap">
            <span data-icon>🌙</span>
        </button>

        <?php if (is_admin_logged_in()): ?>
            <span style="font-size:.875rem;font-weight:500;color:var(--ink-600);">
                Halo, <?= e($_SESSION['admin_name']) ?>
                <strong style="color:var(--blue);font-size:.75rem;text-transform:uppercase;margin-left:3px;">Admin</strong>
            </span>
            <a href="<?= BASE_URL ?>/admin/logout.php" class="btn btn-secondary">Keluar</a>
        <?php elseif (is_logged_in()): ?>
            <span style="font-size:.875rem;font-weight:500;color:var(--ink-600);">
                Halo, <?= e($_SESSION['user_name']) ?>
            </span>
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-secondary">Keluar</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/admin/login.php" class="nav-link" style="font-size:.875rem;">Akses Admin</a>
            <a href="<?= BASE_URL ?>/login.php"    class="btn btn-ghost">Masuk</a>
            <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary">Daftar Akun</a>
        <?php endif; ?>
    </div>

    <button class="nav-hamburger" type="button" aria-label="Buka menu navigasi">
        <span></span><span></span><span></span>
    </button>
</nav>
