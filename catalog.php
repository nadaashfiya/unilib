<?php
// UniLib Book Catalog Page

$pageTitle = "Katalog Buku";
$extraCss = ["pages/catalog.css"];
$extraJs = ["search.js"];

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Pagination setup
$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filter params
$search = trim($_GET['search'] ?? '');
$categoryFilter = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
$onlyAvailable = isset($_GET['available']) && $_GET['available'] == '1';
$sort = $_GET['sort'] ?? 'title_asc';

try {
    // 1. Fetch categories for chips bar
    $categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $categoriesStmt->fetchAll();

    // 2. Build SQL query for books listing and total count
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

    if ($onlyAvailable) {
        $conditions[] = "b.available_copies > 0";
    }

    $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

    // Count total matches
    $countSql = "SELECT COUNT(*) as count FROM books b $whereClause";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($queryParams);
    $totalBooks = $countStmt->fetch()['count'];
    $totalPages = ceil($totalBooks / $limit);

    // Apply sorting
    $orderBy = "ORDER BY b.title ASC";
    switch ($sort) {
        case 'title_desc':
            $orderBy = "ORDER BY b.title DESC";
            break;
        case 'year_desc':
            $orderBy = "ORDER BY b.publish_year DESC";
            break;
        case 'year_asc':
            $orderBy = "ORDER BY b.publish_year ASC";
            break;
    }

    // Fetch paginated books
    $booksSql = "
        SELECT b.*, c.name as category_name 
        FROM books b 
        LEFT JOIN categories c ON b.category_id = c.id 
        $whereClause 
        $orderBy 
        LIMIT :limit OFFSET :offset
    ";
    
    $booksStmt = $pdo->prepare($booksSql);
    
    // Bind query params
    foreach ($queryParams as $key => $val) {
        $booksStmt->bindValue($key, $val);
    }
    $booksStmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $booksStmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $booksStmt->execute();
    
    $books = $booksStmt->fetchAll();

} catch (PDOException $e) {
    error_log("Catalog database query failed: " . $e->getMessage());
    $categories = [];
    $books = [];
    $totalBooks = 0;
    $totalPages = 1;
}

// Helper to build filter links while retaining parameters
function build_filter_url($overrides) {
    $params = $_GET;
    // Overwrite parameters
    foreach ($overrides as $key => $value) {
        if ($value === null) {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
    }
    // Always reset page when changing filters (unless specifically setting page)
    if (!isset($overrides['page'])) {
        unset($params['page']);
    }
    return 'catalog.php?' . http_build_query($params);
}
?>

<div class="catalog-container">
    <!-- Header -->
    <header class="catalog-header scroll-reveal revealed">
        <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">Katalog Perpustakaan</span>
        <h2 style="margin-top: 8px;">Jelajahi Koleksi Buku</h2>
        <p style="margin-top: 4px;">Cari berbagai koleksi pilihan berupa buku cetak, literatur akademis, panduan desain, dan catatan ilmiah kami.</p>
    </header>

    <!-- Category Chips Bar -->
    <div class="category-chips-bar scroll-reveal revealed">
        <a href="<?= build_filter_url(['category' => null]) ?>" class="category-chip <?= $categoryFilter === null ? 'active' : '' ?>">
            Semua Koleksi
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= build_filter_url(['category' => $cat['id']]) ?>" class="category-chip <?= $categoryFilter === $cat['id'] ? 'active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Sticky Filters Bar (form submits via GET to catalog.php) -->
    <form action="catalog.php" method="GET" class="glass filters-bar scroll-reveal revealed">
        <!-- Preserve category filter in hidden input if set -->
        <?php if ($categoryFilter !== null): ?>
            <input type="hidden" name="category" value="<?= $categoryFilter ?>">
        <?php endif; ?>

        <div class="filter-left">
            <!-- Search field with AJAX suggestions -->
            <div class="filter-search-wrapper">
                <input type="text" name="search" class="filter-search-input suggest-search" placeholder="Cari judul atau penulis..." value="<?= e($search) ?>">
                <div class="filter-search-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
            
            <!-- Only Available Checkbox -->
            <label class="auth-checkbox-label" style="font-size: 0.875rem;" for="available">
                <input type="checkbox" name="available" id="available" value="1" <?= $onlyAvailable ? 'checked' : '' ?> onchange="this.form.submit()">
                Hanya Salinan Tersedia
            </label>
        </div>

        <div class="filter-right">
            <!-- Sort dropdown -->
            <select name="sort" class="filter-select" onchange="this.form.submit()">
                <option value="title_asc" <?= $sort === 'title_asc' ? 'selected' : '' ?>>Urutan: Judul (A-Z)</option>
                <option value="title_desc" <?= $sort === 'title_desc' ? 'selected' : '' ?>>Urutan: Judul (Z-A)</option>
                <option value="year_desc" <?= $sort === 'year_desc' ? 'selected' : '' ?>>Urutan: Terbaru</option>
                <option value="year_asc" <?= $sort === 'year_asc' ? 'selected' : '' ?>>Urutan: Terlama</option>
            </select>
            
            <!-- Hide search parameter if empty so URL stays clean -->
            <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.25rem;">Saring</button>
        </div>
    </form>

    <!-- Books Results Grid -->
    <div style="margin-top: 32px;" class="scroll-reveal revealed">
        <?php if (empty($books)): ?>
            <!-- Empty State layout per DESIGN.md §8 -->
            <div class="glass empty-catalog-state">
                <img class="empty-state-illustration" src="<?= BASE_URL ?>/assets/images/empty-state.svg" alt="" aria-hidden="true">
                <h3>Tidak ada buku yang cocok</h3>
                <p style="max-width: 480px; margin: 8px auto 24px;">Kami tidak menemukan hasil kecocokan untuk pencarian "<?= e($search) ?>" di kategori ini. Coba sesuaikan kata kunci, hapus saringan, atau periksa kategori lainnya.</p>
                <a href="catalog.php" class="btn btn-primary">Hapus Semua Saringan</a>
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                    <div class="glass card book-card">
                        <div class="book-cover-container">
                            <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])): ?>
                                <img class="book-cover" src="<?= UPLOAD_URL . e($book['cover_image']) ?>" alt="<?= e($book['title']) ?> Cover">
                            <?php else: ?>
                                <!-- Fallback cover using aurora gradient -->
                                <?php
                                $words = explode(' ', $book['title']);
                                $initials = '';
                                if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                                if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                                ?>
                                <div class="book-cover-placeholder">
                                    <div class="book-initials"><?= e($initials) ?></div>
                                    <div class="book-title-fallback"><?= e($book['title']) ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Hover View Details Overlay -->
                            <div class="book-action-overlay">
                                <a href="book-detail.php?id=<?= $book['id'] ?>" class="btn btn-primary" style="width: 100%;">Lihat Detail &rarr;</a>
                            </div>
                        </div>
                        <div class="book-info">
                            <div class="book-meta">
                                <?php if ($book['available_copies'] > 0): ?>
                                    <span class="badge badge-available">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-returned">Habis Dipinjam</span>
                                <?php endif; ?>
                                <span class="mono" style="font-size: 0.75rem; color: var(--ink-500);"><?= e($book['call_number'] ?? '-') ?></span>
                            </div>
                            <div class="book-title"><?= e($book['title']) ?></div>
                            <div class="book-author"><?= e($book['author']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination Controls (Glass UI elements) -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination-container">
                    <!-- Prev Page -->
                    <a href="<?= $page > 1 ? build_filter_url(['page' => $page - 1]) : '#' ?>" class="glass pagination-btn <?= $page === 1 ? 'disabled' : '' ?>" aria-label="Halaman Sebelumnya">
                        &larr;
                    </a>
                    
                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="<?= build_filter_url(['page' => $i]) ?>" class="glass pagination-btn <?= $page === $i ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <!-- Next Page -->
                    <a href="<?= $page < $totalPages ? build_filter_url(['page' => $page + 1]) : '#' ?>" class="glass pagination-btn <?= $page === $totalPages ? 'disabled' : '' ?>" aria-label="Halaman Selanjutnya">
                        &rarr;
                    </a>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
