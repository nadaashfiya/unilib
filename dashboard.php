<?php
// UniLib User Dashboard

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// Guard: Student access only
require_login();

$userId = (int)$_SESSION['user_id'];

// 1. Recalculate dynamic fines on load system-wide in real-time
update_all_loans_and_fines($pdo);

$pageTitle = "Dasbor Saya";
$extraCss = ["pages/dashboard.css"];
$extraJs = ["due-ring.js"];

try {
    // 2. Fetch stats
    // A. Currently Borrowed Count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM loans WHERE user_id = ? AND status IN ('borrowed', 'overdue')");
    $stmt->execute([$userId]);
    $borrowedCount = $stmt->fetch()['count'];

    // B. Due Soon Count (active loans due in <= 3 days, but not yet overdue)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count FROM loans 
        WHERE user_id = ? 
          AND status = 'borrowed' 
          AND due_date <= DATE_ADD(CURRENT_DATE(), INTERVAL 3 DAY) 
          AND due_date >= CURRENT_DATE()
    ");
    $stmt->execute([$userId]);
    $dueSoonCount = $stmt->fetch()['count'];

    // C. Overdue Count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM loans WHERE user_id = ? AND status = 'overdue'");
    $stmt->execute([$userId]);
    $overdueCount = $stmt->fetch()['count'];

    // D. Unpaid Fines Sum
    $stmt = $pdo->prepare("SELECT SUM(fine_amount) as total FROM loans WHERE user_id = ? AND fine_paid = 0");
    $stmt->execute([$userId]);
    $unpaidFines = $stmt->fetch()['total'] ?? 0.00;

    // 3. Fetch active loans for listing
    $stmt = $pdo->prepare("
        SELECT l.*, b.title, b.author, b.cover_image, b.call_number 
        FROM loans l 
        JOIN books b ON l.book_id = b.id 
        WHERE l.user_id = ? 
          AND l.status IN ('borrowed', 'overdue') 
        ORDER BY l.due_date ASC
    ");
    $stmt->execute([$userId]);
    $activeLoans = $stmt->fetchAll();

    // E. Fetch student detail metadata for Personalized Access Card
    $stmt = $pdo->prepare("SELECT student_id, status, avatar_url FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $userDetail = $stmt->fetch();
    $studentId = $userDetail ? $userDetail['student_id'] : '';
    $studentStatus = $userDetail ? strtoupper($userDetail['status']) : 'ACTIVE';
    $avatarUrl = $userDetail ? $userDetail['avatar_url'] : '';

} catch (PDOException $e) {
    error_log("Dashboard details loading failure: " . $e->getMessage());
    $borrowedCount = 0;
    $dueSoonCount = 0;
    $overdueCount = 0;
    $unpaidFines = 0.00;
    $activeLoans = [];
    $studentId = '';
    $studentStatus = 'ACTIVE';
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="user-shell">
    <!-- User Navigation Sidebar -->
    <?php include __DIR__ . '/includes/sidebar_user.php'; ?>

    <!-- User Content Area -->
    <main class="user-content">
        <!-- Dashboard Welcome header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">DASBOR MAHASISWA</span>
            <h2 style="margin-top: 8px;">Selamat datang kembali, <?= e($_SESSION['user_name']) ?></h2>
            <p style="margin-top: 4px;">Pantau buku pinjaman, batas waktu pengembalian, dan tenggat waktu Due Ring secara real-time.</p>
        </header>

        <!-- Warning Ribbon alert panel -->
        <?php if ($dueSoonCount > 0 || $overdueCount > 0): ?>
            <div class="glass warning-ribbon scroll-reveal revealed">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <div>
                    <strong>Tindakan Diperlukan:</strong> Anda memiliki 
                    <?php if ($overdueCount > 0): ?>
                        <strong class="mono" style="color: var(--rose);"><?= $overdueCount ?> buku terlambat</strong> mengembalikan dan dikenai denda harian
                    <?php endif; ?>
                    <?php if ($overdueCount > 0 && $dueSoonCount > 0) echo ' dan '; ?>
                    <?php if ($dueSoonCount > 0): ?>
                        <strong><?= $dueSoonCount ?> buku jatuh tempo segera</strong> (dalam 3 hari)
                    <?php endif; ?>. Silakan segera kembalikan ke meja petugas.
                </div>
            </div>
        <?php endif; ?>

        <!-- Stat Row Cards -->
        <div class="stats-grid scroll-reveal stagger-group revealed" style="margin-bottom: 40px;">
            <!-- Active Loans Card -->
            <div class="glass stat-card scroll-reveal">
                <div class="stat-number mono"><?= $borrowedCount ?></div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-desc">Peminjaman aktif saat ini</div>
            </div>
            <!-- Due Soon Card -->
            <div class="glass stat-card scroll-reveal">
                <div class="stat-number mono" style="color: <?= ($dueSoonCount > 0 || $overdueCount > 0) ? 'var(--amber)' : 'var(--emerald)' ?>;">
                    <?= ($dueSoonCount + $overdueCount) ?>
                </div>
                <div class="stat-label">Tenggat Waktu / Terlambat</div>
                <div class="stat-desc">Batas waktu yang butuh perhatian</div>
            </div>
            <!-- Accrued Fines Card -->
            <div class="glass stat-card scroll-reveal">
                <div class="stat-number mono" style="color: <?= $unpaidFines > 0 ? 'var(--rose)' : 'var(--ink-900)' ?>;">
                    <?= format_idr($unpaidFines) ?>
                </div>
                <div class="stat-label">Denda Belum Dibayar</div>
                <div class="stat-desc">Lunasi di meja petugas perpustakaan</div>
            </div>
        </div>

        <!-- Two Column Dashboard Layout (Loans list vs Digital Access Card) -->
        <div class="dashboard-columns">
            
            <!-- Left Column: Loans list -->
            <section class="scroll-reveal revealed" style="padding: 0; max-width: 100%; margin: 0; min-width: 0;">
                <h3>Buku yang Sedang Dipinjam</h3>
                
                <?php if (empty($activeLoans)): ?>
                    <div class="glass" style="padding: 48px; text-align: center; margin-top: 24px;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--ink-500); opacity: 0.5; margin-bottom: 16px;">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <h4>Tidak ada pinjaman aktif</h4>
                        <p style="margin-bottom: 20px; font-size: 0.875rem;">Rak bacaan Anda kosong. Silakan cari buku pilihan Anda selanjutnya di katalog.</p>
                        <a href="catalog.php" class="btn btn-primary">Jelajahi Katalog Buku &rarr;</a>
                    </div>
                <?php else: ?>
                    <div class="borrowed-list">
                        <?php foreach ($activeLoans as $loan): ?>
                            <?php
                            // Calculations for Due Ring parameters
                            $borrowedDate = new DateTime($loan['borrowed_at']);
                            $dueDate = new DateTime($loan['due_date']);
                            $today = new DateTime();
                            
                            // Total loan period scheduled
                            $loanPeriod = $dueDate->diff($borrowedDate)->days;
                            if ($loanPeriod <= 0) $loanPeriod = 14; // safeguard fallback
                            
                            // Elapsed days
                            $elapsedSecs = time() - $borrowedDate->getTimestamp();
                            $daysElapsed = round($elapsedSecs / 86400, 2);
                            if ($daysElapsed < 0) $daysElapsed = 0;
                            
                            // Remaining days display
                            $remaining = $dueDate->diff($today);
                            $daysRemaining = $remaining->days;
                            $isOverdue = $today > $dueDate;
                            
                            if ($isOverdue) {
                                $daysRemaining = -$daysRemaining;
                            }
                            
                            // Determine categories initials for fallback inside Due Ring
                            $words = explode(' ', $loan['title']);
                            $initials = '';
                            if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                            if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                            ?>
                            
                            <div class="glass borrowed-card">
                                <!-- Signature Due Ring wrapped thumbnail cover -->
                                <div class="due-ring-wrapper" data-days-elapsed="<?= $daysElapsed ?>" data-max-days="<?= $loanPeriod ?>" data-size="96" data-stroke="6">
                                    <div class="due-ring-content">
                                        <?php if (!empty($loan['cover_image']) && file_exists(UPLOAD_DIR . $loan['cover_image'])): ?>
                                            <img class="due-ring-thumbnail" src="<?= UPLOAD_URL . e($loan['cover_image']) ?>" alt="<?= e($loan['title']) ?> Mini Cover">
                                        <?php else: ?>
                                            <span class="mono" style="font-size: 1.125rem; font-weight: 700; color: <?= $isOverdue ? 'var(--rose)' : 'var(--blue)' ?>;"><?= e($initials) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Book Description details -->
                                <div class="borrowed-info">
                                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 8px;">
                                        <div>
                                            <h4 class="borrowed-title"><?= e($loan['title']) ?></h4>
                                            <div class="borrowed-author">karya <?= e($loan['author']) ?></div>
                                        </div>
                                        
                                        <!-- Badges -->
                                        <div>
                                            <?php if ($isOverdue): ?>
                                                <span class="badge badge-overdue">Terlambat</span>
                                            <?php elseif ($daysRemaining <= 3): ?>
                                                <span class="badge badge-due-soon">Jatuh Tempo</span>
                                            <?php else: ?>
                                                <span class="badge badge-available">Dipinjam</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="borrowed-dates">
                                        <div>
                                            <span style="font-size: 11px; text-transform: uppercase; color: var(--ink-500); letter-spacing: 0.05em; font-weight: 600;">Tanggal Pinjam</span>
                                            <span><?= format_date($loan['borrowed_at']) ?></span>
                                        </div>
                                        <div>
                                            <span style="font-size: 11px; text-transform: uppercase; color: var(--ink-500); letter-spacing: 0.05em; font-weight: 600;">Batas Pengembalian</span>
                                            <span style="color: <?= $isOverdue ? 'var(--rose)' : 'var(--blue)' ?>;"><?= format_date($loan['due_date']) ?></span>
                                        </div>
                                        <div>
                                            <span style="font-size: 11px; text-transform: uppercase; color: var(--ink-500); letter-spacing: 0.05em; font-weight: 600;">Sisa Waktu</span>
                                            <span style="color: <?= $isOverdue ? 'var(--rose)' : ($daysRemaining <= 3 ? 'var(--amber)' : 'var(--emerald)') ?>;">
                                                <?php if ($isOverdue): ?>
                                                    Terlambat <?= abs($daysRemaining) ?> hari
                                                <?php else: ?>
                                                    <?= $daysRemaining ?> hari lagi
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <?php if ($loan['fine_amount'] > 0): ?>
                                            <div>
                                                <span style="font-size: 11px; text-transform: uppercase; color: var(--rose); letter-spacing: 0.05em; font-weight: 600;">Akumulasi Denda</span>
                                                <span style="color: var(--rose); font-weight: bold;"><?= format_idr($loan['fine_amount']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Right Column: Personalized Access Card -->
            <aside class="scroll-reveal revealed dashboard-aside">
                <h3 style="margin-bottom: 24px;">Kartu Akses Saya</h3>
                
                <div class="glass digital-pass-card" style="margin: 0; width: 100%; max-width: 360px;">
                    <!-- Subtle diagonal shine reflection overlay -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 100%; background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 60%); pointer-events: none; z-index: 1;"></div>
                    
                    <!-- Header of card -->
                    <div class="digital-pass-header" style="z-index: 2; position: relative;">
                        <div>
                            <h5 class="digital-pass-title">SMART LIBRARY PASS</h5>
                            <span class="digital-pass-subtitle">Asrama KH Sahlan Rosjidi</span>
                        </div>
                        <img src="<?= BASE_URL ?>/assets/images/unimus_logo.png" alt="UNIMUS" style="height: 28px; width: 28px; object-fit: contain;">
                    </div>

                    <!-- Gold Contact Chip & Hologram Seal Row -->
                    <div class="smart-card-security-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; z-index: 2; position: relative; padding: 0 4px;">
                        <div class="smart-card-chip">
                            <div class="chip-line" style="top: 0; left: 33%;"></div>
                            <div class="chip-line" style="top: 0; left: 66%;"></div>
                            <div class="chip-line" style="top: 50%; left: 0; width: 100%; height: 1px;"></div>
                            <div class="chip-line" style="bottom: 0; left: 33%;"></div>
                            <div class="chip-line" style="bottom: 0; left: 66%;"></div>
                        </div>
                        <div class="hologram-badge">
                            <div class="holo-inner"></div>
                        </div>
                    </div>

                    <!-- Body of card: Avatar & Info -->
                    <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 20px; z-index: 2; position: relative;">
                        <!-- Initials-based or image-based Profile Avatar -->
                        <div class="digital-pass-avatar" style="overflow: hidden; flex-shrink: 0; width: 68px; height: 68px; border-radius: var(--r-md); border: 2px solid #FFFFFF; box-shadow: var(--shadow-sm), 0 0 14px rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($avatarUrl) && file_exists(__DIR__ . '/assets/uploads/avatars/' . $avatarUrl)): ?>
                                <img src="<?= BASE_URL ?>/assets/uploads/avatars/<?= e($avatarUrl) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--grad); color: #FFFFFF; font-weight: bold; font-size: 1.25rem; font-family: 'Sora', sans-serif;">
                                    <?php
                                    $words = explode(' ', $_SESSION['user_name']);
                                    $initials = '';
                                    if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                                    if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                                    echo e($initials);
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Student Details -->
                        <div style="flex-grow: 1; min-width: 0; text-align: left;">
                            <div class="digital-pass-name" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 700; font-family: 'Sora', sans-serif; color: #FFFFFF; font-size: 1.05rem;"><?= e($_SESSION['user_name']) ?></div>
                            <div class="digital-pass-meta" style="color: rgba(255, 255, 255, 0.7) !important; font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; margin-top: 2px;">NIM: <?= e($studentId) ?></div>
                            <div class="digital-pass-meta" style="color: rgba(255, 255, 255, 0.7) !important; font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; margin-top: 1px; display: flex; justify-content: space-between;">
                                <span>STATUS: <?= ($studentStatus === 'ACTIVE' || $studentStatus === 'AKTIF') ? 'AKTIF' : $studentStatus ?></span>
                                <span style="font-size: 0.65rem; color: rgba(255,255,255,0.45) !important;">EXP: 07/28</span>
                            </div>
                        </div>
                    </div>

                    <!-- Barcode representation for scanner scanning -->
                    <div class="digital-pass-barcode-container" style="background: #FFFFFF !important; border: 1px solid var(--border-md); padding: 12px; border-radius: var(--r-md); width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px;">
                        <img src="https://barcode.tec-it.com/barcode.ashx?data=<?= urlencode($studentId) ?>&code=Code128" alt="NIM Barcode" style="height: 38px; max-width: 100%; object-fit: contain; filter: contrast(180%);">
                        <div class="digital-pass-barcode-label" style="font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: #1E293B; letter-spacing: 0.12em; font-weight: 700; margin-top: 2px;">
                            * <?= implode(' ', str_split($studentId)) ?> *
                        </div>
                    </div>
                </div>
            </aside>
            
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
