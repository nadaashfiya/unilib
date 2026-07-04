<?php
// UniLib Admin Toggle User Status Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/users.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/users.php');
}

$studentId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

if ($studentId <= 0) {
    set_flash('error', 'Permintaan identitas mahasiswa tidak valid.');
    redirect('../../admin/users.php');
}

try {
    // 3. Fetch student record status
    $stmt = $pdo->prepare("SELECT full_name, status FROM users WHERE id = ?");
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();

    if (!$student) {
        set_flash('error', 'Catatan data mahasiswa tidak ditemukan.');
        redirect('../../admin/users.php');
    }

    // 4. Toggle logic
    $newStatus = ($student['status'] === 'suspended') ? 'active' : 'suspended';

    // 5. Update database status
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $studentId]);

    $statusMsg = ($newStatus === 'suspended') ? 'ditangguhkan' : 'diaktifkan kembali';
    set_flash('success', 'Mahasiswa "' . $student['full_name'] . '" berhasil ' . $statusMsg . '.');
    redirect('../../admin/users.php');

} catch (PDOException $e) {
    error_log("Failed to toggle student suspension status: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan database saat memperbarui data.');
    redirect('../../admin/users.php');
}
