<?php
include "../connctx.php";

// ─── RECEIVE CALLBACK DATA ─────────────────────────────
$txRef   = $_GET['tx_ref']           ?? $_POST['tx_ref']           ?? null;
$status  = $_GET['status']           ?? $_POST['status']           ?? null;
$transId = $_GET['transaction_id']   ?? $_POST['transaction_id']   ?? null;

// ─── VALIDATE REQUIRED PARAMS ──────────────────────────
if (!$txRef || !$transId) {
    // Log for debugging
    file_put_contents('callback_errors.log', json_encode([
        'time' => date('Y-m-d H:i:s'),
        'get'  => $_GET,
        'post' => $_POST,
        'server' => $_SERVER['REQUEST_URI'] ?? 'no uri'
    ]) . "\n", FILE_APPEND);
    
    die("Invalid callback: Missing transaction data. <a href='index.php'>Go back</a>");
}

// ─── AUTO-VERIFY WITH FLUTTERWAVE API ──────────────────
$fwSecretKey = getenv('FLW_SECRET_KEY');

if (!$fwSecretKey) {
    die("Payment system misconfigured: Missing API key");
}

$verifyUrl = "https://api.flutterwave.com/v3/transactions/{$transId}/verify";

$ch = curl_init($verifyUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $fwSecretKey,
        'Content-Type: application/json'
    ],
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_TIMEOUT        => 30
]);
$response = curl_exec($ch);
$err      = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($err || $httpCode !== 200) {
    $failNote = "FW verify failed: HTTP $httpCode | $err | $response";
    $up = $conn->prepare("UPDATE payments SET status='failed', notes=? WHERE reference=?");
    $up->bind_param("ss", $failNote, $txRef);
    $up->execute();
    
    header("Location: failed.php?ref=" . urlencode($txRef) . "&reason=verify_error");
    exit();
}

$verifyData = json_decode($response, true);

// ─── CHECK PAYMENT SUCCESS ─────────────────────────────
$isSuccess  = ($verifyData['status'] ?? '') === 'success';
$isPaid     = ($verifyData['data']['status'] ?? '') === 'successful';
$amountPaid = $verifyData['data']['amount'] ?? 0;
$currency   = $verifyData['data']['currency'] ?? '';

$finalStatus = ($isSuccess && $isPaid && $amountPaid >= 1000 && $currency === 'NGN') 
               ? 'completed' 
               : 'failed';

// ─── UPDATE DATABASE ───────────────────────────────────
$stmt = $conn->prepare("
    UPDATE payments 
    SET status = ?, 
        gateway_ref = ?, 
        paid_amount = ?, 
        paid_at = NOW(), 
        verified_payload = ?,
        callback_count = callback_count + 1
    WHERE reference = ?
");
$gatewayRef = $verifyData['data']['flw_ref'] ?? $transId;
$payload    = json_encode($verifyData);
$stmt->bind_param("sddss", $finalStatus, $gatewayRef, $amountPaid, $payload, $txRef);
$stmt->execute();

// ─── AUTO-FULFILL IF PAID ──────────────────────────────
if ($finalStatus === 'completed') {
    
    // Check if PIN already generated (prevent duplicates)
    $chk = $conn->prepare("SELECT pin_code FROM scratch_cards WHERE payment_ref = ?");
    $chk->bind_param("s", $txRef);
    $chk->execute();
    $chk->store_result();
    
    if ($chk->num_rows === 0) {
        // Generate new PIN: XXXX-XXXX-XXXX format
        $pin = implode('-', str_split(strtoupper(bin2hex(random_bytes(6))), 4));
        
        $card = $conn->prepare("
            INSERT INTO scratch_cards 
            (payment_ref, pin_code, amount, status, generated_at) 
            VALUES (?, ?, 1000, 'active', NOW())
        ");
        $card->bind_param("ss", $txRef, $pin);
        $card->execute();
    } else {
        $chk->bind_result($pin);
        $chk->fetch(); // Use existing PIN
    }
    $chk->close();
    
    // Redirect to success with PIN
    header("Location: success.php?ref=" . urlencode($txRef) . "&pin=" . urlencode($pin));
    
} else {
    header("Location: failed.php?ref=" . urlencode($txRef) . "&reason=" . urlencode($verifyData['data']['status'] ?? 'unknown'));
}
exit();