<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$result = $conn->query("
    SELECT orders.*, customers.name 
    FROM orders 
    JOIN customers ON orders.customer_id = customers.id
    ORDER BY orders.created_at DESC
");

$title = 'Order Status Tracking';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Order Status Tracking</h2>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Update Status</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/modules/status/edit.php" style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <select name="status" style="max-width: 160px; flex: 1; min-height: 40px; padding: 8px 12px;">
                                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                                <option value="washing" <?= $row['status'] === 'washing' ? 'selected' : '' ?>>washing</option>
                                <option value="drying" <?= $row['status'] === 'drying' ? 'selected' : '' ?>>drying</option>
                                <option value="ready" <?= $row['status'] === 'ready' ? 'selected' : '' ?>>ready</option>
                                <option value="claimed" <?= $row['status'] === 'claimed' ? 'selected' : '' ?>>claimed</option>
                            </select>
                            <button type="submit" style="max-width: 100px; min-height: 40px; padding: 8px 16px;">Update</button>
                        </form>
                    </td>
                    <td class="action-links">
                        <a href="<?= BASE_URL ?>/modules/status/view.php?id=<?= $row['id'] ?>">View</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>