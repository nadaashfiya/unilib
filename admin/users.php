<?php
// UniLib Admin Manage Users/Students Page

$hideNavbar = true;
$isDarkTheme = true;
$pageTitle = "Kelola Anggota (Client)";
$extraCss = ["pages/admin.css", "pages/dashboard.css"];

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_guard.php';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filter params
$search = trim($_GET['search'] ?? '');

try {
    // 1. Build Query
    $conditions = [];
    $queryParams = [];

    if ($search !== '') {
        $conditions[] = "(u.full_name LIKE :search OR u.student_id LIKE :search OR u.email LIKE :search)";
        $queryParams['search'] = '%' . $search . '%';
    }

    $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

    // Count matches
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM users u $whereClause");
    $countStmt->execute($queryParams);
    $totalUsers = $countStmt->fetch()['count'];
    $totalPages = ceil($totalUsers / $limit);

    // Fetch users list
    $stmt = $pdo->prepare("
        SELECT u.*, 
          (SELECT COUNT(*) FROM loans WHERE user_id = u.id) as career_loans 
        FROM users u 
        $whereClause 
        ORDER BY u.full_name ASC 
        LIMIT :limit OFFSET :offset
    ");
    
    foreach ($queryParams as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $users = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Admin manage users loading failed: " . $e->getMessage());
    $users = [];
    $totalUsers = 0;
    $totalPages = 1;
}

// Helper to retain filters in pagination links
function build_admin_users_url($overrides) {
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        $params[$key] = $value;
    }
    if (!isset($overrides['page'])) {
        unset($params['page']);
    }
    return 'users.php?' . http_build_query($params);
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
            <span class="mono" style="font-size: 0.8125rem; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: 0.08em;">DIREKTORI ANGGOTA (CLIENT)</span>
            <h2 style="margin-top: 8px; color: var(--ink-on-dark);">Kelola Anggota (Client / Mahasiswa)</h2>
            <p style="margin-top: 4px; color: rgba(231, 233, 245, 0.6);">Lihat log perpustakaan anggota/mahasiswa, periksa total peminjaman karir, serta aktifkan atau tangguhkan status akun mereka.</p>
        </header>

        <!-- Search Form -->
        <form action="users.php" method="GET" class="glass scroll-reveal revealed" style="display: flex; gap: 16px; padding: 16px; border-radius: var(--r-lg); margin-bottom: 24px; align-items: center; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.08);">
            <!-- Search Text -->
            <div style="flex: 1; position: relative;">
                <input type="text" name="search" class="form-input" style="padding-left: 40px; background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.08); color: var(--ink-on-dark);" placeholder="Cari berdasarkan nama mahasiswa, NIM, atau email..." value="<?= e($search) ?>">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(231,233,245,0.4); pointer-events: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            <button type="submit" class="btn btn-secondary" style="padding: 0.65rem 1.5rem; background: rgba(255,255,255,0.05); color: var(--ink-on-dark); border-color: rgba(255,255,255,0.08);">Cari</button>
            
            <?php if ($search !== ''): ?>
                <a href="users.php" class="btn btn-ghost" style="color: var(--rose);">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Students Table -->
        <div class="scroll-reveal revealed">
            <?php if (empty($users)): ?>
                <div class="glass" style="padding: 48px; text-align: center; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: rgba(231, 233, 245, 0.3); margin-bottom: 16px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <h4 style="color: var(--ink-on-dark);">Mahasiswa tidak ditemukan</h4>
                    <p style="color: rgba(231, 233, 245, 0.5); font-size: 0.875rem;">Sesuaikan filter pencarian atau periksa kredensial pendaftaran mahasiswa.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper glass" style="background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.06);">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Nama Mahasiswa</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">NIM</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Alamat Email</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">No. Telepon</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Total Peminjaman</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08);">Status Akun</th>
                                <th style="color: rgba(231, 233, 245, 0.5); border-bottom-color: rgba(255, 255, 255, 0.08); text-align: right;">Aksi Workspace</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <?php
                                // Generate initials
                                $words = explode(' ', $user['full_name']);
                                $initials = '';
                                if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                                if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                                ?>
                                <tr style="border-bottom-color: rgba(255, 255, 255, 0.05);">
                                    <!-- Name Info -->
                                    <td class="book-title-cell" style="font-weight: 500;">
                                        <div style="display: flex; align-items: center; gap: 16px;">
                                            <div style="background: rgba(255,255,255,0.06); display: flex; align-items: center; justify-content: center; color: var(--blue); font-size: 11px; font-weight: bold; width: 36px; height: 36px; border-radius: var(--r-full); flex-shrink: 0; border: 1px solid rgba(255,255,255,0.08);">
                                                <?= e($initials) ?>
                                            </div>
                                            <div>
                                                <div style="color: var(--ink-on-dark); font-weight: 600;"><?= e($user['full_name']) ?></div>
                                                <span style="font-size: 0.75rem; color: rgba(231, 233, 245, 0.4);">Bergabung <?= format_date($user['created_at']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Student ID -->
                                    <td data-label="Student ID" class="mono-cell" style="color: var(--ink-on-dark);"><?= e($user['student_id'] ?? '-') ?></td>
                                    
                                    <!-- Email -->
                                    <td data-label="Email" class="mono-cell" style="color: rgba(231, 233, 245, 0.8);"><?= e($user['email']) ?></td>
                                    
                                    <!-- Phone -->
                                    <td data-label="Phone" class="mono-cell" style="color: var(--ink-on-dark);"><?= e($user['phone'] ?? '-') ?></td>
                                    
                                    <!-- Career Borrows -->
                                    <td data-label="Borrows" class="mono-cell" style="color: var(--ink-on-dark);"><?= (int)$user['career_loans'] ?> buku</td>
                                    
                                    <!-- Status Badge -->
                                    <td data-label="Status">
                                        <?php if ($user['status'] === 'suspended'): ?>
                                            <span class="badge badge-overdue">Ditangguhkan</span>
                                        <?php else: ?>
                                            <span class="badge badge-available">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Action Toggle Suspension -->
                                    <td data-label="Actions" style="text-align: right;">
                                        <form action="../actions/admin/toggle_user_status.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif/tangguhkan untuk mahasiswa: <?= e(addslashes($user['full_name'])) ?>?');" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            
                                            <?php if ($user['status'] === 'suspended'): ?>
                                                <button type="submit" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; background: rgba(16, 185, 129, 0.1); color: var(--emerald); border-color: rgba(16, 185, 129, 0.2);">
                                                    Aktifkan
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-ghost" style="padding: 0.4rem 0.8rem; font-size: 0.8125rem; color: var(--rose);">
                                                    Tangguhkan
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginated navigation controls -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination-container">
                        <a href="<?= $page > 1 ? build_admin_users_url(['page' => $page - 1]) : '#' ?>" class="glass pagination-btn <?= $page === 1 ? 'disabled' : '' ?>">
                            &larr;
                        </a>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= build_admin_users_url(['page' => $i]) ?>" class="glass pagination-btn <?= $page === $i ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <a href="<?= $page < $totalPages ? build_admin_users_url(['page' => $page + 1]) : '#' ?>" class="glass pagination-btn <?= $page === $totalPages ? 'disabled' : '' ?>">
                            &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
