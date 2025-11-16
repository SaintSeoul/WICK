<?php
require_once 'config.php';

// Test database connection
echo "<h2>Database Connection Test</h2>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<p style='color: green;'>✓ Database connection successful</p>";

// Test if tables exist
$tables = ['users', 'products', 'cart', 'favorites', 'orders', 'order_items'];

echo "<h3>Table Existence Check</h3>";

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
    }
}

// Test sample data
echo "<h3>Sample Data Check</h3>";

// Check users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Users: " . $row['count'] . "</p>";
} else {
    echo "<p style='color: red;'>Error checking users table</p>";
}

// Check products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Products: " . $row['count'] . "</p>";
} else {
    echo "<p style='color: red;'>Error checking products table</p>";
}

$conn->close();
?>