<?php
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'classes/RealEstateDatabase.php';

requireRole(['agent']);

$db         = new RealEstateDatabase();
$propertyId = (int)($_GET['id'] ?? $_POST['propertyId'] ?? 0);
$property   = $db->getPropertyById($propertyId);
$message    = '';
$success    = false;

if (!$property || $property['agentId'] !== (int)$_SESSION['user']['userId']) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $db->deleteProperty($propertyId);
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $title        = trim($_POST['title']        ?? '');
    $propertyType = trim($_POST['propertyType'] ?? '');
    $address      = trim($_POST['address']      ?? '');
    $city         = trim($_POST['city']         ?? '');
    $price        = (float)($_POST['price']     ?? 0);
    $status       = $_POST['status']            ?? 'available';

    if ($title && $propertyType && $address && $city && $price > 0) {
        $db->updateProperty($propertyId, $title, $propertyType, $address, $city, $price, $status);
        $success  = true;
        $message  = 'Property updated successfully.';
        $property = $db->getPropertyById($propertyId);
    } else {
        $message = 'Please fill in all fields.';
    }
}
?>
<?php include 'includes/header.php'; ?>
<h2>Edit Property</h2>

<?php if ($message): ?>
    <p class="<?= $success ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<div class="card">
    <h3>Edit Listing</h3>
    <form method="POST">
        <input type="hidden" name="propertyId" value="<?= $propertyId ?>">

        <label>Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($property['title']) ?>" required>

        <label>Property Type</label>
        <select name="propertyType" required>
            <?php foreach (['House','Apartment','Condo','Townhouse','Studio','Commercial'] as $t): ?>
                <option value="<?= $t ?>" <?= ($property['propertyType'] === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($property['address']) ?>" required>

        <label>City</label>
        <input type="text" name="city" value="<?= htmlspecialchars($property['city']) ?>" required>

        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($property['price']) ?>" required>

        <label>Status</label>
        <select name="status">
            <option value="available" <?= ($property['status'] === 'available') ? 'selected' : '' ?>>Available</option>
            <option value="sold"      <?= ($property['status'] === 'sold')      ? 'selected' : '' ?>>Sold</option>
            <option value="rented"    <?= ($property['status'] === 'rented')    ? 'selected' : '' ?>>Rented</option>
        </select>

        <button type="submit" name="update">Save Changes</button>
    </form>
</div>

<div class="card">
    <h3>Delete Listing</h3>
    <p>Permanently delete this property and all its related inquiries, favorites, and transactions.</p>
    <form method="POST" onsubmit="return confirm('Are you sure? This cannot be undone.')">
        <input type="hidden" name="propertyId" value="<?= $propertyId ?>">
        <button type="submit" name="delete" style="background:#B71C1C;">Delete Property</button>
    </form>
</div>

<p><a href="dashboard.php">&larr; Back to Dashboard</a></p>

<?php include 'includes/footer.php'; ?>
