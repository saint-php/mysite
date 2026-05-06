<?php
session_start();
$pass = "secret123"; // change to a secure password

if (isset($_POST['password'])) {
    if ($_POST['password'] === $pass) {
        $_SESSION['admin'] = true;
        header("Location: comment.php");
    } else {
        $error = "Incorrect password";
    }
}
?>

<h2>Admin Login</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="password" name="password" placeholder="Enter admin password" required>
    <button>Login</button>
</form>
