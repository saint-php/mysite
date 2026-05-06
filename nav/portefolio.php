<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<?php
session_start();

/* ===================== DATABASE CONNECTION ===================== */
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("DB Connection failed");
}

$message = "";

/* ===================== FORM HANDLER ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn'])) {

    $fname        = trim($_POST['fname']);
    $lastname     = trim($_POST['lastname']);
    $othernames   = trim($_POST['othernames']);
    $username     = trim($_POST['username']);
    $email        = trim($_POST['email']);
    $password     = $_POST['password'];
    $confirm      = $_POST['confirm_password'];
    $country      = $_POST['country'];
    $datetime     = $_POST['datetime'];
    $phone        = $_POST['phone'];
    $gender       = $_POST['gender'];
    $class        = $_POST['classes'];

    /* ===================== PASSWORD CHECK ===================== */
    if ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {

        /* ===================== HASH PASSWORD ===================== */
        $hash = password_hash($password, PASSWORD_DEFAULT);

        /* ===================== CHECK DUPLICATE USER ===================== */
        $check = $conn->prepare(
            "SELECT id FROM info_user WHERE email=? OR username=?"
        );
        $check->bind_param("ss", $email, $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email or Username already exists.";
        } else {

            /* ===================== UPLOAD FILES ===================== */
            if (!is_dir("uploads/document")) mkdir("uploads/document", 0777, true);
            if (!is_dir("uploads/passport")) mkdir("uploads/passport", 0777, true);

            $schoolDoc = "uploads/document/" . time() . "_" . basename($_FILES['school_doc']['name']);
            $photo     = "uploads/passport/" . time() . "_" . basename($_FILES['photo']['name']);

            move_uploaded_file($_FILES['school_doc']['tmp_name'], $schoolDoc);
            move_uploaded_file($_FILES['photo']['tmp_name'], $photo);

            /* ===================== INSERT USER ===================== */
            $stmt = $conn->prepare("
                INSERT INTO info_user
                (fname, last_name, other_names, username, email, pass, country, datetime, phone, gender, class_level,
                 school_doc, photo)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "sssssssssssss",
                $fname, $lastname, $othernames, $username, $email, $hash,
                $country, $datetime, $phone, $gender, $class,
                $schoolDoc, $photo
            );

            if ($stmt->execute()) {


    // Generate registration number
    $user_id = $stmt->insert_id;
    $year    = date("Y");
    $reg_no  = "EPGA/$year/" . str_pad($user_id, 6, "0", STR_PAD_LEFT);

    $update = $conn->prepare(
        "UPDATE info_user SET registration_number=? WHERE id=?"
    );
    $update->bind_param("si", $reg_no, $user_id);
    $update->execute();

    // OPTIONAL: flash message
    $_SESSION['success'] = "Registration successful. Please log in.";

    // REDIRECT TO LOGIN PAGE
    header("Location: login/index.php");
    exit();
}

        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <!-- Stylesheet -->
    <link rel="stylesheet" type="text/css" href="form.css">

    <!-- Optional favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <!-- Font Awesome (for eye icon) -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</head>
<body>

<header class="glass-header">
    <div class="logo">EPGA Official<br> Website</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <nav class="nav-links" id="navLinks">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="blog.php">Blog</a>
    </nav>

    <!-- Hamburger -->
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>

<div class="body">
<div class="first_div">
<br><br><br><br>

<h1 style="padding:10px; margin-top:-20px; text-align:center;">Registration Form</h1>
<br>



<form action="" method="post" style="color:#fff" enctype="multipart/form-data">

First Name:
<input type="text" name="fname" placeholder="Enter your first name" required>

Last Name:
<input type="text" name="lastname" placeholder="Enter your last name" required>

Other Names:
<input type="text" name="othernames" placeholder="Enter your other names" required>

Username:
<input type="text" name="username" placeholder="Enter your user name" required>
<br><br>

<!-- PASSWORD FIELD WITH TOGGLE -->
<div class="password-container">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
    <i class="fas fa-eye" id="togglePassword"></i>
</div>
    <p id="matchMessage" style="color:red;display:none;">Passwords do not match</p>
<p id="matchSuccess" style="color:lightgreen;display:none;">Passwords match</p>



<br>

Email:
<input type="email" name="email" placeholder="Enter your email" required>

<label for="country">Select a Country:</label>
<select id="country" name="country" required>
  <option value="">--select country--</option>
  <option value="Nigeria">Nigeria</option>
  <option value="Ghana">Ghana</option>
  <option value="South Africa">South Africa</option>
  <option value="Canada">Canada</option>
  <option value="United States">United States</option>
</select>

<input type="datetime-local" name="datetime" required>
<br><br>

Tel No:
<input type="tel" name="phone" required>

Male <input type="radio" name="gender" value="male" required>
Female <input type="radio" name="gender" value="female" required>
<br><br>

<input type="radio" name="classes" value="creche" required> Creche
<input type="radio" name="classes" value="nursery"> Nursery
<input type="radio" name="classes" value="primary"> Primary
<input type="radio" name="classes" value="secondary"> Secondary

<h5>Provide a valid document of verification from previous school</h5>
<input type="file" name="school_doc" required>

<h5>Passport</h5>
<input type="file" id="photo" name="photo" accept="image/*" required>
<br><br>

<!-- LIVE NIGERIA TIME -->
<script src="https://cdn.logwork.com/widget/clock.js"></script>
<a href="https://logwork.com/clockwidget/" class="clock-time" 
   data-style="default-numeral" data-size="367" data-timezone="Africa/Lagos">
   Current time in Nigeria
</a>
<br><br>

<input type="reset">

<br><br>
<label>
  <input type="radio" name="privacy" value="accept" id="accept"> Accept 
  <a href="privacy.php" target="_blank">Privacy Policy</a>| <a href="terms.php" target="_blank"> Terms and Conditions</a>
</label>





<br><br>
<button type="submit" id="submitBtn" name="btn" disabled>Submit</button>

</form>
Already have an account? <a href="login/index.php"> Login </a> 
</div>
</div>

<!-- ALL SCRIPTS BELOW -->

<script>
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirm_password");
const submitBtn = document.getElementById("submitBtn");
const accept = document.getElementById("accept");
const errorMsg = document.getElementById("matchMessage");
const successMsg = document.getElementById("matchSuccess");

function validateForm() {
    if (!accept.checked) {
        submitBtn.disabled = true;
        return;
    }

    if (password.value !== confirmPassword.value || password.value === "") {
        errorMsg.style.display = "block";
        successMsg.style.display = "none";
        submitBtn.disabled = true;
    } else {
        errorMsg.style.display = "none";
        successMsg.style.display = "block";
        submitBtn.disabled = false;
    }
}

password.addEventListener("input", validateForm);
confirmPassword.addEventListener("input", validateForm);
accept.addEventListener("change", validateForm);

/* PASSWORD TOGGLE */
document.getElementById("togglePassword").addEventListener("click", function () {
    if (password.type === "password") {
        password.type = confirmPassword.type = "text";
        this.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = confirmPassword.type = "password";
        this.classList.replace("fa-eye-slash", "fa-eye");
    }
});
</script>
</body>
</html>