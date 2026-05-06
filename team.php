<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Eagle's Peak Global Academy</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<?php include 'header.php'; ?>

<div class="logo">
    <img src="photos/logo.jpg" alt="Logo">
</div>

<marquee scrollamount="5">
    Welcome to our e-portal. You have been granted access to the platform. Proceed to login.
</marquee>

<style>
:root {
    --primary: #3f94e9;
    --bg-body: #f3f6f9;
    --radius: 12px;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: system-ui, -apple-system, sans-serif;
    background: var(--bg-body);
    color: #333;
    line-height: 1.6;
}

/* LOGO */
.logo {
    text-align: center;
    background: #fff;
    padding: 15px 0;
}
.logo img {
    width: 120px;
}

/* SLIDESHOW */
.slideshow-outer {
    max-width: 1100px;
    margin: 20px auto;
    padding: 0 15px;
}

.slideshow-container {
    position: relative;
    height: 500px;
    overflow: hidden;
    border-radius: var(--radius);
    background: #eee;
}

/* LOADER */
.loader {
    position: absolute;
    width: 40px;
    height: 40px;
    border: 4px solid #ddd;
    border-top: 4px solid var(--primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 5;
}

@keyframes spin {
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

.mySlides {
    display: none;
    width: 100%;
    height: 100%;
}

.mySlides img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 0.2s linear;
}

.mySlides img.loaded {
    opacity: 1;
}

/* FAST FADE */
.fade {
    animation: fadeEffect 0.25s linear;
}

@keyframes fadeEffect {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* NAV BUTTONS */
.prev, .next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    background: rgba(0,0,0,0.3);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    font-size: 20px;
    z-index: 10;
    transition: background 0.15s ease;
}

.prev { left: 15px; }
.next { right: 15px; }

.prev:hover, .next:hover {
    background: var(--primary);
}

/* CONTENT */
.directors-desk {
    padding: 50px 20px;
}

.desk-container {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 40px;
    border-radius: var(--radius);
}

.signature {
    margin-top: 30px;
    text-align: right;
}

.signature img {
    width: 150px;
    margin-top: 10px;
}

/* MOBILE */
@media (max-width: 768px) {
    .slideshow-container { height: 300px; }
}
</style>
</head>

<body>

<div class="slideshow-outer">
    <div class="slideshow-container">
        <div class="loader" id="mainLoader"></div>

        <div class="mySlides fade">
            <img src="photos/11.jpg" onload="imgLoaded(this)">
        </div>

        <div class="mySlides fade">
            <img src="photos/7.jpg" onload="imgLoaded(this)" onerror="imgError(this)">
        </div>

        <div class="mySlides fade">
            <img src="photos/sun (2).jpeg" onload="imgLoaded(this)" onerror="imgError(this)">
        </div>

        <div class="prev" onclick="plusSlides(-1)">&#10094;</div>
        <div class="next" onclick="plusSlides(1)">&#10095;</div>
    </div>
</div>

<section class="directors-desk">
    <div class="desk-container">
        <h2>From the Director’s Desk</h2>
        <p>
            Welcome to Eagle’s Peak Global Academy. We are committed to academic excellence,
            moral values, and global competence.
        </p>

        <div class="signature">
            <strong>The Managing Director / Proprietress</strong><br>
            Eagle’s Peak Global Academy<br>
            <img src="photos/2.jpg">
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
let slideIndex = 1;
let autoTimer;

showSlides(slideIndex);

function imgLoaded(img) {
    img.classList.add("loaded");
    document.getElementById("mainLoader").style.display = "none";
}

function imgError(img) {
    img.parentElement.innerHTML = "<div style='display:flex;align-items:center;justify-content:center;height:100%;color:#999;'>Image not found</div>";
    document.getElementById("mainLoader").style.display = "none";
}

function plusSlides(n) {
    clearTimeout(autoTimer);
    showSlides(slideIndex += n);
}

function showSlides(n) {
    let slides = document.getElementsByClassName("mySlides");

    if (n > slides.length) slideIndex = 1;
    if (n < 1) slideIndex = slides.length;

    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }

    slides[slideIndex - 1].style.display = "block";

    autoTimer = setTimeout(() => {
        slideIndex++;
        showSlides(slideIndex);
    }, 900); // ⚡ FAST slideshow (0.9s)
}
</script>

</body>
</html>
