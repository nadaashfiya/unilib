<?php
// UniLib Admin Delete Book Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/books.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/books.php');
}

$bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;

if ($bookId <= 0) {
    set_flash('error', 'Permintaan penghapusan buku tidak valid.');
    redirect('../../admin/books.php');
}

try {
    // 3. Fetch book details
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();

    if (!$book) {
        set_flash('error', 'Catatan buku tersebut tidak ditemukan.');
        redirect('../../admin/books.php');
    }

    // 4. Dependency check: verify no active or overdue student loans exist
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as active_count 
        FROM loans 
        WHERE book_id = ? 
          AND status IN ('borrowed', 'overdue')
    ");
    $stmt->execute([$bookId]);
    $activeCount = (int)$stmt->fetch()['active_count'];

    if ($activeCount > 0) {
        set_flash('error', 'Tidak dapat menghapus buku "' . $book['title'] . '". Masih terdapat ' . $activeCount . ' peminjaman aktif yang sedang bersirkulasi.');
        redirect('../../admin/books.php');
        exit;
    }

    // 5. Delete cover image file from local uploads
    if (!empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])) {
        unlink(UPLOAD_DIR . $book['cover_image']);
    }

    // 6. Delete book DB record
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$bookId]);

    set_flash('success', 'Buku "' . $book['title'] . '" berhasil dihapus.');
    redirect('../../admin/books.php');

} catch (PDOException $e) {
    error_log("Failed to delete book record $bookId: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan database saat menghapus. Pastikan tidak ada data ketergantungan aktif.');
    redirect('../../admin/books.php');
}
