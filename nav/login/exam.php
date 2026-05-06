<?php
session_start();
include "connctx.php";

if (!isset($_SESSION['exam_id'], $_SESSION['reg_no'])) {
    header("Location: start_exam.php");
    exit;
}

$examId = $_SESSION['exam_id'];
$regNo  = $_SESSION['reg_no'];

/* Get student class */
$stuStmt = $conn->prepare("SELECT class FROM info_user WHERE reg_no = ?");
$stuStmt->bind_param("s", $regNo);
$stuStmt->execute();
$student = $stuStmt->get_result()->fetch_assoc();

if (!$student) {
    session_destroy();
    die("Student record not found.");
}

$studentClass = $student['class'];

/* Get exam details */
$examStmt = $conn->prepare(
    "SELECT class, subject, start_time, end_time 
     FROM exams WHERE id = ?"
);
$examStmt->bind_param("i", $examId);
$examStmt->execute();
$exam = $examStmt->get_result()->fetch_assoc();

if (!$exam) {
    session_destroy();
    die("Exam not found.");
}


$examEndTime = strtotime($exam['end_time']);


/* 🔒 CLASS CHECK */
if ($exam['class'] !== $studentClass) {
    session_destroy();
    die("This exam is not meant for your class.");
}

/* ⏰ TIME CHECK */
$now = date("Y-m-d H:i:s");
if ($now < $exam['start_time'] || $now > $exam['end_time']) {
    session_destroy();
    die("Exam is not active.");
}

/* 📘 Fetch questions */
$qStmt = $conn->prepare(
    "SELECT * FROM exam_questions WHERE exam_id = ?"
);
$qStmt->bind_param("i", $examId);
$qStmt->execute();
$questions = $qStmt->get_result();

/* 🚫 NO QUESTIONS CASE */
if ($questions->num_rows === 0) {
    die(
        "Questions for <b>{$exam['subject']}</b> 
        have not been set yet. Please contact your teacher."
    );
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($exam['subject']) ?> Exam</title>
<style>
    body { font-family: Arial, sans-serif; }
    .question { margin-bottom: 20px; }
    .options label { display:block; margin-left:15px; }
</style>
</head>
<body>



<h2>
    <?= htmlspecialchars($exam['subject']) ?> Exam  
    <small>(<?= htmlspecialchars($studentClass) ?>)</small>
</h2>


<div id="timer" style="
    font-size:18px;
    font-weight:bold;
    color:red;
    margin-bottom:15px;
">
    Time Remaining: <span id="time"></span>
</div>


<form method="post" action="submit_exam.php">

<?php while ($q = $questions->fetch_assoc()): ?>
    <div class="question">
        <b><?= htmlspecialchars($q['question']) ?></b><br>

        <div class="options">
            <label>
                <input type="radio" name="ans_<?= $q['id'] ?>" value="A" required>
                <?= htmlspecialchars($q['option_a']) ?>
            </label>

            <label>
                <input type="radio" name="ans_<?= $q['id'] ?>" value="B">
                <?= htmlspecialchars($q['option_b']) ?>
            </label>

            <label>
                <input type="radio" name="ans_<?= $q['id'] ?>" value="C">
                <?= htmlspecialchars($q['option_c']) ?>
            </label>

            <label>
                <input type="radio" name="ans_<?= $q['id'] ?>" value="D">
                <?= htmlspecialchars($q['option_d']) ?>
            </label>
        </div>
    </div>
<?php endwhile; ?>

<button type="submit">Submit Exam</button>
</form>
<script>
    const examEndTime = <?= $examEndTime ?> * 1000;

    function updateTimer() {
        const now = new Date().getTime();
        const distance = examEndTime - now;

        if (distance <= 0) {
            document.getElementById("time").innerHTML = "00:00:00";
            alert("Time is up! Exam will be submitted.");
            document.querySelector("form").submit();
            return;
        }

        const hours = Math.floor((distance / (1000 * 60 * 60)));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("time").innerHTML =
            String(hours).padStart(2, '0') + ":" +
            String(minutes).padStart(2, '0') + ":" +
            String(seconds).padStart(2, '0');
    }

    setInterval(updateTimer, 1000);
    updateTimer();
</script>

</body>
</html>
