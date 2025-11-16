<?php
require_once 'config.php';

echo "<h2>Database Schema Update</h2>";

// Function to safely add a column if it doesn't exist
function addColumnIfNotExists($conn, $table, $column, $definition) {
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    if ($result && $result->num_rows == 0) {
        $sql = "ALTER TABLE `$table` ADD COLUMN `$column` $definition";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✓ Added column '$column' to table '$table'</p>";
            return true;
        } else {
            echo "<p style='color: red;'>✗ Error adding column '$column' to table '$table': " . $conn->error . "</p>";
            return false;
        }
    } else {
        echo "<p style='color: blue;'>→ Column '$column' already exists in table '$table'</p>";
        return true;
    }
}

// Function to safely add a table if it doesn't exist
function addTableIfNotExists($conn, $table, $definition) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows == 0) {
        $sql = $definition;
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✓ Created table '$table'</p>";
            return true;
        } else {
            echo "<p style='color: red;'>✗ Error creating table '$table': " . $conn->error . "</p>";
            return false;
        }
    } else {
        echo "<p style='color: blue;'>→ Table '$table' already exists</p>";
        return true;
    }
}

// Ensure all tables exist
$tables_needed = [
    'cart' => "CREATE TABLE `cart` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    )",
    
    'favorites' => "CREATE TABLE `favorites` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
        UNIQUE KEY `unique_user_product` (`user_id`, `product_id`)
    )",
    
    'orders' => "CREATE TABLE `orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `total_amount` DECIMAL(10, 2) NOT NULL,
        `status` ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    )",
    
    'order_items' => "CREATE TABLE `order_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL,
        `price` DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    )"
];

foreach ($tables_needed as $table_name => $table_definition) {
    addTableIfNotExists($conn, $table_name, $table_definition);
}

echo "<p>Schema update completed.</p>";

$conn->close();
?>