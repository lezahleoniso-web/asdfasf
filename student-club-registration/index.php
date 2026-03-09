<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UniClub — Student Club Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:    #0B1F3A;
      --navy2:   #122649;
      --gold:    #C9A84C;
      --gold2:   #E6C76A;
      --cream:   #F5F1E8;
      --white:   #FFFFFF;
      --gray:    #8A9BB0;
      --border:  rgba(201,168,76,0.25);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--navy);
      color: var(--white);
      overflow-x: hidden;
    }

    /* ── NOISE TEXTURE OVERLAY ── */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none; z-index: 0; opacity: 0.4;
    }

    /* ── NAV ── */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.25rem 4rem;
      background: rgba(11,31,58,0.85);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--border);
    }
    .nav-logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem; font-weight: 800;
      color: var(--gold);
      letter-spacing: 0.02em;
    }
    .nav-logo span { color: var(--white); }
    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a {
      color: var(--gray); text-decoration: none;
      font-size: 0.875rem; font-weight: 500; letter-spacing: 0.04em;
      transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--gold); }
    .nav-cta {
      background: var(--gold); color: var(--navy);
      padding: 0.6rem 1.5rem; border-radius: 4px;
      font-weight: 600; font-size: 0.875rem;
      text-decoration: none; letter-spacing: 0.04em;
      transition: background 0.2s, transform 0.15s;
    }
    .nav-cta:hover { background: var(--gold2); transform: translateY(-1px); }

    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center;
      padding: 6rem 2rem 4rem;
      position: relative; z-index: 1;
      background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(201,168,76,0.07) 0%, transparent 70%);
    }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 0.5rem;
      background: rgba(201,168,76,0.12);
      border: 1px solid var(--border);
      color: var(--gold); font-size: 0.78rem; font-weight: 600;
      letter-spacing: 0.1em; text-transform: uppercase;
      padding: 0.45rem 1.2rem; border-radius: 50px;
      margin-bottom: 2rem;
      animation: fadeDown 0.6s ease both;
    }
    .hero-badge::before { content: '✦'; font-size: 0.6rem; }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.8rem, 7vw, 5.5rem);
      font-weight: 800; line-height: 1.08;
      letter-spacing: -0.02em;
      margin-bottom: 1.5rem;
      animation: fadeDown 0.6s 0.1s ease both;
    }
    .hero h1 em {
      font-style: italic; color: var(--gold);
    }

    .hero p {
      max-width: 560px;
      font-size: 1.1rem; line-height: 1.75;
      color: var(--gray); font-weight: 300;
      margin-bottom: 2.5rem;
      animation: fadeDown 0.6s 0.2s ease both;
    }

    .hero-btns {
      display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;
      animation: fadeDown 0.6s 0.3s ease both;
    }
    .btn-primary {
      background: var(--gold); color: var(--navy);
      padding: 0.9rem 2.2rem; border-radius: 4px;
      font-weight: 700; font-size: 0.95rem;
      text-decoration: none; letter-spacing: 0.03em;
      transition: all 0.2s;
      box-shadow: 0 4px 24px rgba(201,168,76,0.3);
    }
    .btn-primary:hover { background: var(--gold2); transform: translateY(-2px); box-shadow: 0 8px 32px rgba(201,168,76,0.4); }
    .btn-secondary {
      background: transparent; color: var(--white);
      padding: 0.9rem 2.2rem; border-radius: 4px;
      font-weight: 500; font-size: 0.95rem;
      text-decoration: none; letter-spacing: 0.03em;
      border: 1px solid rgba(255,255,255,0.2);
      transition: all 0.2s;
    }
    .btn-secondary:hover { border-color: var(--gold); color: var(--gold); }

    /* ── DIVIDER ── */
    .divider {
      width: 60px; height: 2px;
      background: linear-gradient(90deg, var(--gold), transparent);
      margin: 0 auto 1rem;
    }

    /* ── CLUBS SECTION ── */
    .section {
      position: relative; z-index: 1;
      padding: 6rem 4rem;
      max-width: 1200px; margin: 0 auto;
    }
    .section-label {
      font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;
      color: var(--gold); font-weight: 600; margin-bottom: 0.75rem;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 3vw, 2.6rem); font-weight: 700;
      margin-bottom: 1rem;
    }
    .section-sub {
      color: var(--gray); font-size: 1rem; max-width: 480px;
      line-height: 1.7; margin-bottom: 3rem;
    }

    .clubs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
    }
    .club-card {
      background: rgba(255,255,255,0.03);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 2rem 1.75rem;
      transition: all 0.25s;
      position: relative; overflow: hidden;
    }
    .club-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--gold), transparent);
      transform: scaleX(0); transform-origin: left;
      transition: transform 0.3s;
    }
    .club-card:hover { border-color: rgba(201,168,76,0.4); transform: translateY(-4px); background: rgba(255,255,255,0.05); }
    .club-card:hover::before { transform: scaleX(1); }
    .club-icon { font-size: 2rem; margin-bottom: 1rem; }
    .club-card h3 { font-family: 'Playfair Display', serif; font-size: 1.2rem; margin-bottom: 0.5rem; }
    .club-card p { color: var(--gray); font-size: 0.88rem; line-height: 1.65; }
    .club-members {
      display: inline-block; margin-top: 1rem;
      font-size: 0.75rem; color: var(--gold);
      background: rgba(201,168,76,0.1); border: 1px solid var(--border);
      padding: 0.25rem 0.75rem; border-radius: 50px; font-weight: 600;
    }

    /* ── STATS ── */
    .stats-bar {
      position: relative; z-index: 1;
      background: rgba(201,168,76,0.06);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }
    .stats-inner {
      max-width: 1200px; margin: 0 auto;
      padding: 3rem 4rem;
      display: grid; grid-template-columns: repeat(4, 1fr);
      gap: 2rem; text-align: center;
    }
    .stat-num {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem; font-weight: 800; color: var(--gold);
    }
    .stat-label { font-size: 0.82rem; color: var(--gray); letter-spacing: 0.05em; margin-top: 0.25rem; }

    /* ── CTA BANNER ── */
    .cta-banner {
      position: relative; z-index: 1;
      padding: 5rem 4rem;
      text-align: center;
      background: radial-gradient(ellipse 70% 80% at 50% 50%, rgba(201,168,76,0.08), transparent);
    }
    .cta-banner h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 3vw, 2.8rem); font-weight: 700;
      margin-bottom: 1rem;
    }
    .cta-banner p { color: var(--gray); margin-bottom: 2rem; }

    /* ── FOOTER ── */
    footer {
      position: relative; z-index: 1;
      border-top: 1px solid var(--border);
      padding: 2rem 4rem;
      display: flex; align-items: center; justify-content: space-between;
      color: var(--gray); font-size: 0.82rem;
    }
    .footer-logo { font-family: 'Playfair Display', serif; color: var(--gold); font-size: 1.1rem; }

    /* ── ANIMATIONS ── */
    @keyframes fadeDown {
      from { opacity: 0; transform: translateY(-18px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      nav { padding: 1rem 1.5rem; }
      .nav-links { display: none; }
      .section { padding: 4rem 1.5rem; }
      .stats-inner { grid-template-columns: repeat(2,1fr); padding: 2rem 1.5rem; }
      footer { flex-direction: column; gap: 1rem; text-align: center; padding: 2rem 1.5rem; }
      .cta-banner { padding: 4rem 1.5rem; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo">Uni<span>Club</span></div>
  <ul class="nav-links">
    <li><a href="#clubs">Clubs</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="register.php">Register</a></li>
  </ul>
  <a href="register.php" class="nav-cta">Join Now</a>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge">Student Club Portal — Academic Year 2025–2026</div>
  <h1>Where Students<br><em>Connect & Grow</em></h1>
  <p>
    Discover your passion, join a community, and build lasting connections.
    UniClub is the official gateway to all student organizations at our university.
  </p>
  <div class="hero-btns">
    <a href="register.php" class="btn-primary">Register Now</a>
    <a href="#clubs" class="btn-secondary">Explore Clubs ↓</a>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-inner">
    <div>
      <div class="stat-num">24+</div>
      <div class="stat-label">Active Clubs</div>
    </div>
    <div>
      <div class="stat-num">1,800+</div>
      <div class="stat-label">Members</div>
    </div>
    <div>
      <div class="stat-num">120+</div>
      <div class="stat-label">Events per Year</div>
    </div>
    <div>
      <div class="stat-num">10+</div>
      <div class="stat-label">Years Running</div>
    </div>
  </div>
</div>

<!-- CLUBS -->
<section id="clubs" class="section">
  <div class="section-label">Our Organizations</div>
  <div class="divider"></div>
  <h2 class="section-title">Find Your Community</h2>
  <p class="section-sub">From technology to the arts — there's a place for every student.</p>

  <div class="clubs-grid">
    <div class="club-card">
      <div class="club-icon">💻</div>
      <h3>Computer Science Society</h3>
      <p>Hackathons, coding bootcamps, and industry mentorship for tech-minded students.</p>
      <span class="club-members">★ 280 Members</span>
    </div>
    <div class="club-card">
      <div class="club-icon">🎨</div>
      <h3>Fine Arts & Design Club</h3>
      <p>Exhibitions, workshops, and collaborative projects celebrating visual creativity.</p>
      <span class="club-members">★ 145 Members</span>
    </div>
    <div class="club-card">
      <div class="club-icon">📢</div>
      <h3>Debate & Oratory Society</h3>
      <p>Sharpen your critical thinking and public speaking in regional competitions.</p>
      <span class="club-members">★ 90 Members</span>
    </div>
    <div class="club-card">
      <div class="club-icon">🌱</div>
      <h3>Environmental Advocates</h3>
      <p>Sustainability campaigns, clean-up drives, and green campus initiatives.</p>
      <span class="club-members">★ 165 Members</span>
    </div>
    <div class="club-card">
      <div class="club-icon">🎭</div>
      <h3>Performing Arts Guild</h3>
      <p>Theater productions, dance showcases, and musical performances all year round.</p>
      <span class="club-members">★ 200 Members</span>
    </div>
    <div class="club-card">
      <div class="club-icon">📰</div>
      <h3>Campus Journalism Club</h3>
      <p>Student newspaper, photography, and digital media storytelling for the campus.</p>
      <span class="club-members">★ 75 Members</span>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<div class="cta-banner" id="about">
  <div class="divider"></div>
  <h2>Ready to Be Part of Something Bigger?</h2>
  <p>Registration is free and open to all enrolled students. Join today.</p>
  <a href="register.php" class="btn-primary">Create Your Account →</a>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">UniClub</div>
  <div>© 2025 University Student Affairs Office. All rights reserved.</div>
  <div>Built with PHP & MySQL</div>
</footer>

</body>
</html>
