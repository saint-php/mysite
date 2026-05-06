<?php include 'header.php'; ?>
<?php
$baseDir = "images/";
$uploadDir = "images/uploads/";

if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$allowed = ["jpg","jpeg","png","gif","webp"];
$categories = array_filter(glob($baseDir . '*'), 'is_dir');

$selectedCategory = $_GET['category'] ?? 'all';
$search = strtolower($_GET['search'] ?? '');
$uploadMessage = "";

// ---------------------------
// Load & Save Comments (JSON)
// ---------------------------
$commentsFile = "comments.json";
if (!file_exists($commentsFile)) file_put_contents($commentsFile, "{}");

$comments = json_decode(file_get_contents($commentsFile), true);

// Save new comment
if (isset($_POST["comment_text"]) && isset($_POST["comment_image"])) {
    $img = $_POST["comment_image"];
    $text = trim($_POST["comment_text"]);

    if (!isset($comments[$img])) $comments[$img] = [];
    if ($text !== "") $comments[$img][] = $text;

    file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
}

// ---------------------------
// DELETE IMAGE
// ---------------------------
if (isset($_GET['delete'])) {
    $fileToDelete = $uploadDir . basename($_GET['delete']);
    if (file_exists($fileToDelete)) {
        unlink($fileToDelete);
        unset($comments[$_GET['delete']]); // remove related comments
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
        $uploadMessage = "Image deleted!";
    }
}

// ---------------------------
// UPLOAD IMAGE
// ---------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["photo"])) {
    $file = $_FILES["photo"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $newName = time() . "_" . basename($file["name"]);
        $targetPath = $uploadDir . $newName;

        if (move_uploaded_file($file["tmp_name"], $targetPath)) {
            $uploadMessage = "Upload successful!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body { font-family: Arial; padding: 20px; background: #f6f7fb; }
.filter-box { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
input, select { padding: 10px; border: 1px solid #ccc; border-radius: 10px; font-size: 16px; }
.gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; }
.card { background:white; padding:10px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.gallery img { width:100%; height:200px; object-fit:cover; border-radius:10px; }
.delete-btn {
    position:absolute; top:10px; right:10px; background:red;
    color:white; padding:5px 10px; border-radius:4px; text-decoration:none;
}
.comment-box textarea {
    width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;
    resize:none; height:60px;
}
.comment { background:#eee; padding:8px; border-radius:8px; margin-top:5px; }
</style>
</head>
<body>

<h2 style="text-align:center;">Photo Index</h2>
<p style="color:green;"><?= $uploadMessage ?></p>

<!-- Upload Panel -->
<div style="background:white; padding:15px; border-radius:10px; margin-bottom:25px;">
    <h3>Upload New Image</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="photo" required>
        <button style="padding:10px 20px; border:none; background:#0066ff; color:#fff; border-radius:10px;">
            Upload
        </button>
    </form>
</div>

<!-- Filter Panel -->
<form method="GET" class="filter-box">
    <select name="category">
        <option value="all">All</option>
        <?php 
        foreach ($categories as $cat) {
            $folder = basename($cat);
            $sel = $selectedCategory == $folder ? "selected" : "";
            echo "<option value='$folder' $sel>$folder</option>";
        }
        ?>
    </select>

    <input type="text" name="search" placeholder="Search photos..." value="<?= htmlspecialchars($search) ?>">

    <button style="padding:10px 20px; border:none; background:#000; color:#fff; border-radius:10px;">
        Filter
    </button>
</form>

<div class="gallery">
<?php
// ---------------------------
// SHOW IMAGES FUNCTION
// ---------------------------
function listImages($folder, $allowed, $searchTerm, $allowDelete, $comments)
{
    foreach (scandir($folder) as $file) {
        if ($file === "." || $file === "..") continue;

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;

        if ($searchTerm && strpos(strtolower($file), $searchTerm) === false) continue;

        $path = $folder . $file;

        echo "<div class='card' style='position:relative;'>";

        if ($allowDelete) {
            echo "<a class='delete-btn' href='?delete=$file' onclick=\"return confirm('Delete image?');\">Delete</a>";
        }

        echo "<img src='$path'>";

        // COMMENTS DISPLAY
        echo "<div>";
        if (isset($comments[$file])) {
            foreach ($comments[$file] as $c) {
                echo "<div class='comment'>" . htmlspecialchars($c) . "</div>";
            }
        }
        echo "</div>";

        // COMMENT FORM
        echo "
        <form method='POST' class='comment-box'>
            <textarea name='comment_text' placeholder='Write a comment...' required></textarea>
            <input type='hidden' name='comment_image' value='$file'>
            <button style='margin-top:5px; padding:6px 12px; background:#000; color:white; border:none; border-radius:6px;'>
                Comment
            </button>
        </form>";

        echo "</div>";
    }
}

// ---------------------------
// MAIN OUTPUT
// ---------------------------
if ($selectedCategory == "all") {
    foreach ($categories as $cat) {
        listImages(rtrim($cat, '/') . '/', $allowed, $search, false, $comments);
    }
    listImages($uploadDir, $allowed, $search, true, $comments);
} else {
    listImages($baseDir . $selectedCategory . '/', $allowed, $search, false, $comments);
}
?>
</div>

</body>
</html>
