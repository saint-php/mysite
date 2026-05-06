


<?php
session_start();

$conn = new mysqli("localhost", "root", "", "users");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM info_user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<?php
$fname = trim($user['fname'] ?? '');
$lname = trim($user['last_name'] ?? '');

$initials = '';

if ($fname !== '') {
    $initials .= mb_substr($fname, 0, 1);
}
if ($lname !== '') {
    $initials .= mb_substr($lname, 0, 1);
}

$initials = strtoupper($initials);

/* Random color (consistent per user if ID exists) */
$colors = ['#1abc9c', '#3498db', '#9b59b6', '#e67e22', '#e74c3c'];
$colorIndex = isset($user['id']) ? $user['id'] % count($colors) : rand(0, count($colors) - 1);
$bgColor = $colors[$colorIndex];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>User Dashboard</title>

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<style>
/* ...All your original CSS unchanged... */
    :root{
        --bg: #f3f6f9;
        --sidebar: #1b4d3e;
        --accent: #2aa7a0;
        --card: rgba(255,255,255,0.85);
        --glass: rgba(255,255,255,0.6);
        --muted: #667085;
        --shadow: 0 8px 24px rgba(16,24,40,0.08);
    }

    *{box-sizing:border-box}
    body {
        margin: 0;
        font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        background: var(--bg);
        color: #0f172a;
        -webkit-font-smoothing:antialiased;
        -moz-osx-font-smoothing:grayscale;
    }

    /* LAYOUT */
    .wrap{
        min-height:100vh;
        display:flex;
        transition:filter .3s ease;
    }

    /* SIDEBAR */
    .sidebar{
        width:270px;
        background: linear-gradient(180deg,var(--sidebar), #174736);
        color: #fff;
        padding:22px 18px;
        position:fixed;
        left:0;top:0;bottom:0;
        transform:translateX(0);
        transition:transform .35s cubic-bezier(.2,.9,.2,1);
        z-index:40;
        box-shadow: 4px 0 18px rgba(9,30,66,0.06);
        display:flex;flex-direction:column;
    }

    .sidebar.collapsed{ transform:translateX(-100%); }

    .brand{
        display:flex;align-items:center;gap:10px;margin-bottom:18px
    }
    .brand .logo{
        width:44px;height:44px;border-radius:8px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;font-weight:700
    }

    .nav{
        margin-top:10px;display:flex;flex-direction:column;gap:6px;overflow:auto;padding-bottom:30px
    }
    .nav a{
        color:#e6f3f0;text-decoration:none;padding:10px 12px;border-radius:8px;font-size:14px;display:flex;align-items:center;gap:10px;transition:background .18s ease,transform .18s ease
    }
    .nav a:hover{ background: rgba(255,255,255,0.06); transform:translateX(4px)}

    .sidebar .logout{ margin-top:auto }
    .sidebar .muted{ color: rgba(255,255,255,0.7); font-size:13px }

    /* TOPBAR */
    .main{
        margin-left:270px;flex:1;padding:20px 28px;transition:margin-left .35s cubic-bezier(.2,.9,.2,1)
    }
    .main.full{ margin-left:0 }

    .topbar{
        display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px
    }
    .menu-btn{
        display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:10px;border:none;background:var(--sidebar);color:white;cursor:pointer;box-shadow:var(--shadow);transition:transform .12s ease
    }
    .menu-btn:active{ transform:scale(.98) }

    .search{
        flex:1;max-width:480px;margin-left:8px;display:flex;align-items:center;background:var(--card);backdrop-filter:blur(6px);border-radius:10px;padding:8px 12px;box-shadow:var(--shadow)
    }
    .search input{border:0;background:transparent;outline:none;font-size:14px;width:100%}

    .profile{display:flex;align-items:center;gap:12px}
   .avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: bold;
    font-size: 16px;
    text-transform: uppercase;
    user-select: none;
}


    /* DASHBOARD HEADER CARD */
    .hero{
        background:linear-gradient(90deg, rgba(255,255,255,0.8), rgba(255,255,255,0.6));
        padding:18px;border-radius:12px;display:flex;align-items:center;justify-content:space-between;gap:20px;box-shadow:var(--shadow)
    }
    .hero .left{display:flex;flex-direction:column}
    .hero h1{margin:0;font-size:20px}
    .hero p{margin:6px 0 0;color:var(--muted)}

    /* GRID CARDS */
    .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:18px}
    .card{background:var(--card);border-radius:12px;padding:20px;min-height:110px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;box-shadow:var(--shadow);transition:transform .18s ease, box-shadow .18s ease}
    .card:hover{ transform:translateY(-8px); box-shadow: 0 18px 40px rgba(16,24,40,0.12)}
    .card .icon{font-size:28px;margin-bottom:10px}
    .card .title{font-weight:600}

    /* small tweaks */
    .muted-text{color:var(--muted);font-size:13px}

    /* OVERLAY for mobile when sidebar open */
    .overlay{ position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(2,6,23,0.45);z-index:30;opacity:0;pointer-events:none;transition:opacity .25s ease }
    .overlay.show{ opacity:1; pointer-events:auto }

    /* RESPONSIVE */
    @media (max-width:1100px){ .grid{grid-template-columns:repeat(3,1fr)} }
    @media (max-width:880px){ .grid{grid-template-columns:repeat(2,1fr)} }
    @media (max-width:680px){
        .sidebar{ position:fixed; transform:translateX(-100%);} 
        .sidebar.show{ transform:translateX(0)}
        .main{ margin-left:0 }
        .menu-btn{ background:var(--accent) }
        .grid{ grid-template-columns: repeat(2,1fr) }
        .hero{ flex-direction:column;align-items:flex-start }
    }
    @media (max-width:480px){
        .grid{ grid-template-columns:1fr }
        .menu-btn{ padding:8px }
        .hero h1{ font-size:18px }
        .search{ max-width:unset }
    }

    /* subtle entrance animations */
    .card{ opacity:0; transform:translateY(10px); animation:enter .45s forwards }
    .card:nth-child(1){ animation-delay:.05s }
    .card:nth-child(2){ animation-delay:.10s }
    .card:nth-child(3){ animation-delay:.15s }
    .card:nth-child(4){ animation-delay:.20s }
    .card:nth-child(5){ animation-delay:.25s }
    .card:nth-child(6){ animation-delay:.30s }
    .card:nth-child(7){ animation-delay:.35s }
    .card:nth-child(8){ animation-delay:.40s }

    @keyframes enter{ to{opacity:1; transform:none} }

    /* accessible focus states */
    a:focus, button:focus{ outline:3px solid rgba(42,167,160,0.18); outline-offset:2px }
</style>
</head>
<body>
<div class="wrap" id="wrap">

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="logo">EPGA</div>
            <div>
                <div style="font-weight:700">Services</div>
                <div class="muted" style="font-size:12px">Candidate Portal</div>
            </div>
        </div>

        <nav class="nav" role="navigation" aria-label="Main navigation">
            <a href="#">🏠 Home</a>
            <a href="profile.php">👤 My Profile</a>
            <a href="../results/admin/view.php">🖨️ Print Exam Slip</a>
            <a href="..\results/admin\register.php">📄 Register for Exams</a>
            <a href="#">📚 Study Online</a>
            <a href="payment.php"> 💳payments</a>
            <a href="../results/admin/print.php">🧾 Print Result Slip</a>
            <a href="../results/admin/index.php">Go to Results Admin</a>
        </nav>

        <div class="logout">
            <div class="muted" style="margin-bottom:8px">Need help? eaglespeakglobalacademy7@gmail.com</div>
            <a href="login/logout.php" style="background:rgba(255,255,255,0.08);padding:10px;border-radius:8px;display:inline-block;color:#fff;text-decoration:none">🔒 Logout</a>
        </div>
    </aside>

    <div class="overlay" id="overlay" onclick="closeSidebar()" aria-hidden="true"></div>

    <main class="main" id="main">
        <div class="topbar">
            <div style="display:flex;align-items:center">
                <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="sidebar" onclick="toggleSidebar()">☰ Menu</button>
                <div class="search" role="search" aria-label="Search">
                    <input type="search" placeholder="Search services, slips, payments..." aria-label="Search services" />
                </div>
            </div>

            <div class="profile">
                <div style="text-align:right;margin-right:8px">
                    <div style="font-weight:700">Welcome back</div>
                    <div class="muted-text"><?php echo htmlspecialchars($user['username']); ?></div>
                </div>

                <div class="avatar" style="background-color: <?php echo $bgColor; ?>;">
                    <?php echo htmlspecialchars($initials); ?>
                </div>
            </div>
        </div>

        <section class="hero" aria-labelledby="dashboard-heading">
            <div class="left">
                <h1 id="dashboard-heading">Candidate's Dashboard</h1>
                <p class="muted-text"> Year: 
                    <script src="https://cdn.logwork.com/widget/text.js"></script>
                    <a href="https://logwork.com/clock-widget/" class="clock-widget-text" data-timezone="Africa/Lagos" data-language="en">Nigeria</a>
                </p>
            </div>
            <div class="right muted-text"><?php echo htmlspecialchars($user['registration_number']); ?></div>
        </section> 

        <div class="grid" aria-live="polite">
            <a class="card" href="profile.php" role="button">
                <div class="icon">👤</div>
                <div class="title">My Profile</div>
            </a>

            <a class="card" href="#" role="button">
                <div class="icon">🖨️</div>
                <div class="view_student.php">Print Exam Slip</div>
            </a>

            <a class="card" href="..\results\admin\register.php" role="button">
                <div class="icon">📄</div>
                <div class="title">Register for Exams</div>
            </a>

            <a class="card" href="#" role="button">
                <div class="icon">📚</div>
                <div class="title">Study Online</div>
            </a>


<a class="card" href="payment.php" role="button">
                <div class="icon">💳</div>
                <div class="title">payments</div>
            </a>



            <a class="card" href="../results/admin/print.php" role="button">
                <div class="icon">🧾</div>
                <div class="title">Print Result Slip</div>
            </a>
        </div>

    </main>
</div>

<script>

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');
    const main = document.getElementById('main');

    function toggleSidebar(){
        const isOpen = sidebar.classList.contains('show');
        if(!isOpen){
            sidebar.classList.add('show');
            overlay.classList.add('show');
            menuBtn.setAttribute('aria-expanded','true');
            document.body.style.overflow = 'hidden';
        } else {
            closeSidebar();
        }
    }

    function closeSidebar(){
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        menuBtn.setAttribute('aria-expanded','false');
        document.body.style.overflow = '';
    }

    // close sidebar when pressing Escape
    document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeSidebar(); });

    // ensure correct layout on resize (desktop -> mobile)
    let resizeTimer;
    window.addEventListener('resize', ()=>{
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(()=>{
            if(window.innerWidth > 680){
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                menuBtn.setAttribute('aria-expanded','false');
            }
        },150);
    });


</script>
</body>
</html>
