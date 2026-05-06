

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
session_start();

$conn = new mysqli("localhost", "root", "", "users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM info_user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$passportPath = "uploads/passports/" . basename($user['photo']);
$documentPath = "uploads/documents/" . basename($user['school_doc']);
?>

<body>
<div class="wrap" id="wrap">

    <!-- Sidebar and overlay remain unchanged -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="logo">EPGA</div>
            <div>
                <div style="font-weight:700">Services</div>
                <div class="muted" style="font-size:12px">Candidate Portal</div>
            </div>
        </div>

        <nav class="nav" role="navigation" aria-label="Main navigation">
            <a href="dashboard.php">🏠 Home</a><br>
            <a href="profile.php">👤 My Profile</a><br>
            <a href="../results/admin/view.php">🖨️ Print Exam Slip</a><br>
            <a href="..\results\admin\register.php">📄 Register for Exams</a><br>
            <a href="#">📚 Study Online</a><br>
<a href="payment.php"> 💳payments</a>
            <a href="../results/admin/printphp">🧾 Print Result Slip</a><br>
        </nav>

        <div class="logout">
            <div class="muted" style="margin-bottom:8px">Need help? eaglespeakglobalacademy7@gmail.com</div>
            <a href="login/logout.php" style="background:rgba(255,255,255,0.08);padding:10px;border-radius:8px;display:inline-block;color:#fff;text-decoration:none">🔒 Logout</a>
        </div>
    </aside>

    <div class="main">

    <!-- Menu button for mobile -->
    <button id="menuBtn" class="menu-btn" aria-label="Toggle menu">☰ Menu</button>

    <!-- User profile cards -->
    <div class="user-profile">
        <div class="user-card">
            <h2>Welcome, <?php echo htmlspecialchars($user['fname']); ?></h2>
            <div class="user-details">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
                <p><strong>Class:</strong> <?php echo htmlspecialchars($user['class_level']); ?></p>
                <p><strong>Country:</strong> <?php echo htmlspecialchars($user['country']); ?></p>
                <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($user['registration_number']); ?></p>
            </div>
        </div>

       
            <h3>Your Passport</h3>

<img src="
<?php echo
$passportPath = "../uploads/passport/" . basename($user['photo']);?>" width="180" style="border-radius:10px; border:1px solid #ccc;">


<h3>Uploaded School Document</h3>

<?php 
$documentPath = "../uploads/document/" . basename($user['school_doc']);
?>

<!-- View document in a new tab -->
<a href="<?php echo $documentPath; ?>" target="_blank" style="text-decoration:none;">
    <button style="padding:10px 15px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer;">
        View Document
    </button>
</a>

<!-- Download document -->
<a href="<?php echo $documentPath; ?>" download style="text-decoration:none;">
    <button style="padding:10px 15px; background:#007bff; color:white; border:none; border-radius:5px; cursor:pointer;">
        Download Document
    </button>
</a>
    
</div>
<style>

/* Sidebar improvements */
 .sidebar{
        width:270px;
        background: #174736;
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


/* Menu button */
.menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 10px;
    border: none;
    background: #2563eb; /* primary blue */
    color: #ffffff;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(37,99,235,0.35);
    transition: transform 0.12s ease, background 0.2s ease;
    margin-bottom: 15px;
}

.menu-btn:hover {
    background: #1d4ed8;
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
    color: #e5e7eb;
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.nav a:hover {
    background: rgba(255,255,255,0.08);
    color: #ffffff;
}

.menu-btn:active {
    transform: scale(0.98);
}

/* Main content shifts when sidebar is open on desktop */
.main {
    margin-left: 270px;
    transition: margin-left 0.35s cubic-bezier(.2,.9,.2,1);
    padding: 20px 28px;
    background: #f8fafc;
}

/* Full width main content when sidebar hidden */
.main.full {
    margin-left: 0;
}

/* Responsive adjustments */
@media (max-width: 880px) {
    .sidebar {
        position: fixed;
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .main {
        margin-left: 0;
    }
}
</style>

<script>
// Toggle sidebar on mobile
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    menuBtn.addEventListener('click', function() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
);
</script>

<script>
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('show');
    document.getElementById('overlay').classList.remove('show');
}
</script>
</body>
