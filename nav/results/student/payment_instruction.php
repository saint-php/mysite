<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"> 
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="../../favicon.ico">

<?php
session_start();
include '../core/db.php';
$config = require __DIR__ . '/../config/payment.php';

$ref = $_GET['ref'] ?? '';

if (!$ref) {
    die("Payment reference missing.");
}

// Fetch payment
$payment = $conn->query("SELECT * FROM payments WHERE reference='$ref'")->fetch_assoc();

if (!$payment) {
    die("Invalid payment reference.");
}

// Get assigned scratch card if payment confirmed
$pin = '';
if ($payment['status'] === 'CONFIRMED') {
    $scratch = $conn->query("SELECT pin FROM scratch_cards WHERE assigned_to_payment='{$payment['id']}'")->fetch_assoc();
    if ($scratch) {
        $pin = $scratch['pin'];
    }
}
?>
<title>EPGA</title>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="logo">EPGA</div>
        <div>
            <div style="font-weight:700">Services</div>
            <div class="muted" style="font-size:12px">Candidate Portal</div>
        </div>
    </div>

    <nav class="nav" role="navigation" aria-label="Main navigation">
        <a href="../../login/dashboard.php">🏠 Home</a>
        <a href="../../login/profile.php">👤 My Profile</a>
        <a href="../admin/view.php">🖨️ Print Exam Slip</a>
        <a href="../admin/register.php">📄 Register for Exams</a>
        <a href="#">📚 Study Online</a>
        <a href="../../login/payment.php">💳 Payments</a>
        <a href="../admin/print.php">🧾 Print Result Slip</a>
    </nav>

    <div class="logout">
        <div class="muted">
            Need help? eaglespeakglobalacademy7@gmail.com
        </div>
        <a href="../login/logout.php" class="logout-btn">
            🔒 Logout
        </a>
    </div>
</aside>

<!-- Overlay for mobile -->
<div class="overlay" id="overlay"></div>

<!-- Main content -->
<div class="main" id="main">
    <button id="menuBtn" class="menu-btn" aria-label="Toggle menu">☰ Menu</button>

    <h3>Bank Transfer Payment</h3>
    <p>Bank: <?= htmlspecialchars($config['bank_name']) ?></p>
    <p>Account Number: <?= htmlspecialchars($config['account_number']) ?></p>
    <p>Account Name: <?= htmlspecialchars($config['account_name']) ?></p>
    <p>Amount: ₦<?= number_format($config['amount'], 2) ?></p>

    <strong>Payment Reference: <?= htmlspecialchars($ref) ?></strong>

    <?php if ($payment['status'] === 'CONFIRMED' && $pin): ?>
        <p><strong>Your Scratch Card PIN: <?= htmlspecialchars($pin) ?></strong></p>
    <?php else: ?>
        <p><em>Please make payment and kindly wait for payment confirmation...</em></p>
    <?php endif; ?>

    <br><br>
    <h4>NOTE:</h4>
    <h5>
        (I) Each scratch card pin costs a thousand naira only. Do not pay anything more or less.<br>
        (II) After payment, scratch card pin will be issued to you within 12 hours from payment time.<br>
        (III) Visit this page after the designated time for scratch card pin.<br>
        (IV) Your payment must contain this reference, without which payment cannot be confirmed 
    </h5>
</div>

<style>
/* =======================
   GLOBAL STYLES
   ======================= */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
    color: #222;
    line-height: 1.6;
}

h1, h3, h4, h5 {
    margin: 0 0 10px 0;
}

a {
    text-decoration: none;
    color: inherit;
}

a:hover {
    text-decoration: underline;
}

/* =======================
   SIDEBAR
   ======================= */
.sidebar {
    width: 270px;
    background: linear-gradient(180deg, #174736, #2686e6);
    color: #fff;
    padding: 22px 18px;
    position: fixed;
    left: 0; top: 0; bottom: 0;
    transform: translateX(0);
    transition: transform .35s cubic-bezier(.2,.9,.2,1);
    z-index: 40;
    box-shadow: 4px 0 18px rgba(9,30,66,0.06);
    display: flex;
    flex-direction: column;
}

.sidebar.collapsed { transform: translateX(-100%); }

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.brand .logo {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    background: rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
}

.nav {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    overflow: auto;
    padding-bottom: 30px;
}

.nav a {
    color: #e6f3f0;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
}

.nav a:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(5px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.sidebar .logout {
    margin-top: auto;
}

.sidebar .muted {
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    margin-bottom: 8px;
}

.logout-btn {
    background: rgba(255,255,255,0.08);
    padding: 10px;
    border-radius: 8px;
    display: inline-block;
    color: #fff;
    text-decoration: none;
}

/* =======================
   MAIN CONTENT
   ======================= */
.main {
    margin-left: 290px;
    flex: 1;
    padding: 25px 30px;
    transition: margin-left .35s cubic-bezier(.2,.9,.2,1);
    background-color: #f8f9fa;
    min-height: 100vh;
}

.main.full { margin-left: 0; }

/* =======================
   MENU BUTTON
   ======================= */
.menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border-radius: 10px;
    border: none;
    background: #2686e6;
    color: #fff;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transition: transform .12s ease, background .2s ease;
    font-size: 16px;
}

.menu-btn:hover { background: #1b5fa7; }
.menu-btn:active { transform: scale(0.97); }

/* =======================
   OVERLAY FOR MOBILE
   ======================= */
.overlay {
    position: fixed;
    left: 0; top: 0; right: 0; bottom: 0;
    background: rgba(2,6,23,0.45);
    z-index: 30;
    opacity: 0;
    pointer-events: none;
    transition: opacity .25s ease;
}

.overlay.show {
    opacity: 1;
    pointer-events: auto;
}

/* =======================
   CARD & PAYMENT INFO
   ======================= */
.card {
    background: #fff;
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    transition: transform .3s ease, box-shadow .3s ease, opacity .3s ease;
    opacity: 0;
    transform: translateY(10px);
    animation: cardEnter .45s forwards;
}

.card:nth-child(1){ animation-delay: .05s; }
.card:nth-child(2){ animation-delay: .1s; }
.card:nth-child(3){ animation-delay: .15s; }

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

@keyframes cardEnter { to { opacity: 1; transform: translateY(0); } }

/* =======================
   HEADINGS & COLORS
   ======================= */
h1 { color: #2686e6; }
h3 { color: #174736; }
h4 { color: #333; }
h5 { color: #555; }

/* =======================
   RESPONSIVE
   ======================= */
@media (max-width: 1100px) { .grid { grid-template-columns: repeat(3,1fr); } }
@media (max-width: 880px)  { .grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 680px){
    .sidebar { position: fixed; transform: translateX(-100%); }
    .sidebar.show { transform: translateX(0); }
    .main { margin-left: 0; }
    .menu-btn { width: 100%; padding: 12px; }
    .grid { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 480px){
    .grid { grid-template-columns: 1fr; }
    .menu-btn { padding: 10px; font-size: 14px; }
}

/* =======================
   ACCESSIBILITY
   ======================= */
a:focus, button:focus { outline: 3px solid #2686e6; outline-offset: 2px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    function toggleSidebar() {
        const isOpen = sidebar.classList.contains('show');
        if (!isOpen) {
            sidebar.classList.add('show');
            overlay.classList.add('show');
            menuBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        } else {
            closeSidebar();
        }
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        menuBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    // Toggle sidebar on menu button
    menuBtn.addEventListener('click', toggleSidebar);

    // Close sidebar on overlay click
    overlay.addEventListener('click', closeSidebar);

    // Close sidebar when pressing Escape
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSidebar(); });

    // Ensure correct layout on resize
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (window.innerWidth > 680) {
                closeSidebar();
            }
        }, 150);
    });
});
</script>
