<?php
// UniLib Login Action Handler

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../login.php');
}

// 1. Verify CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Pemeriksaan keamanan gagal. Silakan muat ulang halaman dan coba lagi.');
    redirect('../login.php');
}

$email    = sanitize_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];
$old = ['email' => $email];

// 2. Validate Inputs
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Alamat email universitas yang valid wajib diisi.';
}

if (empty($password)) {
    $errors['password'] = 'Kata sandi wajib diisi.';
}

if (empty($errors)) {
    try {
        // Fetch user from DB
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Check if user is suspended
            if ($user['status'] === 'suspended') {
                $errors['email'] = 'Akun Anda ditangguhkan. Silakan hubungi administrator.';
            } 
            // Verify password
            elseif (password_verify($password, $user['password_hash'])) {
                // Success! Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                
                // Regenerate session ID
                session_regenerate_id(true);
                
                set_flash('success', 'Berhasil masuk! Selamat datang kembali, ' . $user['full_name'] . '.');
                redirect('../dashboard.php');
            } else {
                // Password mismatch
                $errors['email'] = 'Email atau kata sandi tidak valid.';
            }
        } else {
            // User not found
            $errors['email'] = 'Email atau kata sandi tidak valid.';
        }
    } catch (PDOException $e) {
        error_log("Login DB Error: " . $e->getMessage());
        set_flash('error', 'Terjadi kesalahan pada database. Silakan coba lagi.');
    }
}

// 3. Redirect on failure
if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    $_SESSION['login_old_input'] = $old;
    redirect('../login.php');
}
