<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('CSRF Error');
    }

    $name = trim($_POST['service_name'] ?? '');
    $price = (float)($_POST['price_per_kg'] ?? 0);

    if ($name !== '' && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO pricing (service_name, price_per_kg) VALUES (?,?)");
        $stmt->bind_param("sd", $name, $price);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }

    $error = 'Please enter a valid service name and price.';
}

$title = 'Add Pricing Service';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Add New Service</h2>
        <a href="<?= BASE_URL ?>/modules/pricing/index.php" class="button secondary">Back to Pricing</a>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field(); ?>

        <label for="service_name">Service Name</label>
        <input type="text" id="service_name" name="service_name" placeholder="Service Name" required>

        <label for="price_per_kg">Price per kg</label>
        <input type="number" id="price_per_kg" name="price_per_kg" step="0.01" placeholder="Price/kg" required>

        <div class="form-actions">
            <button type="submit">Add Service</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>