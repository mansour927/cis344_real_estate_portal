<?php
require_once 'config/config.php';
require_once 'classes/RealEstateDatabase.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new RealEstateDatabase();

    $userName    = trim($_POST['userName']    ?? '');
    $contactInfo = trim($_POST['contactInfo'] ?? '');
    $password    = $_POST['password']         ?? '';
    $userType    = $_POST['userType']         ?? '';

    if ($userName && $contactInfo && $password && $userType) {

        // Check if username already exists before inserting
        if ($db->usernameExists($userName)) {
            $message = 'That username is already taken. Please choose another.';
        } else {
            // Implement password hashing using PASSWORD_DEFAULT (bcrypt)
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $db->addUser($userName, $contactInfo, $passwordHash, $userType);
                $message = 'Registration successful. You may now <a href="login.php">log in</a>.';
            } catch (Throwable $e) {
                $message = 'Error: ' . $e->getMessage();
            }
        }

    } else {
        $message = 'Please fill in all fields.';
    }
}
?>
<?php include 'includes/header.php'; ?>
<h2>Register</h2>
<?php if ($message): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="userName" value="<?= htmlspecialchars($_POST['userName'] ?? '') ?>" required>

    <label>Contact Info</label>
    <input type="text" name="contactInfo" value="<?= htmlspecialchars($_POST['contactInfo'] ?? '') ?>" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>User Type</label>
    <select name="userType" required>
        <option value="">Select role</option>
        <option value="agent"  <?= (($_POST['userType'] ?? '') === 'agent')  ? 'selected' : '' ?>>Agent</option>
        <option value="buyer"  <?= (($_POST['userType'] ?? '') === 'buyer')  ? 'selected' : '' ?>>Buyer</option>
        <option value="renter" <?= (($_POST['userType'] ?? '') === 'renter') ? 'selected' : '' ?>>Renter</option>
    </select>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a>.</p>

<?php include 'includes/footer.php'; ?>
