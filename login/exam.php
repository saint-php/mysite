<?php
session_start();
include "connctx.php";

if (!isset($_SESSION['exam_id'], $_SESSION['reg_no'])) {
    header("Location: start_exam.php");
    exit;
}

$examId = $_SESSION['exam_id'];
$regNo  = $_SESSION['reg_no'];

/* Get student class */
$stuStmt = $conn->prepare("SELECT class FROM info_user WHERE reg_no = ?");
$stuStmt->bind_param("s", $regNo);
$stuStmt->execute();
$student = $stuStmt->get_result()->fetch_assoc();

if (!$student) {
    session_destroy();
    die("Student record not found.");
}

$studentClass = $student['class'];

/* Get exam details */
$examStmt = $conn->prepare(
    "SELECT class, subject, start_time, end_time 
     FROM exams WHERE id = ?"
);
$examStmt->bind_param("i", $examId);
$examStmt->execute();
$exam = $examStmt->get_result()->fetch_assoc();

if (!$exam) {
    session_destroy();
    die("Exam not found.");
}

$examEndTime = strtotime($exam['end_time']);
$examStartTime = strtotime($exam['start_time']);

/* CLASS CHECK */
if ($exam['class'] !== $studentClass) {
    session_destroy();
    die("This exam is not meant for your class.");
}

/* TIME CHECK */
$now = time();
if ($now < $examStartTime || $now > $examEndTime) {
    session_destroy();
    die("Exam is not active.");
}

/* Fetch questions */
$qStmt = $conn->prepare("SELECT * FROM exam_questions WHERE exam_id = ? ORDER BY id ASC");
$qStmt->bind_param("i", $examId);
$qStmt->execute();
$questions = $qStmt->get_result();

if ($questions->num_rows === 0) {
    die("Questions for <b>" . htmlspecialchars($exam['subject']) . "</b> have not been set yet.");
}

// Store questions in array for JS
$questionsArray = [];
while ($q = $questions->fetch_assoc()) {
    $questionsArray[] = $q;
}
$totalQuestions = count($questionsArray);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($exam['subject']) ?> Exam | CBT Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --primary: #1a2a6c;
            --primary-light: #2686e6;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-100: #f8fafc;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e0;
            --gray-600: #718096;
            --gray-800: #2d3748;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f8ff;
            color: var(--gray-800);
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            overflow-x: hidden;
        }
        
        /* ═══ TOP BAR ═══ */
        .top-bar {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.15);
        }
        .top-bar .exam-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .top-bar .exam-info h2 {
            font-size: 1.1em;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .top-bar .exam-info .meta {
            font-size: 0.8em;
            opacity: 0.85;
            display: flex;
            gap: 15px;
        }
        
        /* ═══ TIMER ═══ */
        .timer-box {
            background: rgba(255,255,255,0.15);
            padding: 8px 18px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.1em;
            backdrop-filter: blur(10px);
        }
        .timer-box i { font-size: 1.2em; }
        .timer-box.warning { background: rgba(245,158,11,0.3); animation: pulse 1s infinite; }
        .timer-box.danger { background: rgba(239,68,68,0.3); animation: pulse 0.5s infinite; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* ═══ MAIN LAYOUT ═══ */
        .exam-layout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            max-width: 1400px;
            margin: 80px auto 20px;
            padding: 0 20px;
        }
        
        /* ═══ QUESTION AREA ═══ */
        .question-area {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            min-height: 500px;
        }
        
        .progress-bar {
            width: 100%;
            height: 6px;
            background: var(--gray-200);
            border-radius: 3px;
            margin-bottom: 25px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-light), var(--success));
            border-radius: 3px;
            transition: width 0.5s ease;
            width: 0%;
        }
        
        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-100);
        }
        .question-number {
            font-size: 1.2em;
            font-weight: 700;
            color: var(--primary);
        }
        .question-status {
            display: flex;
            gap: 10px;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-answered { background: rgba(34,197,94,0.1); color: var(--success); }
        .status-review { background: rgba(245,158,11,0.1); color: var(--warning); }
        .status-unanswered { background: var(--gray-200); color: var(--gray-600); }
        
        .question-text {
            font-size: 1.15em;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .options-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .option-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        .option-item:hover {
            border-color: var(--primary-light);
            background: rgba(38,134,230,0.03);
            transform: translateX(5px);
        }
        .option-item.selected {
            border-color: var(--primary-light);
            background: rgba(38,134,230,0.08);
        }
        .option-letter {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9em;
            flex-shrink: 0;
            transition: all 0.3s;
        }
        .opt-a { background: rgba(239,68,68,0.1); color: #ef4444; }
        .opt-b { background: rgba(34,197,94,0.1); color: #22c55e; }
        .opt-c { background: rgba(245,158,11,0.1); color: #f59e0b; }
        .opt-d { background: rgba(155,89,182,0.1); color: #9b59b6; }
        .option-item.selected .opt-a { background: #ef4444; color: white; }
        .option-item.selected .opt-b { background: #22c55e; color: white; }
        .option-item.selected .opt-c { background: #f59e0b; color: white; }
        .option-item.selected .opt-d { background: #9b59b6; color: white; }
        .option-text {
            font-size: 1em;
            color: var(--gray-800);
        }
        .option-item input[type="radio"] {
            display: none;
        }
        
        /* ═══ NAVIGATION BUTTONS ═══ */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--gray-100);
        }
        .nav-btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            font-size: 0.95em;
        }
        .nav-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        .btn-prev {
            background: var(--gray-200);
            color: var(--gray-800);
        }
        .btn-prev:hover:not(:disabled) {
            background: var(--gray-300);
            transform: translateX(-3px);
        }
        .btn-review {
            background: rgba(245,158,11,0.1);
            color: var(--warning);
            border: 2px solid var(--warning);
        }
        .btn-review:hover {
            background: rgba(245,158,11,0.2);
        }
        .btn-review.active {
            background: var(--warning);
            color: white;
        }
        .btn-next {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
        }
        .btn-next:hover:not(:disabled) {
            transform: translateX(3px);
            box-shadow: 0 4px 15px rgba(38,134,230,0.3);
        }
        
        /* ═══ SIDEBAR ═══ */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .palette-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .palette-card h3 {
            font-size: 1em;
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .palette-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }
        .palette-btn {
            width: 100%;
            aspect-ratio: 1;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9em;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
            color: var(--gray-600);
        }
        .palette-btn:hover {
            border-color: var(--primary-light);
            transform: scale(1.1);
        }
        .palette-btn.current {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 10px rgba(26,42,108,0.3);
        }
        .palette-btn.answered {
            border-color: var(--success);
            background: rgba(34,197,94,0.1);
            color: var(--success);
        }
        .palette-btn.review {
            border-color: var(--warning);
            background: rgba(245,158,11,0.1);
            color: var(--warning);
        }
        .palette-btn.answered.review {
            background: linear-gradient(135deg, rgba(34,197,94,0.1), rgba(245,158,11,0.1));
            color: var(--gray-800);
        }
        
        .legend {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 15px;
            font-size: 0.8em;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-600);
        }
        .legend-dot {
            width: 14px; height: 14px;
            border-radius: 4px;
            border: 2px solid;
        }
        
        .submit-section {
            margin-top: 10px;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--success), #16a34a);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(34,197,94,0.3);
        }
        
        .summary-card {
            background: linear-gradient(135deg, var(--gray-100), white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .summary-card h3 {
            font-size: 1em;
            color: var(--primary);
            margin-bottom: 15px;
        }
        .summary-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 10px;
        }
        .stat-item .number {
            font-size: 1.5em;
            font-weight: 700;
            color: var(--primary);
        }
        .stat-item .label {
            font-size: 0.75em;
            color: var(--gray-600);
        }
        
        /* ═══ MODAL ═══ */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal h2 {
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .modal-body {
            color: var(--gray-600);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .modal-btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }
        .modal-btn-cancel {
            background: var(--gray-200);
            color: var(--gray-800);
        }
        .modal-btn-confirm {
            background: linear-gradient(135deg, var(--success), #16a34a);
            color: white;
        }
        
        /* ═══ FULLSCREEN WARNING ═══ */
        .fullscreen-warning {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: var(--primary);
            z-index: 3000;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            text-align: center;
            padding: 40px;
        }
        .fullscreen-warning.active { display: flex; }
        .fullscreen-warning i {
            font-size: 4em;
            margin-bottom: 20px;
        }
        .fullscreen-warning h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        .fullscreen-warning p {
            opacity: 0.8;
            max-width: 400px;
        }
        
        /* ═══ RESPONSIVE ═══ */
        @media (max-width: 900px) {
            .exam-layout {
                grid-template-columns: 1fr;
                margin-top: 70px;
            }
            .sidebar {
                order: -1;
            }
            .palette-grid {
                grid-template-columns: repeat(10, 1fr);
            }
            .top-bar .exam-info h2 {
                font-size: 0.9em;
            }
            .top-bar .exam-info .meta {
                display: none;
            }
        }
        
        @media (max-width: 600px) {
            .question-area { padding: 20px; }
            .question-text { font-size: 1em; }
            .nav-buttons { flex-wrap: wrap; gap: 10px; }
            .nav-btn { padding: 10px 16px; font-size: 0.85em; }
            .palette-grid { grid-template-columns: repeat(7, 1fr); }
        }
    </style>
</head>
<body oncontextmenu="return false;">

<!-- Fullscreen Warning -->
<div class="fullscreen-warning" id="fsWarning">
    <i class="fas fa-expand"></i>
    <h2>Enter Full Screen Mode</h2>
    <p>Click anywhere to enter full screen and begin your exam. Do not exit full screen during the exam.</p>
</div>

<!-- Top Bar -->
<div class="top-bar">
    <div class="exam-info">
        <h2><i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($exam['subject']) ?></h2>
        <div class="meta">
            <span><i class="fas fa-users"></i> <?= htmlspecialchars($studentClass) ?></span>
            <span><i class="fas fa-list-ol"></i> <?= $totalQuestions ?> Questions</span>
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($regNo) ?></span>
        </div>
    </div>
    <div class="timer-box" id="timerBox">
        <i class="fas fa-clock"></i>
        <span id="timeDisplay">--:--:--</span>
    </div>
</div>

<!-- Main Layout -->
<div class="exam-layout">
    <!-- Question Area -->
    <div class="question-area">
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
        
        <div class="question-header">
            <div class="question-number">
                Question <span id="currentNum">1</span> of <?= $totalQuestions ?>
            </div>
            <div class="question-status">
                <span class="status-badge status-unanswered" id="statusBadge">
                    <i class="fas fa-circle"></i> Not Answered
                </span>
            </div>
        </div>
        
        <div class="question-text" id="questionText">
            Loading question...
        </div>
        
        <div class="options-list" id="optionsList">
            <!-- Options injected by JS -->
        </div>
        
        <div class="nav-buttons">
            <button class="nav-btn btn-prev" id="btnPrev" onclick="goPrev()">
                <i class="fas fa-chevron-left"></i> Previous
            </button>
            <button class="nav-btn btn-review" id="btnReview" onclick="toggleReview()">
                <i class="fas fa-flag"></i> Mark for Review
            </button>
            <button class="nav-btn btn-next" id="btnNext" onclick="goNext()">
                Next <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="palette-card">
            <h3><i class="fas fa-th"></i> Question Palette</h3>
            <div class="palette-grid" id="paletteGrid">
                <?php for ($i = 1; $i <= $totalQuestions; $i++): ?>
                    <button class="palette-btn" id="pal<?= $i ?>" onclick="goToQuestion(<?= $i - 1 ?>)"><?= $i ?></button>
                <?php endfor; ?>
            </div>
            <div class="legend">
                <div class="legend-item">
                    <div class="legend-dot" style="border-color: var(--success); background: rgba(34,197,94,0.1);"></div>
                    <span>Answered</span>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="border-color: var(--warning); background: rgba(245,158,11,0.1);"></div>
                    <span>Marked for Review</span>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="border-color: var(--gray-300); background: white;"></div>
                    <span>Not Answered</span>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="border-color: var(--primary); background: var(--primary);"></div>
                    <span>Current</span>
                </div>
            </div>
        </div>
        
        <div class="summary-card">
            <h3><i class="fas fa-chart-pie"></i> Exam Summary</h3>
            <div class="summary-stats">
                <div class="stat-item">
                    <div class="number" id="statAnswered">0</div>
                    <div class="label">Answered</div>
                </div>
                <div class="stat-item">
                    <div class="number" id="statReview">0</div>
                    <div class="label">For Review</div>
                </div>
                <div class="stat-item">
                    <div class="number" id="statUnanswered"><?= $totalQuestions ?></div>
                    <div class="label">Unanswered</div>
                </div>
                <div class="stat-item">
                    <div class="number" id="statTotal"><?= $totalQuestions ?></div>
                    <div class="label">Total</div>
                </div>
            </div>
        </div>
        
        <div class="submit-section">
            <button class="btn-submit" onclick="showSubmitModal()">
                <i class="fas fa-paper-plane"></i> Submit Exam
            </button>
        </div>
    </div>
</div>

<!-- Submit Modal -->
<div class="modal-overlay" id="submitModal">
    <div class="modal">
        <h2><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Submit Exam?</h2>
        <div class="modal-body">
            <p>You are about to submit your exam. Please review your answers:</p>
            <ul style="margin: 15px 0; padding-left: 20px;">
                <li><b id="modalAnswered">0</b> questions answered</li>
                <li><b id="modalUnanswered">0</b> questions unanswered</li>
                <li><b id="modalReview">0</b> marked for review</li>
            </ul>
            <p style="color: var(--danger); font-weight: 600;">Once submitted, you cannot change your answers.</p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-cancel" onclick="hideModal()">Continue Exam</button>
            <button class="modal-btn modal-btn-confirm" onclick="submitExam()">
                <i class="fas fa-check"></i> Yes, Submit
            </button>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form id="examForm" method="post" action="submit_exam.php" style="display: none;">
    <?php foreach ($questionsArray as $q): ?>
        <input type="hidden" name="ans_<?= $q['id'] ?>" id="input_<?= $q['id'] ?>" value="">
    <?php endforeach; ?>
</form>

<script>
// ═══ EXAM DATA ═══
const questions = <?= json_encode($questionsArray) ?>;
const totalQuestions = questions.length;
const examEndTime = <?= $examEndTime ?> * 1000;

// ═══ STATE ═══
let currentIndex = 0;
const answers = {};      // question_id -> "A"/"B"/"C"/"D"
const reviewFlags = {};  // question_index -> true/false
const visited = {};      // question_index -> true/false

// ═══ INITIALIZE ═══
function init() {
    visited[0] = true;
    renderQuestion();
    updatePalette();
    updateStats();
    updateProgress();
    startTimer();
    setupKeyboard();
}

// ═══ RENDER QUESTION ═══
function renderQuestion() {
    const q = questions[currentIndex];
    
    document.getElementById('currentNum').textContent = currentIndex + 1;
    document.getElementById('questionText').textContent = q.question;
    
    const optionsList = document.getElementById('optionsList');
    optionsList.innerHTML = '';
    
    const options = [
        { letter: 'A', text: q.option_a, class: 'opt-a' },
        { letter: 'B', text: q.option_b, class: 'opt-b' },
        { letter: 'C', text: q.option_c, class: 'opt-c' },
        { letter: 'D', text: q.option_d, class: 'opt-d' }
    ];
    
    options.forEach(opt => {
        const isSelected = answers[q.id] === opt.letter;
        const div = document.createElement('div');
        div.className = 'option-item' + (isSelected ? ' selected' : '');
        div.onclick = () => selectOption(q.id, opt.letter);
        div.innerHTML = `
            <input type="radio" name="q_${q.id}" value="${opt.letter}" ${isSelected ? 'checked' : ''}>
            <div class="option-letter ${opt.class}">${opt.letter}</div>
            <div class="option-text">${escapeHtml(opt.text)}</div>
        `;
        optionsList.appendChild(div);
    });
    
    // Update status badge
    const badge = document.getElementById('statusBadge');
    if (answers[q.id]) {
        badge.className = 'status-badge status-answered';
        badge.innerHTML = '<i class="fas fa-check-circle"></i> Answered';
    } else if (reviewFlags[currentIndex]) {
        badge.className = 'status-badge status-review';
        badge.innerHTML = '<i class="fas fa-flag"></i> Marked for Review';
    } else {
        badge.className = 'status-badge status-unanswered';
        badge.innerHTML = '<i class="fas fa-circle"></i> Not Answered';
    }
    
    // Update nav buttons
    document.getElementById('btnPrev').disabled = currentIndex === 0;
    document.getElementById('btnNext').disabled = currentIndex === totalQuestions - 1;
    
    // Update review button
    const reviewBtn = document.getElementById('btnReview');
    if (reviewFlags[currentIndex]) {
        reviewBtn.classList.add('active');
        reviewBtn.innerHTML = '<i class="fas fa-flag"></i> Unmark Review';
    } else {
        reviewBtn.classList.remove('active');
        reviewBtn.innerHTML = '<i class="fas fa-flag"></i> Mark for Review';
    }
    
    updatePalette();
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ═══ OPTION SELECTION ═══
function selectOption(questionId, letter) {
    answers[questionId] = letter;
    document.getElementById('input_' + questionId).value = letter;
    renderQuestion();
    updateStats();
    updateProgress();
}

// ═══ NAVIGATION ═══
function goNext() {
    if (currentIndex < totalQuestions - 1) {
        currentIndex++;
        visited[currentIndex] = true;
        renderQuestion();
    }
}

function goPrev() {
    if (currentIndex > 0) {
        currentIndex--;
        visited[currentIndex] = true;
        renderQuestion();
    }
}

function goToQuestion(index) {
    currentIndex = index;
    visited[index] = true;
    renderQuestion();
}

// ═══ REVIEW ═══
function toggleReview() {
    reviewFlags[currentIndex] = !reviewFlags[currentIndex];
    renderQuestion();
    updateStats();
}

// ═══ PALETTE UPDATE ═══
function updatePalette() {
    for (let i = 0; i < totalQuestions; i++) {
        const btn = document.getElementById('pal' + (i + 1));
        const q = questions[i];
        btn.className = 'palette-btn';
        
        if (i === currentIndex) {
            btn.classList.add('current');
        }
        if (answers[q.id]) {
            btn.classList.add('answered');
        }
        if (reviewFlags[i]) {
            btn.classList.add('review');
        }
    }
}

// ═══ STATS ═══
function updateStats() {
    let answered = 0, review = 0, unanswered = 0;
    for (let i = 0; i < totalQuestions; i++) {
        const q = questions[i];
        if (answers[q.id]) answered++;
        else if (reviewFlags[i]) review++;
        else unanswered++;
    }
    document.getElementById('statAnswered').textContent = answered;
    document.getElementById('statReview').textContent = review;
    document.getElementById('statUnanswered').textContent = unanswered;
}

// ═══ PROGRESS BAR ═══
function updateProgress() {
    const answered = Object.keys(answers).length;
    const pct = (answered / totalQuestions) * 100;
    document.getElementById('progressFill').style.width = pct + '%';
}

// ═══ TIMER ═══
function startTimer() {
    const timerBox = document.getElementById('timerBox');
    const timeDisplay = document.getElementById('timeDisplay');
    
    function update() {
        const now = new Date().getTime();
        const distance = examEndTime - now;
        
        if (distance <= 0) {
            alert("Time is up! Your exam will be submitted automatically.");
            submitExam();
            return;
        }
        
        const hours = Math.floor(distance / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        timeDisplay.textContent = 
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
        
        // Visual warnings
        timerBox.classList.remove('warning', 'danger');
        if (distance < 300000) { // < 5 minutes
            timerBox.classList.add('danger');
        } else if (distance < 600000) { // < 10 minutes
            timerBox.classList.add('warning');
        }
    }
    
    update();
    setInterval(update, 1000);
}

// ═══ SUBMIT MODAL ═══
function showSubmitModal() {
    let answered = 0, unanswered = 0, review = 0;
    for (let i = 0; i < totalQuestions; i++) {
        const q = questions[i];
        if (answers[q.id]) answered++;
        else if (reviewFlags[i]) review++;
        else unanswered++;
    }
    
    document.getElementById('modalAnswered').textContent = answered;
    document.getElementById('modalUnanswered').textContent = unanswered;
    document.getElementById('modalReview').textContent = review;
    document.getElementById('submitModal').classList.add('active');
}

function hideModal() {
    document.getElementById('submitModal').classList.remove('active');
}

function submitExam() {
    document.getElementById('examForm').submit();
}

// ═══ KEYBOARD NAVIGATION ═══
function setupKeyboard() {
    document.addEventListener('keydown', function(e) {
        // Prevent default for exam shortcuts
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            e.preventDefault();
        }
        
        switch(e.key) {
            case 'ArrowRight':
            case 'n':
            case 'N':
                goNext();
                break;
            case 'ArrowLeft':
            case 'p':
            case 'P':
                goPrev();
                break;
            case 'r':
            case 'R':
                toggleReview();
                break;
            case '1': selectOption(questions[currentIndex].id, 'A'); break;
            case '2': selectOption(questions[currentIndex].id, 'B'); break;
            case '3': selectOption(questions[currentIndex].id, 'C'); break;
            case '4': selectOption(questions[currentIndex].id, 'D'); break;
        }
    });
}

// ═══ SECURITY ═══
// Disable copy/paste/cut
document.addEventListener('copy', e => e.preventDefault());
document.addEventListener('paste', e => e.preventDefault());
document.addEventListener('cut', e => e.preventDefault());

// Block dev tools shortcuts
document.onkeydown = function(e) {
    if (e.keyCode == 123 || 
        (e.ctrlKey && (e.shiftKey && (e.keyCode == 73 || e.keyCode == 74) || e.keyCode == 85)) ||
        (e.ctrlKey && e.keyCode == 83)) { // Ctrl+S
        e.preventDefault();
        return false;
    }
};

// Tab switch detection
let warningCount = 0;
let blurTime = null;

window.onblur = function() {
    blurTime = new Date().getTime();
};

window.onfocus = function() {
    if (blurTime) {
        const awayTime = new Date().getTime() - blurTime;
        if (awayTime > 1000) { // Away for more than 1 second
            warningCount++;
            if (warningCount >= 3) {
                alert("Maximum warnings reached (3/3). Exam auto-submitting due to leaving the page.");
                submitExam();
            } else {
                alert("WARNING " + warningCount + "/3: Do not leave this page or switch tabs! The exam will be submitted automatically after 3 warnings.");
            }
        }
        blurTime = null;
    }
};

// Fullscreen management
const fsWarning = document.getElementById('fsWarning');

function launchFullScreen() {
    const elem = document.documentElement;
    if (elem.requestFullscreen) {
        elem.requestFullscreen();
    } else if (elem.mozRequestFullScreen) {
        elem.mozRequestFullScreen();
    } else if (elem.webkitRequestFullscreen) {
        elem.webkitRequestFullscreen();
    } else if (elem.msRequestFullscreen) {
        elem.msRequestFullscreen();
    }
}

function exitHandler() {
    if (!document.fullscreenElement && 
        !document.webkitIsFullScreen && 
        !document.mozFullScreen && 
        !document.msFullscreenElement) {
        fsWarning.classList.add('active');
    }
}

// Show fullscreen warning on load, hide when entering
fsWarning.classList.add('active');
fsWarning.addEventListener('click', function() {
    launchFullScreen();
    fsWarning.classList.remove('active');
});

document.addEventListener('fullscreenchange', exitHandler);
document.addEventListener('webkitfullscreenchange', exitHandler);
document.addEventListener('mozfullscreenchange', exitHandler);
document.addEventListener('MSFullscreenChange', exitHandler);

// Prevent back button
history.pushState(null, null, location.href);
window.onpopstate = function() {
    history.pushState(null, null, location.href);
    alert("Navigation is disabled during the exam.");
};

// Initialize
init();
</script>

</body>
</html>'''

