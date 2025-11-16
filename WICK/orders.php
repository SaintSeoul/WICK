<?php
require_once 'config.php';
require_once 'session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Get user's orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$orders_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>My Orders</h2>
    
    <?php if ($orders_result->num_rows > 0): ?>
        <div class="orders-container">
            <?php while ($order = $orders_result->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Order #<?php echo $order['id']; ?></h3>
                            <p>Date: <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="order-status">
                            <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                    </div>
                    <div class="order-details">
                        <p>Total: <strong>$<?php echo number_format($order['total_amount'], 2); ?></strong></p>
                        <a href="order_details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-small">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>You haven't placed any orders yet.</p>
        <a href="index.php" class="btn btn-primary">Start Shopping</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>