

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
include "connctx.php";
/* ===================== FORM HANDLER ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {

    $fname        = trim($_POST['fname']);
    $subject1     = trim($_POST['subject1']);
    $subject2   = trim($_POST['subject2']);
    $subject3     = trim($_POST['subject3']);
    $subject4        = trim($_POST['subject4']);
    $subject5     = $_POST['subject5'];
    $subject6     = $_POST['subject6'];
    $subject7      = $_POST['subject7'];
    $examination_type     = $_POST['examination_type'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passport = $_POST['passport'] ?? '';
}

    
    
            /* ===================== UPLOAD FILES ===================== */
            
            if (!is_dir("../../uploads/passport")) mkdir("uploads/passport", 0777, true);

           
            $photo     = "../../uploads/passport/" . time() . "_" . basename($_FILES['passport']['name']);

            
            move_uploaded_file($_FILES['passport']['tmp_name'], $photo);

            /* ===================== INSERT USER ===================== */
            $stmt = $conn->prepare("
                INSERT INTO info_user
                (fname, subject1, subject2, subject3, subject4, subject5, subject6, subject7, examination_type, passport)
                VALUES (?,?,?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "ssssssssss",
                $fname, $subject1, $subject2, $subject3, $subject4, $subject5,
                $subject6, $subject7, $examination_type, $passport
            );

            if ($stmt->execute()) if ($stmt->execute()) {

    
    

    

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

<body>

<div class="container">
    <h2>Enter Student Info</h2>

    <form action="" method="post" enctype="multipart/form-data">

        <label>Full Name:</label>
        <input type="text" name="fname" required>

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

        <label>Upload Passport:</label>
        <input type="file" name="passport" accept=".jpg,.jpeg,.png" required>

        <button type="submit" name="btn">Submit</button>
    </form>

    <p><?= $message ?></p>
</div>

</body>
</html>
