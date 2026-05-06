<?php
include "../connctx.php";

// Generate a unique transaction reference
$txRef = "TX-" . time() . "-" . rand(1000, 9999);

// Store pending payment in database first
$stmt = $conn->prepare("INSERT INTO payments (reference, amount, status, created_at) VALUES (?, 1000, 'pending', NOW())");
$stmt->bind_param("s", $txRef);
$stmt->execute();

// Your ngrok URL — UPDATE THIS every time you restart ngrok
$ngrokUrl = "https://your-ngrok-url.ngrok-free.app";

// Flutterwave config
$publicKey = "FLWPUBK_TEST-436f4ce1101a0558a7f07797dea86a92-X";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Scratch Card</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; }
        .card { border: 1px solid #ddd; padding: 30px; border-radius: 10px; text-align: center; }
        button { background: #f5a623; color: white; border: none; padding: 15px 40px; 
                 font-size: 18px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #e09420; }
        .price { font-size: 24px; color: #333; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🎫 Scratch Card</h1>
        <p class="price">₦1,000.00</p>
        <p>Get your 12-digit secure PIN instantly after payment</p>
        
        <!-- Flutterwave Pay Button -->
        <button onclick="makePayment()">Pay Now</button>
    </div>

    <!-- Load Flutterwave -->
    <script src="https://checkout.flutterwave.com/v3.js"></script>
    
    <script>
        function makePayment() {
            FlutterwaveCheckout({
                public_key: "<?php echo $publicKey; ?>",
                tx_ref: "<?php echo $txRef; ?>",
                amount: 1000,
                currency: "NGN",
                payment_options: "card,ussd,banktransfer",
                customer: {
                    email: "customer@email.com",
                    phone_number: "08012345678",
                    name: "Customer Name",
                },
                customizations: {
                    title: "Scratch Card Purchase",
                    description: "Payment for ₦1,000 scratch card",
                    logo: "https://your-logo-url.com/logo.png",
                },
                // After payment, Flutterwave redirects here
                redirect_url: "<?php echo $ngrokUrl; ?>/callback.php",
                
                callback: function(data) {
                    console.log("Payment response:", data);
                },
                onclose: function() {
                    // User closed popup without paying
                    console.log("Payment cancelled");
                }
            });
        }
    </script>
</body>
</html>