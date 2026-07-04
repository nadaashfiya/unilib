<?php
// UniLib Admin Return Book Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/loans.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/loans.php');
}

$loanId = isset($_POST['loan_id']) ? (int)$_POST['loan_id'] : 0;
$settleFine = isset($_POST['settle_fine']) && $_POST['settle_fine'] == '1';

if ($loanId <= 0) {
    set_flash('error', 'Identitas catatan peminjaman tidak valid.');
    redirect('../../admin/loans.php');
}

try {
    // 3. Begin Transaction
    $pdo->beginTransaction();

    // 4. Fetch loan details with write-lock (FOR UPDATE)
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE id = ? FOR UPDATE");
    $stmt->execute([$loanId]);
    $loan = $stmt->fetch();

    if (!$loan) {
        throw new Exception("Catatan transaksi peminjaman tidak ditemukan.");
    }

    if ($loan['status'] === 'returned') {
        throw new Exception("Buku ini sudah ditandai sebagai dikembalikan.");
    }

    // 5. Update loan status details
    $finePaidStatus = $loan['fine_paid'];
    if ($loan['fine_amount'] > 0) {
        $finePaidStatus = $settleFine ? 1 : 0;
    }

    $updateStmt = $pdo->prepare("
        UPDATE loans 
        SET status = 'returned', returned_at = CURRENT_TIMESTAMP, fine_paid = ? 
        WHERE id = ?
    ");
    $updateStmt->execute([$finePaidStatus, $loanId]);

    // 6. Increment available copies of book on shelf
    $bookStmt = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
    $bookStmt->execute([$loan['book_id']]);

    // Commit Transaction
    $pdo->commit();

    set_flash('success', 'Buku berhasil dikembalikan ke dalam rak inventaris.');
    redirect('../../admin/loans.php?status=active');

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Desk return transaction failed for loan $loanId: " . $e->getMessage());
    set_flash('error', $e->getMessage());
    redirect('../../admin/loans.php?status=active');
}
