<?php
// UniLib Login Page
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('dashboard.php');

$pageTitle  = "Masuk ke UniLib";
$errors     = $_SESSION['login_errors']    ?? [];
$old        = $_SESSION['login_old_input'] ?? [];
unset($_SESSION['login_errors'], $_SESSION['login_old_input']);
$csrfToken  = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4F6EF7">
    <title><?= e($pageTitle) ?> — <?= SITE_NAME ?></title>
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/pages/auth.css">
</head>
<body>

<div class="auth-body">

    <!-- ── Left decorative panel ── -->
    <div class="auth-panel">
        <div class="auth-panel-logo" style="margin-bottom: 2rem;">
            <img src="assets/images/unimus_logo.png" alt="UNIMUS" style="height:32px;width:32px;object-fit:contain;border-radius:var(--r-full);background:rgba(255,255,255,.15);padding:3px;">
            UNIMUS Asrama
        </div>

        <div class="auth-panel-content" style="margin-top: auto;">
            <!-- Tagline Badge -->
            <div class="auth-panel-tag">✨ PANEL MAHASISWA UNILIB</div>
            <h2 class="auth-panel-title">Jelajahi Dunia<br>Lewat <span class="text-gradient-gold">Halaman Buku</span></h2>
            <p class="auth-panel-subtitle">Masuk ke akun Anda untuk mengelola peminjaman buku asrama, memantau tenggat pengembalian secara real-time, dan menjelajahi katalog digital.</p>
            
            <div class="auth-panel-features">
                <div class="auth-feature-pill">
                    <span class="auth-feature-dot"></span>
                    <span>100+ Koleksi Buku</span>
                </div>
                <div class="auth-feature-pill">
                    <span class="auth-feature-dot"></span>
                    <span>Akses Transaksi 24/7</span>
                </div>
                <div class="auth-feature-pill">
                    <span class="auth-feature-dot"></span>
                    <span>Due Ring Monitor</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Right form section ── -->
    <div class="auth-form-section">
        <div class="auth-card">

            <!-- Back link -->
            <a href="index.php" class="auth-back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda
            </a>

            <h2 class="auth-heading">Selamat Datang<br>Kembali 👋</h2>
            <p class="auth-subheading">Belum punya akun? <a href="register.php">Daftar Gratis</a></p>

            <!-- Error flash -->
            <?php if (!empty($errors['general'])): ?>
                <div class="auth-error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form action="actions/login.php" method="POST" autocomplete="off" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <!-- Email -->
                <div class="form-group form-group-floating">
                    <input type="email" name="email" id="email" class="form-input"
                           placeholder=" "
                           value="<?= e($old['email'] ?? '') ?>" required>
                    <label class="form-label" for="email">Email Universitas</label>
                    <?php if (!empty($errors['email'])): ?>
                        <span class="validation-message"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="form-group form-group-floating" style="margin-bottom: 0.5rem;">
                    <div class="pw-wrapper">
                        <input type="password" name="password" id="password" class="form-input"
                               placeholder=" " required>
                        <label class="form-label" for="password">Kata Sandi</label>
                        <button type="button" class="pw-toggle" aria-label="Tampilkan kata sandi">
                            <span data-pw-icon>👁</span>
                        </button>
                    </div>
                    <!-- Caps Lock Warning -->
                    <div class="caps-lock-warning" id="caps-warning">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        Peringatan: Caps Lock AKTIF!
                    </div>
                    <?php if (!empty($errors['password'])): ?>
                        <span class="validation-message" style="margin-top: 6px; display: block;"><?= e($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Remember + Forgot -->
                <div class="auth-meta-row" style="margin-bottom:1.5rem;">
                    <label class="auth-checkbox-label" for="remember">
                        <input type="checkbox" name="remember" id="remember"> Ingat saya
                    </label>
                    <a href="#" onclick="alert('Hubungi administrator untuk pemulihan kata sandi.');return false;" style="font-size:.875rem;font-weight:500;">Lupa Kata Sandi?</a>
                </div>

                <!-- Autofill Demo badge -->
                <div style="text-align: center; margin-bottom: 1.25rem;">
                    <div class="auth-demo-badge" id="btn-autofill-demo">
                        ⚡ Gunakan Akun Demo Mahasiswa
                    </div>
                </div>

                <button type="submit" class="btn btn-primary auth-submit-btn">Masuk Sekarang</button>

                <p class="auth-footer-note">
                    Admin perpustakaan? <a href="admin/login.php">Login Panel Admin →</a>
                </p>
            </form>

        </div>
    </div>

</div><!-- .auth-body -->

<div id="toast-container" class="toast-container"></div>
<script src="assets/js/main.js"></script>
<script>
    // Autofill demo script
    document.getElementById('btn-autofill-demo').addEventListener('click', function() {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        
        emailInput.value = 'student@unilib.ac.id'; // seeded account from seed.sql
        passwordInput.value = 'studentpassword';
        
        // Trigger input event to make floating labels move up
        emailInput.dispatchEvent(new Event('input'));
        passwordInput.dispatchEvent(new Event('input'));
        
        // Display toast feedback
        if (window.unilib && window.unilib.toast) {
            window.unilib.toast('Kredensial demo mahasiswa berhasil dimasukkan!', 'success');
        }
    });

    // Caps Lock Detector
    const passwordInput = document.getElementById('password');
    const capsWarning = document.getElementById('caps-warning');

    passwordInput.addEventListener('keyup', function(event) {
        if (event.getModifierState && event.getModifierState('CapsLock')) {
            capsWarning.style.display = 'flex';
        } else {
            capsWarning.style.display = 'none';
        }
    });
    passwordInput.addEventListener('keydown', function(event) {
        if (event.getModifierState && event.getModifierState('CapsLock')) {
            capsWarning.style.display = 'flex';
        } else {
            capsWarning.style.display = 'none';
        }
    });
</script>
<?php require_once __DIR__ . '/includes/flash.php'; display_flash(); ?>
</body>
</html>
