<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) && !isset($_SESSION['reg_number'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    echo json_encode(['error' => 'DB Error']);
    exit();
}

// Get student info including class
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, registration_number, class_level, class FROM info_user WHERE id = ?");
    $stmt->bind_param("i", $user_id);
} else {
    $reg = $_SESSION['reg_number'];
    $stmt = $conn->prepare("SELECT id, registration_number, class_level, class FROM info_user WHERE registration_number = ?");
    $stmt->bind_param("s", $reg);
}
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo json_encode(['error' => 'User not found']);
    exit();
}

$reg_number = $user['registration_number'];
$class = $user['class'] ?? '';
$class_level = $user['class_level'] ?? '';
$user_id = $user['id'];

// Fetch notifications for this student (now includes class_level targeting)
$sql = "SELECT * FROM notifications 
        WHERE (
            target_audience = 'all'
            OR (target_audience = 'specific_student' AND target_id = ?)
            OR (target_audience = 'specific_class' AND target_id = ?)
            OR (target_audience = 'class_level' AND target_id = ?)
        )
        AND (expires_at IS NULL OR expires_at > NOW())
        ORDER BY created_at DESC 
        LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $reg_number, $class, $class_level);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
$unread_count = 0;

while ($row = $result->fetch_assoc()) {
    // Check if this student has read it
    $read_stmt = $conn->prepare("SELECT id FROM notification_reads WHERE notification_id = ? AND student_id = ?");
    $read_stmt->bind_param("ii", $row['id'], $user_id);
    $read_stmt->execute();
    $is_read = $read_stmt->get_result()->num_rows > 0;
    $read_stmt->close();
    
    if (!$is_read) $unread_count++;
    
    $notifications[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'message' => $row['message'],
        'type' => $row['type'],
        'sender_role' => $row['sender_role'],
        'created_at' => $row['created_at'],
        'is_read' => $is_read,
        'time_ago' => timeAgo($row['created_at'])
    ];
}

echo json_encode([
    'success' => true,
    'unread_count' => $unread_count,
    'notifications' => $notifications
]);

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff/60) . ' min ago';
    if ($diff < 86400) return floor($diff/3600) . ' hr ago';
    if ($diff < 604800) return floor($diff/86400) . ' days ago';
    return date('M j, Y', $time);
}