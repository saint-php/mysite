<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
session_start();
include '../core/db.php';

$student_id = $_SESSION['student_id'];

$pin = $conn->query("
SELECT s.pin_code 
FROM scratch_cards s
JOIN payments p ON p.id = s.assigned_to_payment
WHERE p.payer_id='$student_id'
ORDER BY s.id DESC LIMIT 1
")->fetch_assoc();

if($pin) {
    echo "Your Scratch Card PIN: " . htmlspecialchars($pin['pin_code']);
} else {
    echo "No PIN assigned yet. Please wait for payment confirmation.";
}
