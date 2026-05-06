<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
session_start();
include "connctx.php";

$student = null;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_no = trim($_POST['reg_no'] ?? '');

    if ($reg_no === "") {
        $error = "⚠️ Please enter your registration number.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM info_user WHERE reg_no = ? LIMIT 1");
        $stmt->bind_param("s", $reg_no);
        $stmt->execute();
        $res = $stmt->get_result();
        $student = $res->fetch_assoc();
        $stmt->close();

        if (!$student) {
            $error = "❌ No exam registration found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Exam Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
/* ================= BASE ================= */
*{box-sizing:border-box}
body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
    margin:0;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:260px;
    background:#174736;
    color:#fff;
    padding:20px;
    position:fixed;
    left:0;top:0;bottom:0;
    transform:translateX(-100%);
    transition:.3s ease;
    z-index:40;
}
.sidebar.show{ transform:translateX(0); }

.nav a{
    display:block;
    color:#e6f3f0;
    text-decoration:none;
    padding:10px;
    border-radius:6px;
    margin-bottom:5px;
}
.nav a:hover{ background:rgba(255,255,255,.1); }

/* ================= OVERLAY ================= */
.overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    opacity:0;
    pointer-events:none;
    transition:.3s;
    z-index:30;
}
.overlay.show{
    opacity:1;
    pointer-events:auto;
}

/* ================= TOP BAR ================= */
.topbar{
    background:#174736;
    padding:12px;
    color:#fff;
}
.menu-btn{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:10px 14px;
    border-radius:6px;
    cursor:pointer;
}

/* ================= CONTENT ================= */
.main{
    padding:20px;
}

.container{
    max-width:700px;
    margin:20px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    background:#0078ff;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:6px;
    cursor:pointer;
}

.passport{
    width:120px;
    border:1px solid #ccc;
    float:right;
    margin-left:15px;
}

/* ================= TABLE ================= */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th,td{
    border:1px solid #000;
    padding:8px;
    text-align:left;
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .passport{
        float:none;
        display:block;
        margin:10px auto;
    }

    .container{
        padding:15px;
    }

    table th,table td{
        font-size:14px;
    }
}

/* ================= PRINT ================= */
@media print{
    .sidebar,.overlay,.menu-btn,.topbar{ display:none !important; }
    body{ background:#fff; }
}
</style>
</head>

<body>

<div class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">☰ Menu</button>
</div>

<aside class="sidebar" id="sidebar">
    <nav class="nav" role="navigation" aria-label="Main navigation">
        <a href="../../login/dashboard.php">🏠 Home</a>
        <a href="../../login/profile.php">👤 My Profile</a>
        <a href="view.php">🖨️ Print Exam Slip</a>
        <a href="../results/admin/register.php">📄 Register for Exams</a>
        <a href="#">📚 Study Online</a>
        <a href="../../login/payment.php">💳 Payments</a>
        <a href="print.php">🧾 Print Result Slip</a>
    </nav>

    <div class="logout">
        <h6>
        <div class="muted" style="margin-bottom:8px">Need help? eaglespeakglobalacademy7@gmail.com</div></h6>
        <a href="../../login/logout.php" style="background:rgba(255,255,255,0.08);padding:10px;border-radius:8px;display:inline-block;color:#fff;text-decoration:none">🔒 Logout</a>
    </div>
</aside>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<main class="main">
<div class="container">
    <h2>View Exam Registration</h2>

    <form method="post">
        <label>Registration Number</label>
        <input type="text" name="reg_no" placeholder="EPGA/0000/000" required>
        <button type="submit">View</button>
    </form>

    <?php if ($error): ?>
        <p style="color:red;font-weight:bold"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($student): ?>
        <hr>

        <img src="../../uploads/passport/<?= htmlspecialchars($student['passport']) ?>" class="passport">

        <p><b>Name:</b> <?= htmlspecialchars($student['fname']) ?></p>
        <p><b>Reg No:</b> <?= htmlspecialchars($student['reg_no']) ?></p>
        <p><b>Class:</b> <?= htmlspecialchars($student['class']) ?></p>
        <p><b>Exam Type:</b> <?= htmlspecialchars($student['examination_type']) ?></p>

        <h3>Subjects</h3>
        <table>
            <tr><th>#</th><th>Subject</th></tr>
            <?php for($i=1;$i<=7;$i++): ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= htmlspecialchars($student["subject$i"]) ?></td>
            </tr>
            <?php endfor; ?>
        </table>
    <?php endif; ?>
</div>
</main>

<script>
function toggleSidebar(){
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
    document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
}
function closeSidebar(){
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
}
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
</script>

</body>
</html>
