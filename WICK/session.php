<?php
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Function to check if user has a specific role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] == $role;
}

// Function to get current user's role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Function to check if user has permission to access a page
function requireRole($requiredRole) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    
    $userRole = getUserRole();
    
    if ($requiredRole == 'admin' && $userRole != 'admin') {
        redirect('index.php');
    }
    
    // For other roles, we can add more checks here if needed
}

// Function to redirect user
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to display alert message
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

// Function to display alert
function displayAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo "<div class='alert alert-{$alert['type']}'>{$alert['message']}</div>";
        unset($_SESSION['alert']);
    }
}

// Function to get cart item count
function getCartItemCount() {
    if (!isset($_SESSION['user_id'])) {
        return 0;
    }
    
    // We need to include config.php to access the database
    // But we can't include it here because it might cause issues with headers
    // So we'll return 0 for now and implement this properly in the header
    return 0;
}
?>