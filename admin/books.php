<?php
// UniLib Admin Manage Books Page

$hideNavbar = true;
$isDarkTheme = true;
$pageTitle = "Kelola Buku";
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
$categoryFilter = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;

try {
    // 1. Fetch categories
    $categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $categoriesStmt->fetchAll();

    // 2. Build Query
    $conditions = [];
    $queryParams = [];

    if ($search !== '') {
        $conditions[] = "(b.title LIKE :search OR b.author LIKE :search OR b.isbn LIKE :search)";
        $queryParams['search'] = '%' . $search . '%';
    }

    if ($categoryFilter !== null) {
        $conditions[] = "b.category_id = :category";
        $queryParams['category'] = $categoryFilter;
    }

    $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

    // Count matches
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM books b $whereClause");
    $countStmt->execute($queryParams);
    $totalBooks = $countStmt->fetch()['count'];
    $totalPages = ceil($totalBooks / $limit);

    // Fetch paginated books list
    $stmt = $pdo->prepare("
        SELECT b.*, c.name as category_name 
        FROM books b 
        LEFT JOIN categories c ON b.category_id = c.id 
        $whereClause 
        ORDER BY b.title ASC 
        LIMIT :limit OFFSET :offset
    ");
    
    foreach ($queryParams as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $books = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Admin manage books loading failed: " . $e->getMessage());
    $categories = [];
    $books = [];
    $totalBooks = 0;
    $totalPages = 1;
}

// Helper to retain filters in pagination links
function build_admin_books_url($overrides) {
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        if ($value === null) {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
    }
    if (!isset($overrides['page'])) {
        unset($params['page']);
    }
    return 'books.php?' . http_build_query($params);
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
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">KONTROL KATALOG</span>
                    <h2 style="margin-top: 8px; color: var(--ink-on-dark);">Kelola Buku</h2>
                    <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6);">Terbitkan buku baru, sesuaikan jumlah stok di rak, atau sunting data indeks metadata katalog.</p>
                </div>
                <a href="book-create.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Buku Baru
                </a>
            </div>
        </header>

        <!-- Search / Filter Sticky Form -->
        <form action="books.php" method="GET" class="glass scroll-reveal revealed" style="display: flex; gap: 16px; padding: 16px; border-radius: var(--r-lg); margin-bottom: 24px; align-items: center; flex-wrap: wrap; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.08);">
            <!-- Search Text -->
            <div style="flex: 1; min-width: 240px; position: relative;">
                <input type="text" name="search" class="form-input" style="padding-left: 40px; background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="Cari judul, penulis, atau ISBN..." value="<?= e($search) ?>">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(231,233,245,0.4); pointer-events: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            <!-- Category Select -->
            <div style="min-width: 180px;">
                <select name="category" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); cursor: pointer;" onchange="this.form.submit()">
                    <option value="" style="background: var(--bg-deep);">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoryFilter === $cat['id'] ? 'selected' : '' ?> style="background: var(--bg-deep);">
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-secondary" style="padding: 0.65rem 1.5rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">Saring</button>
            
            <?php if ($search !== '' || $categoryFilter !== null): ?>
                <a href="books.php" class="btn btn-ghost" style="color: var(--rose);">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Books Table list -->
        <div class="scroll-reveal revealed">
            <?php if (empty($books)): ?>
                <div class="glass" style="padding: 48px; text-align: center; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: rgba(231,233,245,0.3); margin-bottom: 16px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <h4 style="color: var(--ink-on-dark);">Buku tidak ditemukan</h4>
                    <p style="color: rgba(231, 233, 245, 0.5); font-size: 0.875rem;">Sesuaikan filter pencarian atau tambahkan buku baru ke dalam katalog.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper glass" style="background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Informasi Buku</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Nomor Panggil</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Kategori</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">ISBN</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Stok (Tersedia / Total)</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08); text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                                <tr style="border-bottom-color: rgba(255, 255, 255, 0.05);">
                                    <!-- Book Info (Cover + Title/Author) -->
                                    <td class="book-title-cell" style="font-weight: 500;">
                                        <div style="display: flex; align-items: center; gap: 16px;">
                                            <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])): ?>
                                                <img class="table-cover" src="<?= UPLOAD_URL . e($book['cover_image']) ?>" alt="Cover">
                                            <?php else: ?>
                                                <div class="table-cover" style="background: var(--aurora-gradient); display: flex; align-items: center; justify-content: center; color: white; font-size: 11px; font-weight: bold; width: 36px; height: 52px; border-radius: var(--r-sm);">
                                                    BK
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="color: var(--ink-on-dark); font-weight: 600;"><?= e($book['title']) ?></div>
                                                <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4);"><?= e($book['author']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Call No -->
                                    <td data-label="Call Number" class="mono-cell" style="color: var(--ink-on-dark);"><?= e($book['call_number'] ?? '-') ?></td>
                                    
                                    <!-- Category -->
                                    <td data-label="Category" style="color: var(--ink-on-dark);"><?= e($book['category_name'] ?? 'Umum') ?></td>
                                    
                                    <!-- ISBN -->
                                    <td data-label="ISBN" class="mono-cell" style="color: var(--ink-on-dark);"><?= e($book['isbn'] ?? '-') ?></td>
                                    
                                    <!-- Stock -->
                                    <td data-label="Stock" class="mono-cell" style="color: var(--ink-on-dark);">
                                        <strong style="color: <?= $book['available_copies'] > 0 ? 'var(--emerald)' : 'var(--rose)' ?>;">
                                            <?= (int)$book['available_copies'] ?>
                                        </strong>
                                        <span style="color: rgba(231,233,245,0.3);">/</span>
                                        <?= (int)$book['total_copies'] ?>
                                    </td>
                                    
                                    <!-- Action Buttons -->
                                    <td data-label="Actions" style="text-align: right;">
                                        <div style="display: inline-flex; gap: 8px; justify-content: flex-end; align-items: center; width: 100%;">
                                            <a href="book-edit.php?id=<?= $book['id'] ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">
                                                Sunting
                                            </a>
                                            
                                            <!-- Delete Form -->
                                            <form action="../actions/admin/delete_book.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku \'<?= e(addslashes($book['title'])) ?>\'? Tindakan ini akan menghapus data dan berkas sampul secara permanen.');" style="margin: 0; display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                                <button type="submit" class="btn btn-ghost" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; color: var(--rose);">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginated navigation controls -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination-container">
                        <a href="<?= $page > 1 ? build_admin_books_url(['page' => $page - 1]) : '#' ?>" class="glass pagination-btn <?= $page === 1 ? 'disabled' : '' ?>">
                            &larr;
                        </a>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= build_admin_books_url(['page' => $i]) ?>" class="glass pagination-btn <?= $page === $i ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <a href="<?= $page < $totalPages ? build_admin_books_url(['page' => $page + 1]) : '#' ?>" class="glass pagination-btn <?= $page === $totalPages ? 'disabled' : '' ?>">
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
