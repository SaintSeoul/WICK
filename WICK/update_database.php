<?php
require_once 'config.php';

// Add profile_image column to users table if it doesn't exist
$sql = "ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Database updated successfully - profile_image column added to users table.";
} else {
    if (strpos($conn->error, 'Duplicate column name') !== false) {
        echo "Database already up to date - profile_image column already exists.";
    } else {
        echo "Error updating database: " . $conn->error;
    }
}

$conn->close();
?>