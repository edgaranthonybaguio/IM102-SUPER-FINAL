<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$title = $title ?? 'CleanWave Laundry Management System';
$baseUrl = defined('BASE_URL') ? BASE_URL : '/IM1O2_FINAL-main';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/style.css">
</head>
<body>
<main class="container">
    <div class="page-card page-header top-banner">
        <div class="site-logo">
            <span class="mark"></span>
            <div>
                <div class="title-small">CleanWave Laundry Management</div>
                <h2 class="page-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="brand-tagline">Modern laundry operations with fast order tracking, clear billing, and reliable reports.</p>
            </div>
        </div>
        <?php if (!empty($_SESSION['user'])): ?>
            <div class="toolbar">
                <a href="<?= $baseUrl ?>/dashboard.php" class="button secondary">Dashboard</a>
                <a href="<?= $baseUrl ?>/logout.php" class="button danger">Logout</a>
            </div>
        <?php endif; ?>
    </div>
