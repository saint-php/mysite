<?php
session_start();
include "images/config.php";

/* =====================
   HEADER
===================== */
include "header.php";

/* =====================
   PATHS
===================== */
$baseDir   = "images/";
$uploadDir = "images/uploads/";
$allowed   = ["jpg","jpeg","png","gif","webp"];

/* =====================
   CATEGORIES
===================== */
$categories = array_filter(glob($baseDir.'*'), 'is_dir');
$categories = array_filter($categories, fn($d)=>basename($d)!=="uploads");

$selectedCategory = $_GET['category'] ?? 'all';
$search = strtolower($_GET['search'] ?? '');
$message = "";

/* =====================
   COMMENTS
===================== */
$commentsFile = "comments.json";
if (!file_exists($commentsFile)) file_put_contents($commentsFile, "{}");
$comments = json_decode(file_get_contents($commentsFile), true) ?? [];

/* =====================
   ADMIN CHECK
===================== */
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

/* =====================
   USER & ADMIN UPLOAD
===================== */
if (isset($_FILES['photo'])) {
    $files = $_FILES['photo'];
    $saved = 0;

    for ($i=0; $i<count($files['name']); $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;

        $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;

        $newName = time().'_'.mt_rand(1000,9999).'_'.basename($files['name'][$i]);
        if (move_uploaded_file($files['tmp_name'][$i], $uploadDir.$newName)) {
            $saved++;
        }
    }

    $message = $saved ? "Uploaded $saved image(s)." : "No valid images uploaded.";
}

/* =====================
   SAVE COMMENT
===================== */
if (isset($_POST['comment_text'], $_POST['comment_image'])) {
    $img = basename($_POST['comment_image']);
    $txt = trim($_POST['comment_text']);

    if ($txt !== "") {
        $comments[$img][] = $txt;
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* =====================
   ADMIN DELETE IMAGE
===================== */
if ($isAdmin && isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    $path = $uploadDir.$file;

    if (file_exists($path)) unlink($path);

    unset($comments[$file]);
    file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* =====================
   ADMIN DELETE COMMENT
===================== */
if ($isAdmin && isset($_GET['img'], $_GET['idx'])) {
    $img = basename($_GET['img']);
    $idx = (int)$_GET['idx'];

    if (isset($comments[$img][$idx])) {
        array_splice($comments[$img], $idx, 1);
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* =====================
   DISPLAY FUNCTION
===================== */
function showImages($dir,$allowed,$search,$comments,$isAdmin){
    foreach (scandir($dir) as $f) {
        if ($f==="."||$f==="..") continue;
        $ext=strtolower(pathinfo($f,PATHINFO_EXTENSION));
        if (!in_array($ext,$allowed)) continue;
        if ($search && strpos(strtolower($f),$search)===false) continue;

        echo "<div class='card'>";
        if ($isAdmin) echo "<span class='admin-badge'>Admin</span>";
        echo "<img src='$dir$f'>";
        echo "<div class='meta'><small>$f</small>";

        if (!empty($comments[$f])) {
            foreach ($comments[$f] as $i=>$c) {
                echo "<div class='comment'>".htmlspecialchars($c);
                if ($isAdmin)
                    echo " <a href='?img=$f&idx=$i' style='color:red'>✖</a>";
                echo "</div>";
            }
        }

        echo "<form method='POST' class='comment-form'>
              <textarea name='comment_text' required></textarea>
              <input type='hidden' name='comment_image' value='$f'>
              <button>Comment</button>
              </form>";

        if ($isAdmin)
            echo "<a class='delete-btn' href='?delete=$f' onclick='return confirm(\"Delete image?\")'>Delete</a>";

        echo "</div></div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>EPGA Photo Gallery</title>

<style>
body{font-family:Arial;background:#f6f7fb;padding:20px}
.header-box{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}
.gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
.card{background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);position:relative}
.card img{width:100%;height:220px;object-fit:cover}
.meta{padding:10px}
.comment{background:#eee;padding:6px;border-radius:6px;margin-top:6px}
textarea{width:100%;height:60px}
.admin-badge{position:absolute;top:8px;right:8px;background:#000;color:#fff;padding:4px 6px;border-radius:6px;font-size:12px}
.delete-btn{display:inline-block;background:red;color:#fff;padding:6px 8px;border-radius:6px;margin-top:6px;text-decoration:none}
</style>
</head>

<body>

<div class="header-box">
  <h2>Photo Gallery</h2>
  <a href="images/admin.php">Admin Login</a>
</div>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="photo[]" multiple required>
    <button>Upload</button>
    <p><?= htmlspecialchars($message) ?></p>
</form>

<form method="GET">
<select name="category">
<option value="all">All</option>
<?php foreach($categories as $c):
$f=basename($c);?>
<option value="<?=$f?>" <?=($selectedCategory==$f?'selected':'')?>><?=$f?></option>
<?php endforeach;?>
</select>
<input name="search" placeholder="Search images" value="<?=htmlspecialchars($search)?>">
<button>Filter</button>
</form>

<div class="gallery">
<?php
if ($selectedCategory==="all") {
    showImages($uploadDir,$allowed,$search,$comments,$isAdmin);
    foreach ($categories as $c) showImages($c.'/',$allowed,$search,$comments,$isAdmin);
} else {
    showImages($baseDir.$selectedCategory.'/',$allowed,$search,$comments,$isAdmin);
}
?>
</div>

</body>
</html>
