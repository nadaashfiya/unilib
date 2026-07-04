<?php
// UniLib System Core Helper Functions

require_once __DIR__ . '/../config/config.php';

/**
 * Escapes HTML characters for safe rendering to prevent XSS.
 *
 * @param string|null $value
 * @return string
 */
function e($value) {
    if ($value === null) return '';
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirects user to a specified URL and terminates execution.
 *
 * @param string $url
 * @return void
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Generates a cryptographically secure CSRF token if one does not exist in session,
 * and returns it.
 *
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifies if the provided CSRF token matches the session token.
 *
 * @param string|null $token
 * @return bool
 */
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generates an HTML input element containing the current CSRF token.
 *
 * @return string
 */
function csrf_input() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Checks if a user is logged in.
 *
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Checks if an administrator is logged in.
 *
 * @return bool
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Sanitize raw user input.
 *
 * @param string $data
 * @return string
 */
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

/**
 * Helper to display values in currency format (IDR) in JetBrains Mono.
 *
 * @param float|int $amount
 * @return string
 */
function format_idr($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format date nicely in JetBrains Mono
 *
 * @param string $dateStr
 * @param string $format
 * @return string
 */
function format_date($dateStr, $format = 'd M Y') {
    if (!$dateStr) return '-';
    $time = strtotime($dateStr);
    return date($format, $time);
}

/**
 * Guards user pages. Redirects guests to login page.
 *
 * @return void
 */
function require_login() {
    if (!is_logged_in()) {
        require_once __DIR__ . '/flash.php';
        set_flash('warning', 'Please log in to access this page.');
        redirect(BASE_URL . '/login.php');
    }
}

/**
 * Guards admin pages. Redirects non-admins to admin login.
 *
 * @return void
 */
function require_admin() {
    if (!is_admin_logged_in()) {
        require_once __DIR__ . '/flash.php';
        set_flash('error', 'Administrator privileges required.');
        redirect(BASE_URL . '/admin/login.php');
    }
}

/**
 * Recalculates and updates accrued fines for a student's active overdue loans.
 * Calculates fine based on days exceeded since due date times settings fine rate.
 *
 * @param int $userId
 * @param PDO $pdo
 * @return void
 */
function update_and_calculate_fines($userId, $pdo) {
    try {
        // Fetch settings
        $settingsStmt = $pdo->query("SELECT fine_per_day FROM settings WHERE id = 1");
        $settings = $settingsStmt->fetch();
        $finePerDay = $settings ? (float)$settings['fine_per_day'] : 1000.00;

        // Fetch active loans that are past their due date
        $stmt = $pdo->prepare("
            SELECT id, due_date 
            FROM loans 
            WHERE user_id = ? 
              AND status IN ('borrowed', 'overdue') 
              AND due_date < CURRENT_DATE()
        ");
        $stmt->execute([$userId]);
        $overdueLoans = $stmt->fetchAll();

        if (!empty($overdueLoans)) {
            $updateStmt = $pdo->prepare("
                UPDATE loans 
                SET status = 'overdue', fine_amount = ? 
                WHERE id = ?
            ");
            
            $today = new DateTime();
            
            foreach ($overdueLoans as $loan) {
                $dueDate = new DateTime($loan['due_date']);
                $diff = $today->diff($dueDate);
                $days = $diff->days; // positive integer representation of difference
                
                if ($days > 0) {
                    $fine = $days * $finePerDay;
                    $updateStmt->execute([$fine, $loan['id']]);
                }
            }
        }
    } catch (PDOException $e) {
        error_log("Failed to update dynamic fines: " . $e->getMessage());
    }
}

/**
 * Update and calculate fines for ALL users/loans in the system in real-time.
 *
 * @param PDO $pdo
 * @return void
 */
function update_all_loans_and_fines($pdo) {
    try {
        // Fetch settings
        $settingsStmt = $pdo->query("SELECT fine_per_day FROM settings WHERE id = 1");
        $settings = $settingsStmt->fetch();
        $finePerDay = $settings ? (float)$settings['fine_per_day'] : 1000.00;

        // Fetch ALL active loans that are past their due date
        $stmt = $pdo->query("
            SELECT id, due_date 
            FROM loans 
            WHERE status IN ('borrowed', 'overdue') 
              AND due_date < CURRENT_DATE()
        ");
        $overdueLoans = $stmt->fetchAll();

        if (!empty($overdueLoans)) {
            $updateStmt = $pdo->prepare("
                UPDATE loans 
                SET status = 'overdue', fine_amount = ? 
                WHERE id = ?
            ");
            
            $today = new DateTime();
            
            foreach ($overdueLoans as $loan) {
                $dueDate = new DateTime($loan['due_date']);
                $diff = $today->diff($dueDate);
                $days = $diff->days; // positive integer representation of difference
                
                if ($days > 0) {
                    $fine = $days * $finePerDay;
                    $updateStmt->execute([$fine, $loan['id']]);
                }
            }
        }
    } catch (PDOException $e) {
        error_log("Failed to update all dynamic fines: " . $e->getMessage());
    }
}

