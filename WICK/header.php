<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WICK - Premium Weapons & Tactical Gear</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container navbar">
            <a href="index.php" class="logo">WICK</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php?category=guns">Guns</a></li>
                <li><a href="products.php?category=bulletproof_vests">Bulletproof Vests</a></li>
                <li><a href="products.php?category=knives">Knives</a></li>
                <li><a href="products.php?category=accessories">Accessories</a></li>
                <?php if (isset($_SESSION['user_id'])): 
                    // Get cart item count
                    require_once 'config.php';
                    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
                    $stmt->bind_param("i", $_SESSION['user_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $cart_count = $result->fetch_assoc()['total'] ?? 0;
                    $stmt->close();
                ?>
                    <li><a href="cart.php">Cart <?php if ($cart_count > 0): ?><span class="cart-count"><?php echo $cart_count; ?></span><?php endif; ?></a></li>
                    <li><a href="favorites.php">Favorites</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li><a href="admin.php">Admin Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout (<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>)
                        <?php if (isset($_SESSION['role'])): ?>
                            <span style="font-size: 0.8em; background: #dc3545; padding: 2px 5px; border-radius: 3px;">
                                <?php echo strtoupper($_SESSION['role']); ?>
                            </span>
                        <?php endif; ?>
                    </a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </header>

    <main class="container">