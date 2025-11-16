<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Prevent admins from accessing checkout
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    setAlert('Admins cannot shop. Please use a regular user account.', 'error');
    redirect('index.php');
}

// Get cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_result = $stmt->get_result();

// Check if cart is empty
if ($cart_result->num_rows == 0) {
    setAlert('Your cart is empty.', 'info');
    redirect('cart.php');
}

// Calculate total
$total = 0;
$cart_items = [];
while ($item = $cart_result->fetch_assoc()) {
    $item_total = $item['price'] * $item['quantity'];
    $total += $item_total;
    $cart_items[] = $item;
}

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $stmt->bind_param("id", $_SESSION['user_id'], $total);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Add order items and update stock
        foreach ($cart_items as $item) {
            // Add to order_items
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
            
            // Update product stock
            $new_stock = $item['stock'] - $item['quantity'];
            $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stmt->bind_param("ii", $new_stock, $item['id']);
            $stmt->execute();
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        setAlert('Order placed successfully!', 'success');
        redirect('order_confirmation.php?order_id=' . $order_id);
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        setAlert('Error processing order. Please try again.', 'error');
    }
}

include 'header.php';
?>

<div class="container">
    <h2>Checkout</h2>
    
    <div class="checkout-container">
        <div class="checkout-summary">
            <h3>Order Summary</h3>
            <?php foreach ($cart_items as $item): ?>
                <div class="checkout-item">
                    <div class="checkout-item-info">
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="checkout-item-price">
                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="checkout-total">
                <h3>Total: $<?php echo number_format($total, 2); ?></h3>
            </div>
        </div>
        
        <div class="checkout-form">
            <h3>Billing Information</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" required>
                </div>
                
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="zip">ZIP Code</label>
                        <input type="text" id="zip" name="zip" required>
                    </div>
                </div>
                
                <h3>Payment Information</h3>
                <div class="form-group">
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry">Expiry Date</label>
                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" required>
                    </div>
                </div>
                
                <div class="checkout-actions">
                    <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
                    <button type="submit" class="btn btn-primary">Place Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>