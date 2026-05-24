<?php
include '../../includes/config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM pricing WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");