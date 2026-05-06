

<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">
<?php
include "admin_auth.php";
?>

<?php
session_start();

// OPTIONAL: Restrict only admins
if (!isset($_SESSION['admin'])) {
   header("Location: admin_login.php");
   exit();
 }

$conn = new mysqli("localhost", "root", "", "registration_form");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch photo to delete from folder
    $stmt = $conn->prepare("SELECT photo FROM info_user WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && file_exists($user['photo'])) {
        unlink($user['photo']);
    }

    // Delete user record
    $stmt = $conn->prepare("DELETE FROM info_user WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admin_students.php?success=deleted");
        exit();
    } else {
        echo "Error deleting student.";
    }
}
?>
