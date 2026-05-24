<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT payments.*, orders.id as order_id FROM payments JOIN orders ON payments.order_id = orders.id WHERE payments.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header('Location: index.php');
    exit;
}

$title = 'Payment Details';
include '../../includes/header.php';
?>

<div>
    <p><strong>Payment ID:</strong> <?= htmlspecialchars($data['id']) ?></p>
    <p><strong>Order:</strong> #<?= htmlspecialchars($data['order_id']) ?></p>
    <p><strong>Amount:</strong> <?= htmlspecialchars($data['amount']) ?></p>
    <p><strong>Payment Method:</strong> <?= htmlspecialchars($data['payment_method'] ?? 'N/A') ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($data['payment_date']) ?></p>
    <p><a href="<?= BASE_URL ?>/modules/payments/index.php">Back to payments</a></p>
</div>

<?php include '../../includes/footer.php'; ?>
