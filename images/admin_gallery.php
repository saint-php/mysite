<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
include "../login/admin_auth.php";

include "config.php";
// ... (rest of the code from previous response)

$uploadDir = "images/uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$message = "";

// 1. HANDLE UPLOAD
if (isset($_POST['upload'])) {
    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = $uploadDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowTypes = array('jpg','png','jpeg','gif','webp');

    if (in_array($fileType, $allowTypes)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $message = "<p style='color:green;'>The file $fileName has been uploaded.</p>";
        } else {
            $message = "<p style='color:red;'>Error uploading your file.</p>";
        }
    } else {
        $message = "<p style='color:red;'>Only JPG, JPEG, PNG, GIF, & WEBP files are allowed.</p>";
    }
}

// 2. HANDLE DELETE
if (isset($_GET['delete'])) {
    $fileToDelete = $uploadDir . basename($_GET['delete']);
    if (file_exists($fileToDelete)) {
        unlink($fileToDelete);
        header("Location: admin_gallery.php?deleted=success");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Gallery</title>
    <style>
        body { font-family: sans-serif; padding: 40px; background: #f4f4f4; }
        .admin-container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .upload-section { border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .img-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; }
        .img-card { border: 1px solid #ddd; padding: 5px; text-align: center; }
        .img-card img { width: 100%; height: 100px; object-fit: cover; }
        .delete-btn { color: red; text-decoration: none; font-size: 12px; font-weight: bold; display: block; margin-top: 5px; }
        .btn-primary { background: #2686e6; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

       
   
<div class="admin-container">
    <h2>Gallery Admin Panel</h2>
    <a href="gallery.php">← Back to Public Gallery</a>
    <hr><br>

    <?php echo $message; ?>

    <div class="upload-section">
        <h3>Upload New Image</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="image" required>
            <button type="submit" name="upload" class="btn-primary">Upload Image</button>
        </form>
    </div>

    <h3>Existing Images</h3>
    <div class="img-grid">
        <?php
        $files = scandir($uploadDir);
        foreach ($files as $file) {
            if ($file !== "." && $file !== "..") {
                echo '<div class="img-card">';
                echo '<img src="'.$uploadDir.$file.'">';
                echo '<a href="?delete='.$file.'" class="delete-btn" onclick="return confirm(\'Are you sure?\')">DELETE</a>';
                echo '</div>';
            }
        }
        ?>
    </div>
</div>

</body>
</html>