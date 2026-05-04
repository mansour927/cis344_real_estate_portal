<?php
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'classes/RealEstateDatabase.php';

requireRole(['agent']);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new RealEstateDatabase();

    $title        = trim($_POST['title']        ?? '');
    $propertyType = trim($_POST['propertyType'] ?? '');
    $address      = trim($_POST['address']      ?? '');
    $city         = trim($_POST['city']         ?? '');
    $price        = (float)($_POST['price']     ?? 0);
    $status       = $_POST['status']            ?? 'available';
    $agentId      = (int)$_SESSION['user']['userId'];

    if ($title && $propertyType && $address && $city && $price > 0) {
        try {
            $db->addProperty($title, $propertyType, $address, $city, $price, $status, $agentId);
            $message = 'Property added successfully.';
        } catch (Throwable $e) {
            $message = 'Error: ' . $e->getMessage();
        }
    } else {
        $message = 'Please complete all required fields.';
    }
}
?>
<?php include 'includes/header.php'; ?>
<h2>Add Property</h2>
<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>

    <label>Property Type</label>
    <select name="propertyType" required>
        <option value="">Select type</option>
        <?php foreach (['House', 'Apartment', 'Condo', 'Townhouse', 'Studio', 'Commercial'] as $t): ?>
            <option value="<?= $t ?>" <?= (($_POST['propertyType'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select>

    <label>Address</label>
    <input type="text" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required>

    <label>City</label>
    <input type="text" name="city" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" required>

    <label>Price ($)</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>

    <label>Status</label>
    <select name="status">
        <option value="available" <?= (($_POST['status'] ?? 'available') === 'available') ? 'selected' : '' ?>>Available</option>
        <option value="sold"      <?= (($_POST['status'] ?? '') === 'sold')               ? 'selected' : '' ?>>Sold</option>
        <option value="rented"    <?= (($_POST['status'] ?? '') === 'rented')             ? 'selected' : '' ?>>Rented</option>
    </select>

    <button type="submit">Add Property</button>
</form>

<?php include 'includes/footer.php'; ?>
