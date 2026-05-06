<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'header.php'; ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our History | Eagle's Peak Global Academy</title>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #2686e6;
      --primary-dark: #1a5fb4;
      --secondary: #1f6fc2;
      --accent: #c9a227;
      --accent-light: #e6d27a;
      --accent-dark: #a88420;
      --text: #2d3748;
      --text-light: #718096;
      --bg: #f4f8ff;
      --white: #ffffff;
      --border: #e2e8f0;
      --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
      --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
      --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 80px;
    }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--text);
      line-height: 1.7;
      background: var(--bg);
      overflow-x: hidden;
    }

    /* ─── HERO ─── */
    .hero {
      background: linear-gradient(135deg, #2686e6 0%, #1f6fc2 100%);
      color: var(--white);
      padding: 100px 20px 80px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.05)"/></svg>');
      background-size: 30px 30px;
      animation: patternMove 20s linear infinite;
    }

    @keyframes patternMove {
      0% { transform: translate(0, 0); }
      100% { transform: translate(30px, 30px); }
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 800px;
      margin: 0 auto;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .hero-badge {
      display: inline-block;
      border: 1px solid rgba(255,255,255,0.3);
      padding: 8px 24px;
      border-radius: 50px;
      font-size: 0.85em;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 25px;
      font-weight: 500;
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.05);
    }

    .hero h1 {
      font-family: 'Crimson Text', serif;
      font-size: 3.5em;
      font-weight: 700;
      margin-bottom: 15px;
      letter-spacing: -1px;
      line-height: 1.2;
    }

    .hero-subtitle {
      font-size: 1.2em;
      font-weight: 300;
      opacity: 0.9;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }

    .hero-divider {
      width: 80px;
      height: 4px;
      background: var(--accent);
      margin: 30px auto 0;
      border-radius: 2px;
      position: relative;
      overflow: hidden;
    }

    .hero-divider::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
      animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
      100% { left: 100%; }
    }

    /* ─── MAIN CONTENT ─── */
    .main-content {
      max-width: 1100px;
      margin: 0 auto;
      padding: 80px 20px;
    }

    .intro-section {
      text-align: center;
      margin-bottom: 80px;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
      opacity: 0;
      transform: translateY(30px);
    }

    .intro-section.visible {
      animation: fadeInUp 0.8s ease forwards;
    }

    .intro-text {
      font-family: 'Crimson Text', serif;
      font-size: 1.5em;
      font-style: italic;
      color: var(--text-light);
      line-height: 1.8;
      position: relative;
      padding: 0 20px;
    }

    .intro-text::before,
    .intro-text::after {
      content: '❝';
      position: absolute;
      font-size: 2em;
      color: var(--accent);
      opacity: 0.3;
      line-height: 1;
    }

    .intro-text::before {
      top: -15px;
      left: -10px;
    }

    .intro-text::after {
      content: '❞';
      bottom: -25px;
      right: -10px;
    }

    /* ─── TIMELINE ─── */
    .timeline {
      position: relative;
      padding: 40px 0;
    }

    .timeline::before {
      content: '';
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      width: 4px;
      height: 100%;
      background: linear-gradient(to bottom, var(--primary), var(--accent), var(--primary));
      top: 0;
      border-radius: 2px;
    }

    .timeline-item {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 60px;
      position: relative;
      opacity: 0;
      transform: translateY(40px);
    }

    .timeline-item.visible {
      animation: fadeInUp 0.7s ease forwards;
    }

    .timeline-item:last-child {
      margin-bottom: 0;
    }

    .timeline-content {
      width: 42%;
      background: var(--white);
      padding: 35px;
      border-radius: 16px;
      box-shadow: var(--shadow-md);
      position: relative;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 1px solid var(--border);
    }

    .timeline-content::before {
      content: '';
      position: absolute;
      top: 30px;
      width: 20px;
      height: 20px;
      background: var(--white);
      border-top: 1px solid var(--border);
      border-right: 1px solid var(--border);
      transform: rotate(45deg);
    }

    .timeline-item:nth-child(odd) .timeline-content {
      margin-right: auto;
      margin-left: 0;
      text-align: right;
    }

    .timeline-item:nth-child(odd) .timeline-content::before {
      right: -11px;
    }

    .timeline-item:nth-child(even) .timeline-content {
      margin-left: auto;
      margin-right: 0;
      text-align: left;
    }

    .timeline-item:nth-child(even) .timeline-content::before {
      left: -11px;
      transform: rotate(-135deg);
    }

    .timeline-content:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: var(--shadow-lg);
      border-color: var(--accent-light);
    }

    .timeline-year {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, var(--accent), var(--accent-dark));
      color: var(--white);
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1em;
      box-shadow: 0 6px 20px rgba(201, 162, 39, 0.4);
      z-index: 2;
      border: 5px solid var(--white);
      transition: all 0.3s ease;
    }

    .timeline-year:hover {
      transform: translateX(-50%) scale(1.1);
      box-shadow: 0 8px 25px rgba(201, 162, 39, 0.6);
    }

    .timeline-year span {
      font-size: 0.7em;
      font-weight: 500;
      opacity: 0.9;
    }

    .timeline-icon {
      font-size: 2.2em;
      color: var(--accent);
      margin-bottom: 15px;
      display: inline-block;
      transition: transform 0.3s ease;
    }

    .timeline-content:hover .timeline-icon {
      transform: scale(1.2) rotate(5deg);
    }

    .timeline-title {
      font-family: 'Crimson Text', serif;
      font-size: 1.5em;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 12px;
    }

    .timeline-desc {
      color: var(--text-light);
      font-size: 0.95em;
      line-height: 1.8;
    }

    /* ─── QUOTE ─── */
    .quote-section {
      background: var(--white);
      padding: 80px 40px;
      margin: 80px 0;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      text-align: center;
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(30px);
    }

    .quote-section.visible {
      animation: fadeInUp 0.8s ease forwards;
    }

    .quote-section::before {
      content: '"';
      font-family: 'Crimson Text', serif;
      font-size: 8em;
      color: var(--accent);
      opacity: 0.15;
      position: absolute;
      top: -10px;
      left: 30px;
      line-height: 1;
    }

    .quote-section::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
      background: linear-gradient(to bottom, var(--primary), var(--accent));
    }

    .quote-text {
      font-family: 'Crimson Text', serif;
      font-size: 1.6em;
      font-style: italic;
      color: var(--primary);
      max-width: 700px;
      margin: 0 auto 25px;
      line-height: 1.6;
      position: relative;
      z-index: 1;
    }

    .quote-author {
      font-weight: 600;
      color: var(--text-light);
      font-size: 0.95em;
      letter-spacing: 1px;
    }

    /* ─── ACHIEVEMENTS ─── */
    .achievements {
      padding: 60px 0;
    }

    .section-header {
      text-align: center;
      margin-bottom: 60px;
      opacity: 0;
      transform: translateY(30px);
    }

    .section-header.visible {
      animation: fadeInUp 0.8s ease forwards;
    }

    .section-header h2 {
      font-family: 'Crimson Text', serif;
      font-size: 2.4em;
      color: var(--primary);
      margin-bottom: 12px;
    }

    .section-header p {
      color: var(--text-light);
      font-size: 1.1em;
    }

    .achievements-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .achievement-card {
      background: var(--white);
      padding: 40px 35px;
      border-radius: 16px;
      box-shadow: var(--shadow-sm);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border-top: 4px solid var(--accent);
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: translateY(30px);
    }

    .achievement-card.visible {
      animation: fadeInUp 0.6s ease forwards;
    }

    .achievement-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(38, 134, 230, 0.03), rgba(201, 162, 39, 0.03));
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .achievement-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow-lg);
    }

    .achievement-card:hover::before {
      opacity: 1;
    }

    .achievement-icon {
      font-size: 2.5em;
      color: var(--accent);
      margin-bottom: 20px;
      display: inline-block;
      transition: all 0.3s ease;
    }

    .achievement-card:hover .achievement-icon {
      transform: scale(1.15) rotate(-5deg);
    }

    .achievement-title {
      font-family: 'Crimson Text', serif;
      font-size: 1.4em;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 12px;
    }

    .achievement-desc {
      color: var(--text-light);
      font-size: 0.95em;
      line-height: 1.8;
    }

    /* ─── STATS ─── */
    .stats-section {
      background: linear-gradient(135deg, #2686e6 0%, #1f6fc2 100%);
      padding: 100px 20px;
      margin: 80px 0 0;
      color: var(--white);
      position: relative;
      overflow: hidden;
    }

    .stats-section::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.03)"/></svg>');
      background-size: 40px 40px;
      animation: patternMove 25s linear infinite;
    }

    .stats-grid {
      max-width: 1000px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 50px;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .stat-item {
      padding: 20px;
      position: relative;
    }

    .stat-item:not(:last-child)::after {
      content: '';
      position: absolute;
      right: -25px;
      top: 50%;
      transform: translateY(-50%);
      width: 1px;
      height: 60px;
      background: rgba(255,255,255,0.2);
    }

    .stat-number {
      font-family: 'Crimson Text', serif;
      font-size: 3.5em;
      font-weight: 700;
      color: var(--accent);
      margin-bottom: 10px;
      line-height: 1;
    }

    .stat-label {
      font-size: 1em;
      font-weight: 500;
      opacity: 0.9;
      letter-spacing: 0.5px;
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 768px) {
      .hero {
        padding: 80px 20px 60px;
      }

      .hero h1 {
        font-size: 2.5em;
      }

      .timeline::before {
        left: 30px;
      }

      .timeline-item {
        justify-content: flex-start;
        margin-bottom: 40px;
      }

      .timeline-content {
        width: calc(100% - 80px);
        margin-left: 70px !important;
        text-align: left !important;
        padding: 25px;
      }

      .timeline-item:nth-child(odd) .timeline-content::before,
      .timeline-item:nth-child(even) .timeline-content::before {
        left: -11px;
        right: auto;
        transform: rotate(-135deg);
      }

      .timeline-year {
        left: 30px;
        transform: translateX(-50%);
        width: 60px;
        height: 60px;
        font-size: 0.85em;
      }

      .timeline-year:hover {
        transform: translateX(-50%) scale(1.1);
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
      }

      .stat-item:not(:last-child)::after {
        display: none;
      }

      .stat-number {
        font-size: 2.5em;
      }

      .quote-section {
        padding: 60px 25px;
      }

      .quote-text {
        font-size: 1.3em;
      }

      .achievements-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .hero h1 {
        font-size: 2em;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .timeline-content {
        width: calc(100% - 65px);
        margin-left: 55px !important;
        padding: 20px;
      }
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

    /* Scrollbar styling */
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

    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }
  </style>
</head>

<body>

  <!-- ─── HERO ─── -->
  <section class="hero">
    <div class="hero-content">
      <div class="hero-badge">Established 2016</div>
      <h1>Our History</h1>
      <p class="hero-subtitle">A decade of excellence, innovation, and nurturing soaring eagles who lead with knowledge and character</p>
      <div class="hero-divider"></div>
    </div>
  </section>

  <!-- ─── MAIN CONTENT ─── -->
  <div class="main-content">

    <div class="intro-section">
      <p class="intro-text">
        From humble beginnings as a vision to replace a legacy institution, Eagle's Peak Global Academy has transformed into a beacon of academic excellence, producing generations of leaders equipped for the challenges of tomorrow.
      </p>
    </div>

    <!-- Timeline -->
    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-content">
          <div class="timeline-icon"><i class="fas fa-seedling"></i></div>
          <div class="timeline-title">The Foundation</div>
          <div class="timeline-desc">
            On the 5th of September, 2016, Eagle's Peak Global Academy was established as a progressive successor to the now-defunct Eagles Foundation Academy. With a vision rooted in excellence and moral integrity, the institution opened its doors to young learners ready to soar.
          </div>
        </div>
        <div class="timeline-year">2016</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-content">
          <div class="timeline-icon"><i class="fas fa-school"></i></div>
          <div class="timeline-title">Early Growth</div>
          <div class="timeline-desc">
            The institution commenced operations with Creche, Nursery, Primary, and Junior Secondary classes. A nurturing environment was established where foundational values of discipline, curiosity, and excellence were instilled from the earliest stages of education.
          </div>
        </div>
        <div class="timeline-year">2017<br><span>+</span></div>
      </div>

      <div class="timeline-item">
        <div class="timeline-content">
          <div class="timeline-icon"><i class="fas fa-graduation-cap"></i></div>
          <div class="timeline-title">Expansion to Senior Secondary</div>
          <div class="timeline-desc">
            Responding to the growing demand for quality senior secondary education, the institution expanded to include Senior Secondary classes. This marked a pivotal moment, enabling students to complete their full secondary education within the Eagle's Peak ecosystem of excellence.
          </div>
        </div>
        <div class="timeline-year">2018<br><span>+</span></div>
      </div>

      <div class="timeline-item">
        <div class="timeline-content">
          <div class="timeline-icon"><i class="fas fa-award"></i></div>
          <div class="timeline-title">Accreditation & Excellence</div>
          <div class="timeline-desc">
            The school secured full accreditation as an examination centre for WAEC, NECO, BECE, and Common Entrance examinations. This recognition affirmed the institution's commitment to meeting and exceeding national educational standards.
          </div>
        </div>
        <div class="timeline-year">2020<br><span>+</span></div>
      </div>
    </div>

    <!-- Quote -->
    <div class="quote-section">
      <p class="quote-text">We do not just educate students; we groom soaring eagles who will rise above challenges and lead with wisdom, integrity, and excellence.</p>
      <p class="quote-author">— Eagle's Peak Global Academy Philosophy</p>
    </div>

    <!-- Achievements -->
    <div class="achievements">
      <div class="section-header">
        <h2>Our Proud Achievements</h2>
        <p>A legacy of academic excellence and student success</p>
      </div>

      <div class="achievements-grid">
        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-medal"></i></div>
          <div class="achievement-title">Examination Excellence</div>
          <div class="achievement-desc">
            Our students have consistently excelled in WASSCE and SSCE examinations, achieving outstanding results that reflect the quality of instruction and dedication to academic rigour.
          </div>
        </div>

        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-university"></i></div>
          <div class="achievement-title">University Admissions</div>
          <div class="achievement-desc">
            Graduates have secured admissions into prestigious universities through exceptional performance in UTME and Post-UTME examinations, pursuing courses in medicine, engineering, law, and the sciences.
          </div>
        </div>

        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-certificate"></i></div>
          <div class="achievement-title">Accredited Centre</div>
          <div class="achievement-desc">
            Fully accredited examination centre for WAEC, NECO, BECE, and Common Entrance, ensuring our students take national examinations in a familiar, well-prepared environment.
          </div>
        </div>

        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-users"></i></div>
          <div class="achievement-title">Holistic Development</div>
          <div class="achievement-desc">
            Beyond academics, we nurture talents in arts, sports, leadership, and character development, producing well-rounded individuals ready to contribute meaningfully to society.
          </div>
        </div>

        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-lightbulb"></i></div>
          <div class="achievement-title">Innovation in Learning</div>
          <div class="achievement-desc">
            From practical science experiments to creative arts compositions, our assessment methods encourage critical thinking, creativity, and hands-on learning experiences.
          </div>
        </div>

        <div class="achievement-card">
          <div class="achievement-icon"><i class="fas fa-star"></i></div>
          <div class="achievement-title">Moral Excellence</div>
          <div class="achievement-desc">
            Guided by our motto "Ahead in Excellence and Morals," we instil values of integrity, respect, discipline, and responsibility in every student who passes through our gates.
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- ─── STATS ─── -->
  <section class="stats-section">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-number" data-target="10">0</div>
        <div class="stat-label">Years of Excellence</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="4">0</div>
        <div class="stat-label">Examination Accreditations</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="500">0</div>
        <div class="stat-label">Graduates in Tertiary Institutions</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="6">0</div>
        <div class="stat-label">Educational Levels</div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <!-- ─── JS ─── -->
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

    document.querySelectorAll('.intro-section, .timeline-item, .quote-section, .section-header, .achievement-card').forEach(el => {
      observer.observe(el);
    });

    // Counter animation for stats
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counters = entry.target.querySelectorAll('.stat-number');
          counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
              current += increment;
              if (current < target) {
                counter.textContent = Math.ceil(current) + (target > 100 ? '+' : '');
                requestAnimationFrame(updateCounter);
              } else {
                counter.textContent = target + (target > 100 ? '+' : '');
              }
            };
            
            updateCounter();
          });
          statsObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    statsObserver.observe(document.querySelector('.stats-section'));

    // Dropdown close on outside click (preserved from original)
    document.addEventListener('click', e => {
      if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
      }
    });
  </script>

</body>
</html>