<?php
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'classes/RealEstateDatabase.php';

requireRole(['buyer', 'renter']);

$db      = new RealEstateDatabase();
$userId  = (int)$_SESSION['user']['userId'];
$details = $db->getUserDetails($userId);
$favs    = $details['favorites'] ?? [];

// Handle remove
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $db->removeFavorite($userId, (int)$_POST['remove_id']);
    header('Location: favorites.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<h2>My Favorites</h2>

<?php if (empty($favs)): ?>
    <p>You haven't saved any properties yet. <a href="properties.php">Browse listings.</a></p>
<?php else: ?>
    <?php foreach ($favs as $f): ?>
        <div class="card">
            <h3><?= htmlspecialchars($f['propertyTitle']) ?></h3>
            <p><strong>City:</strong> <?= htmlspecialchars($f['city']) ?></p>
            <p><strong>Price:</strong> $<?= number_format($f['price'], 2) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($f['status']) ?></p>
            <a href="property_details.php?id=<?= $f['propertyId'] ?>">View Details</a>
            &nbsp;
            <form method="POST" style="display:inline;">
                <input type="hidden" name="remove_id" value="<?= $f['propertyId'] ?>">
                <button type="submit" onclick="return confirm('Remove from favorites?')">Remove</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
