<?php include 'includes/header.php'; ?>
<h2>Welcome to the Real Estate Agency Portal</h2>
<p>Browse property listings, connect with agents, and manage your real estate transactions.</p>

<div class="card">
    <h3>Project Roles</h3>
    <ul style="margin-left:1.25rem; margin-top:0.5rem;">
        <li style="margin-bottom:0.35rem;"><strong>Agent:</strong> add and manage property listings</li>
        <li style="margin-bottom:0.35rem;"><strong>Buyer:</strong> browse properties and submit inquiries</li>
        <li style="margin-bottom:0.35rem;"><strong>Renter:</strong> browse properties and submit inquiries</li>
    </ul>
</div>

<div class="card">
    <h3>Get Started</h3>
    <?php if (isset($_SESSION['user'])): ?>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user']['userName']) ?></strong>!
           <a href="dashboard.php">Go to your dashboard</a> or <a href="properties.php">browse properties</a>.</p>
    <?php else: ?>
        <p><a href="register.php">Register</a> for an account or <a href="login.php">log in</a> to get started.</p>
        <p><a href="properties.php">Browse Properties</a> &mdash; no account required.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
