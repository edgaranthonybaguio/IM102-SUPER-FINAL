<?php

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Escape output (XSS protection)
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Check role
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Flash message (success/error)
function set_flash($key, $message) {
    $_SESSION[$key] = $message;
}

function get_flash($key) {
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

// Generate order total
function calculate_price($weight, $price_per_kg) {
    return $weight * $price_per_kg;
}

// Format currency
function format_money($amount) {
    return "₱" . number_format($amount, 2);
}

// Pagination helper (basic)
function paginate($total, $per_page, $current_page) {
    $total_pages = ceil($total / $per_page);
    return [
        'total_pages' => $total_pages,
        'current_page' => $current_page
    ];
}