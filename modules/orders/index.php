<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$result = $conn->query("SELECT orders.*, customers.name AS customer_name, pricing.service_name FROM orders LEFT JOIN customers ON orders.customer_id = customers.id LEFT JOIN pricing ON orders.pricing_id = pricing.id ORDER BY orders.created_at DESC");

$title = 'Orders';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
    <h2 style="margin: 0;">Orders</h2>
    <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
        <a href="<?= BASE_URL ?>/modules/customers/index.php" class="button secondary">Customers</a>
        <a href="<?= BASE_URL ?>/modules/orders/create.php" class="button">New Order</a>
    </div>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Weight</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['customer_name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['service_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['weight']) ?> kg</td>
                    <td>₱<?= number_format($row['total_price'], 2) ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    <td class="action-links">
                        <a href="<?= BASE_URL ?>/modules/orders/view.php?id=<?= $row['id'] ?>">View</a>
                        <a href="<?= BASE_URL ?>/modules/orders/edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="<?= BASE_URL ?>/modules/orders/delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this order?');">Delete</a>
                        <?php if (!empty($row['customer_id'])): ?>
                            <a href="<?= BASE_URL ?>/modules/customers/edit.php?id=<?= $row['customer_id'] ?>">Edit Customer</a>
                            <a href="<?= BASE_URL ?>/modules/customers/delete.php?id=<?= $row['customer_id'] ?>" class="delete" onclick="return confirm('Delete this customer and all their orders?');">Delete Customer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
