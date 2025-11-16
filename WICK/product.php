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
        redirect('product.php?id=' . $product_id);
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
    
    redirect('product.php?id=' . $product_id);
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
        redirect('product.php?id=' . $product_id);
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
    
    redirect('product.php?id=' . $product_id);
}

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// If product not found, redirect to products page
if (!$product) {
    redirect('products.php');
}
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div>
        <div class="product-image" style="height: 400px;">
            <?php if (file_exists($product['image'])): ?>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
                <div style="width:100%; height:100%; background: #333; display: flex; align-items: center; justify-content: center; color: #888;">
                    <span><?php echo htmlspecialchars($product['name']); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div>
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="lead"><?php echo htmlspecialchars($product['description']); ?></p>
        <p><strong>Price: $<?php echo number_format($product['price'], 2); ?></strong></p>
        <p>In Stock: <?php echo $product['stock']; ?> units</p>
        <p>Category: <?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?></p>
        
        <div class="mt-4">
            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 60px; margin-right: 10px;">
                    <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                </form>
                <a href="product.php?add_to_favorites=<?php echo $product['id']; ?>" class="btn btn-secondary" title="Add to Favorites" style="margin-left: 10px;">★ Add to Favorites</a>
            <?php else: ?>
                <span class="btn" style="background-color: #6c757d;">Admin Mode - Shopping Disabled</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="margin-top: 3rem;">
    <h4>Product Specifications</h4>
    <table class="dashboard-table">
        <tbody>
            <tr>
                <td>Category</td>
                <td><?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?></td>
            </tr>
            <tr>
                <td>Price</td>
                <td>$<?php echo number_format($product['price'], 2); ?></td>
            </tr>
            <tr>
                <td>Stock</td>
                <td><?php echo $product['stock']; ?> units</td>
            </tr>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>