<?php
require_once 'config.php';
require_once 'session.php';

// Check if user has admin role
requireRole('admin');

include 'header.php';

// Get products and users count
$product_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Get orders count and total revenue
$orders_result = $conn->query("SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue FROM orders");
$orders_data = $orders_result->fetch_assoc();
$orders_count = $orders_data['count'];
$total_revenue = $orders_data['revenue'];

// Get recent products
$product_result = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
$products = $product_result->fetch_all(MYSQLI_ASSOC);

// Get recent users
$user_result = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$users = $user_result->fetch_all(MYSQLI_ASSOC);

// Get recent orders
$orders_result = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$orders = $orders_result->fetch_all(MYSQLI_ASSOC);
?>

<h2>Admin Dashboard</h2>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3><?php echo $product_count; ?></h3>
        <p>Total Products</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $user_count; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $orders_count; ?></h3>
        <p>Sales</p>
    </div>
    <div class="stat-card">
        <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
        <p>Revenue</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div>
        <div style="background-color: #1e1e1e; padding: 1.5rem; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h5>Recent Products</h5>
                <div>
                    <a href="add_product.php" class="btn">Add New Product</a>
                    <a href="admin_users.php" class="btn" style="background-color: #28a745; margin-left: 10px;">Manage Users</a>
                    <a href="admin_orders.php" class="btn" style="background-color: #ffc107; margin-left: 10px;">Manage Orders</a>
                    <a href="register.php" class="btn" style="background-color: #17a2b8; margin-left: 10px;">Add New User</a>
                    <a href="register.php?role=admin" class="btn" style="background-color: #6f42c1; margin-left: 10px;">Add Admin</a>
                </div>
            </div>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php if (file_exists($product['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:50px; height:50px; object-fit:cover; margin-right:10px; vertical-align:middle;">
                                    <?php else: ?>
                                        <div style="width:50px; height:50px; background: #333; display: inline-block; margin-right:10px; vertical-align:middle;"></div>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" style="color: #ffc107; margin-right: 10px;">Edit</a>
                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" style="color: #dc3545;" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div>
        <div style="background-color: #1e1e1e; padding: 1.5rem; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h5>Recent Orders</h5>
                <a href="admin_orders.php" class="btn" style="background-color: #28a745;">View All Orders</a>
            </div>
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>