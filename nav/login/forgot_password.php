<?php
session_start();

/* DATABASE CONNECTION */
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Database connection failed");
}

$error = "";



/* FORM SUBMISSION */
if (isset($_POST['verify'])) {

    $email = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';


    /* Validate email */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, fname, last_name, other_names
             FROM info_user
             WHERE LOWER(email) = ?"
        );

        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {

                $stmt->bind_result($id, $fname, $last_name, $other_names);
                $stmt->fetch();

                $_SESSION['fp_attempts'] = 0;
                $_SESSION['reset_user'] = [
                    'id' => $id,
                    'fname' => $fname,
                    'last_name' => $last_name,
                    'other_names' => $other_names
                ];

                header("Location: verify-questions.php");
                exit();

            } else {
                $_SESSION['fp_attempts']++;
                $error = "Email not found.";
            }

            $stmt->close();
        } else {
            $error = "System error. Try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>

<h3>Forgot Password</h3>

<?php if ($error): ?>
<p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post">
    <input type="email" name="email" placeholder="Email Address" required>
    <button type="submit" name="verify">Continue</button>
</form>



</body>
</html>
