
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
include "connctx.php";

$msg = "";




/* Fetch exams for dropdown */
$exams = $conn->query("SELECT id, subject FROM exams");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = $_POST['exam_id'];
    $question = $_POST['question'];
    $a = $_POST['option_a'];
    $b = $_POST['option_b'];
    $c = $_POST['option_c'];
    $d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    $stmt = $conn->prepare(
        "INSERT INTO exam_questions 
        (exam_id, question, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issssss", $exam_id, $question, $a, $b, $c, $d, $correct);
    $stmt->execute();

    $msg = "Question added successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
</head>
<body>

<h2>Add Exam Question</h2>

<?php if ($msg) echo "<p>$msg</p>"; ?>

<form method="post">
    <label>Select Exam</label><br>
    <select name="exam_id" required>
        <?php while ($e = $exams->fetch_assoc()): ?>
            <option value="<?= $e['id'] ?>">
                <?= htmlspecialchars($e['subject']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Question</label><br>
    <textarea name="question" required></textarea><br><br>

    <label>Option A</label><br>
    <input type="text" name="option_a" required><br>

    <label>Option B</label><br>
    <input type="text" name="option_b" required><br>

    <label>Option C</label><br>
    <input type="text" name="option_c" required><br>

    <label>Option D</label><br>
    <input type="text" name="option_d" required><br><br>

    <label>Correct Option</label><br>
    <select name="correct_option" required>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
    </select><br><br>

    <button type="submit">Add Question</button>
</form>

</body>
</html>
