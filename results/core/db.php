<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "registration_form";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed");
}
