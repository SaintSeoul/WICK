<?php
require_once 'config.php';
require_once 'session.php';
include 'header.php';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        setAlert('Please log in to add items to your cart.', 'error');
        redirect('login.php');
    }
    
    // Prevent admins from shopping
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        setAlert('Admins cannot shop. Please use a regular user account.', 'error');
        redirect('products.php');
    }
    
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Check if product exists and has stock
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        if ($product['stock'] >= $quantity) {
            // Check if product is already in cart
            $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update quantity
                $cart_item = $result->fetch_assoc();
                $new_quantity = $cart_item['quantity'] + $quantity;
                
                // Check if new quantity exceeds stock
                if ($new_quantity <= $product['stock']) {
                    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                    $stmt->bind_param("ii", $new_quantity, $cart_item['id']);
                    $stmt->execute();
                    setAlert('Product quantity updated in cart.', 'success');
                } else {
                    setAlert('Cannot add more items. Not enough stock available.', 'error');
                }
            } else {
                // Add new item to cart
                $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $_SESSION['user_id'], $product_id, $quantity);
                $stmt->execute();
                setAlert('Product added to cart.', 'success');
            }
        } else {
            setAlert('Not enough stock available.', 'error');
        }
    } else {
        setAlert('Product not found.', 'error');
    }
    
    // Redirect back to the same page
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'products.php';
    redirect($redirect);
}

// Handle add to favorites
if (isset($_GET['add_to_favorites'])) {
    if (!isLoggedIn()) {
        setAlert('Please log in to add items to your favorites.', 'error');
        redirect('login.php');
    }
    
    // Prevent admins from shopping
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        setAlert('Admins cannot shop. Please use a regular user account.', 'error');
        redirect('products.php');
    }
    
    $product_id = intval($_GET['add_to_favorites']);
    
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
    
    // Redirect back to the same page
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'products.php';
    redirect($redirect);
}

// Get category filter if provided
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Build query based on category
if (!empty($category)) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $category);
    $page_title = ucfirst(str_replace('_', ' ', $category));
} else {
    $stmt = $conn->prepare("SELECT * FROM products");
    $page_title = "All Products";
}

$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h2><?php echo $page_title; ?></h2>

<div class="products">
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (file_exists($product['image'])): ?>
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%; height:200px; object-fit:cover;">
                    <?php else: ?>
                        <div style="width:100%; height:200px; background: #333; display: flex; align-items: center; justify-content: center; color: #888;">
                            <span><?php echo htmlspecialchars($product['name']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                    <span class="price">$<?php echo number_format($product['price'], 2); ?></span>
                    <div class="product-actions">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        <?php if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                            </form>
                            <a href="products.php?add_to_favorites=<?php echo $product['id']; ?>" class="btn btn-secondary" title="Add to Favorites">★</a>
                        <?php else: ?>
                            <span class="btn" style="background-color: #6c757d;">Admin Mode</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No products available at the moment.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>