<?php
// config.php - single source of truth for DB connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "registration_form";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use UTF-8
$conn->set_charset("utf8mb4");
?>
