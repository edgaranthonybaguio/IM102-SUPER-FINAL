<?php
include 'includes/config.php';
include 'includes/auth.php';
include 'includes/csrf.php';
$result = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$data = $result->fetch_assoc();
$totalOrders = $data['total_orders'] ?? 0;

$custResult = $conn->query("SELECT COUNT(*) as total_customers FROM customers");
$custData = $custResult->fetch_assoc();
$totalCustomers = $custData['total_customers'] ?? 0;

$title = 'Dashboard';
include 'includes/header.php';
?>

<div class="page-card dashboard-panel">
    <div class="dashboard-panel-header">
        <div>
            <h2>Dashboard</h2>
            <p class="dashboard-note">A clean overview of active orders, customers, and quick actions.</p>
        </div>
        <button id="openQuickAddButton" type="button" class="button">Quick Add Order</button>
    </div>

    <div class="stats-grid">
        <a href="<?= BASE_URL ?>/modules/orders/index.php" class="stat-card-link">
            <div class="stat-card stat-highlight" id="orders-card">
                <h3>Total Orders</h3>
                <p class="stat-value" id="totalOrdersValue"><?= htmlspecialchars($totalOrders, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </a>

        <a href="<?= BASE_URL ?>/modules/customers/index.php" class="stat-card-link">
            <div class="stat-card stat-highlight" id="customers-card">
                <h3>Total Customers</h3>
                <p class="stat-value" id="totalCustomersValue"><?= htmlspecialchars($totalCustomers, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </a>

        <div class="stat-card quick-links-card">
            <div class="quick-links-title">
                <h3>Quick Links</h3>
                <span class="subtitle">Jump to common pages</span>
            </div>
            <div class="quick-links-grid">
                <a href="<?= BASE_URL ?>/modules/payments/index.php" class="button secondary">Payments</a>
                <a href="<?= BASE_URL ?>/modules/pricing/index.php" class="button secondary">Pricing</a>
                <a href="<?= BASE_URL ?>/modules/status/index.php" class="button secondary">Status</a>
                <a href="<?= BASE_URL ?>/modules/customers/index.php" class="button secondary">Customers</a>
                <a href="<?= BASE_URL ?>/modules/reports/index.php" class="button secondary">Sales Report</a>
            </div>
        </div>
    </div>

<script>
// Poll stats endpoint every 8 seconds and update counts
async function fetchStats() {
    try {
        const res = await fetch('<?= BASE_URL ?>/includes/stats.php', { credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        document.getElementById('totalOrdersValue').textContent = data.total_orders;
        document.getElementById('totalCustomersValue').textContent = data.total_customers;
    } catch (e) {
        // ignore
    }
}
setInterval(fetchStats, 8000);
// initial
fetchStats();
</script>

<!-- Quick Add Order Modal -->
<div id="quickAddModal" class="modal-overlay" style="display:none;">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog">
        <h3 class="modal-title">Quick Add Order</h3>
        <form id="quickAddForm" class="modal-body">
            <?= csrf_field() ?>
            <label for="qa_customer_name">Customer Name</label>
            <input list="customer_names" id="qa_customer_name" name="customer_name" placeholder="Type customer name" required>
            <datalist id="customer_names">
                <?php
                $custList = $conn->query("SELECT name FROM customers ORDER BY name");
                while ($c = $custList->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>"></option>
                <?php endwhile; ?>
            </datalist>

            <label for="qa_pricing">Service</label>
            <select id="qa_pricing" name="pricing_id" required>
                <option value="">Select service</option>
                <?php
                $pricingList = $conn->query("SELECT id, service_name, price_per_kg FROM pricing ORDER BY service_name");
                while ($p = $pricingList->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['service_name']) ?> - <?= htmlspecialchars($p['price_per_kg']) ?> /kg</option>
                <?php endwhile; ?>
            </select>

            <label for="qa_weight">Weight (kg)</label>
            <input type="number" id="qa_weight" name="weight" step="0.01" placeholder="Weight" required>

            <div class="modal-footer">
                <button type="button" id="qa_cancel" class="button secondary">Cancel</button>
                <button type="submit" class="button">Create</button>
            </div>
        </form>
        <div id="qa_message" class="modal-message" style="display:none;"></div>
    </div>
</div>

<script>
// Quick Add modal handlers
const quickAddModal = document.getElementById('quickAddModal');
const quickAddForm = document.getElementById('quickAddForm');
function openQuickAdd() { quickAddModal.style.display = 'flex'; }
function closeQuickAdd() { quickAddModal.style.display = 'none'; document.getElementById('qa_message').style.display='none'; quickAddForm.reset(); }
document.getElementById('qa_cancel').addEventListener('click', closeQuickAdd);

const quickAddButton = document.getElementById('openQuickAddButton');
if (quickAddButton) {
    quickAddButton.addEventListener('click', openQuickAdd);
}

// add Quick Add button next to New Order link if present
const newOrderLink = document.querySelector('a.button[href="<?= BASE_URL ?>/modules/orders/create.php"]');
if (newOrderLink) {
    const modalTrigger = document.createElement('button');
    modalTrigger.type='button';
    modalTrigger.className='button';
    modalTrigger.style.marginLeft='8px';
    modalTrigger.textContent = 'Quick Add Order';
    modalTrigger.addEventListener('click', openQuickAdd);
    newOrderLink.parentNode.insertBefore(modalTrigger, newOrderLink.nextSibling);
}

quickAddForm.addEventListener('submit', async function(e){
    e.preventDefault();
    const formData = new FormData(quickAddForm);
    try {
        const res = await fetch('<?= BASE_URL ?>/modules/orders/quick_create.php', { method: 'POST', body: formData, credentials: 'same-origin' });
        const data = await res.json();
        const msg = document.getElementById('qa_message');
        msg.style.display='block';
        if (data.success) {
            msg.textContent = 'Order created (ID: ' + data.order_id + ').';
            msg.style.color = 'green';
            if (typeof fetchStats === 'function') fetchStats();
            setTimeout(()=>{ closeQuickAdd(); window.location = '<?= BASE_URL ?>/modules/orders/view.php?id=' + data.order_id; }, 1000);
        } else {
            msg.textContent = data.message || 'Error creating order';
            msg.style.color = 'red';
        }
    } catch (err) {
        const msg = document.getElementById('qa_message'); msg.style.display='block'; msg.textContent = 'Network error'; msg.style.color='red';
    }
});
</script>

</div>

<?php include 'includes/footer.php'; ?>