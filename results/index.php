<!-- Apple Touch Icon for iOS -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

<!-- Favicon PNGs -->
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">

<!-- Site Manifest (optional, for PWA) -->
<link rel="manifest" href="/site.webmanifest">


<?php
session_start();

/* Results database */
$conn = new mysqli("localhost", "root", "", "admin_user");
if ($conn->connect_error) {
    die("Results DB Connection failed: " . $conn->connect_error);
}

/* Registration database (scratch cards) */
$conn_reg = new mysqli("localhost", "root", "", "registration_form");
if ($conn_reg->connect_error) {
    die("Registration DB Connection failed: " . $conn_reg->connect_error);
}

$message = "";


/* ================= HANDLE FORM SUBMISSION ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reg_no = trim($_POST['reg_no'] ?? '');
    $pin    = trim($_POST['pin'] ?? '');
    $year   = trim($_POST['year'] ?? '');
    $exam   = trim($_POST['examination_type'] ?? '');
    $term   = trim($_POST['term'] ?? '');

    if (empty($reg_no) || empty($pin) || empty($year) || empty($exam) || empty($term)) {
        $_SESSION['error'] = "⚠️ All fields are required!";
        header("Location: index.php");
        exit;
    }

    /* ================= CHECK SCRATCH CARD ================= */
    $stmt = $conn_reg->prepare(
    "SELECT id, is_used FROM scratch_cards WHERE pin = ?"
);
$stmt->bind_param("s", $pin);
$stmt->execute();
$card = $stmt->get_result()->fetch_assoc();
$stmt->close();

   
    if (!$card) {
        $_SESSION['error'] = "❌ Invalid Scratch Card PIN.";
        header("Location: index.php");
        exit;
    }

    if ($card['is_used']) {
        $_SESSION['error'] = "❌ This Scratch Card PIN has already been used.";
        header("Location: index.php");
        exit;
    }

    /* ================= CHECK STUDENT ================= */
    $stmt = $conn->prepare("SELECT id FROM admin_user WHERE reg_no = ?");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$student) {
        $_SESSION['error'] = "❌ Invalid Registration Number.";
        header("Location: index.php");
        exit;
    }

    /* ================= CHECK IF RESULT EXISTS ================= */
    $stmt = $conn->prepare(
        "SELECT id FROM admin_user
         WHERE reg_no = ?
         AND exam_year = ?
         AND examination_type = ?
         AND term = ?
         LIMIT 1"
    );
    $stmt->bind_param("ssss", $reg_no, $year, $exam, $term);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows === 0) {
        $_SESSION['error'] = "❌ Result not found for this student.";
        header("Location: index.php");
        exit;
    }

    /* ================= MARK PIN AS USED ================= */
   $stmt = $conn_reg->prepare(
    "UPDATE scratch_cards
     SET is_used = 1, used_at = NOW(), used_by = ?
     WHERE id = ?"
);
$stmt->bind_param("ii", $student['id'], $card['id']);
$stmt->execute();
$stmt->close();

    /* ================= SAVE SESSION & REDIRECT ================= */
    $_SESSION['reg_no'] = $reg_no;
    $_SESSION['exam_year'] = $year;
    $_SESSION['examination_type'] = $exam;
    $_SESSION['term'] = $term;

    header("Location: admin/print.php");
    exit;
}
?>






<link rel="apple-touch-icon" sizes="180x180" href="../apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="../favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="../favicon-16x16.png">
<link rel="manifest" href="../site.webmanifest">
<link rel="icon" type="image/x-icon" href="../favicon.ico">

<!-- Updated responsive navigation with dropdown + hamburger menu.
     Your text content remains untouched; only nav improved. -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
/* BASIC RESET */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:sans-serif;}

/* NAV WRAPPER */
.navbar{
  width:100%;
  background:#2686e6;
  padding:10px 20px;
  position:relative;
}

/* NAV CONTENT */
.navbar ul{
  list-style:none;
  display:flex;
  justify-content:center;
  align-items:center;
  gap:20px;
}
.navbar ul li a{
  color:#fff;
  text-decoration:none;
  font-size:15px;
  text-transform:uppercase;
}

/* DROPDOWN */
.dropdown{
  position:relative;
}
.dropdown-content{
  display:none;
  position:absolute;
  background:#1a6fc2;
  min-width:140px;
  padding:10px 0;
  border-radius:6px;
  top:45px;
}
.dropdown-content a{
  display:block;
  padding:10px 15px;
  color:white;
}
.dropdown-content a:hover{
  background:#155b9c;
}
.dropdown:hover .dropdown-content{
  display:block;
}

/* HAMBURGER BUTTON */
.hamburger{
  display:none;
  flex-direction:column;
  cursor:pointer;
  position:absolute;
  right:20px;
  top:15px;
}
.hamburger span{
  width:28px;
  height:3px;
  background:white;
  margin-bottom:5px;
  border-radius:3px;
}

/* MOBILE STYLES */
@media(max-width:768px){
  .navbar ul{
    display:none;
    flex-direction:column;
    background:#2686e6;
    width:100%;
    padding:15px 0;
  }
  .navbar ul.show{
    display:flex;
  }
  .hamburger{
    display:flex;
  }
  .dropdown-content{
    position:static;
  }
}
</style>
</head>
<body>

<!-- NAVIGATION BAR -->
<nav class="navbar">

  <!-- HAMBURGER ICON -->
  <div class="hamburger" onclick="document.querySelector('.navbar ul').classList.toggle('show');">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <ul>
    <li><a href="../login/dashboard.php">Dashboard</a></li>
    <li><a href="../blog.php">Blog</a></li>

    <li class="dropdown">
      <a href="../portefolio.php">Register ▾</a>
      <div class="dropdown-content">
        <a href="../portefolio.php">Register</a>
        <a href="../images/gallery.php">Gallery</a>
        
      </div>
    </li>

    <li class="dropdown">
      <a href="../about.php">About ▾</a>
      <div class="dropdown-content">
        <a href="../team.php">Team</a>
        <a href="../history.php">History</a>
        <a href="../vision.php">Vision</a>
      </div>
    </li>

    <li><a href="../contact.php">Contact</a></li>
  </ul>
</nav>
<br>







<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Check Result</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body { margin:0; font-family:Segoe UI, sans-serif; background:#f5f7fa; }
.container { display:flex; min-height:100vh; }
.left { width:40%; background:#2a93f5; color:#fff; padding:40px; text-align:center; }
.left img { width:120px; border-radius:8px; }
.left h1 { margin-top:50px; }
.left h4 { margin-top:30px; line-height:1.8; }
.right { width:60%; display:flex; justify-content:center; align-items:center; }
.form-box { background:#fff; width:380px; padding:35px; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,.1); text-align:center; }
select, input { width:100%; height:42px; margin-bottom:15px; border-radius:6px; border:1px solid #aaa; text-align:center; }
button { width:100%; height:45px; background:#2c6d2c; color:#fff; border:none; border-radius:6px; cursor:pointer; }
button:hover { background:#245824; }
.message { margin-top:15px; font-weight:bold; color:red; }
@media(max-width:800px){ .container{flex-direction:column;} .left,.right{width:100%;} }
</style>
</head>

<body>
<div class="container">

<div class="left">
    <img src="photos/logo.jpg">
    <h1>CANDIDATES RESULTS</h1>
    <h4>
        Step 1: Select Exam Year, Type & Term<br>
        Step 2: Enter Scratch Card PIN<br>
        Step 3: Enter Registration Number<br>
        Step 4: Click Check Result
    </h4>
</div>

<div class="right">
<div class="form-box">
<h2>Check Result</h2>

<form method="POST">
    <select name="year" required>
        <option value="">-- Examination Year --</option>
        <option>2021</option>
        <option>2022</option>
        <option>2023</option>
        <option>2024</option>
        <option>2025</option>
        <option>2026</option>
        <option>2027</option>
        <option>2028</option>
        <option>2029</option>
        <option>2030</option>
    </select>

    <select name="examination_type" required>
        <option value="">-- Examination Type --</option>
        <option>Terminal</option>
        <option>Promotional</option>
        <option>Interview</option>
    </select>

    <select name="term" required>
        <option value="">-- Select Term --</option>
        <option>First Term</option>
        <option>Second Term</option>
        <option>Third Term</option>
    </select>

    <input type="text" name="pin" placeholder="Scratch Card PIN" required>
    <input type="text" name="reg_no" placeholder="Registration Number" required>

    <button type="submit">Check Result</button>
</form>
<a href="student/buy_scratchcard.php">
Don't have a scratch card pin? <br> Purchase one </a>
<?php
if (isset($_SESSION['error'])) {
    echo "<div class='message'>" . htmlspecialchars($_SESSION['error']) . "</div>";
    unset($_SESSION['error']);
}
?>

</div>
</div>
</div>
</body>
</html>
