<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>Please <a href='login.php'>login</a> to test the cart functionality.</p>";
    include 'footer.php';
    exit;
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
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
                    echo "<p style='color: green;'>Product quantity updated in cart.</p>";
                } else {
                    echo "<p style='color: red;'>Cannot add more items. Not enough stock available.</p>";
                }
            } else {
                // Add new item to cart
                $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $_SESSION['user_id'], $product_id, $quantity);
                $stmt->execute();
                echo "<p style='color: green;'>Product added to cart.</p>";
            }
        } else {
            echo "<p style='color: red;'>Not enough stock available.</p>";
        }
    } else {
        echo "<p style='color: red;'>Product not found.</p>";
    }
}

// Get cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>Cart Test Page</h2>
    
    <h3>Add Product to Cart</h3>
    <form method="POST">
        <div class="form-group">
            <label for="product_id">Product ID:</label>
            <input type="number" id="product_id" name="product_id" required>
        </div>
        
        <div class="form-group">
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Add to Cart</button>
    </form>
    
    <h3>Your Cart</h3>
    <?php if ($cart_result->num_rows > 0): ?>
        <div class="cart-container">
            <?php 
            $total = 0;
            while ($item = $cart_result->fetch_assoc()): 
                $item_total = $item['price'] * $item['quantity'];
                $total += $item_total;
            ?>
                <div class="cart-item">
                    <div class="cart-item-details">
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="cart-item-price">
                        <p>$<?php echo number_format($item_total, 2); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <div class="cart-summary">
                <h3>Total: $<?php echo number_format($total, 2); ?></h3>
            </div>
        </div>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>