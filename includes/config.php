<?php
$conn = new mysqli("localhost", "root", "", "laundry_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Update this if you move the project folder under htdocs
if (!defined('BASE_URL')) {
    define('BASE_URL', '/IM1O2_FINAL-main');
}
?>