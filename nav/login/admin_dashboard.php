<?php
session_start();
include "connctx.php";

/*
|--------------------------------------------------------------------------
| SIMPLE ADMIN SECURITY (NO LOGIN SYSTEM)
|--------------------------------------------------------------------------
*/

// CHANGE THESE
$ADMIN_PASSWORD = "eagle's123"; // ← set your password
$TIMEOUT = 900; // 900 seconds = 15 minutes

// Auto logout on inactivity
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $TIMEOUT)) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Handle password submission
if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
    } else {
        $error = "Incorrect admin password";
    }
}

// Block access if not admin
if (!isset($_SESSION['is_admin'])) {
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Access</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.box {
    background: white;
    padding: 30px;
    border-radius: 6px;
    width: 300px;
    text-align: center;
}
input {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
}
button {
    margin-top: 15px;
    padding: 10px;
    width: 100%;
    background: #3f94e9;
    color: white;
    border: none;
    cursor: pointer;
}
.error {
    color: red;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="box">
    <h3>Admin Access</h3>
    <form method="post">
        <input type="password" name="admin_password" placeholder="Enter admin password" required>
        <button type="submit">Enter</button>
    </form>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
<?php
exit();
}

/*
|--------------------------------------------------------------------------
| DASHBOARD DATA
|--------------------------------------------------------------------------
*/
$sql = "
SELECT 
    e.id, e.class, e.subject, e.start_time, e.end_time,
    COUNT(q.id) AS question_count
FROM exams e
LEFT JOIN exam_questions q ON e.id = q.exam_id
GROUP BY e.id
ORDER BY e.start_time DESC
";
$exams = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<!-- Favicons -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<style>
body { font-family: Arial; background:#f7f9fc; padding:20px; }
table { border-collapse: collapse; width:100%; background:white; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
th { background:#f1f1f1; }
.ok { color:green; font-weight:bold; }
.bad { color:red; font-weight:bold; }
.btn {
    padding:8px 15px;
    background:#3f94e9;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
.logout { background:#e53935; }
.top { margin-bottom:15px; }
</style>
</head>

<body>

<h2>Admin Dashboard</h2>

<div class="top">
<form method="post" style="display:inline;">
    <button name="logout" class="btn logout">Logout</button>
</form>

<a href="../results/admin/upload results/index.php">
    <button class="btn">Upload Student Results</button>
</a>

<a href="../results/admin/login.php">
    <button class="btn">Super Admin</button>
</a>
</div>

<p>
    <a href="admin_create_exam.php">➕ Create Exam</a> |
    <a href="admin_add_question.php">➕ Add Questions</a>
</p>

<table>
<tr>
    <th>Class</th>
    <th>Subject</th>
    <th>Start</th>
    <th>End</th>
    <th>Questions</th>
    <th>Status</th>
</tr>

<?php while ($e = $exams->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($e['class']) ?></td>
    <td><?= htmlspecialchars($e['subject']) ?></td>
    <td><?= htmlspecialchars($e['start_time']) ?></td>
    <td><?= htmlspecialchars($e['end_time']) ?></td>
    <td><?= (int)$e['question_count'] ?></td>
    <td>
        <?= $e['question_count'] > 0
            ? "<span class='ok'>Ready</span>"
            : "<span class='bad'>No Questions</span>" ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>

<?php
// Manual logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
