<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$math = $_POST['mathematics'];
$eng = $_POST['english'];
$sci = $_POST['science'];
$social = $_POST['social_studies'];

$stmt = $conn->prepare("INSERT INTO student_results 
(user_id, mathematics, english, science, social_studies)
VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param("iiiii", $user_id, $math, $eng, $sci, $social);

if ($stmt->execute()) {
    header("Location: dashboard.php?msg=success");
    exit();
} else {
    echo "Failed to upload: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
