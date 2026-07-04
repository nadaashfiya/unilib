<?php
// UniLib Student Sidebar Navigation

$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="glass sidebar">
    <ul class="sidebar-menu">
        <!-- Home / Dashboard -->
        <li class="sidebar-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/dashboard.php" aria-label="Dashboard">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="9" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="5" rx="1"></rect>
                    <rect x="14" y="12" width="7" height="9" rx="1"></rect>
                    <rect x="3" y="16" width="7" height="5" rx="1"></rect>
                </svg>
                <span>Dasbor</span>
            </a>
        </li>
        
        <!-- Book Catalog -->
        <li class="sidebar-item <?= $current_page === 'catalog.php' || $current_page === 'book-detail.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/catalog.php" aria-label="Catalog">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>Katalog Buku</span>
            </a>
        </li>
        
        <!-- Borrowing History -->
        <li class="sidebar-item <?= $current_page === 'history.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/history.php" aria-label="History">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M12 8v4l3 3"></path>
                    <circle cx="12" cy="12" r="9"></circle>
                </svg>
                <span>Riwayat Pinjam</span>
            </a>
        </li>
        
        <!-- Profile Settings -->
        <li class="sidebar-item <?= $current_page === 'profile.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/profile.php" aria-label="Profile">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>Profil Saya</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="height: 1px; background: rgba(15, 18, 34, 0.08); margin: 8px 16px;"></li>
        
        <!-- Log Out -->
        <li class="sidebar-item">
            <a href="<?= BASE_URL ?>/logout.php" aria-label="Log Out" style="color: var(--rose);">
                <svg class="sidebar-icon" viewBox="0 0 24 24" style="stroke: var(--rose);">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Keluar</span>
            </a>
        </li>
    </ul>
</aside>
