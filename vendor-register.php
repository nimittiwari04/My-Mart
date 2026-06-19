<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['shop_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'vendor';

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password_hash, role, shipping_address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $hashed_password, $role, $address);

    if ($stmt->execute()) {
        $message = "<p style='color: green; text-align: center; font-weight: bold; margin-bottom:15px;'>Vendor account created successfully! You can now login.</p>";
    } else {
        $message = "<p style='color: red; text-align: center; font-weight: bold; margin-bottom:15px;'>Error: That email might already be registered.</p>";
    }
    
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration - MyMart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="main-header" style="justify-content: center;">
            <div class="logo">
                <h1>MyMart Vendor Portal</h1>
            </div>
        </div>
    </header>

    <div class="login-container" style="max-width: 500px;">
        <h2>Register Your Local Shop</h2>
        <p>Join MyMart and start selling your essentials online.</p>
        
        <?php echo $message; ?>

        <form action="vendor-register.php" method="POST">
            <label for="shop_name">Shop / Vendor Name</label>
            <input type="text" id="shop_name" name="shop_name" placeholder="e.g., Sharma General Store" required>
            
            <label for="email">Business Email</label>
            <input type="email" id="email" name="email" placeholder="shop@example.com" required>

            <label for="phone">Contact Number</label>
            <input type="text" id="phone" name="phone" placeholder="10-digit mobile number" required>

            <label for="address">Shop Address</label>
            <input type="text" id="address" name="address" placeholder="Full shop address in Sagar" required>
            
            <label for="password">Create Password</label>
            <input type="password" id="password" name="password" placeholder="Create a strong password" required>
            
            <button type="submit">Register as Vendor</button>
        </form>

        <p style="margin-top: 15px;">Already a registered vendor? <a href="login.php" style="color: #0078ad; font-weight:bold;">Login here</a></p>
        <p><a href="index.php">Return to MyMart Homepage</a></p>
    </div>

</body>
</html>