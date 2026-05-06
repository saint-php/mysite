
<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "Admin_user";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

?>
