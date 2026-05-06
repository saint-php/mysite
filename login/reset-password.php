<?php
session_start();

/* DATABASE CONNECTION */
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* BLOCK DIRECT ACCESS */
if (!isset($_SESSION['reset_user']['id'])) {
    header("Location: forgot-password.php");
    exit();
}

$error = "";

/* FORM SUBMISSION */
if (isset($_POST['reset'])) {

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id   = $_SESSION['reset_user']['id'];

        $stmt = $conn->prepare(
            "UPDATE info_user SET pass = ? WHERE id = ?"
        );

        if ($stmt) {
            $stmt->bind_param("si", $hash, $id);
            $stmt->execute();
            $stmt->close();

            /* CLEAN SESSION */
            unset($_SESSION['reset_user']);

            header("Location: index.php");
            exit();
        } else {
            $error = "System error. Try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h3>Reset Password</h3>

<?php if ($error): ?>
<p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post">
    <input type="password" name="password" placeholder="New password" required>
    <input type="password" name="confirm" placeholder="Confirm password" required>
    <button type="submit" name="reset">Reset Password</button>
</form>

</body>
</html>
