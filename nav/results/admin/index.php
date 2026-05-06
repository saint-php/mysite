
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
/* ================= SESSION SECURITY ================= */
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']),
    'samesite' => 'Strict'
]);
session_start();

include "../connctx.php";

/* ================= SESSION TIMEOUT ================= */
$ADMIN_TIMEOUT = 900; // 15 minutes

if (isset($_SESSION['LAST_ACTIVITY']) && time() - $_SESSION['LAST_ACTIVITY'] > $ADMIN_TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

/* ================= SESSION HIJACK PROTECTION ================= */
$_SESSION['admin_ip'] ??= $_SERVER['REMOTE_ADDR'];
if ($_SESSION['admin_ip'] !== $_SERVER['REMOTE_ADDR']) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* ================= SEARCH ================= */
$whereSql = "";
$param = null;

if (!empty($_GET['reg_no'])) {
    $whereSql = "WHERE reg_no = ?";
    $param = trim($_GET['reg_no']);
}

/* ================= FETCH RECORDS ================= */
if ($whereSql) {
    $stmt = $conn->prepare("SELECT * FROM info_user $whereSql ORDER BY id DESC");
    $stmt->bind_param("s", $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM info_user ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin – Student Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:Arial, sans-serif;background:#f7f7f7}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{border:1px solid #ccc;padding:8px;text-align:left}
th{background:#f2f2f2}
img{border-radius:4px}
.topbar{margin-bottom:15px}
@media(max-width:768px){
    table{font-size:13px}
    th,td{padding:6px}
}
</style>
</head>

<body>

<div class="topbar">
    Welcome,
    <b><?= htmlspecialchars($_SESSION['admin_name'], ENT_QUOTES, 'UTF-8') ?></b>
    |
    <a href="change_password.php">🔄 Change Password</a>
    |
    <a href="logout.php">🚪 Logout</a><br><br>
    <a href="payments.php"> 
<button>
    confirm student's payment</button></a>
</div>

<h2>📋 Student Records</h2>

<form method="get" style="margin-bottom:15px;">
    <input type="text" name="reg_no" placeholder="Enter Registration Number">
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<table>
<tr>
    <th>Passport</th>
    <th>Reg No</th>
    <th>Name</th>
    <th>Exam</th>
    <th>Subjects</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td>
        <img src="../../uploads/passport/<?= htmlspecialchars($row['passport'], ENT_QUOTES, 'UTF-8') ?>"
             width="60" alt="Passport">
    </td>
    <td><?= htmlspecialchars($row['reg_no'], ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($row['fname'], ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($row['examination_type'], ENT_QUOTES, 'UTF-8') ?></td>
    <td>
        <?= htmlspecialchars(implode(", ", [
            $row['subject1'], $row['subject2'], $row['subject3'],
            $row['subject4'], $row['subject5'], $row['subject6'], $row['subject7']
        ]), ENT_QUOTES, 'UTF-8') ?>
    </td>
    <td>
        <a href="edit.php?id=<?= (int)$row['id'] ?>">✏️ Edit</a> |
        <a href="print.php?id=<?= (int)$row['id'] ?>" target="_blank">🖨 Print</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
