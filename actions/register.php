<?php
// UniLib Registration Action Handler

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../register.php');
}

// 1. Verify CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Pemeriksaan keamanan gagal. Silakan muat ulang halaman dan coba lagi.');
    redirect('../register.php');
}

$fullName  = sanitize_input($_POST['full_name'] ?? '');
$email     = sanitize_input($_POST['email'] ?? '');
$studentId = sanitize_input($_POST['student_id'] ?? '');
$phone     = sanitize_input($_POST['phone'] ?? '');
$password  = $_POST['password'] ?? '';
$confirm   = $_POST['confirm_password'] ?? '';

$errors = [];
$old = [
    'full_name'  => $fullName,
    'email'      => $email,
    'student_id' => $studentId,
    'phone'      => $phone
];

// 2. Validate Inputs
if (empty($fullName)) {
    $errors['full_name'] = 'Nama lengkap wajib diisi.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Alamat email yang valid wajib diisi.';
}

if (empty($studentId)) {
    $errors['student_id'] = 'NIM wajib diisi.';
}

if (empty($password)) {
    $errors['password'] = 'Kata sandi wajib diisi.';
} elseif (strlen($password) < 6) {
    $errors['password'] = 'Kata sandi minimal terdiri dari 6 karakter.';
}

if ($password !== $confirm) {
    $errors['confirm_password'] = 'Konfirmasi kata sandi tidak cocok.';
}

// 3. Database Checks if no validation errors yet
if (empty($errors)) {
    try {
        // Check for duplicate Email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Email tersebut sudah terdaftar. Silakan login.';
        }

        // Check for duplicate Student ID
        $stmt = $pdo->prepare("SELECT id FROM users WHERE student_id = ?");
        $stmt->execute([$studentId]);
        if ($stmt->fetch()) {
            $errors['student_id'] = 'NIM ini sudah terdaftar.';
        }
        
        // Save to Database if still no errors
        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, student_id, phone, status) VALUES (?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$fullName, $email, $hash, $studentId, $phone]);
            
            $userId = $pdo->lastInsertId();
            
            // Auto-login session registration
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;
            
            // Re-generate session ID to protect against session fixation
            session_regenerate_id(true);
            
            set_flash('success', 'Akun berhasil dibuat! Selamat datang di UniLib, ' . $fullName . '.');
            redirect('../dashboard.php');
        }
    } catch (PDOException $e) {
        error_log("Registration DB Error: " . $e->getMessage());
        set_flash('error', 'Terjadi kesalahan pada database. Silakan coba lagi.');
    }
}

// 4. Redirect on failure
if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['old_input'] = $old;
    redirect('../register.php');
}
