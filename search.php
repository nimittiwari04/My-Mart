<?php
session_start();
require 'db.php';

// Get the search query from the URL
$query = isset($_GET['query']) ? $_GET['query'] : '';
$search_term = "%$query%";

// Search the database for products matching the name
$stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE ? OR category LIKE ?");
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$results = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="top-bar"><span>Delivering to: <strong>Sagar, 470003</strong></span></div>
        <div class="main-header">
            <div class="logo"><h1>MyMart</h1></div>
            <div class="search-box">
                <form action="search.php" method="GET">
                    <input type="text" name="query" placeholder="Search essentials, groceries..." value="<?php echo htmlspecialchars($query); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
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
            <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
        </section>

        <section class="products">
            <div class="product-grid">
                <?php if ($results->num_rows > 0): ?>
                    <?php while($product = $results->fetch_assoc()): ?>
                        <div class="product-card">
                            <a href="product-details.php?id=<?php echo $product['product_id']; ?>">
                                <div class="product-image"><img src="images/default.jpg" alt="Product"></div>
                                <h4><?php echo htmlspecialchars($product['product_name']); ?></h4>
                                <p class="price">₹<?php echo htmlspecialchars($product['price']); ?></p>
                            </a>
                            <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>">
                                <button type="button">Add to Cart</button>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align: center; width: 100%; grid-column: 1 / -1; padding: 40px; color: #777;">
                        We couldn't find any products matching your search.
                    </p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <footer><div class="copyright"><p>&copy; 2026 MyMart. All rights reserved.</p></div></footer>
</body>
</html>