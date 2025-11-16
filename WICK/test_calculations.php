<?php
require_once 'config.php';

echo "<h2>Order Calculation Verification</h2>";

// Test 1: Check if order totals match the sum of order items
echo "<h3>Test 1: Order Total Verification</h3>";
$orders_result = $conn->query("SELECT id, total_amount FROM orders LIMIT 5");
if ($orders_result && $orders_result->num_rows > 0) {
    while ($order = $orders_result->fetch_assoc()) {
        $order_id = $order['id'];
        $stored_total = $order['total_amount'];
        
        // Calculate the actual total from order_items
        $items_result = $conn->query("SELECT SUM(quantity * price) as calculated_total FROM order_items WHERE order_id = $order_id");
        $calculated_total = $items_result->fetch_assoc()['calculated_total'] ?? 0;
        
        echo "<p>Order #$order_id: ";
        if (abs($stored_total - $calculated_total) < 0.01) {
            echo "<span style='color: green;'>PASS</span> - Stored: $" . number_format($stored_total, 2) . ", Calculated: $" . number_format($calculated_total, 2) . "</p>";
        } else {
            echo "<span style='color: red;'>FAIL</span> - Stored: $" . number_format($stored_total, 2) . ", Calculated: $" . number_format($calculated_total, 2) . "</p>";
        }
    }
} else {
    echo "<p>No orders found to test.</p>";
}

// Test 2: Check if product stock is correctly updated after orders
echo "<h3>Test 2: Product Stock Verification</h3>";
$products_result = $conn->query("SELECT id, name, stock FROM products LIMIT 5");
if ($products_result && $products_result->num_rows > 0) {
    while ($product = $products_result->fetch_assoc()) {
        $product_id = $product['id'];
        $current_stock = $product['stock'];
        $product_name = $product['name'];
        
        // Calculate how much stock should have been sold
        $sold_result = $conn->query("SELECT SUM(oi.quantity) as total_sold FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.product_id = $product_id AND o.status != 'cancelled'");
        $total_sold = $sold_result->fetch_assoc()['total_sold'] ?? 0;
        
        echo "<p>$product_name: Current stock = $current_stock, Total sold = $total_sold</p>";
    }
} else {
    echo "<p>No products found to test.</p>";
}

// Test 3: Check admin dashboard metrics
echo "<h3>Test 3: Admin Dashboard Metrics</h3>";
$orders_count_result = $conn->query("SELECT COUNT(*) as count FROM orders");
$orders_count = $orders_count_result->fetch_assoc()['count'];

$revenue_result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders");
$total_revenue = $revenue_result->fetch_assoc()['revenue'];

echo "<p>Orders count: $orders_count</p>";
echo "<p>Total revenue: $" . number_format($total_revenue, 2) . "</p>";

$conn->close();
?>