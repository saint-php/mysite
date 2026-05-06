
<?php
session_start();
include "config.php";

// ---- Login attempt settings ----
$maxAttempts = 10;
$lockoutTime = 180; // 3 minutes

$_SESSION['login_attempts'] ??= 0;
$_SESSION['lockout_until'] ??= 0;

$message = "";
$remainingTime = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    if (time() < $_SESSION['lockout_until']) {
        $remainingTime = $_SESSION['lockout_until'] - time();
        $message = "Too many failed attempts. Please wait.";
    } else {

        $identity = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($identity === '' || $password === '') {
            $message = "Please enter email/username and password.";
        } else {

            $stmt = $conn->prepare("
                SELECT id, fname, last_name, pass 
                FROM info_user 
                WHERE email = ? OR username = ?
            ");
            $stmt->bind_param("ss", $identity, $identity);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row['pass'])) {

                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['lockout_until'] = 0;

                    $_SESSION['user_id']  = $row['id'];
                    $_SESSION['fullname'] = $row['fname'].' '.$row['last_name'];

                    header("Location: dashboard.php");
                    exit();
                }
            }

            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= $maxAttempts) {
                $_SESSION['lockout_until'] = time() + $lockoutTime;
                $remainingTime = $lockoutTime;
                $message = "Too many failed attempts. Locked for 3 minutes.";
            } else {
                $left = $maxAttempts - $_SESSION['login_attempts'];
                $message = "Invalid credentials. Attempts left: $left.";
            }

            $stmt->close();
        }
    }
}
?>




<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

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
    <li><a href="../index.php">Home</a></li>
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
        <a href="../istory.php">History</a>
        <a href="../vision.php">Vision</a>
      </div>
    </li>

    <li><a href="../contact.php">Contact</a></li>
  </ul>
</nav>





<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EPGA Account Login</title>
  <link rel="stylesheet" type="text/css" href="style/style.css">
</head>

<body>



<div class="container">
<h1>Login</h1>

<?php if ($message): ?>
<div class="alert"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="index.php" autocomplete="off">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" id="password" required>

    <?php
    $locked = time() < $_SESSION['lockout_until'];
    $remaining = $_SESSION['lockout_until'] - time();
    ?>

    <label>
        <input type="checkbox" id="accept" required>
        Accept <a href="../privacy.php" target="_blank">Privacy Policy</a> |
        <a href="../terms.php" target="_blank">Terms & Conditions</a>
    </label>

    <button type="submit" name="login" id="loginBtn" <?= $locked ? 'disabled' : '' ?>>
        Login
    </button>

    <?php if ($locked): ?>
        <p id="countdown" style="color:red;font-weight:bold;"></p>
    <?php endif; ?>

    <p>Don't have an account? <a href="../portefolio.php"> Sign up</a>
