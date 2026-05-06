<?php
include "admin_auth.php";
include "connctx.php";

$msg = "";
$msgType = "";
$filter_code = "";
$filter_class = "";
$filter_subject = "";

// Create exam_questions table if not exists (with created_at)
$conn->query("CREATE TABLE IF NOT EXISTS exam_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_option CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_exam (exam_id)
)");

// Check if created_at column exists, add if missing
$col_check = $conn->query("SHOW COLUMNS FROM exam_questions LIKE 'created_at'");
if ($col_check->num_rows === 0) {
    $conn->query("ALTER TABLE exam_questions ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
}

// Create subject_codes table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS subject_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class VARCHAR(20) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_subject (class, subject)
)");

/* ================= ADD QUESTION USING CODE ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $exam_code = trim($_POST['exam_code'] ?? '');
    $question = trim($_POST['question']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    if (empty($exam_code)) {
        $msg = "Please enter the subject code.";
        $msgType = "error";
    } elseif (empty($question) || empty($a) || empty($b) || empty($c) || empty($d)) {
        $msg = "All fields are required.";
        $msgType = "error";
    } elseif (!in_array($correct, ['A', 'B', 'C', 'D'])) {
        $msg = "Invalid correct option selected.";
        $msgType = "error";
    } else {
        $lookup = $conn->prepare("SELECT class, subject FROM subject_codes WHERE code = ?");
        $lookup->bind_param("s", $exam_code);
        $lookup->execute();
        $code_result = $lookup->get_result();
        $code_data = $code_result->fetch_assoc();
        $lookup->close();

        if (!$code_data) {
            $msg = "Invalid subject code. Please check and try again.";
            $msgType = "error";
        } else {
            $class = $code_data['class'];
            $subject = $code_data['subject'];

            $exam_lookup = $conn->prepare(
                "SELECT id FROM exams WHERE class = ? AND subject = ? ORDER BY start_time DESC LIMIT 1"
            );
            $exam_lookup->bind_param("ss", $class, $subject);
            $exam_lookup->execute();
            $exam_res = $exam_lookup->get_result();
            $exam_data = $exam_res->fetch_assoc();
            $exam_lookup->close();

            if (!$exam_data) {
                $msg = "No exam found for <b>" . htmlspecialchars($subject) . "</b> in <b>" . htmlspecialchars($class) . "</b>. Please create an exam first.";
                $msgType = "error";
            } else {
                $exam_id = $exam_data['id'];

                $stmt = $conn->prepare(
                    "INSERT INTO exam_questions 
                    (exam_id, question, option_a, option_b, option_c, option_d, correct_option)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("issssss", $exam_id, $question, $a, $b, $c, $d, $correct);

                if ($stmt->execute()) {
                    $msg = "Question added successfully for <b>" . htmlspecialchars($subject) . "</b> in <b>" . htmlspecialchars($class) . "</b>!";
                    $msgType = "success";
                    // Set filter to show only this code's questions after adding
                    $filter_code = $exam_code;
                    $filter_class = $class;
                    $filter_subject = $subject;
                } else {
                    $msg = "Failed to add question.";
                    $msgType = "error";
                }
                $stmt->close();
            }
        }
    }
}

/* ================= FILTER BY CODE ================= */
if (isset($_GET['filter_code']) && !empty(trim($_GET['filter_code']))) {
    $filter_code = trim($_GET['filter_code']);
    $lookup = $conn->prepare("SELECT class, subject FROM subject_codes WHERE code = ?");
    $lookup->bind_param("s", $filter_code);
    $lookup->execute();
    $res = $lookup->get_result();
    $data = $res->fetch_assoc();
    $lookup->close();
    if ($data) {
        $filter_class = $data['class'];
        $filter_subject = $data['subject'];
    }
}

// Build query based on filter
if (!empty($filter_class) && !empty($filter_subject)) {
    // Show only questions for this class+subject (via their exams)
    $recent = $conn->prepare(
        "SELECT q.*, e.class, e.subject 
         FROM exam_questions q 
         INNER JOIN exams e ON q.exam_id = e.id 
         WHERE e.class = ? AND e.subject = ?
         ORDER BY q.id DESC 
         LIMIT 50"
    );
    $recent->bind_param("ss", $filter_class, $filter_subject);
    $recent->execute();
    $recent = $recent->get_result();
} else {
    // Show all recent questions
    $recent = $conn->query(
        "SELECT q.*, e.class, e.subject 
         FROM exam_questions q 
         LEFT JOIN exams e ON q.exam_id = e.id 
         ORDER BY q.id DESC 
         LIMIT 20"
    );
}

// Count stats
$total_questions = $conn->query("SELECT COUNT(*) FROM exam_questions")->fetch_row()[0] ?? 0;
$total_exams = $conn->query("SELECT COUNT(*) FROM exams")->fetch_row()[0] ?? 0;
$exams_with_questions = $conn->query("SELECT COUNT(DISTINCT exam_id) FROM exam_questions")->fetch_row()[0] ?? 0;

// Count questions for filtered code
$filtered_count = 0;
if (!empty($filter_class) && !empty($filter_subject)) {
    $fc = $conn->prepare(
        "SELECT COUNT(*) FROM exam_questions q 
         INNER JOIN exams e ON q.exam_id = e.id 
         WHERE e.class = ? AND e.subject = ?"
    );
    $fc->bind_param("ss", $filter_class, $filter_subject);
    $fc->execute();
    $filtered_count = $fc->get_result()->fetch_row()[0] ?? 0;
    $fc->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Question | Admin Panel</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f8ff; color: #2d3748; min-height: 100vh; }

        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-brand { display: flex; align-items: center; gap: 12px; }
        .topbar-brand .icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.1em;
        }
        .topbar-brand h3 { color: #1a2a6c; font-size: 1.2em; }
        .admin-info { display: flex; align-items: center; gap: 15px; }
        .admin-name { color: #4a5568; font-weight: 500; font-size: 0.9em; }
        .logout-btn-small {
            background: rgba(239,68,68,0.1); color: #ef4444;
            border: none; padding: 8px 16px; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: 0.85em;
            display: flex; align-items: center; gap: 6px;
            transition: all 0.3s; text-decoration: none;
        }
        .logout-btn-small:hover { background: rgba(239,68,68,0.2); }

        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }

        .header {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white; padding: 30px; border-radius: 16px;
            margin-bottom: 25px;
        }
        .header h1 { font-size: 1.6em; }
        .header p { opacity: 0.85; margin-top: 5px; font-size: 0.95em; }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .stat-box h3 {
            font-size: 1.8em;
            color: #2686e6;
            margin-bottom: 5px;
        }
        .stat-box span {
            color: #718096;
            font-size: 0.85em;
        }

        .card {
            background: white; border-radius: 16px;
            padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; margin-bottom: 8px;
            font-weight: 600; color: #1a2a6c; font-size: 0.9em;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%; padding: 12px 16px;
            border: 2px solid #e2e8f0; border-radius: 10px;
            font-size: 0.95em; transition: all 0.3s;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none; border-color: #2686e6;
            box-shadow: 0 0 0 4px rgba(38,134,230,0.1);
        }
        .form-group textarea { min-height: 100px; resize: vertical; }

        .code-input {
            font-family: 'Courier New', monospace;
            font-size: 1.1em; letter-spacing: 1px;
            text-transform: uppercase;
        }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .filter-row { display: flex; gap: 10px; align-items: flex-end; }
        .filter-row .form-group { flex: 1; margin-bottom: 0; }

        .btn {
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            color: white; border: none; padding: 14px 24px;
            border-radius: 10px; font-weight: 700;
            cursor: pointer; display: inline-flex;
            align-items: center; gap: 10px;
            transition: all 0.3s; font-size: 0.95em;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(38,134,230,0.3); }

        .btn-secondary {
            background: #e2e8f0; color: #4a5568;
        }
        .btn-secondary:hover { background: #cbd5e0; box-shadow: none; transform: translateY(-1px); }

        .alert {
            padding: 14px 18px; border-radius: 10px;
            margin-bottom: 20px; display: flex;
            align-items: center; gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,0.1); color: #15803d; }
        .alert-error { background: rgba(239,68,68,0.1); color: #b91c1c; }
        .alert-info { background: rgba(38,134,230,0.1); color: #1d4ed8; }

        .section-title {
            color: #1a2a6c; font-size: 1.2em;
            margin-bottom: 20px; display: flex;
            align-items: center; gap: 10px;
        }

        .option-row {
            display: grid;
            grid-template-columns: 40px 1fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px;
        }
        .option-label {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9em;
            flex-shrink: 0;
        }
        .opt-a { background: rgba(239,68,68,0.1); color: #ef4444; }
        .opt-b { background: rgba(34,197,94,0.1); color: #22c55e; }
        .opt-c { background: rgba(201,162,39,0.1); color: #c9a227; }
        .opt-d { background: rgba(155,89,182,0.1); color: #9b59b6; }

        .correct-select {
            width: auto !important;
            min-width: 140px;
        }

        .question-list { margin-top: 20px; }
        .question-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #2686e6;
            transition: all 0.3s;
        }
        .question-item:hover { transform: translateX(3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .question-item .q-text {
            font-weight: 600; color: #1a2a6c;
            margin-bottom: 12px; font-size: 1em;
        }
        .question-item .q-meta {
            display: flex; gap: 10px; margin-bottom: 12px;
            font-size: 0.8em; color: #a0aec0;
            flex-wrap: wrap;
            align-items: center;
        }
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .option-box {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85em;
            display: flex; align-items: center; gap: 8px;
        }
        .option-box.correct {
            background: rgba(34,197,94,0.1);
            color: #15803d;
            font-weight: 600;
            border: 1px solid rgba(34,197,94,0.3);
        }
        .option-box:not(.correct) {
            background: white;
            color: #718096;
            border: 1px solid #e2e8f0;
        }
        .option-box .opt-letter {
            width: 24px; height: 24px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75em; font-weight: 700;
            flex-shrink: 0;
        }
        .option-box.correct .opt-letter { background: #22c55e; color: white; }
        .option-box:not(.correct) .opt-letter { background: #e2e8f0; color: #718096; }

        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 50px; font-size: 0.75em;
            font-weight: 600;
        }
        .badge-class { background: #e2e8f0; color: #4a5568; }
        .badge-subject { background: rgba(38,134,230,0.1); color: #2686e6; }
        .badge-code { background: rgba(201,162,39,0.1); color: #c9a227; }
        .badge-count { background: linear-gradient(135deg, #2686e6, #1a5fb4); color: white; }

        .empty-state {
            text-align: center; padding: 40px; color: #a0aec0;
        }
        .empty-state i { font-size: 3em; margin-bottom: 15px; display: block; }

        .correct-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(34,197,94,0.1);
            color: #15803d;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .filter-bar {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 2px solid #e2e8f0;
        }

        .filter-active {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-active .filter-info {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .filter-active a {
            color: white;
            text-decoration: underline;
            font-size: 0.85em;
        }

        @media (max-width: 768px) {
            .row { grid-template-columns: 1fr; }
            .filter-row { flex-direction: column; align-items: stretch; }
            .options-grid { grid-template-columns: 1fr; }
            .topbar { padding: 12px 15px; }
            .admin-name { display: none; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .filter-active { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-brand">
        <div class="icon"><i class="fas fa-question-circle"></i></div>
        <h3>Question Bank</h3>
    </div>
    <div class="admin-info">
        <span class="admin-name">
            <i class="fas fa-user-shield" style="color: #2686e6; margin-right: 5px;"></i>
            <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
        </span>
        <a href="?logout=1" class="logout-btn-small" onclick="return confirm('Logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-plus-circle"></i> Add Exam Question</h1>
        <p>Enter the subject code to auto-fill class and subject</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : ($msgType === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <div class="stats-row">
        <div class="stat-box">
            <h3><?= $total_questions ?></h3>
            <span>Total Questions</span>
        </div>
        <div class="stat-box">
            <h3><?= $total_exams ?></h3>
            <span>Total Exams</span>
        </div>
        <div class="stat-box">
            <h3><?= $exams_with_questions ?></h3>
            <span>Exams with Questions</span>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title"><i class="fas fa-pen"></i> New Question</h3>

        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Enter the subject code (e.g., <code>MAT-JSS1-A3B9</code>) to auto-fill the class and subject.
        </div>

        <form method="post" id="questionForm">
            <div class="form-group">
                <label><i class="fas fa-key" style="margin-right: 5px;"></i> Subject Code</label>
                <input type="text" name="exam_code" id="examCode" class="code-input" 
                       placeholder="e.g., MAT-JSS1-A3B9" required
                       value="<?= htmlspecialchars($filter_code) ?>">
            </div>

            <div class="form-group">
                <label><i class="fas fa-question-circle" style="margin-right: 5px;"></i> Question</label>
                <textarea name="question" placeholder="Enter your question here..." required></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-list" style="margin-right: 5px;"></i> Options</label>

                <div class="option-row">
                    <div class="option-label opt-a">A</div>
                    <input type="text" name="option_a" placeholder="Option A" required>
                </div>

                <div class="option-row">
                    <div class="option-label opt-b">B</div>
                    <input type="text" name="option_b" placeholder="Option B" required>
                </div>

                <div class="option-row">
                    <div class="option-label opt-c">C</div>
                    <input type="text" name="option_c" placeholder="Option C" required>
                </div>

                <div class="option-row">
                    <div class="option-label opt-d">D</div>
                    <input type="text" name="option_d" placeholder="Option D" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-check-circle" style="margin-right: 5px;"></i> Correct Answer</label>
                <select name="correct_option" class="correct-select" required>
                    <option value="">-- Select --</option>
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                    <option value="D">Option D</option>
                </select>
            </div>

            <button type="submit" name="add_question" class="btn">
                <i class="fas fa-plus"></i> Add Question
            </button>
        </form>
    </div>

    <!-- ═══ FILTER SECTION ═══ -->
    <div class="card">
        <h3 class="section-title"><i class="fas fa-filter"></i> View Questions by Code</h3>

        <?php if (!empty($filter_code) && !empty($filter_class)): ?>
            <div class="filter-active">
                <div class="filter-info">
                    <span><i class="fas fa-key"></i> Code: <b><?= htmlspecialchars($filter_code) ?></b></span>
                    <span class="badge badge-class"><?= htmlspecialchars($filter_class) ?></span>
                    <span class="badge badge-subject"><?= htmlspecialchars($filter_subject) ?></span>
                    <span class="badge badge-count"><?= $filtered_count ?> question<?= $filtered_count !== 1 ? 's' : '' ?></span>
                </div>
                <a href="?"><i class="fas fa-times"></i> Clear Filter</a>
            </div>
        <?php else: ?>
            <div class="filter-bar">
                <form method="get" class="filter-row">
                    <div class="form-group">
                        <label>Enter Subject Code</label>
                        <input type="text" name="filter_code" class="code-input" placeholder="e.g., MAT-JSS1-A3B9">
                    </div>
                    <button type="submit" class="btn">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="?" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Show All
                    </a>
                </form>
            </div>
        <?php endif; ?>

        <h3 class="section-title" style="margin-top: 10px;">
            <i class="fas fa-history"></i> 
            <?= !empty($filter_code) ? 'Questions for This Code' : 'Recently Added Questions' ?>
        </h3>

        <?php if ($recent && $recent->num_rows > 0): ?>
            <div class="question-list">
                <?php while ($q = $recent->fetch_assoc()): ?>
                    <div class="question-item">
                        <div class="q-meta">
                            <span class="badge badge-class"><?= htmlspecialchars($q['class'] ?? 'N/A') ?></span>
                            <span class="badge badge-subject"><?= htmlspecialchars($q['subject'] ?? 'N/A') ?></span>
                            <span class="correct-badge"><i class="fas fa-check"></i> Correct: <?= $q['correct_option'] ?></span>
                        </div>
                        <div class="q-text"><?= htmlspecialchars($q['question']) ?></div>
                        <div class="options-grid">
                            <div class="option-box <?= $q['correct_option'] === 'A' ? 'correct' : '' ?>">
                                <div class="opt-letter">A</div>
                                <?= htmlspecialchars($q['option_a']) ?>
                            </div>
                            <div class="option-box <?= $q['correct_option'] === 'B' ? 'correct' : '' ?>">
                                <div class="opt-letter">B</div>
                                <?= htmlspecialchars($q['option_b']) ?>
                            </div>
                            <div class="option-box <?= $q['correct_option'] === 'C' ? 'correct' : '' ?>">
                                <div class="opt-letter">C</div>
                                <?= htmlspecialchars($q['option_c']) ?>
                            </div>
                            <div class="option-box <?= $q['correct_option'] === 'D' ? 'correct' : '' ?>">
                                <div class="opt-letter">D</div>
                                <?= htmlspecialchars($q['option_d']) ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-question"></i>
                <p><?= !empty($filter_code) ? 'No questions found for this code yet.' : 'No questions added yet.' ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>