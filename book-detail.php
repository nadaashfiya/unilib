<?php
// UniLib Book Detail Page

$extraCss = ["pages/catalog.css"];

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = null;
$maxBorrowDays = 14; // default fallback

try {
    // 1. Fetch book details
    $stmt = $pdo->prepare("
        SELECT b.*, c.name as category_name 
        FROM books b 
        LEFT JOIN categories c ON b.category_id = c.id 
        WHERE b.id = ?
    ");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();

    // 2. Fetch borrowing settings for due date calculations in modal
    $settingsStmt = $pdo->query("SELECT max_borrow_days FROM settings WHERE id = 1");
    $settings = $settingsStmt->fetch();
    if ($settings) {
        $maxBorrowDays = (int)$settings['max_borrow_days'];
    }
} catch (PDOException $e) {
    error_log("Failed to fetch book detail or settings: " . $e->getMessage());
}

// Redirect to catalog if book not found
if (!$book) {
    set_flash('error', 'Buku yang Anda cari tidak dapat ditemukan.');
    redirect('catalog.php');
}

$pageTitle = $book['title'];
require_once __DIR__ . '/includes/header.php';

// Calculate future due date
$dueDateFormatted = format_date(date('Y-m-d', strtotime("+$maxBorrowDays days")));
?>

<div class="catalog-container">
    <!-- Back to Catalog Link -->
    <div style="margin-bottom: 24px;">
        <a href="catalog.php" class="btn btn-ghost" style="padding-left: 0;">
            &larr; Kembali ke Katalog
        </a>
    </div>

    <!-- Detail Two-Column Columns Layout -->
    <div class="detail-columns">
        <!-- Left Pane: Cover Card -->
        <div class="detail-cover-pane scroll-reveal revealed">
            <div class="detail-cover-card">
                <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])): ?>
                    <img class="detail-cover-img" src="<?= UPLOAD_URL . e($book['cover_image']) ?>" alt="<?= e($book['title']) ?> Cover">
                <?php else: ?>
                    <!-- Fallback Cover Gradient placeholder -->
                    <?php
                    $words = explode(' ', $book['title']);
                    $initials = '';
                    if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                    if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                    ?>
                    <div class="book-cover-placeholder" style="border-radius: 0; height: 100%;">
                        <div class="book-initials" style="font-size: 4rem;"><?= e($initials) ?></div>
                        <div class="book-title-fallback" style="font-size: 1.125rem; font-weight: 600; padding: 0 16px;"><?= e($book['title']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Pane: Details Info Metadata -->
        <div class="detail-meta-pane scroll-reveal revealed">
            <span class="detail-category"><?= e($book['category_name'] ?? 'Umum') ?></span>
            <h1 class="detail-title"><?= e($book['title']) ?></h1>
            <div class="detail-author">karya <?= e($book['author']) ?></div>
            
            <!-- Bibliographic Specification Grid -->
            <div class="biblio-grid">
                <div class="glass biblio-block">
                    <div class="biblio-label">Nomor Panggil</div>
                    <div class="biblio-value"><?= e($book['call_number'] ?? '-') ?></div>
                </div>
                <div class="glass biblio-block">
                    <div class="biblio-label">ISBN</div>
                    <div class="biblio-value"><?= e($book['isbn'] ?? '-') ?></div>
                </div>
                <div class="glass biblio-block">
                    <div class="biblio-label">Penerbit</div>
                    <div class="biblio-value" style="font-family: 'Inter', sans-serif; font-weight: 500; font-size: 0.8125rem;"><?= e($book['publisher'] ?? '-') ?></div>
                </div>
                <div class="glass biblio-block">
                    <div class="biblio-label">Tahun Terbit</div>
                    <div class="biblio-value"><?= e($book['publish_year'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Description -->
            <h4 style="margin-bottom: 12px;">Deskripsi</h4>
            <div class="detail-description">
                <p><?= nl2br(e($book['description'] ?? 'Tidak ada sinopsis atau deskripsi yang tersedia untuk buku ini.')) ?></p>
            </div>

            <!-- Borrow Section Card Wrapper -->
            <div class="glass detail-borrow-section">
                <div style="flex-grow: 1;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h4 style="margin-bottom: 0;">Status Ketersediaan</h4>
                        <?php if ($book['available_copies'] > 0): ?>
                            <span class="badge badge-available">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-overdue">Habis Dipinjam</span>
                        <?php endif; ?>
                    </div>
                    <p style="margin-bottom: 0; font-size: 0.875rem; margin-top: 4px;">
                        Saat ini <strong class="mono"><?= (int)$book['available_copies'] ?></strong> dari total <strong class="mono"><?= (int)$book['total_copies'] ?></strong> salinan berada di rak perpustakaan.
                    </p>
                </div>
                
                <!-- Action Button Trigger -->
                <div>
                    <?php if (!is_logged_in()): ?>
                        <a href="login.php" class="btn btn-primary">Masuk untuk Meminjam</a>
                    <?php elseif ($book['available_copies'] > 0): ?>
                        <button class="btn btn-primary" id="btn-open-borrow-modal">Pinjam Buku Ini</button>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>Salinan Tidak Tersedia</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Borrow Modal (Visible if logged in and copies available) -->
<?php if (is_logged_in() && $book['available_copies'] > 0): ?>
<div class="modal-backdrop" id="borrow-modal-backdrop">
    <div class="modal">
        <h4 class="modal-title">Konfirmasi Peminjaman Buku</h4>
        <p style="margin-bottom: 1.5rem; line-height: 1.6;">
            Anda akan mengajukan peminjaman buku <strong><?= e($book['title']) ?></strong> karya <?= e($book['author']) ?>.
        </p>
        <form action="actions/borrow_book.php" method="POST">
            <!-- CSRF Protection -->
            <?= csrf_input() ?>
            <!-- Hidden Book ID -->
            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
            
            <!-- Select Borrow Duration -->
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" for="borrow_days" style="font-weight: 600; font-size: 0.875rem;">Durasi Peminjaman:</label>
                <select name="borrow_days" id="borrow_days" class="filter-select" style="width: 100%; padding: 0.5rem 2rem 0.5rem 1rem;" onchange="updateDueDate(this.value)">
                    <?php
                    // Render options from 3 days to max settings limit
                    $durationOptions = [3, 7, 14, 21, 30];
                    $renderedOpt = false;
                    foreach ($durationOptions as $opt) {
                        if ($opt <= $maxBorrowDays) {
                            $selected = ($opt === 7 || ($opt === 14 && $maxBorrowDays >= 14)) ? 'selected' : '';
                            echo '<option value="' . $opt . '" ' . $selected . '>' . $opt . ' Hari</option>';
                            $renderedOpt = true;
                        }
                    }
                    if (!$renderedOpt || !in_array($maxBorrowDays, $durationOptions)) {
                        echo '<option value="' . $maxBorrowDays . '" selected>' . $maxBorrowDays . ' Hari (Maksimal)</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="glass" style="padding: 16px; border-radius: var(--r-md); margin-bottom: 24px; font-size: 0.875rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: var(--ink-500);">Batas Maksimal:</span>
                    <strong class="mono"><?= $maxBorrowDays ?> Hari</strong>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 600;">
                    <span style="color: var(--ink-900);">Tanggal Jatuh Tempo:</span>
                    <strong id="display-due-date" class="mono" style="color: var(--blue);"><?= $dueDateFormatted ?></strong>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btn-close-borrow-modal">Batal</button>
                <button type="submit" class="btn btn-primary">Konfirmasi Pinjam</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Live update function for selected due date
    function updateDueDate(days) {
        const today = new Date();
        today.setDate(today.getDate() + parseInt(days));
        
        // Format date in Indonesian
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const formatted = today.getDate() + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();
        
        const displayEl = document.getElementById('display-due-date');
        if (displayEl) {
            displayEl.textContent = formatted;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const openModalBtn = document.getElementById('btn-open-borrow-modal');
        const closeModalBtn = document.getElementById('btn-close-borrow-modal');
        const backdrop = document.getElementById('borrow-modal-backdrop');
        const borrowSelect = document.getElementById('borrow_days');
        
        if (openModalBtn && closeModalBtn && backdrop) {
            openModalBtn.addEventListener('click', () => {
                backdrop.classList.add('active');
                if (borrowSelect) {
                    updateDueDate(borrowSelect.value);
                }
            });
            
            closeModalBtn.addEventListener('click', () => {
                backdrop.classList.remove('active');
            });
            
            // Close when clicking backdrop
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) {
                    backdrop.classList.remove('active');
                }
            });
        }
    });
</script>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
