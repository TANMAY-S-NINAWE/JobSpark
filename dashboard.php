<?php
require_once 'auth.php'; // if this already starts session, no need again

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔒 Check login (only once)
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];

//  Applications Sent
$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=?");
$stmt->execute([$user_id]);
$applicationsCount = $stmt->fetchColumn();

//  Jobs Available
$stmt = $pdo->query("SELECT COUNT(*) FROM jobs");
$jobsCount = $stmt->fetchColumn();

//  Saved Jobs
// $stmt = $pdo->prepare("SELECT COUNT(*) FROM saved_jobs WHERE user_id=?");
// $stmt->execute([$user_id]);
// $savedJobsCount = $stmt->fetchColumn();

// Profile Views
$stmt = $pdo->prepare("SELECT views FROM users WHERE id=?");
$stmt->execute([$user_id]);
$views = $stmt->fetchColumn() ?? 0;


$stmt = $pdo->prepare("SELECT education FROM users WHERE id=?");
$stmt->execute([$user_id]);
$education = $stmt->fetchColumn();
?>













<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — JobSpark</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0b0f1a; --surface: #131929; --card: #1a2235; --card-hover: #1f2a42;
      --accent: #f4a623; --accent2: #e05c2a; --text: #e8eaf0; --muted: #8a93a8;
      --border: #2a3450; --green: #2dd4a0; --blue: #5b8ef0; --radius: 14px;
    }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 70% 40% at 0% 50%, rgba(91,142,240,0.05) 0%, transparent 60%), radial-gradient(ellipse 60% 40% at 100% 0%, rgba(244,166,35,0.07) 0%, transparent 60%); pointer-events: none; z-index: 0; }
    header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
    nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; }
    .nav-logo span { color: var(--text); }
    .nav-links { display: flex; align-items: center; gap: 0.3rem; }
    .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
    .nav-toggle { display: none; border: none; background: transparent; cursor: pointer; width: 42px; height: 42px; align-items: center; justify-content: center; padding: 0; }
    .nav-toggle span, .nav-toggle span::before, .nav-toggle span::after { display: block; width: 22px; height: 2px; background: var(--text); border-radius: 999px; position: relative; transition: transform 0.25s ease, opacity 0.25s ease; }
    .nav-toggle span::before, .nav-toggle span::after { content: ''; position: absolute; left: 0; }
    .nav-toggle span::before { top: -7px; }
    .nav-toggle span::after { top: 7px; }
    .nav-toggle.open span { background: transparent; }
    .nav-toggle.open span::before { transform: translateY(7px) rotate(45deg); }
    .nav-toggle.open span::after { transform: translateY(-7px) rotate(-45deg); }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-logout { background: rgba(255,92,92,0.1); color: #ff5c5c; border: 1px solid rgba(255,92,92,0.3); border-radius: 8px; padding: 0.45rem 1rem; font-size: 0.88rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
    .nav-links .btn-logout:hover { background: rgba(255,92,92,0.2); }
    /* LAYOUT */
    .dash-layout { position: relative; z-index: 1; max-width: 1300px; margin: 0 auto; padding: 2.5rem 2rem 5rem; display: grid; grid-template-columns: 240px 1fr; gap: 2rem; }
    /* SIDEBAR */
    .dash-sidebar { position: sticky; top: 88px; align-self: start; }
    .user-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; text-align: center; margin-bottom: 1rem; animation: fadeUp 0.4s ease both; }
    .user-avatar { width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--accent2)); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 700; color: #fff; margin: 0 auto 0.9rem; border: 3px solid rgba(244,166,35,0.3); }
    .user-name { font-size: 1rem; font-weight: 600; margin-bottom: 0.2rem; }
    .user-role { font-size: 0.8rem; color: var(--muted); margin-bottom: 1rem; }
    .user-badge { display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(45,212,160,0.1); border: 1px solid rgba(45,212,160,0.3); color: var(--green); font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 20px; }
    .dash-nav { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; animation: fadeUp 0.4s 0.05s ease both; }
    .dash-nav-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem 1.2rem; font-size: 0.9rem; color: var(--muted); cursor: pointer; transition: all 0.2s; border-left: 3px solid transparent; text-decoration: none; }
    .dash-nav-item:hover { background: var(--card-hover); color: var(--text); }
    .dash-nav-item.active { background: var(--card-hover); color: var(--accent); border-left-color: var(--accent); font-weight: 600; }
    .dash-nav-item .nav-icon { font-size: 1.1rem; }
    /* MAIN */
    .dash-main { margin: 0%; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
    /* STATS */
    .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 2rem; }
    .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.4rem; animation: fadeUp 0.4s ease both; position: relative; overflow: hidden; }
    .stat-card::after { content: ''; position: absolute; top: 0; right: 0; width: 60px; height: 60px; border-radius: 50%; opacity: 0.06; transform: translate(20px, -20px); }
    .stat-card:nth-child(1)::after { background: var(--accent); }
    .stat-card:nth-child(2)::after { background: var(--green); }
    .stat-card:nth-child(3)::after { background: var(--blue); }
    .stat-card:nth-child(4)::after { background: var(--accent2); }
    .stat-icon { font-size: 1.5rem; margin-bottom: 0.8rem; }
    .stat-value { font-size: 1.9rem; font-weight: 700; margin-bottom: 0.2rem; }
    .stat-label { font-size: 0.8rem; color: var(--muted); }
    .stat-card:nth-child(1) .stat-value { color: var(--accent); }
    .stat-card:nth-child(2) .stat-value { color: var(--green); }
    .stat-card:nth-child(3) .stat-value { color: var(--blue); }
    .stat-card:nth-child(4) .stat-value { color: var(--accent2); }
    /* SECTION */
    .dash-section { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1.5rem; animation: fadeUp 0.4s ease both; }
    .dash-section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.3rem; }
    .dash-section-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; }
    .view-all { font-size: 0.82rem; color: var(--accent); text-decoration: none; font-weight: 600; }
    /* APPLICATION LIST */
    .app-item { display: flex; align-items: center; gap: 1rem; padding: 0.9rem 0; border-bottom: 1px solid var(--border); }
    .app-item:last-child { border-bottom: none; }
    .app-logo { width: 42px; height: 42px; border-radius: 10px; background: var(--surface); display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 700; color: var(--accent); border: 1px solid var(--border); flex-shrink: 0; }
    .app-info { flex: 1; }
    .app-title { font-size: 0.92rem; font-weight: 600; margin-bottom: 0.15rem; }
    .app-company { font-size: 0.8rem; color: var(--muted); }
    .app-status { font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.7rem; border-radius: 20px; }
    .status-pending { background: rgba(244,166,35,0.12); color: var(--accent); border: 1px solid rgba(244,166,35,0.3); }
    .status-review { background: rgba(91,142,240,0.12); color: var(--blue); border: 1px solid rgba(91,142,240,0.3); }
    .status-rejected { background: rgba(255,92,92,0.12); color: #ff5c5c; border: 1px solid rgba(255,92,92,0.3); }
    .status-accepted { background: rgba(45,212,160,0.12); color: var(--green); border: 1px solid rgba(45,212,160,0.3); }
    /* JOBS TABLE */
    .jobs-table { width: 100%; border-collapse: collapse; min-width: 680px; }
    .jobs-table th { font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; padding: 0.6rem 0.8rem; text-align: left; border-bottom: 1px solid var(--border); }
    .jobs-table td { font-size: 0.88rem; padding: 0.9rem 0.8rem; border-bottom: 1px solid var(--border); color: var(--muted); }
    .jobs-table td:first-child { color: var(--text); font-weight: 500; }
    .jobs-table tr:last-child td { border-bottom: none; }
    .jobs-table tr:hover td { background: var(--card-hover); }
    .salary-cell { color: var(--accent) !important; font-weight: 600 !important; }
    .table-wrapper { overflow-x: auto; width: 100%; }
    .table-wrapper::-webkit-scrollbar { height: 8px; }
    .table-wrapper::-webkit-scrollbar-thumb { background: rgba(138,147,168,0.24); border-radius: 999px; }
    /* QUICK LINKS */
    .quick-links { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .quick-link { background: var(--surface); border: 1.5px solid var(--border); border-radius: var(--radius); padding: 1.2rem; text-decoration: none; color: var(--text); transition: all 0.2s; display: flex; align-items: center; gap: 0.9rem; }
    .quick-link:hover { border-color: var(--accent); background: var(--card-hover); }
    .quick-link-icon { font-size: 1.5rem; }
    .quick-link-text strong { display: block; font-size: 0.92rem; margin-bottom: 0.15rem; }
    .quick-link-text span { font-size: 0.78rem; color: var(--muted); }
    .page-heading { max-width: 1300px; margin: 1.5rem auto 0; padding: 0 2rem; }
    .page-heading h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--text); margin-bottom: 0.35rem; line-height: 1.1; }
    .page-heading p { color: var(--muted); font-size: 0.95rem; max-width: 720px; }
    @media (max-width: 1000px) {
      .dash-layout { grid-template-columns: 1fr; }
      .dash-sidebar { position: static; width: 100%; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .table-wrapper { margin-bottom: 1rem; }
      .page-heading { padding: 0 1.5rem; }
      .dash-layout { padding: 2rem 1.5rem 4rem; }
    }
    @media (max-width: 760px) {
      .dash-layout { padding: 1.5rem 1rem 3.5rem; gap: 1.5rem; }
      .stats-grid { grid-template-columns: 1fr; }
      .quick-links { grid-template-columns: 1fr; }
      .dash-section { padding: 1.25rem; }
      .dash-section-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
      .jobs-table th, .jobs-table td { padding: 0.75rem 0.6rem; }
      .user-card { padding: 1.25rem; }
    }
    @media (max-width: 560px) {
      .nav-toggle { display: flex; }
      nav { padding: 1rem; flex-wrap: wrap; justify-content: center; gap: 0.75rem; height: auto; }
      .nav-links { display: none; width: 100%; flex-direction: column; gap: 0.5rem; background: rgba(11,15,26,0.95); padding: 1rem; border-radius: 0 0 18px 18px; margin-top: 0.75rem; }
      .nav-links.open { display: flex; }
      .nav-links a { width: 100%; text-align: center; margin-left: 0; }
      .dash-layout { padding: 1rem 0.75rem 3rem; gap: 1rem; }
      .dash-section { padding: 1rem;width: 44vh; }
      .stats-grid { gap: 0.75rem; }
      .view-all { white-space: nowrap; }
      .footer { padding: 30px 1rem 20px; }
    }
    .footer { background: #0b0f1a; color: #8a93a8; padding: 50px 20px 20px; border-top: 1px solid #2a3450; }
    .footer-container { max-width: 1200px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 30px; }
    @media (max-width: 720px) { .footer-container { grid-template-columns: 1fr; gap: 1.5rem; } }
    .footer-col h3 { color: #fff; margin-bottom: 15px; font-size: 16px; }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 8px; }
    .footer-col ul li a { text-decoration: none; color: #8a93a8; font-size: 14px; transition: 0.3s; }
    .footer-col ul li a:hover { color: #f4a623; }
    .logo { color: #f4a623; font-family: 'Playfair Display', serif; }
    .logo span { color: #fff; }
    .footer-bottom { text-align: center; margin-top: 30px; border-top: 1px solid #2a3450; padding-top: 15px; font-size: 14px; }
    .user-role { font-size: 0.8rem; color: var(--muted); margin-bottom: 0.6rem; }
  </style>
</head>
<body>
 <!-- <h2>
 Welcome <?php echo $_SESSION['email']; ?> 👋
</h2> -->
<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation"><span></span></button>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="jobs.php">Jobs</a>
      <a href="post-job1.php">Post Job</a>
      <a href="logout.php" class="dash-nav-item" style="color:#ff5c5c">
        🚪 Logout
      </a>
    </div>
  </nav>
</header>



<section class="page-heading">
  <h1>Welcome <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?> 👋</h1>
  <p>See your application activity, explore top jobs, and keep your profile ready for the next opportunity.</p>
</section>

<div class="dash-layout">
  <!-- SIDEBAR -->
  <aside class="dash-sidebar">
    <div class="user-card">
      <div class="user-avatar">
   <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
</div>
      <div class="user-name"><?php echo $_SESSION["username"]?></div>
      <div class="user-role">education :
  <?php echo $education ? $education : 'No education added'; ?>
</div>



      <div class="user-role">Active Candidate</div>
      <span class="user-badge">✅ Profile Complete</span>
    </div>
    <!-- <nav class="dash-nav">
      <a href="#" class="dash-nav-item active"><span class="nav-icon">📊</span> Overview</a>
      <a href="jobs.php" class="dash-nav-item"><span class="nav-icon">💼</span> Browse Jobs</a>
      <a href="#" class="dash-nav-item"><span class="nav-icon">📩</span> My Applications</a>
      <a href="post-job1.php" class="dash-nav-item"><span class="nav-icon">➕</span> Post a Job</a>
      <a href="#" class="dash-nav-item"><span class="nav-icon">👤</span> My Profile</a>
      <a href="#" class="dash-nav-item"><span class="nav-icon">🔔</span> Notifications</a>
      <a href="login1.php" class="dash-nav-item" style="color:#ff5c5c"><span class="nav-icon">🚪</span> Logout</a>
    </nav> -->
  </aside>

  <!-- MAIN -->
  <main class="dash-main">
    <!-- STATS -->
   <div class="stats-grid">

  <div class="stat-card" style="animation-delay:0s">
    <div class="stat-icon">📩</div>
    <div class="stat-value"><?= $applicationsCount ?></div>
    <div class="stat-label">Applications Sent</div>
  </div>

  <div class="stat-card" style="animation-delay:0.05s">
    <div class="stat-icon">🔍</div>
    <div class="stat-value"><?= $jobsCount ?></div>
    <div class="stat-label">Jobs Available</div>
  </div>
<!-- 
  <div class="stat-card" style="animation-delay:0.1s">
    <div class="stat-icon">👁️</div>
    <div class="stat-value"><?= $views ?></div>
    <div class="stat-label">Profile Views</div>
  </div> -->
<!-- 
  <div class="stat-card" style="animation-delay:0.15s">
    <div class="stat-icon">⭐</div>
    <div class="stat-value"><?= $savedJobsCount ?></div>
    <div class="stat-label">Saved Jobs</div>
  </div> -->

</div>

    <!-- RECENT APPLICATIONS -->
    <!-- <div class="dash-section" style="animation-delay:0.2s">
      <div class="dash-section-header">
        <h2 class="dash-section-title">Recent Applications</h2>
        <a href="jobs.php" class="view-all">View all →</a>
      </div>
      <div class="app-item">
        <div class="app-logo">TW</div>
        <div class="app-info"><div class="app-title">💻 Software Engineer</div><div class="app-company">TechWorks Solutions</div></div>
        <span class="app-status status-review">In Review</span>
      </div>
      <div class="app-item">
        <div class="app-logo">ND</div>
        <div class="app-info"><div class="app-title">⚙️ Backend Developer</div><div class="app-company">Nexa Digital</div></div>
        <span class="app-status status-pending">Pending</span>
      </div>
      <div class="app-item">
        <div class="app-logo">QL</div>
        <div class="app-info"><div class="app-title">☁️ DevOps Engineer</div><div class="app-company">Quantum Leap Tech</div></div>
        <span class="app-status status-accepted">Accepted</span>
      </div>
      <div class="app-item">
        <div class="app-logo">IS</div>
        <div class="app-info"><div class="app-title">📊 Data Analyst</div><div class="app-company">Infynity Systems</div></div>
        <span class="app-status status-rejected">Rejected</span>
      </div>
    </div> -->

    <!-- RECOMMENDED JOBS -->
    <div class="dash-section" style="animation-delay:0.25s">
      <div class="dash-section-header">
        <h2 class="dash-section-title">Recommended Jobs</h2>
        <a href="jobs.php" class="view-all">View all →</a>
      </div>
      <div class="table-wrapper">
        <table class="jobs-table">
          <thead>
            <tr><th>Position</th><th>Company</th><th>Location</th><th>Salary</th><th>Action</th></tr>
          </thead>
          <tbody id="recommendedJobs">
            <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--muted)">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="dash-section" style="animation-delay:0.3s">
      <div class="dash-section-header">
        <h2 class="dash-section-title">Quick Actions</h2>
      </div>
      <div class="quick-links">
        <a href="jobs.php" class="quick-link"><span class="quick-link-icon">🔍</span><div class="quick-link-text"><strong>Browse All Jobs</strong><span>Explore 50+ openings</span></div></a>
        <a href="post-job1.php" class="quick-link"><span class="quick-link-icon">📢</span><div class="quick-link-text"><strong>Post a Job</strong><span>Hire top talent</span></div></a>
        <a href="edit-profile.php" class="quick-link"><span class="quick-link-icon">👤</span><div class="quick-link-text"><strong class="">Edit Profile</strong><span>Update your details</span></div></a>
        <a href="my-applications.php" class="quick-link"><span class="quick-link-icon">📩</span><div class="quick-link-text"><strong>My Applications</strong><span>Track your progress</span></div></a>
      </div>
    </div>
  </main>
</div>
<footer class="footer">
  <div class="footer-container">

    <!-- LOGO + ABOUT -->
    <div class="footer-col">
      <h2 class="logo">Job<span>Spark</span></h2>
      <p>India’s modern job platform to connect talent with top companies. Find jobs, hire faster, grow careers.</p>
    </div>

    <!-- JOB CATEGORIES -->
    <div class="footer-col">
      <h3>Popular Jobs</h3>
      <ul>
        <li><a href="jobs.php">Software Jobs</a></li>
        <li><a href="jobs.php">Data Analyst</a></li>
        <li><a href="jobs.php">Work from Home</a></li>
        <li><a href="jobs.php">Part Time Jobs</a></li>
        <li><a href="jobs.php">Fresher Jobs</a></li>
      </ul>
    </div>

    <!-- CITIES -->
    <div class="footer-col">
      <h3>Jobs by City</h3>
      <ul>
        <li><a href="jobs.php">Jobs in Mumbai</a></li>
        <li><a href="jobs.php">Jobs in Delhi</a></li>
        <li><a href="jobs.php">Jobs in Bangalore</a></li>
        <li><a href="jobs.php">Jobs in Hyderabad</a></li>
        <li><a href="jobs.php">Jobs in Pune</a></li>
      </ul>
    </div>

    <!-- COMPANY -->
    <div class="footer-col">
      <h3>Company</h3>
      <ul>
        <li><a href="about_us1.php">About Us</a></li>
        <li><a href="Careers1.php">Careers</a></li>
        <li><a href="contact1.php">Contact</a></li>
        <li><a href="post-job1.php">Post a Job</a></li>
      </ul>
    </div>

    <!-- LEGAL -->
    <div class="footer-col">
      <h3>Legal</h3>
      <ul>
        <li><a href="privacy_policy1.php">Privacy Policy</a></li>
        <li><a href="Terms&Conditions1.php">Terms & Conditions</a></li>
      </ul>
    </div>

  </div>

  <!-- BOTTOM -->
  <div class="footer-bottom">
    <p>© 2026 JobSpark. All rights reserved.</p>
  </div>
</footer>




<script>
 <!-- your dashboard HTML -->


const EMOJIS = {'Software':'💻','Frontend':'🎨','Backend':'⚙️','Full Stack':'🚀','Data':'📊','DevOps':'☁️','Product':'📋','UI':'✏️','Mobile':'📱','Cloud':'☁️','Manager':'📋','Engineer':'⚙️'};

function getEmoji(t) { 
  for(const [k,v] of Object.entries(EMOJIS)) 
    if(t.includes(k)) return v; 
  return '💼'; 
}

function getInitials(c) { 
  return c.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase(); 
}

async function loadDashboard() {
  try {
    const res = await fetch('get_jobs.php');

    const jobs = await res.json(); // ✅ THIS LINE WAS MISSING

    const tbody = document.getElementById('recommendedJobs');

    if (!jobs || jobs.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="5" style="text-align:center;padding:2rem;">
            No jobs found
          </td>
        </tr>
      `;
      return;
    }

    const top5 = jobs.slice(0, 5);

    tbody.innerHTML = top5.map(j => `
      <tr>
        <td>${getEmoji(j.title)} ${j.title}</td>
        <td>${j.company}</td>
        <td>${j.location || 'India'}</td>
        <td class="salary-cell">${j.salary}</td>
        <td>
          <a href="jobs.php" style="color:var(--accent);font-size:0.82rem;font-weight:600;text-decoration:none;">
            Apply →
          </a>
        </td>
      </tr>
    `).join('');

  } catch (err) {
    console.error("Error loading jobs:", err);

    document.getElementById('recommendedJobs').innerHTML = `
      <tr>
        <td colspan="5" style="text-align:center;color:red;">
          Failed to load jobs
        </td>
      </tr>
    `;
  }
}

document.addEventListener("DOMContentLoaded", () => { loadDashboard(); initMobileNav(); });

function initMobileNav() {
  const toggle = document.querySelector('.nav-toggle');
  const links = document.querySelector('.nav-links');
  if (!toggle || !links) return;
  toggle.addEventListener('click', () => {
    toggle.classList.toggle('open');
    links.classList.toggle('open');
  });
}
window.addEventListener("beforeunload", function () {
    navigator.sendBeacon("logout.php");
});
</script>

</body>
</html>



