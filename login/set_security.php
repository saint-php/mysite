
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">
<?php

session_start();

$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) die("DB Error");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if already set → redirect
$stmt = $conn->prepare("SELECT security_q1 FROM info_user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!empty($row['security_q1'])) {
    header("Location: dashboard.php");
    exit();
}

// SAVE SECURITY QUESTIONS
if (isset($_POST['save_security'])) {
    $q1 = trim($_POST['q1']);
    $q2 = trim($_POST['q2']);
    $a1 = password_hash(trim($_POST['a1']), PASSWORD_DEFAULT);
    $a2 = password_hash(trim($_POST['a2']), PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE info_user SET security_q1=?, security_q2=?, security_a1=?, security_a2=? WHERE id=?");
    $stmt->bind_param("ssssi", $q1, $q2, $a1, $a2, $user_id);
    $stmt->execute();

    // ✅ IMMEDIATE REDIRECT AFTER SAVE
    header("Location: dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Set Security Questions</title>
    <style>
        body{font-family:Arial;background:#f3f6f9;padding:20px}
        .box{max-width:400px;margin:auto;background:white;padding:20px;border-radius:8px}
        input,select,button{width:100%;padding:10px;margin-bottom:10px}
    </style>
</head>
<body>

<div class="box">
    <h2>Set Security Questions</h2>

    <?php if(!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>

    <form method="post">
        <select name="q1" required>
            <option value="">Select Question 1</option>
            <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
            <option value="What was your first school?">What was your first school?</option>
            <option value="What is your favourite color?">What is your favourite color?</option>
        </select>

        <input type="text" name="a1" placeholder="Answer 1" required>

        <select name="q2" required>
            <option value="">Select Question 2</option>
            <option value="What is your best friend's name?">What is your best friend's name?</option>
            <option value="What city were you born in?">What city were you born in?</option>
            <option value="What is your favourite food?">What is your favourite food?</option>
        </select>

        <input type="text" name="a2" placeholder="Answer 2" required>

        <button type="submit" name="save_security">Save Security Questions</button>
    </form>
</div>

</body>
</html>
