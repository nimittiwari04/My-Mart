<?php
session_start();
require 'db.php';

// SECURITY CHECK: Kick them out to the login page if they aren't logged in as a vendor!
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: login.php");
    exit();
}

$message = '';

// If the vendor clicks "Add Product", save it to the database
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $vendor_id = $_SESSION['user_id']; // Automatically tag the product to THIS specific vendor

    // We use a default image path for now
    $stmt = $conn->prepare("INSERT INTO products (product_name, price, category, stock_quantity, vendor_id, image_path) VALUES (?, ?, ?, ?, ?, 'images/default.jpg')");
    $stmt->bind_param("sdsii", $product_name, $price, $category, $stock, $vendor_id);
    
    if ($stmt->execute()) {
        $message = "<p style='color: green; font-weight:bold; margin-bottom: 15px;'>Product added successfully!</p>";
    } else {
        $message = "<p style='color: red; font-weight:bold; margin-bottom: 15px;'>Error adding product.</p>";
    }
    $stmt->close();
}

// Fetch THIS specific vendor's inventory from the database to display in the table
$vendor_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM products WHERE vendor_id = $vendor_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Dashboard - MyMart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard { padding: 40px 20px; max-width: 1000px; margin: 0 auto; }
        .dashboard-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { display: flex; flex-direction: column; text-align: left; }
        .form-group label { margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-primary { background: #0078ad; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; margin-top: 15px; width: 100%; font-weight: bold; font-size: 16px; }
        .btn-primary:hover { background: #005f8a; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left;}
        th, td { padding: 12px; border-bottom: 1px solid #ddd; }
        th { background: #f1f1f1; color: #0078ad;}
    </style>
</head>
<body>
    <header>
        <div class="top-bar">
            <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['name']); ?> (Vendor)</strong></span>
        </div>
        <div class="main-header">
            <div class="logo"><h1>MyMart Dashboard</h1></div>
            <div class="user-actions">
                <a href="logout.php" style="color: red; font-weight: bold;">Logout</a>
            </div>
        </div>
    </header>

    <main class="dashboard">
        <h2>Welcome to your Shop Dashboard!</h2>
        <p style="margin-bottom: 20px; color: #666;">Manage your inventory and track your local sales here.</p>
        
        <div class="dashboard-card">
            <h3 style="border-left: 5px solid #0078ad; padding-left: 10px; margin-bottom: 20px;">Add New Product</h3>
            <?php echo $message; ?>
            <form action="vendor-dashboard.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" placeholder="e.g. 1kg Basmati Rice" required>
                    </div>
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" placeholder="e.g. 120" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Groceries">Groceries</option>
                            <option value="Fruits">Fruits & Vegetables</option>
                            <option value="Snacks">Snacks</option>
                            <option value="Beverages">Beverages</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock" placeholder="e.g. 50" required>
                    </div>
                </div>
                <button type="submit" name="add_product" class="btn-primary">Add Product to Store</button>
            </form>
        </div>

        <div class="dashboard-card">
            <h3 style="border-left: 5px solid #0078ad; padding-left: 10px; margin-bottom: 20px;">Your Current Inventory</h3>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock Left</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td style="font-weight: bold;">₹<?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo htmlspecialchars($row['stock_quantity']); ?> units</td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>No products added yet. Start adding some above!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>