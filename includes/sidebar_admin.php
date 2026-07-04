<?php
// UniLib Admin Sidebar Navigation

$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="glass sidebar admin-sidebar">
    <div class="admin-sidebar-header">
        <div class="admin-sidebar-logo">
            <img src="<?= BASE_URL ?>/assets/images/unimus_logo.png" alt="UNIMUS" style="height:28px;width:28px;object-fit:contain;">
            <span>UNIMUS</span> Asrama
        </div>
        <div class="admin-sidebar-role">Panel Kontrol Admin</div>
    </div>
    <ul class="sidebar-menu">
        <!-- Dashboard -->
        <li class="sidebar-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/dashboard.php" aria-label="Dashboard">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="9" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="5" rx="1"></rect>
                    <rect x="14" y="12" width="7" height="9" rx="1"></rect>
                    <rect x="3" y="16" width="7" height="5" rx="1"></rect>
                </svg>
                <span>Dasbor</span>
            </a>
        </li>
        
        <!-- Manage Books -->
        <li class="sidebar-item <?= $current_page === 'books.php' || $current_page === 'book-create.php' || $current_page === 'book-edit.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/books.php" aria-label="Books">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>Kelola Buku</span>
            </a>
        </li>
        
        <!-- Manage Users -->
        <li class="sidebar-item <?= $current_page === 'users.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/users.php" aria-label="Users">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span>Kelola Anggota (Client)</span>
            </a>
        </li>
        
        <!-- Borrowing Management -->
        <li class="sidebar-item <?= ($current_page === 'loans.php' && ($_GET['status'] ?? '') !== 'active') ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/loans.php?status=all" aria-label="Loans">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <path d="M12 8v4l3 3"></path>
                    <circle cx="12" cy="12" r="9"></circle>
                </svg>
                <span>Kelola Pinjaman</span>
            </a>
        </li>
        
        <!-- Return Management -->
        <li class="sidebar-item <?= $current_page === 'returns.php' || ($current_page === 'loans.php' && ($_GET['status'] ?? '') === 'active') ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/returns.php" aria-label="Returns">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <polyline points="23 4 23 10 17 10"></polyline>
                    <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                </svg>
                <span>Meja Kembali</span>
            </a>
        </li>
        
        <!-- Global Settings -->
        <li class="sidebar-item <?= $current_page === 'settings.php' ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>/admin/settings.php" aria-label="Settings">
                <svg class="sidebar-icon" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span>Pengaturan</span>
            </a>
        </li>
        
        <!-- Divider -->
        <li style="height: 1px; background: rgba(255, 255, 255, 0.08); margin: 8px 16px;"></li>
        
        <!-- Exit to Public -->
        <li class="sidebar-item">
            <a href="<?= BASE_URL ?>/admin/logout.php" aria-label="Log Out" style="color: var(--rose);">
                <svg class="sidebar-icon" viewBox="0 0 24 24" style="stroke: var(--rose);">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Keluar</span>
            </a>
        </li>
    </ul>
    <div class="admin-sidebar-footer">
        <div class="admin-user-card">
            <div class="admin-user-avatar">
                <?php
                $words = explode(' ', $_SESSION['admin_name'] ?? 'Admin');
                $initials = '';
                if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                echo e($initials);
                ?>
            </div>
            <div style="flex-grow: 1; min-width: 0;">
                <div class="admin-user-name" style="color: #fff;"><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></div>
                <div class="admin-user-role">Super Admin</div>
            </div>
        </div>
    </div>
</aside>
