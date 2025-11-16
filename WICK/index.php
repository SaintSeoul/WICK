<?php
require_once 'config.php';
require_once 'session.php';

// Generate placeholder images if they don't exist
if (!file_exists('images/colt-m1911.jpg')) {
    include 'generate_images.php';
}

include 'header.php';
?>

<div class="hero">
    <div class="hero-content">
        <h1>WICK</h1>
        <p>Premium weapons, bulletproof vests, and tactical gear.</p>
        <a href="products.php" class="btn">Browse Products</a>
    </div>
</div>

<div class="categories">
    <div class="category-card">
        <h3>Guns</h3>
        <p>High-caliber firearms for precision work.</p>
        <a href="products.php?category=guns" class="btn">View Guns</a>
    </div>
    <div class="category-card">
        <h3>Bulletproof Vests</h3>
        <p>Protective gear for those who live dangerously.</p>
        <a href="products.php?category=bulletproof_vests" class="btn">View Vests</a>
    </div>
    <div class="category-card">
        <h3>Knives</h3>
        <p>Fine blades for close-quarters work.</p>
        <a href="products.php?category=knives" class="btn">View Knives</a>
    </div>
</div>

<div class="notice">
    <h4>Notice</h4>
    <p>All sales are subject to verification of credentials and purpose. We reserve the right to refuse service to anyone.</p>
    <hr>
    <p>"Be seeing you." - WICK</p>
</div>

<?php include 'footer.php'; ?>