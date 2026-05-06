<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
session_start();
include "connctx.php";

$examId = $_SESSION['exam_id'];
$regNo  = $_SESSION['reg_no'];

foreach ($_POST as $field => $value) {
    if (preg_match("/^ans_(\d+)$/", $field, $matches)) {
        $qid = intval($matches[1]);
        $ans = $conn->real_escape_string($value);

        $conn->query("
            INSERT INTO exam_responses (exam_id, student_reg, question_id, answer)
            VALUES ($examId, '$regNo', $qid, '$ans')
        ");
    }
}

echo "Exam submitted! Thank you.";
