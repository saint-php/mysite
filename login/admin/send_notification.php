
<?php
session_start();
 include '../../header.php'; 
// Database Connection
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$msgType = "";

/* ================= AUTHENTICATION LOGIC ================= */

$auth_error = "";
$is_logged_in = false;
$debug_info = "";

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Login handler
if (isset($_POST['admin_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $auth_error = "Please enter both username and password.";
    } else {
        // Check if admins table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'admins'");
        if ($table_check->num_rows === 0) {
            $auth_error = "System not initialized. Please run setup first.";
        } else {
            $stmt = $conn->prepare("SELECT id, name, username, password FROM admins WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();
            
            if (!$admin) {
                $auth_error = "Username not found.";
            } else {
                if (password_verify($password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit();
                } else {
                    $auth_error = "Incorrect password.";
                }
            }
        }
    }
}

// Check if admin is logged in
if (isset($_SESSION['admin_id'])) {
    $stmt = $conn->prepare("SELECT id, name, username FROM admins WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_admin = $result->fetch_assoc();
    $stmt->close();
    
    if ($current_admin) {
        $is_logged_in = true;
        $_SESSION['admin_name'] = $current_admin['name'];
    } else {
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

/* ================= SETUP HANDLER (One-time) ================= */
if (isset($_POST['setup_admin'])) {
    $setup_name = trim($_POST['setup_name']);
    $setup_user = trim($_POST['setup_username']);
    $setup_pass = $_POST['setup_password'];
    $setup_pass_confirm = $_POST['setup_password_confirm'];
    
    if ($setup_pass !== $setup_pass_confirm) {
        $auth_error = "Passwords do not match.";
    } elseif (strlen($setup_pass) < 6) {
        $auth_error = "Password must be at least 6 characters.";
    } else {
        // Create admins table if not exists
        $conn->query("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $hash = password_hash($setup_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admins (name, username, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $setup_name, $setup_user, $hash);
        
        if ($stmt->execute()) {
            $msg = "Admin account created! Please login.";
            $msgType = "success";
        } else {
            $auth_error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

/* ================= NOTIFICATION LOGIC (Protected) ================= */

if ($is_logged_in && isset($_POST['send_notification'])) {
    $title = trim($_POST['title']);
    $message = trim($_POST['message']);
    $type = $_POST['type'];
    $target_audience = $_POST['target_audience'];
    
    // Handle target_id based on target_audience type
    $target_id = null;
    if ($target_audience === 'class_level') {
        $target_id = !empty($_POST['class_level']) ? trim($_POST['class_level']) : null;
    } elseif ($target_audience !== 'all') {
        $target_id = !empty($_POST['target_id']) ? trim($_POST['target_id']) : null;
    }
    
    $sender_id = $_SESSION['admin_id'];
    
    // Create notifications table if not exists (updated enum for target_audience)
    $conn->query("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        type ENUM('general', 'exam', 'payment', 'academic', 'urgent') DEFAULT 'general',
        target_audience ENUM('all', 'specific_student', 'specific_class', 'class_level') DEFAULT 'all',
        target_id VARCHAR(50) DEFAULT NULL,
        sender_id INT NOT NULL,
        sender_role ENUM('admin', 'staff') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME DEFAULT NULL,
        INDEX idx_target (target_audience, target_id),
        INDEX idx_created (created_at)
    )");
    
    $stmt = $conn->prepare("INSERT INTO notifications (title, message, type, target_audience, target_id, sender_id, sender_role) VALUES (?, ?, ?, ?, ?, ?, 'admin')");
    $stmt->bind_param("sssssi", $title, $message, $type, $target_audience, $target_id, $sender_id);
    
    if ($stmt->execute()) {
        $msg = "Notification sent successfully!";
        $msgType = "success";
    } else {
        $msg = "Failed to send notification.";
        $msgType = "error";
    }
    $stmt->close();
}

// Fetch recent notifications (only if logged in)
$recent = null;
if ($is_logged_in) {
    // Create table if not exists first (updated enum)
    $conn->query("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        type ENUM('general', 'exam', 'payment', 'academic', 'urgent') DEFAULT 'general',
        target_audience ENUM('all', 'specific_student', 'specific_class', 'class_level') DEFAULT 'all',
        target_id VARCHAR(50) DEFAULT NULL,
        sender_id INT NOT NULL,
        sender_role ENUM('admin', 'staff') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME DEFAULT NULL,
        INDEX idx_target (target_audience, target_id),
        INDEX idx_created (created_at)
    )");
    
    $recent = $conn->query("SELECT n.*, a.name as sender_name FROM notifications n LEFT JOIN admins a ON n.sender_id = a.id ORDER BY n.created_at DESC LIMIT 20");
}

// Check if setup is needed (no admins table)
$needs_setup = false;
$setup_check = $conn->query("SHOW TABLES LIKE 'admins'");
if ($setup_check->num_rows === 0) {
    $needs_setup = true;
} else {
    $admin_count = $conn->query("SELECT COUNT(*) FROM admins")->fetch_row()[0];
    if ($admin_count == 0) $needs_setup = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send Notification | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f8ff; color: #2d3748; min-height: 100vh; }
        
        /* ─── LOGIN STYLES ─── */
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #1a2a6c 0%, #2686e6 100%);
        }
        
        .login-box {
            background: white;
            padding: 45px;
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-logo .icon-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
            color: white;
            margin-bottom: 15px;
        }
        
        .login-logo h2 {
            color: #1a2a6c;
            font-size: 1.5em;
        }
        
        .login-logo p {
            color: #718096;
            font-size: 0.9em;
            margin-top: 5px;
        }
        
        .login-form .form-group {
            margin-bottom: 20px;
        }
        
        .login-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a2a6c;
            font-size: 0.9em;
        }
        
        .login-form input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1em;
            transition: all 0.3s;
        }
        
        .login-form input:focus {
            outline: none;
            border-color: #2686e6;
            box-shadow: 0 0 0 4px rgba(38,134,230,0.1);
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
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
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(38,134,230,0.4);
        }
        
        .auth-error {
            background: rgba(239,68,68,0.1);
            color: #ef4444;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9em;
        }
        
        .auth-success {
            background: rgba(34,197,94,0.1);
            color: #22c55e;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9em;
        }
        
        .setup-hint {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 0.85em;
        }
        
        .setup-hint a {
            color: #2686e6;
            text-decoration: none;
            font-weight: 600;
        }
        
        /* ─── DASHBOARD STYLES ─── */
        .dashboard { display: none; }
        .dashboard.active { display: block; }
        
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
        
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .topbar-brand .icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1em;
        }
        
        .topbar-brand h3 {
            color: #1a2a6c;
            font-size: 1.2em;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-name {
            color: #4a5568;
            font-weight: 500;
            font-size: 0.9em;
        }
        
        .logout-btn-small {
            background: rgba(239,68,68,0.1);
            color: #ef4444;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85em;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .logout-btn-small:hover {
            background: rgba(239,68,68,0.2);
        }
        
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        
        .header {
            background: linear-gradient(135deg, #1a2a6c, #2686e6);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }
        .header h1 { font-size: 1.6em; }
        .header p { opacity: 0.85; margin-top: 5px; font-size: 0.95em; }
        
        .card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a2a6c;
            font-size: 0.9em;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95em;
            transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2686e6;
            box-shadow: 0 0 0 4px rgba(38,134,230,0.1);
        }
        .form-group textarea { min-height: 120px; resize: vertical; }
        
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .btn {
            background: linear-gradient(135deg, #2686e6, #1a5fb4);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(38,134,230,0.3); }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
            box-shadow: none;
        }
        
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,0.1); color: #22c55e; }
        .alert-error { background: rgba(239,68,68,0.1); color: #ef4444; }
        
        .recent-list { margin-top: 20px; }
        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 18px;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 12px;
            border-left: 4px solid #2686e6;
            transition: all 0.3s;
        }
        .notif-item:hover { transform: translateX(3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .notif-item.urgent { border-left-color: #ef4444; }
        .notif-item.exam { border-left-color: #c9a227; }
        .notif-item.payment { border-left-color: #22c55e; }
        .notif-item.academic { border-left-color: #9b59b6; }
        
        .notif-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1em;
            flex-shrink: 0;
        }
        .notif-icon.general { background: rgba(38,134,230,0.1); color: #2686e6; }
        .notif-icon.urgent { background: rgba(239,68,68,0.1); color: #ef4444; }
        .notif-icon.exam { background: rgba(201,162,39,0.1); color: #c9a227; }
        .notif-icon.payment { background: rgba(34,197,94,0.1); color: #22c55e; }
        .notif-icon.academic { background: rgba(155,89,182,0.1); color: #9b59b6; }
        
        .notif-content { flex: 1; min-width: 0; }
        .notif-content h4 { color: #1a2a6c; margin-bottom: 4px; font-size: 1em; }
        .notif-content p { color: #718096; font-size: 0.9em; line-height: 1.5; }
        .notif-meta {
            display: flex; gap: 15px; margin-top: 8px;
            font-size: 0.8em; color: #a0aec0;
            flex-wrap: wrap;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.75em;
            font-weight: 600;
        }
        .badge-all { background: #e2e8f0; color: #4a5568; }
        .badge-specific { background: #c9a22720; color: #c9a227; }
        .badge-class-level { background: rgba(38,134,230,0.1); color: #2686e6; }
        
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
        
        .debug-info {
            background: #1a1a2e;
            color: #00ff88;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .row { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .login-box { padding: 30px 20px; }
            .topbar { padding: 12px 15px; }
            .admin-name { display: none; }
        }
    </style>
</head>
<body>

<?php if (!$is_logged_in): ?>
    <!-- ═══ LOGIN / SETUP VIEW ═══ -->
    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-logo">
                <div class="icon-circle">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h2>Admin Access</h2>
                <p>Send notifications to students</p>
            </div>
            
            <?php if (!empty($auth_error)): ?>
                <div class="auth-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($auth_error) ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($msg) && $msgType === 'success'): ?>
                <div class="auth-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($needs_setup): ?>
                <!-- FIRST TIME SETUP FORM -->
                <form method="post" class="login-form">
                    <h3 style="color: #1a2a6c; margin-bottom: 20px; text-align: center;">
                        <i class="fas fa-user-plus"></i> Create First Admin
                    </h3>
                    
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="setup_name" placeholder="e.g., John Doe" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="setup_username" placeholder="Choose a username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="setup_password" placeholder="Min 6 characters" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="setup_password_confirm" placeholder="Repeat password" required>
                    </div>
                    
                    <button type="submit" name="setup_admin" class="login-btn">
                        <i class="fas fa-user-plus"></i> Create Admin Account
                    </button>
                </form>
                
            <?php else: ?>
                <!-- NORMAL LOGIN FORM -->
                <form method="post" class="login-form">
                    <div class="form-group">
                        <label><i class="fas fa-user" style="margin-right: 5px;"></i> Username</label>
                        <input type="text" name="username" placeholder="Enter admin username" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock" style="margin-right: 5px;"></i> Password</label>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>
                    
                    <button type="submit" name="admin_login" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>
                
                <div class="setup-hint">
                    <i class="fas fa-info-circle"></i> 
                    Forgot password? Contact system administrator.
                </div>
            <?php endif; ?>
            
            <?php if (!empty($debug_info)): ?>
                <div class="debug-info" style="margin-top: 20px;">
                    <?= htmlspecialchars($debug_info) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php else: ?>
    <!-- ═══ DASHBOARD VIEW ═══ -->
    <div class="dashboard active">
        <div class="topbar">
            <div class="topbar-brand">
                <div class="icon"><i class="fas fa-bell"></i></div>
                <h3>Notification Center</h3>
            </div>
            <div class="admin-info">
                <span class="admin-name">
                    <i class="fas fa-user-shield" style="color: #2686e6; margin-right: 5px;"></i>
                    <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
                </span>
                <a href="?logout=1" class="logout-btn-small" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-paper-plane"></i> Send Notification</h1>
                <p>Broadcast messages to students or specific groups</p>
            </div>
            
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?>">
                    <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= $msg ?>
                </div>
            <?php endif; ?>
            
            <div class="stats-row">
                <div class="stat-box">
                    <h3><?= $conn->query("SELECT COUNT(*) FROM notifications")->fetch_row()[0] ?? 0 ?></h3>
                    <span>Total Sent</span>
                </div>
                <div class="stat-box">
                    <h3><?= $conn->query("SELECT COUNT(*) FROM notifications WHERE DATE(created_at) = CURDATE()")->fetch_row()[0] ?? 0 ?></h3>
                    <span>Today</span>
                </div>
                <div class="stat-box">
                    <h3><?= $conn->query("SELECT COUNT(*) FROM notifications WHERE target_audience = 'all'")->fetch_row()[0] ?? 0 ?></h3>
                    <span>Broadcasts</span>
                </div>
                <div class="stat-box">
                    <h3><?= $conn->query("SELECT COUNT(*) FROM notifications WHERE target_audience != 'all'")->fetch_row()[0] ?? 0 ?></h3>
                    <span>Targeted</span>
                </div>
            </div>
            
            <div class="card">
                <form method="post">
                    <div class="form-group">
                        <label>Notification Title</label>
                        <input type="text" name="title" placeholder="e.g., Exam Schedule Update" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" placeholder="Enter your message here..." required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type">
                                <option value="general">General</option>
                                <option value="exam">Exam</option>
                                <option value="payment">Payment</option>
                                <option value="academic">Academic</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Target Audience</label>
                            <select name="target_audience" id="targetAudience" onchange="toggleTargetId()">
                                <option value="all">All Students</option>
                                <option value="specific_student">Specific Student (by Reg. No)</option>
                                <option value="specific_class">Specific Class (e.g., JSS 2)</option>
                                <option value="class_level">Class Level (e.g., All Secondary)</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Dynamic target field: text input for specific_student / specific_class -->
                    <div class="form-group" id="targetIdGroup" style="display: none;">
                        <label id="targetLabel">Target ID / Registration Number / Class</label>
                        <input type="text" name="target_id" id="targetInput" placeholder="e.g., EPGA/2024/001 or JSS 2">
                    </div>
                    
                    <!-- Dynamic target field: select dropdown for class_level -->
                    <div class="form-group" id="classLevelGroup" style="display: none;">
                        <label>Select Class Level</label>
                        <select name="class_level" id="classLevelSelect">
                            <option value="">-- Select level --</option>
                            <option value="creche">Creche (All)</option>
                            <option value="nursery">Nursery (All)</option>
                            <option value="primary">Primary (All)</option>
                            <option value="secondary">Secondary (All)</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="send_notification" class="btn">
                        <i class="fas fa-paper-plane"></i> Send Notification
                    </button>
                </form>
            </div>
            
            <div class="card">
                <h3 style="color: #1a2a6c; margin-bottom: 20px;">
                    <i class="fas fa-history"></i> Recent Notifications
                </h3>
                <div class="recent-list">
                    <?php if ($recent && $recent->num_rows > 0): ?>
                        <?php while ($n = $recent->fetch_assoc()): 
                            $iconMap = [
                                'urgent' => 'exclamation-triangle',
                                'exam' => 'edit',
                                'payment' => 'credit-card',
                                'academic' => 'graduation-cap'
                            ];
                            $icon = $iconMap[$n['type']] ?? 'bell';
                            
                            // Format badge text based on target_audience
                            $badgeText = '';
                            $badgeClass = '';
                            if ($n['target_audience'] === 'all') {
                                $badgeText = 'All Students';
                                $badgeClass = 'badge-all';
                            } elseif ($n['target_audience'] === 'class_level') {
                                $badgeText = 'Level: ' . ucfirst($n['target_id'] ?? 'N/A');
                                $badgeClass = 'badge-class-level';
                            } else {
                                $badgeText = ucfirst(str_replace('_', ' ', $n['target_audience'])) . ': ' . $n['target_id'];
                                $badgeClass = 'badge-specific';
                            }
                        ?>
                            <div class="notif-item <?= htmlspecialchars($n['type']) ?>">
                                <div class="notif-icon <?= htmlspecialchars($n['type']) ?>">
                                    <i class="fas fa-<?= $icon ?>"></i>
                                </div>
                                <div class="notif-content">
                                    <h4><?= htmlspecialchars($n['title']) ?></h4>
                                    <p><?= nl2br(htmlspecialchars($n['message'])) ?></p>
                                    <div class="notif-meta">
                                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($n['sender_name'] ?? 'Admin') ?></span>
                                        <span><i class="fas fa-clock"></i> <?= date('M j, Y g:i A', strtotime($n['created_at'])) ?></span>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= $badgeText ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #a0aec0;">
                            <i class="fas fa-inbox" style="font-size: 3em; margin-bottom: 15px; display: block;"></i>
                            <p>No notifications sent yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
function toggleTargetId() {
    const select = document.getElementById('targetAudience');
    const targetGroup = document.getElementById('targetIdGroup');
    const classLevelGroup = document.getElementById('classLevelGroup');
    const targetInput = document.getElementById('targetInput');
    const targetLabel = document.getElementById('targetLabel');
    const classLevelSelect = document.getElementById('classLevelSelect');
    
    // Hide all dynamic fields first
    targetGroup.style.display = 'none';
    classLevelGroup.style.display = 'none';
    targetInput.removeAttribute('required');
    classLevelSelect.removeAttribute('required');
    
    if (select.value === 'specific_student') {
        targetGroup.style.display = 'block';
        targetInput.setAttribute('required', 'required');
        targetLabel.textContent = 'Registration Number';
        targetInput.placeholder = 'e.g., EPGA/2024/000123';
    } else if (select.value === 'specific_class') {
        targetGroup.style.display = 'block';
        targetInput.setAttribute('required', 'required');
        targetLabel.textContent = 'Specific Class';
        targetInput.placeholder = 'e.g., JSS 2, Primary 5, SSS 3';
    } else if (select.value === 'class_level') {
        classLevelGroup.style.display = 'block';
        classLevelSelect.setAttribute('required', 'required');
    }
}
</script>

</body>
</html>'''
