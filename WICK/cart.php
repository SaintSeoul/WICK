<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Prevent admins from accessing cart
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    setAlert('Admins cannot shop. Please use a regular user account.', 'error');
    redirect('index.php');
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
    
    redirect('cart.php');
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    
    // Verify the item belongs to the current user
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    
    setAlert('Product removed from cart.', 'success');
    redirect('cart.php');
}

// Handle update quantity
if (isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($quantity <= 0) {
        // Remove item if quantity is 0 or less
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
        $stmt->execute();
        setAlert('Product removed from cart.', 'success');
    } else {
        // Update quantity
        // First check stock
        $stmt = $conn->prepare("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?");
        $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($quantity <= $row['stock']) {
                $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
                $stmt->bind_param("iii", $quantity, $cart_id, $_SESSION['user_id']);
                $stmt->execute();
                setAlert('Cart updated.', 'success');
            } else {
                setAlert('Not enough stock available.', 'error');
            }
        }
    }
    
    redirect('cart.php');
}

// Get cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>Your Shopping Cart</h2>
    
    <?php if ($cart_result->num_rows > 0): ?>
        <div class="cart-container">
            <?php 
            $total = 0;
            while ($item = $cart_result->fetch_assoc()): 
                $item_total = $item['price'] * $item['quantity'];
                $total += $item_total;
            ?>
                <div class="cart-item">
                    <div class="cart-item-image">
                        <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <?php else: ?>
                            <div class="placeholder-image">No Image</div>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['description'], 0, 100)) . '...'; ?></p>
                        <p>Category: <?php echo ucfirst(str_replace('_', ' ', $item['category'])); ?></p>
                    </div>
                    <div class="cart-item-price">
                        <p>$<?php echo number_format($item['price'], 2); ?></p>
                    </div>
                    <div class="cart-item-quantity">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" style="width: 60px;">
                            <button type="submit" name="update_quantity" class="btn btn-small">Update</button>
                        </form>
                    </div>
                    <div class="cart-item-total">
                        <p>$<?php echo number_format($item_total, 2); ?></p>
                    </div>
                    <div class="cart-item-remove">
                        <a href="cart.php?remove=<?php echo $item['cart_id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure you want to remove this item?')">Remove</a>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <div class="cart-summary">
                <h3>Total: $<?php echo number_format($total, 2); ?></h3>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>
    <?php else: ?>
        <p>Your cart is empty.</p>
        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>