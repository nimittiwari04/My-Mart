<?php
session_start();
require 'db.php';
$category_name = "Fruits";
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY product_id DESC");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$products_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fruits - MyMart</title>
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
    <main>
        <section class="page-header"><h2>Fresh Produce</h2></section>
        <section class="products">
            <div class="product-grid">
                
                <div class="product-card">
                    <div class="product-image"><img src="images/apple.jpg" alt="Apple"></div>
                    <h4>Kashmiri Apple (1kg)</h4><p class="price">₹180</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/banana.jpg" alt="Banana"></div>
                    <h4>Banana (1 Dozen)</h4><p class="price">₹60</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/orange.jpg" alt="Orange"></div>
                    <h4>Fresh Orange (1kg)</h4><p class="price">₹80</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/spinach.jpg" alt="Spinach"></div>
                    <h4>Fresh Spinach (Bunch)</h4><p class="price">₹30</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/tomato.jpg" alt="Tomato"></div>
                    <h4>Red Tomato (1kg)</h4><p class="price">₹40</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>

                <?php while($product = $products_result->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $product['product_id']; ?>">
                            <div class="product-image"><img src="images/default.jpg" alt="Product"></div>
                            <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                            <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>
                        </a>
                        <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>" style="text-decoration:none;"><button type="button" style="width: 100%; cursor: pointer;">Add to Cart</button></a>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>
    <footer><div class="copyright"><p>&copy; 2026 MyMart. All rights reserved.</p></div></footer>
</body>
</html>