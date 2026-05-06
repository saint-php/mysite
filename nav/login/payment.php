<?php
session_start();
include '../results/core/db.php';

// Get payment reference from GET
$ref = $_GET['ref'] ?? '';

// Only proceed if reference is provided
$payments = [];
if ($ref) {
    $stmt = $conn->prepare("SELECT * FROM payments WHERE reference = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $ref);
    $stmt->execute();
    $result = $stmt->get_result();
    $payments = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Status</title>

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"> 
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:#f8f9fa; color:#222; line-height:1.6; }
h1,h3,h4,h5{ margin:0 0 10px 0; }
a{ text-decoration:none; color:inherit; }
a:hover{ text-decoration:underline; }

/* SIDEBAR */
.sidebar { width:270px; background:linear-gradient(180deg,#174736,#2686e6); color:#fff; padding:22px 18px; position:fixed; top:0; bottom:0; transform:translateX(0); transition:transform .35s; z-index:40; display:flex; flex-direction:column; box-shadow:4px 0 18px rgba(9,30,66,.06); }
.sidebar.collapsed{ transform:translateX(-100%);}
.brand{ display:flex; align-items:center; gap:10px; margin-bottom:18px;}
.brand .logo{ width:44px; height:44px; border-radius:8px; background:rgba(255,255,255,.12); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:18px;}
.nav{ margin-top:10px; display:flex; flex-direction:column; gap:6px; overflow:auto; padding-bottom:30px; }
.nav a{ color:#e6f3f0; padding:10px 12px; border-radius:8px; font-size:14px; display:flex; align-items:center; gap:10px; transition:background .2s ease, transform .2s ease; }
.nav a:hover{ background:rgba(255,255,255,.1); transform:translateX(5px); box-shadow:0 2px 6px rgba(0,0,0,.2);}
.sidebar .logout{ margin-top:auto; }
.sidebar .muted{ color:rgba(255,255,255,.7); font-size:13px; margin-bottom:8px;}
.logout-btn{ background:rgba(255,255,255,.08); padding:10px; border-radius:8px; display:inline-block; color:#fff; text-decoration:none; }

/* MENU BUTTON */
.menu-btn{ display:inline-flex; align-items:center; gap:8px; padding:10px 15px; border-radius:10px; border:none; background:#2686e6; color:#fff; cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,.15); transition:transform .12s ease, background .2s ease; font-size:16px; margin-bottom:20px; }
.menu-btn:hover{ background:#1b5fa7; }
.menu-btn:active{ transform:scale(0.97); }

/* MAIN */
.main{ margin-left:290px; flex:1; padding:25px 30px; transition:margin-left .35s; min-height:100vh; background:#f8f9fa; }
.main.full{ margin-left:0; }

/* OVERLAY */
.overlay{ position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(2,6,23,.45); z-index:30; opacity:0; pointer-events:none; transition:opacity .25s ease; }
.overlay.show{ opacity:1; pointer-events:auto; }

/* TABLE */
table{ border-collapse:collapse; width:100%; margin-top:20px;}
table, th, td{ border:1px solid #ccc; }
th, td{ padding:8px 12px; text-align:left; }
th{ background:#2686e6; color:#fff; }

/* RESPONSIVE */
@media(max-width:680px){ .sidebar{ position:fixed; transform:translateX(-100%);} .sidebar.show{ transform:translateX(0);} .main{ margin-left:0;} .menu-btn{ width:100%; padding:12px;} }

/* ACCESSIBILITY */
a:focus, button:focus{ outline:3px solid #2686e6; outline-offset:2px;}
</style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="logo">EPGA</div>
        <div>
            <div style="font-weight:700">Services</div>
            <div class="muted" style="font-size:12px">Candidate Portal</div>
        </div>
    </div>

    <nav class="nav">
        <a href="dashboard.php">🏠 Home</a>
        <a href="profile.php">👤 My Profile</a>
        <a href="../results/admin/view.php">🖨️ Print Exam Slip</a>
        <a href="../results/admin/register.php">📄 Register for Exams</a>
        <a href="#">📚 Study Online</a>
        <a href="payment.php">💳 Payments</a>
        <a href="../results/admin/print.php">🧾 Print Result Slip</a>
    </nav>

    <div class="logout">
        <div class="muted">Need help? eaglespeakglobalacademy7@gmail.com</div>
        <a href="logout.php" class="logout-btn">🔒 Logout</a>
    </div>
</aside>

<div class="overlay" id="overlay"></div>

<!-- Main content -->
<div class="main" id="main">
    <button id="menuBtn" class="menu-btn" aria-label="Toggle menu">☰ Menu</button>
    
    <h1>Check Payment Status</h1>

    <form method="GET">
        <label>Payment Reference:</label><br>
        <input type="text" name="ref" value="<?= htmlspecialchars($ref) ?>" required>
        <button type="submit">Search</button>
    </form>

<?php if($ref): ?>
    <?php if(empty($payments)): ?>
        <p>No payments found for reference <?= htmlspecialchars($ref) ?>.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Reference</th>
                <th>Amount (₦)</th>
                <th>Status</th>
                <th>Scratch Card PIN</th>
                <th>Date</th>
            </tr>
            <?php foreach($payments as $row): 
                $pin = 'N/A';
                if($row['status']==='CONFIRMED'){
                    $scratch_stmt = $conn->prepare("SELECT pin_code FROM scratch_cards WHERE assigned_to_payment = ?");
                    $scratch_stmt->bind_param("i", $row['id']);
                    $scratch_stmt->execute();
                    $scratch_res = $scratch_stmt->get_result();
                    $scratch_row = $scratch_res->fetch_assoc();
                    if($scratch_row) $pin = $scratch_row['pin_code'];
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($row['reference']) ?></td>
                <td><?= number_format($row['amount'],2) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($pin) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
<?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    function toggleSidebar() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
        menuBtn.setAttribute('aria-expanded', sidebar.classList.contains('show'));
        document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        menuBtn.setAttribute('aria-expanded','false');
        document.body.style.overflow = '';
    }

    menuBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', e => { if(e.key==='Escape') closeSidebar(); });
    window.addEventListener('resize', () => { if(window.innerWidth>680) closeSidebar(); });
});
</script>

</body>
</html>
