<?php
require_once 'config.php';

// Check all users in the database
$result = $conn->query("SELECT id, username, email, password, role FROM users");

echo "<h2>Login Debug Information</h2>";

if ($result && $result->num_rows > 0) {
    echo "<h3>Users in Database:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Password Hash</th><th>Role</th></tr>";
    
    while ($user = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Login Instructions:</h3>";
    echo "<p>To log in as admin, use:</p>";
    echo "<ul>";
    echo "<li>Email: admin@wickshop.com</li>";
    echo "<li>Password: password</li>";
    echo "<li>Role: Administrator</li>";
    echo "</ul>";
    
    echo "<p>To log in as a regular user, use:</p>";
    echo "<ul>";
    echo "<li>Email: user@wickshop.com</li>";
    echo "<li>Password: password</li>";
    echo "<li>Role: Regular User</li>";
    echo "</ul>";
} else {
    echo "<p>No users found in the database. You may need to initialize the database.</p>";
    echo "<p>Run the init_db.php script to set up the database correctly.</p>";
}

$conn->close();
?>