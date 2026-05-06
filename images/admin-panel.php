<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">



<?php


/* 🔐 ADMIN PROTECTION */
include "../login/admin_auth.php";

$baseDir   = "../images/";
$uploadDir = "../images/uploads/";
$allowed   = ["jpg","jpeg","png","gif","webp"];

/* COMMENTS */
$commentsFile = "../comments.json";
$comments = file_exists($commentsFile)
    ? json_decode(file_get_contents($commentsFile), true)
    : [];

/* DELETE IMAGE */
if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);

    $paths = [
        $uploadDir . $file
    ];

    foreach (glob($baseDir . "*/$file") as $p) {
        $paths[] = $p;
    }

    foreach ($paths as $p) {
        if (file_exists($p)) unlink($p);
    }

    unset($comments[$file]);
    file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));

    header("Location: admin-panel.php");
    exit;
}

/* DELETE COMMENT */
if (isset($_GET['img'], $_GET['c'])) {
    $img = $_GET['img'];
    $idx = (int)$_GET['c'];

    if (isset($comments[$img][$idx])) {
        array_splice($comments[$img], $idx, 1);
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    header("Location: admin-panel.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel – Gallery</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{font-family:Arial;background:#f4f6fb;padding:20px}
h2{margin-bottom:15px}
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
  gap:15px
}
.card{
  background:#fff;
  border-radius:10px;
  box-shadow:0 4px 10px rgba(0,0,0,.08);
  overflow:hidden
}
.card img{
  width:100%;
  height:200px;
  object-fit:cover
}
.card .info{padding:10px}
.delete{
  display:inline-block;
  background:red;
  color:#fff;
  padding:6px 10px;
  border-radius:6px;
  text-decoration:none;
  margin-top:6px
}
.comment{
  background:#eee;
  padding:6px;
  border-radius:6px;
  font-size:13px;
  margin-top:5px
}
.comment a{color:red;text-decoration:none;margin-left:6px}
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px
}
</style>
</head>
<body>

<div class="top">
  <h2>Admin Gallery Panel</h2>
  <a href="logout.php">Logout</a>
</div>

<div class="grid">

<?php
function showFolder($dir, $allowed, $comments){
    foreach (scandir($dir) as $f) {
        if ($f==="." || $f==="..") continue;
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;

        echo "<div class='card'>";
        echo "<img src='$dir$f'>";
        echo "<div class='info'>";
        echo "<strong>$f</strong><br>";
        echo "<a class='delete' href='?delete=$f' onclick=\"return confirm('Delete image?')\">Delete Image</a>";

        if (!empty($comments[$f])) {
            foreach ($comments[$f] as $i=>$c) {
                echo "<div class='comment'>"
                   . htmlspecialchars($c)
                   . "<a href='?img=$f&c=$i'>✖</a></div>";
            }
        }

        echo "</div></div>";
    }
}

/* UPLOADS */
showFolder($uploadDir, $allowed, $comments);

/* CATEGORY FOLDERS */
foreach (glob($baseDir."*") as $cat) {
    if (is_dir($cat) && basename($cat)!=="uploads") {
        showFolder($cat."/", $allowed, $comments);
    }
}
?>

</div>
</body>
</html>
