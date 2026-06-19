<?php
session_start();
require 'db.php';
$category_name = "Snacks";
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY product_id DESC");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$products_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Snacks Corner - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="top-bar"><span>Delivering to: <strong>Sagar, 470003</strong></span></div>
        <div class="main-header">
            <div class="logo"><h1>MyMart</h1></div>
            <div class="user-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php">Hello, <?php echo htmlspecialchars(explode(' ', trim($_SESSION['name']))[0]); ?></a>
                    <a href="logout.php" style="color: red;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Sign In</a>
                <?php endif; ?>
                <a href="cart.php">Cart</a>
            </div>
        </div>
        <nav><ul><li><a href="index.php">Home</a></li><li><a href="groceries.php">Groceries</a></li><li><a href="fruits.php">Fruits</a></li><li><a href="snacks.php">Snacks</a></li><li><a href="beverages.php">Beverages</a></li></ul></nav>
    </header>

    <main>
        <section class="page-header"><h2>Snacks & Munchies</h2><p>Crunchy chips and sweet cookies.</p></section>
        <section class="products">
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-image"><img src="images/chips.jpg" alt="Chips"></div>
                    <h4>Spicy Potato Chips</h4><p class="price">₹20</p>
                    <button type="button" onclick="alert('Please add this item via Vendor Dashboard to use Cart features!')">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/cookies.jpg" alt="Cookies"></div>
                    <h4>Butter Cookies Box</h4><p class="price">₹150</p>
                    <button type="button">Add to Cart</button>
                </div>
                <div class="product-card">
                    <div class="product-image"><img src="images/namkeen.jpg" alt="Namkeen"></div>
                    <h4>Aloo Bhujia (400g)</h4><p class="price">₹85</p>
                    <button type="button">Add to Cart</button>
                </div>

                <?php while($product = $products_result->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $product['product_id']; ?>">
                            <div class="product-image"><img src="images/default.jpg" alt="Product"></div>
                            <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                            <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>
                        </a>
                        <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>"><button type="button">Add to Cart</button></a>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>
</body>
</html>