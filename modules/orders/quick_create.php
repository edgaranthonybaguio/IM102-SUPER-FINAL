<?php
header('Content-Type: application/json');
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

$csrf = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($csrf)) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit;
}

$customer_name = trim($_POST['customer_name'] ?? '');
$pricing_id = (int)($_POST['pricing_id'] ?? 0);
$weight = (float)($_POST['weight'] ?? 0);

if ($customer_name === '' || $pricing_id <= 0 || $weight <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please provide customer name, service and weight.']);
    exit;
}

// find or create customer
$customerStmt = $conn->prepare("SELECT id FROM customers WHERE name = ? LIMIT 1");
$customerStmt->bind_param('s', $customer_name);
$customerStmt->execute();
$customerRes = $customerStmt->get_result();
if ($row = $customerRes->fetch_assoc()) {
    $customer_id = $row['id'];
} else {
    $ins = $conn->prepare("INSERT INTO customers (name) VALUES (?)");
    $ins->bind_param('s', $customer_name);
    $ins->execute();
    $customer_id = $ins->insert_id;
}

// get price
$priceRow = $conn->prepare("SELECT price_per_kg FROM pricing WHERE id = ? LIMIT 1");
$priceRow->bind_param('i', $pricing_id);
$priceRow->execute();
$priceRes = $priceRow->get_result()->fetch_assoc();
$pricePerKg = $priceRes['price_per_kg'] ?? 0;
$total = $weight * $pricePerKg;

$stmt = $conn->prepare("INSERT INTO orders (customer_id, pricing_id, weight, total_price, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param('iidd', $customer_id, $pricing_id, $weight, $total);
$ok = $stmt->execute();

if ($ok) {
    echo json_encode(['success' => true, 'order_id' => $stmt->insert_id, 'total' => $total]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create order.']);
}

exit;
