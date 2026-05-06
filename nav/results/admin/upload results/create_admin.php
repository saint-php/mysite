<?php
include "connctx.php";

/*
⚠️ IMPORTANT:
- Run this file ONCE
- DELETE it immediately after success
*/

$username = "admin1";        // CHANGE THIS
$password = "Admin@123";    // CHANGE THIS

// Hash password securely
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check if username already exists
$check = $conn->prepare("SELECT id FROM main_admin WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("❌ Admin username already exists.");
}
$check->close();

// Insert admin
$stmt = $conn->prepare(
    "INSERT INTO main_admin (username, password) VALUES (?, ?)"
);
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo "✅ Admin created successfully!<br><br>";
    echo "<strong>Username:</strong> {$username}<br>";
    echo "<strong>Password:</strong> {$password}<br><br>";
    echo "⚠️ DELETE this file immediately!";
} else {
    echo "❌ Error creating admin: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
