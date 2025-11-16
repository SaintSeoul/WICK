<?php
require_once 'config.php';
require_once 'session.php';

// Check if user has admin role
requireRole('admin');

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id > 0) {
    // Delete product
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        setAlert('Product deleted successfully.');
    } else {
        setAlert('Error deleting product.', 'error');
    }
    $stmt->close();
}

redirect('admin.php');
?>