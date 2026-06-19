<?php
session_start();
require 'db.php'; // Connects to our database

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Search the database for the user's email
    $stmt = $conn->prepare("SELECT user_id, name, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the email exists, check the password
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            // Password is correct! Start a session.
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // If it's a shop owner, send them to the dashboard
            if ($user['role'] == 'vendor') {
                header("Location: vendor-dashboard.php");
            } else {
                header("Location: index.php"); // Send normal customers home
            }
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="main-header" style="justify-content: center;">
            <div class="logo">
                <h1>MyMart</h1>
            </div>
        </div>
    </header>

    <div class="login-container">
        <h2>Welcome Back</h2>
        <p>Please login to continue</p>
        
        <?php if($error != '') echo "<p style='color:red; font-weight:bold; margin-bottom:15px;'>$error</p>"; ?>

        <form action="login.php" method="POST">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            
            <button type="submit">Login</button>
        </form>

        <p style="margin-top:15px;">New Customer? <a href="register.php" style="color:#0078ad; font-weight:bold;">Create an Account</a></p>
        <p>Want to sell on MyMart? <a href="vendor-register.php" style="color:#ffc107; font-weight:bold; background:#333; padding:2px 5px; border-radius:3px;">Register as a Vendor</a></p>
        <p style="margin-top:10px;"><a href="index.php">Skip to Homepage (Guest)</a></p>
    </div>
</body>
</html>