<?php
include 'includes/config.php';
include 'includes/functions.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email !== '' && $password !== '') {
        $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }
    }

    $error = 'Invalid email or password.';
}

$title = 'Login';
include 'includes/header.php';
?>

<div>
    <p style="color: #5a6576; margin-bottom: 18px;">Demo accounts: admin@gmail.com / admin123 or staff@gmail.com / staff123</p>
    <?php if ($msg = get_flash('success')): ?>
        <p style="color: #22863a; font-weight: 600; margin-bottom: 18px;"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="error" style="color: #d63447; font-weight: 600; margin-bottom: 18px;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login.php">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Email" required autofocus value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required>

        <div class="form-actions">
            <button type="submit">Log in</button>
        </div>
    </form>
        <p style="margin-top:16px;">Don't have an account? <a href="<?= BASE_URL ?>/signup.php">Sign up</a></p>
</div>

<?php include 'includes/footer.php'; ?>
