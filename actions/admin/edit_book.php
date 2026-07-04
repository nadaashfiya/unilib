<?php
// UniLib Admin Edit Book Action Handler

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../admin/books.php');
}

// 1. Guard Admin Authentication
require_once __DIR__ . '/../../includes/admin_guard.php';

$bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;

// 2. Validate CSRF Token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
    redirect('../../admin/book-edit.php?id=' . $bookId);
}

if ($bookId <= 0) {
    set_flash('error', 'Permintaan sunting buku tidak valid.');
    redirect('../../admin/books.php');
}

// 3. Inputs processing
$title         = sanitize_input($_POST['title'] ?? '');
$author        = sanitize_input($_POST['author'] ?? '');
$categoryId    = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : 0;
$publisher     = sanitize_input($_POST['publisher'] ?? '');
$publishYear   = isset($_POST['publish_year']) && $_POST['publish_year'] !== '' ? (int)$_POST['publish_year'] : null;
$isbn          = sanitize_input($_POST['isbn'] ?? '');
$callNumber    = sanitize_input($_POST['call_number'] ?? '');
$totalCopies   = isset($_POST['total_copies']) ? (int)$_POST['total_copies'] : 0;
$description   = sanitize_input($_POST['description'] ?? '');

$errors = [];

// 4. Input Validations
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

try {
    // 5. Fetch current book record to verify constraints
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();

    if (!$book) {
        set_flash('error', 'Catatan data buku tidak ditemukan.');
        redirect('../../admin/books.php');
    }

    $checkedOutCopies = (int)$book['total_copies'] - (int)$book['available_copies'];
    
    // 6. Constraint check: total copies cannot fall below active checkouts
    if ($totalCopies < $checkedOutCopies) {
        $errors['total_copies'] = "Tidak dapat mengurangi total salinan di bawah jumlah buku yang sedang dipinjam ($checkedOutCopies).";
    }

    // 7. Handle File Upload
    $coverFilename = $book['cover_image'];
    $newCoverUploaded = false;
    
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
                $newCoverUploaded = true;
            } else {
                $errors['cover_image'] = 'Terjadi kesalahan saat memindahkan berkas gambar sampul.';
            }
        }
    }

    if (!empty($errors)) {
        // Clean up newly uploaded file if any validation failed
        if ($newCoverUploaded && file_exists(UPLOAD_DIR . $coverFilename)) {
            unlink(UPLOAD_DIR . $coverFilename);
        }
        
        $_SESSION['book_edit_errors'] = $errors;
        redirect('../../admin/book-edit.php?id=' . $bookId);
        exit;
    }

    // 8. Calculate new available copies count
    $newAvailableCopies = (int)$book['available_copies'] + ($totalCopies - (int)$book['total_copies']);

    // 9. Execute DB update
    $updateStmt = $pdo->prepare("
        UPDATE books 
        SET title = ?, author = ?, category_id = ?, publisher = ?, publish_year = ?, 
            isbn = ?, call_number = ?, total_copies = ?, available_copies = ?, 
            description = ?, cover_image = ? 
        WHERE id = ?
    ");
    
    $updateStmt->execute([
        $title, $author, $categoryId, $publisher, $publishYear,
        $isbn, $callNumber, $totalCopies, $newAvailableCopies,
        $description, $coverFilename, $bookId
    ]);

    // 10. Clean up OLD cover file if a new one was uploaded
    if ($newCoverUploaded && !empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])) {
        unlink(UPLOAD_DIR . $book['cover_image']);
    }

    set_flash('success', 'Detail informasi buku berhasil diperbarui.');
    redirect('../../admin/books.php');

} catch (PDOException $e) {
    // Cleanup new cover file on error
    if ($newCoverUploaded && file_exists(UPLOAD_DIR . $coverFilename)) {
        unlink(UPLOAD_DIR . $coverFilename);
    }
    
    error_log("Failed to update book record: " . $e->getMessage());
    set_flash('error', 'Terjadi kesalahan database saat memperbarui data. Harap periksa kembali keunikan ISBN.');
    redirect('../../admin/book-edit.php?id=' . $bookId);
}
