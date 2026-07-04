<?php
// UniLib Password Change Action Handler

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../profile.php');
}

// 1. Guard Authentication Access
require_login();

$userId = (int)$_SESSION['user_id'];

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../profile.php');
}

$current = $_POST['current_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$errors = [];

// 3. Validation Checks
if (empty($current)) {
    $errors['current_password'] = 'Kata sandi saat ini wajib diisi.';
}

if (empty($new)) {
    $errors['new_password'] = 'Kata sandi baru wajib diisi.';
} elseif (strlen($new) < 6) {
    $errors['new_password'] = 'Kata sandi baru minimal terdiri dari 6 karakter.';
}

if ($new !== $confirm) {
    $errors['confirm_password'] = 'Konfirmasi kata sandi tidak cocok.';
}

if (!empty($errors)) {
    $_SESSION['pwd_errors'] = $errors;
    redirect('../profile.php');
}

try {
    // 4. Verify current password
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($current, $user['password_hash'])) {
        // Current password matches! Proceed to update
        $newHash = password_hash($new, PASSWORD_BCRYPT);
        
        $updateStmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $updateStmt->execute([$newHash, $userId]);
        
        set_flash('success', 'Kata sandi berhasil diubah.');
        redirect('../profile.php');
    } else {
        // Current password mismatch
        $errors['current_password'] = 'Kata sandi saat ini yang Anda masukkan salah.';
        $_SESSION['pwd_errors'] = $errors;
        redirect('../profile.php');
    }
} catch (PDOException $e) {
    error_log("Failed to change password for user $userId: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan pada database. Silakan coba lagi.');
    redirect('../profile.php');
}
