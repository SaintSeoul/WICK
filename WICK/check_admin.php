<?php
require_once 'config.php';

// Check if admin user exists
$stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", "admin");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<h2>Admin User Found:</h2>";
    echo "<p>Username: " . $user['username'] . "</p>";
    echo "<p>Email: " . $user['email'] . "</p>";
    echo "<p>Role: " . $user['role'] . "</p>";
    echo "<p>Password hash: " . $user['password'] . "</p>";
} else {
    echo "<p>Admin user not found in the database.</p>";
}

$stmt->close();
$conn->close();
?>