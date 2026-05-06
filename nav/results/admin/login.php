
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">



<?php
session_start();
require_once "../connctx.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = trim($_POST['admin_name'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($admin !== '' && $pass !== '') {
        $stmt = $conn->prepare(
            "SELECT id, password FROM admins WHERE admin_name = ? LIMIT 1"
        );
        $stmt->bind_param("s", $admin);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $hash);
            $stmt->fetch();

            if (password_verify($pass, $hash)) {
                session_regenerate_id(true); // prevent session fixation
                $_SESSION['admin_id']   = $id;
                $_SESSION['admin_name'] = $admin;

                header("Location: index.php");
                exit;
            }
        }

        $stmt->close();
    }

    $message = "❌ Invalid admin name or password";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
</head>
<body>

<h2>🔐 Admin Login</h2>

<form method="post" autocomplete="off">
    <input type="text" name="admin_name" placeholder="Admin Name" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<?php if ($message): ?>
    <p style="color:red;">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

</body>
</html>
