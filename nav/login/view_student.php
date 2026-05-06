
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
include "connctx.php"; // Database connection

$student = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_no = isset($_POST['reg_no']) ? trim($_POST['reg_no']) : '';

    if ($reg_no === '') {
        $error = "Please enter a registration number.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM info_user WHERE reg_no = ?");
        $stmt->bind_param("s", $reg_no);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
        } else {
            $error = "Student not found.";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registered Student Info</title>
<style>
/* ================= PRINT STYLES ================= */
@media print {
    body {
        background: #fff;
    }

    .container {
        width: 100% !important;
        margin: 0 !important;
        box-shadow: none;
        border-radius: 0;
    }

    img.passport {
        float: right;
        width: 150px;
        margin: 0 0 10px 20px;
        page-break-inside: avoid;
        display: block !important; /* ensures image prints */
    }

    .print-btn {
        display: none;
    }
}

/* ================= SCREEN STYLES ================= */
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

.container {
    width: 50%;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    box-shadow: 0 0 10px #ccc;
    border-radius: 10px;
}

img.passport {
    float: right;              /* key change */
    width: 150px;
    border: 1px solid #ccc;
    margin: 0 0 10px 20px;
}

h2, h3 {
    color: #333;
}

p {
    margin: 5px 0;
    clear: both; /* prevents text wrapping under image */
}

form {
    margin-bottom: 20px;
}

input[type="text"] {
    padding: 8px;
    width: 80%;
    font-size: 16px;
}

input[type="submit"],
button {
    padding: 8px 16px;
    font-size: 16px;
    cursor: pointer;
}

.error {
    color: red;
    margin-bottom: 15px;
}


 /* SIDEBAR */
    .sidebar{
        width:270px;
        background:  #174736;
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
            <a href="view_student.php">🖨️ Print Exam Slip</a>
            <a href="..\results/admin\register.php">📄 Register for Exams</a>
            <a href="#">📚 Study Online</a>
            <a href="#">💳 Payments</a>
            <a href="../results/admin/print.php">🧾 Print Result Slip</a>
            <a href="admin_student.php">Go to Results Admin</a>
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
                
                </div>
            </div>
<div class="container">
    <h2>Find Student by Registration Number</h2>
    
    <form method="post" action="">
        <input type="text" name="reg_no" placeholder="Enter Registration Number" value="<?= isset($_POST['reg_no']) ? htmlspecialchars($_POST['reg_no']) : '' ?>" required>
        <input type="submit" value="Search">
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($student): ?>
        <h3>Registered Student Info</h3>
        
            <img src=" 
<?php echo
$passportPath = "../uploads/passport/" . basename($student['passport']);?>" class="passport" alt="passport
">
        </p>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($student['fname']) ?></p>
        <p><strong>Registration Number:</strong> <?= htmlspecialchars($student['reg_no']) ?></p>
        <p><strong>Examination Type:</strong> <?= htmlspecialchars($student['examination_type']) ?></p>
        <p><strong>Subjects Chosen:</strong>
            <?= htmlspecialchars(implode(", ", [
                $student['subject1'], $student['subject2'], $student['subject3'],
                $student['subject4'], $student['subject5'], $student['subject6'], $student['subject7']
            ])) ?>
        </p>
 
    <?php endif; ?>
    <div class="print-btn">
    <button onclick="window.print()">Print</button>
</div>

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




 