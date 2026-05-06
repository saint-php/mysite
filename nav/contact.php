<!-- Include Font Awesome CSS using the modern v6 reference -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include 'header.php'; ?> 

<br><br> 
send an email:<br> 
<!-- Use standard HTML for links and icons -->
<a href="mailto:eaglespeakglobalacademy7@gmail.com?subject=Website%20Inquiry&body=Hi%20there%2C%20I%27d%20like%20to%20learn%20more%20about%20your%20services." 
   aria-label="Email eaglespeakglobalacademy7@gmail.com" style="color:#333;text-decoration:none;"> 
    <i class="fas fa-envelope" style="font-size:24px;"></i>
    <span style="vertical-align: top; margin-left: 5px;">eaglespeakglobalacademy7@gmail.com</span>
</a>

<br><br><br> 

call or message us:<br> 
<!-- Phone icon (with dropdown) -->
<div class="contact-options"> 
    <a href="#" id="phoneIcon" aria-label="Contact us via phone or message" style="color:#333;text-decoration:none;"> 
        <i class="fas fa-phone" style="font-size:24px;"></i>
        <span style="vertical-align: top; margin-left: 5px;">2348028674837 OR 08146827502</span>
    </a> 
    <div class="options" id="contactMenu"> 
        <a href="https://wa.me/2348028674837?text=Hi%2C%20I%27d%20like%20to%20inquire%20about%20your%20services" target="_blank" rel="noopener noreferrer"> 
            💬 WhatsApp 
        </a> 
        <a href="tel:+2348146827502"> 
            📞 Call Now 
        </a> 
    </div> 
</div> 
<?php include 'footer.php'; ?>
<style> 
.contact-options { 
    position: relative; 
    display: inline-block; 
} 
.options { 
    display: none; 
    position: absolute; 
    background: white; 
    border: 1px solid #ccc; 
    padding: 8px; 
    border-radius: 5px; 
    top: 30px; 
    left: 0; 
    /* Ensure it appears above other elements */
    z-index: 10; 
} 
.options a { 
    display: block; 
    text-decoration: none; 
    color: #333; 
    padding: 4px 8px; 
    white-space: nowrap; /* Prevents wrapping if menu is narrow */
} 
.options a:hover { 
    background: #f0f0f0; 
} 
</style> 

<script> 
// Corrected JavaScript to use getElementById and proper syntax
const phoneIcon = document.getElementById('phoneIcon'); 
const menu = document.getElementById('contactMenu'); 

phoneIcon.addEventListener('click', (e) => { 
    e.preventDefault(); 
    // Toggle the display style correctly
    if (menu.style.display === 'block') {
        menu.style.display = 'none';
    } else {
        menu.style.display = 'block';
    }
}); 

// Close menu when clicking outside
document.addEventListener('click', (e) => { 
    if (!phoneIcon.contains(e.target) && !menu.contains(e.target)) { 
        menu.style.display = 'none'; 
    } 
}); 
</script>
