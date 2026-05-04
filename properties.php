<?php
require_once 'config/config.php';
require_once 'classes/RealEstateDatabase.php';

$db = new RealEstateDatabase();

$cityFilter  = trim($_GET['city']     ?? '');
$minPrice    = trim($_GET['minPrice'] ?? '');
$maxPrice    = trim($_GET['maxPrice'] ?? '');

$properties  = $db->searchProperties($cityFilter, $minPrice, $maxPrice);
$cities      = $db->getAllCities();
?>
<?php include 'includes/header.php'; ?>
<h2>Property Listings</h2>

<form method="GET" class="filter-bar">
    <div>
        <label for="city">City</label>
        <select id="city" name="city">
            <option value="">All Cities</option>
            <?php foreach ($cities as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= ($c === $cityFilter) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="minPrice">Min Price ($)</label>
        <input type="number" id="minPrice" name="minPrice" value="<?= htmlspecialchars($minPrice) ?>" placeholder="0" style="max-width:140px;">
    </div>
    <div>
        <label for="maxPrice">Max Price ($)</label>
        <input type="number" id="maxPrice" name="maxPrice" value="<?= htmlspecialchars($maxPrice) ?>" placeholder="Any" style="max-width:140px;">
    </div>
    <button type="submit">Search</button>
    <?php if ($cityFilter || $minPrice || $maxPrice): ?>
        <a href="properties.php">Clear</a>
    <?php endif; ?>
</form>

<?php if (empty($properties)): ?>
    <p>No properties found matching your search.</p>
<?php else: ?>
    <p style="color:var(--muted);font-size:0.88rem;margin-bottom:1rem;"><?= count($properties) ?> propert<?= count($properties) === 1 ? 'y' : 'ies' ?> found</p>
    <div class="property-list">
        <?php foreach ($properties as $property):
            $statusClass = 'status-' . $property['status'];
            $priceLabel  = $property['price'] < 10000
                ? '$' . number_format($property['price'], 0) . '/mo'
                : '$' . number_format($property['price'], 0);
        ?>
            <div class="property-card">
                <?php if (!empty($property['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($property['image']) ?>" alt="Property Image" style="width:100%;max-height:200px;object-fit:cover;border-radius:6px;margin-bottom:0.75rem;">
                <?php endif; ?>
                <h3><?= htmlspecialchars($property['title']) ?></h3>
                <span class="status <?= $statusClass ?>"><?= htmlspecialchars($property['status']) ?></span>
                <p class="price"><?= $priceLabel ?></p>
                <p><strong>Type:</strong> <?= htmlspecialchars($property['propertyType']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($property['address']) ?></p>
                <p><strong>City:</strong> <?= htmlspecialchars($property['city']) ?></p>
                <p><strong>Agent:</strong> <?= htmlspecialchars($property['agentName']) ?></p>
                <a href="property_details.php?id=<?= (int)$property['propertyId'] ?>">View Details &rarr;</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
