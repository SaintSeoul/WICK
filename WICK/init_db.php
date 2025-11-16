<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wick_shop');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db(DB_NAME);

// Read and execute the database.sql file
$sql_file = file_get_contents('database.sql');
if ($sql_file === false) {
    die("Error reading database.sql file");
}

// Split the SQL file into individual statements
$statements = explode(';', $sql_file);
$success_count = 0;
$error_count = 0;

foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        if ($conn->query($statement) === TRUE) {
            $success_count++;
        } else {
            echo "Error executing statement: " . $conn->error . "<br>";
            echo "Statement: " . htmlspecialchars($statement) . "<br><br>";
            $error_count++;
        }
    }
}

echo "SQL execution completed. Success: $success_count, Errors: $error_count<br>";

$conn->close();
echo "Database initialization completed.";
?>