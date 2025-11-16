<?php
// Create images directory if it doesn't exist
if (!file_exists('images')) {
    mkdir('images', 0777, true);
}

// Product images to create
$images = [
    'colt-m1911.jpg',
    'hk-p30l.jpg',
    'bulletproof-vest.jpg',
    'dragon-skin-vest.jpg',
    'boker-knife.jpg',
    'chris-reeve.jpg',
    'tactical-holster.jpg',
    'night-vision.jpg',
    'john-wick-bg.jpg'
];

// Create a simple HTML placeholder for each image
foreach ($images as $image) {
    $imagePath = 'images/' . $image;
    
    // Skip if image already exists
    if (file_exists($imagePath)) {
        continue;
    }
    
    // Create a simple HTML placeholder
    $imageName = str_replace(['.jpg', '-'], [' ', ' '], $image);
    $imageName = ucwords($imageName);
    
    $html = "<!DOCTYPE html>
<html>
<head>
    <title>{$imageName}</title>
    <style>
        body { 
            margin: 0; 
            padding: 0; 
            background: rgb(" . rand(50, 100) . ", " . rand(50, 100) . ", " . rand(50, 100) . "); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            font-family: Arial, sans-serif; 
        }
        .placeholder { 
            color: white; 
            text-align: center; 
            padding: 20px; 
            border: 2px dashed rgba(255,255,255,0.5); 
        }
    </style>
</head>
<body>
    <div class='placeholder'>
        <h2>{$imageName}</h2>
        <p>Product Image Placeholder</p>
    </div>
</body>
</html>";
    
    file_put_contents($imagePath, $html);
}

// Create default product image if it doesn't exist
$defaultImagePath = 'images/default-product.jpg';
if (!file_exists($defaultImagePath)) {
    $html = "<!DOCTYPE html>
<html>
<head>
    <title>Default Product</title>
    <style>
        body { 
            margin: 0; 
            padding: 0; 
            background: rgb(80, 80, 80); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            font-family: Arial, sans-serif; 
        }
        .placeholder { 
            color: white; 
            text-align: center; 
            padding: 20px; 
            border: 2px dashed rgba(255,255,255,0.5); 
        }
    </style>
</head>
<body>
    <div class='placeholder'>
        <h2>Default Product</h2>
        <p>Product Image Placeholder</p>
    </div>
</body>
</html>";
    
    file_put_contents($defaultImagePath, $html);
}
?>