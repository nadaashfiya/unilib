<?php
// UniLib Admin Create Book Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/books.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

$userId = (int)$_SESSION['admin_id'];

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/book-create.php');
}

// 3. Inputs processing
$title         = sanitize_input($_POST['title'] ?? '');
$author        = sanitize_input($_POST['author'] ?? '');
$categoryId    = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : 0;
$publisher     = sanitize_input($_POST['publisher'] ?? '');
$publishYear   = isset($_POST['publish_year']) && $_POST['publish_year'] !== '' ? (int)$_POST['publish_year'] : null;
$isbn          = sanitize_input($_POST['isbn'] ?? '');
$callNumber    = sanitize_input($_POST['call_number'] ?? '');
$totalCopies   = isset($_POST['total_copies']) ? (int)$_POST['total_copies'] : 1;
$description   = sanitize_input($_POST['description'] ?? '');

$errors = [];

// 4. Validations
if (empty($title)) {
    $errors['title'] = 'Judul buku wajib diisi.';
}
if (empty($author)) {
    $errors['author'] = 'Penulis wajib diisi.';
}
if ($categoryId <= 0) {
    $errors['category_id'] = 'Silakan pilih kategori yang valid.';
}
if ($totalCopies < 0) {
    $errors['total_copies'] = 'Total salinan tidak boleh bernilai negatif.';
}
if ($publishYear !== null && ($publishYear < 1000 || $publishYear > (int)date('Y') + 5)) {
    $errors['publish_year'] = 'Silakan masukkan tahun terbit yang valid.';
}

// 5. Handle File Upload
$coverFilename = null;
if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['cover_image']['tmp_name'];
    $fileName = $_FILES['cover_image']['name'];
    $fileSize = $_FILES['cover_image']['size'];
    
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        $errors['cover_image'] = 'Format berkas tidak didukung. Hanya gambar JPG, JPEG, PNG, dan WEBP yang diperbolehkan.';
    } elseif ($fileSize > $maxSize) {
        $errors['cover_image'] = 'Ukuran berkas gambar melebihi batas maksimal 2MB.';
    } else {
        // Create upload folder if not exists
        if (!file_exists(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }
        
        $newFileName = uniqid('cover_', true) . '.' . $fileExtension;
        $dest_path = UPLOAD_DIR . $newFileName;
        
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $coverFilename = $newFileName;
        } else {
            $errors['cover_image'] = 'Terjadi kesalahan saat memindahkan berkas gambar sampul.';
        }
    }
}

if (!empty($errors)) {
    // Clean up uploaded file if any validation failed
    if ($coverFilename && file_exists(UPLOAD_DIR . $coverFilename)) {
        unlink(UPLOAD_DIR . $coverFilename);
    }
    
    $_SESSION['book_create_errors'] = $errors;
    $_SESSION['book_create_old_input'] = $_POST;
    redirect('../../admin/book-create.php');
}

try {
    // 6. Insert book record
    $stmt = $pdo->prepare("
        INSERT INTO books (
            title, author, category_id, publisher, publish_year, 
            isbn, call_number, total_copies, available_copies, 
            description, cover_image
        ) VALUES (
            ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, 
            ?, ?
        )
    ");
    
    $stmt->execute([
        $title, $author, $categoryId, $publisher, $publishYear,
        $isbn, $callNumber, $totalCopies, $totalCopies, // available copies = total copies initially
        $description, $coverFilename
    ]);

    set_flash('success', 'Buku "' . $title . '" berhasil diterbitkan.');
    redirect('../../admin/books.php');

} catch (PDOException $e) {
    // Cleanup cover file
    if ($coverFilename && file_exists(UPLOAD_DIR . $coverFilename)) {
        unlink(UPLOAD_DIR . $coverFilename);
    }
    
    error_log("Failed to insert book record: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan database saat menyimpan data. Harap periksa kembali keunikan ISBN.');
    redirect('../../admin/book-create.php');
}
