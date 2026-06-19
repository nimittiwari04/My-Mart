<?php
session_start();
require 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // 1. Check max stock and current cart quantity
    $check_stmt = $conn->prepare("
        SELECT p.stock_quantity, IFNULL(c.quantity, 0) as cart_qty 
        FROM products p 
        LEFT JOIN cart c ON p.product_id = c.product_id AND c.user_id = ? 
        WHERE p.product_id = ?
    ");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        if ($row['cart_qty'] < $row['stock_quantity']) {
            if ($row['cart_qty'] > 0) {
                // Increment if already in cart
                $update_stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
                $update_stmt->bind_param("ii", $user_id, $product_id);
                $update_stmt->execute();
            } else {
                // Insert fresh
                $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
                $insert_stmt->bind_param("ii", $user_id, $product_id);
                $insert_stmt->execute();
            }
        } else {
            // They hit the limit from the product page! Send an alert to the cart page.
            $_SESSION['cart_error'] = "You cannot add more of this item to your cart. Max stock reached!";
            header("Location: cart.php");
            exit();
        }
    }

    // Send back to the page they were on
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>