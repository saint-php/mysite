<?php
include "../connctx.php";

$id = intval($_GET['id']);

// FETCH STUDENT
$result = $conn->query("SELECT * FROM info_user WHERE id=$id");
$student = $result->fetch_assoc();

// UPDATE LOGIC (GOES AT TOP)
if (isset($_POST['update'])) {

    $fname = $_POST['fname'];
    $examType = $_POST['examination_type'];

    for ($i = 1; $i <= 7; $i++) {
        $subjects[$i] = $_POST["subject$i"];
    }

    $sql = "UPDATE info_user SET
        fname=?,
        subject1=?, subject2=?, subject3=?, subject4=?,
        subject5=?, subject6=?, subject7=?,
        examination_type=?
        WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssi",
        $fname,
        $subjects[1], $subjects[2], $subjects[3],
        $subjects[4], $subjects[5], $subjects[6], $subjects[7],
        $examType,
        $id
    );

    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
</head>
<body>

<h2>✏️ Edit Student</h2>

<!-- 📝 EDIT FORM (GOES HERE) -->
<form method="post">

    <label>Full Name</label><br>
    <input type="text" name="fname" value="<?= $student['fname'] ?>" required><br><br>

    <label>Exam Type</label><br>
    <select name="examination_type">
        <option <?= $student['examination_type']=="PROMOTIONAL"?"selected":"" ?>>PROMOTIONAL</option>
        <option <?= $student['examination_type']=="TERMINAL"?"selected":"" ?>>TERMINAL</option>
    </select><br><br>

    <?php for ($i=1; $i<=7; $i++): ?>
        <label>Subject <?= $i ?></label><br>
        <input type="text" name="subject<?= $i ?>" value="<?= $student["subject$i"] ?>" required><br><br>
    <?php endfor; ?>

    <button type="submit" name="update">Update Student</button>
    <a href="index.php">Cancel</a>
</form>

</body>
</html>
