<?php
session_start();
include "../connctx.php";

$reg_no = $_SESSION['reg_no'] ?? null;
$email = $_SESSION['email'] ?? null;
$phone = $_SESSION['phone'] ?? null;

if (!$reg_no) {
    header("Location: login.php");
    exit;
}

// Check for existing valid PIN
$stmt = $conn->prepare("
    SELECT pin, payment_status, pin_status, expires_at 
    FROM payments 
    WHERE student_reg = ? 
    AND expires_at > NOW() 
    ORDER BY id DESC 
    LIMIT 1
");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

$has_valid_pin = false;
if ($existing && $existing['payment_status'] === 'success' && $existing['pin_status'] === 'unused') {
    $has_valid_pin = true;
    $current_pin = $existing['pin'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - EPGA</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #174736; }
        .pin-box { background: #e8f5e9; border-left: 4px solid #174736; padding: 15px; margin: 15px 0; }
        .pin-code { font-size: 24px; letter-spacing: 3px; color: #174736; font-weight: bold; }
        .pay-btn { display: inline-block; padding: 15px 30px; background: #174736; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; }
        .pending { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome, <?= htmlspecialchars($reg_no) ?></h2>
    
    <?php if ($has_valid_pin): ?>
        <div class="pin-box">
            <p>Your Active PIN:</p>
            <div class="pin-code"><?= htmlspecialchars($current_pin) ?></div>
            <p style="font-size: 12px; color: #666;">Valid until: <?= htmlspecialchars($existing['expires_at']) ?></p>
        </div>
        <a href="check_result.php" class="pay-btn">Check Result Now</a>
        
    <?php elseif ($existing && $existing['payment_status'] === 'pending'): ?>
        <div class="status pending">
            Payment pending... Complete payment to receive PIN.
        </div>
        <p>Reference: <?= htmlspecialchars($existing['reference']) ?></p>
        <a href="retry_payment.php?ref=<?= urlencode($existing['reference']) ?>" class="pay-btn">Complete Payment</a>
        
    <?php else: ?>
        <p>Result check requires ₦1,000 scratch card PIN</p>
        <a href="initiate_payment.php" class="pay-btn">Pay ₦1,000 & Get PIN</a>
    <?php endif; ?>
</div>

</body>
</html>