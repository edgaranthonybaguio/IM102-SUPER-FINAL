<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT orders.*, customers.name AS customer_name, pricing.service_name, pricing.price_per_kg FROM orders LEFT JOIN customers ON orders.customer_id = customers.id LEFT JOIN pricing ON orders.pricing_id = pricing.id WHERE orders.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header('Location: index.php');
    exit;
}

$title = 'Order Details';
include '../../includes/header.php';
?>

<div>
    <p><strong>Order ID:</strong> <?= htmlspecialchars($data['id']) ?></p>
    <p><strong>Customer:</strong> <?= htmlspecialchars($data['customer_name'] ?? 'Unknown') ?></p>
    <p><strong>Service:</strong> <?= htmlspecialchars($data['service_name'] ?? 'N/A') ?></p>
    <p><strong>Weight:</strong> <?= htmlspecialchars($data['weight']) ?> kg</p>
    <p><strong>Total Price:</strong> <?= htmlspecialchars($data['total_price']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($data['status']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($data['created_at']) ?></p>
    <p><a href="<?= BASE_URL ?>/modules/orders/index.php">Back to orders</a></p>
</div>

<?php include '../../includes/footer.php'; ?>
