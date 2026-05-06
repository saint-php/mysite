<?php
session_start();

/* ================================
   ADMIN CONFIG
================================ */
$ADMIN_PASSWORD = "132009saint"; // change this
$TIMEOUT = 900; // 15 minutes

// Auto logout on inactivity
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $TIMEOUT)) {
    session_unset();
    session_destroy();
    header("Location: admin_login.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Block if not admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
