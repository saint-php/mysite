<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
session_start();

/* ================= ACCESS CHECK ================= */
if (
    !isset(
        $_SESSION['reg_no'],
        $_SESSION['exam_year'],
        $_SESSION['examination_type'],
        $_SESSION['term']
    )
) {
    header("Location: ../index.php");
    exit;
}

/* ================= SESSION DATA ================= */
$reg_no    = trim($_SESSION['reg_no']);
$year      = $_SESSION['exam_year'];
$exam_type = $_SESSION['examination_type'];
$term      = $_SESSION['term'];

/* ================= DATABASE CONNECTIONS ================= */
$conn = new mysqli("localhost", "root", "", "admin_user");
if ($conn->connect_error) {
    die("Results DB Connection failed: " . $conn->connect_error);
}

$conn_reg = new mysqli("localhost", "root", "", "registration_form");
if ($conn_reg->connect_error) {
    die("Registration DB Connection failed: " . $conn_reg->connect_error);
}

/* ================= FETCH PASSPORT ================= */
$passport = null;
$stmt = $conn_reg->prepare("SELECT passport FROM info_user WHERE reg_no = ? LIMIT 1");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$stmt->bind_result($passport);
$stmt->fetch();
$stmt->close();

/* ================= FETCH RESULT ================= */
$stmt = $conn->prepare(
    "SELECT * FROM admin_user
     WHERE reg_no = ?
       AND examination_type = ?
       AND exam_year = ?
       AND term = ?
     LIMIT 1"
);
$stmt->bind_param("ssss", $reg_no, $exam_type, $year, $term);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("❌ Result not found for this student.");
}

/* ================= HELPER FUNCTION ================= */
function getRemark($grade) {
    switch (strtoupper($grade)) {
        case "A": return "Excellent";
        case "B": return "Very Good";
        case "C": return "Good";
        case "D": return "Fair";
        case "E": return "Poor";
        case "F": return "Fail";
        default:  return "N/A";
    }
}

/* ================= SUBJECT LIST ================= */
$subjects = [];

for ($i = 1; $i <= 7; $i++) {
    $sub   = $student["subject$i"] ?? "";
    $grade = strtoupper($student["grade$i"] ?? "");

    if ($sub && $grade) {
        $subjects[] = [
            "name"   => $sub,
            "grade"  => $grade,
            "remark" => getRemark($grade)
        ];
    }
}

/* ================= ADMIN-UPLOADED AVERAGE ================= */
$average = isset($student['average_score'])
    ? floatval($student['average_score'])
    : 0;

/* ================= PRINCIPAL COMMENT ================= */
if ($average >= 70) {
    $principal_comment = "Excellent performance. Keep it up!";
} elseif ($average >= 60) {
    $principal_comment = "Very good work. Aim higher next term.";
} elseif ($average >= 50) {
    $principal_comment = "Good effort. Needs more consistency.";
} elseif ($average >= 40) {
    $principal_comment = "Fair performance. Improvement needed.";
} else {
    $principal_comment = "Poor performance. More effort required.";
}

/* ================= POSITION ================= */
$posStmt = $conn->prepare(
    "SELECT reg_no,
    (
        (CASE grade1 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade2 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade3 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade4 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade5 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade6 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END) +
        (CASE grade7 WHEN 'A' THEN 5 WHEN 'B' THEN 4 WHEN 'C' THEN 3 WHEN 'D' THEN 2 WHEN 'E' THEN 1 ELSE 0 END)
    ) AS total_points
    FROM admin_user
    WHERE examination_type = ? AND exam_year = ? AND term = ?
    ORDER BY total_points DESC"
);
$posStmt->bind_param("sss", $exam_type, $year, $term);
$posStmt->execute();
$res = $posStmt->get_result();

$rank = 1;
$student_position = "N/A";
while ($row = $res->fetch_assoc()) {
    if ($row['reg_no'] === $reg_no) {
        $student_position = $rank;
        break;
    }
    $rank++;
}
$posStmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Result Slip</title>
<style>
/* ================= BASE ================= */
body {
    font-family: Arial;
    background: #f5f5f5;
}
.container {
    width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    position: relative;
}
.container::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 5000px;
    height: 500px;
    background-image: url("/navs/nav/results/photos/logo.jpg");
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
    opacity: 0.08;
    transform: translate(-50%, -50%);
    z-index: 0;
    pointer-events: none;
}
.container > * { position: relative; z-index: 1; }
.student-passport { float: right; width: 100px; border-radius: 6px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #000; padding: 8px; text-align: center; }
.result-header { display: flex; align-items: center; justify-content: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
.result-header img { width: 70px; height: 70px; object-fit: contain; margin-right: 15px; }
.result-header-text { text-align: center; }
.result-header-text h2 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
.result-header-text p { margin: 5px 0 0; font-size: 14px; font-weight: bold; }
.qr-section { text-align: right; margin-top: 20px; }
.qr-section img { width: 70px; height: 70px; }
@media (max-width: 768px) {
    .container { width: 95%; margin: 15px auto; padding: 15px; }
    .result-header { flex-direction: column; text-align: center; }
    .result-header img { margin: 0 0 10px 0; }
    .student-passport { float: none; display: block; margin: 10px auto; }
    table th, table td { font-size: 13px; padding: 6px; }
}
/* ================= PRINT ================= */
.print-wrapper { text-align: center; margin-top: 20px; }
.print-btn { background: #000; color: #fff; border: none; padding: 10px 25px; font-size: 15px; cursor: pointer; border-radius: 5px; }
.print-btn:hover { opacity: 0.8; }
@media print {
    @page { size: A4; margin: 12mm; }
    body { background: #fff; font-size: 14pt; }
    .print-wrapper, .sidebar, .menu-btn { display: none !important; }
    .container { width: 100%; max-width: 100%; margin: 0; padding: 0; border-radius: 0; box-shadow: none; }
    p { font-size: 15px; margin: 5px 0; }
    .result-header-text h2 { font-size: 28px; }
    .result-header-text p { font-size: 17px; }
    table { font-size: 15px; }
    th, td { padding: 10px; }
    tr { page-break-inside: avoid; }
    .student-passport { width: 100px; height: auto; float: right; }
    .qr-section img { width: 95px; height: 95px; }
    .container::before { opacity: 0.06; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:270px;
    background: #174736;
    color: #fff;
    padding:22px 18px;
    position:fixed;
    left:0; top:0; bottom:0;
    transform:translateX(0);
    transition:transform .35s cubic-bezier(.2,.9,.2,1);
    z-index:40;
    box-shadow: 4px 0 18px rgba(9,30,66,0.06);
    display:flex; flex-direction:column;
}
.sidebar.collapsed{ transform:translateX(-100%); }
.brand{ display:flex; align-items:center; gap:10px; margin-bottom:18px; }
.brand .logo{ width:44px; height:44px; border-radius:8px; background:rgba(255,255,255,0.12); display:flex; align-items:center; justify-content:center; font-weight:700; }
.nav{ margin-top:10px; display:flex; flex-direction:column; gap:6px; overflow:auto; padding-bottom:30px; }
.nav a{ color:#e6f3f0; text-decoration:none; padding:10px 12px; border-radius:8px; font-size:14px; display:flex; align-items:center; gap:10px; transition:background .18s ease,transform .18s ease; }
.nav a:hover{ background: rgba(255,255,255,0.06); transform:translateX(4px); }
.sidebar .logout{ margin-top:auto; }
.sidebar .muted{ color: rgba(255,255,255,0.7); font-size:13px; }

/* ================= MENU BUTTON ================= */
.menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 10px;
    border: none;
    background: #2563eb;
    color: #ffffff;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(37,99,235,0.35);
    transition: transform 0.12s ease, background 0.2s ease;
    margin-bottom: 15px;
}
.menu-btn:hover { background: #1d4ed8; }
.overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 30;
    display: none;
    transition: display 0.3s ease;
}

.overlay.show {
    display: block;
}
.sidebar {
    transform: translateX(-100%);
}

.sidebar.show {
    transform: translateX(0);
}

</style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="logo">EPGA</div>
        <div>
            <div style="font-weight:700">Services</div>
            <div class="muted" style="font-size:12px">Candidate Portal</div>
        </div>
    </div>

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
        <div class="muted" style="margin-bottom:8px">Need help? eaglespeakglobalacademy7@gmail.com</div>
        <a href="../../login/logout.php" style="background:rgba(255,255,255,0.08);padding:10px;border-radius:8px;display:inline-block;color:#fff;text-decoration:none">🔒 Logout</a>
    </div>
</aside>

<div class="main">
    <!-- Menu button for mobile -->
    <button id="menuBtn" class="menu-btn" aria-label="Toggle menu">☰ Menu</button>
<div id="overlay" class="overlay"></div>

    <div class="print-wrapper">
        <button onclick="window.print()" class="print-btn">Print Result</button>
    </div>

    <div class="container">
        <div class="result-header">
            <img src="/navs/nav/results/photos/logo.jpg" alt="School Logo">
            <div class="result-header-text">
                <h2>EAGLE'S PEAK GLOBAL ACADEMY</h2>
                <p>Result Slip</p>
            </div>
        </div>

        <img src="/navs/nav/uploads/passport/<?= htmlspecialchars($passport) ?>" class="student-passport">

        <p><b>Name:</b> <?= htmlspecialchars($student['fname']) ?></p>
        <p><b>Reg No:</b> <?= htmlspecialchars($reg_no) ?></p>
        <p><b>Class:</b> <?= htmlspecialchars($student['class'] ?? 'N/A') ?></p>
        <p><b>Year:</b> <?= $year ?></p>
        <p><b>Exam:</b> <?= $exam_type ?></p>
        <p><b>Term:</b> <?= $term ?></p>

        <p><b>Position:</b> <?= htmlspecialchars($student['student_position'] ?? 'N/A') ?></p>
        <p><b>Total students in Class:</b> <?= htmlspecialchars($student['total_students'] ?? 'N/A') ?></p>
        <p><b>Times present:</b> <?= htmlspecialchars($student['attendance'] ?? 'N/A') ?></p>
        <p><b>Number of Times School opened:</b> <?= htmlspecialchars($student['times_opened'] ?? 'N/A') ?></p>

        <table>
            <tr><th>S/N</th><th>Subject</th><th>Grade</th><th>Remark</th></tr>
            <?php foreach ($subjects as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= $s['grade'] ?></td>
                <td><?= $s['remark'] ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><b>Average</b></td>
                <td><?= htmlspecialchars($average) ?></td>
            </tr>
        </table>

        <p><b>Teacher Comment:</b> <?= htmlspecialchars($student['teacher_comment'] ?? 'N/A') ?></p>
        <p><b>Principal Comment:</b> <?= $principal_comment ?></p>

        <div class="qr-section">
            <p><b>Verify Result</b></p>
            <img src="" id="qrCode">
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    menuBtn.addEventListener('click', function() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
});


// QR code
document.getElementById("qrCode").src =
    "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" +
    encodeURIComponent(window.location.href);
</script>

</body>
</html>
