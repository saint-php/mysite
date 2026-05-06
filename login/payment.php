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

/* PIN DISPLAY */
.pin-cell { font-family: monospace; font-size: 16px; letter-spacing: 2px; }
.pin-hidden { filter: blur(6px); user-select: none; }
.pin-revealed { filter: none; color: #2e7d32; font-weight: bold; }
.btn-copy { padding: 6px 12px; background: #2196f3; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
.btn-copy:hover { background: #1976d2; }
.status-pending { color: #ff9800; font-weight: bold; }
.status-confirmed { color: #4caf50; font-weight: bold; }
.status-empty { color: #999; font-weight: bold; }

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

    <form method="GET" style="margin-bottom: 20px;">
        <label><strong>Payment Reference:</strong></label><br>
        <input type="text" name="ref" value="<?= htmlspecialchars($ref) ?>" placeholder="Enter your reference number" style="padding: 8px; width: 300px; border: 1px solid #ccc; border-radius: 4px;" required>
        <button type="submit" style="padding: 8px 16px; background: #2686e6; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Search</button>
    </form>

<?php if($ref): ?>
    <?php if(empty($payments)): ?>
        <p style="color: #c62828; padding: 10px; background: #ffebee; border-radius: 4px;">No payments found for reference <strong><?= htmlspecialchars($ref) ?></strong>.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Reference</th>
                <th>Amount (₦)</th>
                <th>Status</th>
                <th>Scratch Card PIN</th>
                <th>Date</th>
            </tr>
            <?php foreach($payments as $row): 
                // FIX: Your status column is EMPTY, so check assigned_pin instead
                $has_pin = !empty($row['assigned_pin']);
                $status = !empty($row['status']) ? strtolower($row['status']) : 'pending';
                
                // If assigned_pin exists, treat as confirmed regardless of status
                if ($has_pin) {
                    $display_status = 'confirmed';
                    $pin = $row['assigned_pin'];
                } else {
                    $display_status = $status;
                    $pin = null;
                    
                    // Fallback: check scratch_cards table
                    if ($row['id']) {
                        $scratch_stmt = $conn->prepare("SELECT pin FROM scratch_cards WHERE payment_id = ?");
                        $scratch_stmt->bind_param("i", $row['id']);
                        $scratch_stmt->execute();
                        $scratch_res = $scratch_stmt->get_result();
                        $scratch_row = $scratch_res->fetch_assoc();
                        if ($scratch_row) {
                            $pin = $scratch_row['pin'];
                            $display_status = 'confirmed';
                        }
                    }
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['reference']) ?></td>
                <td>₦<?= number_format($row['amount'],2) ?></td>
                <td class="status-<?= $display_status ?>">
                    <?= htmlspecialchars(strtoupper($display_status)) ?>
                </td>
                <td class="pin-cell">
                    <?php if($pin): ?>
                        <span class="pin-hidden" id="pin-<?= $row['id'] ?>">
                            <?= htmlspecialchars($pin) ?>
                        </span>
                        <button class="btn-copy" onclick="revealPin('pin-<?= $row['id'] ?>', this)">
                            Show PIN
                        </button>
                    <?php else: ?>
                        <span style="color: #999; font-style: italic;">Awaiting confirmation...</span>
                    <?php endif; ?>
                </td>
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

// Reveal PIN and copy to clipboard
function revealPin(pinId, btn) {
    const pinSpan = document.getElementById(pinId);
    
    if (pinSpan.classList.contains('pin-hidden')) {
        pinSpan.classList.remove('pin-hidden');
        pinSpan.classList.add('pin-revealed');
        
        const pin = pinSpan.textContent.trim();
        navigator.clipboard.writeText(pin).then(() => {
            btn.textContent = 'Copied!';
            btn.style.background = '#4caf50';
            setTimeout(() => {
                btn.textContent = 'Hide PIN';
                btn.style.background = '#2196f3';
            }, 1500);
        }).catch(() => {
            btn.textContent = 'Hide PIN';
        });
    } else {
        pinSpan.classList.add('pin-hidden');
        pinSpan.classList.remove('pin-revealed');
        btn.textContent = 'Show PIN';
        btn.style.background = '#2196f3';
    }
}
</script>

</body>
</html>