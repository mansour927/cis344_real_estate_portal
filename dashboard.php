<?php
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'classes/RealEstateDatabase.php';

requireLogin();

$db      = new RealEstateDatabase();
$user    = $_SESSION['user'];
$details = $db->getUserDetails((int)$user['userId']);

$myListings = [];
if ($user['userType'] === 'agent') {
    $myListings = $db->getPropertiesByAgent((int)$user['userId']);
}
?>
<?php include 'includes/header.php'; ?>
<h2>Dashboard</h2>

<div class="card">
    <p><strong>Welcome:</strong> <?= htmlspecialchars($user['userName']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user['userType']) ?></p>
</div>

<!-- AGENT SECTION -->
<?php if ($user['userType'] === 'agent'): ?>
    <div class="card">
        <h3>Agent Actions</h3>
        <a href="add_property.php">Add Property</a>
    </div>

    <div class="card">
        <h3>My Listings (<?= count($myListings) ?>)</h3>
        <?php if (empty($myListings)): ?>
            <p>You have no listings yet. <a href="add_property.php">Add one now.</a></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Title</th><th>City</th><th>Price</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($myListings as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><?= htmlspecialchars($p['city']) ?></td>
                            <td>$<?= number_format($p['price'], 2) ?></td>
                            <td><?= htmlspecialchars($p['status']) ?></td>
                            <td><a href="property_details.php?id=<?= $p['propertyId'] ?>">View</a> &nbsp; <a href="edit_property.php?id=<?= $p['propertyId'] ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- COMMON: Browse Properties -->
<div class="card">
    <h3>Common Actions</h3>
    <a href="properties.php">Browse Properties</a>
</div>

<!-- My Inquiries -->
<div class="card">
    <h3>My Inquiries (<?= count($details['inquiries'] ?? []) ?>)</h3>
    <?php if (empty($details['inquiries'])): ?>
        <p>No inquiries yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Property</th><th>Message</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($details['inquiries'] as $inq): ?>
                    <tr>
                        <td><a href="property_details.php?id=<?= $inq['propertyId'] ?>"><?= htmlspecialchars($inq['propertyTitle']) ?></a></td>
                        <td><?= htmlspecialchars($inq['message']) ?></td>
                        <td><?= htmlspecialchars($inq['inquiryDate']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- My Favorites (buyers/renters only) -->
<?php if (in_array($user['userType'], ['buyer', 'renter'])): ?>
    <div class="card">
        <h3>My Favorites (<?= count($details['favorites'] ?? []) ?>)</h3>
        <?php if (empty($details['favorites'])): ?>
            <p>No saved properties. <a href="properties.php">Browse now.</a></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Property</th><th>City</th><th>Price</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($details['favorites'] as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['propertyTitle']) ?></td>
                            <td><?= htmlspecialchars($f['city']) ?></td>
                            <td>$<?= number_format($f['price'], 2) ?></td>
                            <td><?= htmlspecialchars($f['status']) ?></td>
                            <td><a href="property_details.php?id=<?= $f['propertyId'] ?>">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- My Transactions -->
<div class="card">
    <h3>My Transactions (<?= count($details['transactions'] ?? []) ?>)</h3>
    <?php if (empty($details['transactions'])): ?>
        <p>No transactions on record.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Property</th><th>Type</th><th>Amount</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($details['transactions'] as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['propertyTitle']) ?></td>
                        <td><?= htmlspecialchars($t['transactionType']) ?></td>
                        <td>$<?= number_format($t['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($t['transactionDate']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
