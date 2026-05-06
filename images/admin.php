<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">



<?php
session_start();
include "config.php";

/* ==========================
   ADMIN CHECK (HARD GUARD)
========================== */
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

/* ==========================
   LOGIN HANDLER
========================== */
$msg = "";

if (!$isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['username'], $_POST['password']) &&
        $_POST['username'] === $ADMIN_USER &&
        $_POST['password'] === $ADMIN_PASS
    ) {
        $_SESSION['admin'] = true;
        header("Location: admin-panel.php");
        exit;
    } else {
        $msg = "Invalid admin credentials.";
    }
}

/* ==========================
   STOP HERE IF NOT ADMIN
========================== */
if (!$isAdmin):
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:Arial;background:#f6f7fb;padding:20px}
.box{background:#fff;padding:20px;border-radius:10px;max-width:360px;margin:auto}
.button{background:#0066ff;color:#fff;border:none;padding:10px 14px;border-radius:8px}
</style>
</head>
<body>

<div class="box">
    <h3>Admin Login</h3>
    <form method="POST">
        <input name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button class="button">Login</button>
    </form>
    <?php if ($msg): ?>
        <p style="color:red"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
</div>

</body>
</html>
<?php
exit; // ⛔ VERY IMPORTANT
endif;

/* ==========================
   ADMIN PANEL STARTS HERE
========================== */

/* UPLOAD SETTINGS */
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
$allowedExt = ['jpg','jpeg','png','gif','webp'];

/* HANDLE UPLOAD */
if (isset($_FILES['photo'])) {
    $uploaded = 0;
    foreach ($_FILES['photo']['name'] as $i => $name) {
        if ($_FILES['photo']['error'][$i] !== UPLOAD_ERR_OK) continue;
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) continue;

        $newName = time().'_'.mt_rand(1000,9999).'_'.$name;
        if (move_uploaded_file($_FILES['photo']['tmp_name'][$i], $uploadDir.$newName)) {
            $uploaded++;
        }
    }
    $msg = $uploaded ? "Uploaded $uploaded image(s)." : "No valid images uploaded.";
}

/* COMMENTS */
$commentsFile = "comments.json";
$comments = file_exists($commentsFile)
    ? json_decode(file_get_contents($commentsFile), true)
    : [];

/* DELETE IMAGE */
if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    $path = $uploadDir.$file;

    if (file_exists($path)) unlink($path);
    unset($comments[$file]);
    file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));

    header("Location: admin.php");
    exit;
}

/* DELETE COMMENT */
if (isset($_GET['img'], $_GET['idx'])) {
    $img = basename($_GET['img']);
    $idx = (int)$_GET['idx'];

    if (isset($comments[$img][$idx])) {
        array_splice($comments[$img], $idx, 1);
        file_put_contents($commentsFile, json_encode($comments, JSON_PRETTY_PRINT));
    }
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:Arial;background:#f6f7fb;padding:20px}
.box{background:#fff;padding:15px;border-radius:10px;margin-bottom:15px}
.button{padding:8px 12px;background:#0066ff;color:#fff;border-radius:8px;text-decoration:none;border:none}
table{width:100%;border-collapse:collapse}
td,th{padding:8px;border-bottom:1px solid #eee}
img{border-radius:6px}
</style>
</head>
<body>

<h2>Admin Panel</h2>

<a class="button" href="../gallery.php">View Gallery</a>
<a class="button" href="logout.php" style="background:#444">Logout</a>

<div class="box">
<h3>Upload Images</h3>
<form method="POST" enctype="multipart/form-data">
<input type="file" name="photo[]" multiple required>
<button class="button">Upload</button>
</form>
<p style="color:green"><?= htmlspecialchars($msg ?? "") ?></p>
</div>

<div class="box">
<h3>Uploaded Images</h3>
<table>
<tr><th>File</th><th>Preview</th><th>Action</th></tr>
<?php foreach (scandir($uploadDir) as $f):
    if ($f=='.'||$f=='..') continue;
    if (!in_array(strtolower(pathinfo($f,PATHINFO_EXTENSION)),$allowedExt)) continue;
?>
<tr>
<td><?= htmlspecialchars($f) ?></td>
<td><img src="<?= $uploadDir.$f ?>" height="60"></td>
<td>
<a href="?delete=<?= urlencode($f) ?>" onclick="return confirm('Delete image?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<div class="box">
<h3>Comments</h3>
<?php foreach ($comments as $img=>$list): ?>
<strong><?= htmlspecialchars($img) ?></strong>
<?php foreach ($list as $i=>$c): ?>
<div style="background:#eee;padding:6px;margin-top:6px;border-radius:6px">
<?= htmlspecialchars($c) ?>
<a href="?img=<?= urlencode($img) ?>&idx=<?= $i ?>" style="color:red;margin-left:10px">Delete</a>
</div>
<?php endforeach; ?>
<br>
<?php endforeach; ?>
</div>

</body>
</html>
