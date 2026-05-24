<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name !== '') {
        $update = $conn->prepare("UPDATE customers SET name = ?, contact = ?, address = ? WHERE id = ?");
        $update->bind_param('sssi', $name, $contact, $address, $id);
        $update->execute();
        header('Location: index.php');
        exit;
    }

    $error = 'Please enter a customer name.';
}

$title = 'Edit Customer';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Edit Customer</h2>
        <a href="<?= BASE_URL ?>/modules/customers/index.php" class="button secondary">Back to Customers</a>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>
        <label for="name">Customer Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="contact">Contact</label>
        <input type="text" id="contact" name="contact" value="<?= htmlspecialchars($data['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <label for="address">Address</label>
        <textarea id="address" name="address"><?= htmlspecialchars($data['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <div class="form-actions">
            <button type="submit">Update Customer</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>