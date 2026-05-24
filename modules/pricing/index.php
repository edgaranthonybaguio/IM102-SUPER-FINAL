<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$result = $conn->query("SELECT * FROM pricing ORDER BY service_name");

$title = 'Pricing';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
    <h2 style="margin: 0;">Service Pricing</h2>
    <a href="<?= BASE_URL ?>/modules/pricing/create.php" class="button">Add New Service</a>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Service</th>
                <th>Price per kg</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td>₱<?= number_format($row['price_per_kg'], 2) ?></td>
                    <td class="action-links">
                        <a href="<?= BASE_URL ?>/modules/pricing/view.php?id=<?= $row['id'] ?>">View</a>
                        <a href="<?= BASE_URL ?>/modules/pricing/edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="<?= BASE_URL ?>/modules/pricing/delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this service?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
