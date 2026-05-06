<?php
session_start();
include "connctx.php";

if (!isset($_SESSION['exam_id'], $_SESSION['reg_no'])) {
    header("Location: start_exam.php");
    exit;
}

$examId = $_SESSION['exam_id'];
$regNo  = $_SESSION['reg_no'];

// Create exam_responses table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS exam_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    student_reg VARCHAR(50) NOT NULL,
    question_id INT NOT NULL,
    answer CHAR(1) NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_exam_student (exam_id, student_reg),
    INDEX idx_question (question_id)
)");

// Check if student already submitted this exam
$check = $conn->prepare("SELECT id FROM exam_responses WHERE exam_id = ? AND student_reg = ? LIMIT 1");
$check->bind_param("is", $examId, $regNo);
$check->execute();
$already = $check->get_result()->num_rows > 0;
$check->close();

if ($already) {
    // Already submitted - just show thank you
    $submitted = true;
} else {
    // Save all responses
    $saved = 0;
    foreach ($_POST as $field => $value) {
        if (preg_match("/^ans_(\d+)$/", $field, $matches)) {
            $qid = intval($matches[1]);
            $ans = strtoupper(substr($conn->real_escape_string($value), 0, 1));
            
            if (in_array($ans, ['A', 'B', 'C', 'D'])) {
                $stmt = $conn->prepare("INSERT INTO exam_responses (exam_id, student_reg, question_id, answer) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isis", $examId, $regNo, $qid, $ans);
                $stmt->execute();
                $stmt->close();
                $saved++;
            }
        }
    }
    $submitted = true;
}

// Clear exam session
unset($_SESSION['exam_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Submitted</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a2a6c 0%, #2686e6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .success-card {
            background: white;
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon-circle {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            color: white;
            margin-bottom: 20px;
        }
        h1 { color: #1a2a6c; font-size: 1.8em; margin-bottom: 10px; }
        p { color: #718096; margin-bottom: 25px; line-height: 1.6; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(38,134,230,0.3); }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="icon-circle">
            <i class="fas fa-check"></i>
        </div>
        <h1>Exam Submitted!</h1>
        <p>Your answers have been saved successfully.<br>Results will be published by your teacher at a later date.</p>
        <a href="dashboard.php" class="btn">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>'''
