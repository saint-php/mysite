<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
include "config.php";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($fullname === '' || $email === '' || $password === '' ) {
        $message = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        // Check for existing email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Email is already registered.";
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("sss", $fullname, $email, $hash);
            if ($stmt->execute()) {
                $message = "Registration successful. You can now log in.";
            } else {
                $message = "Registration failed: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<nav>
    <a href="main/index.php">home</a>
    <a href="about.php">About</a>
    <a href="blog.php">Blog</a>
    <a href="portefolio.php">portefolio</a>
    <div class="animation start-home"></div>
</nav> 
<style>
    nav{
margin: 27px auto 0;
position:relative;
width: 590px;
height: 50px;
background-color: #2686e6;
border-radius: 8px;
font-size:0;
}

nav a{
line-height: 50px;
height: 100%;
font-size:15px;
display: inline-block;
position: relative;
z-index: 1;
text-decoration: none;
text-transform: uppercase;
text-align: center;
color:white;
cursor:pointer;
}
nav .animation  {
position: absolute;
 height: 100%;
top: 0; 
z-index: 0;
transition: all .5s ease Os; 
border-radius: 8px;
}
a:nth-child(1) {
width: 100px;
}
a:nth-child(2) {
  width: 110px;
}
a:nth-child(3) {
width: 100px;
}
a:nth-child(4) {
  width:160px;
}
a:nth-child(5) {
  width: 120px;
}
nav .start-home, a:nth-child(1):hover~.animation {
  width: 100px;
  left: 0;
  background-color: #1abc9c;
}
nav .start-about, a:nth-child(2):hover~.animation {
  width: 110px;
  left: 100px;
  background-color: #e74c3e;
}
nav .start-blog, a:nth-child(3):hover~.animation{
width: 100px;
left: 210px;
background-color: #3498db;
}
nav .start-portefolio, a:nth-child(4):hover~.animation{
  width:160px;
  left:310px;
  background-color: #9b59b6;
}
nav .start-contact, a:nth-child(5):hover~.animation {
  width: 120px;
  left: 470px;
  background-color: #e67e22;
}

    </style>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sign Up EPGA</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<div class="container">
    <h1>Sign Up</h1>
    <?php if ($message): ?>
        <div class="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="post" action="signup.php" autocomplete="off">
        <label>Full name</label>
        <input type="text" name="fullname" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="confirm" required>
        <button type="submit" name="signup">Sign Up</button>
    </form>
    <p>Already registered? <a href="index.php">Login</a></p>
</div>
</body>
</html>
