<?php
session_start();
include "connctx.php";

// ================== ADMIN PROTECTION ==================
if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$editData = [];
$studentResults = [];

/* ================= HELPERS ================= */
function getRemark($grade) {
    switch ($grade) {
        case 'A': return 'Excellent';
        case 'B': return 'Very Good';
        case 'C': return 'Good';
        case 'D': return 'Fair';
        case 'E': return 'Poor';
        case 'F': return 'Fail';
        default: return '';
    }
}

function getPrincipalCommentFromAverage($average) {
    if ($average >= 70) return "Excellent performance. Keep it up!";
    if ($average >= 60) return "Very good work. Aim higher next term.";
    if ($average >= 50) return "Good effort. Needs more consistency.";
    if ($average >= 40) return "Fair performance. Improvement needed.";
    return "Poor performance. More effort required.";
}

/* ================= SEARCH STUDENT ================= */
if (isset($_POST['search_btn']) && !empty($_POST['search_reg_no'])) {
    $reg_no = trim($_POST['search_reg_no']);
    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE reg_no=? ORDER BY exam_year DESC, term DESC");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $res = $stmt->get_result();
    $studentResults = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (!$studentResults) {
        $message = "⚠️ No results found for registration number $reg_no.";
    }
}

/* ================= LOAD DATA TO EDIT ================= */
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $editData = $res->fetch_assoc();
    $stmt->close();
}

/* ================= SUBMIT / UPDATE ================= */
if (isset($_POST['btn'])) {
    $reg_no = trim($_POST['reg_no']);
    $fname  = trim($_POST['fname']);
    $class  = trim($_POST['class']);
    $exam_year = trim($_POST['exam_year']);
    $term = trim($_POST['term']);
    $examination_type = trim($_POST['examination_type']);
    $student_position = trim($_POST['student_position']);
    $total_students   = trim($_POST['total_students']);
    $attendance       = trim($_POST['attendance']);
    $times_opened     = trim($_POST['times_opened']);
    $teacher_comment  = trim($_POST['teacher_comment']);
    $average_score    = floatval($_POST['average_score']);

    if ($average_score < 0 || $average_score > 100) {
        $message = "⚠️ Average score must be between 0 and 100.";
    } else {
        $principal_comment = getPrincipalCommentFromAverage($average_score);

        $subjects = $grades = [];
        // UPDATED LOOP TO 9
        for ($i = 1; $i <= 9; $i++) {
            $subjects[$i] = trim($_POST["subject$i"]);
            $grades[$i]   = trim($_POST["grade$i"]);
        }

        if (in_array("", $subjects) || in_array("", $grades) || empty($reg_no) || empty($fname)) {
            $message = "⚠️ Please fill in all required fields.";
        } else {
            if (!empty($_POST['edit_id'])) {
                // UPDATE (Adjusted for 9 subjects)
                $sql = "UPDATE admin_user SET
                    fname=?, class=?,
                    subject1=?,subject2=?,subject3=?,subject4=?,subject5=?,subject6=?,subject7=?,subject8=?,subject9=?,
                    grade1=?,grade2=?,grade3=?,grade4=?,grade5=?,grade6=?,grade7=?,grade8=?,grade9=?,
                    teacher_comment=?, principal_comment=?,
                    student_position=?, total_students=?, attendance=?, times_opened=?, average_score=?
                    WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    str_repeat("s",28) . "di", // 28 strings, 1 double, 1 int
                    $fname,$class,
                    $subjects[1],$subjects[2],$subjects[3],$subjects[4],$subjects[5],$subjects[6],$subjects[7],$subjects[8],$subjects[9],
                    $grades[1],$grades[2],$grades[3],$grades[4],$grades[5],$grades[6],$grades[7],$grades[8],$grades[9],
                    $teacher_comment,$principal_comment,
                    $student_position,$total_students,$attendance,$times_opened,$average_score,
                    $_POST['edit_id']
                );
                $message = $stmt->execute() ? "✅ Result updated successfully!" : "❌ Error: ".$stmt->error;
                $stmt->close();
            } else {
                // INSERT (Adjusted for 9 subjects)
                $sql = "INSERT INTO admin_user (
                    reg_no,fname,class,exam_year,term,examination_type,
                    subject1,subject2,subject3,subject4,subject5,subject6,subject7,subject8,subject9,
                    grade1,grade2,grade3,grade4,grade5,grade6,grade7,grade8,grade9,
                    teacher_comment,principal_comment,
                    student_position,total_students,attendance,times_opened,average_score
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    str_repeat("s",31), // 31 placeholders
                    $reg_no,$fname,$class,$exam_year,$term,$examination_type,
                    $subjects[1],$subjects[2],$subjects[3],$subjects[4],$subjects[5],$subjects[6],$subjects[7],$subjects[8],$subjects[9],
                    $grades[1],$grades[2],$grades[3],$grades[4],$grades[5],$grades[6],$grades[7],$grades[8],$grades[9],
                    $teacher_comment,$principal_comment,
                    $student_position,$total_students,$attendance,$times_opened,$average_score
                );
                $message = $stmt->execute() ? "✅ Result uploaded successfully!" : "❌ Error: ".$stmt->error;
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>EPGA Admin – Manage Results</title>
<style>
    body { font-family: 'Segoe UI', Arial; background:#f4f7f6; margin:0; padding:20px; }
    .container { width: 600px; margin: auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
    h3 { color: #174736; border-bottom: 2px solid #174736; padding-bottom: 10px; }
    input, select, textarea, button { width:100%; margin:8px 0; padding:10px; border-radius:6px; border:1px solid #ccc; box-sizing: border-box; }
    button { background:#174736; color:#fff; border:none; cursor:pointer; font-weight:bold; }
    table { width:100%; border-collapse: collapse; margin:15px 0; }
    th, td { border:1px solid #ddd; padding:10px; text-align:center; font-size: 14px; }
    th { background: #f8f9fa; }
    .subject-row { display: grid; grid-template-columns: 2fr 1fr; gap: 10px; }
</style>
</head>
<body>

<div class="container">
    <h3>🔍 Search Student Results</h3>
    <form method="post">
        <input type="text" name="search_reg_no" placeholder="Enter Registration Number (e.g. EPGA/2024/001)" required>
        <button type="submit" name="search_btn">Search Records</button>
    </form>

    <?php if($studentResults): ?>
        <table>
            <tr><th>Term</th><th>Year</th><th>Action</th></tr>
            <?php foreach($studentResults as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['term']) ?></td>
                    <td><?= htmlspecialchars($r['exam_year']) ?></td>
                    <td><a href="?edit_id=<?= $r['id'] ?>" style="color:#174736; font-weight:bold;">Edit</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <hr style="margin:30px 0;">

    <h3>📄 <?= $editData ? 'Edit':'Upload New' ?> Result</h3>
    <form method="post">
        <input type="hidden" name="edit_id" value="<?= htmlspecialchars($editData['id'] ?? '') ?>">
        <input type="text" name="reg_no" placeholder="Registration Number" required value="<?= htmlspecialchars($editData['reg_no'] ?? '') ?>">
        <input type="text" name="fname" placeholder="Full Name" required value="<?= htmlspecialchars($editData['fname'] ?? '') ?>">

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <select name="class" required>
                <option value="">-- Class --</option>
                <?php foreach (['JSS1','JSS2','JSS3','SS1A','SS1B','SS2A','SS2B','SS2C','SS3A','SS3B','SS3C'] as $c): ?>
                    <option value="<?= $c ?>" <?= (isset($editData['class']) && $editData['class']==$c)?'selected':'' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>

            <select name="exam_year" required>
                <option value="">-- Year --</option>
                <?php foreach (['2024','2025','2026'] as $y): ?>
                    <option value="<?= $y ?>" <?= (isset($editData['exam_year']) && $editData['exam_year']==$y)?'selected':'' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <select name="term" required>
                <option value="">-- Term --</option>
                <?php foreach (['First Term','Second Term','Third Term'] as $t): ?>
                    <option value="<?= $t ?>" <?= (isset($editData['term']) && $editData['term']==$t)?'selected':'' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>

            <select name="examination_type" required>
                <option value="">-- Type --</option>
                <?php foreach (['Terminal','Promotional','Interview'] as $e): ?>
                    <option value="<?= $e ?>" <?= (isset($editData['examination_type']) && $editData['examination_type']==$e)?'selected':'' ?>><?= $e ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px;">
            <input type="text" name="student_position" placeholder="Pos (e.g 1st)" required value="<?= htmlspecialchars($editData['student_position'] ?? '') ?>">
            <input type="number" name="total_students" placeholder="Total Students" required value="<?= htmlspecialchars($editData['total_students'] ?? '') ?>">
            <input type="number" name="average_score" step="0.01" placeholder="Avg %" required value="<?= htmlspecialchars($editData['average_score'] ?? '') ?>">
        </div>

        <h4 style="margin-bottom:5px;">Academic Scores (9 Subjects)</h4>
        <?php for ($i=1;$i<=9;$i++): ?>
            <div class="subject-row">
                <select name="subject<?= $i ?>" required>
                    <option value="">-- Select Subject <?= $i ?> --</option>
                    <?php foreach(['Mathematics','English Language','Economics','Biology','Chemistry','Physics','Government','Literature','ICT','Commerce','Accounting','Marketing','Hausa','Geography','Civic Education','CRS'] as $sub): ?>
                        <option value="<?= $sub ?>" <?= (isset($editData["subject$i"]) && $editData["subject$i"]==$sub)?'selected':'' ?>><?= $sub ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="grade<?= $i ?>" required>
                    <option value="">Grade</option>
                    <?php foreach(['A','B','C','D','E','F'] as $g): ?>
                        <option value="<?= $g ?>" <?= (isset($editData["grade$i"]) && $editData["grade$i"]==$g)?'selected':'' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endfor; ?>

        <h4 style="margin-bottom:5px;">Attendance Record</h4>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <input type="text" name="attendance" placeholder="Days Present" required value="<?= htmlspecialchars($editData['attendance'] ?? '') ?>">
            <input type="number" name="times_opened" placeholder="Total Days" required value="<?= htmlspecialchars($editData['times_opened'] ?? '') ?>">
        </div>

        <textarea name="teacher_comment" placeholder="Class Teacher's Comment" rows="3" required><?= htmlspecialchars($editData['teacher_comment'] ?? '') ?></textarea>

        <button type="submit" name="btn"><?= $editData ? '💾 Update Record':'🚀 Upload Result' ?></button>
    </form>

    <?php if($message): ?>
        <p style="text-align:center; padding:10px; background:#e8f5e9; border-radius:5px; color:#2e7d32;"><?= $message ?></p>
    <?php endif; ?>
    
    <div style="text-align:center; margin-top:20px;">
        <a href="admin_student.php" style="text-decoration:none; color:#666; font-size:13px;">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>