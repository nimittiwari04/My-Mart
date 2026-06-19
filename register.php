<?php
// Include the database connection
require 'db.php';

$message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    
    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Set the role specifically to 'customer'
    $role = 'customer';

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password_hash, role, shipping_address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $hashed_password, $role, $address);

    if ($stmt->execute()) {
        $message = "<p style='color: green; text-align: center; font-weight: bold; margin-bottom:15px;'>Account created successfully! <a href='login.php' style='color:#0078ad;'>Login here</a></p>";
    } else {
        $message = "<p style='color: red; text-align: center; font-weight: bold; margin-bottom:15px;'>Error: That email is already registered.</p>";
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
    <title>Customer Sign Up - MyMart</title>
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

    <div class="login-container" style="max-width: 500px;">
        <h2>Create an Account</h2>
        <p>Sign up to order fresh daily essentials.</p>
        
        <?php echo $message; ?>

        <form action="register.php" method="POST">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="e.g., Nimit Tiwari" required>
            
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="phone">Mobile Number</label>
            <input type="text" id="phone" name="phone" placeholder="10-digit mobile number" required>

            <label for="address">Delivery Address</label>
            <input type="text" id="address" name="address" placeholder="Full delivery address" required>
            
            <label for="password">Create Password</label>
            <input type="password" id="password" name="password" placeholder="Create a strong password" required>
            
            <button type="submit">Sign Up</button>
        </form>

        <p style="margin-top: 15px;">Already have an account? <a href="login.php" style="color: #0078ad; font-weight:bold;">Login here</a></p>
        <p><a href="index.php">Return to Homepage</a></p>
    </div>

</body>
</html>