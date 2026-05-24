<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$id = $_GET['id'];

$stmt = $conn->prepare("
    SELECT orders.*, customers.name 
    FROM orders 
    JOIN customers ON orders.customer_id = customers.id
    WHERE orders.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();
?>

<h2>Order Details</h2>

<p><strong>Order ID:</strong> <?= $data['id'] ?></p>
<p><strong>Customer:</strong> <?= htmlspecialchars($data['name']) ?></p>
<p><strong>Weight:</strong> <?= $data['weight'] ?> kg</p>
<p><strong>Total:</strong> <?= $data['total_price'] ?></p>
<p><strong>Status:</strong> <?= $data['status'] ?></p>
<p><strong>Date:</strong> <?= $data['created_at'] ?></p>