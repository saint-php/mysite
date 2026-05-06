<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eagle's Peak Global Academy</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2686e6;
            --primary-dark: #1a5fb4;
            --secondary: #1f6fc2;
            --accent: #c9a227;
            --accent-light: #e6d27a;
            --navy: #1a2a6c;
            --text: #2d3748;
            --text-light: #718096;
            --bg: #f4f8ff;
            --white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ─── NAVBAR ─── */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            padding: 0 20px;
            box-shadow: 0 6px 20px rgba(38, 134, 230, 0.25);
            border-bottom: 2px solid var(--accent);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 0 20px;
            box-shadow: 0 4px 25px rgba(38, 134, 230, 0.35);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        /* Logo */
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
            color: var(--navy);
            box-shadow: 0 4px 15px rgba(201, 162, 39, 0.3);
        }

        .logo-text {
            color: var(--white);
        }

        .logo-text .school-name {
            font-family: 'Crimson Text', serif;
            font-size: 1.3em;
            font-weight: 700;
            line-height: 1.2;
            display: block;
        }

        .logo-text .school-tag {
            font-size: 0.7em;
            opacity: 0.85;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Nav Menu */
        .nav-menu {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-menu > li {
            position: relative;
        }

        .nav-menu > li > a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-menu > li > a:hover,
        .nav-menu > li > a.active {
            color: var(--white);
            background: rgba(255,255,255,0.1);
        }

        .nav-menu > li > a i {
            font-size: 0.85em;
            transition: transform 0.3s ease;
        }

        /* Dropdown */
        .dropdown > a {
            cursor: pointer;
        }

        .dropdown > a .dropdown-arrow {
            transition: transform 0.3s ease;
            display: inline-block;
        }

        .dropdown.active > a .dropdown-arrow {
            transform: rotate(180deg);
        }

        .dropdown-content {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            min-width: 220px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            border: 1px solid var(--border);
        }

        .dropdown.active .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-content::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 30px;
            width: 12px;
            height: 12px;
            background: var(--white);
            transform: rotate(45deg);
            border-left: 1px solid var(--border);
            border-top: 1px solid var(--border);
        }

        .dropdown-content a {
            display: block;
            padding: 12px 18px;
            color: var(--text);
            font-size: 0.9em;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
            z-index: 1;
        }

        .dropdown-content a:first-child {
            border-radius: 12px 12px 0 0;
        }

        .dropdown-content a:last-child {
            border-radius: 0 0 12px 12px;
        }

        .dropdown-content a:hover {
            background: var(--bg);
            color: var(--primary);
            padding-left: 24px;
        }

        .dropdown-content a i {
            width: 20px;
            color: var(--accent);
            margin-right: 8px;
        }

        /* CTA Button */
        .nav-cta {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: var(--navy) !important;
            font-weight: 700 !important;
            padding: 10px 22px !important;
            border-radius: 50px !important;
            transition: all 0.3s ease;
        }

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(201, 162, 39, 0.4);
            background: linear-gradient(135deg, var(--accent-light), var(--accent)) !important;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            background: none;
            border: none;
            z-index: 1001;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--white);
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        /* ─── MOBILE MENU ─── */
        .mobile-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(3px);
        }

        .mobile-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* ─── PAGE CONTENT ─── */
        main {
            padding: 120px 20px 60px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        main h1 {
            font-family: 'Crimson Text', serif;
            font-size: 2.5em;
            color: var(--navy);
            margin-bottom: 15px;
        }

        main p {
            font-size: 1.1em;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 0;
                right: -100%;
                width: 280px;
                height: 100vh;
                background: linear-gradient(180deg, var(--primary), var(--navy));
                flex-direction: column;
                padding: 80px 20px 30px;
                gap: 5px;
                transition: right 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                overflow-y: auto;
            }

            .nav-menu.active {
                right: 0;
            }

            .nav-menu > li {
                width: 100%;
            }

            .nav-menu > li > a {
                padding: 14px 18px;
                font-size: 1em;
                border-radius: 10px;
            }

            .dropdown-content {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: rgba(255,255,255,0.1);
                border: none;
                margin-top: 5px;
                display: none;
                min-width: 100%;
            }

            .dropdown.active .dropdown-content {
                display: block;
            }

            .dropdown-content::before {
                display: none;
            }

            .dropdown-content a {
                color: var(--white);
                padding: 12px 20px;
            }

            .dropdown-content a:hover {
                background: rgba(255,255,255,0.1);
                color: var(--accent-light);
            }

            .dropdown-content a i {
                color: var(--accent-light);
            }

            .nav-cta {
                margin-top: 10px;
                text-align: center;
                justify-content: center;
            }

            .logo-text .school-name {
                font-size: 1.1em;
            }

            .logo-text .school-tag {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .nav-container {
                height: 60px;
            }

            .logo-icon {
                width: 38px;
                height: 38px;
                font-size: 1.1em;
            }

            main {
                padding-top: 100px;
            }

            main h1 {
                font-size: 1.8em;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            border-radius: 4px;
        }
        /* Logo */
.logo-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, var(--accent), var(--accent-light));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3em;
    color: var(--navy);
    box-shadow: 0 4px 15px rgba(201, 162, 39, 0.3);
    overflow: hidden;
}

.logo-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 12px;
}
    </style>
</head>

<body>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleMenu()"></div>
<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <div class="logo-icon">
                <img src="logos.jpeg" alt="EPGA Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-graduation-cap\'></i>';">
            </div>
            <div class="logo-text">
                <span class="school-name">Eagle's Peak</span>
                <span class="school-tag">Global Academy</span>
            </div>
        </a>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="portefolio.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="blog.php"><i class="fas fa-images"></i> Gallery</a></li>
                <li><a href="\mysite\login\admin_dashboard.php"><i class="fas fa-"></i> Admin Login</a></li>
                
                <li class="dropdown">
                    <a href="javascript:void(0)" onclick="toggleDropdown(event)">
                        <i class="fas fa-info-circle"></i> About 
                        <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                    </a>
                    <div class="dropdown-content">
                        <a href="about.php"><i class="fas fa-school"></i> About Us</a>
                        <a href="history.php"><i class="fas fa-landmark"></i> Our History</a>
                        <a href="vision.php"><i class="fas fa-eye"></i> Our Vision</a>
                    </div>
                </li>

                <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="login/dashboard.php" class="nav-cta"><i class="fas fa-user-graduate"></i> Student Portal</a></li>
            </ul>

            <button class="hamburger" id="hamburger" onclick="toggleMenu()" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        <h1>Welcome to Eagle's Peak Global Academy</h1>
        <p>Ahead in Excellence and Morals. Nurturing soaring eagles for a brighter tomorrow.</p>
    </main>

    <script>
        // Toggle mobile menu
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            const hamburger = document.getElementById('hamburger');
            const overlay = document.getElementById('mobileOverlay');
            
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
            overlay.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        }

        // Toggle dropdown
        function toggleDropdown(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const dropdown = event.target.closest('.dropdown');
            const allDropdowns = document.querySelectorAll('.dropdown');
            
            // Close other dropdowns
            allDropdowns.forEach(d => {
                if (d !== dropdown) d.classList.remove('active');
            });
            
            dropdown.classList.toggle('active');
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
            }
        });

        // Close mobile menu on link click
        document.querySelectorAll('.nav-menu a:not(.dropdown > a)').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleMenu();
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Active link highlighting based on current page
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.nav-menu a').forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPage || (currentPage === '' && href === 'index.php')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    </script>

</body>
</html>