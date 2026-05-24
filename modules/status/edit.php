<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

if ($_POST) {

    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $id = $_POST['id'];
    $status = $_POST['status'];

    // ✅ VALID STATUS LIST (important for validation)
    $allowed = ['pending','washing','drying','ready','claimed'];

    if (!in_array($status, $allowed)) {
        die("Invalid status value");
    }

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: index.php");
}