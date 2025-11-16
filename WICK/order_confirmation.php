<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    setAlert('Invalid order ID.', 'error');
    redirect('index.php');
}

// Get order details
$stmt = $conn->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    setAlert('Order not found.', 'error');
    redirect('index.php');
}

$order = $order_result->fetch_assoc();

// Get order items
$stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>Order Confirmation</h2>
    
    <div class="confirmation-container">
        <div class="confirmation-message">
            <h3>Thank You for Your Order!</h3>
            <p>Your order has been successfully placed.</p>
            <p>Order ID: <strong>#<?php echo $order['id']; ?></strong></p>
            <p>Order Date: <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
            <p>Status: <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
        </div>
        
        <div class="order-details">
            <h3>Order Summary</h3>
            <div class="order-items">
                <?php while ($item = $items_result->fetch_assoc()): ?>
                    <div class="order-item">
                        <div class="order-item-image">
                            <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <div class="placeholder-image">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="order-item-info">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p>Price: $<?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <div class="order-item-total">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="order-total">
                <h3>Total: $<?php echo number_format($order['total_amount'], 2); ?></h3>
            </div>
        </div>
        
        <div class="confirmation-actions">
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            <a href="orders.php" class="btn btn-secondary">View All Orders</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>