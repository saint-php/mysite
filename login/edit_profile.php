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

// Fetch current user data
$stmt = $conn->prepare("SELECT * FROM info_user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $class_level = $_POST['class_level'];
    $country = $_POST['country'];

    // File uploads
    $passport = $user['photo'];
    $school_doc = $user['school_doc'];

    // Handle passport upload
    if(isset($_FILES['passport']) && $_FILES['passport']['error'] === UPLOAD_ERR_OK){
        $passportTmp = $_FILES['passport']['tmp_name'];
        $passportName = basename($_FILES['passport']['name']);
        $passportPath = "../uploads/passport/".$passportName;

        if(move_uploaded_file($passportTmp, $passportPath)){
            if(!empty($passport) && file_exists("../uploads/passport/".$passport)){
                unlink("../uploads/passport/".$passport);
            }
            $passport = $passportName;
        }
    }

    // Handle school document upload
    if(isset($_FILES['school_doc']) && $_FILES['school_doc']['error'] === UPLOAD_ERR_OK){
        $docTmp = $_FILES['school_doc']['tmp_name'];
        $docName = basename($_FILES['school_doc']['name']);
        $docPath = "../uploads/document/".$docName;

        if(move_uploaded_file($docTmp, $docPath)){
            if(!empty($school_doc) && file_exists("../uploads/document/".$school_doc)){
                unlink("../uploads/document/".$school_doc);
            }
            $school_doc = $docName;
        }
    }

    // Update user info
    $update = $conn->prepare("UPDATE info_user SET fname=?, username=?, email=?, phone=?, gender=?, class_level=?, country=?, photo=?, school_doc=? WHERE id=?");
    $update->bind_param("sssssssssi", $fname, $username, $email, $phone, $gender, $class_level, $country, $passport, $school_doc, $user_id);

    if ($update->execute()) {
        $message = "Profile updated successfully!";
        // Refresh user data
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $message = "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<style>
body { font-family: Arial, sans-serif; background: #f8fafc; padding: 20px; }
form { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
input, select { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
button { padding: 10px 15px; background: #2563eb; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #1d4ed8; }
.message { text-align:center; margin-bottom:15px; font-weight:700; color: green; }
img { display:block; max-width: 180px; margin: 10px 0; border-radius: 10px; border:1px solid #ccc; }
a { display:block; margin: 10px 0; color:#2563eb; text-decoration:none; }
a:hover { text-decoration:underline; }
.preview { margin-top:20px; padding:15px; background:#f1f5f9; border-radius:8px; border:1px solid #ccc; }
.preview h3 { margin-top:0; }
.preview img { max-width:150px; margin-bottom:10px; }
.preview div { margin:5px 0; }
</style>
</head>
<body>

<h2 style="text-align:center;">Edit Your Profile</h2>

<?php if(isset($message)) echo "<div class='message'>{$message}</div>"; ?>

<form id="editForm" method="POST" action="" enctype="multipart/form-data">
    <label>Full Name</label>
    <input type="text" name="fname" id="fname" value="<?php echo htmlspecialchars($user['fname']); ?>" required>

    <label>Username</label>
    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

    <label>Email</label>
    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

    <label>Gender</label>
    <select name="gender" id="gender" required>
        <option value="Male" <?php if($user['gender']=='Male') echo 'selected'; ?>>Male</option>
        <option value="Female" <?php if($user['gender']=='Female') echo 'selected'; ?>>Female</option>
    </select>

    <label>Class Level</label>
    <input type="text" name="class_level" id="class_level" value="<?php echo htmlspecialchars($user['class_level']); ?>" required>

    <label>Country</label>
    <input type="text" name="country" id="country" value="<?php echo htmlspecialchars($user['country']); ?>" required>

    <label>Current Passport</label>
    <?php if($user['photo']) echo '<img id="currentPassport" src="../uploads/passport/'.htmlspecialchars($user['photo']).'" alt="Passport">'; ?>
    <input type="file" name="passport" id="passport" accept="image/*">

    <label>Current School Document</label>
    <?php if($user['school_doc']) echo '<a href="../uploads/document/'.htmlspecialchars($user['school_doc']).'" target="_blank" id="currentDoc">View Document</a>'; ?>
    <input type="file" name="school_doc" id="school_doc" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

    <button type="submit">Update Profile</button>
</form>

<!-- Live Preview Section -->
<div class="preview" id="preview">
    <h3>Preview of Changes</h3>
    <div><strong>Full Name:</strong> <span id="p_fname"><?php echo htmlspecialchars($user['fname']); ?></span></div>
    <div><strong>Username:</strong> <span id="p_username"><?php echo htmlspecialchars($user['username']); ?></span></div>
    <div><strong>Email:</strong> <span id="p_email"><?php echo htmlspecialchars($user['email']); ?></span></div>
    <div><strong>Phone:</strong> <span id="p_phone"><?php echo htmlspecialchars($user['phone']); ?></span></div>
    <div><strong>Gender:</strong> <span id="p_gender"><?php echo htmlspecialchars($user['gender']); ?></span></div>
    <div><strong>Class Level:</strong> <span id="p_class"><?php echo htmlspecialchars($user['class_level']); ?></span></div>
    <div><strong>Country:</strong> <span id="p_country"><?php echo htmlspecialchars($user['country']); ?></span></div>
    <div><strong>Passport Preview:</strong><br><img id="p_passport" src="<?php echo ($user['photo']) ? '../uploads/passport/'.htmlspecialchars($user['photo']) : ''; ?>" alt="Passport Preview"></div>
    <div><strong>Document Preview:</strong> <br><span id="p_doc"><?php echo ($user['school_doc']) ? htmlspecialchars($user['school_doc']) : 'No document uploaded'; ?></span></div>
</div>

<script>
// Text fields preview
const fields = ['fname','username','email','phone','gender','class_level','country'];
fields.forEach(f => {
    document.getElementById(f).addEventListener('input', function() {
        document.getElementById('p_'+f).textContent = this.value;
    });
});

// Passport image preview
document.getElementById('passport').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('p_passport').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

// School document preview
document.getElementById('school_doc').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        document.getElementById('p_doc').textContent = file.name;
    }
});
</script>

</body>
</html>
