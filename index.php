<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Eagle's Peak Global Academy</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<?php include 'header.php'; ?>


<div class="announcement-bar">
    <div class="announcement-track">
        <span class="announcement-text">
            <i class="fas fa-bullhorn"></i> Welcome to the <strong>Eagle's Peak Global Academy</strong> e-portal. 
            Your gateway to academic excellence starts here. 
            <a href="login/index.php" class="announcement-link">Proceed to Login</a> or 
            <a href="portefolio.php" class="announcement-link">Register</a>
        </span>
        <span class="announcement-text" aria-hidden="true">
            <i class="fas fa-bullhorn"></i> Welcome to the <strong>Eagle's Peak Global Academy</strong> e-portal. 
            Your gateway to academic excellence starts here.
            <a href="login/index.php" class="announcement-link">Proceed to Login</a> or 
            <a href="portefolio.php" class="announcement-link">Register</a>
        </span>
    </div>
</div>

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
        <h3>Welcome to Eagle’s Peak Global Academy</h3>
        <p>It is with great pride and heartfelt enthusiasm that I welcome you to <strong>Eagle’s Peak Global Academy</strong>. Our institution stands as a center of excellence where academic distinction, strong moral values, and global competence are nurtured in every learner.</p>
        <p>At Eagle’s Peak Global Academy, we believe education goes beyond the classroom. Our goal is to develop confident, disciplined, and innovative students who are prepared to excel academically and contribute meaningfully to the society. Through a blend of modern teaching methods, digital learning tools, and character development, we ensure that each child reaches their highest potential.</p>
        <p>This school portal has been designed to strengthen communication among the school, parents, and students. It provides easy access to academic records, learning resources, announcements, and important updates—ensuring transparency and continuous engagement in your child’s educational journey.</p>
        <p>As Director and Proprietress, I reaffirm our commitment to providing a safe, supportive, and forward-thinking learning environment. Together with our dedicated staff and supportive parents, we will continue to raise learners who are disciplined, knowledgeable, and globally minded.</p>
        <div class="signature">
            <strong>The Managing Director / Proprietress</strong><br>
            <span>Eagle’s Peak Global Academy</span><br>
            <img src="photos/2.jpg" alt="Signature">
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<style>
    :root {
        --primary: #3f94e9;
        --primary-dark: #2c6eb5;
        --bg-body: #f3f6f9;
        --shadow-lg: 0 15px 35px rgba(0,0,0,0.1);
        --radius: 12px;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: system-ui, -apple-system, sans-serif; background: var(--bg-body); color: #333; line-height: 1.6; overflow-x: hidden; }

    /* ALERT BAR */
   .announcement-bar {
    background: linear-gradient(90deg, var(--navy), var(--primary));
    color: var(--white);
    padding: 12px 0;
    overflow: hidden;
    position: relative;
    border-bottom: 2px solid var(--accent);
}

.announcement-track {
    display: flex;
    width: max-content;
    animation: scroll 20s linear infinite;
}

.announcement-track:hover {
    animation-play-state: paused;
}

.announcement-text {
    padding: 0 40px;
    white-space: nowrap;
    font-size: 0.95em;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}

.announcement-text i {
    color: var(--accent-light);
}

.announcement-link {
    color: var(--accent-light);
    text-decoration: none;
    font-weight: 700;
    border-bottom: 1px solid transparent;
    transition: border-color 0.3s ease;
}

.announcement-link:hover {
    border-bottom-color: var(--accent-light);
}

@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

    /* LOGO */
    .logo { text-align: center; background: #fff; padding: 15px 0; }
    .logo img { width: 120px; height: auto; }

    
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
    animation: fadeEffect 2.25s linear;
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

    /* CONTENT SECTION */
    .directors-desk { padding: 50px 20px; }
    .desk-container {
        max-width: 900px;
        margin: auto;
        background: #fff;
        padding: 50px;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
    }
    .directors-desk h2 { color: var(--primary); margin-bottom: 10px; text-align: center; font-size: 2.2rem; }
    .directors-desk h3 { text-align: center; margin-bottom: 40px; font-weight: 500; color: #666; font-size: 1.3rem; }
    .directors-desk p { margin-bottom: 22px; font-size: 1.1rem; color: #444; text-align: justify; }

    .signature { margin-top: 40px; text-align: right; border-top: 1px solid #eee; padding-top: 30px; }
    .signature img { width: 160px; margin-top: 15px; border-radius: 8px; border: 1px solid #ddd; padding: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

    /* MOBILE ADJUSTMENTS */
    @media (max-width: 768px) {
        .slideshow-container { height: 300px; }
        .desk-container { padding: 25px; }
        .prev { left: 10px; }
        .next { right: 10px; }
        .prev, .next { width: 35px; height: 35px; font-size: 16px; }
    }
</style>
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
    }, 3500); // ⚡ FAST slideshow (0.9s)
}
</script>
<!-- TOP ANNIVERSARY BANNER -->
<div class="anniversary-top-banner" id="anniversaryTopBanner">
    <div class="banner-content">
        <i class="fa fa-graduation-cap"></i>
        <span>
            🎉 Eagle’s Peak Global Academy celebrates
            <strong>10 Years of Excellence</strong> & Graduation Ceremony!
        </span>
        <button onclick="openAnniversaryModal()">View Details</button>
    </div>
    <span class="banner-close" onclick="closeAnniversaryBanner()">&times;</span>
</div>

<!-- ANNIVERSARY MODAL -->
<div class="anniversary-modal" id="anniversaryModal">
    <div class="modal-box">
        <span class="modal-close" onclick="closeAnniversaryModal()">&times;</span>

        <div class="modal-icon">
            <i class="fa fa-trophy"></i>
        </div>

        <h2>10th Year Anniversary & Graduation Ceremony</h2>
        <p>
            Eagle’s Peak Global Academy proudly invites parents, alumni,
            and well-wishers to celebrate a decade of academic excellence,
            discipline, and outstanding achievements.
        </p>

        <div class="modal-highlight">
            🎓 Celebrating Excellence • Growth • Success
        </div>

        <button class="modal-btn" onclick="closeAnniversaryModal()">
            Thank You
        </button>
    </div>
</div>

<style>
/* TOP BANNER */
.anniversary-top-banner {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(135deg, #3f94e9, #2c6eb5);
    color: #fff;
    z-index: 9998;
    box-shadow: 0 5px 20px rgba(0,0,0,0.25);
    animation: slideDown 0.7s ease;
}

.banner-content {
    max-width: 1200px;
    margin: auto;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 0.95rem;
}

.banner-content i {
    font-size: 20px;
}

.banner-content strong {
    font-weight: 700;
}

.banner-content button {
    margin-left: auto;
    background: #fff;
    color: #2c6eb5;
    border: none;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.banner-content button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.banner-close {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 22px;
    cursor: pointer;
    opacity: 0.9;
}

/* MODAL */
.anniversary-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background: #fff;
    width: 90%;
    max-width: 520px;
    border-radius: 18px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 30px 60px rgba(0,0,0,0.35);
    animation: zoomIn 0.5s ease;
    position: relative;
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #3f94e9, #2c6eb5);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    margin: -70px auto 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.modal-box h2 {
    color: #2c6eb5;
    margin-bottom: 15px;
}

.modal-box p {
    color: #555;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 20px;
}

.modal-highlight {
    background: #f1f6ff;
    color: #2c6eb5;
    padding: 10px;
    border-radius: 12px;
    font-weight: 600;
    margin-bottom: 25px;
}

.modal-btn {
    background: linear-gradient(135deg, #3f94e9, #2c6eb5);
    color: #fff;
    border: none;
    padding: 10px 26px;
    border-radius: 25px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 18px;
    font-size: 24px;
    cursor: pointer;
    color: #999;
}

/* ANIMATIONS */
@keyframes slideDown {
    from { transform: translateY(-100%); }
    to { transform: translateY(0); }
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* MOBILE */
@media (max-width: 600px) {
    .banner-content {
        flex-wrap: wrap;
        font-size: 0.85rem;
    }
    .banner-content button {
        margin-left: 0;
        margin-top: 8px;
    }
}
</style>

<script>
window.addEventListener("load", () => {
    setTimeout(() => {
        document.getElementById("anniversaryModal").style.display = "flex";
    }, 800);
});

function closeAnniversaryBanner() {
    document.getElementById("anniversaryTopBanner").style.display = "none";
}

function openAnniversaryModal() {
    document.getElementById("anniversaryModal").style.display = "flex";
}

function closeAnniversaryModal() {
    document.getElementById("anniversaryModal").style.display = "none";
}
</script>
<!-- COUNTDOWN + CONFETTI ENHANCEMENT -->
<style>
/* COUNTDOWN */
.event-countdown {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin: 20px 0;
}

.count-box {
    background: linear-gradient(135deg, #3f94e9, #2c6eb5);
    color: #fff;
    padding: 10px 14px;
    border-radius: 12px;
    min-width: 70px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

.count-box span {
    display: block;
    font-size: 1.3rem;
    font-weight: 700;
}

.count-box small {
    font-size: 0.75rem;
    opacity: 0.9;
}

/* EVENT INFO */
.event-info {
    background: #f1f6ff;
    padding: 14px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 600;
    color: #2c6eb5;
}

/* CONFETTI */
.confetti {
    position: fixed;
    top: -10px;
    width: 10px;
    height: 10px;
    background-color: red;
    opacity: 0.8;
    animation: confetti-fall linear forwards;
    z-index: 99999;
}

@keyframes confetti-fall {
    to {
        transform: translateY(110vh) rotate(720deg);
        opacity: 0;
    }
}
</style>

<script>
/* =========================
   EVENT DATE & COUNTDOWN
========================= */
const eventDate = (() => {
    const now = new Date();
    let year = now.getFullYear();
    const event = new Date(`July 30, ${year} 00:00:00`);
    if (event < now) year++;
    return new Date(`July 30, ${year} 00:00:00`);
})();

function updateCountdown() {
    const now = new Date().getTime();
    const distance = eventDate - now;

    if (distance < 0) return;

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((distance / (1000 * 60)) % 60);
    const seconds = Math.floor((distance / 1000) % 60);

    document.getElementById("cd-days").innerText = days;
    document.getElementById("cd-hours").innerText = hours;
    document.getElementById("cd-mins").innerText = minutes;
    document.getElementById("cd-secs").innerText = seconds;
}

setInterval(updateCountdown, 1000);

/* =========================
   CONFETTI EFFECT
========================= */
function launchConfetti() {
    const colors = ["#3f94e9", "#2c6eb5", "#ffd700", "#ffffff"];

    for (let i = 0; i < 80; i++) {
        const confetti = document.createElement("div");
        confetti.className = "confetti";
        confetti.style.left = Math.random() * 100 + "vw";
        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        confetti.style.animationDuration = (Math.random() * 3 + 2) + "s";
        confetti.style.width = confetti.style.height = (Math.random() * 8 + 6) + "px";
        document.body.appendChild(confetti);

        setTimeout(() => confetti.remove(), 5000);
    }
}

/* AUTO CONFETTI WHEN MODAL SHOWS */
setTimeout(launchConfetti, 1200);
</script>

<!-- INSERT INTO EXISTING MODAL CONTENT -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const modalBox = document.querySelector(".modal-box");
    if (!modalBox) return;

    modalBox.querySelector("p").insertAdjacentHTML("afterend", `
        <div class="event-info">
            📅 <strong>30th July</strong><br>
            
         📍 Venue: <a href="https://www.google.com/maps/place/Eagle's+peak+global+academy/@9.0293262,7.6507491,727m/data=!3m2!1e3!4b1!4m6!3m5!1s0x104e0786aa977f7b:0x5f2340f4734262b4!8m2!3d9.0293209!4d7.653324!16s%2Fg%2F11svqjb1cg?entry=ttu&g_ep=EgoyMDI1MTIwOS4wIKXMDSoKLDEwMDc5MjA3M0gBUAM%3D" target="_blank"> <strong>School Premises</strong>
        </div>

      </a>
    
           
        <div class="event-countdown">
            <div class="count-box"><span id="cd-days">0</span><small>Days</small></div>
            <div class="count-box"><span id="cd-hours">0</span><small>Hours</small></div>
            <div class="count-box"><span id="cd-mins">0</span><small>Minutes</small></div>
            <div class="count-box"><span id="cd-secs">0</span><small>Seconds</small></div>
        </div>
    `);

    updateCountdown();
});
</script>

<script>
/* ==============================
   SHOW ONLY ONCE PER VISIT
   (SESSION-BASED)
============================== */

const ANNIVERSARY_SESSION_KEY = "epga_10th_anniversary_session_seen";

/* On page load */
window.addEventListener("load", () => {
    if (sessionStorage.getItem(ANNIVERSARY_SESSION_KEY)) {
        const banner = document.getElementById("anniversaryTopBanner");
        const modal = document.getElementById("anniversaryModal");
        if (banner) banner.style.display = "none";
        if (modal) modal.style.display = "none";
    }
});

/* Close banner */
function closeAnniversaryBanner() {
    sessionStorage.setItem(ANNIVERSARY_SESSION_KEY, "true");
    document.getElementById("anniversaryTopBanner").style.display = "none";
}

/* Open modal manually */
function openAnniversaryModal() {
    sessionStorage.setItem(ANNIVERSARY_SESSION_KEY, "true");
    document.getElementById("anniversaryModal").style.display = "flex";
}

/* Close modal */
function closeAnniversaryModal() {
    sessionStorage.setItem(ANNIVERSARY_SESSION_KEY, "true");
    document.getElementById("anniversaryModal").style.display = "none";
}
</script>

</body>
</html>