<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include 'header.php'; ?> 

<section class="contact-section">
    <div class="contact-container">
        
        <h2 class="section-title">Get in Touch</h2>
        <p class="section-subtitle">We are here to help. Reach out to us via email or phone.</p>

        <div class="contact-grid">

            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=eaglespeakglobalacademy7@gmail.com&su=Website%20Inquiry&body=Hello%20Eaglespeak%20Academy," target="_blank" class="contact-card">

                <div class="icon-box email-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="card-content">
                    <h3>Send an Email</h3>
                    <p>eaglespeakglobalacademy7@gmail.com</p>
                </div>
            </a>

            <div class="contact-card" id="phoneTrigger" tabindex="0">
                <div class="icon-box phone-icon">
                    <i class="fas fa-phone-volume"></i>
                </div>
                <div class="card-content">
                    <h3>Call or Message</h3>
                    <p>+234 802 867 4837 <span class="divider">|</span> 081 4682 7502</p>
                </div>
                
                <div class="dropdown-menu" id="contactMenu">
                    <a href="https://wa.me/2348028674837?text=Hi%2C%20I%27d%20like%20to%20inquire%20about%20your%20services" target="_blank" class="dropdown-item whatsapp">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="tel:+2348146827502" class="dropdown-item call">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<style>
    /* --- General Section Styles --- */
    .contact-section {
        padding: 60px 20px;
        background-color: #f8f9fa; /* Light gray background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .contact-container {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }

    .section-title {
        font-size: 28px;
        color: #333;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .section-subtitle {
        color: #666;
        margin-bottom: 40px;
    }

    /* --- Grid Layout --- */
    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    /* --- Card Styling --- */
    .contact-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        position: relative; /* For dropdown positioning */
        border: 1px solid #eee;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    /* --- Icon Styling --- */
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        flex-shrink: 0;
    }

    .email-icon { background: linear-gradient(135deg, #FF9800, #F57C00); }
    .phone-icon { background: linear-gradient(135deg, #2196F3, #1976D2); }

    /* --- Text Styling --- */
    .card-content {
        text-align: left;
    }

    .card-content h3 {
        margin: 0 0 5px 0;
        font-size: 16px;
        color: #333;
        font-weight: 600;
    }

    .card-content p {
        margin: 0;
        font-size: 14px;
        color: #555;
        word-break: break-all; /* Prevents long emails from breaking layout */
    }

    .divider { margin: 0 5px; color: #ccc; }

    /* --- Dropdown Menu --- */
    .dropdown-menu {
        display: none; /* Hidden by default */
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        z-index: 100;
        overflow: hidden;
        margin-top: 10px;
        animation: fadeIn 0.2s ease-in-out;
    }

    /* Class added by JS to show menu */
    .dropdown-menu.active {
        display: block;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        text-decoration: none;
        color: #333;
        font-weight: 500;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }

    .dropdown-item:last-child { border-bottom: none; }
    .dropdown-item:hover { background: #f9f9f9; }

    /* Specific Dropdown Colors */
    .whatsapp { color: #25D366; }
    .call { color: #333; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Mobile Responsive Tweak */
    @media (max-width: 480px) {
        .contact-grid { grid-template-columns: 1fr; }
        .card-content p { font-size: 13px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneTrigger = document.getElementById('phoneTrigger');
    const contactMenu = document.getElementById('contactMenu');

    // Toggle Menu on Click
    phoneTrigger.addEventListener('click', function(e) {
        // Stop the click from bubbling up immediately
        e.stopPropagation();
        contactMenu.classList.toggle('active');
    });

    // Close menu when clicking anywhere else on the page
    document.addEventListener('click', function(e) {
        if (!phoneTrigger.contains(e.target)) {
            contactMenu.classList.remove('active');
        }
    });

    // Prevent menu closing when clicking inside the menu itself
    contactMenu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
</script>