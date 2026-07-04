<?php
// UniLib Admin Add Book Page

$hideNavbar = true;
$isDarkTheme = true;
$pageTitle = "Tambah Buku Baru";
$extraCss = ["pages/admin.css", "pages/dashboard.css"];

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_guard.php';

// Retrieve session errors & old values
$errors = $_SESSION['book_create_errors'] ?? [];
$old = $_SESSION['book_create_old_input'] ?? [];

// Clear
unset($_SESSION['book_create_errors']);
unset($_SESSION['book_create_old_input']);

try {
    // Fetch categories
    $categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $categoriesStmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to load categories: " . $e->getMessage());
    $categories = [];
}

$csrfToken = generate_csrf_token();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-shell">
    <!-- Admin Sidebar Navigation -->
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

    <!-- Workspace Content -->
    <main class="admin-content">
        <!-- Back link -->
        <div style="margin-bottom: 24px;">
            <a href="books.php" class="btn btn-ghost" style="padding-left: 0; color: rgba(231,233,245,0.6);">
                &larr; Kembali ke Daftar Buku
            </a>
        </div>

        <!-- Header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">MEJA INVENTARIS</span>
            <h2 style="margin-top: 8px; color: var(--ink-on-dark);">Tambah Buku Baru</h2>
            <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6);">Masukkan data bibliografi, tentukan jumlah salinan stok, dan unggah berkas gambar sampul buku.</p>
        </header>

        <!-- Form card -->
        <div class="glass card scroll-reveal revealed" style="background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06); padding: 32px; max-width: 800px;">
            <form action="../actions/admin/create_book.php" method="POST" enctype="multipart/form-data">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <!-- Two-Column Fields (Title & Author) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 20px;">
                    <!-- Title -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="title" style="color: rgba(231,233,245,0.7);">Judul Buku <span style="color: var(--rose);">*</span></label>
                        <input type="text" name="title" id="title" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="contoh: Design Patterns" value="<?= e($old['title'] ?? '') ?>" required>
                        <?php if (isset($errors['title'])): ?>
                            <span class="validation-message"><?= e($errors['title']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Author -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="author" style="color: rgba(231,233,245,0.7);">Penulis / Pengarang <span style="color: var(--rose);">*</span></label>
                        <input type="text" name="author" id="author" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="contoh: Erich Gamma" value="<?= e($old['author'] ?? '') ?>" required>
                        <?php if (isset($errors['author'])): ?>
                            <span class="validation-message"><?= e($errors['author']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Two-Column Fields (Category & Publisher) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 20px;">
                    <!-- Category Select -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="category_id" style="color: rgba(231,233,245,0.7);">Kategori <span style="color: var(--rose);">*</span></label>
                        <select name="category_id" id="category_id" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); cursor: pointer;" required>
                            <option value="" style="background: var(--bg-deep);">Pilih Kategori...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (isset($old['category_id']) && $old['category_id'] == $cat['id']) ? 'selected' : '' ?> style="background: var(--bg-deep);">
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category_id'])): ?>
                            <span class="validation-message"><?= e($errors['category_id']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Publisher -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="publisher" style="color: rgba(231,233,245,0.7);">Penerbit</label>
                        <input type="text" name="publisher" id="publisher" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="contoh: Addison-Wesley" value="<?= e($old['publisher'] ?? '') ?>">
                        <?php if (isset($errors['publisher'])): ?>
                            <span class="validation-message"><?= e($errors['publisher']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Three-Column Fields (Publish Year, ISBN, Call Number) -->
                <div style="display: grid; grid-template-columns: 1fr 1.5fr 1fr; gap: 24px; margin-bottom: 20px;">
                    <!-- Publish Year -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="publish_year" style="color: rgba(231,233,245,0.7);">Tahun Terbit</label>
                        <input type="number" name="publish_year" id="publish_year" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="contoh: 1994" value="<?= e($old['publish_year'] ?? '') ?>">
                        <?php if (isset($errors['publish_year'])): ?>
                            <span class="validation-message"><?= e($errors['publish_year']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- ISBN -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="isbn" style="color: rgba(231,233,245,0.7);">ISBN / Kode Buku</label>
                        <input type="text" name="isbn" id="isbn" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); font-family: 'JetBrains Mono', monospace;" placeholder="contoh: 978-0201633610" value="<?= e($old['isbn'] ?? '') ?>">
                        <?php if (isset($errors['isbn'])): ?>
                            <span class="validation-message"><?= e($errors['isbn']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Call Number -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="call_number" style="color: rgba(231,233,245,0.7);">Nomor Panggil</label>
                        <input type="text" name="call_number" id="call_number" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); font-family: 'JetBrains Mono', monospace;" placeholder="contoh: QA76.64.D47" value="<?= e($old['call_number'] ?? '') ?>">
                        <?php if (isset($errors['call_number'])): ?>
                            <span class="validation-message"><?= e($errors['call_number']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Stock copies input -->
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="total_copies" style="color: rgba(231,233,245,0.7);">Total Salinan <span style="color: var(--rose);">*</span></label>
                        <input type="number" name="total_copies" id="total_copies" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" min="0" value="<?= isset($old['total_copies']) ? (int)$old['total_copies'] : 1 ?>" required>
                        <?php if (isset($errors['total_copies'])): ?>
                            <span class="validation-message"><?= e($errors['total_copies']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Cover image file input -->
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="cover_image" style="color: rgba(231,233,245,0.7);">Gambar Sampul (JPG, PNG, WEBP — Maks 2MB)</label>
                        <input type="file" name="cover_image" id="cover_image" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); padding: 7px 12px; cursor: pointer;" accept="image/jpeg,image/png,image/webp">
                        <?php if (isset($errors['cover_image'])): ?>
                            <span class="validation-message"><?= e($errors['cover_image']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group" style="margin-bottom: 28px;">
                    <label class="form-label" for="description" style="color: rgba(231,233,245,0.7);">Deskripsi / Sinopsis</label>
                    <textarea name="description" id="description" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); height: 120px; resize: vertical;" placeholder="Berikan ringkasan singkat sinopsis buku..."><?= e($old['description'] ?? '') ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <span class="validation-message"><?= e($errors['description']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Submit Button -->
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="books.php" class="btn btn-secondary" style="padding: 0.65rem 1.5rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">Batal</a>
                    <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">Terbitkan Buku</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
