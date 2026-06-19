<?php
session_start();
require 'db.php';

// Get the Product ID from the URL
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch the specific product details from the database
$stmt = $conn->prepare("SELECT p.*, u.name as vendor_name FROM products p JOIN users u ON p.vendor_id = u.user_id WHERE p.product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found! <a href='index.php'>Go back home</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="top-bar"><span>Delivering to: <strong>Sagar, 470003</strong></span></div>
        <div class="main-header">
            <div class="logo"><h1>MyMart</h1></div>
            <div class="user-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php" style="color: #0078ad; font-weight: bold;">Hello, <?php echo htmlspecialchars(explode(' ', trim($_SESSION['name']))[0]); ?></a>
                    <a href="logout.php" style="color: red;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Sign In / Sign Up</a>
                <?php endif; ?>
                <a href="cart.php">Cart</a>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="groceries.php">Groceries</a></li>
                <li><a href="fruits.php">Fruits</a></li>
                <li><a href="snacks.php">Snacks</a></li>
                <li><a href="beverages.php">Beverages</a></li>
            </ul>
        </nav>
    </header>

    <main class="product-detail-container">
        <div class="product-gallery">
            <img src="images/default.jpg" alt="Product Image" style="min-height: 300px; background: #eee; width: 100%;">
        </div>

        <div class="product-info">
            <h2 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h2>
            <p class="brand">Sold by: <strong><?php echo htmlspecialchars($product['vendor_name']); ?></strong></p>
            
            <div class="price-box">
                <span class="current-price">₹<?php echo htmlspecialchars($product['price']); ?></span>
                <span class="mrp">Category: <?php echo htmlspecialchars($product['category']); ?></span>
            </div>

            <div class="description">
                <h3>Product Information</h3>
                <p>Stock available: <?php echo htmlspecialchars($product['stock_quantity']); ?> units</p>
                <ul>
                    <li>Freshly sourced from local vendors in Sagar</li>
                    <li>Quality checked essentials</li>
                    <li>Fast doorstep delivery</li>
                </ul>
            </div>

            <div class="buttons" style="margin-top: 20px;">
                <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>" style="text-decoration: none; flex: 1;">
                    <button class="add-cart-btn" style="width: 100%;">Add to Cart</button>
                </a>
                <button class="buy-now-btn">Buy Now</button>
            </div>
        </div>
    </main>

    <footer><div class="copyright"><p>&copy; 2026 MyMart. All rights reserved.</p></div></footer>
</body>
</html>