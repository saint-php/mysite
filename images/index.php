<?php
session_start();
include "config.php";

$baseDir = "images/";
$uploadDir = "images/uploads/";
if (!is_dir($baseDir)) mkdir($baseDir, 0777, true);
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$allowed = ["jpg","jpeg","png","gif","webp"];
$categories = array_filter(glob($baseDir . '*'), 'is_dir');

$selectedCategory = $_GET['category'] ?? 'all';
$search = strtolower($_GET['search'] ?? '');
$uploadMessage = "";

// comments file
$commentsFile = "comments.json";
if (!file_exists($commentsFile)) file_put_contents($commentsFile, "{}");
$comments = json_decode(file_get_contents($commentsFile), true);
if (!$comments) $comments = [];

// HANDLE MULTIPLE UPLOADS
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["photo"])) {
    $files = $_FILES["photo"];
    $count = count($files["name"]);
    $saved = 0;
    for ($i = 0; $i < $count; $i++) {
        if ($files["error"][$i] !== UPLOAD_ERR_OK) continue;
        $name = $files["name"][$i];
        $tmp = $files["tmp_name"][$i];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;
        $newName = time() . "_" . mt_rand(1000,9999) . "_" . basename($name);
        $targetPath = $uploadDir . $newName;
        if (move_uploaded_file($tmp, $targetPath)) $saved++;
    }
    $uploadMessage = ($saved > 0) ? "Uploaded $saved file(s)." : "No files uploaded.";
}

// SAVE COMMENT
if (isset($_POST["comment_text"]) && isset($_POST["comment_image"])) {
    $img = basename($_POST["comment_image"]);
    $text = trim($_POST["comment_text"]);
    if ($text !== "") {
        if (!isset($comments[$img])) $comments[$img] = [];
        $comments[$img][] = $text;
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    // redirect to avoid resubmission
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// DELETE IMAGE (admin only)
if (isset($_GET['delete']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    $fileToDelete = $uploadDir . basename($_GET['delete']);
    if (file_exists($fileToDelete)) {
        unlink($fileToDelete);
        if (isset($comments[basename($_GET['delete'])])) {
            unset($comments[basename($_GET['delete'])]);
            file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
        }
        $uploadMessage = "Image deleted.";
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// DELETE COMMENT (admin only)
if (isset($_GET['delete_comment']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    $img = basename($_GET['image']);
    $idx = intval($_GET['delete_comment']);
    if (isset($comments[$img]) && isset($comments[$img][$idx])) {
        array_splice($comments[$img], $idx, 1);
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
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
  top:10px;
}
.hamburger span{
  width:28px;
  height:3px;
  background:white;
  margin-bottom:3px;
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
  <div class="hamburger" onclick="document.querySelector('.navbar ul').classList.toggle('show');"><br><br>
   
</div>

  <ul>
    <li><a href="../index.php">Home</a></li>
    <li><a href="../blog.php">Blog</a></li>

    <li class="dropdown">
      <a href="../portefolio.php">Register ▾</a>
      <div class="dropdown-content">
        <a href="../portefolio.php">Register</a>
        <a href="images/gallery.php">Gallery</a>
        
      </div>
    </li>

    <li class="dropdown">
      <a href="../about.php">About ▾</a>
      <div class="dropdown-content">
        
        <a href="../history.php">History</a>
        <a href="../vision.php">Vision</a>
      </div>
    </li>

    <li><a href="../contact.php">Contact</a></li>
  </ul>
</nav>






<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>EPGA Gallery</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background:#f6f7fb; }
.header { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:15px; flex-wrap:wrap; }
.filter-box { display:flex; gap:10px; align-items:center; }
input, select { padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
.upload-box { background:white; padding:12px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.05); margin-bottom:15px; }
.gallery { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:16px; }
.card { background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06); position:relative; }
.card img { width:100%; height:220px; object-fit:cover; display:block; } /* fixed height, consistent size */
.card .meta { padding:10px; }
.comment { background:#f1f1f1; padding:8px; border-radius:8px; margin-top:8px; font-size:14px; }
.comment-form textarea { width:100%; padding:8px; border-radius:6px; border:1px solid #ccc; resize:none; height:60px; }
.admin-badge { position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.6); color:white; padding:6px 8px; border-radius:6px; font-size:13px; }
.delete-btn { background:red; color:white; padding:6px 8px; border-radius:6px; text-decoration:none; font-size:13px; }
.small { font-size:13px; color:#666; }
</style>
</head>
<body>
<div class="header">
    <div>
        <h2 style="margin:0">Photo Gallery</h2>
       
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <?php if (isset($_SESSION['admin']) && $_SESSION['admin']===true): ?>
            <a href="admin.php" style="padding:8px 12px; background:#222; color:#fff; border-radius:8px; text-decoration:none;">Admin Panel</a>
            <a href="logout.php" style="padding:8px 12px; background:#888; color:#fff; border-radius:8px; text-decoration:none;">Logout</a>
      <br>  <?php else: ?><br><br>
            <a href="images/admin.php" style="padding:8px 42px; background:#0066ff; color:#fff; border-radius:8px; text-decoration:none;">Admin Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="upload-box">
    <strong>Upload (multiple files allowed)</strong>
    <form method="POST" enctype="multipart/form-data" style="margin-top:8px;">
        <input type="file" name="photo[]" multiple required>
        <button style="padding:8px 12px; margin-left:8px; background:#0066ff; color:#fff; border:none; border-radius:6px;">Upload</button>
    </form>
    <div class="small" style="margin-top:8px; color:green;"><?php echo htmlspecialchars($uploadMessage); ?></div>
</div>

<form method="GET" class="filter-box" style="margin-bottom:16px;">
    <select name="category">
        <option value="all">All Categories</option>
        <?php foreach ($categories as $cat): $folder=basename($cat); $sel = ($selectedCategory==$folder)?'selected':''; ?>
        <option value="<?php echo $folder; ?>" <?php echo $sel; ?>><?php echo $folder; ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="search" placeholder="Search photos..." value="<?php echo htmlspecialchars($search); ?>">
    <button style="padding:8px 12px; background:#000; color:#fff; border:none; border-radius:6px; margin-left:6px;">Filter</button>
</form>

<div class="gallery">
<?php
function showImages($folder, $allowed, $searchTerm, $uploadDir, $comments) {
    foreach (scandir($folder) as $file) {
        if ($file === "." || $file === "..") continue;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;
        if ($searchTerm && strpos(strtolower($file), $searchTerm) === false) continue;
        $path = $folder . $file;
        echo '<div class="card">';
        if (isset($_SESSION["admin"]) && $_SESSION["admin"]===true) {
            echo '<div class="admin-badge">Admin</div>';
        }
        echo "<img src=\"$path\" alt=\"$file\">";
        echo '<div class="meta">';
        echo '<div class="small">File: '.htmlspecialchars($file).'</div>';

        // comments display
        if (isset($comments[$file]) && is_array($comments[$file])) {
            foreach ($comments[$file] as $i=>$c) {
                echo '<div class="comment">'.htmlspecialchars($c);
                if (isset($_SESSION['admin']) && $_SESSION['admin']===true) {
                    echo ' <a href="?delete_comment='.$i.'&image='.urlencode($file).'" onclick="return confirm(\'Delete comment?\')" style="color:red; margin-left:8px;">[x]</a>';
                }
                echo '</div>';
            }
        }

        // comment form
        echo '<form method="POST" class="comment-form" style="margin-top:8px;">';
        echo '<textarea name="comment_text" placeholder="Write a comment..." required></textarea>';
        echo '<input type="hidden" name="comment_image" value="'.htmlspecialchars($file).'">';
        echo '<button style="margin-top:6px; padding:8px 10px; background:#000; color:#fff; border:none; border-radius:6px;">Comment</button>';
        echo '</form>';

        // admin delete button for uploads only
        if (isset($_SESSION['admin']) && $_SESSION['admin']===true) {
            // only show delete for files in uploads dir
            if (strpos($path, "uploads/") !== false) {
                echo '<div style="margin-top:8px;"><a class="delete-btn" href="?delete='.urlencode($file).'" onclick="return confirm(\'Delete image?\')">Delete Image</a></div>';
            }
        }

        echo '</div></div>';
    }
}

if ($selectedCategory == "all") {
    foreach ($categories as $cat) {
        showImages(rtrim($cat, '/') . '/', $allowed, $search, $uploadDir, $comments);
    }
    showImages($uploadDir, $allowed, $search, $uploadDir, $comments);
} else {
    showImages($baseDir . $selectedCategory . '/', $allowed, $search, $uploadDir, $comments);
}
?>
</div>
</body>
</html>
