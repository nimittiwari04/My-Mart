<?php
session_start();
require 'db.php';
$category_name = "Groceries";
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY product_id DESC");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$products_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Groceries - MyMart</title>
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
        <section class="page-header">
            <h2>Daily Groceries</h2>
            <p>Best quality pulses, flour, grains, and essentials.</p>
        </section>

        <section class="products">
            <div class="product-grid">
                
                <div class="product-card">
                    <div class="product-image"><img src="images/atta.jpg" alt="Atta"></div>
                    <h4>Wheat Flour (Atta) 10kg</h4><p class="price">₹350</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/dal.jpg" alt="Dal"></div>
                    <h4>Toor Dal 1kg</h4><p class="price">₹140</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/rice.jpg" alt="Rice"></div>
                    <h4>Basmati Rice 5kg</h4><p class="price">₹850</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/oil.jpg" alt="Oil"></div>
                    <h4>Sunflower Oil 1L</h4><p class="price">₹150</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/tea.jpg" alt="Tea"></div>
                    <h4>Premium Tea 1kg</h4><p class="price">₹450</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/sugar.jpg" alt="Sugar"></div>
                    <h4>Fine Sugar 1kg</h4><p class="price">₹45</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/salt.jpg" alt="Salt"></div>
                    <h4>Iodized Salt 1kg</h4><p class="price">₹20</p>
                    <button type="button" onclick="alert('Please add via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>

                <?php while($product = $products_result->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $product['product_id']; ?>">
                            <div class="product-image"><img src="images/default.jpg" alt="Product"></div>
                            <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                            <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>
                        </a>
                        <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>" style="text-decoration:none;">
                            <button type="button" style="width: 100%; cursor: pointer;">Add to Cart</button>
                        </a>
                    </div>
                <?php endwhile; ?>

            </div>
        </section>
    </main>
    <footer><div class="copyright"><p>&copy; 2026 MyMart. All rights reserved.</p></div></footer>
</body>
</html>