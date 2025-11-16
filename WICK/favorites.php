<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Prevent admins from accessing favorites
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    setAlert('Admins cannot shop. Please use a regular user account.', 'error');
    redirect('index.php');
}

// Handle add to favorites
if (isset($_GET['add'])) {
    // Prevent admins from shopping
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        setAlert('Admins cannot shop. Please use a regular user account.', 'error');
        redirect('index.php');
    }
    
    $product_id = intval($_GET['add']);
    
    // Check if product exists
    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Check if already in favorites
        $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            // Add to favorites
            $stmt = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
            $stmt->execute();
            setAlert('Product added to favorites.', 'success');
        } else {
            setAlert('Product is already in your favorites.', 'info');
        }
    } else {
        setAlert('Product not found.', 'error');
    }
    
    // Redirect back to the referring page or products page
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'products.php';
    redirect($redirect);
}

// Handle remove from favorites
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    
    // Remove from favorites
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
    $stmt->execute();
    
    setAlert('Product removed from favorites.', 'success');
    redirect('favorites.php');
}

// Get favorite products
$stmt = $conn->prepare("SELECT p.* FROM favorites f JOIN products p ON f.product_id = p.id WHERE f.user_id = ? ORDER BY f.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$favorites_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>Your Favorite Products</h2>
    
    <?php if ($favorites_result->num_rows > 0): ?>
        <div class="products-grid">
            <?php while ($product = $favorites_result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <div class="placeholder-image">No Image</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-category"><?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?></p>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <div class="product-actions">
                            <a href="favorites.php?remove=<?php echo $product['id']; ?>" class="btn btn-danger btn-small">Remove from Favorites</a>
                            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
                                <a href="cart.php" class="btn btn-primary btn-small">Add to Cart</a>
                            <?php else: ?>
                                <span class="btn btn-secondary btn-small">Admin Mode</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>You haven't added any products to your favorites yet.</p>
        <a href="index.php" class="btn btn-primary">Browse Products</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>