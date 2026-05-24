<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    $loginUrl = defined('BASE_URL') ? BASE_URL . '/login.php' : '/IM1O2_FINAL-main/login.php';
    header('Location: ' . $loginUrl);
    exit();
}
?>