

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
session_start();
include "connctx.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $reg_no = $_POST['reg_no'];
    
    $stmt = $conn->prepare("SELECT * FROM info_user WHERE reg_no=?");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();

    if (!$student) {
        $error = "Invalid registration number!";
    } else {
      $timeNow = date("Y-m-d H:i:s");

$result = $conn->query("SELECT * FROM exams ORDER BY id DESC LIMIT 1");

if ($result->num_rows === 0) {
    $error = "No exam has been scheduled yet.";
} else {
    $exam = $result->fetch_assoc();

    if ($timeNow < $exam['start_time'] || $timeNow > $exam['end_time']) {
        $error = "Exam not active now.";
    } else {
        $_SESSION['exam_id'] = $exam['id'];
        $_SESSION['reg_no'] = $reg_no;
        header("Location: exam.php");
        exit;
    }
}
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: #ffffff;
            padding: 30px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Student Exam Login</h2>

    <?php if (!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="reg_no" placeholder="Enter Registration Number" required>
        <button type="submit">Enter Exam</button>
    </form>
</div>

</body>
</html>
