<?php
require_once 'config.php';

// Hash the password
$hashedPassword = password_hash('password', PASSWORD_DEFAULT);

// Insert or update admin user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE email=?, password=?, role=?");
$stmt->bind_param("sssssss", $username, $email, $hashedPassword, $role, $email, $hashedPassword, $role);

// Admin user
$username = 'admin';
$email = 'admin@wickshop.com';
$role = 'admin';
$stmt->execute();

// Regular user
$username = 'user';
$email = 'user@wickshop.com';
$role = 'user';
$stmt->execute();

echo "<p>Users initialized successfully!</p>";
echo "<p>Admin credentials:</p>";
echo "<ul>";
echo "<li>Username: admin</li>";
echo "<li>Email: admin@wickshop.com</li>";
echo "<li>Password: password</li>";
echo "</ul>";

echo "<p>Regular user credentials:</p>";
echo "<ul>";
echo "<li>Username: user</li>";
echo "<li>Email: user@wickshop.com</li>";
echo "<li>Password: password</li>";
echo "</ul>";

$stmt->close();
$conn->close();
?>