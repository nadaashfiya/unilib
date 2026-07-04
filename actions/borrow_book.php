<?php
// UniLib Book Borrowing Transaction Action Handler

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../catalog.php');
}

// 1. Guard Authentication Access
if (!is_logged_in()) {
    set_flash('warning', 'Silakan masuk untuk meminjam buku.');
    redirect('../login.php');
}

$userId = (int)$_SESSION['user_id'];
$bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../book-detail.php?id=' . $bookId);
}

if ($bookId <= 0) {
    set_flash('error', 'Permintaan katalog buku tidak valid.');
    redirect('../catalog.php');
}

try {
    // 3. Fetch borrowing timeline settings
    $settingsStmt = $pdo->query("SELECT max_borrow_days FROM settings WHERE id = 1");
    $settings = $settingsStmt->fetch();
    $maxBorrowDays = $settings ? (int)$settings['max_borrow_days'] : 14;

    // 4. Begin Database Transaction
    $pdo->beginTransaction();

    // 5. Select book using write-lock (FOR UPDATE) to prevent race conditions
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ? FOR UPDATE");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();

    if (!$book) {
        throw new Exception("Catatan buku tersebut tidak ditemukan.");
    }

    // 6. Check shelf counts availability
    if ((int)$book['available_copies'] <= 0) {
        throw new Exception("Buku ini sedang habis dipinjam oleh pembaca lain.");
    }

    // 7. Check if student already has an active loan of this exact book
    $stmt = $pdo->prepare("
        SELECT id FROM loans 
        WHERE user_id = ? 
          AND book_id = ? 
          AND status IN ('borrowed', 'overdue')
    ");
    $stmt->execute([$userId, $bookId]);
    
    if ($stmt->fetch()) {
        throw new Exception("Anda telah meminjam buku ini. Kembalikan terlebih dahulu sebelum meminjamnya kembali.");
    }

    // 8. Calculate due return date based on selected borrow days
    $borrowDays = isset($_POST['borrow_days']) ? (int)$_POST['borrow_days'] : $maxBorrowDays;
    if ($borrowDays <= 0 || $borrowDays > $maxBorrowDays) {
        $borrowDays = $maxBorrowDays;
    }
    $dueDate = date('Y-m-d', strtotime("+$borrowDays days"));

    // 9. Insert loan record
    $stmt = $pdo->prepare("
        INSERT INTO loans (user_id, book_id, due_date, status, fine_amount, fine_paid) 
        VALUES (?, ?, ?, 'borrowed', 0.00, 0)
    ");
    $stmt->execute([$userId, $bookId, $dueDate]);

    // 10. Decrement available copies
    $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
    $stmt->execute([$bookId]);

    // Commit Transaction successfully
    $pdo->commit();

    set_flash('success', 'Berhasil meminjam "' . $book['title'] . '". Batas kembali: ' . format_date($dueDate) . '.');
    redirect('../dashboard.php');

} catch (Exception $e) {
    // Rollback atomic transaction on failure
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    error_log("Borrow transaction failed for user $userId, book $bookId: " . $e->getMessage());
    set_flash('error', $e->getMessage());
    redirect('../book-detail.php?id=' . $bookId);
}
