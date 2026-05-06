<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
include '../core/db.php';
include '../core/scratchcard_service.php';

if(isset($_GET['confirm'])) {
    $payment_id = (int)$_GET['confirm'];

    // 1. Update payment status
    $conn->query("UPDATE payments SET status='CONFIRMED' WHERE id='$payment_id'");

    // 2. Assign scratch card
    $pin = assignScratchCard($payment_id);

    echo "Payment confirmed! Assigned PIN: $pin<br>";
}

// Display list of PENDING payments
$result = $conn->query("SELECT * FROM payments ORDER BY created_at DESC");

echo "<h3>Pending Payments</h3>";
echo "<table border='1'>
<tr><th>ID</th><th>Reference</th><th>Amount</th><th>Status</th><th>Action</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['reference']}</td>";
    echo "<td>₦{$row['amount']}</td>";
    echo "<td>{$row['status']}</td>";
    if($row['status'] == 'PENDING') {
        echo "<td><a href='?confirm={$row['id']}'>Confirm Payment</a></td>";
    } else {
        echo "<td>Confirmed</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
