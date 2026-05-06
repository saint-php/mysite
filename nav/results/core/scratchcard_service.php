<?php
function assignScratchCard($payment_id) {
    global $conn;

    $card = $conn->query("SELECT * FROM scratch_cards WHERE status='UNUSED' LIMIT 1")->fetch_assoc();

    if ($card) {
        $pin_id = $card['id'];
        $conn->query("UPDATE scratch_cards SET status='USED', assigned_to_payment='$payment_id' WHERE id='$pin_id'");
        return $card['pin'];
    } else {
        return "No scratch cards available!";
    }
}
