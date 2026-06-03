<?php
session_start();
require_once 'db.php';


// Fetch open jobs only, fallback for older schema
try {
    $stmt = $pdo->query("SELECT * FROM jobs WHERE status = 'open' ORDER BY id DESC");
    $jobs = $stmt->fetchAll();
} catch (PDOException $e) {
    $stmt = $pdo->query("SELECT * FROM jobs ORDER BY id DESC");
    $jobs = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jobs — JobSpark</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0b0f1a; --surface: #131929; --card: #1a2235; --card-hover: #1f2a42;
      --accent: #f4a623; --accent2: #e05c2a; --text: #e8eaf0; --muted: #8a93a8;
      --border: #2a3450; --green: #2dd4a0; --radius: 14px;
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 80% 50% at 10% 0%, rgba(244,166,35,0.07) 0%, transparent 60%), radial-gradient(ellipse 60% 40% at 90% 100%, rgba(224,92,42,0.06) 0%, transparent 60%); pointer-events: none; z-index: 0; }
    
    /* HEADER & NAV */
    header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
    nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; white-space: nowrap; }
    .nav-logo span { color: var(--text); }
    
    .nav-search { flex: 1; max-width: 420px; position: relative; }
    .nav-search input { width: 100%; padding: 0.6rem 1.1rem; background: var(--surface); border: 1.5px solid var(--border); border-radius: 40px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 0.88rem; outline: none; transition: border-color 0.2s; }
    .nav-search input:focus { border-color: var(--accent); }
    
    .nav-links { display: flex; align-items: center; gap: 0.3rem; white-space: nowrap; }
    .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-nav { background: var(--accent); color: #0b0f1a; font-weight: 600; padding: 0.45rem 1.1rem; }

    /* HAMBURGER TOGGLE */
    .nav-toggle { display: none; flex-direction: column; justify-content: space-between; width: 26px; height: 18px; background: transparent; border: none; cursor: pointer; z-index: 1001; }
    .nav-toggle span { width: 100%; height: 2px; background: var(--text); border-radius: 4px; transition: all 0.3s ease; }

    /* LAYOUT & CARDS */
    .page-hero { position: relative; z-index: 1; text-align: center; padding: 3.5rem 2rem 2.5rem; }
    .page-hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; margin-bottom: 0.8rem; }
    .page-hero h1 em { font-style: italic; color: var(--accent); }
    
    .jobs-layout { position: relative; z-index: 1; max-width: 1300px; margin: 0 auto; padding: 0 2rem 5rem; display: grid; grid-template-columns: 260px 1fr; gap: 2rem; }
    
    /* SIDEBAR MODIFIED: Removed position: sticky so it scrolls up with the page */
    .sidebar { align-self: start; } 
    
    .sidebar-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1.2rem; }
    .sidebar-title { font-size: 0.78rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1rem; }
    .filter-check { display: flex; align-items: center; gap: 0.6rem; font-size: 0.88rem; color: var(--muted); cursor: pointer; margin-bottom: 0.5rem; }
    
    /* .job-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; display: grid; grid-template-columns: auto 1fr auto; gap: 1.2rem; align-items: center; } */
    .job-card { 
    background: var(--card); 
    border: 1px solid var(--border); 
    border-radius: var(--radius); 
    padding: 1.5rem; 
    margin-bottom: 1rem; 
    cursor: pointer; 
    transition: transform 0.2s, box-shadow 0.2s; 
    display: grid; 
    grid-template-columns: 60px 1fr 160px; /* Fixed widths for logo and apply button */
    gap: 1.5rem; 
    align-items: center; 
}

/* Line 81: Ensuring text doesn't push the button */
.job-info {
    display: flex;
    flex-direction: column;
    min-width: 0; 
}
    .job-card:hover { transform: translateX(4px); box-shadow: 0 12px 40px rgba(0,0,0,0.3); border-color: var(--accent); }
    .company-logo { width: 52px; height: 52px; border-radius: 12px; background: var(--surface); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--accent); border: 1px solid var(--border); }
    .salary { font-size: 1rem; font-weight: 700; color: var(--accent); }
    .tag { background: var(--surface); border: 1px solid var(--border); color: var(--muted); font-size: 0.74rem; padding: 0.2rem 0.6rem; border-radius: 6px; margin-right: 4px; }
    
    /* FOOTER */
    .footer { background: #0b0f1a; color: #8a93a8; padding: 50px 20px 20px; border-top: 1px solid #2a3450; }
    .footer-container { max-width: 1200px; margin: auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 30px; }
    .footer-bottom { text-align: center; margin-top: 30px; border-top: 1px solid #2a3450; padding-top: 15px; font-size: 14px; }

    /* MODAL */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 500; align-items: center; justify-content: center; padding: 1rem; backdrop-filter: blur(4px); }
    .modal-overlay.open { display: flex; }
    .modal { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 2rem; max-width: 500px; width: 100%; position: relative; }

    /* RESPONSIVE HAMBURGER LOGIC */
    @media (max-width: 900px) {
      .nav-toggle { display: flex; }
      .nav-links { 
        position: fixed; top: 68px; left: -100%; width: 100%; height: calc(100vh - 68px); 
        background: var(--bg); flex-direction: column; padding: 2rem; transition: 0.4s ease; z-index: 1000; 
      }
      .nav-links.open { left: 0; }
      .nav-search { display: none; }
      .jobs-layout { grid-template-columns: 1fr; }
      .job-card { grid-template-columns: 1fr; }
.job-right { 
    text-align: right; 
    display: flex; 
    flex-direction: column; 
    align-items: flex-end; 
    justify-content: center;
    padding-left: 1rem;
    border-left: 1px solid var(--border); 
}
      /* X animation */
      .nav-toggle.open span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
      .nav-toggle.open span:nth-child(2) { opacity: 0; }
      .nav-toggle.open span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }
    }
  </style>
</head>
<body>

<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    
    <button class="nav-toggle" id="mobileToggle">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <div class="nav-search">
      <input type="text" id="searchInput" placeholder="Search jobs..." oninput="renderJobs()">
    </div>

    <div class="nav-links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="post-job1.php">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="login1.php">Login</a>
      <a href="register1.php" class="btn-nav">Register</a>
    </div>
  </nav>
</header>

<div class="page-hero">
  <h1>Explore <em>All Jobs</em></h1>
  <p>Browse every open position — filter by role, salary, and more.</p>
</div>

<div class="jobs-layout">
  <aside class="sidebar">
    <div class="sidebar-card">
      <p class="sidebar-title">Job Type</p>
      <div class="filter-group">
        <label class="filter-check"><input type="checkbox" checked onchange="renderJobs()"> Full-time</label>
        <label class="filter-check"><input type="checkbox" onchange="renderJobs()"> Part-time</label>
        <label class="filter-check"><input type="checkbox" onchange="renderJobs()"> Remote</label>
      </div>
    </div>
    <div class="sidebar-card">
      <p class="sidebar-title">Salary Range</p>
      <input type="range" class="salary-range" id="salaryRange" min="6" max="25" value="25" oninput="updateSalaryLabel(); renderJobs()" style="width:100%">
      <div style="display:flex; justify-content:space-between; font-size:0.8rem; color:var(--muted); margin-top:5px;">
        <span>₹6L</span><span id="salaryLabel">Up to ₹25L</span>
      </div>
    </div>
    <button class="btn-nav" onclick="clearFilters()" style="width:100%; padding:0.8rem; border:none; border-radius:8px; cursor:pointer; background:var(--surface); color:var(--text);">✕ Clear All</button>
  </aside>

  <main class="jobs-main">
    <div style="display:flex; justify-content:space-between; margin-bottom:1.5rem; align-items:center;">
      <span id="countLabel" style="color:var(--muted); font-size:0.9rem;">Loading...</span>
      <select id="sortSel" onchange="renderJobs()" style="background:var(--surface); color:white; border:1px solid var(--border); padding:5px 10px; border-radius:6px;">
        <option value="default">Default</option>
        <option value="salary-high">Salary: High → Low</option>
        <option value="az">A → Z</option>
      </select>
    </div>
    <div id="jobsList"></div>
    <div id="pagination" style="text-align:center; margin-top:2rem;">
      <button onclick="changePage(-1)" id="prevPage" style="padding:5px 15px; background:var(--surface); color:white; border:none; cursor:pointer;">←</button>
      <span id="pageInfo" style="margin:0 15px;">Page 1</span>
      <button onclick="changePage(1)" id="nextPage" style="padding:5px 15px; background:var(--surface); color:white; border:none; cursor:pointer;">→</button>
    </div>
  </main>
</div>

<div class="modal-overlay" id="modal" onclick="if(event.target===this)closeModal()">
  <div class="modal">
    <h2 id="mTitle"></h2>
    <p id="mCompany" style="color:var(--muted); margin-bottom:1rem;"></p>
    <p id="mSalary" style="color:var(--accent); font-weight:700; font-size:1.2rem;"></p>
    <div style="margin:1rem 0;"><h4 style="font-size:0.8rem; color:var(--muted);">LOCATION</h4><p id="mLocation"></p></div>
    <div style="margin:1rem 0;"><h4 style="font-size:0.8rem; color:var(--muted);">DESCRIPTION</h4><p id="mDesc"></p></div>
    <a href="login1.php" class="btn-nav" style="display:block; text-align:center; text-decoration:none; padding:10px; margin-top:1.5rem;">Apply Now</a>
  </div>
</div>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h2 style="color:var(--accent); margin-bottom:10px;">Job<span>Spark</span></h2>
      <p>India’s modern job platform to connect talent with top companies.</p>
    </div>
  </div>
  <div class="footer-bottom"><p>© 2026 JobSpark. All rights reserved.</p></div>
</footer>

<script>
  const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
  let allJobs = [];
  let currentPage = 1;
  const jobsPerPage = 10;
  const EMOJIS = { 'Software':'💻','Frontend':'🎨','Backend':'⚙️','Data':'📊','Cloud':'☁️','Mobile':'📱' };

  function getEmoji(t) { for(const [k,v] of Object.entries(EMOJIS)) if(t.includes(k)) return v; return '💼'; }
  function getInitials(c) { return c ? c.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase() : 'JS'; }
  function updateSalaryLabel() { document.getElementById('salaryLabel').textContent = `Up to ₹${document.getElementById('salaryRange').value}L`; }

  function clearFilters() {
    document.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false);
    document.getElementById('salaryRange').value = 25;
    document.getElementById('searchInput').value = '';
    updateSalaryLabel();
    renderJobs();
  }

  function renderJobs() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const sort = document.getElementById('sortSel').value;
    let filtered = allJobs.filter(j => 
        (j.title && j.title.toLowerCase().includes(search)) || 
        (j.company && j.company.toLowerCase().includes(search))
    );

    if (sort === 'salary-high') filtered.sort((a,b) => parseInt(b.salary) - parseInt(a.salary));
    if (sort === 'az') filtered.sort((a,b) => (a.title || "").localeCompare(b.title || ""));

    const totalPages = Math.ceil(filtered.length / jobsPerPage);
    const start = (currentPage - 1) * jobsPerPage;
    const paginated = filtered.slice(start, start + jobsPerPage);

    document.getElementById('countLabel').textContent = `${filtered.length} jobs found`;
    document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages || 1}`;
    
    const list = document.getElementById('jobsList');
    if(filtered.length === 0) {
        list.innerHTML = `<p style="text-align:center; color:var(--muted); padding:2rem;">No jobs found match your search.</p>`;
        return;
    }

    list.innerHTML = paginated.map(j => `
      <div class="job-card" onclick="openModal(${j.id})">
        <div class="company-logo">${getInitials(j.company)}</div>
        <div class="job-info">
          <div class="job-title">${getEmoji(j.title || "")} ${j.title || "Untitled"}</div>
          <div class="job-company">${j.company || "Company"} · ${j.location || "India"}</div>
          <div class="job-tags"><span class="tag">${j.job_type || "Full-time"}</span></div>
        </div>
        <div class="job-right">
          <div class="salary">${j.salary || "N/A"}</div>
<a class="tag" 
   href="${isLoggedIn ? `apply_job.php?job_id=${j.id}` : 'login1.php'}" 
   onclick="event.stopPropagation(); handleApplyClick(event, ${j.id});" 
   style="text-decoration:none; color:var(--accent); border-color:var(--accent); display:inline-block; margin-top:10px;">
   Apply →
</a>    </div>
      </div>
    `).join('');
  }

  function openModal(id) {
    const j = allJobs.find(x => x.id == id);
    if(!j) return;
    document.getElementById('mTitle').textContent = j.title;
    document.getElementById('mCompany').textContent = j.company;
    document.getElementById('mSalary').textContent = j.salary;
    document.getElementById('mLocation').textContent = j.location;
    document.getElementById('mDesc').textContent = j.description || 'No description available.';
    document.getElementById('modal').classList.add('open');
  }

  function closeModal() { document.getElementById('modal').classList.remove('open'); }

  async function fetchJobs() {
    try {
      const res = await fetch('get_jobs.php');
      allJobs = await res.json();
      renderJobs();
    } catch (e) { console.error("Error fetching jobs", e); }
  }

  const mobileToggle = document.getElementById('mobileToggle');
  const navLinks = document.getElementById('navLinks');

  mobileToggle.addEventListener('click', () => {
    mobileToggle.classList.toggle('open');
    navLinks.classList.toggle('open');
    document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : 'auto';
  });

  function changePage(dir) { 
    currentPage += dir; 
    if (currentPage < 1) currentPage = 1;
    renderJobs(); 
    window.scrollTo(0,0);
  }
  
  fetchJobs();
  function handleApplyClick(event, jobId) {
  if (!isLoggedIn) {
    alert("Please login to apply for jobs.");
    return;
  }

  alert("Application submitted successfully!");
}
</script>
</body>
</html>