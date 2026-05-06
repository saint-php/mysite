<?php
include "connctx.php";
$user = "admin";
$pass = password_hash("132009saint", PASSWORD_DEFAULT);
$name = "saint";

$conn->query("INSERT INTO admin_accounts (username, password, fullname) VALUES ('$user', '$pass', '$name')");
echo "Admin created successfully!";
?>