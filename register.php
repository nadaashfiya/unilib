<?php
// UniLib Registration Page
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('dashboard.php');

$pageTitle  = "Daftar Akun UniLib";
$errors     = $_SESSION['register_errors'] ?? [];
$old        = $_SESSION['old_input']       ?? [];
unset($_SESSION['register_errors'], $_SESSION['old_input']);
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
        <div class="auth-panel-decoration"></div>

        <div class="auth-panel-logo">
            <img src="assets/images/unimus_logo.png" alt="UNIMUS" style="height:32px;width:32px;object-fit:contain;border-radius:var(--r-full);background:rgba(255,255,255,.15);padding:3px;">
            UNIMUS Asrama
        </div>

        <div class="auth-panel-content">
            <h2 class="auth-panel-title">"Satu hal yang mutlak harus kamu ketahui adalah lokasi perpustakaan."</h2>
            <p class="auth-panel-subtitle">— Albert Einstein</p>
        </div>

        <div class="auth-panel-trust">
            <div class="auth-trust-item"><span class="auth-trust-icon">🆓</span> Gratis Selamanya</div>
            <div class="auth-trust-item"><span class="auth-trust-icon">📱</span> Akses Di Mana Saja</div>
        </div>
    </div>

    <!-- ── Right form section ── -->
    <div class="auth-form-section" style="overflow-y:auto;">
        <div class="auth-card" style="max-width:420px;padding-top:20px;padding-bottom:20px;">

            <!-- Back link -->
            <a href="index.php" class="auth-back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda
            </a>

            <h2 class="auth-heading">Buat Akun Baru 🎓</h2>
            <p class="auth-subheading">Sudah punya akun? <a href="login.php">Masuk</a></p>

            <!-- Error flash -->
            <?php if (!empty($errors['general'])): ?>
                <div class="auth-error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form action="actions/register.php" method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <!-- Full Name -->
                <div class="form-group">
                    <label class="form-label" for="full_name">Nama Lengkap</label>
                    <input type="text" name="full_name" id="full_name" class="form-input"
                           placeholder="Aulia Rahman" value="<?= e($old['full_name'] ?? '') ?>" required>
                    <?php if (!empty($errors['full_name'])): ?>
                        <span class="validation-message"><?= e($errors['full_name']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">Email Universitas</label>
                    <input type="email" name="email" id="email" class="form-input"
                           placeholder="student@student.unimus.ac.id" value="<?= e($old['email'] ?? '') ?>" required>
                    <?php if (!empty($errors['email'])): ?>
                        <span class="validation-message"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- NIM -->
                <div class="form-group">
                    <label class="form-label" for="student_id">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" name="student_id" id="student_id" class="form-input"
                           placeholder="10123001" value="<?= e($old['student_id'] ?? '') ?>" required>
                    <?php if (!empty($errors['student_id'])): ?>
                        <span class="validation-message"><?= e($errors['student_id']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label" for="phone">Nomor WhatsApp</label>
                    <input type="tel" name="phone" id="phone" class="form-input"
                           placeholder="081234567890" value="<?= e($old['phone'] ?? '') ?>">
                    <?php if (!empty($errors['phone'])): ?>
                        <span class="validation-message"><?= e($errors['phone']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="pw-wrapper">
                        <input type="password" name="password" id="password" class="form-input"
                               placeholder="••••••••" data-strength required>
                        <button type="button" class="pw-toggle" aria-label="Tampilkan kata sandi">
                            <span data-pw-icon>👁</span>
                        </button>
                    </div>
                    <?php if (!empty($errors['password'])): ?>
                        <span class="validation-message"><?= e($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Password Strength -->
                <div class="password-strength-container">
                    <div class="password-strength-bar">
                        <div class="password-strength-fill" id="strength-fill"></div>
                    </div>
                    <span class="password-strength-text" id="strength-text"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group" style="margin-bottom:1.5rem;">
                    <label class="form-label" for="confirm_password">Konfirmasi Kata Sandi</label>
                    <input type="password" name="confirm_password" id="confirm_password"
                           class="form-input" placeholder="••••••••" required>
                    <?php if (!empty($errors['confirm_password'])): ?>
                        <span class="validation-message"><?= e($errors['confirm_password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary auth-submit-btn">Buat Akun Sekarang</button>
            </form>

        </div>
    </div>

</div><!-- .auth-body -->

<div id="toast-container" class="toast-container"></div>
<script src="assets/js/form-validation.js"></script>
<script src="assets/js/main.js"></script>
<?php require_once __DIR__ . '/includes/flash.php'; display_flash(); ?>
</body>
</html>
