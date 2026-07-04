<?php
// UniLib Admin Settings Update Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/settings.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/settings.php');
}

$maxBorrowDays = isset($_POST['max_borrow_days']) ? (int)$_POST['max_borrow_days'] : 0;
$finePerDay    = isset($_POST['fine_per_day']) ? (float)$_POST['fine_per_day'] : 0.00;

// 3. Validation
if ($maxBorrowDays <= 0) {
    set_flash('error', 'Durasi maksimal peminjaman minimal harus 1 hari.');
    redirect('../../admin/settings.php');
}
if ($finePerDay < 0) {
    set_flash('error', 'Tarif denda keterlambatan harian tidak boleh bernilai negatif.');
    redirect('../../admin/settings.php');
}

try {
    // 4. Update settings row (id = 1)
    $stmt = $pdo->prepare("UPDATE settings SET max_borrow_days = ?, fine_per_day = ? WHERE id = 1");
    $stmt->execute([$maxBorrowDays, $finePerDay]);

    set_flash('success', 'Pengaturan sistem berhasil diperbarui.');
    redirect('../../admin/settings.php');

} catch (PDOException $e) {
    error_log("Failed to update global system configurations: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan database saat memperbarui pengaturan.');
    redirect('../../admin/settings.php');
}
