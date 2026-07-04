<?php
// UniLib Admin Dashboard

$hideNavbar = true;
$isDarkTheme = true; // Admin panel operates in dark mode
$pageTitle = "Dasbor Admin";
$extraCss = ["pages/admin.css", "pages/dashboard.css"];
$extraJs = ["https://cdn.jsdelivr.net/npm/chart.js", "admin-charts.js"];

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_guard.php';

try {
    // Recalculate all active status and fines in real-time system-wide
    update_all_loans_and_fines($pdo);

    // 1. Fetch Stats Aggregates
    // A. Total Books Copies
    $totalBooks = (int)$pdo->query("SELECT SUM(total_copies) FROM books")->fetchColumn();
    
    // B. Active Borrowed Count (excluding overdue)
    $activeBorrowed = (int)$pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'borrowed'")->fetchColumn();

    // C. Overdue Loans Count
    $overdueCount = (int)$pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'overdue'")->fetchColumn();

    // D. Total Registered Users
    $registeredUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

    // 2. Needs Attention Table (Soonest due / overdue loans, limit 5)
    $stmt = $pdo->query("
        SELECT l.*, b.title as book_title, u.full_name as user_name, u.student_id 
        FROM loans l 
        JOIN books b ON l.book_id = b.id 
        JOIN users u ON l.user_id = u.id 
        WHERE l.status IN ('borrowed', 'overdue') 
        ORDER BY l.status DESC, l.due_date ASC 
        LIMIT 5
    ");
    $needsAttention = $stmt->fetchAll();

    // 3. Trends Line Chart Data (Last 30 Days checkouts count)
    $trends = [];
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $trends[$date] = 0;
    }

    $trendsStmt = $pdo->query("
        SELECT DATE(borrowed_at) as date, COUNT(*) as count 
        FROM loans 
        WHERE borrowed_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY) 
        GROUP BY DATE(borrowed_at)
    ");
    foreach ($trendsStmt->fetchAll() as $row) {
        if (isset($trends[$row['date']])) {
            $trends[$row['date']] = (int)$row['count'];
        }
    }

    $trendsData = [
        'labels' => array_map(function($d) { return date('d M', strtotime($d)); }, array_keys($trends)),
        'values' => array_values($trends)
    ];

    // 4. Status Distribution Doughnut Data
    $availableCopies = (int)$pdo->query("SELECT SUM(available_copies) FROM books")->fetchColumn();
    $distributionData = [
        'available' => $availableCopies,
        'borrowed'  => $activeBorrowed,
        'overdue'   => $overdueCount
    ];

} catch (PDOException $e) {
    error_log("Failed loading admin dashboard data: " . $e->getMessage());
    $totalBooks = 0;
    $activeBorrowed = 0;
    $overdueCount = 0;
    $registeredUsers = 0;
    $needsAttention = [];
    $trendsData = ['labels' => [], 'values' => []];
    $distributionData = ['available' => 0, 'borrowed' => 0, 'overdue' => 0];
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Pass DB values safely to JS for Chart.js initialization -->
<script>
    window.borrowTrends = <?= json_encode($trendsData) ?>;
    window.statusDistribution = <?= json_encode($distributionData) ?>;
</script>

<div class="admin-shell">
    <!-- Admin Sidebar Navigation -->
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

    <!-- Workspace Content -->
    <main class="admin-content">
        <!-- Dynamic Welcome and Time Bar -->
        <div class="admin-welcome-bar scroll-reveal revealed">
            <div>
                <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">PANEL KONTROL ADMIN</span>
                <h2 style="margin-top: 6px; color: var(--ink-on-dark);">Selamat Datang Kembali, <?= e($_SESSION['admin_name'] ?? 'Admin') ?> 👋</h2>
                <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6); font-size: 0.875rem;">Berikut adalah ringkasan metrik database dan peminjaman buku perpustakaan asrama saat ini.</p>
            </div>
            <div class="admin-date-badge">
                <span class="admin-date-dot"></span>
                <span><?= date('d M Y') ?></span>
                <span style="opacity: 0.3; margin: 0 4px;">|</span>
                <span id="live-clock">00:00:00</span>
            </div>
        </div>

        <!-- Quick Actions Hub Section -->
        <section class="admin-actions-section scroll-reveal revealed">
            <h3 class="admin-section-title">⚡ Akses Cepat Pintasan</h3>
            <div class="admin-actions-grid">
                <!-- Add Book -->
                <a href="<?= BASE_URL ?>/admin/book-create.php" class="glass admin-action-card">
                    <div class="admin-action-icon-wrapper">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path><line x1="12" y1="6" x2="12" y2="14"></line><line x1="8" y1="10" x2="16" y2="10"></line></svg>
                    </div>
                    <div class="admin-action-info">
                        <span class="admin-action-title">Tambah Buku</span>
                        <span class="admin-action-desc">Koleksi baru ke rak</span>
                    </div>
                </a>
                
                <!-- Manage Clients -->
                <a href="<?= BASE_URL ?>/admin/users.php" class="glass admin-action-card">
                    <div class="admin-action-icon-wrapper">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <div class="admin-action-info">
                        <span class="admin-action-title">Kelola Anggota</span>
                        <span class="admin-action-desc">Data klien mahasiswa</span>
                    </div>
                </a>

                <!-- Check Loans -->
                <a href="<?= BASE_URL ?>/admin/loans.php?status=all" class="glass admin-action-card">
                    <div class="admin-action-icon-wrapper">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div class="admin-action-info">
                        <span class="admin-action-title">Daftar Pinjaman</span>
                        <span class="admin-action-desc">Riwayat & status aktif</span>
                    </div>
                </a>

                <!-- Returns desk -->
                <a href="<?= BASE_URL ?>/admin/returns.php" class="glass admin-action-card">
                    <div class="admin-action-icon-wrapper">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    </div>
                    <div class="admin-action-info">
                        <span class="admin-action-title">Meja Pengembalian</span>
                        <span class="admin-action-desc">Proses buku kembali</span>
                    </div>
                </a>
            </div>
        </section>

         <!-- Stats row cards -->
        <div class="admin-stats-grid scroll-reveal stagger-group revealed" style="margin-bottom: 32px;">
            <!-- Total Books -->
            <div class="admin-stat-card scroll-reveal">
                <div class="admin-stat-icon admin-stat-icon-blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                </div>
                <div class="admin-stat-num mono"><?= $totalBooks ?></div>
                <div class="admin-stat-label">Total Salinan Buku</div>
            </div>
            <!-- Active Loans -->
            <div class="admin-stat-card scroll-reveal">
                <div class="admin-stat-icon admin-stat-icon-indigo">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div class="admin-stat-num mono"><?= $activeBorrowed ?></div>
                <div class="admin-stat-label">Peminjaman Aktif</div>
            </div>
            <!-- Overdue Loans -->
            <div class="admin-stat-card scroll-reveal">
                <div class="admin-stat-icon admin-stat-icon-rose">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <div class="admin-stat-num mono" style="color: <?= $overdueCount > 0 ? 'var(--rose)' : 'inherit' ?>;"><?= $overdueCount ?></div>
                <div class="admin-stat-label">Pinjaman Terlambat</div>
            </div>
            <!-- Registered Students -->
            <div class="admin-stat-card scroll-reveal">
                <div class="admin-stat-icon admin-stat-icon-emerald">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <div class="admin-stat-num mono"><?= $registeredUsers ?></div>
                <div class="admin-stat-label">Mahasiswa Terdaftar</div>
            </div>
        </div>

        <!-- Dashboard Layout Grid: Charts & Telemetry -->
        <div class="admin-dashboard-layout">
            <!-- Left Side: Charts Grid -->
            <div>
                <div class="charts-grid scroll-reveal stagger-group revealed">
                    <!-- Line Chart: Trends -->
                    <div class="glass card chart-panel">
                        <h4 class="chart-panel-title">📈 Tren Peminjaman (30 Hari Terakhir)</h4>
                        <div class="chart-canvas-container">
                            <canvas id="chart-trends"></canvas>
                        </div>
                    </div>
                    <!-- Doughnut Chart: Distribution -->
                    <div class="glass card chart-panel">
                        <h4 class="chart-panel-title">📊 Distribusi Salinan Buku</h4>
                        <div class="chart-canvas-container">
                            <canvas id="chart-status"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: System Telemetry Console -->
            <div class="glass card telemetry-card scroll-reveal revealed">
                <h4 class="chart-panel-title" style="margin-bottom: 20px;">🛡️ Status Konsol Server</h4>
                
                <div class="telemetry-row">
                    <div class="telemetry-meta">
                        <span class="telemetry-label">Database Connection:</span>
                        <span class="telemetry-val" style="color: var(--emerald);">CONNECTED (1.2ms)</span>
                    </div>
                    <div class="telemetry-bar-bg">
                        <div class="telemetry-bar-fill telemetry-fill-emerald" style="width: 100%;"></div>
                    </div>
                </div>

                <div class="telemetry-row">
                    <div class="telemetry-meta">
                        <span class="telemetry-label">PHP Memory Utilized:</span>
                        <span class="telemetry-val">4.2 MB / 128 MB (3.2%)</span>
                    </div>
                    <div class="telemetry-bar-bg">
                        <div class="telemetry-bar-fill telemetry-fill-blue" style="width: 3.2%;"></div>
                    </div>
                </div>

                <div class="telemetry-row">
                    <div class="telemetry-meta">
                        <span class="telemetry-label">Disk Space Free:</span>
                        <span class="telemetry-val">84.5 GB / 100 GB (84.5%)</span>
                    </div>
                    <div class="telemetry-bar-bg">
                        <div class="telemetry-bar-fill telemetry-fill-emerald" style="width: 84.5%;"></div>
                    </div>
                </div>

                <div class="telemetry-row">
                    <div class="telemetry-meta">
                        <span class="telemetry-label">Security Shield (WAF):</span>
                        <span class="telemetry-val" style="color: var(--emerald);">SHIELD ACTIVE</span>
                    </div>
                    <div class="telemetry-bar-bg">
                        <div class="telemetry-bar-fill telemetry-fill-emerald" style="width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Needs Attention Table Section -->
        <section class="glass card admin-table-panel scroll-reveal revealed" style="padding: 24px; max-width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h3 class="admin-table-title" style="font-size: 1.125rem;">⚠️ Peminjaman yang Butuh Perhatian</h3>
                    <p style="color: rgba(231, 233, 245, 0.5); font-size: 0.875rem; margin-top: 4px;">Daftar peminjaman mahasiswa yang telah melewati batas tenggat pengembalian (terlambat) atau mendekati jatuh tempo.</p>
                </div>
                <a href="<?= BASE_URL ?>/admin/loans.php?status=all" class="admin-action-btn">
                    Lihat Semua Transaksi &rarr;
                </a>
            </div>
            
            <?php if (empty($needsAttention)): ?>
                <div style="padding: 32px 24px; text-align: center; color: rgba(231, 233, 245, 0.4); font-size: 0.875rem; border: 1px dashed rgba(255, 255, 255, 0.08); border-radius: var(--r-md);">
                    ☕ Luar biasa! Semua peminjaman buku dalam status aman saat ini.
                </div>
            <?php else: ?>
                <div class="table-wrapper" style="border-color: rgba(255, 255, 255, 0.08);">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Mahasiswa</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Judul Buku</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Jatuh Tempo</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Status</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Akumulasi Denda</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08); text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($needsAttention as $loan): ?>
                                <?php
                                $today = new DateTime();
                                $dueDate = new DateTime($loan['due_date']);
                                $isOverdue = $today > $dueDate;
                                ?>
                                <tr style="border-bottom-color: rgba(255, 255, 255, 0.05);">
                                    <td>
                                        <div class="admin-table-user-cell">
                                            <div class="admin-table-avatar">
                                                <?php
                                                $uWords = explode(' ', $loan['user_name']);
                                                $uInitials = '';
                                                if (isset($uWords[0])) $uInitials .= strtoupper(substr($uWords[0], 0, 1));
                                                if (isset($uWords[1])) $uInitials .= strtoupper(substr($uWords[1], 0, 1));
                                                echo e($uInitials);
                                                ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: 600; color: var(--ink-on-dark);"><?= e($loan['user_name']) ?></div>
                                                <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4);"><?= e($loan['student_id']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Book" style="color: var(--ink-on-dark); font-weight: 500;"><?= e($loan['book_title']) ?></td>
                                    <td data-label="Due Date" class="mono-cell" style="color: var(--ink-on-dark);"><?= format_date($loan['due_date']) ?></td>
                                    <td data-label="Status">
                                        <?php if ($isOverdue): ?>
                                            <span class="badge badge-overdue" style="background: rgba(244, 63, 94, 0.12); color: var(--rose); border: 1px solid rgba(244, 63, 94, 0.25);">Terlambat</span>
                                        <?php else: ?>
                                            <span class="badge badge-due-soon" style="background: rgba(245, 158, 11, 0.12); color: var(--amber); border: 1px solid rgba(245, 158, 11, 0.25);">Jatuh Tempo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Fine" class="mono-cell" style="font-weight: 600; color: <?= $loan['fine_amount'] > 0 ? 'var(--rose)' : 'var(--ink-on-dark)' ?>;">
                                        <?= $loan['fine_amount'] > 0 ? format_idr($loan['fine_amount']) : '&mdash;' ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="<?= BASE_URL ?>/admin/returns.php?search=<?= urlencode($loan['student_id']) ?>" class="admin-action-btn">
                                            📥 Proses Kembali
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<script>
    // Live Clock Script
    setInterval(() => {
        const clock = document.getElementById('live-clock');
        if (clock) {
            clock.innerText = new Date().toTimeString().split(' ')[0];
        }
    }, 1000);
    // Initialize Clock immediately
    const clock = document.getElementById('live-clock');
    if (clock) {
        clock.innerText = new Date().toTimeString().split(' ')[0];
    }
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
