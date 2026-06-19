<?php
session_start();
require 'db.php'; 

$products_query = "SELECT * FROM products ORDER BY product_id DESC LIMIT 8";
$products_result = $conn->query($products_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyMart - Online Shopping</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="top-bar">
            <span>Delivering to: <strong>Sagar, 470003</strong></span>
        </div>
        <div class="main-header">
            <div class="logo">
                <h1>MyMart</h1>
            </div>
            <div class="search-box">
                <form action="search.php" method="GET">
                    <input type="text" name="query" placeholder="Search essentials, groceries...">
                    <button type="submit">Search</button>
                </form>
            </div>
            <div class="user-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo ($_SESSION['role'] == 'vendor') ? 'vendor-dashboard.php' : '#'; ?>" style="color: #0078ad; font-weight: bold;">
                        Hello, <?php echo htmlspecialchars(explode(' ', trim($_SESSION['name']))[0]); ?>
                    </a>
                    <a href="logout.php" style="color: red;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Sign In / Sign Up</a>
                <?php endif; ?>
                <a href="cart.php">Cart</a>
            </div>
        </div>

        <nav>
            <ul>
                <li><a href="groceries.php">Groceries</a></li>
                <li><a href="fruits.php">Premium Fruits</a></li>
                <li><a href="snacks.php">Snacks</a></li>
                <li><a href="beverages.php">Beverages</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero-banner">
            <div class="banner-content">
                <h2>Fresh Savings Everyday!</h2>
                <p>Up to 50% off on daily essentials.</p>
                <button>Shop Now</button>
            </div>
        </section>

        <section class="categories">
            <h3>Shop by Category</h3>
            <div class="category-grid">
                <a href="groceries.php" class="category-item" style="display:block;">Groceries & Staples</a>
                <a href="fruits.php" class="category-item" style="display:block;">Fruits & Vegetables</a>
                <a href="snacks.php" class="category-item" style="display:block;">Snacks & Munchies</a>
                <a href="beverages.php" class="category-item" style="display:block;">Cold Drinks & Juices</a>
            </div>
        </section>

        <section class="products">
            <h3>Fresh From Local Vendors</h3>
            <div class="product-grid">
                
                <?php 
                if ($products_result->num_rows > 0): 
                    while($product = $products_result->fetch_assoc()):
                ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $product['product_id']; ?>">
                            <div class="product-image">
                                <img src="images/default.jpg" alt="Product Image" style="background:#eee;">
                            </div>
                            <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                            <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>
                        </a>
                        <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>" style="text-decoration:none;">
                            <button type="button" style="width: 100%; cursor: pointer;">Add to Cart</button>
                        </a>
                    </div>
                <?php 
                    endwhile;
                else: 
                ?>
                    <p style="text-align: center; width: 100%; color: #777;">No products available yet. Vendors, start adding stock!</p>
                <?php endif; ?>

            </div>
        </section>
    </main>

    <footer>
        <div class="copyright">
            <p>&copy; 2026 MyMart. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>