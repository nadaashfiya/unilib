<?php
// UniLib Admin Settings Page

$hideNavbar = true;
$isDarkTheme = true;
$pageTitle = "Pengaturan Sistem";
$extraCss = ["pages/admin.css", "pages/dashboard.css"];

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_guard.php';

try {
    // Fetch global system settings (row 1)
    $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
    $settings = $stmt->fetch();
    
    if (!$settings) {
        throw new Exception("Global settings record not seeded.");
    }
} catch (Exception $e) {
    error_log("Failed to load settings: " . $e->getMessage());
    $settings = ['max_borrow_days' => 14, 'fine_per_day' => 1000.00];
}

$csrfToken = generate_csrf_token();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-shell">
    <!-- Admin Sidebar Navigation -->
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

    <!-- Workspace Content -->
    <main class="admin-content">
        <!-- Header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">KONFIGURASI SISTEM</span>
            <h2 style="margin-top: 8px; color: var(--ink-on-dark);">Konsol Pengaturan</h2>
            <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6);">Konfigurasikan durasi maksimal peminjaman buku, tarif denda keterlambatan harian, dan sesuaikan kebijakan sistem perpustakaan.</p>
        </header>

        <!-- Form card -->
        <div class="glass card scroll-reveal revealed" style="background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06); padding: 32px; max-width: 600px;">
            <form action="../actions/admin/update_settings.php" method="POST">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <!-- Max Borrow Days -->
                <div class="form-group">
                    <label class="form-label" for="max_borrow_days" style="color: rgba(231,233,245,0.7);">Durasi Maksimal Peminjaman (Hari) <span style="color: var(--rose);">*</span></label>
                    <input type="number" name="max_borrow_days" id="max_borrow_days" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); font-family: 'JetBrains Mono', monospace;" min="1" max="365" value="<?= (int)$settings['max_borrow_days'] ?>" required>
                    <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4); margin-top: 4px; display: block;">Menentukan jangka waktu peminjaman default sebelum memicu peringatan terlambat kembali.</span>
                </div>

                <!-- Fine Per Day -->
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label class="form-label" for="fine_per_day" style="color: rgba(231,233,245,0.7);">Tarif Denda Harian Keterlambatan (Rp) <span style="color: var(--rose);">*</span></label>
                    <input type="number" name="fine_per_day" id="fine_per_day" class="form-input" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark); font-family: 'JetBrains Mono', monospace;" min="0" step="100" value="<?= (float)$settings['fine_per_day'] ?>" required>
                    <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4); margin-top: 4px; display: block;">Tarif denda harian yang diakumulasikan per buku yang terlambat dikembalikan. Setel ke 0 untuk menonaktifkan denda harian.</span>
                </div>

                <!-- Submit Buttons -->
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <a href="dashboard.php" class="btn btn-secondary" style="padding: 0.65rem 1.5rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">Batal</a>
                    <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">Simpan Kebijakan Baru</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
