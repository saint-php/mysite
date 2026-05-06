<?php
session_start();

$ADMIN_PASSWORD = "132009saint";
$error = "";

if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        $_SESSION['LAST_ACTIVITY'] = time();
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "❌ Incorrect admin password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: Arial, sans-serif;
        }
        .login-box {
            background:#fff;
            padding:35px;
            width:350px;
            border-radius:10px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
            text-align:center;
        }
        h2 { margin-bottom:20px; color:#2a5298; }
        input {
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:15px;
        }
        button {
            width:100%;
            padding:12px;
            background:#2a5298;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }
        button:hover { background:#1e3c72; }
        .error { color:red; margin-top:10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Access</h2>
    <form method="post">
        <input type="password" name="admin_password" placeholder="Enter admin password" required>
        <button type="submit">Login</button>
    </form>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
