<?php
include '../core/db.php';
include '../core/scratchcard_service.php';

$data = json_decode(file_get_contents("php://input"), true);

$reference = $data['data']['reference'];
$status = $data['data']['status'];

if ($status === 'success') {
    $conn->query("
        UPDATE payments 
        SET status='CONFIRMED'
        WHERE reference='$reference'
    ");

    assignScratchCard($reference);
}
