<?php
session_start();

/* ================= ACCESS CHECK ================= */
if (!isset($_SESSION['reg_no'], $_SESSION['exam_year'], $_SESSION['examination_type'], $_SESSION['term'])) {
    header("Location: ../index.php");
    exit;
}

$reg_no    = trim($_SESSION['reg_no']);
$year      = $_SESSION['exam_year'];
$exam_type = $_SESSION['examination_type'];
$term      = $_SESSION['term'];

/* ================= DATABASE CONNECTIONS ================= */
$conn = new mysqli("localhost", "root", "", "admin_user");
$conn_reg = new mysqli("localhost", "root", "", "registration_form");

/* ================= DETECT PASSPORT COLUMN NAME ================= */
$passportColumn = "passport"; // Default fallback
$res = $conn_reg->query("SHOW COLUMNS FROM info_user LIKE 'passport'");
if ($res && $res->num_rows > 0) {
    $passportColumn = "passport";
} else {
    $res2 = $conn_reg->query("SHOW COLUMNS FROM info_user LIKE 'photo'");
    if ($res2 && $res2->num_rows > 0) {
        $passportColumn = "photo";
    }
}

/* ================= FETCH USER DATA FROM REGISTRATION ================= */
$passportPath = "../../uploads/passport/default.jpg";
$user_photo = null;

$stmt = $conn_reg->prepare("SELECT {$passportColumn} FROM info_user WHERE reg_no = ? LIMIT 1");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$stmt->bind_result($user_photo);
$stmt->fetch();
$stmt->close();

if (!empty($user_photo)) {
    $passportPath = "../../uploads/passport/" . basename($user_photo);
}

/* ================= FETCH RESULT ================= */
$stmt = $conn->prepare("SELECT * FROM admin_user WHERE reg_no = ? AND examination_type = ? AND exam_year = ? AND term = ? LIMIT 1");
$stmt->bind_param("ssss", $reg_no, $exam_type, $year, $term);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) { die("❌ Result not found."); }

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

$subjects = [];
for ($i = 1; $i <= 20; $i++) {
    $sub   = trim($student["subject$i"] ?? "");
    $grade = strtoupper(trim($student["grade$i"] ?? ""));
    $score = trim($student["score$i"] ?? "N/A"); 

    if (!empty($sub)) {
        $subjects[] = [
            "name"   => $sub,
            "score"  => $score,
            "grade"  => $grade,
            "remark" => getRemark($grade)
        ];
    }
}

$average = isset($student['average_score']) ? floatval($student['average_score']) : 0;

if ($average >= 70) $principal_comment = "Excellent performance. Keep it up!";
elseif ($average >= 60) $principal_comment = "Very good work. Aim higher next term.";
elseif ($average >= 50) $principal_comment = "Good effort. Needs more consistency.";
elseif ($average >= 40) $principal_comment = "Fair performance. Improvement needed.";
else $principal_comment = "Poor performance. More effort required.";

$student_position = $student['student_position'] ?? "N/A";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result Slip - EPGA</title>
    <style>
        @page { size: A4; margin: 10mm; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f0f0; margin: 0; padding: 0; }
        .container { width: 190mm; margin: 10px auto; background: #fff; padding: 15mm; box-sizing: border-box; position: relative; min-height: 260mm; }
        
        .container::before {
            content: ""; position: absolute; top: 50%; left: 50%; width: 350px; height: 350px;
            background: url("/navs/nav/results/photos/logo.jpg") no-repeat center;
            background-size: contain; opacity: 0.05; transform: translate(-50%, -50%); pointer-events: none;
        }

        .header-table { width: 100%; border: none; margin-bottom: 10px; }
        .school-info h2 { margin: 0; color: #174736; font-size: 22px; text-transform: uppercase; }
        .school-info p { margin: 2px 0; font-size: 12px; font-style: italic; }
        .student-passport { width: 100px; height: 100px; border: 1px solid #000; object-fit: cover; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 15px; font-size: 13px; border-top: 2px solid #174736; padding-top: 10px; }
        .info-item { border-bottom: 1px dashed #eee; padding: 2px 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: center; font-size: 12px; }
        th { background-color: #f2f2f2; font-weight: bold; }

        .section-title { background: #174736; color: #fff; padding: 4px 10px; margin-top: 15px; font-size: 13px; font-weight: bold; text-align: left; }
        .flex-container { display: flex; gap: 15px; margin-top: 15px; align-items: flex-start; }
        .psychomotor { flex: 1; }
        .comments { flex: 1.2; }
        .comment-box { border: 1px solid #333; padding: 10px; min-height: 85px; font-size: 12px; text-align: left; }
        .qr-section { text-align: right; margin-top: 15px; }
        .qr-section img { width: 80px; height: 80px; }

        @media print {
            .print-wrapper, .sidebar, .menu-btn { display: none !important; }
            body { background: #fff; }
            .container { margin: 0; border: none; box-shadow: none; width: 100%; }
        }

        .print-wrapper { text-align: center; padding: 20px; }
        .btn-print { padding: 10px 25px; background: #174736; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

    <div class="print-wrapper">
        <button onclick="window.print()" class="btn-print">Print Result Slip (A4)</button>
    </div>

    <div class="container">
        <table class="header-table">
            <tr>
                <td style="border:none; text-align:left; width:15%;">
                    <img src="/navs/nav/results/photos/logo.jpg" style="width:70px;">
                </td>
                <td style="border:none; text-align:center;" class="school-info">
                    <h2>EAGLE'S PEAK GLOBAL ACADEMY</h2>
                    <p>Ahead in Excellence and Morals</p>
                    <h3 style="margin:5px 0; font-size: 16px;">STUDENT TERMINAL REPORT SLIP</h3>
                </td>
                <td style="border:none; text-align:right; width:15%;">
                    <?php if (!empty($user_photo) && file_exists($passportPath)): ?>
                        <img src="<?= htmlspecialchars($passportPath) ?>" class="student-passport" alt="Student Photo">
                    <?php else: ?>
                        <div class="student-passport" style="display:flex; align-items:center; justify-content:center; background:#f0f0f0; color:#666; font-size:10px;">No Photo</div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <div class="info-grid">
            <div class="info-item"><b>Name:</b> <?= htmlspecialchars($student['fname']) ?></div>
            <div class="info-item"><b>Reg No:</b> <?= htmlspecialchars($reg_no) ?></div>
            <div class="info-item"><b>Class:</b> <?= htmlspecialchars($student['class'] ?? 'N/A') ?></div>
            <div class="info-item"><b>Term/Year:</b> <?= htmlspecialchars($term) ?> / <?= htmlspecialchars($year) ?></div>
            <div class="info-item"><b>Position:</b> <?= htmlspecialchars($student_position) ?> of <?= htmlspecialchars($student['total_students'] ?? 'N/A') ?></div>
            <div class="info-item"><b>Attendance:</b> <?= htmlspecialchars($student['attendance'] ?? '0') ?> / <?= htmlspecialchars($student['times_opened'] ?? '0') ?></div>
        </div>

        <div class="section-title">ACADEMIC PERFORMANCE</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">S/N</th>
                    <th style="text-align:left;">Subject</th>
                    <th width="15%">Score</th>
                    <th width="10%">Grade</th>
                    <th width="20%">Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subjects as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td style="text-align:left;"><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['score']) ?></td>
                    <td><b><?= htmlspecialchars($s['grade']) ?></b></td>
                    <td><?= htmlspecialchars($s['remark']) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:#f9f9f9; font-weight:bold;">
                    <td colspan="2">AVERAGE SCORE:</td>
                    <td colspan="3"><?= htmlspecialchars($average) ?>%</td>
                </tr>
            </tbody>
        </table>

        <div class="flex-container">
            <div class="psychomotor">
                <div class="section-title">PSYCHOMOTOR SKILLS</div>
                <table>
                    <tr><td style="text-align:left;">Neatness</td><td width="30%"><?= htmlspecialchars($student['neatness'] ?? 'N/A') ?></td></tr>
                    <tr><td style="text-align:left;">Obedience/Politeness</td><td><?= htmlspecialchars($student['politeness'] ?? 'N/A') ?></td></tr>
                    <tr><td style="text-align:left;">Handwriting</td><td><?= htmlspecialchars($student['handwriting'] ?? 'N/A') ?></td></tr>
                    <tr><td style="text-align:left;">Verbal Comm.</td><td><?= htmlspecialchars($student['communication'] ?? 'N/A') ?></td></tr>
                </table>
            </div>

            <div class="comments">
                <div class="section-title">REMARKS & COMMENTS</div>
                <div class="comment-box">
                    <p style="margin:0 0 8px 0;"><b>Teacher:</b> <?= htmlspecialchars($student['teacher_comment'] ?? 'N/A') ?></p>
                    <p style="margin:0;"><b>Principal:</b> <?= htmlspecialchars($principal_comment) ?></p>
                </div>
            </div>
        </div>

        <div class="qr-section">
            <p style="font-size:9px; margin:0;"><b>VERIFY RESULT</b></p>
            <img src="" id="qrCode">
        </div>
    </div>

    <script>
        document.getElementById("qrCode").src =
            "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" +
            encodeURIComponent(window.location.href);
    </script>
</body>
</html>