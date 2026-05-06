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
<title>EPGA</title>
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
    <li><a href="index.php">Home</a></li>
    <li><a href="blog.php">Blog</a></li>

    <li class="dropdown">
      <a href="portefolio.php">Register ▾</a>
      <div class="dropdown-content">
        <a href="portefolio.php">Register</a>
        <a href="images/gallery.php">Gallery</a>
        
      </div>
    </li>

    <li class="dropdown">
      <a href="about.php">About ▾</a>
      <div class="dropdown-content">
        <a href="team.php">Team</a>
        <a href="history.php">History</a>
        <a href="vision.php">Vision</a>
      </div>
    </li>

    <li><a href="contact.php">Contact</a></li>
  </ul>
</nav>