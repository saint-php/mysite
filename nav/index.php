

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<title>Eagle's Peak Global Academy</title>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>

/* RESET */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

/* BODY */
body { background: #f5f7fa; color: #333; }

/* TOP MARQUEE */
marquee {
  padding: 10px;
  background: #3f94e9;
  color: white;
  font-weight: bold;
}

/* LOGO */
.logo img {
  width: 120px;
  margin: 20px auto;
  display: block;
}

/* NAVBAR */
nav {
  display: flex;
  justify-content: center;
  gap: 40px;
  padding: 15px;
  background: #fff;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  flex-wrap: wrap;
}

nav a {
  text-decoration: none;
  color: #3f94e9;
  font-weight: 600;
  font-size: 18px;
}

nav a:hover {
  color: #1b6ec2;
}

/* SLIDESHOW */
.slideshow-container {
  max-width: 97%;
  position: relative;
  margin: auto;
  overflow: hidden;
}

.mySlides {
  display: none;
  animation: fade 1.5s ease-in-out;
}

.mySlides img {
  width: 100%;
  height: auto;
  border-radius: 6px;
}

/* NEXT + PREVIOUS BUTTONS */
.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  padding: 16px;
  color: white;
  font-weight: bold;
  font-size: 25px;
  transition: background 0.4s;
  transform: translateY(-50%);
  border-radius: 50%;
  background: rgba(0,0,0,0.3);
}

.prev { left: 10px; }
.next { right: 10px; }

.prev:hover, .next:hover {
  background: rgba(0,0,0,0.6);
}

/* Fade Animation */
@keyframes fade {
  from { opacity: .4 }
  to { opacity: 1 }
}

/* IMAGES SECTION */
.image-grid {
  display: flex;
  justify-content: center;
  gap: 20px;
  padding: 40px;
  flex-wrap: wrap;
}

.image-grid img {
  width: 300px;
  max-width: 100%;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  transition: transform 0.3s;
}

.image-grid img:hover {
  transform: scale(1.04);
}

/* FOOTER */
footer {
  background: #3f94e9;
  color: white;
  padding: 30px;
  margin-top: 40px;
}

footer a { color: #fff; text-decoration: none; }
footer a:hover { text-decoration: underline; }

.footer-links {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
}

.footer-links div {
  margin: 10px;
}

.social-icons i {
  margin-right: 10px;
}

.footer-bottom {
  margin-top: 20px;
  text-align: center;
  font-size: 14px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  nav { gap: 20px; }
  nav a { font-size: 16px; }
  .prev, .next { font-size: 20px; }
  .image-grid { padding: 20px; }
}


/* Director's Desk Section */
.directors-desk {
    background:  white;
    padding: 60px 20px;
    color: black;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

.desk-container {
    max-width: 900px;
    margin: auto;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.directors-desk h2 {
    font-size: 2.2rem;
    text-align: center;
    margin-bottom: 10px;
    color: #ffd700;
}

.directors-desk h3 {
    text-align: center;
    font-size: 1.4rem;
    margin-bottom: 30px;
    font-weight: 500;
}

.directors-desk p {
    line-height: 1.8;
    font-size: 1rem;
    margin-bottom: 18px;
    color: black;
}

.signature {
    margin-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.3);
    padding-top: 20px;
    text-align: right;
}

.signature p {
    margin: 0;
    font-size: 1.05rem;
}

.signature span {
    font-size: 0.95rem;
    opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 768px) {
    .desk-container {
        padding: 25px;
    }

    .directors-desk h2 {
        font-size: 1.8rem;
    }

    .directors-desk h3 {
        font-size: 1.2rem;
    }

    .directors-desk p {
        font-size: 0.95rem;
    }
}

</style>
</head>

<body>

<marquee>Welcome to our e-portal. You have been granted access to the platform. Proceed to login.</marquee>

<div class="logo">
  <img src="photos/logo.jpg">
</div>

<?php include 'header.php'; ?>

<!-- Slideshow -->
<div class="slideshow-container">

  <div class="mySlides">
    <img src="photos/11.jpg">
  </div>

  <div class="mySlides">
    <img src="photos/lab.jpg">
  </div>

  <div class="mySlides">
    <img src="photos/7.jpg">
  </div>

  <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
  <a class="next" onclick="plusSlides(1)">&#10095;</a>

</div>

<br><br>
<section class="directors-desk">
    <div class="desk-container">
        <h2>From the Director’s Desk</h2>
        <h3>Welcome to Eagle’s Peak Global Academy</h3>

        <p>
            It is with great pride and heartfelt enthusiasm that I welcome you to
            <strong>Eagle’s Peak Global Academy</strong>. Our institution stands as a center
            of excellence where academic distinction, strong moral values, and global
            competence are nurtured in every learner.
        </p>

        <p>
            At Eagle’s Peak Global Academy, we believe education goes beyond the classroom.
            Our goal is to develop confident, disciplined, and innovative students who are
            prepared to excel academically and contribute meaningfully to society.
            Through a blend of modern teaching methods, digital learning tools, and
            character development, we ensure that each child reaches their highest potential.
        </p>

        <p>
            This school portal has been designed to strengthen communication between the
            school, parents, and students. It provides easy access to academic records,
            learning resources, announcements, and important updates—ensuring transparency
            and continuous engagement in your child’s educational journey.
        </p>

        <p>
            As Director and Proprietress, I reaffirm our commitment to providing a safe,
            supportive, and forward-thinking learning environment. Together with our
            dedicated staff and supportive parents, we will continue to raise learners
            who are disciplined, knowledgeable, and globally minded.
        </p>

        <div class="signature">
            <p><strong>The Managing Director / Proprietress</strong></p>
            <span>Eagle’s Peak Global Academy</span><br>
             <img src="photos/2.jpg" style="width: 150px;
  max-width: 100%;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  transition: transform 0.3s;">
        </div>
    </div>
</section>

<br><br>
<!-- Image Section -->

<?php include 'footer.php'?>
<!-- JAVASCRIPT FOR SLIDESHOW -->
<script>
let slideIndex = 0;
showSlides();

// AUTO SLIDESHOW
function showSlides() {
  let slides = document.getElementsByClassName("mySlides");

  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }

  slideIndex++;
  if (slideIndex > slides.length) { slideIndex = 1 }

  slides[slideIndex - 1].style.display = "block";
  setTimeout(showSlides, 3000);
}

// MANUAL CONTROLS
function plusSlides(n) {
  slideIndex += n - 1;
  showSlides();
}
</script>

</body>
</html>
