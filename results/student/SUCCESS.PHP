<?php
$ref = $_GET['ref'] ?? 'Unknown';
$pin = $_GET['pin'] ?? 'Error';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; padding: 20px; text-align: center; }
        .success { color: #28a745; font-size: 48px; }
        .pin-box { background: #f8f9fa; border: 2px dashed #28a745; padding: 30px; 
                   margin: 20px 0; border-radius: 10px; }
        .pin { font-size: 32px; font-weight: bold; letter-spacing: 3px; color: #333; }
        .ref { color: #666; margin-top: 10px; }
        .warning { color: #856404; background: #fff3cd; padding: 15px; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="success">✅</div>
    <h1>Payment Successful!</h1>
    <p>Your scratch card PIN is ready:</p>
    
    <div class="pin-box">
        <div class="pin"><?php echo htmlspecialchars($pin); ?></div>
        <div class="ref">Reference: <?php echo htmlspecialchars($ref); ?></div>
    </div>
    
    <div class="warning">
        ⚠️ <strong>Important:</strong> Save this PIN now. It won't be shown again!
    </div>
    
    <p><a href="payment.php">Buy Another Card</a></p>
</body>
</html>