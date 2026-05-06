
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
session_start();

if (!isset($_SESSION['reset_user'])) {
    header("Location: forgot-password.php");
    exit();
}

if (!isset($_SESSION['question_attempts'])) {
    $_SESSION['question_attempts'] = 0;
}

if ($_SESSION['question_attempts'] >= 3) {
    session_destroy();
    die("<p style='color:red;text-align:center;'>
        Too many failed attempts.
    </p>");
}

$user = $_SESSION['reset_user'];
$error = "";

if (isset($_POST['check'])) {

    $_SESSION['question_attempts']++;

    if (
        strtolower(trim($_POST['fname'])) === strtolower($user['fname']) &&
        strtolower(trim($_POST['lname'])) === strtolower($user['last_name']) &&
        strtolower(trim($_POST['oname'])) === strtolower($user['other_names'])
    ) {
        $_SESSION['question_attempts'] = 0;
        header("Location: reset-password.php");
        exit();
    } else {
        $error = "Answers do not match our records.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Verify Identity</title></head>
<body>

<h3>Answer Security Questions</h3>
<p style="color:red;"><?php echo $error; ?></p>

<form method="post">
    First Name:
    <input type="text" name="fname" required>

    Last Name:
    <input type="text" name="lname" required>

    Other Names:
    <input type="text" name="oname" required>

    <button type="submit" name="check">Verify</button>
</form>

<p>Attempts left: <?php echo 3 - $_SESSION['question_attempts']; ?></p>

</body>
</html>
