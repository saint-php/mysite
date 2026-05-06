

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
include "connctx.php";

$msg = "";

$subjects = [
    "Mathematics", "English Language", "Economics", "Civic Education",
    "Christian Religious Studies", "Literature", "Government", "Biology",
    "Physics", "Chemistry", "Agricultural Science", "ICT", "Marketing",
    "Hausa", "Accounting", "Commerce", "Geography"
];

$classes = ["JSS1", "JSS2", "JSS3", "SS1A", "ss1B", "SS2A", "SS2B", "SS2C", "SS3A", "SS3B","SS3C"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $start = $_POST['start_time'];
    $end   = $_POST['end_time'];

    if (!in_array($subject, $subjects)) {
        $msg = "Invalid subject selected.";
    } elseif ($start >= $end) {
        $msg = "End time must be after start time.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO exams (class, subject, start_time, end_time)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $class, $subject, $start, $end);
        $stmt->execute();
        $msg = "Exam created successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Exam</title>
</head>
<body>

<h2>Create New Exam</h2>

<?php if ($msg) echo "<p>$msg</p>"; ?>

<form method="post">

    <label>Class</label><br>
    <select name="class" required>
        <?php foreach ($classes as $c): ?>
            <option value="<?= $c ?>"><?= $c ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Subject</label><br>
    <select name="subject" required>
        <?php foreach ($subjects as $s): ?>
            <option value="<?= $s ?>"><?= $s ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Start Time</label><br>
    <input type="datetime-local" name="start_time" required><br><br>

    <label>End Time</label><br>
    <input type="datetime-local" name="end_time" required><br><br>

    <button type="submit">Create Exam</button>
</form>

</body>
</html>
