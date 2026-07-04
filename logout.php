<?php
// UniLib Logout Script

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// Unset user sessions
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

// If we want to completely destroy the session data on server
// but keep the session ID for displaying the toast:
// We can set the flash message first, redirect, and the session remains active but without user info.
set_flash('success', 'Berhasil keluar. Semoga hari Anda menyenangkan!');

redirect('index.php');
