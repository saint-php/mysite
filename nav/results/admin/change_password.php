<?php
session_start();
include "../connctx.php";

// 🔒 Protect page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = trim($_POST['current_password']);
    $new     = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if ($new !== $confirm) {
        $message = "❌ New passwords do not match";
    } else {
        // Get current password hash from DB
        $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['admin_id']);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();

        if (!password_verify($current, $hash)) {
            $message = "❌ Current password is incorrect";
        } else {
            // Update password
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $upd->bind_param("si", $newHash, $_SESSION['admin_id']);
            if ($upd->execute()) {
                $message = "✅ Password updated successfully";
            } else {
                $message = "❌ Error updating password";
            }
            $upd->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
</head>
<body>
<h2>🔑 Change Password</h2>

<form method="post">
    <input type="password" name="current_password" placeholder="Current Password" required><br><br>
    <input type="password" name="new_password" placeholder="New Password" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br><br>
    <button type="submit">Change Password</button>
</form>

<p style="color:red;"><?= $message ?></p>

<p><a href="index.php">⬅ Back to Admin Dashboard</a></p>
</body>
</html>
