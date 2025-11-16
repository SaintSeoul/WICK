<?php
require_once 'config.php';

// Check if tables exist
$tables = ['users', 'products', 'cart', 'favorites', 'orders', 'order_items'];

echo "<h2>Database Table Check</h2>";

foreach ($tables as $table) {
    $stmt = $conn->prepare("SHOW TABLES LIKE ?");
    $stmt->bind_param("s", $table);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
    }
    
    $stmt->close();
}

// Check if sample data exists
echo "<h3>Sample Data Check</h3>";

// Check users
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$result = $stmt->get_result();
$user_count = $result->fetch_assoc()['count'];
echo "<p>Users: $user_count</p>";

// Check products
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM products");
$stmt->execute();
$result = $stmt->get_result();
$product_count = $result->fetch_assoc()['count'];
echo "<p>Products: $product_count</p>";

$conn->close();
?>