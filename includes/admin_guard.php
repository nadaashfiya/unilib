<?php
// UniLib Administrator Access Guard
// Redirects unauthorized sessions away from administrative endpoints

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/flash.php';

if (!is_admin_logged_in()) {
    set_flash('error', 'Administrator credentials required to access this workspace.');
    redirect(BASE_URL . '/admin/login.php');
}
