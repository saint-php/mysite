<?php
session_start();
include '../core/db.php';

// Validate reference
$reference = $_GET['ref'] ?? $_SESSION['payment_ref'] ?? '';

if (!$reference) {
    exit("Invalid access.");
}

// Fetch payment with assigned PIN
$stmt = $conn->prepare("
    SELECT id, reference, amount, status, assigned_pin, pin_assigned_at, created_at 
    FROM payments 
    WHERE reference = ?
");
$stmt->bind_param("s", $reference);

if (!$stmt->execute()) {
    exit("Database error.");
}

$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    exit("Payment not found.");
}

$status = strtolower($payment['status'] ?? '');
$has_pin = !empty($payment['assigned_pin']);

// Fallback: if no assigned_pin but status is completed, check scratch_cards table
$pin = $payment['assigned_pin'] ?? null;
if (!$pin && ($status === 'completed' || $status === 'confirmed')) {
    $scratch_stmt = $conn->prepare("SELECT pin FROM scratch_cards WHERE payment_id = ? AND status = 'used'");
    $scratch_stmt->bind_param("i", $payment['id']);
    $scratch_stmt->execute();
    $scratch_res = $scratch_stmt->get_result();
    $scratch_row = $scratch_res->fetch_assoc();
    if ($scratch_row) {
        $pin = $scratch_row['pin'];
    }
}

$is_confirmed = $has_pin || $status === 'completed' || $status === 'confirmed';
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Status</title>
<style>
body {
    font-family: Arial;
    background: #f5f7fa;
    max-width: 600px;
    margin: auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.success { border-left: 5px solid #4caf50; }
.pending { border-left: 5px solid #ff9800; }
.failed { border-left: 5px solid #f44336; }

.pin-box {
    text-align: center;
    margin-top: 20px;
    padding: 25px;
    background: #e8f5e9;
    border-radius: 10px;
    border: 2px dashed #4caf50;
}

.pin {
    font-size: 32px;
    letter-spacing: 6px;
    font-weight: bold;
    color: #2e7d32;
    margin: 15px 0;
}

.pin-hidden {
    filter: blur(8px);
    user-select: none;
}

button {
    background: #4caf50;
    color: white;
    padding: 12px 24px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    font-size: 16px;
    transition: background 0.2s;
}

button:hover {
    background: #45a049;
}

.warning {
    background: #fff3e0;
    padding: 15px;
    border-radius: 8px;
    color: #e65100;
    margin-top: 15px;
}

.success-msg {
    color: #2e7d32;
    font-weight: bold;
    margin-bottom: 10px;
}

.instruction {
    color: #666;
    font-size: 14px;
    margin-top: 10px;
}
</style>
</head>

<body>

<h2>Payment Details</h2>

<div class="card <?= $is_confirmed ? 'success' : ($status === 'failed' ? 'failed' : 'pending') ?>">
    <p><b>Reference:</b> <?= htmlspecialchars($payment['reference']) ?></p>
    <p><b>Amount:</b> ₦<?= number_format($payment['amount'], 2) ?></p>
    <p><b>Status:</b> <?= $is_confirmed ? '<span style="color:#4caf50;font-weight:bold;">Completed</span>' : ucfirst($status ?: 'Pending') ?></p>
    <p><b>Date:</b> <?= htmlspecialchars($payment['created_at']) ?></p>
</div>

<?php if ($is_confirmed && $pin): ?>

    <!-- PIN Display Section -->
    <div class="pin-box">
        <div class="success-msg">🎉 Payment Confirmed!</div>
        <p>Your scratch card PIN is ready:</p>
        
        <div class="pin pin-hidden" id="pinDisplay">
            <?= htmlspecialchars($pin) ?>
        </div>
        
        <button onclick="revealPin()" id="revealBtn">Click to Reveal PIN</button>
        
        <p class="instruction">
            ⚠️ Keep this PIN safe. It can only be used once.<br>
            <small>Assigned on: <?= $payment['pin_assigned_at'] ?? 'N/A' ?></small>
        </p>
    </div>

<?php elseif ($status === 'failed'): ?>

    <div class="card failed" style="margin-top: 15px;">
        <p><b>❌ Payment Failed</b></p>
        <p>Your payment could not be processed. Please try again or contact support.</p>
    </div>

<?php else: ?>

    <!-- Pending Status -->
    <div class="warning" style="margin-top: 15px;">
        <p><b>⏳ Payment Pending</b></p>
        <p>Your payment is being processed. Once confirmed by admin, your scratch card PIN will appear here.</p>
        <p style="margin-top: 10px;">
            <button onclick="location.reload()" style="background: #ff9800;">Refresh Page</button>
        </p>
    </div>

<?php endif; ?>

<script>
function revealPin() {
    const pin = document.getElementById('pinDisplay');
    const btn = document.getElementById('revealBtn');
    
    if (pin.classList.contains('pin-hidden')) {
        pin.classList.remove('pin-hidden');
        
        // Copy to clipboard
        navigator.clipboard.writeText(pin.textContent.trim()).then(() => {
            btn.textContent = 'Copied to Clipboard!';
            setTimeout(() => {
                btn.textContent = 'Hide PIN';
            }, 2000);
        }).catch(() => {
            btn.textContent = 'Hide PIN';
        });
    } else {
        pin.classList.add('pin-hidden');
        btn.textContent = 'Click to Reveal PIN';
    }
}
</script>

</body>
</html>