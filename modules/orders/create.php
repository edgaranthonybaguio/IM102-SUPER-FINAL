<?php
include '../../includes/config.php';
include '../../includes/auth.php';
include '../../includes/csrf.php';

$customers = $conn->query("SELECT id, name FROM customers ORDER BY name");
$pricing = $conn->query("SELECT id, service_name, price_per_kg FROM pricing ORDER BY service_name");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $formType = $_POST['form_type'] ?? 'order';

    if ($formType === 'pricing') {
        $service_name = trim($_POST['service_name'] ?? '');
        $price_per_kg = (float)($_POST['price_per_kg'] ?? 0);

        if ($service_name !== '' && $price_per_kg > 0) {
            $stmt = $conn->prepare("INSERT INTO pricing (service_name, price_per_kg) VALUES (?,?)");
            $stmt->bind_param('sd', $service_name, $price_per_kg);
            $stmt->execute();
            header('Location: create.php?added=service');
            exit;
        }

        $error = 'Please enter a valid service name and price.';
    } else {
        $customer_name = trim($_POST['customer_name'] ?? '');
        $pricing_id = (int)($_POST['pricing_id'] ?? 0);
        $weight = (float)($_POST['weight'] ?? 0);

        if ($customer_name !== '' && $pricing_id > 0 && $weight > 0) {
            $customerStmt = $conn->prepare("SELECT id FROM customers WHERE name = ? LIMIT 1");
            $customerStmt->bind_param('s', $customer_name);
            $customerStmt->execute();
            $customerResult = $customerStmt->get_result();

            if ($customerRow = $customerResult->fetch_assoc()) {
                $customer_id = $customerRow['id'];
            } else {
                $insertCustomer = $conn->prepare("INSERT INTO customers (name) VALUES (?)");
                $insertCustomer->bind_param('s', $customer_name);
                $insertCustomer->execute();
                $customer_id = $insertCustomer->insert_id;
            }

            $priceRow = $conn->prepare("SELECT price_per_kg FROM pricing WHERE id = ?");
            $priceRow->bind_param('i', $pricing_id);
            $priceRow->execute();
            $priceResult = $priceRow->get_result()->fetch_assoc();
            $pricePerKg = $priceResult['price_per_kg'] ?? 0;
            $total = $weight * $pricePerKg;

            $stmt = $conn->prepare("INSERT INTO orders (customer_id, pricing_id, weight, total_price, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->bind_param('iidd', $customer_id, $pricing_id, $weight, $total);
            $stmt->execute();
            header('Location: index.php');
            exit;
        }

        $error = 'Please enter a customer name and complete all fields correctly.';
    }
}

if (!empty($_GET['added']) && $_GET['added'] === 'service') {
    $success = 'New service has been added successfully.';
}

$title = 'Create Order';
include '../../includes/header.php';
?>

<div>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/modules/orders/create.php">
        <?= csrf_field() ?>
        <label for="customer_name">Customer Name</label>
        <input list="customer_names" id="customer_name" name="customer_name" placeholder="Type customer name" required>
        <datalist id="customer_names">
            <?php while ($row = $customers->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>"></option>
            <?php endwhile; ?>
        </datalist>

        <label for="pricing_id">Pricing</label>
        <select id="pricing_id" name="pricing_id" required>
            <option value="">Select service</option>
            <?php while ($row = $pricing->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" data-price="<?= htmlspecialchars($row['price_per_kg'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($row['service_name']) ?> - <?= htmlspecialchars($row['price_per_kg']) ?> /kg</option>
            <?php endwhile; ?>
        </select>

        <label for="price_per_kg">Price per kg</label>
        <input type="text" id="price_per_kg" value="" readonly placeholder="Select a service to view price">

        <label for="weight">Weight (kg)</label>
        <input type="number" id="weight" name="weight" step="0.01" placeholder="Weight" required>

        <label for="total_price">Estimated Total</label>
        <input type="text" id="total_price" value="" readonly placeholder="Total price will appear here">

        <div class="form-actions">
            <button type="submit">Create Order</button>
        </div>
    </form>
</div>

<div class="page-card">
    <div class="page-header">
        <h2 style="margin: 0;">Add Service Pricing</h2>
        <p class="brand-tagline">Create a new service option without leaving the order page.</p>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/modules/orders/create.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form_type" value="pricing">

        <label for="service_name">Service Name</label>
        <input type="text" id="service_name" name="service_name" placeholder="Service Name" required>

        <label for="service_price_per_kg">Price per kg</label>
        <input type="number" id="service_price_per_kg" name="price_per_kg" step="0.01" placeholder="Price/kg" required>

        <div class="form-actions">
            <button type="submit" class="button secondary">Add Service</button>
        </div>
    </form>
</div>

<script>
(function(){
    const pricingSelect = document.getElementById('pricing_id');
    const weightInput = document.getElementById('weight');
    const priceOutput = document.getElementById('price_per_kg');
    const totalOutput = document.getElementById('total_price');

    function updatePricingInfo() {
        const selected = pricingSelect.selectedOptions[0];
        const price = Number(selected?.dataset?.price || 0);
        const weight = Number(weightInput.value || 0);
        priceOutput.value = price ? price.toFixed(2) + ' /kg' : '';
        totalOutput.value = (price && weight > 0) ? '₱ ' + (price * weight).toFixed(2) : '';
    }

    pricingSelect.addEventListener('change', updatePricingInfo);
    weightInput.addEventListener('input', updatePricingInfo);
})();
</script>

<?php include '../../includes/footer.php'; ?>
