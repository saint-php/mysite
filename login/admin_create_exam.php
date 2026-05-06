<?php
include "admin_auth.php";
include "connctx.php";

$msg = "";
$msgType = "";

$subjects = [
    "Mathematics", "English Language", "Economics", "Civic Education",
    "Christian Religious Studies", "Literature", "Government", "Biology",
    "Physics", "Chemistry", "Agricultural Science", "ICT", "Marketing",
    "Hausa", "Accounting", "Commerce", "Geography"
];

$classes = ["JSS1", "JSS2", "JSS3", "SS1A", "SS1B", "SS2A", "SS2B", "SS2C", "SS3A", "SS3B", "SS3C"];

// Create necessary tables if not exist
$conn->query("CREATE TABLE IF NOT EXISTS subject_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class VARCHAR(20) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_class_subject (class, subject)
)");

$conn->query("CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class VARCHAR(20) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    code_id INT DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_class_subject (class, subject),
    INDEX idx_time (start_time, end_time)
)");

$current_admin_id = $_SESSION['admin_id'] ?? 0;

/* ================= GENERATE SUBJECT CODE ================= */
if (isset($_POST['generate_code'])) {
    $gen_class = $_POST['gen_class'];
    $gen_subject = $_POST['gen_subject'];
    
    if (!in_array($gen_class, $classes) || !in_array($gen_subject, $subjects)) {
        $msg = "Invalid class or subject selected.";
        $msgType = "error";
    } else {
        // Check if code already exists for this class+subject
        $check = $conn->prepare("SELECT code, created_by FROM subject_codes WHERE class = ? AND subject = ?");
        $check->bind_param("ss", $gen_class, $gen_subject);
        $check->execute();
        $res = $check->get_result();
        $existing = $res->fetch_assoc();
        $check->close();
        
        if ($existing) {
            $msg = "A code already exists for <b>" . htmlspecialchars($gen_subject) . "</b> in <b>" . htmlspecialchars($gen_class) . "</b>. Code: <code>" . htmlspecialchars($existing['code']) . "</code>";
            $msgType = "error";
        } else {
            // Generate unique code: SUB-CLASS-RANDOM
            $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $gen_subject), 0, 3));
            $random = strtoupper(substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 4));
            $new_code = $prefix . "-" . $gen_class . "-" . $random;
            
            $stmt = $conn->prepare("INSERT INTO subject_codes (class, subject, code, created_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $gen_class, $gen_subject, $new_code, $current_admin_id);
            if ($stmt->execute()) {
                $msg = "Code generated successfully! <b>" . htmlspecialchars($gen_subject) . "</b> in <b>" . htmlspecialchars($gen_class) . "</b> = <code>" . htmlspecialchars($new_code) . "</code>";
                $msgType = "success";
            } else {
                $msg = "Failed to generate code.";
                $msgType = "error";
            }
            $stmt->close();
        }
    }
}

/* ================= CREATE EXAM ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_exam'])) {
    $exam_code = trim($_POST['exam_code'] ?? '');
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    
    if (empty($exam_code)) {
        $msg = "Please enter the subject code.";
        $msgType = "error";
    } elseif ($start >= $end) {
        $msg = "End time must be after start time.";
        $msgType = "error";
    } else {
        // Look up code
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
            
            // Check for overlapping exams
            $overlap = $conn->prepare(
                "SELECT id FROM exams 
                 WHERE class = ? AND subject = ? 
                 AND ((start_time <= ? AND end_time > ?) OR (start_time < ? AND end_time >= ?) OR (start_time >= ? AND end_time <= ?))"
            );
            $overlap->bind_param("ssssssss", $class, $subject, $end, $start, $end, $start, $start, $end);
            $overlap->execute();
            $overlap_res = $overlap->get_result();
            $overlap->close();
            
            if ($overlap_res->num_rows > 0) {
                $msg = "An overlapping exam already exists for <b>" . htmlspecialchars($subject) . "</b> in <b>" . htmlspecialchars($class) . "</b> at this time.";
                $msgType = "error";
            } else {
                $stmt = $conn->prepare("INSERT INTO exams (class, subject, start_time, end_time, created_by) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssi", $class, $subject, $start, $end, $current_admin_id);
                if ($stmt->execute()) {
                    $msg = "Exam created successfully for <b>" . htmlspecialchars($subject) . "</b> in <b>" . htmlspecialchars($class) . "</b>!";
                    $msgType = "success";
                } else {
                    $msg = "Failed to create exam.";
                    $msgType = "error";
                }
                $stmt->close();
            }
        }
    }
}

// Fetch existing exams (NO JOIN with admins table)
$exams = $conn->query("SELECT * FROM exams ORDER BY start_time DESC LIMIT 50");

// Fetch existing subject codes (NO JOIN with admins table)
$codes = $conn->query("SELECT * FROM subject_codes ORDER BY class, subject");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exam | Admin Panel</title>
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
        
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        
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
        
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .btn {
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            color: white; border: none; padding: 14px 30px;
            border-radius: 10px; font-weight: 700;
            cursor: pointer; display: inline-flex;
            align-items: center; gap: 10px;
            transition: all 0.3s; font-size: 0.95em;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(38,134,230,0.3); }
        
        .btn-secondary {
            background: #e2e8f0; color: #4a5568;
        }
        .btn-secondary:hover { background: #cbd5e0; box-shadow: none; }
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }
        .btn-success:hover { box-shadow: 0 8px 20px rgba(34,197,94,0.3); }
        
        .alert {
            padding: 14px 18px; border-radius: 10px;
            margin-bottom: 20px; display: flex;
            align-items: center; gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,0.1); color: #15803d; }
        .alert-error { background: rgba(239,68,68,0.1); color: #b91c1c; }
        .alert-info { background: rgba(38,134,230,0.1); color: #1d4ed8; }
        
        .code-display {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white; padding: 20px; border-radius: 12px;
            text-align: center; margin: 15px 0;
        }
        .code-display code {
            font-size: 1.8em; font-weight: 700;
            letter-spacing: 2px; background: rgba(255,255,255,0.15);
            padding: 8px 20px; border-radius: 8px;
            display: inline-block; margin-top: 10px;
        }
        
        .section-title {
            color: #1a2a6c; font-size: 1.2em;
            margin-bottom: 20px; display: flex;
            align-items: center; gap: 10px;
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
        .badge-code { background: rgba(38,134,230,0.1); color: #2686e6; }
        .badge-class { background: #e2e8f0; color: #4a5568; }
        
        .empty-state {
            text-align: center; padding: 40px; color: #a0aec0;
        }
        .empty-state i { font-size: 3em; margin-bottom: 15px; display: block; }
        
        .tabs {
            display: flex; gap: 5px; margin-bottom: 20px;
            background: #e2e8f0; padding: 5px;
            border-radius: 12px; width: fit-content;
        }
        .tab-btn {
            padding: 10px 20px; border: none;
            background: transparent; border-radius: 8px;
            cursor: pointer; font-weight: 600; color: #4a5568;
            transition: all 0.3s;
        }
        .tab-btn.active {
            background: white; color: #2686e6;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .code-input {
            font-family: 'Courier New', monospace;
            font-size: 1.1em; letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        @media (max-width: 768px) {
            .row { grid-template-columns: 1fr; }
            .topbar { padding: 12px 15px; }
            .admin-name { display: none; }
            table { font-size: 0.85em; }
            th, td { padding: 8px 10px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-brand">
        <div class="icon"><i class="fas fa-graduation-cap"></i></div>
        <h3>Exam Manager</h3>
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
        <h1><i class="fas fa-plus-circle"></i> Exam Management</h1>
        <p>Generate subject codes and schedule examinations</p>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : ($msgType === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
            <?= $msg ?>
        </div>
    <?php endif; ?>
    
    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('create')">
            <i class="fas fa-calendar-plus"></i> Create Exam
        </button>
        <button class="tab-btn" onclick="switchTab('generate')">
            <i class="fas fa-key"></i> Generate Code
        </button>
        <button class="tab-btn" onclick="switchTab('codes')">
            <i class="fas fa-list"></i> Subject Codes
        </button>
        <button class="tab-btn" onclick="switchTab('exams')">
            <i class="fas fa-history"></i> Exam History
        </button>
    </div>
    
    <!-- ═══ TAB: CREATE EXAM ═══ -->
    <div id="tab-create" class="tab-content active">
        <div class="card">
            <h3 class="section-title"><i class="fas fa-calendar-plus"></i> Schedule New Exam</h3>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                Enter the subject code to auto-fill the class and subject. No need to select them manually.
            </div>
            
            <form method="post">
                <div class="form-group">
                    <label><i class="fas fa-key" style="margin-right: 5px;"></i> Subject Code</label>
                    <input type="text" name="exam_code" class="code-input" placeholder="e.g., MAT-JSS1-A3B9" required>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label><i class="fas fa-clock" style="margin-right: 5px;"></i> Start Time</label>
                        <input type="datetime-local" name="start_time" id="startTime" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-clock" style="margin-right: 5px;"></i> End Time</label>
                        <input type="datetime-local" name="end_time" id="endTime" required>
                    </div>
                </div>
                
                <button type="submit" name="create_exam" class="btn">
                    <i class="fas fa-plus"></i> Create Exam
                </button>
            </form>
        </div>
    </div>
    
    <!-- ═══ TAB: GENERATE CODE ═══ -->
    <div id="tab-generate" class="tab-content">
        <div class="card">
            <h3 class="section-title"><i class="fas fa-key"></i> Generate Subject Code</h3>
            
            <div class="alert alert-info">
                <i class="fas fa-lightbulb"></i>
                Each class + subject combination can only have ONE unique code. Once generated, all admins use this code to schedule exams.
            </div>
            
            <form method="post">
                <div class="row">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="gen_class" required>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c ?>"><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select name="gen_subject" required>
                            <?php foreach ($subjects as $s): ?>
                                <option value="<?= $s ?>"><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="generate_code" class="btn btn-success">
                    <i class="fas fa-magic"></i> Generate Unique Code
                </button>
            </form>
        </div>
    </div>
    
    <!-- ═══ TAB: SUBJECT CODES ═══ -->
    <div id="tab-codes" class="tab-content">
        <div class="card">
            <h3 class="section-title"><i class="fas fa-list"></i> All Subject Codes</h3>
            
            <?php if ($codes && $codes->num_rows > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($c = $codes->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge badge-code"><?= htmlspecialchars($c['code']) ?></span></td>
                                    <td><span class="badge badge-class"><?= htmlspecialchars($c['class']) ?></span></td>
                                    <td><?= htmlspecialchars($c['subject']) ?></td>
                                    <td><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-key"></i>
                    <p>No subject codes generated yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- ═══ TAB: EXAM HISTORY ═══ -->
    <div id="tab-exams" class="tab-content">
        <div class="card">
            <h3 class="section-title"><i class="fas fa-history"></i> Scheduled Exams</h3>
            
            <?php if ($exams && $exams->num_rows > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($e = $exams->fetch_assoc()): 
                                $now = time();
                                $start = strtotime($e['start_time']);
                                $end_t = strtotime($e['end_time']);
                                if ($now < $start) {
                                    $status = '<span class="badge" style="background:rgba(38,134,230,0.1);color:#2686e6;">Upcoming</span>';
                                } elseif ($now >= $start && $now <= $end_t) {
                                    $status = '<span class="badge" style="background:rgba(34,197,94,0.1);color:#16a34a;">Ongoing</span>';
                                } else {
                                    $status = '<span class="badge" style="background:#e2e8f0;color:#718096;">Completed</span>';
                                }
                            ?>
                                <tr>
                                    <td><span class="badge badge-class"><?= htmlspecialchars($e['class']) ?></span></td>
                                    <td><?= htmlspecialchars($e['subject']) ?></td>
                                    <td><?= date('M j, Y g:i A', $start) ?></td>
                                    <td><?= date('M j, Y g:i A', $end_t) ?></td>
                                    <td><?= $status ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No exams scheduled yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Tab switching
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tabName).classList.add('active');
    event.target.classList.add('active');
}

// Auto-set min end time based on start time
document.getElementById('startTime').addEventListener('change', function() {
    const endInput = document.getElementById('endTime');
    endInput.min = this.value;
    if (endInput.value && endInput.value <= this.value) {
        endInput.value = '';
    }
});

// Set default start time to now (rounded to next hour)
const now = new Date();
now.setMinutes(0, 0, 0);
now.setHours(now.getHours() + 1);
const iso = now.toISOString().slice(0, 16);
document.getElementById('startTime').value = iso;
document.getElementById('endTime').min = iso;
</script>

</body>
</html>'''

