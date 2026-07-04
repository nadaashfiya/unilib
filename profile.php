<?php
// UniLib Student Profile Page

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// Guard: Student access only
require_login();

$userId = (int)$_SESSION['user_id'];

// Retrieve validation errors from sessions
$profileErrors = $_SESSION['profile_errors'] ?? [];
$pwdErrors = $_SESSION['pwd_errors'] ?? [];

// Clear immediately
unset($_SESSION['profile_errors']);
unset($_SESSION['pwd_errors']);

try {
    // 1. Fetch user profile details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception("Student record not found.");
    }

    // 2. Fetch career borrowing count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM loans WHERE user_id = ?");
    $stmt->execute([$userId]);
    $careerBorrowCount = $stmt->fetch()['count'];

} catch (Exception $e) {
    error_log("Failed to load profile for user $userId: " . $e->getMessage());
    set_flash('error', 'Gagal memuat detail akun Anda.');
    redirect('dashboard.php');
}

$pageTitle = "Profil Saya";
$extraCss = ["pages/dashboard.css"];
$csrfToken = generate_csrf_token();

// Generate Initials
$words = explode(' ', $user['full_name']);
$initials = '';
if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));

require_once __DIR__ . '/includes/header.php';
?>

<div class="user-shell">
    <!-- User Navigation Sidebar -->
    <?php include __DIR__ . '/includes/sidebar_user.php'; ?>

    <!-- User Content Area -->
    <main class="user-content">
        <!-- Header -->
        <header style="margin-bottom: 32px;" class="scroll-reveal revealed">
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">PENGATURAN AKUN</span>
            <h2 style="margin-top: 8px;">Profil Saya</h2>
            <p style="margin-top: 4px;">Kelola data diri, nomor telepon aktif, dan kata sandi keamanan Anda.</p>
        </header>

        <!-- Profile Grid Layout -->
        <div class="profile-grid scroll-reveal revealed">
            
            <!-- Left Card: Info & Career Stats -->
            <div class="glass card profile-card-left">
                <div class="profile-avatar-wrapper" style="overflow: hidden;">
                    <?php if (!empty($user['avatar_url']) && file_exists(__DIR__ . '/assets/uploads/avatars/' . $user['avatar_url'])): ?>
                        <img src="<?= BASE_URL ?>/assets/uploads/avatars/<?= e($user['avatar_url']) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    <?php else: ?>
                        <span class="profile-avatar-initials"><?= e($initials) ?></span>
                    <?php endif; ?>
                </div>
                <h4 style="margin-bottom: 4px;"><?= e($user['full_name']) ?></h4>
                <div class="mono" style="font-size: 0.8125rem; color: var(--ink-500); margin-bottom: 24px;">NIM: <?= e($user['student_id'] ?? '-') ?></div>
                
                <div style="text-align: left; font-size: 0.875rem; display: flex; flex-direction: column; gap: 8px; margin-bottom: 24px;">
                    <div style="color: var(--ink-500);">Alamat Email:</div>
                    <div class="mono" style="color: var(--ink-900); font-weight: 500; overflow-wrap: break-word;"><?= e($user['email']) ?></div>
                </div>

                <!-- Career stats box -->
                <div class="profile-stats-row">
                    <div class="profile-stat-box">
                        <span class="profile-stat-val mono"><?= $careerBorrowCount ?></span>
                        <span class="profile-stat-lbl">Total Pinjam</span>
                    </div>
                    <div class="profile-stat-box">
                        <span class="profile-stat-val mono" style="font-size: 0.875rem; font-weight: 600; padding: 3px 0;"><?= format_date($user['created_at'], 'M Y') ?></span>
                        <span class="profile-stat-lbl">Bergabung Sejak</span>
                    </div>
                </div>
            </div>

            <!-- Right Pane: Forms Column -->
            <div class="profile-forms-pane">
                
                <!-- Card 1: Personal Details Form -->
                <div class="glass card">
                    <h4 style="margin-bottom: 20px;">Data Pribadi</h4>
                    <form action="actions/update_profile.php" method="POST" enctype="multipart/form-data">
                        <?= csrf_input() ?>
                        
                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label" for="full_name">Nama Lengkap</label>
                            <input type="text" name="full_name" id="full_name" class="form-input" value="<?= e($user['full_name']) ?>" required>
                            <?php if (isset($profileErrors['full_name'])): ?>
                                <span class="validation-message"><?= e($profileErrors['full_name']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                            <input type="tel" name="phone" id="phone" class="form-input" value="<?= e($user['phone'] ?? '') ?>">
                            <?php if (isset($profileErrors['phone'])): ?>
                                <span class="validation-message"><?= e($profileErrors['phone']) ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Profile Photo -->
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label class="form-label" for="avatar">Foto Profil</label>
                            <input type="file" name="avatar" id="avatar" class="form-input" accept="image/jpeg,image/png,image/jpg" style="padding: 6px;">
                            <small style="font-size: 0.75rem; color: var(--ink-400); margin-top: 4px;">Pilih berkas gambar format JPG, JPEG, atau PNG (Maksimal 2 MB).</small>
                            <?php if (isset($profileErrors['avatar'])): ?>
                                <span class="validation-message"><?= e($profileErrors['avatar']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="padding: 0.625rem 1.5rem;">Simpan Perubahan</button>
                    </form>
                </div>

                <!-- Card 2: Change Password Form -->
                <div class="glass card">
                    <h4 style="margin-bottom: 20px;">Ubah Kata Sandi</h4>
                    <form action="actions/change_password.php" method="POST">
                        <?= csrf_input() ?>
                        
                        <!-- Current Password -->
                        <div class="form-group">
                            <label class="form-label" for="current_password">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" id="current_password" class="form-input" placeholder="••••••••" required>
                            <?php if (isset($pwdErrors['current_password'])): ?>
                                <span class="validation-message"><?= e($pwdErrors['current_password']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- New Password -->
                        <div class="form-group">
                            <label class="form-label" for="new_password">Kata Sandi Baru</label>
                            <input type="password" name="new_password" id="new_password" class="form-input" placeholder="Minimal 6 karakter" required>
                            <?php if (isset($pwdErrors['new_password'])): ?>
                                <span class="validation-message"><?= e($pwdErrors['new_password']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label class="form-label" for="confirm_password">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-input" placeholder="••••••••" required>
                            <?php if (isset($pwdErrors['confirm_password'])): ?>
                                <span class="validation-message"><?= e($pwdErrors['confirm_password']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="padding: 0.625rem 1.5rem;">Perbarui Kata Sandi</button>
                    </form>
                </div>

            </div>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
