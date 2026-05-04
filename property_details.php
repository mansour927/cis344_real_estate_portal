<?php
require_once 'config/config.php';
require_once 'classes/RealEstateDatabase.php';

$db = new RealEstateDatabase();

$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$property   = $db->getPropertyById($propertyId);

$message = '';

// Handle favorite toggle (buyers/renters only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
    $userId = (int)$_SESSION['user']['userId'];

    if (isset($_POST['add_favorite'])) {
        $added   = $db->addFavorite($userId, $propertyId);
        $message = $added ? 'Added to favorites.' : 'Already in your favorites.';
    }

    if (isset($_POST['remove_favorite'])) {
        $db->removeFavorite($userId, $propertyId);
        $message = 'Removed from favorites.';
    }
}

// Agents see inquiries for their own properties
$inquiries = [];
if (isset($_SESSION['user']) && $_SESSION['user']['userType'] === 'agent' && $property) {
    $inquiries = $db->getInquiriesByProperty($propertyId);
}
?>
<?php include 'includes/header.php'; ?>
<h2>Property Details</h2>

<?php if ($message): ?>
    <p class="success"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if (!$property): ?>
    <p class="error">Property not found.</p>
<?php else: ?>
    <div class="card">
        <h3><?= htmlspecialchars($property['title']) ?></h3>
        <p><strong>Type:</strong> <?= htmlspecialchars($property['propertyType']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($property['address']) ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($property['city']) ?></p>
        <p><strong>Price:</strong> $<?= number_format($property['price'], 2) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($property['status']) ?></p>
        <p><strong>Agent:</strong> <?= htmlspecialchars($property['agentName']) ?></p>
    </div>

    <!-- Buyers / Renters: inquire or save -->
    <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['userType'], ['buyer', 'renter'], true)): ?>
        <?php if ($property['status'] === 'available'): ?>
            <p><a href="submit_inquiry.php?propertyId=<?= (int)$property['propertyId'] ?>">Submit Inquiry</a></p>
        <?php endif; ?>

        <form method="POST" style="display:inline;">
            <button type="submit" name="add_favorite">Save to Favorites</button>
        </form>
        <form method="POST" style="display:inline; margin-left:8px;">
            <button type="submit" name="remove_favorite">Remove from Favorites</button>
        </form>
    <?php endif; ?>

    <!-- Agents: see inquiries for this property -->
    <?php if (!empty($inquiries)): ?>
        <h3>Inquiries for this Property</h3>
        <table>
            <thead>
                <tr>
                    <th>From</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $inq): ?>
                    <tr>
                        <td><?= htmlspecialchars($inq['userName']) ?></td>
                        <td><?= htmlspecialchars($inq['message']) ?></td>
                        <td><?= htmlspecialchars($inq['inquiryDate']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Not logged in -->
    <?php if (!isset($_SESSION['user'])): ?>
        <p><a href="login.php">Log in</a> or <a href="register.php">register</a> to inquire or save this property.</p>
    <?php endif; ?>

<?php endif; ?>

<p><a href="properties.php">&larr; Back to Listings</a></p>

<?php include 'includes/footer.php'; ?>
