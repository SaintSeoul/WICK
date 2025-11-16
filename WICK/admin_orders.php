<?php
require_once 'config.php';
require_once 'session.php';

// Check if user has admin role
requireRole('admin');

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    
    // Validate status
    if (in_array($status, ['pending', 'completed', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        
        if ($stmt->execute()) {
            setAlert('Order status updated successfully.', 'success');
        } else {
            setAlert('Error updating order status.', 'error');
        }
        $stmt->close();
    }
    
    redirect('admin_orders.php');
}

// Get all orders with user information
$stmt = $conn->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$stmt->execute();
$orders_result = $stmt->get_result();

include 'header.php';
?>

<div class="container">
    <h2>Manage Orders</h2>
    
    <?php if ($orders_result->num_rows > 0): ?>
        <div class="orders-container">
            <?php while ($order = $orders_result->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Order #<?php echo $order['id']; ?></h3>
                            <p>Customer: <?php echo htmlspecialchars($order['username']); ?> (<?php echo htmlspecialchars($order['email']); ?>)</p>
                            <p>Date: <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="order-status">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" onchange="this.form.submit()" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 5px; border-radius: 4px;">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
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
        <p>No orders found.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>