<?php
// UniLib Admin Login Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/login.php');
}

// 1. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/login.php');
}

$email    = sanitize_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

// 2. Validation
if (empty($email)) {
    $errors['email'] = 'Email wajib diisi.';
}

if (empty($password)) {
    $errors['password'] = 'Kata sandi wajib diisi.';
}

if (!empty($errors)) {
    $_SESSION['admin_login_errors'] = $errors;
    $_SESSION['admin_login_old_input'] = ['email' => $email];
    redirect('../../admin/login.php');
}

try {
    // 3. Query admin record
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    // 4. Verify password hash
    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Correct credentials! Initialize session
        session_regenerate_id(true);
        $_SESSION['admin_id']    = $admin['id'];
        $_SESSION['admin_name']  = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];

        set_flash('success', 'Berhasil masuk ke workspace admin.');
        redirect('../../admin/dashboard.php');
    } else {
        // Failed credentials
        $errors['email'] = 'Email atau kata sandi admin tidak valid.';
        $_SESSION['admin_login_errors'] = $errors;
        $_SESSION['admin_login_old_input'] = ['email' => $email];
        redirect('../../admin/login.php');
    }
} catch (PDOException $e) {
    error_log("Admin login database query failed: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan pada database. Silakan coba lagi.');
    redirect('../../admin/login.php');
}
