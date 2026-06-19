<?php
session_start();
require 'db.php';

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $cart_id = $_GET['id'];
    $action = $_GET['action'];
    $user_id = $_SESSION['user_id'];

    if ($action == 'increase') {
        // Step 1: Check current cart quantity AND maximum stock available
        $check_stmt = $conn->prepare("SELECT c.quantity AS cart_qty, p.stock_quantity FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.cart_id = ? AND c.user_id = ?");
        $check_stmt->bind_param("ii", $cart_id, $user_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // Step 2: Only increase if they haven't reached the stock limit
            if ($row['cart_qty'] < $row['stock_quantity']) {
                $update_stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE cart_id = ? AND user_id = ?");
                $update_stmt->bind_param("ii", $cart_id, $user_id);
                $update_stmt->execute();
            } else {
                // Give them a warning message!
                $_SESSION['cart_error'] = "Maximum stock reached! You cannot add more of this item.";
            }
        }
    } elseif ($action == 'decrease') {
        // Check current quantity first
        $stmt = $conn->prepare("SELECT quantity FROM cart WHERE cart_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if ($row['quantity'] > 1) {
                // Subtract 1 if they have more than 1
                $update_stmt = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE cart_id = ? AND user_id = ?");
                $update_stmt->bind_param("ii", $cart_id, $user_id);
                $update_stmt->execute();
            } else {
                // If they only have 1 and press '-', just remove the item entirely
                $delete_stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
                $delete_stmt->bind_param("ii", $cart_id, $user_id);
                $delete_stmt->execute();
            }
        }
    }
}

// Send them right back to their cart
header("Location: cart.php");
exit();
?>