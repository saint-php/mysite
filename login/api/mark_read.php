<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$notif_id = $data['notification_id'] ?? 0;

$conn = new mysqli("localhost", "root", "", "users");

$stmt = $conn->prepare("INSERT IGNORE INTO notification_reads (notification_id, student_id, read_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $notif_id, $_SESSION['user_id']);
$stmt->execute();

echo json_encode(['success' => true]);