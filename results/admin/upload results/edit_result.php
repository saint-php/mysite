
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
// ... the rest of your page code starts here ...
?>
<?php
session_start();
include "connctx.php";

$student = null;
$message = "";

/* ================= SEARCH STUDENT ================= */
if (isset($_POST['search'])) {
    $reg_no = trim($_POST['reg_no']);
    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE reg_no = ? LIMIT 1");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    if (!$student) {
        $message = "<span style='color:red;'>❌ No record found for Registration Number: $reg_no</span>";
    }
    $stmt->close();
}

/* ================= DELETE STUDENT ================= */
if (isset($_POST['delete'])) {
    $reg_no = $_POST['reg_no'];
    $stmt = $conn->prepare("DELETE FROM admin_user WHERE reg_no = ?");
    $stmt->bind_param("s", $reg_no);
    
    if ($stmt->execute()) {
        $message = "<span style='color:orange;'>🗑️ Record for $reg_no has been permanently deleted.</span>";
        $student = null; // Clear the form
    } else {
        $message = "<span style='color:red;'>❌ Delete failed: " . $stmt->error . "</span>";
    }
    $stmt->close();
}

/* ================= UPDATE STUDENT ================= */
if (isset($_POST['update'])) {
    $reg_no = $_POST['reg_no'];
    
    $subjects = []; $grades = []; $scores = [];
    for ($i = 1; $i <= 7; $i++) {
        $subjects[$i] = $_POST["subject$i"];
        $grades[$i]   = $_POST["grade$i"];
        $scores[$i]   = $_POST["score$i"];
    }

    $sql = "UPDATE admin_user SET 
            fname=?, class=?, exam_year=?, term=?, examination_type=?,
            subject1=?, subject2=?, subject3=?, subject4=?, subject5=?, subject6=?, subject7=?,
            grade1=?, grade2=?, grade3=?, grade4=?, grade5=?, grade6=?, grade7=?,
            score1=?, score2=?, score3=?, score4=?, score5=?, score6=?, score7=?,
            neatness=?, politeness=?, handwriting=?, communication=?,
            teacher_comment=?, student_position=?, total_students=?, 
            attendance=?, times_opened=?, average_score=? 
            WHERE reg_no=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssssssssssssssssssssssssssd",
        $_POST['fname'], $_POST['class'], $_POST['exam_year'], $_POST['term'], $_POST['examination_type'],
        $subjects[1], $subjects[2], $subjects[3], $subjects[4], $subjects[5], $subjects[6], $subjects[7],
        $grades[1], $grades[2], $grades[3], $grades[4], $grades[5], $grades[6], $grades[7],
        $scores[1], $scores[2], $scores[3], $scores[4], $scores[5], $scores[6], $scores[7],
        $_POST['neatness'], $_POST['politeness'], $_POST['handwriting'], $_POST['communication'],
        $_POST['teacher_comment'], $_POST['student_position'], $_POST['total_students'],
        $_POST['attendance'], $_POST['times_opened'], $_POST['average_score'],
        $reg_no
    );

    if ($stmt->execute()) {
        $message = "<span style='color:green;'>✅ Record updated successfully!</span>";
        // Refresh displayed data
        $stmt_ref = $conn->prepare("SELECT * FROM admin_user WHERE reg_no = ?");
        $stmt_ref->bind_param("s", $reg_no);
        $stmt_ref->execute();
        $student = $stmt_ref->get_result()->fetch_assoc();
    } else {
        $message = "<span style='color:red;'>❌ Update failed: " . $stmt->error . "</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Student Records</title>
    <style>
        body { font-family: 'Segoe UI', Arial; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .search-box { background: #f0f4ff; padding: 20px; border-radius: 8px; margin-bottom: 25px; display: flex; gap: 10px; border: 1px solid #d1d9ff; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .subject-row { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 8px; margin-bottom: 8px; }
        label { font-size: 13px; font-weight: 600; color: #444; }
        .btn-update { background: #174736; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-size: 16px; border-radius: 6px; font-weight: bold; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-size: 16px; border-radius: 6px; margin-top: 10px; font-weight: bold; }
        .btn-search { background: #007bff; color: white; border: none; padding: 0 25px; cursor: pointer; border-radius: 6px; font-weight: bold; }
        .section-title { background: #f8f9fa; border-left: 5px solid #174736; color: #174736; padding: 8px 12px; margin: 20px 0 10px 0; font-weight: bold; }
        .msg-box { text-align: center; margin-bottom: 15px; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2 style="color: #174736; margin-top:0;">Manage Student Results</h2>
    
    <form method="post" class="search-box">
        <input type="text" name="reg_no" placeholder="Enter Registration Number to fetch record" value="<?= htmlspecialchars($_POST['reg_no'] ?? '') ?>" required>
        <button type="submit" name="search" class="btn-search">Search</button>
    </form>

    <?php if ($message): ?>
        <div class="msg-box"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($student): ?>
    <form method="post" id="editForm">
        <input type="hidden" name="reg_no" value="<?= htmlspecialchars($student['reg_no']) ?>">
        
        <div class="section-title">Basic Information</div>
        <div class="form-grid">
            <div><label>Full Name</label><input type="text" name="fname" value="<?= htmlspecialchars($student['fname']) ?>"></div>
            <div><label>Class</label><input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>"></div>
            <div><label>Exam Year</label><input type="text" name="exam_year" value="<?= htmlspecialchars($student['exam_year']) ?>"></div>
            <div><label>Term</label><input type="text" name="term" value="<?= htmlspecialchars($student['term']) ?>"></div>
        </div>

        <div class="section-title">Academic Scores & Grades</div>
        <div class="subject-row" style="background: #eee; padding: 5px; font-weight:bold;">
            <span>Subject</span><span>Score</span><span>Grade</span>
        </div>
        <?php for ($i = 1; $i <= 7; $i++): ?>
        <div class="subject-row">
            <input type="text" name="subject<?= $i ?>" value="<?= htmlspecialchars($student["subject$i"]) ?>">
            <input type="number" name="score<?= $i ?>" value="<?= htmlspecialchars($student["score$i"] ?? '') ?>">
            <select name="grade<?= $i ?>">
                <?php foreach(['A','B','C','D','E','F'] as $g): ?>
                    <option value="<?= $g ?>" <?= ($student["grade$i"] == $g) ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endfor; ?>

        <div class="section-title">Psychomotor Evaluation</div>
        <div class="form-grid">
            <div><label>Neatness</label><input type="text" name="neatness" value="<?= htmlspecialchars($student['neatness'] ?? '') ?>"></div>
            <div><label>Obedience</label><input type="text" name="politeness" value="<?= htmlspecialchars($student['politeness'] ?? '') ?>"></div>
            <div><label>Handwriting</label><input type="text" name="handwriting" value="<?= htmlspecialchars($student['handwriting'] ?? '') ?>"></div>
            <div><label>Communication</label><input type="text" name="communication" value="<?= htmlspecialchars($student['communication'] ?? '') ?>"></div>
        </div>

        <div class="section-title">Statistics & Remarks</div>
        <div class="form-grid">
            <div><label>Position (e.g. 1st)</label><input type="text" name="student_position" value="<?= htmlspecialchars($student['student_position']) ?>"></div>
            <div><label>Average Score (%)</label><input type="number" step="0.01" name="average_score" value="<?= htmlspecialchars($student['average_score']) ?>"></div>
            <div><label>Attendance Record</label><input type="text" name="attendance" value="<?= htmlspecialchars($student['attendance']) ?>"></div>
            <div><label>Total School Days</label><input type="number" name="times_opened" value="<?= htmlspecialchars($student['times_opened']) ?>"></div>
        </div>
        
        <label style="display:block; margin-top:15px;">Teacher's Comment</label>
        <textarea name="teacher_comment" rows="3"><?= htmlspecialchars($student['teacher_comment']) ?></textarea>

        <div style="margin-top:20px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <button type="submit" name="update" class="btn-update">💾 Save Changes</button>
            <button type="submit" name="delete" class="btn-delete" onclick="return confirm('⚠️ WARNING: Are you sure you want to PERMANENTLY delete this student record? This cannot be undone.');">🗑️ Delete Record</button>
        </div>
    </form>
    <?php endif; ?>

    <div style="text-align:center; margin-top:30px; border-top: 1px solid #eee; padding-top: 15px;">
        <a href="upload.php" style="color: #007bff; text-decoration:none; font-weight:bold;">← Return to Upload Page</a>
    </div>
</div>

</body>
</html>