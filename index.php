<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JobSpark — Find Your Next Role</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #0b0f1a;
      --surface: #131929;
      --card: #1a2235;
      --card-hover: #1f2a42;
      --accent: #f4a623;
      --accent2: #e05c2a;
      --text: #e8eaf0;
      --muted: #8a93a8;
      --border: #2a3450;
      --green: #2dd4a0;
      --radius: 14px;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 50% at 10% 0%, rgba(244,166,35,0.08) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 90% 100%, rgba(224,92,42,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 50% 60% at 50% 50%, rgba(45,212,160,0.04) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }

    /* ── NAV ── */
    header {
      position: sticky;
      top: 0;
      z-index: 100;
      background: rgba(11,15,26,0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--border);
    }

    nav {
      max-width: 1300px;
      margin: 0 auto;
      padding: 0 1.5rem;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .nav-logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 900;
      color: var(--accent);
      text-decoration: none;
      letter-spacing: -0.5px;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .nav-logo span { color: var(--text); }

    /* CENTER SEARCH */
    .nav-search-wrap {
      position: relative;
      flex: 1;
      max-width: 480px;
      margin: 0 1rem;
    }

    .nav-search-wrap input {
      width: 100%;
      padding: 0.6rem 3rem 0.6rem 1.1rem;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 40px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .nav-search-wrap input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(244,166,35,0.15);
    }
    .nav-search-wrap input::placeholder { color: var(--muted); }

    .nav-search-arrow {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      cursor: pointer;
      font-size: 0.75rem;
      transition: color 0.2s;
      user-select: none;
    }
    .nav-search-arrow:hover { color: var(--accent); }

    /* DROPDOWN */
    .search-dropdown {
      display: none;
      position: absolute;
      top: calc(100% + 10px);
      left: 0; right: 0;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 0.5rem 0;
      z-index: 200;
      box-shadow: 0 20px 60px rgba(0,0,0,0.5);
      max-height: 320px;
      overflow-y: auto;
    }
    .search-dropdown.open { display: block; }
    .dropdown-item {
      padding: 0.65rem 1.2rem;
      cursor: pointer;
      font-size: 0.88rem;
      color: var(--muted);
      transition: background 0.15s, color 0.15s;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .dropdown-item:hover { background: var(--card-hover); color: var(--text); }
    .dropdown-item .icon { font-size: 1rem; }

    /* DESKTOP NAV LINKS */
    .nav-links {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      flex-shrink: 0;
    }
    .nav-links a {
      color: var(--muted);
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 500;
      padding: 0.45rem 0.85rem;
      border-radius: 8px;
      transition: color 0.2s, background 0.2s;
      white-space: nowrap;
    }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-nav {
      background: var(--accent);
      color: #0b0f1a;
      font-weight: 600;
      padding: 0.45rem 1.1rem;
    }
    .nav-links .btn-nav:hover { background: #f5b840; color: #0b0f1a; }

    /* ── HAMBURGER ── */
    .nav-toggle {
      display: none;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 42px;
      height: 42px;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      cursor: pointer;
      gap: 5px;
      flex-shrink: 0;
      transition: border-color 0.2s;
    }
    .nav-toggle:hover { border-color: var(--accent); }

    .bar {
      display: block;
      width: 18px;
      height: 2px;
      background: var(--text);
      border-radius: 2px;
      transition: transform 0.3s ease, opacity 0.3s ease, width 0.3s ease;
      transform-origin: center;
    }

    .nav-toggle.open .bar:nth-child(1) {
      transform: translateY(7px) rotate(45deg);
    }
    .nav-toggle.open .bar:nth-child(2) {
      opacity: 0;
      width: 0;
    }
    .nav-toggle.open .bar:nth-child(3) {
      transform: translateY(-7px) rotate(-45deg);
    }

    /* ── MOBILE MENU ── */
    .mobile-menu {
      display: none;
      position: absolute;
      top: 65px;
      left: 0;
      right: 0;
      background: rgba(11,15,26,0.98);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--border);
      padding: 1rem 1.5rem 1.5rem;
      z-index: 99;
      animation: slideDown 0.2s ease;
    }
    .mobile-menu.open { display: block; }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .mobile-search {
      position: relative;
      margin-bottom: 1rem;
    }
    .mobile-search input {
      width: 100%;
      padding: 0.7rem 3rem 0.7rem 1.1rem;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 40px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      outline: none;
    }
    .mobile-search input:focus { border-color: var(--accent); }
    .mobile-search input::placeholder { color: var(--muted); }

    .mobile-nav-links {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .mobile-nav-links a {
      color: var(--muted);
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 500;
      padding: 0.75rem 1rem;
      border-radius: 10px;
      transition: color 0.2s, background 0.2s;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .mobile-nav-links a:hover { color: var(--text); background: var(--surface); }
    .mobile-nav-links .btn-mobile {
      background: var(--accent);
      color: #0b0f1a;
      font-weight: 700;
      text-align: center;
      justify-content: center;
      margin-top: 0.5rem;
    }
    .mobile-nav-links .btn-mobile:hover { background: #f5b840; }

    /* ── HERO ── */
    .hero {
      position: relative;
      z-index: 1;
      text-align: center;
      padding: 5rem 2rem 4rem;
      max-width: 800px;
      margin: 0 auto;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(244,166,35,0.1);
      border: 1px solid rgba(244,166,35,0.3);
      border-radius: 40px;
      padding: 0.35rem 1rem;
      font-size: 0.8rem;
      color: var(--accent);
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      margin-bottom: 1.5rem;
      animation: fadeUp 0.6s ease both;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.2rem, 6vw, 4.2rem);
      font-weight: 900;
      line-height: 1.1;
      letter-spacing: -1px;
      margin-bottom: 1.2rem;
      animation: fadeUp 0.6s 0.1s ease both;
    }
    .hero h1 em { font-style: italic; color: var(--accent); }

    .hero p {
      font-size: 1.05rem;
      color: var(--muted);
      line-height: 1.7;
      margin-bottom: 2.5rem;
      animation: fadeUp 0.6s 0.2s ease both;
    }

    /* HERO SEARCH BAR */
    .hero-search {
      display: flex;
      gap: 0.6rem;
      max-width: 560px;
      margin: 0 auto 2.5rem;
      animation: fadeUp 0.6s 0.3s ease both;
    }
    .hero-search input {
      flex: 1;
      padding: 0.85rem 1.3rem;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.2s;
      min-width: 0;
    }
    .hero-search input:focus { border-color: var(--accent); }
    .hero-search input::placeholder { color: var(--muted); }
    .hero-search button {
      padding: 0.85rem 1.6rem;
      background: var(--accent);
      color: #0b0f1a;
      border: none;
      border-radius: 12px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, transform 0.1s;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .hero-search button:hover { background: #f5b840; }
    .hero-search button:active { transform: scale(0.97); }

    .hero-stats {
      display: flex;
      justify-content: center;
      gap: 2.5rem;
      flex-wrap: wrap;
      animation: fadeUp 0.6s 0.4s ease both;
    }
    .stat { text-align: center; }
    .stat strong {
      display: block;
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--text);
    }
    .stat span { font-size: 0.8rem; color: var(--muted); }

    /* ── JOBS SECTION ── */
    .jobs-section {
      position: relative;
      z-index: 1;
      max-width: 1300px;
      margin: 0 auto;
      padding: 0 2rem 5rem;
    }

    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      font-weight: 700;
    }
    .job-count {
      font-size: 0.85rem;
      color: var(--muted);
      background: var(--surface);
      padding: 0.3rem 0.9rem;
      border-radius: 20px;
      border: 1px solid var(--border);
    }

    /* FILTERS */
    .filters {
      display: flex;
      gap: 0.6rem;
      flex-wrap: nowrap;
      overflow-x: auto;
      margin-bottom: 1.5rem;
      padding-bottom: 0.75rem;
      border-bottom: 1px solid var(--border);
      -webkit-overflow-scrolling: touch;
      scrollbar-width: thin;
      scrollbar-color: var(--border) transparent;
    }
    .filters::-webkit-scrollbar { height: 4px; }
    .filters::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

    .filter-btn {
      background: var(--surface);
      border: 1.5px solid var(--border);
      color: var(--muted);
      border-radius: 30px;
      padding: 0.45rem 1rem;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .filter-btn:hover, .filter-btn.active {
      background: var(--accent);
      border-color: var(--accent);
      color: #0b0f1a;
      font-weight: 600;
    }

    /* SALARY / SORT */
    .salary-filter {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }
    .salary-filter label {
      font-size: 0.85rem;
      color: var(--muted);
      font-weight: 500;
    }
    .salary-filter select {
      background: var(--surface);
      border: 1.5px solid var(--border);
      color: var(--text);
      border-radius: 8px;
      padding: 0.4rem 0.8rem;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.85rem;
      outline: none;
      cursor: pointer;
    }
    .salary-filter select:focus { border-color: var(--accent); }

    /* JOB GRID */
    .jobs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1rem;
    }

    .job-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 1.5rem;
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
      position: relative;
      overflow: hidden;
      animation: fadeUp 0.5s ease both;
    }
    .job-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 3px; height: 100%;
      background: linear-gradient(180deg, var(--accent), var(--accent2));
      opacity: 0;
      transition: opacity 0.2s;
    }
    .job-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 16px 48px rgba(0,0,0,0.35);
      border-color: rgba(244,166,35,0.3);
      background: var(--card-hover);
    }
    .job-card:hover::before { opacity: 1; }

    .card-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 0.9rem;
    }
    .company-logo {
      width: 44px; height: 44px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--surface), var(--border));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--accent);
      border: 1px solid var(--border);
      flex-shrink: 0;
    }
    .job-new {
      background: rgba(45,212,160,0.15);
      color: var(--green);
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.2rem 0.6rem;
      border-radius: 20px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      border: 1px solid rgba(45,212,160,0.3);
    }

    .job-title {
      font-size: 1.05rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 0.3rem;
      line-height: 1.3;
    }
    .job-company {
      font-size: 0.85rem;
      color: var(--muted);
      margin-bottom: 0.9rem;
    }

    .job-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
      margin-bottom: 1rem;
    }
    .tag {
      background: var(--surface);
      border: 1px solid var(--border);
      color: var(--muted);
      font-size: 0.76rem;
      padding: 0.25rem 0.65rem;
      border-radius: 6px;
      font-weight: 500;
    }

    .card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 0.9rem;
      border-top: 1px solid var(--border);
      gap: 0.75rem;
    }
    .salary {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--accent);
    }
    .apply-btn {
      background: transparent;
      border: 1.5px solid var(--accent);
      color: var(--accent);
      border-radius: 8px;
      padding: 0.4rem 1rem;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
      white-space: nowrap;
    }
    .apply-btn:hover {
      background: var(--accent);
      color: #0b0f1a;
    }

    /* LOADING / EMPTY */
    .loading, .empty-state {
      grid-column: 1 / -1;
      text-align: center;
      padding: 4rem 2rem;
      color: var(--muted);
    }
    .loading-spinner {
      width: 40px; height: 40px;
      border: 3px solid var(--border);
      border-top-color: var(--accent);
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
      margin: 0 auto 1rem;
    }
    .empty-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }

    /* PAGINATION */
    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 1rem;
      margin-top: 2rem;
      flex-wrap: wrap;
    }
    .pagination button {
      background: var(--surface);
      border: 1px solid var(--border);
      color: var(--text);
      padding: 0.5rem 1.2rem;
      border-radius: 8px;
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.88rem;
      transition: 0.2s;
    }
    .pagination button:hover { background: var(--accent); color: #0b0f1a; border-color: var(--accent); }
    .pagination button:disabled { opacity: 0.4; cursor: not-allowed; }
    .pagination button:disabled:hover { background: var(--surface); color: var(--text); border-color: var(--border); }
    #pageInfo { font-size: 0.88rem; color: var(--muted); }

    /* ANIMATIONS */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── FOOTER ── */
    .footer {
      background: #0b0f1a;
      color: #8a93a8;
      padding: 50px 20px 20px;
      border-top: 1px solid #2a3450;
      position: relative;
      z-index: 1;
    }
    .footer-container {
      max-width: 1200px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 30px;
    }
    .footer-col h3 { color: #fff; margin-bottom: 15px; font-size: 16px; }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 8px; }
    .footer-col ul li a { text-decoration: none; color: #8a93a8; font-size: 14px; transition: 0.3s; }
    .footer-col ul li a:hover { color: #f4a623; }
    .logo { color: #f4a623; font-family: 'Playfair Display', serif; }
    .logo span { color: #fff; }
    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      border-top: 1px solid #2a3450;
      padding-top: 15px;
      font-size: 14px;
    }

    /* ── RESPONSIVE BREAKPOINTS ── */

    /* Tablet: hide center search, show hamburger */
    @media (max-width: 900px) {
      .nav-search-wrap { display: none; }
      .nav-links { display: none; }
      .nav-toggle { display: flex; }
    }

    /* Small tablet adjustments */
    @media (max-width: 768px) {
      .hero { padding: 3rem 1.5rem 2.5rem; }
      .hero-stats { gap: 1.5rem; }
      .jobs-section { padding: 0 1.2rem 4rem; }
    }

    /* Mobile */
    @media (max-width: 600px) {
      nav { padding: 0 1rem; height: 58px; }
      .nav-logo { font-size: 1.3rem; }

      .hero { padding: 2.5rem 1.2rem 2rem; }
      .hero h1 { font-size: 2rem; }
      .hero p { font-size: 0.95rem; }

      .hero-search {
        flex-direction: column;
        gap: 0.5rem;
      }
      .hero-search input,
      .hero-search button {
        width: 100%;
        border-radius: 10px;
      }

      .hero-stats { gap: 1rem; }
      .stat strong { font-size: 1.2rem; }

      .jobs-grid { grid-template-columns: 1fr; }

      .salary-filter { gap: 0.5rem; }
      .salary-filter select { font-size: 0.8rem; padding: 0.35rem 0.6rem; }

      .card-footer {
        flex-direction: column;
        align-items: stretch;
      }
      .apply-btn {
        width: 100%;
        text-align: center;
        padding: 0.6rem 1rem;
      }

      .footer-container {
        grid-template-columns: repeat(2, 1fr);
      }

      .mobile-menu { top: 59px; }
    }

    @media (max-width: 380px) {
      .footer-container { grid-template-columns: 1fr; }
      .hero-stats { flex-direction: column; gap: 0.8rem; }
    }
  </style>
</head>
<body>

<!-- ── HEADER ── -->
<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>

    <!-- CENTER SEARCH (desktop only) -->
    <div class="nav-search-wrap">
      <input type="text" id="navSearchInput" placeholder="Search jobs, skills, companies..." autocomplete="off">
      <span class="nav-search-arrow" id="dropdownToggle">▾</span>
      <div class="search-dropdown" id="searchDropdown">
        <div class="dropdown-item" onclick="filterByCategory('Software Engineer')"><span class="icon">💻</span> Software Engineer</div>
        <div class="dropdown-item" onclick="filterByCategory('Frontend Developer')"><span class="icon">🎨</span> Frontend Developer</div>
        <div class="dropdown-item" onclick="filterByCategory('Backend Developer')"><span class="icon">⚙️</span> Backend Developer</div>
        <div class="dropdown-item" onclick="filterByCategory('Data')"><span class="icon">📊</span> Data & Analytics</div>
        <div class="dropdown-item" onclick="filterByCategory('DevOps')"><span class="icon">☁️</span> DevOps & Cloud</div>
        <div class="dropdown-item" onclick="filterByCategory('Manager')"><span class="icon">📋</span> Management</div>
        <div class="dropdown-item" onclick="filterByCategory('Designer')"><span class="icon">✏️</span> Design</div>
        <div class="dropdown-item" onclick="filterByCategory('Mobile')"><span class="icon">📱</span> Mobile Development</div>
      </div>
    </div>

    <!-- DESKTOP NAV LINKS -->
    <div class="nav-links" id="desktopLinks">
      <a href="jobs.php">Jobs</a>
      <a href="post-job1.php">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="login1.php">Login</a>
      <a href="register1.php" class="btn-nav">Register</a>
    </div>

    <!-- HAMBURGER BUTTON -->
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </button>
  </nav>

  <!-- MOBILE MENU (injected below header, inside <header> for sticky positioning) -->
  <div class="mobile-menu" id="mobileMenu" role="navigation" aria-label="Mobile navigation">
    <!-- Mobile Search -->
    <div class="mobile-search">
      <input type="text" id="mobileSearchInput" placeholder="Search jobs, skills, companies...">
    </div>
    <!-- Mobile Links -->
    <div class="mobile-nav-links">
      <a href="jobs.php">💼 Jobs</a>
      <a href="post-job1.php">📝 Post Job</a>
      <a href="dashboard.php">📊 Dashboard</a>
      <a href="login1.php">🔐 Login</a>
      <a href="register1.php" class="btn-mobile">Register Free →</a>
    </div>
  </div>
</header>

<!-- ── HERO ── -->
<section class="hero">
  <div class="hero-badge">🔥 50+ Jobs Available in India</div>
  <h1>Find Your <em>Dream Job</em><br>with JobSpark</h1>
  <p>Connect with top employers across India. Browse hundreds of curated opportunities and take your career to the next level.</p>

  <div class="hero-search">
    <input type="text" id="heroSearchInput" placeholder="Job title, skill, or company...">
    <button onclick="doSearch()">Search Jobs →</button>
  </div>

  <div class="hero-stats">
    <div class="stat"><strong id="totalCount">50+</strong><span>Live Jobs</span></div>
    <div class="stat"><strong>200+</strong><span>Companies</span></div>
    <div class="stat"><strong>₹6L–₹25L</strong><span>Salary Range</span></div>
  </div>
</section>

<!-- ── JOBS ── -->
<section class="jobs-section">
  <div class="section-header">
    <h2 class="section-title">Latest Openings</h2>
    <span class="job-count" id="jobCountLabel">Loading...</span>
  </div>

  <div class="filters">
    <button class="filter-btn active" onclick="setFilter('all', this)">All Jobs</button>
    <button class="filter-btn" onclick="setFilter('Software', this)">💻 Software</button>
    <button class="filter-btn" onclick="setFilter('Data', this)">📊 Data</button>
    <button class="filter-btn" onclick="setFilter('Design', this)">🎨 Design</button>
    <button class="filter-btn" onclick="setFilter('Cloud', this)">☁️ Cloud</button>
    <button class="filter-btn" onclick="setFilter('Mobile', this)">📱 Mobile</button>
    <button class="filter-btn" onclick="setFilter('Manager', this)">📋 Management</button>
    <button class="filter-btn" onclick="setFilter('Marketing', this)">📣 Marketing</button>
  </div>

  <div class="salary-filter">
    <label>💰 Salary:</label>
    <select id="salaryFilter" onchange="renderJobs()">
      <option value="all">All Salaries</option>
      <option value="10">Under ₹10L</option>
      <option value="15">₹10L – ₹15L</option>
      <option value="20">₹15L – ₹20L</option>
      <option value="21">Above ₹20L</option>
    </select>
    <label style="margin-left:0.5rem;">🔃 Sort:</label>
    <select id="sortFilter" onchange="renderJobs()">
      <option value="default">Default</option>
      <option value="salary-high">Salary: High to Low</option>
      <option value="salary-low">Salary: Low to High</option>
      <option value="az">A → Z</option>
    </select>
  </div>

  <div class="jobs-grid" id="jobsGrid">
    <div class="loading">
      <div class="loading-spinner"></div>
      <p>Loading jobs from database...</p>
    </div>
  </div>

  <div class="pagination" id="pagination">
    <button onclick="prevPage()" id="prevBtn">← Previous</button>
    <span id="pageInfo"></span>
    <button onclick="nextPage()" id="nextBtn">Next →</button>
  </div>
</section>

<!-- ── FOOTER ── -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h2 class="logo">Job<span>Spark</span></h2>
      <p>India's modern job platform to connect talent with top companies. Find jobs, hire faster, grow careers.</p>
    </div>
    <div class="footer-col">
      <h3>Popular Jobs</h3>
      <ul>
        <li><a href="#">Software Jobs</a></li>
        <li><a href="#">Data Analyst</a></li>
        <li><a href="#">Work from Home</a></li>
        <li><a href="#">Part Time Jobs</a></li>
        <li><a href="#">Fresher Jobs</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Jobs by City</h3>
      <ul>
        <li><a href="#">Jobs in Mumbai</a></li>
        <li><a href="#">Jobs in Delhi</a></li>
        <li><a href="#">Jobs in Bangalore</a></li>
        <li><a href="#">Jobs in Hyderabad</a></li>
        <li><a href="#">Jobs in Pune</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Company</h3>
      <ul>
        <li><a href="about_us1.php">About Us</a></li>
        <li><a href="Careers1.php">Careers</a></li>
        <li><a href="contact1.php">Contact</a></li>
        <li><a href="post-job1.php">Post a Job</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Legal</h3>
      <ul>
        <li><a href="privacy_policy1.php">Privacy Policy</a></li>
        <li><a href="Terms&Conditions1.php">Terms & Conditions</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 JobSpark. All rights reserved.</p>
  </div>
</footer>

<script>
  let allJobs = [];
  let activeFilter = 'all';
  let searchQuery = '';
  let currentPage = 1;
  const jobsPerPage = 20;

  const EMOJIS = {
    'Software': '💻', 'Frontend': '🎨', 'Backend': '⚙️', 'Full Stack': '🚀',
    'Data': '📊', 'QA': '🔬', 'DevOps': '☁️', 'Product': '📋',
    'UI': '✏️', 'Mobile': '📱', 'System': '🖥️', 'Cloud': '☁️',
    'Digital': '📣', 'Business': '📈', 'Technical': '📝', 'Project': '📌',
    'Cyber': '🔐', 'Machine': '🤖', 'Database': '🗄️', 'IT': '🛠️',
    'Sales': '💼', 'Network': '🌐', 'Content': '✍️', 'Scrum': '🏃',
    'SEO': '🔍', 'AI': '🧠', 'Blockchain': '⛓️', 'ERP': '🏭',
    'API': '🔌', 'Finance': '💰', 'HR': '👥', 'Operations': '⚙️',
    'Creative': '🎭', 'Market': '📊', 'Customer': '🤝', 'Information': '📂'
  };

  function getEmoji(title) {
    for (const [key, emoji] of Object.entries(EMOJIS)) {
      if (title.includes(key)) return emoji;
    }
    return '💼';
  }

  function getInitials(company) {
    return company.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase();
  }

  function parseSalary(salaryStr) {
    const match = salaryStr.replace(/[₹,]/g, '').match(/[\d.]+/);
    return match ? parseFloat(match[0]) : 0;
  }

  async function fetchJobs() {
    try {
      const res = await fetch('get_jobs.php');
      const data = await res.json();
      allJobs = data;
      document.getElementById('totalCount').textContent = allJobs.length + '+';
      renderJobs();
    } catch (err) {
      allJobs = [
        { id:1, title:'Software Engineer', company:'TechWorks Solutions', salary:'₹12,00,000', location:'Bangalore' },
        { id:2, title:'Frontend Developer', company:'BrightBridge Innovations', salary:'₹9,50,000', location:'Mumbai' },
        { id:3, title:'Backend Developer', company:'Nexa Digital', salary:'₹11,00,000', location:'Pune' },
        { id:4, title:'Data Analyst', company:'Infynity Systems', salary:'₹8,50,000', location:'Hyderabad' },
        { id:5, title:'DevOps Engineer', company:'Quantum Leap Tech', salary:'₹16,00,000', location:'Delhi' },
        { id:6, title:'UI/UX Designer', company:'SparkFlow IT', salary:'₹10,50,000', location:'Chennai' },
        { id:7, title:'Mobile Developer', company:'AppCraft India', salary:'₹13,00,000', location:'Bangalore' },
        { id:8, title:'Machine Learning Engineer', company:'AI Ventures', salary:'₹22,00,000', location:'Mumbai' },
      ];
      document.getElementById('totalCount').textContent = allJobs.length + '+';
      renderJobs();
    }
  }

  function getFilteredJobs() {
    const salaryVal = document.getElementById('salaryFilter').value;
    const sortVal = document.getElementById('sortFilter').value;
    let jobs = [...allJobs];

    if (searchQuery) {
      jobs = jobs.filter(j =>
        j.title.toLowerCase().includes(searchQuery) ||
        j.company.toLowerCase().includes(searchQuery) ||
        (j.location && j.location.toLowerCase().includes(searchQuery))
      );
    }

    if (activeFilter !== 'all') {
      jobs = jobs.filter(j => j.title.toLowerCase().includes(activeFilter.toLowerCase()));
    }

    if (salaryVal !== 'all') {
      jobs = jobs.filter(j => {
        const s = parseSalary(j.salary);
        if (salaryVal === '10') return s < 10;
        if (salaryVal === '15') return s >= 10 && s <= 15;
        if (salaryVal === '20') return s > 15 && s <= 20;
        if (salaryVal === '21') return s > 20;
      });
    }

    if (sortVal === 'salary-high') jobs.sort((a, b) => parseSalary(b.salary) - parseSalary(a.salary));
    if (sortVal === 'salary-low') jobs.sort((a, b) => parseSalary(a.salary) - parseSalary(b.salary));
    if (sortVal === 'az') jobs.sort((a, b) => a.title.localeCompare(b.title));

    return jobs;
  }

  function renderJobs() {
    const grid = document.getElementById('jobsGrid');
    const jobs = getFilteredJobs();
    const totalPages = Math.ceil(jobs.length / jobsPerPage);

    if (currentPage > totalPages) currentPage = 1;

    const paginatedJobs = jobs.slice((currentPage - 1) * jobsPerPage, currentPage * jobsPerPage);

    document.getElementById('jobCountLabel').textContent = `${jobs.length} jobs found`;

    if (jobs.length === 0) {
      grid.innerHTML = `<div class="empty-state"><span class="empty-icon">🔍</span><p>No jobs found. Try a different search or filter.</p></div>`;
      updatePagination(0, 0);
      return;
    }

    grid.innerHTML = paginatedJobs.map((job, i) => `
      <div class="job-card">
        <div class="card-top">
          <div class="company-logo">${getInitials(job.company)}</div>
          ${i < 5 ? '<span class="job-new">New</span>' : ''}
        </div>
        <div class="job-title">${getEmoji(job.title)} ${job.title}</div>
        <div class="job-company">${job.company} · ${job.location || 'India'}</div>
        <div class="job-tags">
          <span class="tag">Full-time</span>
          <span class="tag">On-site</span>
          <span class="tag">India</span>
        </div>
        <div class="card-footer">
          <span class="salary">${job.salary}<small style="color:var(--muted);font-weight:400">/yr</small></span>
          <a href="jobs.php?id=${job.id}" class="apply-btn">Apply Now →</a>
        </div>
      </div>
    `).join('');

    updatePagination(currentPage, totalPages);
  }

  function updatePagination(current, totalPages) {
    document.getElementById('pageInfo').textContent = `Page ${totalPages === 0 ? 0 : current} of ${totalPages}`;
    document.getElementById('prevBtn').disabled = current <= 1;
    document.getElementById('nextBtn').disabled = current >= totalPages || totalPages === 0;
  }

  function prevPage() {
    if (currentPage > 1) {
      currentPage--;
      renderJobs();
      document.querySelector('.jobs-section').scrollIntoView({ behavior: 'smooth' });
    }
  }

  function nextPage() {
    const jobs = getFilteredJobs();
    const totalPages = Math.ceil(jobs.length / jobsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      renderJobs();
      document.querySelector('.jobs-section').scrollIntoView({ behavior: 'smooth' });
    }
  }

  function setFilter(filter, btn) {
    activeFilter = filter;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    currentPage = 1;
    renderJobs();
  }

  function filterByCategory(cat) {
    activeFilter = cat;
    searchQuery = '';
    document.getElementById('navSearchInput').value = cat;
    document.getElementById('searchDropdown').classList.remove('open');
    currentPage = 1;
    renderJobs();
  }

  function doSearch() {
    currentPage = 1;
    const q = document.getElementById('heroSearchInput').value.trim().toLowerCase();
    searchQuery = q;
    activeFilter = 'all';
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('.filter-btn').classList.add('active');
    renderJobs();
    document.querySelector('.jobs-section').scrollIntoView({ behavior: 'smooth' });
  }

  // Hero search on Enter
  document.getElementById('heroSearchInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') doSearch();
  });

  // Desktop nav search
  document.getElementById('navSearchInput').addEventListener('input', e => {
    searchQuery = e.target.value.trim().toLowerCase();
    currentPage = 1;
    renderJobs();
  });
  document.getElementById('navSearchInput').addEventListener('keydown', e => {
    if (e.key === 'Enter') document.getElementById('searchDropdown').classList.remove('open');
  });

  
  document.getElementById('mobileSearchInput').addEventListener('input', e => {
    searchQuery = e.target.value.trim().toLowerCase();
    currentPage = 1;
    renderJobs();
    
    document.getElementById('heroSearchInput').value = e.target.value;
  });

  
  document.getElementById('dropdownToggle').addEventListener('click', () => {
    document.getElementById('searchDropdown').classList.toggle('open');
  });
  document.getElementById('navSearchInput').addEventListener('focus', () => {
    document.getElementById('searchDropdown').classList.add('open');
  });
  document.addEventListener('click', e => {
    if (!e.target.closest('.nav-search-wrap')) {
      document.getElementById('searchDropdown').classList.remove('open');
    }
  });


  const navToggle = document.getElementById('navToggle');
  const mobileMenu = document.getElementById('mobileMenu');

  navToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = mobileMenu.classList.toggle('open');
    navToggle.classList.toggle('open', isOpen);
    navToggle.setAttribute('aria-expanded', isOpen);
  });

 
  document.addEventListener('click', (e) => {
    if (!e.target.closest('header')) {
      mobileMenu.classList.remove('open');
      navToggle.classList.remove('open');
      navToggle.setAttribute('aria-expanded', 'false');
    }
  });

  
  window.addEventListener('resize', () => {
    if (window.innerWidth > 900) {
      mobileMenu.classList.remove('open');
      navToggle.classList.remove('open');
    }
  });


  const params = new URLSearchParams(window.location.search);
  if (params.get('success') === 'job_posted') {
    alert("✅ Job posted successfully!");
  }

  fetchJobs();
</script>
</body>
</html>