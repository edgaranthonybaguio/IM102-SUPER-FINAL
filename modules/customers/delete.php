<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

header('Location: index.php');
exit;
?>