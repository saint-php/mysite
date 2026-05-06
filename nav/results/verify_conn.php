<?php
$verifyConn = new mysqli("localhost", "root", "", "users");

if ($verifyConn->connect_error) {
    die("Verification DB connection failed: " . $verifyConn->connect_error);
}
