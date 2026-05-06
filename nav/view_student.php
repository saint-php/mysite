
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
include "connctx.php"; // connection to RESULTS database

$message = "";
$passportPreview = "";

$subjectList = [
    "Mathematics", "English Language", "Economics", "Civic Education",
    "Christian Religious Studies", "Literature", "Government", "Biology",
    "Physics", "Chemistry", "Agricultural Science", "ICT", "Marketing",
    "French", "Accounting", "Commerce", "Geography"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {

    $fname    = trim($_POST['fname'] ?? '');
    $regNo    = trim($_POST['reg_no'] ?? '');
    $examType = trim($_POST['examination_type'] ?? '');

    $subjects = [];
    for ($i = 1; $i <= 7; $i++) {
        $subjects[] = trim($_POST["subject$i"] ?? '');
    }

    /* ================= BASIC VALIDATION ================= */
    if (empty($fname) || empty($regNo) || empty($examType) || in_array("", $subjects)) {
        $message = "<span style='color:red;'>⚠️ Please fill in all fields.</span>";
    }

    elseif (count($subjects) !== count(array_unique($subjects))) {
        $message = "<span style='color:red;'>⚠️ Duplicate subjects are not allowed.</span>";
    }

    /* ================= CHECK REG NO EXISTS IN users DB ================= */
    else {

        // CHECK REG NUMBER EXISTS IN users.info_user
        $check = $conn->prepare(
            "SELECT id FROM users.info_user WHERE registration_number = ?"
        );
        $check->bind_param("s", $regNo);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            $message = "<span style='color:red;'>⚠️ Registration number does not exist.</span>";
            $check->close();
        }

        /* ================= CHECK REG NO NOT USED IN RESULTS ================= */
        else {
            $check->close();

            $dup = $conn->prepare(
                "SELECT id FROM info_user WHERE reg_no = ?"
            );
            $dup->bind_param("s", $regNo);
            $dup->execute();
            $dup->store_result();

            if ($dup->num_rows > 0) {
                $message = "<span style='color:red;'>⚠️ Registration number already used.</span>";
                $dup->close();
            }

            /* ================= FILE VALIDATION ================= */
            else {
                $dup->close();

                if (!isset($_FILES['passport']) || $_FILES['passport']['error'] !== 0) {
                    $message = "<span style='color:red;'>⚠️ Passport upload failed.</span>";
                } else {

                    $allowedTypes = ['image/jpeg', 'image/png'];
                    $maxSize = 2 * 1024 * 1024;

                    if (!in_array($_FILES['passport']['type'], $allowedTypes)) {
                        $message = "<span style='color:red;'>⚠️ Only JPG and PNG allowed.</span>";
                    }
                    elseif ($_FILES['passport']['size'] > $maxSize) {
                        $message = "<span style='color:red;'>⚠️ Image must not exceed 2MB.</span>";
                    }
                    elseif (!getimagesize($_FILES['passport']['tmp_name'])) {
                        $message = "<span style='color:red;'>⚠️ Invalid image file.</span>";
                    }
                    else {

                        /* ================= UPLOAD ================= */
                        $uploadDir = "../../uploads/passport/";
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        $ext = pathinfo($_FILES['passport']['name'], PATHINFO_EXTENSION);
                        $passportName = uniqid("passport_", true) . "." . $ext;
                        $passportPath = $uploadDir . $passportName;

                        move_uploaded_file($_FILES['passport']['tmp_name'], $passportPath);

                        /* ================= INSERT ================= */
                        $sql = "INSERT INTO info_user
                        (reg_no, fname, subject1, subject2, subject3, subject4, subject5, subject6, subject7, examination_type, passport)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param(
                            "sssssssssss",
                            $regNo,
                            $fname,
                            $subjects[0], $subjects[1], $subjects[2],
                            $subjects[3], $subjects[4], $subjects[5], $subjects[6],
                            $examType,
                            $passportName
                        );

                        if ($stmt->execute()) {
                            $message = "<span style='color:green;font-weight:bold;'>✅ Registration successful!</span>";
                            $passportPreview = "<img src='../../uploads/passport/$passportName' width='120' style='margin-top:10px;border:1px solid #ccc;'>";
                        } else {
                            $message = "<span style='color:red;'>❌ Database error.</span>";
                        }

                        $stmt->close();
                    }
                }
            }
        }
    }
}
?>



<!-------------------------------------
    HTML FORM UI
-------------------------------------->
<html>
<head>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

.container {
    width: 40%;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    box-shadow: 0px 0px 10px #ccc;
    border-radius: 10px;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 6px 0 15px;
    border: 1px solid #aaa;
    border-radius: 5px;
}

button {
    background: #0078ff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #005fcc;
}
</style>
</head>

<div class="container">
    <h2>Enter Student Info</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Full Name:</label>
        <input type="text" name="fname" required>
<label>Registration Number:</label>
<input type="text" name="reg_no" required placeholder="e.g. EPGA/0000/000">

        <label>Examination Type:</label>
        <select name="examination_type" required>
            <option value="">--Select Exam Type--</option>
            <option>PROMOTIONAL</option>
            <option>TERMINAL</option>
        </select>

        <h3>Enter 7 Subjects</h3>

        <?php for ($i = 1; $i <= 7; $i++): ?>
            <select name="subject<?= $i ?>" required>
                <option value="">--Select Subject--</option>
                <?php foreach ($subjectList as $subject): ?>
                    <option><?= $subject ?></option>
                <?php endforeach; ?>
            </select>
        <?php endfor; ?>

        <label>Upload Passport (JPG/PNG, max 2MB):</label>
        <input type="file" name="passport" accept=".jpg,.jpeg,.png" required>

        <button type="submit" name="btn">Submit</button>
    </form>

    <p><?= $message ?></p>
    <?= $passportPreview ?>
</div>
