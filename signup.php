<?php
include 'includes/config.php';
include 'includes/functions.php';
include 'includes/csrf.php';
include 'includes/validate.php';

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        // basic validation
        if ($name === '' || $email === '' || $password === '' || $confirm === '') {
            $error = 'All fields are required.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } elseif ($v = validate_password($password)) {
            $error = $v;
        } elseif ($v = validate_email($email)) {
            $error = $v;
        } else {
            // check existing email
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->fetch_assoc()) {
                $error = 'Email already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?, 'staff')");
                $ins->bind_param('sss', $name, $email, $hash);
                $ins->execute();
                set_flash('success', 'Account created. You can now log in.');
                header('Location: ' . BASE_URL . '/login.php');
                exit;
            }
        }
    }
}

$title = 'Sign Up';
include 'includes/header.php';
?>

<div>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/signup.php">
        <?= csrf_field(); ?>
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="At least 8 characters">

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <div class="form-actions">
            <button type="submit">Create Account</button>
        </div>
    </form>

    <p style="margin-top:16px;">Already have an account? <a href="<?= BASE_URL ?>/login.php">Log in</a></p>
</div>

<?php include 'includes/footer.php'; ?>
