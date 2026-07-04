<?php
// UniLib Admin Manage Loans & Circulation Desk Page

$hideNavbar = true;
$isDarkTheme = true;
$pageTitle = "Meja Sirkulasi";
$extraCss = ["pages/admin.css", "pages/dashboard.css"];

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_guard.php';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filter params
$search = trim($_GET['search'] ?? '');
$filterStatus = $_GET['status'] ?? 'active'; // Default to active loans for desk

// Recalculate overdue fines dynamically for all active loans on load system-wide in real-time
update_all_loans_and_fines($pdo);

try {
    // 1. Build Query conditions
    $conditions = [];
    $queryParams = [];

    if ($search !== '') {
        $conditions[] = "(u.full_name LIKE :search OR u.student_id LIKE :search OR b.title LIKE :search)";
        $queryParams['search'] = '%' . $search . '%';
    }

    if ($filterStatus === 'active') {
        $conditions[] = "l.status IN ('borrowed', 'overdue')";
    } elseif (in_array($filterStatus, ['borrowed', 'returned', 'overdue'])) {
        $conditions[] = "l.status = :status";
        $queryParams['status'] = $filterStatus;
    }

    $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

    // Count matches
    $countStmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM loans l 
        JOIN users u ON l.user_id = u.id 
        JOIN books b ON l.book_id = b.id 
        $whereClause
    ");
    $countStmt->execute($queryParams);
    $totalLoans = $countStmt->fetch()['count'];
    $totalPages = ceil($totalLoans / $limit);

    // Fetch paginated loans
    $stmt = $pdo->prepare("
        SELECT l.*, b.title as book_title, b.cover_image, u.full_name as user_name, u.student_id 
        FROM loans l 
        JOIN users u ON l.user_id = u.id 
        JOIN books b ON l.book_id = b.id 
        $whereClause 
        ORDER BY 
          CASE WHEN l.status = 'overdue' THEN 1 WHEN l.status = 'borrowed' THEN 2 ELSE 3 END ASC, 
          l.due_date ASC 
        LIMIT :limit OFFSET :offset
    ");
    
    foreach ($queryParams as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $loans = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Admin manage loans loading failed: " . $e->getMessage());
    $loans = [];
    $totalLoans = 0;
    $totalPages = 1;
}

// Helper to retain filters in pagination links
function build_admin_loans_url($overrides) {
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        $params[$key] = $value;
    }
    if (!isset($overrides['page'])) {
        unset($params['page']);
    }
    return 'loans.php?' . http_build_query($params);
}

$csrfToken = generate_csrf_token();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-shell">
    <!-- Admin Sidebar Navigation -->
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

    <!-- Workspace Content -->
    <main class="admin-content">
        <!-- Header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">MEJA SIRKULASI</span>
            <h2 style="margin-top: 8px; color: var(--ink-on-dark);">Catatan Peminjaman Mahasiswa</h2>
            <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6);">Proses pengembalian buku, selesaikan pembayaran denda keterlambatan, dan pantau linimasa peminjaman aktif.</p>
        </header>

        <!-- Filters Form -->
        <form action="loans.php" method="GET" class="glass scroll-reveal revealed" style="display: flex; gap: 16px; padding: 16px; border-radius: var(--r-lg); margin-bottom: 24px; align-items: center; flex-wrap: wrap; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.08);">
            <!-- Search Text -->
            <div style="flex: 1; min-width: 240px; position: relative;">
                <input type="text" name="search" class="form-input" style="padding-left: 40px; background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="Cari berdasarkan nama mahasiswa, NIM, atau judul buku..." value="<?= e($search) ?>">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(231,233,245,0.4); pointer-events: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            <!-- Status Dropdown -->
            <div style="min-width: 180px;">
                <select name="status" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); cursor: pointer;" onchange="this.form.submit()">
                    <option value="active" <?= $filterStatus === 'active' ? 'selected' : '' ?> style="background: var(--bg-deep);">Peminjaman Aktif (Dipinjam/Terlambat)</option>
                    <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?> style="background: var(--bg-deep);">Semua Status</option>
                    <option value="borrowed" <?= $filterStatus === 'borrowed' ? 'selected' : '' ?> style="background: var(--bg-deep);">Sedang Dipinjam (Aktif)</option>
                    <option value="overdue" <?= $filterStatus === 'overdue' ? 'selected' : '' ?> style="background: var(--bg-deep);">Terlambat</option>
                    <option value="returned" <?= $filterStatus === 'returned' ? 'selected' : '' ?> style="background: var(--bg-deep);">Telah Dikembalikan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-secondary" style="padding: 0.65rem 1.5rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">Saring</button>
            
            <?php if ($search !== '' || $filterStatus !== 'active'): ?>
                <a href="loans.php" class="btn btn-ghost" style="color: var(--rose);">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Table list -->
        <div class="scroll-reveal revealed">
            <?php if (empty($loans)): ?>
                <div class="glass" style="padding: 48px; text-align: center; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: rgba(231, 233, 245, 0.3); margin-bottom: 16px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <h4 style="color: var(--ink-on-dark);">Log sirkulasi tidak ditemukan</h4>
                    <p style="color: rgba(231, 233, 245, 0.5); font-size: 0.875rem;">Sesuaikan filter pencarian atau parameter penyaringan Anda.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper glass" style="background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Mahasiswa</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Judul Buku</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Tanggal Pinjam</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Batas Kembali</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Tanggal Kembali</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Status</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Jumlah Denda</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08); text-align: right;">Aksi Meja Sirkulasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr style="border-bottom-color: rgba(255, 255, 255, 0.05);">
                                    <!-- Student -->
                                    <td class="book-title-cell" style="font-weight: 500;">
                                        <div>
                                            <div style="color: var(--ink-on-dark); font-weight: 600;"><?= e($loan['user_name']) ?></div>
                                            <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4);"><?= e($loan['student_id']) ?></span>
                                        </div>
                                    </td>
                                    
                                    <!-- Book Title -->
                                    <td data-label="Book Title" style="color: var(--ink-on-dark); font-weight: 500;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <?php if (!empty($loan['cover_image']) && file_exists(UPLOAD_DIR . $loan['cover_image'])): ?>
                                                <img class="table-cover" src="<?= UPLOAD_URL . e($loan['cover_image']) ?>" alt="Cover" style="width: 28px; height: 40px;">
                                            <?php endif; ?>
                                            <span><?= e($loan['book_title']) ?></span>
                                        </div>
                                    </td>
                                    
                                    <!-- Borrowed At -->
                                    <td data-label="Borrowed On" class="mono-cell" style="color: var(--ink-on-dark);"><?= format_date($loan['borrowed_at']) ?></td>
                                    
                                    <!-- Due Date -->
                                    <td data-label="Due Return" class="mono-cell" style="color: var(--ink-on-dark);"><?= format_date($loan['due_date']) ?></td>
                                    
                                    <!-- Returned At -->
                                    <td data-label="Returned On" class="mono-cell">
                                        <?= $loan['returned_at'] ? format_date($loan['returned_at']) : '<span style="color: rgba(231,233,245,0.3);">&mdash;</span>' ?>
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
                                    <td data-label="Accrued Fine" class="mono-cell" style="color: <?= $loan['fine_amount'] > 0 ? 'var(--rose)' : 'var(--ink-on-dark)' ?>; font-weight: 500;">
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
                                    
                                    <!-- Desk Operation Action -->
                                    <td data-label="Actions" style="text-align: right;">
                                        <?php if ($loan['status'] !== 'returned'): ?>
                                            <form action="../actions/admin/return_book.php" method="POST" style="margin: 0; display: inline-flex; gap: 8px; justify-content: flex-end; width: 100%;">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                                <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                                                
                                                <?php if ($loan['fine_amount'] > 0 && $loan['fine_paid'] == 0): ?>
                                                    <!-- Settle fine options -->
                                                    <button type="submit" name="settle_fine" value="0" class="btn btn-ghost" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; color: var(--rose);" onclick="return confirm('Konfirmasi pengembalian tanpa pembayaran denda? Denda yang belum dibayar akan tetap ditagihkan pada data mahasiswa.');">
                                                        Kembalikan Saja
                                                    </button>
                                                    <button type="submit" name="settle_fine" value="1" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; background: var(--emerald); border-color: var(--emerald);" onclick="return confirm('Konfirmasi pengembalian dan pelunasan denda?');">
                                                        Kembali & Lunasi Denda
                                                    </button>
                                                <?php else: ?>
                                                    <!-- Standard return -->
                                                    <button type="submit" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem;" onclick="return confirm('Tandai buku ini telah dikembalikan ke rak?');">
                                                        Tandai Kembali
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: rgba(231,233,245,0.3); font-size: 0.8125rem;">Sirkulasi selesai</span>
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
                        <a href="<?= $page > 1 ? build_admin_loans_url(['page' => $page - 1]) : '#' ?>" class="glass pagination-btn <?= $page === 1 ? 'disabled' : '' ?>">
                            &larr;
                        </a>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= build_admin_loans_url(['page' => $i]) ?>" class="glass pagination-btn <?= $page === $i ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <a href="<?= $page < $totalPages ? build_admin_loans_url(['page' => $page + 1]) : '#' ?>" class="glass pagination-btn <?= $page === $totalPages ? 'disabled' : '' ?>">
                            &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
