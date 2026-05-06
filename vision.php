<?php include 'header.php'; ?>

<section class="vision-section">
    <div class="vision-hero">
        <div class="vision-hero-content">
            <span class="vision-badge">Our Purpose</span>
            <h1 class="vision-title">Our Vision</h1>
            <div class="vision-divider"></div>
            <p class="vision-subtitle">Shaping tomorrow's leaders through excellence, innovation, and character</p>
        </div>
        <div class="vision-hero-pattern"></div>
    </div>

    <div class="vision-container">
        <div class="vision-intro-card">
            <div class="vision-icon">
                <i class="fas fa-eye"></i>
            </div>
            <p class="vision-intro">
                At <strong>Eagle's Peak Global Academy</strong>, our vision is to deliver
                <span class="highlight">high-quality, holistic, and future-driven education</span> at the
                basic and foundational levels, with a strong emphasis on
                <span class="highlight">science, technology, management, creativity, and character development</span>.
            </p>
        </div>

        <div class="vision-pillars">
            <div class="pillar-card">
                <div class="pillar-icon"><i class="fas fa-brain"></i></div>
                <h3>Critical Thinking</h3>
                <p>Inspiring curiosity, innovation, and lifelong learning through modern methodologies</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class="fas fa-shield-heart"></i></div>
                <h3>Character First</h3>
                <p>Raising confident, disciplined, and morally upright individuals</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon"><i class="fas fa-globe"></i></div>
                <h3>Global Impact</h3>
                <p>Developing quality manpower for local, national, and global contribution</p>
            </div>
        </div>

        <div class="vision-content">
            <div class="content-block">
                <div class="block-marker"></div>
                <p>
                    We are deeply committed to nurturing young minds in a <span class="highlight">safe, inclusive, and
                    stimulating learning environment</span> that inspires
                    curiosity, innovation, critical thinking, and lifelong learning.
                    Through well-structured academic programs, modern teaching methodologies,
                    and continuous assessment, we empower learners to discover, develop, and
                    maximize their unique talents and abilities.
                </p>
            </div>

            <div class="content-block">
                <div class="block-marker"></div>
                <p>
                    Our vision is to raise students who are
                    <span class="highlight">confident, disciplined, responsible, and forward-thinking</span>—individuals
                    who are not only academically sound but also morally upright and socially responsible.
                    We firmly believe that every child is endowed with innate potential and genius,
                    and our mission is to help each learner identify, nurture, and apply these strengths
                    effectively.
                </p>
            </div>

            <div class="content-block">
                <div class="block-marker"></div>
                <p>
                    By equipping our students with <span class="highlight">relevant knowledge, practical life skills,
                    digital competence, and positive values</span>, we aim to develop
                    quality manpower capable of adapting to a rapidly changing world
                    and contributing meaningfully to society at local, national, and global levels.
                </p>
            </div>
        </div>

        <div class="vision-conclusion-box">
            <div class="conclusion-accent"></div>
            <i class="fas fa-quote-left conclusion-quote-icon"></i>
            <p class="vision-conclusion">
                Ultimately, Eagle's Peak Global Academy envisions a future where our students
                <span class="highlight-strong">excel academically, innovate creatively, lead responsibly, and positively
                impact their communities and the world at large</span>.
            </p>
            <div class="conclusion-signature">
                <span class="signature-line"></span>
                <span class="signature-text">The Eagle's Peak Commitment</span>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #2686e6;
        --primary-dark: #1a5fb4;
        --secondary: #1f6fc2;
        --accent: #c9a227;
        --accent-light: #e6d27a;
        --accent-dark: #a88420;
        --navy: #1a2a6c;
        --text: #2d3748;
        --text-light: #718096;
        --bg: #f4f8ff;
        --white: #ffffff;
        --border: #e2e8f0;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
        --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
    }

    .vision-section {
        background: var(--bg);
        overflow: hidden;
    }

    /* ─── HERO ─── */
    .vision-hero {
        background: linear-gradient(135deg, var(--navy) 0%, var(--primary) 90%,  #1f6fc2 10%);
        padding: 120px 20px 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .vision-hero-pattern {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1.5" fill="rgba(255,255,255,0.04)"/></svg>');
        background-size: 40px 40px;
        animation: patternDrift 25s linear infinite;
    }

    @keyframes patternDrift {
        0% { transform: translate(0, 0); }
        100% { transform: translate(40px, 40px); }
    }

    .vision-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }

    .vision-badge {
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.25);
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 0.8em;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 20px;
        color: var(--accent-light);
        font-weight: 500;
        backdrop-filter: blur(10px);
        background: rgba(255,255,255,0.05);
    }

    .vision-title {
        font-family: 'Crimson Text', serif;
        font-size: 3.2em;
        color: var(--white);
        margin-bottom: 15px;
        font-weight: 700;
        letter-spacing: -1px;
    }

    .vision-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--accent), var(--accent-light));
        margin: 0 auto 25px;
        border-radius: 2px;
        position: relative;
        overflow: hidden;
    }

    .vision-divider::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
        animation: shimmer 2.5s infinite;
    }

    @keyframes shimmer {
        100% { left: 100%; }
    }

    .vision-subtitle {
        color: rgba(255,255,255,0.85);
        font-size: 1.15em;
        font-weight: 300;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* ─── CONTAINER ─── */
    .vision-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 60px 20px 80px;
        line-height: 1.8;
        font-size: 17px;
        color: var(--text);
    }

    /* ─── INTRO CARD ─── */
    .vision-intro-card {
        background: var(--white);
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: var(--shadow-md);
        margin-bottom: 50px;
        text-align: center;
        position: relative;
        border: 1px solid var(--border);
        opacity: 0;
        transform: translateY(30px);
    }

    .vision-intro-card.visible {
        animation: fadeInUp 0.7s ease forwards;
    }

    .vision-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: -85px auto 25px;
        box-shadow: 0 8px 25px rgba(38, 134, 230, 0.3);
        border: 4px solid var(--white);
    }

    .vision-icon i {
        font-size: 1.8em;
        color: var(--white);
    }

    .vision-intro {
        font-size: 1.15em;
        font-weight: 500;
        line-height: 1.9;
        color: var(--text);
    }

    /* ─── PILLARS ─── */
    .vision-pillars {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 60px;
    }

    .pillar-card {
        background: var(--white);
        padding: 35px 30px;
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-top: 4px solid var(--accent);
        opacity: 0;
        transform: translateY(30px);
    }

    .pillar-card.visible {
        animation: fadeInUp 0.6s ease forwards;
    }

    .pillar-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .pillar-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: transform 0.3s ease;
    }

    .pillar-card:hover .pillar-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .pillar-icon i {
        font-size: 1.5em;
        color: var(--white);
    }

    .pillar-card h3 {
        font-family: 'Crimson Text', serif;
        font-size: 1.3em;
        color: var(--navy);
        margin-bottom: 10px;
        font-weight: 700;
    }

    .pillar-card p {
        color: var(--text-light);
        font-size: 0.95em;
        line-height: 1.7;
    }

    /* ─── CONTENT BLOCKS ─── */
    .vision-content {
        margin-bottom: 50px;
    }

    .content-block {
        background: var(--white);
        padding: 35px 40px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: var(--shadow-sm);
        position: relative;
        padding-left: 60px;
        border: 1px solid var(--border);
        transition: all 0.3s ease;
        opacity: 0;
        transform: translateX(-20px);
    }

    .content-block.visible {
        animation: fadeInLeft 0.6s ease forwards;
    }

    .content-block:hover {
        box-shadow: var(--shadow-md);
        transform: translateX(5px);
    }

    .block-marker {
        position: absolute;
        left: 25px;
        top: 40px;
        width: 4px;
        height: 40px;
        background: linear-gradient(to bottom, var(--primary), var(--accent));
        border-radius: 2px;
    }

    .content-block p {
        margin: 0;
        line-height: 1.9;
        color: var(--text);
    }

    /* ─── HIGHLIGHTS ─── */
    .highlight {
        background: linear-gradient(120deg, rgba(201, 162, 39, 0.15) 0%, rgba(201, 162, 39, 0.15) 100%);
        background-repeat: no-repeat;
        background-size: 100% 40%;
        background-position: 0 88%;
        padding: 0 4px;
        font-weight: 600;
        color: var(--navy);
        transition: background-size 0.3s ease;
    }

    .content-block:hover .highlight {
        background-size: 100% 100%;
    }

    .highlight-strong {
        background: linear-gradient(120deg, rgba(38, 134, 230, 0.12) 0%, rgba(38, 134, 230, 0.12) 100%);
        background-repeat: no-repeat;
        background-size: 100% 40%;
        background-position: 0 88%;
        padding: 0 4px;
        font-weight: 700;
        color: var(--primary-dark);
    }

    /* ─── CONCLUSION ─── */
    .vision-conclusion-box {
        background: linear-gradient(135deg, var(--navy) 0%, #2d4a8a 100%);
        padding: 50px 45px;
        border-radius: 20px;
        color: var(--white);
        position: relative;
        overflow: hidden;
        text-align: center;
        opacity: 0;
        transform: translateY(30px);
    }

    .vision-conclusion-box.visible {
        animation: fadeInUp 0.8s ease forwards;
    }

    .conclusion-accent {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--accent), var(--accent-light), var(--accent));
    }

    .conclusion-quote-icon {
        font-size: 2.5em;
        color: var(--accent);
        opacity: 0.4;
        margin-bottom: 15px;
        display: block;
    }

    .vision-conclusion {
        font-size: 1.15em;
        font-weight: 500;
        line-height: 1.9;
        margin-bottom: 25px;
        position: relative;
        z-index: 1;
    }

    .conclusion-signature {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .signature-line {
        width: 50px;
        height: 2px;
        background: var(--accent);
    }

    .signature-text {
        font-family: 'Crimson Text', serif;
        font-size: 0.95em;
        color: var(--accent-light);
        font-style: italic;
        letter-spacing: 1px;
    }

    /* ─── ANIMATIONS ─── */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 768px) {
        .vision-hero {
            padding: 100px 20px 60px;
        }

        .vision-title {
            font-size: 2.4em;
        }

        .vision-container {
            padding: 40px 15px 60px;
        }

        .vision-intro-card {
            padding: 40px 25px;
        }

        .content-block {
            padding: 30px 25px 30px 50px;
        }

        .block-marker {
            left: 20px;
        }

        .vision-conclusion-box {
            padding: 40px 25px;
        }

        .pillar-card {
            padding: 30px 25px;
        }
    }

    @media (max-width: 480px) {
        .vision-title {
            font-size: 2em;
        }

        .vision-pillars {
            grid-template-columns: 1fr;
        }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
    }

    ::-webkit-scrollbar-track {
        background: var(--bg);
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
        border-radius: 5px;
    }
</style>

<script>
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.vision-intro-card, .pillar-card, .content-block, .vision-conclusion-box').forEach(el => {
        observer.observe(el);
    });

    // Stagger pillar animations
    const pillars = document.querySelectorAll('.pillar-card');
    pillars.forEach((pillar, index) => {
        pillar.style.animationDelay = `${index * 0.15}s`;
    });
</script>