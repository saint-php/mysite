<?php
// ../core/scratchcard_service.php

function assignScratchCard($payment_id, $conn) {
    // Find unused card
    $stmt = $conn->prepare("SELECT id, pin FROM scratch_cards WHERE LOWER(status) = 'unused' ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Auto-generate if empty
        autoGenerateCards($conn, 10);
        
        // Try again
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return "No scratch cards available!";
        }
    }
    
    $card = $result->fetch_assoc();
    $pin = $card['pin'];
    
    // Mark card as used
    $stmt = $conn->prepare("UPDATE scratch_cards SET status='used', payment_id=?, used_at=NOW() WHERE id=?");
    $stmt->bind_param("ii", $payment_id, $card['id']);
    
    if (!$stmt->execute()) {
        return false;
    }
    
    // ALSO store PIN in payments table for easy retrieval
    $stmt = $conn->prepare("UPDATE payments SET assigned_pin=?, pin_assigned_at=NOW() WHERE id=?");
    $stmt->bind_param("si", $pin, $payment_id);
    $stmt->execute();
    
    return $pin;
}

function autoGenerateCards($conn, $count = 10) {
    $generated = 0;
    for ($i = 0; $i < $count; $i++) {
        $pin = generateUniquePin($conn);
        if ($pin) {
            $stmt = $conn->prepare("INSERT INTO scratch_cards (pin, status, created_at) VALUES (?, 'unused', NOW())");
            $stmt->bind_param("s", $pin);
            if ($stmt->execute()) $generated++;
        }
    }
    return $generated;
}

function generateUniquePin($conn) {
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $digits = '';
        for ($i = 0; $i < 16; $i++) {
            $digits .= mt_rand(0, 9);
        }
        $pin = substr($digits, 0, 4) . '-' . 
               substr($digits, 4, 4) . '-' . 
               substr($digits, 8, 4) . '-' . 
               substr($digits, 12, 4);
        
        $stmt = $conn->prepare("SELECT id FROM scratch_cards WHERE pin = ?");
        $stmt->bind_param("s", $pin);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            return $pin;
        }
    }
    return false;
}
?>