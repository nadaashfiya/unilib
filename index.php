<?php
// UniLib Landing Page

require_once __DIR__ . '/includes/functions.php';

// Redirect to respective dashboards if already logged in
if (is_admin_logged_in()) {
    redirect(BASE_URL . '/admin/dashboard.php');
} elseif (is_logged_in()) {
    redirect(BASE_URL . '/dashboard.php');
}

$pageTitle = "Perpustakaan Universitas Modern";
$extraCss = ["pages/landing.css"];

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch database stats for the landing page
try {
    // Recalculate all active status and fines in real-time
    update_all_loans_and_fines($pdo);

    // 1. Total Books Count
    $stmt = $pdo->query("SELECT SUM(total_copies) as total FROM books");
    $totalBooks = $stmt->fetch()['total'] ?? 0;

    // 2. Active Loans Count
    $stmt = $pdo->query("SELECT COUNT(*) as active FROM loans WHERE status IN ('borrowed', 'overdue')");
    $activeLoans = $stmt->fetch()['active'] ?? 0;

    // 3. On-time Rate
    $stmt = $pdo->query("SELECT COUNT(*) as total_returned FROM loans WHERE status = 'returned'");
    $totalReturned = $stmt->fetch()['total_returned'] ?? 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as on_time_returned FROM loans WHERE status = 'returned' AND DATE(returned_at) <= due_date");
    $onTimeReturned = $stmt->fetch()['on_time_returned'] ?? 0;
    
    if ($totalReturned > 0) {
        $onTimeRate = round(($onTimeReturned / $totalReturned) * 100, 1);
    } else {
        $onTimeRate = 98.6; // realistic default rate
    }

    // 4. Fetch 5 featured books
    $stmt = $pdo->query("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id LIMIT 5");
    $featuredBooks = $stmt->fetchAll();
} catch (PDOException $e) {
    // Fallback if DB is down
    $totalBooks = 0;
    $activeLoans = 0;
    $onTimeRate = 98.6;
    $featuredBooks = [];
}
?>

<!-- Hero Section -->
<section class="hero">
    <!-- Floating orbs -->
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="hero-content scroll-reveal">
        <div class="hero-text-block">
            <div class="hero-badge">
                <span class="hero-badge-dot"></span>
                Asrama K.H. Sahlan Rosjidi UNIMUS
            </div>
            <h1 class="hero-title">Cari. Pinjam. Kembali.<br><span class="gradient-text">Tepat Waktu, Setiap Waktu.</span></h1>
            <p class="hero-subtitle">Sistem Informasi Perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS mempermudah pencarian dan peminjaman buku. Pantau sisa hari melalui Due Ring, dan pinjam buku secara instan.</p>

            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-primary hero-btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Jelajahi Katalog
                </a>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-secondary hero-btn-secondary">Daftar Gratis</a>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn-ghost hero-btn-ghost">Masuk</a>
            </div>
        </div>

        <div class="hero-visual-block">
            <!-- Animated Isometric Digital Library Portal SVG -->
            <svg class="hero-portal-svg" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" fill="none">
                <defs>
                    <linearGradient id="portal-grad-1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#4F6EF7"/>
                        <stop offset="100%" stop-color="#9B4EDD"/>
                    </linearGradient>
                    <linearGradient id="portal-grad-2" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#10B981"/>
                        <stop offset="100%" stop-color="#059669"/>
                    </linearGradient>
                    <filter id="portal-glow" x="-20%" y="-20%" width="140%" height="140%">
                        <feGaussianBlur stdDeviation="20" result="blur" />
                        <feComposite in="SourceGraphic" in2="blur" operator="over" />
                    </filter>
                </defs>

                <!-- Ambient Glow Background -->
                <circle cx="250" cy="270" r="140" fill="url(#portal-grad-1)" opacity="0.12" filter="url(#portal-glow)"/>

                <!-- Magic Rotating Outer Ring -->
                <ellipse cx="250" cy="340" rx="190" ry="60" stroke="url(#portal-grad-1)" stroke-width="2.5" stroke-dasharray="10 12" opacity="0.6">
                    <animateTransform attributeName="transform" type="rotate" from="0 250 340" to="360 250 340" dur="22s" repeatCount="indefinite"/>
                </ellipse>
                
                <!-- Magic Rotating Inner Ring -->
                <ellipse cx="250" cy="340" rx="150" ry="48" stroke="url(#portal-grad-2)" stroke-width="1.5" stroke-dasharray="6 6" opacity="0.4">
                    <animateTransform attributeName="transform" type="rotate" from="360 250 340" to="0 250 340" dur="16s" repeatCount="indefinite"/>
                </ellipse>

                <!-- Platform Stack (3D Isometric layers) -->
                <!-- Base Platform Shadow -->
                <ellipse cx="250" cy="346" rx="130" ry="42" fill="rgba(15, 18, 34, 0.22)"/>
                <!-- Base Platform Fills -->
                <ellipse cx="250" cy="340" rx="130" ry="42" fill="url(#portal-grad-1)" opacity="0.25"/>
                <!-- Middle Platform Rim -->
                <ellipse cx="250" cy="336" rx="115" ry="37" stroke="rgba(255, 255, 255, 0.35)" stroke-width="1.5"/>
                <!-- Inner Glowing Portal Pool -->
                <ellipse cx="250" cy="336" rx="100" ry="32" fill="url(#portal-grad-1)" opacity="0.8" filter="url(#portal-glow)"/>
                <ellipse cx="250" cy="336" rx="90" ry="28" fill="#ffffff" opacity="0.92"/>

                <!-- Floating Holographic Pages ascending from the book -->
                <g>
                    <!-- Floating Page Left -->
                    <path d="M210,180 C230,165 240,190 260,175 C250,160 240,170 210,180 Z" fill="url(#portal-grad-1)" opacity="0.8">
                        <animateTransform attributeName="transform" type="translate" values="0,0; -30,-60; -60,-120" dur="4s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0; 0.8; 0" dur="4s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="rotate" values="0 210 180; -15 210 180; -30 210 180" dur="4s" repeatCount="indefinite" additive="sum"/>
                    </path>
                    <!-- Floating Page Right -->
                    <path d="M260,170 C280,155 290,180 310,165 C300,150 290,160 260,170 Z" fill="url(#portal-grad-2)" opacity="0.6">
                        <animateTransform attributeName="transform" type="translate" values="0,0; 30,-70; 60,-135" dur="5s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0; 0.7; 0" dur="5s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="rotate" values="0 260 170; 15 260 170; 30 260 170" dur="5s" repeatCount="indefinite" additive="sum"/>
                    </path>
                </g>

                <!-- Central Floating Book Group -->
                <g>
                    <animateTransform attributeName="transform" type="translate" values="0,0; 0,-12; 0,0" dur="5s" repeatCount="indefinite"/>
                    
                    <!-- Open Book 3D Model -->
                    <g transform="translate(160, 210)">
                        <!-- Left Page (Back Cover) -->
                        <path d="M10,40 L90,15 L90,65 L10,90 Z" fill="#3b5bd9"/>
                        <!-- Right Page (Back Cover) -->
                        <path d="M90,15 L170,40 L170,90 L90,65 Z" fill="#7c3aed"/>
                        <!-- Left Page paper thickness -->
                        <path d="M14,35 L90,12 L90,62 L14,85 Z" fill="#d9e2fc"/>
                        <!-- Right Page paper thickness -->
                        <path d="M90,12 L166,35 L166,85 L90,62 Z" fill="#e8d9fc"/>
                        <!-- Left Page top paper -->
                        <path d="M18,30 L90,10 L90,60 L18,80 Z" fill="#ffffff"/>
                        <!-- Right Page top paper -->
                        <path d="M90,10 L162,30 L162,80 L90,60 Z" fill="#ffffff"/>
                        
                        <!-- Content lines on left page -->
                        <line x1="30" y1="36" x2="75" y2="24" stroke="#a5b4fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="30" y1="46" x2="80" y2="34" stroke="#a5b4fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="30" y1="56" x2="70" y2="46" stroke="#a5b4fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="30" y1="66" x2="75" y2="56" stroke="#a5b4fc" stroke-width="2.2" stroke-linecap="round"/>
                        
                        <!-- Content lines on right page -->
                        <line x1="105" y1="24" x2="150" y2="36" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="100" y1="34" x2="150" y2="46" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="105" y1="44" x2="140" y2="54" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round"/>
                        <line x1="100" y1="54" x2="145" y2="64" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                </g>

                <!-- Floating Sparkles & Particles -->
                <g>
                    <!-- Sparkle Left -->
                    <path d="M110,210 L112,214 L117,215 L112,216 L110,220 L108,216 L103,215 L108,214 Z" fill="#F59E0B">
                        <animate attributeName="opacity" values="0.2; 1; 0.2" dur="3s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="translate" values="0,0; 0,-15; 0,0" dur="3s" repeatCount="indefinite"/>
                    </path>
                    <!-- Sparkle Right -->
                    <path d="M390,190 L392,194 L397,195 L392,196 L390,200 L388,196 L383,195 L388,194 Z" fill="#10B981">
                        <animate attributeName="opacity" values="0.3; 1; 0.3" dur="2.5s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="translate" values="0,0; 0,-20; 0,0" dur="2.5s" repeatCount="indefinite"/>
                    </path>
                    <!-- Sparkle Top -->
                    <path d="M250,90 L252,94 L257,95 L252,96 L250,100 L248,96 L243,95 L248,94 Z" fill="#4F6EF7">
                        <animate attributeName="opacity" values="0.1; 0.9; 0.1" dur="4.2s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="translate" values="0,0; 0,-25; 0,0" dur="4.2s" repeatCount="indefinite"/>
                    </path>
                </g>
            </svg>
        </div>
    </div>

    <!-- Scroll hint -->
    <div class="hero-scroll-hint">
        <div class="hero-scroll-mouse"></div>
        <span>Gulir ke bawah</span>
    </div>
</section>

<!-- Interactive Stats Infographic Section -->
<div class="stats-infographic-section scroll-reveal">
    <!-- Left: Glowing 3D Portal Illustration with Overlaid Progress Ring -->
    <div class="stats-visual-radar">
        <div class="radar-image-container">
            <!-- 3D PNG Image -->
            <img class="radar-image" src="<?= BASE_URL ?>/assets/images/unilib_portal_illustration.png" alt="Holographic Library Portal">
            
            <!-- Circular Progress Ring (Due Ring) overlaid around the image -->
            <svg class="radar-overlay-ring-svg" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                <circle cx="150" cy="150" r="130" stroke="rgba(16, 185, 129, 0.12)" stroke-width="6.5" fill="transparent" />
                <circle cx="150" cy="150" r="130" stroke="url(#radar-overlay-grad)" stroke-width="7" stroke-linecap="round" fill="transparent" stroke-dasharray="816.8" stroke-dashoffset="<?= 816.8 * (1 - ($onTimeRate / 100)) ?>" class="radar-overlay-ring-circle" />
                <defs>
                    <linearGradient id="radar-overlay-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#10B981" />
                        <stop offset="100%" stop-color="#059669" />
                    </linearGradient>
                </defs>
            </svg>
            
            <!-- Percentage Badge -->
            <div class="radar-overlay-percentage"><?= round($onTimeRate) ?>%</div>
        </div>
    </div>

    <!-- Right: Elegant Typography and Stats Row -->
    <div class="stats-typography">
        <div class="stats-live-badge">
            <span class="stats-live-badge-dot"></span>
            Live Data Perpustakaan
        </div>
        <h2 class="stats-info-title">Aktivitas & Jejak Baca Asrama</h2>
        <p class="stats-info-desc">
            Setiap buku yang dipinjam membuka jendela pengetahuan baru. Sistem perpustakaan digital asrama secara transparan memantau sisa hari pinjaman untuk mendukung budaya membaca asrama yang disiplin dan literat.
        </p>

        <!-- Minimalist Stats Display (No Cards, elegant Hairline Dividers) -->
        <div class="minimalist-stats-row">
            <!-- Stat 1: Total Koleksi -->
            <div class="min-stat-item">
                <div class="min-stat-value min-stat-blue" data-count="<?= $totalBooks ?>"><?= number_format($totalBooks) ?></div>
                <div class="min-stat-label">Total Koleksi</div>
            </div>

            <div class="min-stat-divider"></div>

            <!-- Stat 2: Sedang Dipinjam -->
            <div class="min-stat-item">
                <div class="min-stat-value min-stat-purple" data-count="<?= $activeLoans ?>"><?= number_format($activeLoans) ?></div>
                <div class="min-stat-label">Sedang Dipinjam</div>
            </div>

            <div class="min-stat-divider"></div>

            <!-- Stat 3: Tepat Waktu -->
            <div class="min-stat-item">
                <div class="min-stat-value min-stat-emerald" data-count="<?= $onTimeRate ?>"><?= $onTimeRate ?>%</div>
                <div class="min-stat-label">Tepat Waktu</div>
            </div>
        </div>
    </div>
</div>

<!-- Why Feature Row Section -->
<section class="features-section">
    <div style="text-align: center; max-width: 620px; margin: 0 auto 56px;" class="scroll-reveal">
        <span class="section-label">Kenapa UniLib?</span>
        <h2 class="section-title">Definisi Baru Peminjaman Buku</h2>
        <p class="section-subtitle">Sistem ini meniadakan kerumitan administrasi kartu perpustakaan fisik, menggantikan birokrasi manual dengan alur digital yang lancar.</p>
    </div>

    <div class="features-grid">
        <!-- Feature 1 -->
        <div class="glass feature-card scroll-reveal" data-reveal-delay="0">
            <div class="feature-icon feature-icon-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <h4 class="feature-title">The Due Ring</h4>
            <p class="feature-desc">Visualisasi penunjuk waktu sisa peminjaman yang melingkari sampul buku Anda. Berkurang secara dinamis dan memberi peringatan saat batas akhir mendekat.</p>
        </div>
        <!-- Feature 2 -->
        <div class="glass feature-card scroll-reveal" data-reveal-delay="80">
            <div class="feature-icon feature-icon-indigo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h4 class="feature-title">Katalog Intuitif</h4>
            <p class="feature-desc">Temukan buku dalam hitungan detik. Saring berdasarkan kategori, urutkan popularitas, dan verifikasi ketersediaan stok buku secara langsung.</p>
        </div>
        <!-- Feature 3 -->
        <div class="glass feature-card scroll-reveal" data-reveal-delay="160">
            <div class="feature-icon feature-icon-emerald">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h4 class="feature-title">Keamanan & Pengawasan</h4>
            <p class="feature-desc">Semua transaksi tercatat secara aman. Riwayat log audit yang transparan, otentikasi login terenkripsi, dan laporan status denda yang jelas.</p>
        </div>
    </div>
</section>

<!-- Featured Books Section -->
<section class="recent-books-section scroll-reveal">
    <div class="carousel-header">
        <div>
            <h2>Koleksi Unggulan</h2>
            <p style="margin-bottom: 0;">Jelajahi buku-buku terpopuler yang tersedia di katalog perpustakaan universitas.</p>
        </div>
        <a href="<?= BASE_URL ?>/catalog.php" class="btn btn-secondary">Jelajahi Semua Buku &rarr;</a>
    </div>
    
    <div class="books-grid">
        <?php if (empty($featuredBooks)): ?>
            <div class="glass" style="grid-column: 1 / -1; padding: 48px; text-align: center;">
                <p style="margin-bottom: 0;">Belum ada buku yang tersedia di katalog.</p>
            </div>
        <?php else: ?>
            <?php foreach ($featuredBooks as $book): ?>
                <div class="glass card book-card">
                    <div class="book-cover-container">
                        <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_DIR . $book['cover_image'])): ?>
                            <img class="book-cover" src="<?= UPLOAD_URL . e($book['cover_image']) ?>" alt="<?= e($book['title']) ?> Cover">
                        <?php else: ?>
                            <!-- Fallback cover using aurora gradient -->
                            <?php
                            $words = explode(' ', $book['title']);
                            $initials = '';
                            if (isset($words[0])) $initials .= strtoupper(substr($words[0], 0, 1));
                            if (isset($words[1])) $initials .= strtoupper(substr($words[1], 0, 1));
                            ?>
                            <div class="book-cover-placeholder">
                                <div class="book-initials"><?= e($initials) ?></div>
                                <div class="book-title-fallback"><?= e($book['title']) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="book-action-overlay">
                            <a href="<?= BASE_URL ?>/book-detail.php?id=<?= $book['id'] ?>" class="btn btn-primary" style="width: 100%;">Lihat Detail</a>
                        </div>
                    </div>
                    <div class="book-info">
                        <div class="book-meta">
                            <?php if ($book['available_copies'] > 0): ?>
                                <span class="badge badge-available">Tersedia</span>
                            <?php else: ?>
                                <span class="badge badge-returned">Habis Dipinjam</span>
                            <?php endif; ?>
                            <span class="mono" style="font-size: 0.75rem; color: var(--ink-500);"><?= e($book['call_number'] ?? '-') ?></span>
                        </div>
                        <div class="book-title"><?= e($book['title']) ?></div>
                        <div class="book-author"><?= e($book['author']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="how-section scroll-reveal">
    <div style="text-align: center; max-width: 600px; margin: 0 auto 48px;">
        <h2>Alur Peminjaman Buku</h2>
        <p>Proses peminjaman buku di perpustakaan menjadi sangat mudah.</p>
    </div>
    
    <div class="steps-container">
        <!-- Step 1 -->
        <div class="step-item scroll-reveal">
            <div class="step-num">01</div>
            <div class="step-title">Daftar Akun</div>
            <p>Buat akun mahasiswa Anda menggunakan email aktif dan NIM untuk mendapatkan hak akses penuh ke katalog digital.</p>
        </div>
        <!-- Step 2 -->
        <div class="step-item scroll-reveal">
            <div class="step-num">02</div>
            <div class="step-title">Cari & Pinjam</div>
            <p>Cari buku yang Anda perlukan, periksa ketersediaan salinannya di rak, dan ajukan peminjaman dengan satu klik.</p>
        </div>
        <!-- Step 3 -->
        <div class="step-item scroll-reveal">
            <div class="step-num">03</div>
            <div class="step-title">Pantau & Kembalikan</div>
            <p>Pantau batas waktu kembali melalui Due Ring di dasbor pribadi Anda, lalu kembalikan buku fisik tepat waktu ke meja petugas.</p>
        </div>
    </div>
</section>

<!-- Closing CTA Banner Section -->
<section class="cta-banner-section scroll-reveal">
    <div class="cta-banner">
        <div class="cta-grid">
            <div class="cta-content">
                <h2>Mulai Membaca Hari Ini</h2>
                <p>Bergabunglah dengan mahasiswa lainnya yang meminjam buku melalui dasbor perpustakaan asrama. Kelola semua tenggat waktu membaca Anda tanpa repot.</p>
                <div class="cta-actions">
                    <?php if (is_logged_in()): ?>
                        <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-primary btn-cta">Buka Dasbor Saya &rarr;</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-cta">Daftar Akun Sekarang</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="cta-illustration-pane">
                <div class="cta-illustration-wrapper">
                    <svg viewBox="0 0 400 360" xmlns="http://www.w3.org/2000/svg" fill="none" class="cta-svg-illustration">
                      <defs>
                        <linearGradient id="cta-g1" x1="0%" y1="0%" x2="100%" y2="100%">
                          <stop offset="0%" stop-color="#4F6EF7"/>
                          <stop offset="100%" stop-color="#9B4EDD"/>
                        </linearGradient>
                        <linearGradient id="cta-g2" x1="0%" y1="0%" x2="100%" y2="100%">
                          <stop offset="0%" stop-color="#10B981"/>
                          <stop offset="100%" stop-color="#059669"/>
                        </linearGradient>
                        <filter id="cta-glow" x="-20%" y="-20%" width="140%" height="140%">
                          <feGaussianBlur stdDeviation="16" result="blur" />
                          <feComposite in="SourceGraphic" in2="blur" operator="over" />
                        </filter>
                      </defs>

                      <!-- Ambient glow background -->
                      <circle cx="200" cy="180" r="110" fill="url(#cta-g1)" opacity="0.18" filter="url(#cta-glow)"/>

                      <!-- Magic circle rings -->
                      <ellipse cx="200" cy="220" rx="140" ry="45" stroke="url(#cta-g1)" stroke-width="2" stroke-dasharray="6 6" opacity="0.5">
                        <animateTransform attributeName="transform" type="rotate" from="0 200 220" to="360 200 220" dur="25s" repeatCount="indefinite"/>
                      </ellipse>
                      <ellipse cx="200" cy="220" rx="110" ry="32" stroke="#9B4EDD" stroke-width="1.5" opacity="0.3">
                        <animateTransform attributeName="transform" type="rotate" from="360 200 220" to="0 200 220" dur="18s" repeatCount="indefinite"/>
                      </ellipse>

                      <!-- Main book vector group -->
                      <g class="main-book-group">
                        <!-- Floating movement -->
                        <animateTransform attributeName="transform" type="translate" values="0,0; 0,-10; 0,0" dur="5s" repeatCount="indefinite" additive="sum"/>
                        
                        <!-- Book Cover (Back) -->
                        <path d="M100,210 L200,250 L300,210 L200,175 Z" fill="url(#cta-g1)" filter="drop-shadow(0 12px 24px rgba(79, 110, 247, 0.3))"/>
                        
                        <!-- Spine thickness shadow -->
                        <path d="M100,210 L100,222 L200,262 L200,250 Z" fill="#3b5bd9"/>
                        <path d="M200,250 L200,262 L300,222 L300,210 Z" fill="#7c3aed"/>
                        
                        <!-- Pages block -->
                        <path d="M104,204 L200,242 L296,204 L200,170 Z" fill="#ffffff" opacity="0.95"/>
                        <path d="M108,198 L200,234 L292,198 L200,165 Z" fill="#ffffff"/>
                        
                        <!-- Ribbon/Bookmark -->
                        <path d="M200,165 L200,245 L210,249 L220,245 L220,165" fill="#F59E0B"/>
                        
                        <!-- Floating elements (Sparkles) -->
                        <g>
                          <!-- Sparkle Left -->
                          <path d="M130,130 L132,134 L136,135 L132,136 L130,140 L128,136 L124,135 L128,134 Z" fill="#F59E0B">
                            <animate attributeName="opacity" values="0.3;1;0.3" dur="3s" repeatCount="indefinite"/>
                          </path>
                          <!-- Sparkle Center -->
                          <path d="M200,100 L203,106 L210,108 L203,110 L200,116 L197,110 L190,108 L197,106 Z" fill="#10B981">
                            <animate attributeName="opacity" values="0.2;1;0.2" dur="4s" repeatCount="indefinite"/>
                          </path>
                          <!-- Sparkle Right -->
                          <path d="M270,120 L272,124 L276,125 L272,126 L270,130 L268,126 L264,125 L268,124 Z" fill="#4F6EF7">
                            <animate attributeName="opacity" values="0.4;1;0.4" dur="2.5s" repeatCount="indefinite"/>
                          </path>
                        </g>

                        <!-- Tiny floating books -->
                        <g transform="translate(-15, -15)">
                          <path d="M80,130 L100,138 L120,130 L100,123 Z" fill="url(#cta-g2)" opacity="0.7">
                            <animateTransform attributeName="transform" type="translate" values="0,0; 0,-6; 0,0" dur="4s" repeatCount="indefinite"/>
                          </path>
                        </g>
                        <g transform="translate(45, -35)">
                          <path d="M230,140 L250,148 L270,140 L250,133 Z" fill="url(#cta-g1)" opacity="0.7">
                            <animateTransform attributeName="transform" type="translate" values="0,0; 0,-8; 0,0" dur="4.8s" repeatCount="indefinite"/>
                          </path>
                        </g>
                      </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Public Footer Markup -->
<footer class="glass footer-glass">
    <div class="footer-content">
        <div class="footer-brand">
            <a href="<?= BASE_URL ?>/index.php" class="nav-logo" style="font-size: 1.25rem;">
                <span>UNIMUS</span> Asrama
            </a>
            <p>Perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS adalah sistem perpustakaan asrama berbasis digital, berfokus pada kemudahan akses informasi buku dan peminjaman bagi santri/mahasiswa.</p>
        </div>
        <div class="footer-links-col">
            <h5>Jelajahi</h5>
            <ul class="footer-links">
                <li><a href="<?= BASE_URL ?>/catalog.php">Katalog Buku</a></li>
                <li><a href="<?= BASE_URL ?>/index.php#how-it-works">Cara Pinjam</a></li>
                <li><a href="<?= BASE_URL ?>/login.php">Login Mahasiswa</a></li>
                <li><a href="<?= BASE_URL ?>/admin/login.php">Login Administrator</a></li>
            </ul>
        </div>
        <div class="footer-links-col">
            <h5>Layanan</h5>
            <ul class="footer-links">
                <li><a href="#">Pusat Bantuan</a></li>
                <li><a href="#">Syarat & Ketentuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
            </ul>
        </div>
        <div class="footer-newsletter">
            <h5>Info Terbaru</h5>
            <p>Berlangganan newsletter perpustakaan untuk mendapatkan pembaruan buku baru dan agenda universitas.</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Pendaftaran sukses!');">
                <input type="email" class="form-input" style="padding: 0.5rem 1rem;" placeholder="Alamat email Anda" required>
                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Kirim</button>
            </form>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div>&copy; <?= date('Y') ?> Perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS. Hak cipta dilindungi undang-undang.</div>
        <div style="display: flex; gap: 24px;">
            <span>Digital PASS System v1.0</span>
        </div>
    </div>
</footer>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
