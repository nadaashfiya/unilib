<?php
// UniLib Admin Logout Action Handler

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/flash.php';

// Unset admin session keys
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);

set_flash('success', 'Berhasil keluar dari workspace admin.');
redirect('../../admin/login.php');
