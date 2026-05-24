<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM pricing WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('CSRF Error');
    }

    $name = trim($_POST['service_name'] ?? '');
    $price = (float)($_POST['price_per_kg'] ?? 0);

    if ($name !== '' && $price > 0) {
        $stmt = $conn->prepare("UPDATE pricing SET service_name=?, price_per_kg=? WHERE id=?");
        $stmt->bind_param("sdi", $name, $price, $id);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }

    $error = 'Please enter a valid service name and price.';
}

$title = 'Edit Service Pricing';
include '../../includes/header.php';
?>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Edit Service</h2>
        <a href="<?= BASE_URL ?>/modules/pricing/index.php" class="button secondary">Back to Pricing</a>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field(); ?>

        <label for="service_name">Service Name</label>
        <input type="text" id="service_name" name="service_name" value="<?= htmlspecialchars($data['service_name'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="price_per_kg">Price per kg</label>
        <input type="number" id="price_per_kg" name="price_per_kg" step="0.01" value="<?= htmlspecialchars($data['price_per_kg'], ENT_QUOTES, 'UTF-8') ?>" required>

        <div class="form-actions">
            <button type="submit">Update Service</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>