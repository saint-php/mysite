<?php
include "admin_auth.php";
include "connctx.php";

/* ================================
   DASHBOARD DATA
================================ */
$sql = "
SELECT 
    e.id, e.class, e.subject, e.start_time, e.end_time,
    COUNT(q.id) AS question_count
FROM exams e
LEFT JOIN exam_questions q ON e.id = q.exam_id
GROUP BY e.id
ORDER BY e.start_time DESC
";
$exams = $conn->query($sql);

// Logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">

    <style>
        body {
            margin:0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background:#f4f6f9;
        }
        .sidebar {
            width:230px;
            height:100vh;
            background:#1e3c72;
            color:#fff;
            position:fixed;
            padding:20px;
        }
        .sidebar h2 {
            text-align:center;
            margin-bottom:30px;
        }
        .sidebar a {
            display:block;
            padding:10px;
            color:#fff;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:8px;
        }
        .sidebar a:hover {
            background:#2a5298;
        }

        .main {
            margin-left:250px;
            padding:25px;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .btn {
            padding:10px 15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            color:white;
        }
        .btn-blue { background:#2a5298; }
        .btn-red { background:#e53935; }

        table {
            width:100%;
            border-collapse:collapse;
            background:#fff;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding:12px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }
        th {
            background:#f1f1f1;
        }
        .ok { color:green; font-weight:bold; }
        .bad { color:red; font-weight:bold; }

        .cards {
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
            gap:15px;
            margin-bottom:25px;
        }
        .card {
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }
        .card h3 { margin:0; color:#2a5298; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_create_exam.php">Create Exam</a>
    <a href="admin_add_question.php">Add Questions</a>
    <a href="../results/admin/upload results/index.php">Upload Results</a>
    <a href="view_responses.php">See Results</a>
    <a href="../results/admin/bulk_print.php">Print Results</a>
    <a href="view_student.php">View Student</a>
    <a href="../results/admin/index.php">Verify Payment</a>
</div>

<div class="main">

    <div class="topbar">
        <h2>Admin Dashboard</h2>
         <a href="../index.php">
        <button class="btn btn-red" style="background: blue;"> Back to Website</button> </a>
        <form method="post">
            <button class="btn btn-red" name="logout">Logout</button>
            
        </form>
       
    </div>

    <div class="cards">
        <div class="card">
            <h3><?= $exams->num_rows ?></h3>
            <p>Total Exams</p>
        </div>
        <div class="card">
            <h3>Secure</h3>
            <p>Admin Access Only</p>
        </div>
    </div>

    <table>
        <tr>
            <th>Class</th>
            <th>Subject</th>
            <th>Start</th>
            <th>End</th>
            <th>Questions</th>
            <th>Status</th>
        </tr>

        <?php while ($e = $exams->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($e['class']) ?></td>
            <td><?= htmlspecialchars($e['subject']) ?></td>
            <td><?= htmlspecialchars($e['start_time']) ?></td>
            <td><?= htmlspecialchars($e['end_time']) ?></td>
            <td><?= (int)$e['question_count'] ?></td>
            <td>
                <?= $e['question_count'] > 0
                    ? "<span class='ok'>Ready</span>"
                    : "<span class='bad'>No Questions</span>" ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
