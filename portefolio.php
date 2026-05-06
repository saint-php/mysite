<?php
session_start();

/* ===================== ADMIN AUTHENTICATION ===================== */
$adminPassword = "132009saint"; // CHANGE THIS!
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login
if (isset($_POST['admin_login'])) {
    if ($_POST['admin_pass'] === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        $isLoggedIn = true;
    } else {
        $loginError = "Invalid password";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

/* ===================== BLOCK NON-ADMINS ===================== */
if (!$isLoggedIn) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Access | Eagle's Peak Global Academy</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary: #2686e6;
                --primary-dark: #1a5fb4;
                --navy: #1a2a6c;
                --accent: #c9a227;
                --error: #ef4444;
                --bg: #f4f8ff;
                --white: #ffffff;
            }

            * { margin: 0; padding: 0; box-sizing: border-box; }

            body {
                font-family: 'Inter', -apple-system, sans-serif;
                background: linear-gradient(135deg, var(--navy) 0%, var(--primary-dark) 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .login-box {
                background: var(--white);
                padding: 50px 40px;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                text-align: center;
                max-width: 420px;
                width: 100%;
                animation: slideUp 0.5s ease;
            }

            @keyframes slideUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .login-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 25px;
                box-shadow: 0 8px 25px rgba(38, 134, 230, 0.3);
            }

            .login-icon i {
                font-size: 2em;
                color: var(--white);
            }

            .login-box h2 {
                font-family: 'Crimson Text', serif;
                font-size: 1.8em;
                color: var(--navy);
                margin-bottom: 8px;
            }

            .login-box p {
                color: #718096;
                margin-bottom: 30px;
                font-size: 0.95em;
            }

            .login-box input[type="password"] {
                width: 100%;
                padding: 14px 18px;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                font-size: 1em;
                margin-bottom: 15px;
                text-align: center;
                letter-spacing: 3px;
                transition: border-color 0.3s ease;
            }

            .login-box input[type="password"]:focus {
                outline: none;
                border-color: var(--primary);
            }

            .login-box button {
                width: 100%;
                padding: 14px;
                background: linear-gradient(135deg, var(--primary), var(--primary-dark));
                color: var(--white);
                border: none;
                border-radius: 12px;
                font-size: 1em;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .login-box button:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(38, 134, 230, 0.3);
            }

            .error {
                background: rgba(239, 68, 68, 0.1);
                color: var(--error);
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 15px;
                font-size: 0.9em;
            }

            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-top: 20px;
                color: #718096;
                text-decoration: none;
                font-size: 0.9em;
                transition: color 0.3s ease;
            }

            .back-link:hover {
                color: var(--primary);
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <div class="login-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h2>Admin Access</h2>
            <p>Eagle's Peak Global Academy<br>Registration Portal</p>
            
            <?php if (isset($loginError)): ?>
                <div class="error"><i class="fas fa-exclamation-circle"></i> <?= $loginError ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="password" name="admin_pass" placeholder="Enter admin password" required autofocus>
                <button type="submit" name="admin_login">
                    <i class="fas fa-sign-in-alt"></i> Access Portal
                </button>
            </form>
            
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Website
            </a>
        </div>
    </body>
    </html>
    <?php
    exit();
}

/* ===================== DATABASE CONNECTION ===================== */
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("DB Connection failed");
}

$message = "";
$registrationSuccess = false;
$generatedRegNo = "";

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
    $class_level  = $_POST['class_level'];
    $class        = $_POST['class'];

    /* ===================== PASSWORD CHECK ===================== */
    if ($password !== $confirm) {
        $message = "<span class='msg-error'><i class='fas fa-times-circle'></i> Passwords do not match.</span>";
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
            $message = "<span class='msg-error'><i class='fas fa-times-circle'></i> Email or Username already exists.</span>";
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
                (fname, last_name, other_names, username, email, pass, country, datetime, phone, gender, 
                 class_level, class, school_doc, photo)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "ssssssssssssss",
                $fname, $lastname, $othernames, $username, $email, $hash,
                $country, $datetime, $phone, $gender, $class_level, $class,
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

                // Set success flags
                $registrationSuccess = true;
                $generatedRegNo = $reg_no;
                $message = "";
            }
        }
    }
}

// Fetch recent registrations for admin view
$recentUsers = [];
$result = $conn->query("SELECT id, fname, last_name, username, email, registration_number, class_level, class, created_at FROM info_user ORDER BY id DESC LIMIT 10");
if ($result) {
    $recentUsers = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration Portal | Eagle's Peak Global Academy</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Admin Bar -->
<div class="admin-bar">
    <div class="admin-bar-content">
        <span class="admin-badge"><i class="fas fa-shield-alt"></i> Admin Mode</span>
        <div class="admin-actions">
            <a href="#recent" class="admin-link"><i class="fas fa-users"></i> Recent Registrations</a>
            <a href="?logout=1" class="admin-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<header class="glass-header">
    <div class="logo">EPGA Official<br> Website</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <nav class="nav-links" id="navLinks">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="blog.php">Gallery</a>
    </nav>

    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>

<div class="body">
<div class="first_div">
<br><br><br><br>

<h1 style="padding:10px; margin-top:-20px; text-align:center;">
    <i class="fas fa-user-plus" style="color: var(--accent);"></i> Register New Student
</h1>

<?php if ($registrationSuccess): ?>
    <!-- SUCCESS MESSAGE WITH REGISTRATION NUMBER -->
    <div class="success-card">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2>Registration Successful!</h2>
        <p>The student has been registered successfully.</p>
        
        <div class="reg-number-box">
            <span class="reg-label">Registration Number</span>
            <span class="reg-number"><?= htmlspecialchars($generatedRegNo) ?></span>
            <button class="copy-btn" onclick="copyRegNo('<?= htmlspecialchars($generatedRegNo) ?>')">
                <i class="fas fa-copy"></i> Copy
            </button>
        </div>
        
        <div class="success-actions">
            <button onclick="window.location.reload()" class="btn-register-another">
                <i class="fas fa-user-plus"></i> Register Another Student
            </button>
            <a href="#recent" class="btn-view-recent">
                <i class="fas fa-list"></i> View Recent
            </a>
        </div>
    </div>
<?php elseif ($message): ?>
    <div class="admin-message"><?= $message ?></div>
<?php endif; ?>

<br>

<?php if (!$registrationSuccess): ?>
<form action="" method="post" style="color:#fff" enctype="multipart/form-data" id="registrationForm">

First Name:
<input type="text" name="fname" placeholder="Enter first name" required value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>">

Last Name:
<input type="text" name="lastname" placeholder="Enter last name" required value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>">

Other Names:
<input type="text" name="othernames" placeholder="Enter other names" required value="<?= htmlspecialchars($_POST['othernames'] ?? '') ?>">

Username:
<input type="text" name="username" placeholder="Enter username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
<br><br>

<!-- PASSWORD FIELD WITH TOGGLE -->
<div class="password-container">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
    <i class="fas fa-eye" id="togglePassword"></i>
</div>
<p id="matchMessage" style="color:#ff6b6b;display:none;"><i class="fas fa-times-circle"></i> Passwords do not match</p>
<p id="matchSuccess" style="color:#51cf66;display:none;"><i class="fas fa-check-circle"></i> Passwords match</p>

<br>

Email:
<input type="email" name="email" placeholder="Enter email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

<label for="country">Select a Country:</label>
<select id="country" name="country" required>
  <option value="">--select country--</option>
  <option value="Nigeria" <?= ($_POST['country'] ?? '') === 'Nigeria' ? 'selected' : '' ?>>Nigeria</option>
  <option value="Ghana" <?= ($_POST['country'] ?? '') === 'Ghana' ? 'selected' : '' ?>>Ghana</option>
  <option value="South Africa" <?= ($_POST['country'] ?? '') === 'South Africa' ? 'selected' : '' ?>>South Africa</option>
  <option value="Canada" <?= ($_POST['country'] ?? '') === 'Canada' ? 'selected' : '' ?>>Canada</option>
  <option value="United States" <?= ($_POST['country'] ?? '') === 'United States' ? 'selected' : '' ?>>United States</option>
</select>

<input type="datetime-local" name="datetime" required value="<?= htmlspecialchars($_POST['datetime'] ?? '') ?>">
<br><br>

Tel No:
<input type="tel" name="phone" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

<div class="radio-group">
    <label>Gender:</label>
    <label class="radio-label"><input type="radio" name="gender" value="male" required <?= ($_POST['gender'] ?? '') === 'male' ? 'checked' : '' ?>> <span>Male</span></label>
    <label class="radio-label"><input type="radio" name="gender" value="female" <?= ($_POST['gender'] ?? '') === 'female' ? 'checked' : '' ?>> <span>Female</span></label>
</div>
<br>

<!-- CLASS LEVEL (broad category) -->
<div class="radio-group">
    <label>Class Level:</label>
    <label class="radio-label">
        <input type="radio" name="class_level" value="creche" required 
            <?= ($_POST['class_level'] ?? '') === 'creche' ? 'checked' : '' ?>> 
        <span>Creche</span>
    </label>
    <label class="radio-label">
        <input type="radio" name="class_level" value="nursery" 
            <?= ($_POST['class_level'] ?? '') === 'nursery' ? 'checked' : '' ?>> 
        <span>Nursery</span>
    </label>
    <label class="radio-label">
        <input type="radio" name="class_level" value="primary" 
            <?= ($_POST['class_level'] ?? '') === 'primary' ? 'checked' : '' ?>> 
        <span>Primary</span>
    </label>
    <label class="radio-label">
        <input type="radio" name="class_level" value="secondary" 
            <?= ($_POST['class_level'] ?? '') === 'secondary' ? 'checked' : '' ?>> 
        <span>Secondary</span>
    </label>
</div>

<!-- SPECIFIC CLASS (dropdown based on level) -->
<div class="form-group" id="specificClassGroup" style="margin: 15px 0;">
    <label style="color: var(--accent-light); font-weight: 600; display: block; margin-bottom: 8px;">
        <i class="fas fa-chalkboard"></i> Specific Class
    </label>
    <select name="class" id="specificClass" required 
        style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 0.95em;">
        <option value="">-- Select specific class --</option>
        <?php if (!empty($_POST['class'])): ?>
            <option value="<?= htmlspecialchars($_POST['class']) ?>" selected><?= htmlspecialchars($_POST['class']) ?></option>
        <?php endif; ?>
    </select>
</div>

<h5><i class="fas fa-camera"></i> Passport Photograph</h5>
<input type="file" id="photo" name="photo" accept="image/*" required>
<br><br>

<div class="form-actions">
    <input type="reset" value="Clear Form" class="btn-reset" onclick="resetClassDropdown()">
    <label class="privacy-check">
        <input type="radio" name="privacy" value="accept" id="accept"> 
        I accept the <a href="privacy.php" target="_blank">Privacy Policy</a> & <a href="terms.php" target="_blank">Terms</a>
    </label>
</div>

<br><br>
<button type="submit" id="submitBtn" name="btn" disabled>
    <i class="fas fa-user-plus"></i> Register Student
</button>

</form>
<?php endif; ?>

<a href="login/index.php" class="admin-link-alt"><i class="fas fa-sign-in-alt"></i> Go to Student Login</a> 
</div>
</div>

<!-- RECENT REGISTRATIONS TABLE -->
<?php if (count($recentUsers) > 0): ?>
<section class="recent-registrations" id="recent">
    <h2><i class="fas fa-users"></i> Recent Registrations</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentUsers as $user): ?>
                <tr>
                    <td><span class="reg-badge"><?= htmlspecialchars($user['registration_number']) ?></span></td>
                    <td><?= htmlspecialchars($user['fname'] . ' ' . $user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['class'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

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

/* COPY REGISTRATION NUMBER */
function copyRegNo(regNo) {
    navigator.clipboard.writeText(regNo).then(() => {
        const btn = document.querySelector('.copy-btn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.style.background = '#51cf66';
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.style.background = '';
        }, 2000);
    });
}

/* ===================== CLASS DROPDOWN LOGIC ===================== */

// Class mapping based on level - UPDATED per your requirements
const classOptions = {
    'creche': ['Creche'],
    'nursery': ['Nursery 1', 'Nursery 2'],
    'primary': ['Primary 1', 'Primary 2', 'Primary 3', 'Primary 4', 'Primary 5'],
    'secondary': ['JSS 1', 'JSS 2', 'JSS 3', 'SSS 1', 'SSS 2', 'SSS 3', 'SS2A', 'SS2B', 'SS2C', 'SS3A', 'SS3B', 'SS3C']
};

// Update specific class dropdown when class level changes
document.querySelectorAll('input[name="class_level"]').forEach(radio => {
    radio.addEventListener('change', updateClassDropdown);
});

function updateClassDropdown() {
    const selectedLevel = document.querySelector('input[name="class_level"]:checked')?.value;
    const dropdown = document.getElementById('specificClass');
    const savedClass = dropdown.dataset.saved || '';
    
    // Clear current options
    dropdown.innerHTML = '<option value="">-- Select specific class --</option>';
    
    if (selectedLevel && classOptions[selectedLevel]) {
        classOptions[selectedLevel].forEach(cls => {
            const option = document.createElement('option');
            option.value = cls;
            option.textContent = cls;
            if (cls === savedClass) {
                option.selected = true;
            }
            dropdown.appendChild(option);
        });
    }
}

function resetClassDropdown() {
    document.getElementById('specificClass').innerHTML = '<option value="">-- Select specific class --</option>';
    document.querySelectorAll('input[name="class_level"]').forEach(r => r.checked = false);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedClass = '<?= !empty($_POST['class']) ? addslashes($_POST['class']) : '' ?>';
    if (savedClass) {
        document.getElementById('specificClass').dataset.saved = savedClass;
        updateClassDropdown();
    }
});
</script>

<style>
/* Admin Bar */
.admin-bar {
    background: linear-gradient(90deg, #1a2a6c, #2686e6);
    padding: 10px 20px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10000;
    border-bottom: 3px solid var(--accent);
}

.admin-bar-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-badge {
    color: var(--accent-light);
    font-weight: 600;
    font-size: 0.9em;
    display: flex;
    align-items: center;
    gap: 8px;
}

.admin-actions {
    display: flex;
    gap: 20px;
    align-items: center;
}

.admin-link, .admin-logout {
    color: rgba(255,255,255,0.85);
    text-decoration: none;
    font-size: 0.85em;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.admin-link:hover {
    color: var(--accent-light);
}

.admin-logout {
    background: rgba(239, 68, 68, 0.2);
    padding: 6px 14px;
    border-radius: 8px;
}

.admin-logout:hover {
    background: rgba(239, 68, 68, 0.3);
    color: #ff6b6b;
}

/* Adjust body for admin bar */
.body {
    padding-top: 50px;
}

/* Admin Message */
.admin-message {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 15px 20px;
    border-radius: 12px;
    margin: 15px 0;
    text-align: center;
    border-left: 4px solid var(--accent);
}

.msg-success { color: #51cf66; }
.msg-error { color: #ff6b6b; }

/* SUCCESS CARD */
.success-card {
    background: linear-gradient(135deg, #1a2a6c 0%, #2686e6 100%);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    margin: 20px 0;
    box-shadow: 0 20px 60px rgba(38, 134, 230, 0.3);
    border: 2px solid var(--accent);
    animation: successPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes successPop {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.success-icon {
    font-size: 4em;
    color: #51cf66;
    margin-bottom: 15px;
    animation: iconBounce 0.6s ease;
}

@keyframes iconBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.success-card h2 {
    font-family: 'Crimson Text', serif;
    font-size: 1.8em;
    color: var(--white);
    margin-bottom: 10px;
}

.success-card > p {
    color: rgba(255,255,255,0.8);
    margin-bottom: 25px;
}

.reg-number-box {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 25px;
    margin: 25px 0;
    border: 2px dashed var(--accent);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.reg-label {
    color: var(--accent-light);
    font-size: 0.85em;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 500;
}

.reg-number {
    font-family: 'Crimson Text', serif;
    font-size: 2.2em;
    color: var(--white);
    font-weight: 700;
    letter-spacing: 2px;
}

.copy-btn {
    background: var(--accent);
    color: var(--navy);
    border: none;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
    font-size: 0.9em;
}

.copy-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(201, 162, 39, 0.4);
}

.success-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 20px;
}

.btn-register-another {
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: var(--navy);
    border: none;
    padding: 14px 28px;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-size: 1em;
}

.btn-register-another:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(201, 162, 39, 0.4);
}

.btn-view-recent {
    background: rgba(255,255,255,0.1);
    color: var(--white);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 14px 28px;
    border-radius: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn-view-recent:hover {
    background: rgba(255,255,255,0.2);
}

/* Form improvements */
.radio-group {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: center;
    margin: 10px 0;
}

.radio-group > label:first-child {
    color: var(--accent-light);
    font-weight: 600;
    width: 100%;
    margin-bottom: 5px;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    color: #fff;
    font-size: 0.95em;
}

.radio-label span {
    opacity: 0.9;
}

.privacy-check {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.8);
    font-size: 0.9em;
    flex-wrap: wrap;
}

.privacy-check a {
    color: var(--accent-light);
    text-decoration: none;
}

.privacy-check a:hover {
    text-decoration: underline;
}

.form-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
}

.btn-reset {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-reset:hover {
    background: rgba(255,255,255,0.2);
}

#submitBtn {
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: var(--navy);
    font-weight: 700;
    padding: 14px 30px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

#submitBtn:not(:disabled):hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(201, 162, 39, 0.4);
}

#submitBtn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.admin-link-alt {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--accent-light);
    text-decoration: none;
    margin-top: 20px;
    font-size: 0.95em;
}

.admin-link-alt:hover {
    text-decoration: underline;
}

/* Recent Registrations Table */
.recent-registrations {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
}

.recent-registrations h2 {
    font-family: 'Crimson Text', serif;
    font-size: 1.8em;
    color: var(--navy);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-wrapper {
    background: var(--white);
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    border: 1px solid var(--border);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: var(--white);
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9em;
}

td {
    padding: 15px;
    border-bottom: 1px solid var(--border);
    font-size: 0.9em;
}

tr:hover {
    background: rgba(38, 134, 230, 0.03);
}

.reg-badge {
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: var(--navy);
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.85em;
    font-weight: 700;
}

@media (max-width: 768px) {
    .admin-bar-content {
        flex-direction: column;
        gap: 10px;
    }
    
    .admin-actions {
        gap: 15px;
    }
    
    table {
        font-size: 0.85em;
    }
    
    th, td {
        padding: 10px;
    }

    .success-card {
        padding: 25px;
    }

    .reg-number {
        font-size: 1.6em;
    }

    .success-actions {
        flex-direction: column;
    }

    .btn-register-another,
    .btn-view-recent {
        width: 100%;
        justify-content: center;
    }
}
</style>

</body>
</html>