<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Successful - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f1f3f6; text-align: center;">
    <header>
        <div class="main-header" style="justify-content: center;">
            <div class="logo"><h1>MyMart</h1></div>
        </div>
    </header>

    <main style="max-width: 600px; margin: 80px auto; background: white; padding: 50px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <div style="font-size: 80px; color: #28a745; margin-bottom: 20px;">✅</div>
        <h2 style="color: #333; margin-bottom: 10px;">Payment Successful!</h2>
        <p style="color: #666; font-size: 16px; margin-bottom: 30px;">Thank you for shopping with MyMart. Your daily essentials are being packed and will be delivered to your doorstep in Sagar shortly.</p>
        
        <a href="index.php" style="text-decoration: none;">
            <button style="background: #0078ad; color: white; padding: 12px 30px; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer;">Continue Shopping</button>
        </a>
    </main>
</body>
</html>