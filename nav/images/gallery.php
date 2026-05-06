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
  padding:25px 20px;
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
  top:15px;
}
.hamburger span{
  width:28px;
  height:3px;
  background:white;
  margin-bottom:5px;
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
  <div class="hamburger" onclick="document.querySelector('.navbar ul').classList.toggle('show');">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <ul>
    <li><a href="../index.php">Home</a></li>
    <li><a href="../blog.php">Blog</a></li>

    <li class="dropdown">
      <a href="portefolio.php">Register ▾</a>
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

function showImages($folder, $allowed, $searchTerm) {
    foreach (scandir($folder) as $file) {
        if ($file === "." || $file === "..") continue;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;
        if ($searchTerm && strpos(strtolower($file), $searchTerm) === false) continue;
        $path = $folder . $file;

        echo '<div class="card">';
        echo "<img src=\"$path\" alt=\"$file\">";
        echo '<div class="meta">';
        echo '<div class="small">File: '.htmlspecialchars($file).'</div>';
        echo '</div></div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>EPGA Gallery - View Only</title>
<style>
body { font-family: Arial, sans-serif; padding: 20px; background:#f6f7fb; }
.header { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:15px; flex-wrap:wrap; }
.filter-box { display:flex; gap:10px; align-items:center; margin-bottom:16px; }
input, select, button { padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
button { cursor: pointer; background:#000; color:#fff; border:none; }
.gallery { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:16px; }
.card { background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06); position:relative; }
.card img { width:100%; height:220px; object-fit:cover; display:block; }
.card .meta { padding:10px; }
.small { font-size:13px; color:#666; }
</style>
</head><br><br>
<body>

<div class="header">
    <h2 style="margin:0">Photo Gallery</h2>
    <div>
        <?php if (isset($_SESSION['admin']) && $_SESSION['admin']===true): ?>
            <a href="admin.php" style="padding:8px 12px; background:#222; color:#fff; border-radius:8px; text-decoration:none;">Admin Panel</a>
            <a href="logout.php" style="padding:8px 12px; background:#888; color:#fff; border-radius:8px; text-decoration:none;">Logout</a>
        <?php else: ?>
            <a href="admin.php" style="padding:8px 12px; background:#0066ff; color:#fff; border-radius:8px; text-decoration:none;">Admin Login</a>
        <?php endif; ?>
    </div>
</div>

<form method="GET" class="filter-box">
    <select name="category" disabled>
        <option value="all" selected>All Categories (Disabled)</option>
        <?php 
        // Show categories but disabled, no category filtering for now
        /*
        foreach ($categories as $cat): 
            $folder=basename($cat); 
            $sel = ($selectedCategory==$folder)?'selected':''; 
        ?>
        <option value="<?php echo $folder; ?>" <?php echo $sel; ?>><?php echo $folder; ?></option>
        <?php endforeach; 
        */
        ?>
    </select>
    <input type="text" name="search" placeholder="Search photos..." value="<?php echo htmlspecialchars($search); ?>">
    <button>Filter</button>
</form>

<div class="gallery">
<?php
// Show images only from uploads folder
showImages($uploadDir, $allowed, $search);
?>
</div>

</body>
</html>
