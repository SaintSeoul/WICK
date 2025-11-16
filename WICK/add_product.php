<?php
require_once 'config.php';
require_once 'session.php';

// Check if user has admin role
requireRole('admin');

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);
    
    // Handle image upload
    $image = trim($_POST['image']); // Default to text input
    
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "images/products/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $target_file = $target_dir . uniqid() . '_' . time() . '.' . $file_extension;
        
        // Check if image file is actual image
        if (!empty($_FILES['product_image']['tmp_name'])) {
            $check = getimagesize($_FILES['product_image']['tmp_name']);
            if ($check !== false) {
                // Check file size (limit to 5MB)
                if ($_FILES['product_image']['size'] <= 5000000) {
                    // Allow certain file formats
                    if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
                            $image = $target_file; // Use uploaded file path
                        }
                    }
                }
            }
        }
    }
    
    // Validation
    if (empty($name) || empty($description) || $price <= 0 || $stock < 0) {
        $error = 'All fields are required and price/stock must be valid.';
    } else {
        // Insert new product
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image, $stock);
        
        if ($stmt->execute()) {
            setAlert('Product added successfully.');
            redirect('admin.php');
        } else {
            $error = 'Error adding product.';
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="form-container">
    <h2>Add New Product</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
        </div>
        
        <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="guns">Guns</option>
                <option value="bulletproof_vests">Bulletproof Vests</option>
                <option value="knives">Knives</option>
                <option value="accessories">Accessories</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="stock">Stock Quantity</label>
            <input type="number" id="stock" name="stock" min="0" required>
        </div>
        
        <div class="form-group">
            <label for="image">Image Path (Optional - will be overridden by uploaded image)</label>
            <input type="text" id="image" name="image" placeholder="images/product.jpg">
        </div>
        
        <div class="form-group">
            <label for="product_image">Or Upload Product Image</label>
            <input type="file" id="product_image" name="product_image" accept="image/*" style="background: #2d2d2d; color: white; border: 1px solid #495057; padding: 10px; border-radius: 4px; width: 100%;">
        </div>
        
        <button type="submit" class="btn">Add Product</button>
        <a href="admin.php" class="btn" style="background-color: #6c757d; margin-left: 10px;">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>