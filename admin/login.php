<?php
// UniLib Admin Login Page

require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in as admin
if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = "Login Admin";

// Retrieve errors and inputs
$errors = $_SESSION['admin_login_errors'] ?? [];
$old = $_SESSION['admin_login_old_input'] ?? [];

// Clear
unset($_SESSION['admin_login_errors']);
unset($_SESSION['admin_login_old_input']);

$csrfToken = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= SITE_NAME ?></title>
    <!-- Core stylesheets -->
    <link rel="stylesheet" href="../assets/css/tokens.css">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/pages/auth.css">
    <link rel="stylesheet" href="../assets/css/pages/admin.css">
</head>
<body class="theme-dark admin-login-body">

    <div class="auth-container" style="background: transparent;">
        <div class="auth-centered">
            <div class="glass auth-card admin-login-card">
                <div class="auth-header" style="text-align: center;">
                    <!-- Brand Home -->
                    <a href="../index.php" style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 16px; text-decoration: none; color: inherit;">
                        <img src="../assets/images/unimus_logo.png" alt="UNIMUS Logo" style="height: 40px; width: 40px; object-fit: contain; border-radius: var(--r-full);">
                        <span style="font-weight: 800; font-size: 1.25rem; letter-spacing: -0.02em; color: var(--ink-on-dark);"><span style="color: var(--blue);">UNIMUS</span> Asrama</span>
                    </a>
                    <span class="admin-login-eyebrow" style="display: block;">Akses Admin</span>
                    <h2 style="color: var(--ink-on-dark); margin-top: 8px;">Admin Workspace</h2>
                    <p style="color: rgba(231, 233, 245, 0.6); margin-bottom: 2rem;">Masuk dengan kredensial admin perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS.</p>
                </div>
                
                <form action="../actions/admin/admin_login.php" method="POST" autocomplete="off">
                    <!-- CSRF Protection -->
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    
                    <!-- Email -->
                    <div class="form-group form-group-floating">
                        <input type="email" name="email" id="email" class="form-input" placeholder=" " value="<?= e($old['email'] ?? '') ?>" required>
                        <label class="form-label" for="email">Email Administrator</label>
                        <?php if (isset($errors['email'])): ?>
                            <span class="validation-message"><?= e($errors['email']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div class="form-group form-group-floating" style="margin-bottom: 1rem;">
                        <input type="password" name="password" id="password" class="form-input" placeholder=" " required>
                        <label class="form-label" for="password">Kata Sandi</label>
                        <!-- Caps Lock Warning -->
                        <div class="caps-lock-warning" id="caps-warning">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            Peringatan: Caps Lock AKTIF!
                        </div>
                        <?php if (isset($errors['password'])): ?>
                            <span class="validation-message" style="margin-top: 6px; display: block;"><?= e($errors['password']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Autofill Demo badge -->
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <div class="auth-demo-badge" id="btn-autofill-demo">
                            ⚡ Gunakan Akun Demo Admin
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1.5rem;">Masuk ke Workspace</button>
                    
                    <!-- Link to public site -->
                    <div style="text-align: center; font-size: 0.8125rem;">
                        <a href="../index.php" style="color: rgba(231, 233, 245, 0.5); font-weight: 500;">&larr; Kembali ke Katalog Mahasiswa</a>
                    </div>
                </form>

                <!-- Admin Security Console Status Widget -->
                <div class="admin-terminal-widget">
                    <div class="admin-terminal-header">
                        <span>UniLib Admin Console v1.0</span>
                        <span class="admin-terminal-val-ok">Ready</span>
                    </div>
                    <div class="admin-terminal-row">
                        <span class="admin-terminal-key">Database Node:</span>
                        <span class="admin-terminal-val-ok">ONLINE</span>
                    </div>
                    <div class="admin-terminal-row">
                        <span class="admin-terminal-key">SSL Layer:</span>
                        <span class="admin-terminal-val-secure">SECURE</span>
                    </div>
                    <div class="admin-terminal-row">
                        <span class="admin-terminal-key">Firewall Status:</span>
                        <span class="admin-terminal-val-ok">SHIELD ACTIVE</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast elements -->
    <div id="toast-container" class="toast-container"></div>
    <script src="../assets/js/main.js"></script>
    <script>
        // Autofill demo script
        document.getElementById('btn-autofill-demo').addEventListener('click', function() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            emailInput.value = 'admin@unilib.ac.id'; // seeded account from seed.sql
            passwordInput.value = 'adminpassword';
            
            // Trigger input event to make floating labels move up
            emailInput.dispatchEvent(new Event('input'));
            passwordInput.dispatchEvent(new Event('input'));
            
            // Display toast feedback
            if (window.unilib && window.unilib.toast) {
                window.unilib.toast('Kredensial demo administrator dimasukkan!', 'success');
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
    <?php require_once __DIR__ . '/../includes/flash.php'; display_flash(); ?>
</body>
</html>
