<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
/* ================= SESSION SECURITY ================= */
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']),
    'samesite' => 'Strict'
]);
session_start();

include "../connctx.php";

/* ================= SESSION TIMEOUT ================= */
$ADMIN_TIMEOUT = 900; // 15 minutes

if (isset($_SESSION['LAST_ACTIVITY']) && time() - $_SESSION['LAST_ACTIVITY'] > $ADMIN_TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

/* ================= SESSION HIJACK PROTECTION ================= */
$_SESSION['admin_ip'] ??= $_SERVER['REMOTE_ADDR'];
if ($_SESSION['admin_ip'] !== $_SERVER['REMOTE_ADDR']) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* ================= SEARCH ================= */
$whereSql = "";
$param = null;

if (!empty($_GET['reg_no'])) {
    $whereSql = "WHERE reg_no = ?";
    $param = trim($_GET['reg_no']);
}

/* ================= FETCH RECORDS ================= */
if ($whereSql) {
    $stmt = $conn->prepare("SELECT * FROM info_user $whereSql ORDER BY id DESC");
    $stmt->bind_param("s", $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM info_user ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin – Student Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{font-family:'Segoe UI', Arial, sans-serif; background:#f4f7f6; margin:0; display:flex;}
    
    /* SIDEBAR STYLES (Aligned with Dashboard) */
    .sidebar{
        width:270px; background:#174736; color:#fff; padding:22px 10px;
        position:fixed; left:0; top:0; bottom:0; z-index:40;
        display:flex; flex-direction:column;
    }
    .brand{ display:flex; align-items:center; gap:10px; margin-bottom:18px }
    .brand .logo{ width:44px; height:44px; border-radius:8px; background:rgba(255,255,255,0.12); display:flex; align-items:center; justify-content:center; font-weight:700 }
    .nav{ margin-top:10px; display:flex; flex-direction:column; gap:6px; }
    .nav a{ color:#e6f3f0; text-decoration:none; padding:10px 12px; border-radius:8px; font-size:14px; transition:0.2s; }
    .nav a:hover{ background: rgba(255,255,255,0.06); transform:translateX(4px)}
    .muted{ color: rgba(255,255,255,0.7); font-size:13px }

    /* MAIN CONTENT */
    .main-content { margin-left:290px; padding:20px; width: calc(100% - 310px); }
    
    .card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.05); }
    table{ width:100%; border-collapse:collapse; margin-top:20px; }
    th,td{ border-bottom:1px solid #eee; padding:12px; text-align:left; font-size: 14px; }
    th{ background:#f8f9fa; color:#333; }
    tr:hover { background:#fcfcfc; }
    img{ border-radius:4px; object-fit: cover; }
    
    .btn { padding:6px 12px; border-radius:4px; text-decoration:none; font-size:12px; font-weight:bold; }
    .btn-edit { background:#e3f2fd; color:#1976d2; }
    .btn-print { background:#e8f5e9; color:#2e7d32; }
    .search-bar { background:#fff; padding:15px; border-radius:8px; display:flex; gap:10px; align-items:center; margin-bottom:20px; box-shadow:0 2px 4px rgba(0,0,0,0.03); }
    input[type="text"] { padding:8px; border:1px solid #ddd; border-radius:5px; width:250px; }
    button { background:#174736; color:#fff; border:none; padding:8px 15px; border-radius:5px; cursor:pointer; }
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="logo">EPGA</div>
        <div>
            <div style="font-weight:700">Admin</div>
            <div class="muted">Management Portal</div>
        </div>
    </div>
    <nav class="nav">
        <a href="index.php">📋 Student Records</a>
        <a href="payments.php">💰 Confirm Payments</a>
        <a href="edit_result.php">📝 Edit Results</a>
        <a href="change_password.php">🔄 Change Password</a>
    </nav>
    <div style="margin-top:auto; padding:10px;">
        <div class="muted" style="margin-bottom:10px;">User: <?= htmlspecialchars($_SESSION['admin_name']) ?></div>
        <a href="logout.php" style="color:#ff8a80; text-decoration:none; font-weight:bold;">🚪 Logout</a>
    </div>
</aside>

<div class="main-content">
    <div class="search-bar">
        <form method="get" style="display:flex; gap:10px; width:100%;">
            <input type="text" name="reg_no" placeholder="Search Registration Number..." value="<?= htmlspecialchars($_GET['reg_no'] ?? '') ?>">
            <button type="submit">🔍 Search</button>
            <?php if(!empty($_GET['reg_no'])): ?>
                <a href="index.php" style="padding:8px; color:#666;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>📋 Registered Students (9 Subjects)</h2>
        <table>
            <thead>
                <tr>
                    <th>Passport</th>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Exam Type</th>
                    <th>Registered Subjects</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <img src="../../uploads/passport/<?= htmlspecialchars($row['passport'], ENT_QUOTES, 'UTF-8') ?>"
                             width="50" height="50" alt="Passport">
                    </td>
                    <td style="font-weight:bold;"><?= htmlspecialchars($row['reg_no'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['fname'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span style="font-size:11px; background:#eee; padding:2px 5px; border-radius:3px;"><?= htmlspecialchars($row['examination_type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td style="max-width:300px; color:#666; font-size:12px;">
                        <?php 
                            $subs = [
                                $row['subject1'], $row['subject2'], $row['subject3'],
                                $row['subject4'], $row['subject5'], $row['subject6'], 
                                $row['subject7'], $row['subject8'], $row['subject9']
                            ];
                            echo htmlspecialchars(implode(", ", array_filter($subs)), ENT_QUOTES, 'UTF-8');
                        ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-edit">✏️ Edit</a>
                        <a href="print.php?id=<?= (int)$row['id'] ?>" target="_blank" class="btn btn-print">🖨 Print</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>