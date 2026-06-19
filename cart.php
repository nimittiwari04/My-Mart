<?php
session_start();
require 'db.php';

// Must be logged in to view cart
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch items by joining the cart table with the products table
$query = "SELECT c.cart_id, p.product_name, p.price, c.quantity, (p.price * c.quantity) AS subtotal 
          FROM cart c 
          JOIN products p ON c.product_id = p.product_id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - MyMart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .qty-btn {
            background-color: #f1f3f6;
            color: #333;
            border: 1px solid #ccc;
            padding: 5px 12px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
            font-size: 16px;
            transition: 0.2s;
        }
        .qty-btn:hover { background-color: #e0e0e0; }
        .qty-display {
            font-size: 16px;
            font-weight: bold;
            min-width: 30px;
            text-align: center;
        }
        .error-msg {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: bold;
            border-left: 5px solid #c62828;
        }
    </style>
</head>
<body style="background-color: #f1f3f6;">
    <header>
        <div class="main-header" style="background: white;">
            <div class="logo"><h1>MyMart Cart</h1></div>
            <div class="user-actions"><a href="index.php" style="color: #0078ad; font-weight: bold;">Continue Shopping</a></div>
        </div>
    </header>
    <main style="max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        
        <?php if(isset($_SESSION['cart_error'])): ?>
            <div class="error-msg">
                ⚠ <?php echo $_SESSION['cart_error']; unset($_SESSION['cart_error']); ?>
            </div>
        <?php endif; ?>

        <h2 style="border-bottom: 2px solid #0078ad; padding-bottom: 10px; margin-bottom: 20px;">Your Shopping Bag</h2>
        
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f9f9f9;">
                    <th style="padding: 15px; border-bottom: 2px solid #ddd;">Product</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd;">Price</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd; text-align: center;">Quantity</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd;">Subtotal</th>
                    <th style="padding: 15px; border-bottom: 2px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($item = $result->fetch_assoc()): $total += $item['subtotal']; ?>
                    <tr>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;">₹<?php echo htmlspecialchars($item['price']); ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee; text-align: center;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                                <a href="update-cart.php?id=<?php echo $item['cart_id']; ?>&action=decrease" class="qty-btn">-</a>
                                <span class="qty-display"><?php echo htmlspecialchars($item['quantity']); ?></span>
                                <a href="update-cart.php?id=<?php echo $item['cart_id']; ?>&action=increase" class="qty-btn">+</a>
                            </div>
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee; font-weight: bold;">₹<?php echo htmlspecialchars($item['subtotal']); ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;">
                            <a href="remove-from-cart.php?id=<?php echo $item['cart_id']; ?>" style="color: white; background: #e74c3c; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: bold;">✖</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #777;">
                            <h3 style="margin-bottom: 10px;">Your cart is empty!</h3>
                            <a href="index.php" style="color: #0078ad; text-decoration: none; font-weight: bold;">Browse products</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if($total > 0): ?>
        <div style="text-align: right; margin-top: 30px;">
            <h3 style="font-size: 24px; color: #333;">Final Total: <span style="color: #0078ad;">₹<?php echo $total; ?></span></h3>
            <a href="checkout.php" style="text-decoration: none;">
                <button style="background: #fb641b; color: white; padding: 15px 30px; border: none; border-radius: 4px; cursor: pointer; margin-top: 15px; font-weight: bold; font-size: 16px;">PROCEED TO CHECKOUT</button>
            </a>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>