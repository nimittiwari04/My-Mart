<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// If the user submits the payment form (Card, UPI ID, or QR Confirmation)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Simulate successful payment by emptying the cart
    $delete_stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $delete_stmt->bind_param("i", $user_id);
    $delete_stmt->execute();

    header("Location: success.php");
    exit();
}

// Calculate the total bill
$query = "SELECT SUM(p.price * c.quantity) AS final_total FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$final_total = $row['final_total'] ?? 0;

if ($final_total == 0) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Checkout - MyMart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .tab-btn {
            flex: 1;
            padding: 12px 5px;
            background: none;
            border: none;
            font-size: 15px;
            font-weight: bold;
            color: #777;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        .tab-btn.active {
            color: #0078ad;
            border-bottom: 3px solid #0078ad;
        }
        .payment-section {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        .payment-section.active {
            display: block;
        }
        .upi-apps {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            color: #555;
            font-weight: bold;
        }
        .qr-container {
            text-align: center;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            border: 1px dashed #ccc;
            margin-bottom: 20px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body style="background-color: #f1f3f6;">
    <header>
        <div class="main-header" style="justify-content: center;">
            <div class="logo"><h1>MyMart Secure Checkout 🔒</h1></div>
        </div>
    </header>

    <main style="max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333; margin-bottom: 5px;">Payment Details</h2>
        <p style="text-align: center; color: #777; margin-bottom: 20px;">Amount to pay: <strong style="color: #0078ad; font-size: 20px;">₹<?php echo $final_total; ?></strong></p>

        <div class="payment-tabs">
            <button type="button" class="tab-btn active" onclick="switchTab('qr')">Scan QR</button>
            <button type="button" class="tab-btn" onclick="switchTab('upi')">UPI ID</button>
            <button type="button" class="tab-btn" onclick="switchTab('card')">Card</button>
        </div>

        <form action="checkout.php" method="POST" id="payment-form">
            
            <div id="qr-section" class="payment-section active">
                <div class="qr-container">
                    <p style="margin-bottom: 15px; color: #555; font-weight: bold;">Scan with any UPI App</p>
                    
                    <img src="images/qr.jpeg" alt="UPI QR Code" style="width: 180px; height: 180px; object-fit: contain; border: 5px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 8px;">
                    
                    <div class="upi-apps" style="margin-top: 15px; font-size: 14px;">
                        <span>GPay</span> • <span>PhonePe</span> • <span>Paytm</span>
                    </div>
                </div>
                <p style="font-size: 13px; color: #777; margin-bottom: 15px; text-align: center;">Please transfer exactly ₹<?php echo $final_total; ?> to confirm your order.</p>
                <button type="submit" style="width: 100%; background: #28a745; color: white; padding: 15px; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer;">I have completed the payment on my phone</button>
            </div>

            <div id="upi-section" class="payment-section">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Enter UPI ID</label>
                <input type="text" id="upi-input" placeholder="e.g. rahul@oksbi or 9876543210@ybl" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
                <p style="font-size: 12px; color: #777; margin-bottom: 20px; text-align: center;">A payment request will be sent to your UPI app.</p>
                <button type="submit" style="width: 100%; background: #28a745; color: white; padding: 15px; border: none; border-radius: 4px; font-size: 18px; font-weight: bold; cursor: pointer;">Pay ₹<?php echo $final_total; ?></button>
            </div>

            <div id="card-section" class="payment-section">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Name on Card</label>
                <input type="text" id="card-name" placeholder="e.g. Rahul Kumar" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Card Number</label>
                <input type="text" id="card-num" placeholder="XXXX-XXXX-XXXX-XXXX" pattern="\d{16}" title="Enter a 16 digit card number" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Expiry Date</label>
                        <input type="text" id="card-exp" placeholder="MM/YY" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">CVV</label>
                        <input type="password" id="card-cvv" placeholder="***" pattern="\d{3}" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: #0078ad; color: white; padding: 15px; border: none; border-radius: 4px; font-size: 18px; font-weight: bold; cursor: pointer;">Pay ₹<?php echo $final_total; ?> Securely</button>
            </div>

        </form>
        <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #999;">🔒 256-bit SSL Encrypted Transaction</p>
    </main>

    <script>
        function switchTab(tabName) {
            // Reset active classes
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.payment-section').forEach(sec => sec.classList.remove('active'));
            
            // Remove required attributes from all inputs initially
            document.querySelectorAll('input').forEach(input => input.removeAttribute('required'));

            // Activate chosen tab and set its inputs to required
            if(tabName === 'qr') {
                document.querySelectorAll('.tab-btn')[0].classList.add('active');
                document.getElementById('qr-section').classList.add('active');
            } 
            else if(tabName === 'upi') {
                document.querySelectorAll('.tab-btn')[1].classList.add('active');
                document.getElementById('upi-section').classList.add('active');
                document.getElementById('upi-input').setAttribute('required', 'true');
            } 
            else if (tabName === 'card') {
                document.querySelectorAll('.tab-btn')[2].classList.add('active');
                document.getElementById('card-section').classList.add('active');
                document.getElementById('card-name').setAttribute('required', 'true');
                document.getElementById('card-num').setAttribute('required', 'true');
                document.getElementById('card-exp').setAttribute('required', 'true');
                document.getElementById('card-cvv').setAttribute('required', 'true');
            }
        }
    </script>
</body>
</html>