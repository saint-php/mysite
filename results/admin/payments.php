<?php
include '../core/db.php';
include '../core/scratchcard_service.php';

// Fallback functions if scratchcard_service.php doesn't have them
if (!function_exists('getCardStock')) {
    function getCardStock($conn) {
        $result = $conn->query("SELECT COUNT(*) as count FROM scratch_cards WHERE LOWER(status) = 'unused'");
        $row = $result->fetch_assoc();
        return (int)$row['count'];
    }
}
if (!function_exists('getStockThreshold')) {
    function getStockThreshold() {
        return 5;
    }
}

// Stock display
$stock = getCardStock($conn);
$threshold = getStockThreshold();

echo "<div style='padding:15px;margin-bottom:15px;border-radius:5px;";
if ($stock == 0) {
    echo "background:#ffebee;color:#c62828;'>⚠️ OUT OF STOCK! New cards will auto-generate on next confirmation.";
} elseif ($stock < $threshold) {
    echo "background:#fff3e0;color:#ef6c00;'>⚠️ LOW STOCK: Only $stock card(s) remaining.";
} else {
    echo "background:#e8f5e9;color:#2e7d32;'>✅ Stock Level: $stock card(s) available.";
}
echo "</div>";

// Handle confirmation
if(isset($_GET['confirm'])) {
    $payment_id = (int)$_GET['confirm'];

    // Check if payment exists (status can be empty/pending/null)
    $stmt = $conn->prepare("SELECT * FROM payments WHERE id = ?");
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $check = $stmt->get_result();
    
    if($check->num_rows === 0) {
        echo "<div style='color:red;padding:10px;background:#ffebee;margin-bottom:10px;'>Error: Payment not found!</div>";
    } else {
        $payment = $check->fetch_assoc();
        
        // If already has PIN, don't assign again
        if (!empty($payment['assigned_pin'])) {
            echo "<div style='color:orange;padding:10px;background:#fff3e0;margin-bottom:10px;'>⚠️ Payment already confirmed! PIN: <strong>{$payment['assigned_pin']}</strong></div>";
        } else {
            // Assign scratch card
            $pin = assignScratchCard($payment_id, $conn);
            
            if ($pin && strpos($pin, "No scratch cards") === false) {
                // FIX: Use 'completed' (matches your enum) AND store assigned_pin
                $stmt = $conn->prepare("UPDATE payments SET status='completed', assigned_pin=?, pin_assigned_at=NOW() WHERE id = ?");
                $stmt->bind_param("si", $pin, $payment_id);
                $stmt->execute();
                
                echo "<div style='color:green;padding:10px;background:#e8f5e9;margin-bottom:10px;'>✅ Payment confirmed! Assigned PIN: <strong>$pin</strong></div>";
            } else {
                echo "<div style='color:red;padding:10px;background:#ffebee;margin-bottom:10px;'>❌ $pin</div>";
            }
        }
    }
}

// Display payments table
$result = $conn->query("SELECT * FROM payments ORDER BY created_at DESC");

echo "<h3>All Payments</h3>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>
<tr style='background:#f5f5f5;'>
    <th>ID</th><th>Reference</th><th>Amount</th><th>Status</th><th>Assigned PIN</th><th>Action</th>
</tr>";

while($row = $result->fetch_assoc()) {
    // FIX: Check if payment has assigned_pin OR status is completed
    $is_confirmed = !empty($row['assigned_pin']) || strtolower($row['status']) === 'completed';
    $status_display = $is_confirmed ? 'Completed' : (empty($row['status']) ? 'Pending' : ucfirst($row['status']));
    
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>" . htmlspecialchars($row['reference']) . "</td>";
    echo "<td>₦" . number_format($row['amount'], 2) . "</td>";
    echo "<td>" . $status_display . "</td>";
    echo "<td>" . ($row['assigned_pin'] ? "<strong style='color:#2e7d32;'>" . htmlspecialchars($row['assigned_pin']) . "</strong>" : "-") . "</td>";
    
    // FIX: Show Confirm button only if NOT confirmed (no assigned_pin)
    if(!$is_confirmed) {
        echo "<td><a href='?confirm={$row['id']}' onclick='return confirm(\"Confirm this payment?\");' style='color:green;font-weight:bold;'>Confirm Payment</a></td>";
    } else {
        echo "<td style='color:gray;'>✓ Confirmed</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Add manual generation button for admin
echo "<hr style='margin-top:20px;'>";
echo "<h4>Scratch Card Management</h4>";
echo "<form method='post' style='display:inline;'>
    <input type='hidden' name='generate_cards' value='1'>
    <button type='submit'>Generate 10 New Cards</button>
</form>";

if (isset($_POST['generate_cards'])) {
    $generated = autoGenerateCards($conn, 10);
    echo "<p style='color:green;'>$generated new scratch cards generated!</p>";
    echo "<meta http-equiv='refresh' content='2'>";
}
?>