
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
include "connctx.php"; // connection to RESULTS database

$message = "";
$passportPreview = "";

$subjectList = [
    "Mathematics", "English Language", "Economics", "Civic Education",
    "Christian Religious Studies", "Literature", "Government", "Biology",
    "Physics", "Chemistry", "Agricultural Science", "ICT", "Marketing",
    "Hausa", "Accounting", "Commerce", "Geography"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {

    $fname    = trim($_POST['fname'] ?? '');
    $regNo    = trim($_POST['reg_no'] ?? '');
    $examType = trim($_POST['examination_type'] ?? '');
    $class = trim($_POST['class'] ?? '');

    $subjects = [];
    for ($i = 1; $i <= 7; $i++) {
        $subjects[] = trim($_POST["subject$i"] ?? '');
    }

    /* ================= BASIC VALIDATION ================= */
    if (empty($fname) || empty($regNo) || empty($examType)|| empty($class) || in_array("", $subjects)) {
        $message = "<span style='color:red;'>⚠️ Please fill in all fields.</span>";
    }

    elseif (count($subjects) !== count(array_unique($subjects))) {
        $message = "<span style='color:red;'>⚠️ Duplicate subjects are not allowed.</span>";
    }

    /* ================= CHECK REG NO EXISTS IN users DB ================= */
    else {

        // CHECK REG NUMBER EXISTS IN users.info_user
        $check = $conn->prepare(
            "SELECT id FROM users.info_user WHERE registration_number = ?"
        );
        $check->bind_param("s", $regNo);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            $message = "<span style='color:red;'>⚠️ Registration number does not exist.</span>";
            $check->close();
        }

        /* ================= CHECK REG NO NOT USED IN RESULTS ================= */
        else {
            $check->close();

            $dup = $conn->prepare(
                "SELECT id FROM info_user WHERE reg_no = ?"
            );
            $dup->bind_param("s", $regNo);
            $dup->execute();
            $dup->store_result();

            if ($dup->num_rows > 0) {
                $message = "<span style='color:red;'>⚠️ Registration number already used.</span>";
                $dup->close();
            }

            /* ================= FILE VALIDATION ================= */
            else {
                $dup->close();

                if (!isset($_FILES['passport']) || $_FILES['passport']['error'] !== 0) {
                    $message = "<span style='color:red;'>⚠️ Passport upload failed.</span>";
                } else {

                    $allowedTypes = ['image/jpeg', 'image/png'];
                    $maxSize = 2 * 1024 * 1024;

                    if (!in_array($_FILES['passport']['type'], $allowedTypes)) {
                        $message = "<span style='color:red;'>⚠️ Only JPG and PNG allowed.</span>";
                    }
                    elseif ($_FILES['passport']['size'] > $maxSize) {
                        $message = "<span style='color:red;'>⚠️ Image must not exceed 2MB.</span>";
                    }
                    elseif (!getimagesize($_FILES['passport']['tmp_name'])) {
                        $message = "<span style='color:red;'>⚠️ Invalid image file.</span>";
                    }
                    else {

                        /* ================= UPLOAD ================= */
                        $uploadDir = "../../uploads/passport/";
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

                        $ext = pathinfo($_FILES['passport']['name'], PATHINFO_EXTENSION);
                        $passportName = uniqid("passport_", true) . "." . $ext;
                        $passportPath = $uploadDir . $passportName;

                        move_uploaded_file($_FILES['passport']['tmp_name'], $passportPath);

                        /* ================= INSERT ================= */
                        $sql = "INSERT INTO info_user
                        (reg_no, fname, class, subject1, subject2, subject3, subject4, subject5, subject6, subject7, examination_type, passport)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param(
                            "ssssssssssss",
                            $regNo,
                            $fname,
                            $class,
                            $subjects[0], $subjects[1], $subjects[2],
                            $subjects[3], $subjects[4], $subjects[5], $subjects[6],
                            $examType,
                            $passportName
                        );

                        if ($stmt->execute()) {
                            $message = "<span style='color:green;font-weight:bold;'>✅ Registration successful!</span>";
                            $passportPreview = "<img src='../../uploads/passport/$passportName' width='120' style='margin-top:10px;border:1px solid #ccc;'>";
                        } else {
                            $message = "<span style='color:red;'>❌ Database error.</span>";
                        }

                        $stmt->close();
                    }
                }
            }
        }
    }
}
?>



<!-------------------------------------
    HTML FORM UI
-------------------------------------->
<html>
<head>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

.container {
    width: 40%;
    margin: 40px auto;
    padding: 39px;
    background: #fff;
    box-shadow: 0px 0px 10px #ccc;
    border-radius: 10px;
}

input, select {
    width: 100%;
    padding: 8px;
    margin: 6px 0 15px;
    border: 1px solid #aaa;
    border-radius: 5px;
}

button {
    background: #0078ff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #005fcc;
}


/* SIDEBAR */
    .sidebar{
        width:270px;
        background:  #174736;
        color: #fff;
        padding:22px 10px;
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
        .menu-btn{ background: #174736 }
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
            <a href="../../login/dashboard.php">🏠 Home</a>
            <a href="../../login/profile.php">👤 My Profile</a>
            <a href="view.php">🖨️ Print Exam Slip</a>
            <a href="">📄 Register for Exams</a>
            <a href="#">📚 Study Online</a>
            
            <a href="print.php">🧾 Print Result Slip</a>
            <a href="../../login/admin_student.php">Go to Results Admin</a>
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
    <h2>Enter Student Info</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Full Name:</label>
        <input type="text" name="fname" required>
<label>Registration Number:</label>
<input type="text" name="reg_no" required placeholder="e.g. EPGA/0000/000">


        <label>Class:</label>
       <select name="class" required>
            <option value="">--Select Your Class--</option>
            <option>JSS1</option>
            <option>JSS2</option>
            <option>JSS3</option>
            <option>SS1A </option>
            <option>SS1B</option>
            <option>SS2A</option>
            <option>SS2B</option>
            <option>SS2C</option>
            <option>SS3A</option>
            <option>SS3B</option>
            <option>SS3C</option>
        </select>





        <label>Examination Type:</label>
        <select name="examination_type" required>
            <option value="">--Select Exam Type--</option>
            <option>PROMOTIONAL</option>
            <option>TERMINAL</option>
        </select>

        <h3>Enter 7 Subjects</h3>

        <?php for ($i = 1; $i <= 7; $i++): ?>

    <?php if ($i === 1): ?>
        <!-- Subject 1: Mathematics (LOCKED) -->
        <select name="subject1" required readonly>
            <option value="Mathematics" selected>Mathematics</option>
        </select>

    <?php elseif ($i === 2): ?>
        <!-- Subject 2: English Language (LOCKED) -->
        <select name="subject2" required readonly>
            <option value="English Language" selected>English Language</option>
        </select>

    <?php else: ?>
        <!-- Subjects 3–7 (Maths & English removed) -->
        <select name="subject<?= $i ?>" required>
            <option value="">--Select Subject--</option>
            <?php foreach ($subjectList as $subject): ?>
                <?php if ($subject !== "Mathematics" && $subject !== "English Language"): ?>
                    <option><?= $subject ?></option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

<?php endfor; ?>

        <label>Upload Passport (JPG/PNG, max 2MB):</label>
        <input type="file" name="passport" accept=".jpg,.jpeg,.png" required>

        <button type="submit" name="btn">Submit</button>
    </form>

    <p><?= $message ?></p>
    <?= $passportPreview ?>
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
