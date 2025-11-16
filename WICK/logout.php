<?php
require_once 'session.php';

// Get user role before destroying session
$userRole = getUserRole();

// Destroy all session variables
session_destroy();

// Set logout message based on role
if ($userRole == 'admin') {
    setAlert('You have been logged out of the admin panel.');
} else {
    setAlert('You have been logged out successfully.');
}

// Redirect to login page
redirect('index.php');
?>