<?php
session_start();
include "connctx.php";

/* ================= HELPERS ================= */
function getRemark($grade) {
    switch (strtoupper($grade)) {
        case 'A': return 'Excellent';
        case 'B': return 'Very Good';
        case 'C': return 'Good';
        case 'D': return 'Fair';
        case 'E': return 'Poor';
        case 'F': return 'Fail';
        default:  return '';
    }
}

function getPrincipalCommentFromAverage($average) {
    if ($average >= 70) return "Excellent performance. Keep it up!";
    if ($average >= 60) return "Very good work. Aim higher next term.";
    if ($average >= 50) return "Good effort. Needs more consistency.";
    if ($average >= 40) return "Fair performance. Improvement needed.";
    return "Poor performance. More effort required.";
}

/* ================= SUBMIT ================= */
$message = "";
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

    $teacher_comment = trim($_POST['teacher_comment']);
    $average_score   = floatval($_POST['average_score']);

    // Psychomotor Skills
    $neatness = $_POST['neatness'];
    $politeness = $_POST['politeness'];
    $handwriting = $_POST['handwriting'];
    $communication = $_POST['communication'];

    $subjects = $grades = $scores = [];
    for ($i = 1; $i <= 20; $i++) {
        $subjects[$i] = trim($_POST["subject$i"]);
        $grades[$i]   = trim($_POST["grade$i"]);
        $scores[$i]   = trim($_POST["score$i"]);
    }

    $principal_comment = getPrincipalCommentFromAverage($average_score);

    // Validation - only check that reg_no, fname are filled; subjects can be empty (not all offered)
    if (empty($reg_no) || empty($fname)) {
        $message = "⚠️ Please fill in Registration Number and Full Name.";
    } else {
        $sql = "INSERT INTO admin_user (
            reg_no, fname, class, exam_year, term, examination_type,
            subject1, subject2, subject3, subject4, subject5, subject6, subject7, subject8, subject9, subject10,
            subject11, subject12, subject13, subject14, subject15, subject16, subject17, subject18, subject19, subject20,
            grade1, grade2, grade3, grade4, grade5, grade6, grade7, grade8, grade9, grade10,
            grade11, grade12, grade13, grade14, grade15, grade16, grade17, grade18, grade19, grade20,
            score1, score2, score3, score4, score5, score6, score7, score8, score9, score10,
            score11, score12, score13, score14, score15, score16, score17, score18, score19, score20,
            neatness, politeness, handwriting, communication,
            teacher_comment, principal_comment,
            student_position, total_students, attendance, times_opened,
            average_score
        ) VALUES (
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?,
            ?, ?, ?, ?,
            ?
        )";

        $stmt = $conn->prepare($sql);

        // CORRECT: 76 string params + 1 double = 77 total
        // 6 identity + 20 subjects + 20 grades + 20 scores + 4 psychomotor + 2 comments + 4 position/attendance = 76 strings
        // 1 double for average_score
        $stmt->bind_param(
            "ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssd", 
            $reg_no, $fname, $class, $exam_year, $term, $examination_type,
            $subjects[1], $subjects[2], $subjects[3], $subjects[4], $subjects[5], $subjects[6], $subjects[7], $subjects[8], $subjects[9], $subjects[10],
            $subjects[11], $subjects[12], $subjects[13], $subjects[14], $subjects[15], $subjects[16], $subjects[17], $subjects[18], $subjects[19], $subjects[20],
            $grades[1], $grades[2], $grades[3], $grades[4], $grades[5], $grades[6], $grades[7], $grades[8], $grades[9], $grades[10],
            $grades[11], $grades[12], $grades[13], $grades[14], $grades[15], $grades[16], $grades[17], $grades[18], $grades[19], $grades[20],
            $scores[1], $scores[2], $scores[3], $scores[4], $scores[5], $scores[6], $scores[7], $scores[8], $scores[9], $scores[10],
            $scores[11], $scores[12], $scores[13], $scores[14], $scores[15], $scores[16], $scores[17], $scores[18], $scores[19], $scores[20],
            $neatness, $politeness, $handwriting, $communication,
            $teacher_comment, $principal_comment,
            $student_position, $total_students, $attendance, $times_opened,
            $average_score
        );

        $message = $stmt->execute() ? "✅ Result uploaded successfully!" : "❌ Error: " . $stmt->error;
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Results - EPGA</title>
<style>
    body { font-family: 'Segoe UI', Arial; background:#f5f5f5; padding: 20px; }
    .container { width: 700px; margin: 0 auto; background:#fff; padding:25px; border-radius:10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h3 { color: #174736; border-bottom: 2px solid #174736; padding-bottom: 10px; }
    label { font-size: 13px; font-weight: bold; color: #555; display: block; margin-top: 10px; }
    select, input, textarea, button { width:100%; margin:6px 0; padding:10px; border: 1px solid #ccc; border-radius:5px; box-sizing: border-box; }
    .subject-row { display: flex; gap: 10px; align-items: center; margin-bottom: 5px; }
    .subject-row select:nth-child(1) { flex: 3; }
    .subject-row input { flex: 1; }
    .subject-row select:nth-child(3) { flex: 1; }
    .psychomotor-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    button { background:#174736; color:#fff; border:none; cursor:pointer; font-weight: bold; margin-top: 15px; }
    button:hover { background: #0e2b21; }
    .edit-btn { background: #666; }
    .optional-note { font-size: 11px; color: #888; font-style: italic; margin-bottom: 5px; }
    .subjects-section { max-height: 400px; overflow-y: auto; border: 1px solid #eee; padding: 10px; border-radius: 5px; margin: 10px 0; }
</style>
</head>
<body>

<a href="edit_result"> edit</a>

<div class="container">
    <h3>Student Result Upload</h3>
    <form method="post">
        <input type="text" name="reg_no" placeholder="Registration Number" required>
        <input type="text" name="fname" placeholder="Full Name" required>

        <div class="psychomotor-grid">
            <select name="class" required>
                <option value="">-- Class --</option>
                <option>JSS1</option><option>JSS2</option><option>JSS3</option>
                <option>SS1A</option><option>SS1B</option>
                <option>SS2A</option><option>SS2B</option>
                <option>SS3A</option><option>SS3B</option>
            </select>
            <select name="exam_year" required>
                <option value="">-- Year --</option>
                <option>2024</option><option>2025</option><option>2026</option>
            </select>
        </div>

        <div class="psychomotor-grid">
            <select name="term" required>
                <option value="">-- Term --</option>
                <option>First Term</option><option>Second Term</option><option>Third Term</option>
            </select>
            <select name="examination_type" required>
                <option value="">-- Exam Type --</option>
                <option>Terminal</option><option>Promotional</option>
            </select>
        </div>

        <label>Academic Performance</label>
        <p class="optional-note">Only fill subjects that the student offers. Leave unused subject fields empty.</p>
        <div class="subjects-section">
        <?php 
        $subject_options = [
            "Mathematics", "English Language", "Biology", "Physics", "Chemistry",
            "Economics", "Civic Education", "Agricultural Science", "Further Mathematics", "Geography",
            "Government", "Literature in English", "Christian Religious Studies", "Islamic Religious Studies", "History",
            "Commerce", "Financial Accounting", "Food and Nutrition", "Technical Drawing", "Computer Studies"
        ];
        for ($i = 1; $i <= 20; $i++): 
        ?>
        <div class="subject-row">
            <select name="subject<?= $i ?>">
                <option value="">Subject <?= $i ?> (optional)</option>
                <?php foreach ($subject_options as $subj): ?>
                <option><?= $subj ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="score<?= $i ?>" placeholder="Score" min="0" max="100">
            <select name="grade<?= $i ?>">
                <option value="">Grade</option>
                <option>A</option><option>B</option><option>C</option><option>D</option><option>E</option><option>F</option>
            </select>
        </div>
        <?php endfor; ?>
        </div>

        <label>Psychomotor Skills (A-E)</label>
        <div class="psychomotor-grid">
            <select name="neatness" required><option value="">Neatness</option><option>A</option><option>B</option><option>C</option><option>D</option><option>E</option></select>
            <select name="politeness" required><option value="">Obedience</option><option>A</option><option>B</option><option>C</option><option>D</option><option>E</option></select>
            <select name="handwriting" required><option value="">Handwriting</option><option>A</option><option>B</option><option>C</option><option>D</option><option>E</option></select>
            <select name="communication" required><option value="">Verbal Comm.</option><option>A</option><option>B</option><option>C</option><option>D</option><option>E</option></select>
        </div>

        <label>Attendance & Position</label>
        <div class="psychomotor-grid">
            <input type="text" name="student_position" placeholder="Position (e.g. 1st)" required>
            <input type="number" name="total_students" placeholder="Total in Class" required>
            <input type="text" name="attendance" placeholder="Days Present" required>
            <input type="number" name="times_opened" placeholder="Total Days" required>
        </div>

        <input type="number" name="average_score" step="0.01" placeholder="Final Average Score (%)" required>
        <textarea name="teacher_comment" placeholder="Teacher's Comment" rows="3" required></textarea>

        <button type="submit" name="btn">Submit Result</button>
    </form>

    <?php if($message): ?>
        <p style="color:<?= strpos($message, '✅') !== false ? 'green' : 'red' ?>; font-weight:bold; text-align:center;"><?= $message ?></p>
    <?php endif; ?>

    <a href="edit.php" style="text-decoration:none;"><button type="button" class="edit-btn">Go to Edit Page</button></a>
</div>

</body>
</html>