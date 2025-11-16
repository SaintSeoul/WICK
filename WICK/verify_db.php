<?php
require_once 'config.php';

// Test database connection
echo "<h2>Database Verification</h2>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<p style='color: green;'>✓ Database connection successful</p>";

// Test if tables exist
$tables = ['users', 'products', 'cart', 'favorites', 'orders', 'order_items'];

echo "<h3>Table Verification</h3>";

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
    }
}

// Test sample data
echo "<h3>Data Verification</h3>";

// Check users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Users: " . $row['count'] . "</p>";
} else {
    echo "<p style='color: red;'>Error checking users table: " . $conn->error . "</p>";
}

// Check products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Products: " . $row['count'] . "</p>";
} else {
    echo "<p style='color: red;'>Error checking products table: " . $conn->error . "</p>";
}

// Check if foreign key constraints are working
echo "<h3>Foreign Key Test</h3>";

// Try to insert a cart item with a non-existent user
$result = $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES (999, 1, 1)");
if ($result) {
    echo "<p style='color: red;'>✗ Foreign key constraint not working - inserted invalid user_id</p>";
    // Clean up
    $conn->query("DELETE FROM cart WHERE user_id = 999");
} else {
    echo "<p style='color: green;'>✓ Foreign key constraint working correctly</p>";
}

$conn->close();
echo "<p>Database verification completed.</p>";
?>