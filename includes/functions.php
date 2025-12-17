<?php
// includes/functions.php

session_start();

/**
 * Escapes string for output to prevent XSS
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirects to a specific location
 */
function redirect($location) {
    header("Location: $location");
    exit;
}

/**
 * Flash message helper
 */
function set_flash_message($name, $message, $type = 'success') {
    $_SESSION['flash'][$name] = [
        'message' => $message,
        'type' => $type
    ];
}

function display_flash_message($name) {
    if (isset($_SESSION['flash'][$name])) {
        $flash = $_SESSION['flash'][$name];
        unset($_SESSION['flash'][$name]);
        return '<div class="alert alert-' . $flash['type'] . '">' . $flash['message'] . '</div>';
    }
    return '';
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require login to access a page
 */
/**
 * Get project image URL with fallback
 */
function get_project_image_url($img) {
    // If it's a valid URL, return it
    if ($img && filter_var($img, FILTER_VALIDATE_URL)) {
        return $img;
    }
    
    // If it's a local file and exists
    if ($img && file_exists(__DIR__ . '/../assets/images/' . $img)) {
        return "assets/images/" . $img;
    }
    
    // Fallback based on context (simple random food image if nothing else)
    // We use reliable Unsplash source or a placeholder service
    return "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400";
}

/**
 * Require login to access a page
 */
function require_login() {
    if (!is_logged_in()) {
        $current_url = urlencode($_SERVER['REQUEST_URI']);
        redirect("login.php?redirect=$current_url");
    }
}
?>
