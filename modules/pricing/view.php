<?php
include '../../includes/config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM pricing WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<h2>View Pricing</h2>
<p>Service: <?= htmlspecialchars($data['service_name']) ?></p>
<p>Price/kg: <?= $data['price_per_kg'] ?></p>