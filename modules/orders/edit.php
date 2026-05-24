<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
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

    $weight = (float)($_POST['weight'] ?? 0);
    $pricing_id = (int)($_POST['pricing_id'] ?? 0);
    $status = $_POST['status'] ?? $data['status'];
    $allowed = ['pending', 'washing', 'drying', 'ready', 'claimed'];

    if ($weight <= 0 || $pricing_id <= 0 || !in_array($status, $allowed, true)) {
        $error = 'Please fill out the form correctly.';
    } else {
        $priceRow = $conn->prepare("SELECT price_per_kg FROM pricing WHERE id = ?");
        $priceRow->bind_param('i', $pricing_id);
        $priceRow->execute();
        $priceResult = $priceRow->get_result()->fetch_assoc();
        $unitPrice = $priceResult['price_per_kg'] ?? 0;
        $total = $weight * $unitPrice;

        $update = $conn->prepare("UPDATE orders SET pricing_id = ?, weight = ?, total_price = ?, status = ? WHERE id = ?");
        $update->bind_param('idssi', $pricing_id, $weight, $total, $status, $id);
        $update->execute();
        header('Location: view.php?id=' . $id);
        exit;
    }
}

$pricing = $conn->query("SELECT id, service_name FROM pricing ORDER BY service_name");

$title = 'Edit Order';
include '../../includes/header.php';
?>

<div>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/modules/orders/edit.php?id=<?= $id ?>">
        <?= csrf_field() ?>
        <label for="pricing_id">Service</label>
        <select id="pricing_id" name="pricing_id" required>
            <?php while ($row = $pricing->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" <?= $row['id'] === (int)$data['pricing_id'] ? 'selected' : '' ?>><?= htmlspecialchars($row['service_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="weight">Weight (kg)</label>
        <input type="number" id="weight" name="weight" step="0.01" value="<?= htmlspecialchars($data['weight']) ?>" required>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <?php foreach (['pending', 'washing', 'drying', 'ready', 'claimed'] as $statusOption): ?>
                <option value="<?= $statusOption ?>" <?= $statusOption === $data['status'] ? 'selected' : '' ?>><?= ucfirst($statusOption) ?></option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button type="submit">Save Changes</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
