<?php
session_start();

// Database Connection
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Session Check
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch User Info
$stmt = $conn->prepare("SELECT * FROM info_user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Force Security Questions on First Login
if (
    empty($user['security_q1']) ||
    empty($user['security_q2']) ||
    empty($user['security_a1']) ||
    empty($user['security_a2'])
) {
    header("Location: set_security.php");
    exit();
}

/* ================= PASSWORD LOGIC ================= */
$msg = "";
$msgType = "";

// Change Password
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    if (password_verify($current, $user['password'])) {
        $stmt = $conn->prepare("UPDATE info_user SET password=? WHERE id=?");
        $stmt->bind_param("si", $new, $user_id);
        $stmt->execute();
        $msg = "Password updated successfully!";
        $msgType = "success";
    } else {
        $msg = "Current password is incorrect";
        $msgType = "error";
    }
}

// Reset via Security Questions
if (isset($_POST['reset_password'])) {
    $a1 = $_POST['a1'];
    $a2 = $_POST['a2'];

    if (password_verify($a1, $user['security_a1']) && password_verify($a2, $user['security_a2'])) {
        $new = password_hash($_POST['reset_new_password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE info_user SET password=? WHERE id=?");
        $stmt->bind_param("si", $new, $user_id);
        $stmt->execute();
        $msg = "Password reset successfully!";
        $msgType = "success";
    } else {
        $msg = "Security answers incorrect";
        $msgType = "error";
    }
}

/* ================= USER PHOTO & FALLBACK INITIALS ================= */
$fname = trim($user['fname'] ?? '');
$lname = trim($user['last_name'] ?? '');
$initials = '';

if ($fname !== '') $initials .= mb_substr($fname, 0, 1);
if ($lname !== '') $initials .= mb_substr($lname, 0, 1);
$initials = strtoupper($initials);

// Photo path handling
$photo_filename = trim($user['photo'] ?? '');
$photo_url = '';        // For HTML src attribute (what browser sees)
$photo_server_path = ''; // For file_exists() check (server filesystem)
$has_photo = false;

if (!empty($photo_filename)) {
    // URL path for browser (relative to this file's location)
    // If dashboard.php is in /student/ folder, go up one level to reach uploads/
    $photo_url = '../uploads/passport/' . $photo_filename;
    
    // Server path for file_exists() - __DIR__ gives the directory of this PHP file
    // If this file is at /var/www/html/student/dashboard.php:
    // __DIR__ = /var/www/html/student
    // dirname(__DIR__) = /var/www/html
    $photo_server_path = dirname(__DIR__) . '../uploads/passport/' . $photo_filename;
    
    // Check if file actually exists on server
    $has_photo = file_exists($photo_server_path);
}

// Fallback color for initials
$colors = ['#2686e6', '#1a5fb4', '#c9a227', '#1a2a6c', '#e67e22', '#9b59b6'];
$colorIndex = isset($user['id']) ? $user['id'] % count($colors) : 0;
$bgColor = $colors[$colorIndex];

// Get first name for greeting
$firstName = htmlspecialchars($user['fname'] ?? 'Student');
$regNumber = htmlspecialchars($user['registration_number'] ?? 'N/A');
$passportPath = "uploads/passports/" . basename($user['photo']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Dashboard | Eagle's Peak Global Academy</title>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2686e6;
            --primary-dark: #1a5fb4;
            --secondary: #1f6fc2;
            --accent: #c9a227;
            --accent-light: #e6d27a;
            --navy: #1a2a6c;
            --success: #22c55e;
            --error: #ef4444;
            --bg: #f4f8ff;
            --card: #ffffff;
            --text: #2d3748;
            --text-light: #718096;
            --sidebar: #1a2a6c;
            --sidebar-dark: #0f1a3d;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--sidebar), var(--sidebar-dark));
            color: #fff;
            padding: 0;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
            color: var(--navy);
        }

        .brand-text h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.3em;
            margin: 0;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 0.75em;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 15px;
            overflow-y: auto;
        }

        .nav-section {
            margin-bottom: 25px;
        }

        .nav-section-title {
            font-size: 0.7em;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.5;
            margin-bottom: 10px;
            padding-left: 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 10px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 4px;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .nav-item i {
            width: 24px;
            text-align: center;
            font-size: 1em;
            color: var(--accent-light);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-mini {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .user-mini-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9em;
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .user-mini-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-mini-info {
            flex: 1;
            min-width: 0;
        }

        .user-mini-name {
            font-weight: 600;
            font-size: 0.9em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-mini-reg {
            font-size: 0.75em;
            opacity: 0.6;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.15);
            color: #ff6b6b;
            text-decoration: none;
            font-size: 0.85em;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        /* ─── MAIN CONTENT ─── */
        .main {
            margin-left: 280px;
            min-height: 100vh;
            transition: margin 0.3s;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            background: var(--card);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3em;
            color: var(--text);
            cursor: pointer;
            padding: 5px;
        }

        .page-title h1 {
            font-family: 'Crimson Text', serif;
            font-size: 1.5em;
            color: var(--navy);
            margin: 0;
        }

        .page-title span {
            font-size: 0.8em;
            color: var(--text-light);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--bg);
            border: none;
            color: var(--text-light);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1em;
            transition: all 0.3s ease;
            position: relative;
        }

        .notification-btn:hover {
            background: var(--primary);
            color: var(--white);
        }

        .notification-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 18px;
            height: 18px;
            background: var(--error);
            color: white;
            border-radius: 50%;
            font-size: 0.65em;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        .profile-trigger:hover {
            background: var(--bg);
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9em;
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid #e2e8f0;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info {
            text-align: left;
        }

        .profile-name {
            font-weight: 600;
            font-size: 0.9em;
            color: var(--text);
        }

        .profile-role {
            font-size: 0.75em;
            color: var(--text-light);
        }

        /* ─── CONTENT AREA ─── */
        .content {
            padding: 30px;
        }

        /* ─── WELCOME HERO ─── */
        .welcome-hero {
            background: linear-gradient(135deg, var(--navy), var(--primary));
            border-radius: 20px;
            padding: 35px 40px;
            color: var(--white);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome-text h2 {
            font-family: 'Crimson Text', serif;
            font-size: 2em;
            margin-bottom: 8px;
            color:black;
        }

        .welcome-text p {
            opacity: 0.85;
            font-size: 1.05em;
            color:black;
        }

        .reg-display {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            color:black;
        }

        .reg-display small {
            display: block;
            font-size: 0.75em;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            
        }

        .reg-display strong {
            font-family: 'Crimson Text', serif;
            font-size: 1.3em;
            letter-spacing: 1px;
        }

        /* ─── STATS ROW ─── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
        }

        .stat-icon.blue { background: rgba(38, 134, 230, 0.1); color: var(--primary); }
        .stat-icon.green { background: rgba(34, 197, 94, 0.1); color: var(--success); }
        .stat-icon.gold { background: rgba(201, 162, 39, 0.1); color: var(--accent); }
        .stat-icon.purple { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }

        .stat-change {
            font-size: 0.8em;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .stat-change.up {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .stat-value {
            font-family: 'Crimson Text', serif;
            font-size: 2em;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9em;
            color: var(--text-light);
        }

        /* ─── SERVICES GRID ─── */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.4em;
            color: var(--navy);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .service-card {
            background: var(--card);
            border-radius: 16px;
            padding: 30px;
            text-decoration: none;
            color: inherit;
            box-shadow: var(--shadow-sm);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--accent));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1);
        }

        .service-icon.blue { background: rgba(38, 134, 230, 0.1); color: var(--primary); }
        .service-icon.green { background: rgba(34, 197, 94, 0.1); color: var(--success); }
        .service-icon.gold { background: rgba(201, 162, 39, 0.1); color: var(--accent); }
        .service-icon.red { background: rgba(239, 68, 68, 0.1); color: var(--error); }
        .service-icon.purple { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }
        .service-icon.teal { background: rgba(26, 188, 156, 0.1); color: #1abc9c; }

        .service-card h4 {
            font-size: 1.1em;
            margin-bottom: 8px;
            color: var(--navy);
        }

        .service-card p {
            font-size: 0.9em;
            color: var(--text-light);
            line-height: 1.6;
        }

        .service-arrow {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
        }

        .service-card:hover .service-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* ─── SETTINGS MODAL ─── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            display: none;
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: var(--card);
            width: 450px;
            max-width: 100%;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            padding: 25px 25px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.4em;
            color: var(--navy);
            margin: 0;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg);
            border: none;
            color: var(--text-light);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: var(--error);
            color: white;
        }

        .modal-body {
            padding: 20px 25px 25px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error);
        }

        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(38, 134, 230, 0.05);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85em;
            font-weight: 500;
            color: var(--text);
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(38, 134, 230, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(38, 134, 230, 0.3);
        }

        /* ─── MOBILE OVERLAY ─── */
        .mobile-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            backdrop-filter: blur(3px);
        }

        .mobile-overlay.active {
            display: block;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
            }

            .content {
                padding: 20px;
            }

            .welcome-hero {
                padding: 25px;
            }

            .welcome-text h2 {
                font-size: 1.6em;
            }

            .stats-row {
                grid-template-columns: 1fr;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .profile-info {
                display: none;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            border-radius: 4px;
        }
         /* Logo */
.logo-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, var(--accent), var(--accent-light));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3em;
    color: var(--navy);
    box-shadow: 0 4px 15px rgba(201, 162, 39, 0.3);
    overflow: hidden;
}

.logo-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 12px;
}
/* Notification Dropdown */
.notification-dropdown {
    position: absolute;
    top: 55px;
    right: 0;
    width: 380px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    z-index: 1000;
    display: none;
    overflow: hidden;
}
.notification-dropdown.active { display: block; }

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 20px;
    border-bottom: 1px solid #e2e8f0;
}
.notification-header h4 {
    color: #1a2a6c;
    font-size: 1.1em;
}
.badge-count {
    background: #ef4444;
    color: white;
    padding: 2px 10px;
    border-radius: 50px;
    font-size: 0.8em;
    font-weight: 700;
}

.notification-list {
    max-height: 400px;
    overflow-y: auto;
}
.notification-item {
    display: flex;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background 0.2s;
}
.notification-item:hover { background: #f8fafc; }
.notification-item.unread {
    background: #f0f7ff;
    border-left: 3px solid #2686e6;
}

.notif-icon-small {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9em;
    flex-shrink: 0;
}
.notif-icon-small.general { background: rgba(38,134,230,0.1); color: #2686e6; }
.notif-icon-small.urgent { background: rgba(239,68,68,0.1); color: #ef4444; }
.notif-icon-small.exam { background: rgba(201,162,39,0.1); color: #c9a227; }
.notif-icon-small.payment { background: rgba(34,197,94,0.1); color: #22c55e; }
.notif-icon-small.academic { background: rgba(155,89,182,0.1); color: #9b59b6; }

.notif-body { flex: 1; min-width: 0; }
.notif-body h5 {
    color: #1a2a6c;
    font-size: 0.9em;
    margin-bottom: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.notif-body p {
    color: #718096;
    font-size: 0.82em;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.notif-time {
    font-size: 0.75em;
    color: #a0aec0;
    margin-top: 4px;
}

.notification-empty {
    text-align: center;
    padding: 40px;
    color: #a0aec0;
}
.notification-empty i { font-size: 2em; margin-bottom: 10px; display: block; }

.notification-footer {
    padding: 14px 20px;
    text-align: center;
    border-top: 1px solid #e2e8f0;
}
.notification-footer a {
    color: #2686e6;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9em;
}
    </style>
</head>
<body>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
          <a href="index.php" class="nav-logo">
            <div class="logo-icon">
                <img src="../logos.jpeg" alt="EPGA Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-graduation-cap\'></i>';">
            </div>
            
        </a>                <div class="brand-text">
                    <h3>Eagle's Peak</h3>
                    <span>Global Academy</span>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="profile.php" class="nav-item">
                    <i class="fas fa-user"></i> My Profile
                </a>
                <a href="set_security.php" class="nav-item">
                    <i class="fas fa-shield-alt"></i> Security Questions
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Academics</div>
                <a href="../results/admin/register.php" class="nav-item">
                    <i class="fas fa-edit"></i> Register Exams
                </a>
                <a href="../results/admin/view.php" class="nav-item">
                    <i class="fas fa-print"></i> Print Exam Slip
                </a>
                <a href="../results/admin/print.php" class="nav-item">
                    <i class="fas fa-file-alt"></i> Print Results
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-book"></i> Study Online
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Finance</div>
                <a href="payment.php" class="nav-item">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="user-mini">
                <div class="user-mini-avatar" style="background: <?= $has_photo ? 'transparent' : $bgColor ?>">
                    
                <?php if ($has_photo): ?>
                        <img src="<?= htmlspecialchars($photo_url) ?>" alt="<?= htmlspecialchars($firstName) ?>">
                    <?php else: ?>
                        <?= $initials ?>
                    <?php endif; ?>
                </div>
                <div class="user-mini-info">
                    <div class="user-mini-name"><?= $firstName ?></div>
                    <div class="user-mini-reg"><?= $regNumber ?></div>
                </div>
            </div>
            <a href="login/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title">
                    <h1>Student Dashboard</h1>
                    <span>Academic Year 2025/2026</span>
                </div>
            </div>
            <div class="topbar-right">
               <div class="profile-dropdown" style="position: relative;">
    <button class="notification-btn" onclick="toggleNotifications(event)">
        <i class="fas fa-bell"></i>
        <span class="notification-badge" id="bellBadge" style="display: none;">0</span>
    </button>
    
    <!-- Notification Dropdown Panel -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <h4>Notifications</h4>
            <span class="badge-count" id="dropdownCount">0</span>
        </div>
        <div class="notification-list" id="notificationList">
            <div class="notification-empty">
                <i class="fas fa-bell-slash"></i>
                <p>No notifications yet</p>
            </div>
        </div>
        <div class="notification-footer">
            <a href="notifications.php">View All Notifications</a>
        </div>
    </div>
</div>
                <div class="profile-dropdown">
                    <button class="profile-trigger" onclick="openSettings()">
                        <div class="profile-avatar" style="background: <?= $has_photo ? 'transparent' : $bgColor ?>">
                             <?php if (!empty($user['photo'])): ?>
                <img src="../uploads/passport/<?= htmlspecialchars(basename($user['photo'])) ?>" alt="<?= htmlspecialchars($firstName) ?>">
            <?php else: ?>
                <?= $initials ?>
            <?php endif; ?>
                        </div>
                        <div class="profile-info">
                            <div class="profile-name"><?= $firstName ?></div>
                            <div class="profile-role">Student</div>
                        </div>
                        <i class="fas fa-cog" style="color: var(--text-light);"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content">
            <!-- Welcome Hero -->
            <!-- Welcome Hero -->
<div class="welcome-hero">
    <div class="welcome-content">
        <div class="welcome-text">
            <h2>Welcome back, <?= $firstName ?>!</h2>
            <p>Your academic journey continues. Access your courses, exams, and resources.</p>
        </div>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <div class="reg-display">
                <small>Registration Number</small>
                <strong><?= $regNumber ?></strong>
            </div>
            <div class="reg-display" style="background: rgba(201,162,39,0.2); border-color: rgba(201,162,39,0.3);">
                <small style="color: var(--accent-light);">Class</small>
                <strong style="color: var(--accent-light);"><?= htmlspecialchars($user['class'] ?? 'N/A') ?></strong>
            </div>
        </div>
    </div>
</div>

            <!-- Services -->
            <div class="section-header">
                <h3>Quick Services</h3>
            </div>
            <div class="services-grid">
                <a href="profile.php" class="service-card">
                    <div class="service-icon blue"><i class="fas fa-user"></i></div>
                    <h4>My Profile</h4>
                    <p>View and update your personal information and documents.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
                <a href="../results/admin/register.php" class="service-card">
                    <div class="service-icon green"><i class="fas fa-edit"></i></div>
                    <h4>Register Exams</h4>
                    <p>Register for upcoming internal examinations.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
                <a href="../results/admin/view.php" class="service-card">
                    <div class="service-icon gold"><i class="fas fa-print"></i></div>
                    <h4>Print Exam Slip</h4>
                    <p>Download and print your examination slip.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
                <a href="../results/admin/print.php" class="service-card">
                    <div class="service-icon red"><i class="fas fa-file-alt"></i></div>
                    <h4>Print Results</h4>
                    <p>Access and print your academic results and transcripts.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
                <a href="payment.php" class="service-card">
                    <div class="service-icon purple"><i class="fas fa-credit-card"></i></div>
                    <h4>Payments</h4>
                    <p>Pay result checking fee online.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
                <a href="#" class="service-card">
                    <div class="service-icon teal"><i class="fas fa-book-open"></i></div>
                    <h4>Study Online</h4>
                    <p>Access e-learning materials, videos, and practice tests.</p>
                    <div class="service-arrow"><i class="fas fa-arrow-right"></i></div>
                </a>
            </div>
        </div>
    </div>

    <!-- Settings Modal -->
    <div class="modal-overlay" id="settingsModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fas fa-cog" style="color: var(--primary); margin-right: 8px;"></i> Account Settings</h3>
                <button class="modal-close" onclick="closeSettings()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-<?= $msgType ?>">
                        <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <div class="tab-buttons">
                    <button class="tab-btn active" onclick="showTab('change')">Change Password</button>
                    <button class="tab-btn" onclick="showTab('reset')">Reset via Security</button>
                </div>

                <form method="post" id="changeTab">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" placeholder="Enter current password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" placeholder="Enter new password" required>
                    </div>
                    <button type="submit" name="change_password" class="submit-btn">
                        <i class="fas fa-lock"></i> Update Password
                    </button>
                </form>

                <form method="post" id="resetTab" style="display: none;">
                    <p style="color: var(--text-light); font-size: 0.9em; margin-bottom: 15px;">
                        <i class="fas fa-info-circle"></i> Answer your security questions to reset.
                    </p>
                    <div class="form-group">
                        <label><?= htmlspecialchars($user['security_q1'] ?? 'Security Question 1') ?></label>
                        <input type="text" name="a1" placeholder="Your answer" required>
                    </div>
                    <div class="form-group">
                        <label><?= htmlspecialchars($user['security_q2'] ?? 'Security Question 2') ?></label>
                        <input type="text" name="a2" placeholder="Your answer" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="reset_new_password" placeholder="Enter new password" required>
                    </div>
                    <button type="submit" name="reset_password" class="submit-btn">
                        <i class="fas fa-redo"></i> Reset Password
                    </button>
                </form>
            </div>
        </div>
        
    </div>

    <script>
        // Sidebar Toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }

        // Settings Modal
        function openSettings() {
            document.getElementById('settingsModal').classList.add('active');
        }

        function closeSettings() {
            document.getElementById('settingsModal').classList.remove('active');
        }

        // Tab Switching
        function showTab(tab) {
            const changeTab = document.getElementById('changeTab');
            const resetTab = document.getElementById('resetTab');
            const buttons = document.querySelectorAll('.tab-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            
            if (tab === 'change') {
                changeTab.style.display = 'block';
                resetTab.style.display = 'none';
                buttons[0].classList.add('active');
            } else {
                changeTab.style.display = 'none';
                resetTab.style.display = 'block';
                buttons[1].classList.add('active');
            }
        }

        // Close modal on outside click
        document.getElementById('settingsModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeSettings();
        });

        // Auto-show reset tab if there's an error
        <?php if (!empty($msg) && isset($_POST['reset_password'])): ?>
            document.addEventListener('DOMContentLoaded', () => {
                showTab('reset');
                openSettings();
            });
        <?php elseif (!empty($msg)): ?>
            document.addEventListener('DOMContentLoaded', () => {
                openSettings();
            });
        <?php endif; ?>
        // Notification System
let notifications = [];
let unreadCount = 0;

function toggleNotifications(e) {
    e.stopPropagation();
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.classList.toggle('active');
    
    if (dropdown.classList.contains('active')) {
        loadNotifications();
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    const dropdown = document.getElementById('notificationDropdown');
    if (!dropdown.contains(e.target) && !e.target.closest('.notification-btn')) {
        dropdown.classList.remove('active');
    }
});

async function loadNotifications() {
    try {
        const response = await fetch('api/get_notifications.php');
        const data = await response.json();
        
        if (data.success) {
            notifications = data.notifications;
            unreadCount = data.unread_count;
            updateNotificationUI();
        }
    } catch (err) {
        console.error('Failed to load notifications:', err);
    }
}

function updateNotificationUI() {
    const badge = document.getElementById('bellBadge');
    const dropdownCount = document.getElementById('dropdownCount');
    const list = document.getElementById('notificationList');
    
    // Update badges
    if (unreadCount > 0) {
        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
        badge.style.display = 'flex';
        dropdownCount.textContent = unreadCount;
    } else {
        badge.style.display = 'none';
        dropdownCount.textContent = '0';
    }
    
    // Render list
    if (notifications.length === 0) {
        list.innerHTML = `
            <div class="notification-empty">
                <i class="fas fa-bell-slash"></i>
                <p>No notifications yet</p>
            </div>`;
        return;
    }
    
    list.innerHTML = notifications.map(n => `
        <div class="notification-item ${n.is_read ? '' : 'unread'}" onclick="markAsRead(${n.id})">
            <div class="notif-icon-small ${n.type}">
                <i class="fas fa-${getNotifIcon(n.type)}"></i>
            </div>
            <div class="notif-body">
                <h5>${escapeHtml(n.title)}</h5>
                <p>${escapeHtml(n.message)}</p>
                <div class="notif-time">${n.time_ago}</div>
            </div>
        </div>
    `).join('');
}

function getNotifIcon(type) {
    const icons = {
        urgent: 'exclamation-triangle',
        exam: 'edit',
        payment: 'credit-card',
        academic: 'graduation-cap',
        general: 'bell'
    };
    return icons[type] || 'bell';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function markAsRead(id) {
    try {
        await fetch('api/mark_read.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ notification_id: id })
        });
        
        // Update local state
        const notif = notifications.find(n => n.id === id);
        if (notif && !notif.is_read) {
            notif.is_read = true;
            unreadCount = Math.max(0, unreadCount - 1);
            updateNotificationUI();
        }
    } catch (err) {
        console.error('Failed to mark as read:', err);
    }
}

// Load notifications on page load
document.addEventListener('DOMContentLoaded', () => {
    loadNotifications();
    // Refresh every 60 seconds
    setInterval(loadNotifications, 60000);
});
    </script>
<!-- Notification Dropdown -->
<div class="notification-dropdown" id="notificationDropdown">
    <div class="notification-header">
        <h4>Notifications</h4>
        <span id="notifCountBadge" class="badge-count">0</span>
    </div>
    <div class="notification-list" id="notificationList">
        <div class="notification-empty">
            <i class="fas fa-bell-slash"></i>
            <p>No notifications yet</p>
        </div>
    </div>
    <div class="notification-footer">
        <a href="notifications.php">View All</a>
    </div>
</div>
</body>
</html>