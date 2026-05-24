<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO customers (name, contact, address) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $name, $contact, $address);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }

    $error = 'Please enter a customer name.';
}

$title = 'Add Customer';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Add Customer</h2>
        <a href="<?= BASE_URL ?>/modules/customers/index.php" class="button secondary">Back to Customers</a>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>
        <label for="name">Customer Name</label>
        <input type="text" id="name" name="name" placeholder="Customer Name" required>

        <label for="contact">Contact</label>
        <input type="text" id="contact" name="contact" placeholder="Contact number">

        <label for="address">Address</label>
        <textarea id="address" name="address" placeholder="Address"></textarea>

        <div class="form-actions">
            <button type="submit">Save Customer</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>