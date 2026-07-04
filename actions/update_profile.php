<?php
// UniLib Profile Update Action Handler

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

$fullName = sanitize_input($_POST['full_name'] ?? '');
$phone    = sanitize_input($_POST['phone'] ?? '');

$errors = [];

// 3. Validation
if (empty($fullName)) {
    $errors['full_name'] = 'Nama lengkap wajib diisi.';
}

// Fetch current user details to get old avatar_url
try {
    $stmt = $pdo->prepare("SELECT avatar_url FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    $avatarUrl = $user ? $user['avatar_url'] : null;
} catch (PDOException $e) {
    error_log("Failed to fetch user record for upload: " . $e->getMessage());
    $avatarUrl = null;
}

// Handle Avatar File Upload
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['avatar'];
    
    // Check for upload error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Gagal mengunggah berkas. Kode error: ' . $file['error'];
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        // Use mime_content_type or extension check for safety
        $fileType = $file['type'];
        $fileSize = $file['size'];
        
        if (!in_array($fileType, $allowedTypes)) {
            $errors['avatar'] = 'Tipe berkas tidak didukung. Hanya JPG, JPEG, dan PNG.';
        }
        
        if ($fileSize > $maxSize) {
            $errors['avatar'] = 'Ukuran berkas terlalu besar. Maksimal 2MB.';
        }
        
        if (empty($errors)) {
            $uploadDir = __DIR__ . '/../assets/uploads/avatars/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            // Default extension if empty
            if (empty($ext)) {
                $ext = ($fileType === 'image/png') ? 'png' : 'jpg';
            }
            $newFilename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
            $destPath = $uploadDir . $newFilename;
            
            if (move_uploaded_file($file['tmp_name'], $destPath)) {
                // Delete old avatar file if it exists
                if (!empty($avatarUrl)) {
                    $oldFilePath = $uploadDir . $avatarUrl;
                    if (file_exists($oldFilePath)) {
                        @unlink($oldFilePath);
                    }
                }
                $avatarUrl = $newFilename;
            } else {
                $errors['avatar'] = 'Gagal memindahkan berkas yang diunggah.';
            }
        }
    }
}

if (!empty($errors)) {
    $_SESSION['profile_errors'] = $errors;
    redirect('../profile.php');
}

try {
    // 4. Update DB
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, avatar_url = ? WHERE id = ?");
    $stmt->execute([$fullName, $phone, $avatarUrl, $userId]);
    
    // Update active session name
    $_SESSION['user_name'] = $fullName;
    
    set_flash('success', 'Profil berhasil diperbarui.');
    redirect('../profile.php');
} catch (PDOException $e) {
    error_log("Failed to update profile for user $userId: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan pada database. Silakan coba lagi.');
    redirect('../profile.php');
}
