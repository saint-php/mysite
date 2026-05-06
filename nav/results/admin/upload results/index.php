
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
session_start();
include "connctx.php";
/* ================= HELPERS ================= */
function getRemark($grade) {
    switch ($grade) {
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

    // Server-side validation for average score
    if ($average_score < 0 || $average_score > 100) {
        $message = "⚠️ Average score must be between 0 and 100.";
    } else {

        $subjects = $grades = $remarks = [];

        for ($i = 1; $i <= 7; $i++) {
            $subjects[$i] = trim($_POST["subject$i"]);
            $grades[$i]   = trim($_POST["grade$i"]);
            $remarks[$i]  = getRemark($grades[$i]);
        }

        $principal_comment = getPrincipalCommentFromAverage($average_score);

        if (
            empty($reg_no) || empty($fname) || empty($class) || empty($exam_year) ||
            empty($term) || empty($examination_type) ||
            empty($teacher_comment) || empty($student_position) ||
            empty($attendance) || empty($total_students) || empty($times_opened) ||
            in_array("", $subjects) || in_array("", $grades)
        ) {
            $message = "⚠️ Please fill in all required fields.";
        } else {

            $sql = "INSERT INTO admin_user (
                reg_no, fname, class, exam_year, term, examination_type,
                subject1, subject2, subject3, subject4, subject5, subject6, subject7,
                grade1, grade2, grade3, grade4, grade5, grade6, grade7,
                teacher_comment, principal_comment,
                student_position, total_students, attendance, times_opened,
                average_score
            ) VALUES (
                ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?,
                ?, ?,
                ?, ?, ?, ?,
                ?
            )";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                str_repeat("s", 27),
                $reg_no, $fname, $class, $exam_year, $term, $examination_type,
                $subjects[1], $subjects[2], $subjects[3], $subjects[4], $subjects[5], $subjects[6], $subjects[7],
                $grades[1], $grades[2], $grades[3], $grades[4], $grades[5], $grades[6], $grades[7],
                $teacher_comment, $principal_comment,
                $student_position, $total_students, $attendance, $times_opened,
                $average_score
            );

            $message = $stmt->execute()
                ? "✅ Result uploaded successfully!"
                : "❌ Error: " . $stmt->error;

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Results</title>
<style>
body { font-family: Arial; background:#f5f5f5; }
.container {
    width: 450px;
    margin: 30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
}
select, input, textarea, button {
    width:100%;
    margin:6px 0;
    padding:8px;
    border-radius:5px;
}
textarea { resize: vertical; }
button { background:#2a93f5; color:#fff; border:none; cursor:pointer; }
</style>
</head>

<body>

<div class="container">
<h3>Student Result Upload</h3>

<form method="post">

<input type="text" name="reg_no" placeholder="Registration Number" required>
<input type="text" name="fname" placeholder="Full Name" required>

<label>Class:</label>
<select name="class" required>
    <option value="">-- Select Class --</option>
    <option>JSS1</option><option>JSS2</option><option>JSS3</option>
    <option>SS1A</option><option>SS1B</option>
    <option>SS2A</option><option>SS2B</option><option>SS2C</option>
    <option>SS3A</option><option>SS3B</option><option>SS3C</option>
</select>

<select name="exam_year" required>
    <option value="">-- Examination Year --</option>
    <option>2022</option><option>2023</option><option>2024</option>
    <option>2025</option><option>2026</option>
</select>

<select name="term" required>
    <option value="">-- Term --</option>
    <option>First Term</option>
    <option>Second Term</option>
    <option>Third Term</option>
</select>

<select name="examination_type" required>
    <option value="">-- Examination Type --</option>
    <option>Terminal</option>
    <option>Promotional</option>
    <option>Interview</option>
</select>

<input type="text" name="student_position" placeholder="Position e.g. 3rd out of 25" required>
<input type="number" name="total_students" placeholder="Total students in class" required>
<input type="text" name="attendance" placeholder="Attendance e.g. 68 / 108 days" required>
<input type="number" name="times_opened" placeholder="Times school opened" required>

<!-- Average Score 0-100 -->
<input type="number" name="average_score" step="0.01" min="0" max="100" placeholder="Average Score (0 – 100)" required>

<?php for ($i = 1; $i <= 7; $i++): ?>
<select name="subject<?= $i ?>" required>
    <option value="">-- Subject <?= $i ?> --</option>
    <option>Mathematics</option>
    <option>English Language</option>
    <option>Economics</option>
    <option>Biology</option>
    <option>Chemistry</option>
    <option>Physics</option>
    <option>Government</option>
    <option>Literature</option>
    <option>ICT</option>
    <option>Commerce</option>
    <option>Accounting</option>
    <option>Marketing</option>
    <option>Hausa</option>
    <option>Geography</option>
    <option>Civic Education</option>
    <option>CRS</option>
</select>

<select name="grade<?= $i ?>" required>
    <option value="">-- Grade --</option>
    <option>A</option><option>B</option><option>C</option>
    <option>D</option><option>E</option><option>F</option>
</select>
<?php endfor; ?>

<textarea name="teacher_comment" placeholder="Teacher's Comment" rows="4" required></textarea>

<button type="submit" name="btn">Submit Result</button>

</form>

<p style="color:green;font-weight:bold;"><?= $message ?></p>
</div>

<a href="edit.php"><button> Edit </button></a>

</body>
</html>
