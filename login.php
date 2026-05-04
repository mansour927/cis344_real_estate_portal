<?php
require_once 'config/config.php';
require_once 'classes/RealEstateDatabase.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new RealEstateDatabase();
    $userName = trim($_POST['userName'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = $db->getUserByUsername($userName);

    // Verify password by comparing it with the stored hashed password
    if ($user && password_verify($password, $user['passwordHash'])) {
        // Store only safe user data in session (never store passwordHash)
        $_SESSION['user'] = [
            'userId'   => $user['userId'],
            'userName' => $user['userName'],
            'userType' => $user['userType'],
        ];
        header('Location: dashboard.php');
        exit;
    } else {
        $message = 'Invalid username or password.';
    }
}
?>
<?php include 'includes/header.php'; ?>
<h2>Login</h2>
<?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="userName" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a>.</p>

<?php include 'includes/footer.php'; ?>
