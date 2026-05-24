<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$orders = $conn->query("SELECT id FROM orders ORDER BY id DESC");
$hasOrders = ($orders && $orders->num_rows > 0);
$error = '';

$paymentMethodColumn = $conn->query("SHOW COLUMNS FROM payments LIKE 'payment_method'");
if ($paymentMethodColumn && $paymentMethodColumn->num_rows === 0) {
    $conn->query("ALTER TABLE payments ADD COLUMN payment_method VARCHAR(50) NOT NULL DEFAULT 'GCash' AFTER amount");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('CSRF Error');
    }

    $order = (int)($_POST['order_id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $payment_method = trim($_POST['payment_method'] ?? '');
    $validMethods = ['GCash', 'Cash on Delivery'];

    if ($order > 0 && $amount > 0 && in_array($payment_method, $validMethods, true)) {
        $stmt = $conn->prepare("INSERT INTO payments (order_id, amount, payment_method) VALUES (?,?,?)");
        $stmt->bind_param('ids', $order, $amount, $payment_method);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }

    $error = 'Please select an order, amount, and payment method.';
}

$title = 'Add Payment';
include '../../includes/header.php';
?>

<div>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($hasOrders): ?>
    <form method="POST" action="<?= BASE_URL ?>/modules/payments/create.php">
        <?= csrf_field() ?>
        <label for="order_id">Order</label>
        <select id="order_id" name="order_id" required>
            <option value="">Select order</option>
            <?php while ($o = $orders->fetch_assoc()): ?>
                <option value="<?= $o['id'] ?>">Order #<?= $o['id'] ?></option>
            <?php endwhile; ?>
        </select>

        <label for="amount">Amount</label>
        <input type="number" id="amount" name="amount" step="0.01" placeholder="Amount" required>

        <label for="payment_method">Payment Method</label>
        <select id="payment_method" name="payment_method" required>
            <option value="">Select method</option>
            <option value="GCash">GCash</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
        </select>

        <div class="form-actions">
            <button type="submit">Save</button>
        </div>
    </form>
    <?php else: ?>
        <div class="error">No orders found. Please <a href="<?= BASE_URL ?>/modules/orders/create.php">create an order</a> first.</div>
        <div style="margin-top: 12px;"><a href="<?= BASE_URL ?>/modules/orders/create.php" class="button">Create Order</a></div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
