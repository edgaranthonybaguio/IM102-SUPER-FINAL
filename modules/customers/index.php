<?php
include '../../includes/config.php';
include '../../includes/auth.php';

$result = $conn->query("SELECT * FROM customers ORDER BY name");

$title = 'Customers';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Customers</h2>
        <a href="<?= BASE_URL ?>/modules/customers/create.php" class="button">Add Customer</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['contact'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['address'] ?? '') ?></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td class="action-links">
                            <a href="<?= BASE_URL ?>/modules/customers/edit.php?id=<?= $row['id'] ?>">Edit</a>
                            <a href="<?= BASE_URL ?>/modules/customers/delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this customer and all their orders?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>