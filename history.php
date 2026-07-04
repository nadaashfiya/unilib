<?php
// UniLib User Borrowing History

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// Guard: Student access only
require_login();

$userId = (int)$_SESSION['user_id'];

// Recalculate fines on load
update_and_calculate_fines($userId, $pdo);

$pageTitle = "Riwayat Peminjaman Buku";
$extraCss = ["pages/dashboard.css"];

// Filters & Pagination
$filterStatus = $_GET['status'] ?? 'all';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    // 1. Build Query conditions
    $conditions = ["l.user_id = :user_id"];
    $queryParams = ['user_id' => $userId];

    if (in_array($filterStatus, ['borrowed', 'returned', 'overdue'])) {
        $conditions[] = "l.status = :status";
        $queryParams['status'] = $filterStatus;
    }

    $whereClause = 'WHERE ' . implode(' AND ', $conditions);

    // Count matches
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM loans l $whereClause");
    $countStmt->execute($queryParams);
    $totalLoans = $countStmt->fetch()['count'];
    $totalPages = ceil($totalLoans / $limit);

    // Fetch paginated loan records
    $stmt = $pdo->prepare("
        SELECT l.*, b.title, b.author, b.cover_image, b.call_number 
        FROM loans l 
        JOIN books b ON l.book_id = b.id 
        $whereClause 
        ORDER BY l.borrowed_at DESC 
        LIMIT :limit OFFSET :offset
    ");
    
    // Bind parameters
    foreach ($queryParams as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $loans = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Failed to load user borrowing logs: " . $e->getMessage());
    $loans = [];
    $totalLoans = 0;
    $totalPages = 1;
}

// Helper to retain parameters in page buttons
function build_history_url($overrides) {
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        $params[$key] = $value;
    }
    return 'history.php?' . http_build_query($params);
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="user-shell">
    <!-- User Navigation Sidebar -->
    <?php include __DIR__ . '/includes/sidebar_user.php'; ?>

    <!-- User Content Area -->
    <main class="user-content">
        <!-- Header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">ARSIP PEMINJAMAN</span>
            <h2 style="margin-top: 8px;">Riwayat Peminjaman</h2>
            <p style="margin-top: 4px;">Catatan riwayat peminjaman buku Anda, batas waktu kembali, dan status pembayaran denda.</p>
        </header>

        <!-- Table Filters Options -->
        <div class="glass" style="display: flex; gap: 10px; padding: 12px 16px; margin-bottom: 24px; overflow-x: auto; scrollbar-width: none;">
            <a href="<?= build_history_url(['status' => 'all', 'page' => 1]) ?>" class="category-chip <?= $filterStatus === 'all' ? 'active' : '' ?>">Semua Status</a>
            <a href="<?= build_history_url(['status' => 'borrowed', 'page' => 1]) ?>" class="category-chip <?= $filterStatus === 'borrowed' ? 'active' : '' ?>">Sedang Dipinjam</a>
            <a href="<?= build_history_url(['status' => 'overdue', 'page' => 1]) ?>" class="category-chip <?= $filterStatus === 'overdue' ? 'active' : '' ?>">Terlambat</a>
            <a href="<?= build_history_url(['status' => 'returned', 'page' => 1]) ?>" class="category-chip <?= $filterStatus === 'returned' ? 'active' : '' ?>">Telah Dikembalikan</a>
        </div>

        <!-- Loans Logs Table -->
        <div class="scroll-reveal revealed">
            <?php if (empty($loans)): ?>
                <div class="glass" style="padding: 48px; text-align: center;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--ink-500); opacity: 0.5; margin-bottom: 16px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <h4>Tidak ada transaksi ditemukan</h4>
                    <p style="margin-bottom: 0; font-size: 0.875rem; margin-top: 4px;">Belum ada catatan peminjaman yang cocok dengan filter status saat ini.</p>
                </div>
            <?php else: ?>
                <!-- Table with responsive class fallback cards for mobile screens -->
                <div class="table-wrapper glass">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Nomor Panggil</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <!-- Cover / Title -->
                                    <td class="book-title-cell" style="font-weight: 600;">
                                        <div style="display: flex; align-items: center; gap: 16px;">
                                            <?php if (!empty($loan['cover_image']) && file_exists(UPLOAD_DIR . $loan['cover_image'])): ?>
                                                <img class="table-cover" src="<?= UPLOAD_URL . e($loan['cover_image']) ?>" alt="Cover">
                                            <?php else: ?>
                                                <div class="table-cover" style="background: var(--aurora-gradient); display: flex; align-items: center; justify-content: center; color: white; font-size: 11px; font-weight: bold; width: 36px; height: 52px; border-radius: var(--r-sm);">
                                                    BK
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div><?= e($loan['title']) ?></div>
                                                <span style="font-size: 0.75rem; font-weight: normal; color: var(--ink-500);"><?= e($loan['author']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Call No -->
                                    <td data-label="Call Number" class="mono-cell"><?= e($loan['call_number'] ?? '-') ?></td>
                                    
                                    <!-- Borrowed At -->
                                    <td data-label="Borrowed On" class="mono-cell"><?= format_date($loan['borrowed_at']) ?></td>
                                    
                                    <!-- Due Date -->
                                    <td data-label="Due Return" class="mono-cell"><?= format_date($loan['due_date']) ?></td>
                                    
                                    <!-- Returned At -->
                                    <td data-label="Returned On" class="mono-cell">
                                        <?= $loan['returned_at'] ? format_date($loan['returned_at']) : '<span style="color: var(--ink-500);">Belum Kembali</span>' ?>
                                    </td>
                                    
                                    <!-- Status -->
                                    <td data-label="Status">
                                        <?php if ($loan['status'] === 'returned'): ?>
                                            <span class="badge badge-returned">Kembali</span>
                                        <?php elseif ($loan['status'] === 'overdue'): ?>
                                            <span class="badge badge-overdue">Terlambat</span>
                                        <?php else: ?>
                                            <span class="badge badge-available">Dipinjam</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Fine -->
                                    <td data-label="Fines" class="mono-cell" style="font-weight: 500; color: <?= $loan['fine_amount'] > 0 ? 'var(--rose)' : 'inherit' ?>;">
                                        <?php if ($loan['fine_amount'] > 0): ?>
                                            <?= format_idr($loan['fine_amount']) ?>
                                            <?php if ($loan['fine_paid'] == 1): ?>
                                                <span style="font-size: 0.6875rem; display: block; color: var(--emerald); font-weight: 600; text-transform: uppercase;">Lunas</span>
                                            <?php else: ?>
                                                <span style="font-size: 0.6875rem; display: block; color: var(--rose); font-weight: 600; text-transform: uppercase;">Belum Lunas</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            &mdash;
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginated navigation controls -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination-container">
                        <a href="<?= $page > 1 ? build_history_url(['page' => $page - 1]) : '#' ?>" class="glass pagination-btn <?= $page === 1 ? 'disabled' : '' ?>">
                            &larr;
                        </a>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= build_history_url(['page' => $i]) ?>" class="glass pagination-btn <?= $page === $i ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <a href="<?= $page < $totalPages ? build_history_url(['page' => $page + 1]) : '#' ?>" class="glass pagination-btn <?= $page === $totalPages ? 'disabled' : '' ?>">
                            &rarr;
                        </a>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
