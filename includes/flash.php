<?php
// UniLib Flash Message System (Session Toasts)

/**
 * Sets a flash message to be displayed on the next page load.
 *
 * @param string $type Success, warning, error, or info
 * @param string $message The alert message content
 * @return void
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Renders the flash message as a Javascript toast call if present.
 * Should be called inside the footer or layout.
 *
 * @return void
 */
function display_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        
        $type = htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');
        
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof createToast === 'function') {
                    createToast('" . $type . "', '" . $message . "');
                } else {
                    console.warn('createToast function not found to render flash message.');
                }
            });
        </script>
        ";
    }
}
