<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$result = $conn->query("
    SELECT DATE(created_at) as date, SUM(total_price) as total
    FROM orders
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at) DESC
");

$title = 'Sales Report';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
    <h2 style="margin: 0;">Sales Report</h2>
    <a href="<?= BASE_URL ?>/modules/reports/export.php" class="button">Export CSV</a>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Total Sales</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= date('M d, Y', strtotime($row['date'])) ?></td>
                    <td>₱<?= number_format($row['total'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
