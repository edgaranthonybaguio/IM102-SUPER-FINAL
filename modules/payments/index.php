<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$result = $conn->query("SELECT payments.*, orders.id as order_id FROM payments JOIN orders ON payments.order_id = orders.id ORDER BY payments.payment_date DESC");

$title = 'Payments';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
    <h2 style="margin: 0;">Payments</h2>
    <a href="<?= BASE_URL ?>/modules/payments/create.php" class="button">Add Payment</a>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Order</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td>#<?= htmlspecialchars($row['order_id']) ?></td>
                    <td>₱<?= number_format($row['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($row['payment_method'] ?? 'N/A') ?></td>
                    <td><?= date('M d, Y', strtotime($row['payment_date'])) ?></td>
                    <td class="action-links">
                        <a href="<?= BASE_URL ?>/modules/payments/view.php?id=<?= $row['id'] ?>">View</a>
                        <a href="<?= BASE_URL ?>/modules/payments/delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this payment?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
