<?php
include "../connctx.php";

/*
|--------------------------------------------------------------------------
| PUBLIC PAYMENT REFERENCE GENERATION
|--------------------------------------------------------------------------
*/

// Amount for scratch card
$amount = 1000;

// Generate unique payment reference
$reference = "SCR_" . strtoupper(bin2hex(random_bytes(5)));

// Insert payment record (NO student_id)
$sql = "
INSERT INTO payments (amount, reference, status)
VALUES (?, ?, 'pending')
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $amount, $reference);
$stmt->execute();

// Redirect to next page with reference
header("Location: payment_instruction.php?ref=" . urlencode($reference));
exit();

