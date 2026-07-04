<?php
// UniLib System Configuration

// Set default timezone
date_default_timezone_set('Asia/Jakarta');

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'unilib');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Constants
define('SITE_NAME', 'Perpustakaan Asrama K.H. Sahlan Rosjidi UNIMUS');

// Dynamic BASE_URL detection to support local and ngrok external access
if (isset($_SERVER['HTTP_HOST'])) {
    $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $protocol = $isHttps ? 'https' : 'http';
    $baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'];
    define('BASE_URL', $baseUrl);
} else {
    define('BASE_URL', 'http://localhost:8000');
}

// Path Constants
define('BASE_PATH', realpath(__DIR__ . '/../'));
define('UPLOAD_DIR', BASE_PATH . '/assets/uploads/covers/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/covers/');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    // Session security configurations
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    // Secure flag is only active in HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    session_start();
}
