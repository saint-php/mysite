
<?php
session_start();

include "connctx.php";

$msg = "";
$msgType = "";
$results = null;
$filter_code = "";
$filter_class = "";
$filter_subject = "";
$total_students = 0;
$total_questions_count = 0;

// Create tables if not exist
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

$conn->query("CREATE TABLE IF NOT EXISTS subject_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class VARCHAR(20) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_subject (class, subject)
)");

/* ================= VIEW RESPONSES BY CODE ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view_responses'])) {
    $filter_code = trim($_POST['filter_code'] ?? '');
    
    if (empty($filter_code)) {
        $msg = "Please enter a subject code.";
        $msgType = "error";
    } else {
        // Look up code
        $lookup = $conn->prepare("SELECT class, subject FROM subject_codes WHERE code = ?");
        $lookup->bind_param("s", $filter_code);
        $lookup->execute();
        $code_result = $lookup->get_result();
        $code_data = $code_result->fetch_assoc();
        $lookup->close();
        
        if (!$code_data) {
            $msg = "Invalid subject code. Please check and try again.";
            $msgType = "error";
        } else {
            $filter_class = $code_data['class'];
            $filter_subject = $code_data['subject'];
            
            // Get all exams for this class+subject
            $exam_stmt = $conn->prepare("SELECT id FROM exams WHERE class = ? AND subject = ? ORDER BY start_time DESC");
            $exam_stmt->bind_param("ss", $filter_class, $filter_subject);
            $exam_stmt->execute();
            $exam_res = $exam_stmt->get_result();
            $exam_ids = [];
            while ($e = $exam_res->fetch_assoc()) {
                $exam_ids[] = $e['id'];
            }
            $exam_stmt->close();
            
            if (empty($exam_ids)) {
                $msg = "No exams found for <b>" . htmlspecialchars($filter_subject) . "</b> in <b>" . htmlspecialchars($filter_class) . "</b>.";
                $msgType = "error";
            } else {
                // Get all questions for these exams
                $placeholders = implode(',', array_fill(0, count($exam_ids), '?'));
                $types = str_repeat('i', count($exam_ids));
                
                $q_stmt = $conn->prepare("SELECT id, question, option_a, option_b, option_c, option_d, correct_option FROM exam_questions WHERE exam_id IN ($placeholders) ORDER BY id ASC");
                $q_stmt->bind_param($types, ...$exam_ids);
                $q_stmt->execute();
                $questions_res = $q_stmt->get_result();
                $questions_map = [];
                while ($q = $questions_res->fetch_assoc()) {
                    $questions_map[$q['id']] = $q;
                }
                $q_stmt->close();
                $total_questions_count = count($questions_map);
                
                // Get all responses for these exams
                $r_stmt = $conn->prepare(
                    "SELECT er.*, e.start_time, e.end_time 
                     FROM exam_responses er 
                     INNER JOIN exams e ON er.exam_id = e.id 
                     WHERE er.exam_id IN ($placeholders) 
                     ORDER BY er.student_reg, er.question_id"
                );
                $r_stmt->bind_param($types, ...$exam_ids);
                $r_stmt->execute();
                $results = $r_stmt->get_result();
                $r_stmt->close();
                
                // Count unique students
                $s_stmt = $conn->prepare("SELECT COUNT(DISTINCT student_reg) FROM exam_responses WHERE exam_id IN ($placeholders)");
                $s_stmt->bind_param($types, ...$exam_ids);
                $s_stmt->execute();
                $total_students = $s_stmt->get_result()->fetch_row()[0] ?? 0;
                $s_stmt->close();
                
                if ($results->num_rows === 0) {
                    $msg = "No responses found for <b>" . htmlspecialchars($filter_subject) . "</b> in <b>" . htmlspecialchars($filter_class) . "</b>.";
                    $msgType = "info";
                }
            }
        }
    }
}

// Fetch all subject codes for reference
$codes = $conn->query("SELECT code, class, subject FROM subject_codes ORDER BY class, subject");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Responses | Admin Panel</title>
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
        
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        
        .header {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white; padding: 30px; border-radius: 16px;
            margin-bottom: 25px;
        }
        .header h1 { font-size: 1.6em; }
        .header p { opacity: 0.85; margin-top: 5px; font-size: 0.95em; }
        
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
        .form-group select {
            width: 100%; padding: 12px 16px;
            border: 2px solid #e2e8f0; border-radius: 10px;
            font-size: 0.95em; transition: all 0.3s;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none; border-color: #2686e6;
            box-shadow: 0 0 0 4px rgba(38,134,230,0.1);
        }
        .code-input {
            font-family: 'Courier New', monospace;
            font-size: 1.1em; letter-spacing: 1px;
            text-transform: uppercase;
        }
        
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
        .btn-secondary { background: #e2e8f0; color: #4a5568; }
        .btn-secondary:hover { background: #cbd5e0; box-shadow: none; transform: translateY(-1px); }
        .btn-success { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .btn-success:hover { box-shadow: 0 8px 20px rgba(34,197,94,0.3); }
        .btn-export { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .btn-export:hover { box-shadow: 0 8px 20px rgba(155,89,182,0.3); }
        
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
        
        .filter-active {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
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
        .filter-active a { color: white; text-decoration: underline; font-size: 0.85em; }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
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
        
        table {
            width: 100%; border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px 15px; text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f8fafc; color: #1a2a6c;
            font-weight: 600; font-size: 0.85em;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        td { font-size: 0.9em; color: #4a5568; }
        tr:hover td { background: #f8fafc; }
        
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 50px; font-size: 0.75em;
            font-weight: 600;
        }
        .badge-correct { background: rgba(34,197,94,0.1); color: #15803d; }
        .badge-wrong { background: rgba(239,68,68,0.1); color: #b91c1c; }
        .badge-class { background: #e2e8f0; color: #4a5568; }
        .badge-subject { background: rgba(38,134,230,0.1); color: #2686e6; }
        .badge-code { background: rgba(201,162,39,0.1); color: #c9a227; }
        
        .student-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f8fafc;
            flex-wrap: wrap;
            gap: 10px;
        }
        .student-header h3 {
            color: #1a2a6c;
            font-size: 1.1em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .score-badge {
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1em;
        }
        
        .response-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 12px;
        }
        .response-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        .response-item:hover {
            border-color: #2686e6;
            transform: translateY(-2px);
        }
        .response-item .q-num {
            font-weight: 700;
            color: #1a2a6c;
            margin-bottom: 8px;
            font-size: 0.9em;
        }
        .response-item .q-text {
            font-size: 0.85em;
            color: #718096;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .answer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .answer-given {
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .empty-state {
            text-align: center; padding: 40px; color: #a0aec0;
        }
        .empty-state i { font-size: 3em; margin-bottom: 15px; display: block; }
        
        .codes-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }
        .code-chip {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85em;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .code-chip:hover {
            border-color: #2686e6;
            background: rgba(38,134,230,0.05);
        }
        .code-chip .c-code {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: #2686e6;
        }
        .code-chip .c-info {
            color: #718096;
            font-size: 0.85em;
        }
        
        @media (max-width: 768px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .response-grid { grid-template-columns: 1fr; }
            .filter-row { flex-direction: column; align-items: stretch; }
            .topbar { padding: 12px 15px; }
            .admin-name { display: none; }
            .student-header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-brand">
        <div class="icon"><i class="fas fa-chart-bar"></i></div>
        <h3>Exam Results</h3>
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
        <h1><i class="fas fa-clipboard-list"></i> View Student Responses</h1>
        <p>Enter a subject code to see all student answers for that class and subject</p>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : ($msgType === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
            <?= $msg ?>
        </div>
    <?php endif; ?>
    
    <!-- ═══ FILTER FORM ═══ -->
    <div class="card">
        <h3 class="section-title"><i class="fas fa-filter"></i> Filter by Subject Code</h3>
        
        <form method="post" class="filter-row">
            <div class="form-group">
                <label><i class="fas fa-key" style="margin-right: 5px;"></i> Subject Code</label>
                <input type="text" name="filter_code" class="code-input" 
                       placeholder="e.g., MAT-JSS1-A3B9" required
                       value="<?= htmlspecialchars($filter_code) ?>">
            </div>
            <button type="submit" name="view_responses" class="btn">
                <i class="fas fa-search"></i> View Responses
            </button>
            <a href="?" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
        
        <?php if ($codes && $codes->num_rows > 0): ?>
            <p style="margin-top: 15px; color: #718096; font-size: 0.9em;">
                <i class="fas fa-lightbulb"></i> Quick select:
            </p>
            <div class="codes-list">
                <?php while ($c = $codes->fetch_assoc()): ?>
                    <div class="code-chip" onclick="document.querySelector('input[name=filter_code]').value='<?= htmlspecialchars($c['code']) ?>'">
                        <span class="c-code"><?= htmlspecialchars($c['code']) ?></span>
                        <span class="c-info"><?= htmlspecialchars($c['subject']) ?> · <?= htmlspecialchars($c['class']) ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- ═══ RESULTS ═══ -->
    <?php if (!empty($filter_code) && !empty($filter_class) && $results && $results->num_rows > 0): ?>
        
        <div class="filter-active">
            <div class="filter-info">
                <span><i class="fas fa-key"></i> Code: <b><?= htmlspecialchars($filter_code) ?></b></span>
                <span class="badge badge-class"><?= htmlspecialchars($filter_class) ?></span>
                <span class="badge badge-subject"><?= htmlspecialchars($filter_subject) ?></span>
            </div>
            <a href="?"><i class="fas fa-times"></i> Clear Filter</a>
        </div>
        
        <div class="stats-row">
            <div class="stat-box">
                <h3><?= $total_students ?></h3>
                <span>Students</span>
            </div>
            <div class="stat-box">
                <h3><?= $total_questions_count ?></h3>
                <span>Questions</span>
            </div>
            <div class="stat-box">
                <h3><?= $results->num_rows ?></h3>
                <span>Total Responses</span>
            </div>
            <div class="stat-box">
                <h3><?= round(($results->num_rows / ($total_students * $total_questions_count)) * 100, 1) ?>%</h3>
                <span>Completion</span>
            </div>
        </div>
        
        <?php
        // Group results by student
        $student_data = [];
        $results->data_seek(0);
        while ($r = $results->fetch_assoc()) {
            $reg = $r['student_reg'];
            if (!isset($student_data[$reg])) {
                $student_data[$reg] = [];
            }
            $student_data[$reg][] = $r;
        }
        
        foreach ($student_data as $reg => $responses):
            $correct_count = 0;
            foreach ($responses as $r) {
                $qid = $r['question_id'];
                if (isset($questions_map[$qid]) && $questions_map[$qid]['correct_option'] === $r['answer']) {
                    $correct_count++;
                }
            }
            $score_pct = $total_questions_count > 0 ? round(($correct_count / $total_questions_count) * 100, 1) : 0;
        ?>
            <div class="student-card">
                <div class="student-header">
                    <h3><i class="fas fa-user-graduate"></i> <?= htmlspecialchars($reg) ?></h3>
                    <div class="score-badge">
                        <?= $correct_count ?>/<?= $total_questions_count ?> (<?= $score_pct ?>%)
                    </div>
                </div>
                
                <div class="response-grid">
                    <?php foreach ($responses as $r): 
                        $qid = $r['question_id'];
                        $q = $questions_map[$qid] ?? null;
                        $is_correct = $q && $q['correct_option'] === $r['answer'];
                    ?>
                        <div class="response-item">
                            <div class="q-num">Question #<?= array_search($qid, array_keys($questions_map)) + 1 ?></div>
                            <div class="q-text"><?= htmlspecialchars($q ? substr($q['question'], 0, 60) . '...' : 'Unknown') ?></div>
                            <div class="answer-row">
                                <span class="answer-given" style="color: <?= $is_correct ? '#15803d' : '#b91c1c' ?>">
                                    Answer: <b><?= $r['answer'] ?></b>
                                </span>
                                <?php if ($q): ?>
                                    <span class="badge <?= $is_correct ? 'badge-correct' : 'badge-wrong' ?>">
                                        <i class="fas fa-<?= $is_correct ? 'check' : 'times' ?>"></i>
                                        <?= $is_correct ? 'Correct' : 'Wrong' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($q): ?>
                                <div style="margin-top: 8px; font-size: 0.8em; color: #22c55e;">
                                    <i class="fas fa-check-circle"></i> Correct: <?= $q['correct_option'] ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        
    <?php elseif (!empty($filter_code) && $results && $results->num_rows === 0): ?>
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No responses found for this code yet. Students may not have taken the exam.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>'''
