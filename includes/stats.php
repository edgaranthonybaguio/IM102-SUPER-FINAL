<?php
header('Content-Type: application/json');
include __DIR__ . '/config.php';
include __DIR__ . '/auth.php';

$result = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$data = $result->fetch_assoc();
$totalOrders = (int)($data['total_orders'] ?? 0);

$custResult = $conn->query("SELECT COUNT(*) as total_customers FROM customers");
 $custData = $custResult->fetch_assoc();
 $totalCustomers = (int)($custData['total_customers'] ?? 0);

echo json_encode(['total_orders' => $totalOrders, 'total_customers' => $totalCustomers]);
