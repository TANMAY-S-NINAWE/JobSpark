<?php
require_once '../backend/db.php';

// Fetch all jobs
$stmt = $pdo->query("SELECT * FROM jobs ORDER BY id DESC");
$jobs = $stmt->fetchAll();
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
    header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
    nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; white-space: nowrap; }
    .nav-logo span { color: var(--text); }
    .nav-search { flex: 1; max-width: 420px; position: relative; }
    .nav-search input { width: 100%; padding: 0.6rem 1.1rem; background: var(--surface); border: 1.5px solid var(--border); border-radius: 40px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 0.88rem; outline: none; transition: border-color 0.2s; }
    .nav-search input:focus { border-color: var(--accent); }
    .nav-search input::placeholder { color: var(--muted); }
    .nav-links { display: flex; align-items: center; gap: 0.3rem; white-space: nowrap; }
    .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-nav { background: var(--accent); color: #0b0f1a; font-weight: 600; padding: 0.45rem 1.1rem; }
    /* PAGE HERO */
    .page-hero { position: relative; z-index: 1; text-align: center; padding: 3.5rem 2rem 2.5rem; }
    .page-hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; margin-bottom: 0.8rem; }
    .page-hero h1 em { font-style: italic; color: var(--accent); }
    .page-hero p { color: var(--muted); font-size: 1rem; }
    /* LAYOUT */
    .jobs-layout { position: relative; z-index: 1; max-width: 1300px; margin: 0 auto; padding: 0 2rem 5rem; display: grid; grid-template-columns: 260px 1fr; gap: 2rem; }
    /* SIDEBAR */
    .sidebar { position: sticky; top: 88px; align-self: start; }
    .sidebar-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1.2rem; }
    .sidebar-title { font-size: 0.78rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1rem; }
    .filter-group { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 0.5rem; }
    .filter-check { display: flex; align-items: center; gap: 0.6rem; font-size: 0.88rem; color: var(--muted); cursor: pointer; transition: color 0.2s; }
    .filter-check:hover { color: var(--text); }
    .filter-check input[type=checkbox] { accent-color: var(--accent); width: 15px; height: 15px; }
    .salary-range { width: 100%; accent-color: var(--accent); margin: 0.6rem 0; }
    .salary-labels { display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--muted); }
    .btn-clear { width: 100%; padding: 0.65rem; background: transparent; border: 1.5px solid var(--border); color: var(--muted); border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 0.85rem; cursor: pointer; transition: all 0.2s; margin-top: 0.5rem; }
    .btn-clear:hover { border-color: var(--accent); color: var(--accent); }
    /* MAIN */
    .jobs-main {margin: 0%;}
    .jobs-toolbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.8rem; }
    .job-count-label { font-size: 0.88rem; color: var(--muted); }
    .sort-select { background: var(--surface); border: 1.5px solid var(--border); color: var(--text); border-radius: 8px; padding: 0.45rem 0.9rem; font-family: 'DM Sans', sans-serif; font-size: 0.85rem; outline: none; cursor: pointer; }
    .sort-select:focus { border-color: var(--accent); }
    /* JOB CARDS */
    .job-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 1rem; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s; position: relative; overflow: hidden; display: grid; grid-template-columns: auto 1fr auto; gap: 1.2rem; align-items: center; animation: fadeUp 0.4s ease both; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
    .job-card::before { content: ''; position: absolute; top: 0; left: 0; width: 3px; height: 100%; background: linear-gradient(180deg, var(--accent), var(--accent2)); opacity: 0; transition: opacity 0.2s; }
    .job-card:hover { transform: translateX(4px); box-shadow: 0 12px 40px rgba(0,0,0,0.3); border-color: rgba(244,166,35,0.3); background: var(--card-hover); }
    .job-card:hover::before { opacity: 1; }
    .company-logo { width: 52px; height: 52px; border-radius: 12px; background: linear-gradient(135deg, var(--surface), var(--border)); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 700; color: var(--accent); border: 1px solid var(--border); flex-shrink: 0; }
    .job-info .job-title { font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem; }
    .job-info .job-company { font-size: 0.85rem; color: var(--muted); margin-bottom: 0.6rem; }
    .job-tags { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .tag { background: var(--surface); border: 1px solid var(--border); color: var(--muted); font-size: 0.74rem; padding: 0.2rem 0.6rem; border-radius: 6px; font-weight: 500; }
    .job-right { text-align: right; flex-shrink: 0; }
    .salary { font-size: 1rem; font-weight: 700; color: var(--accent); margin-bottom: 0.6rem; }
    .apply-btn { display: inline-block; background: transparent; border: 1.5px solid var(--accent); color: var(--accent); border-radius: 8px; padding: 0.45rem 1.1rem; font-family: 'DM Sans', sans-serif; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .apply-btn:hover { background: var(--accent); color: #0b0f1a; }
    .job-new { display: inline-block; background: rgba(45,212,160,0.12); color: var(--green); font-size: 0.7rem; font-weight: 600; padding: 0.18rem 0.55rem; border-radius: 20px; border: 1px solid rgba(45,212,160,0.3); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
    .loading { text-align: center; padding: 4rem 2rem; color: var(--muted); }
    .loading-spinner { width: 40px; height: 40px; border: 3px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 1rem; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .empty { text-align: center; padding: 4rem 2rem; color: var(--muted); }
    .empty span { font-size: 3rem; display: block; margin-bottom: 1rem; }
    /* MODAL */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 500; align-items: center; justify-content: center; padding: 2rem; backdrop-filter: blur(4px); }
    .modal-overlay.open { display: flex; }
    .modal { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 2.5rem; max-width: 560px; width: 100%; position: relative; animation: fadeUp 0.3s ease both; max-height: 80vh; overflow-y: auto; }
    .modal-close { position: absolute; top: 1.2rem; right: 1.5rem; background: none; border: none; color: var(--muted); font-size: 1.5rem; cursor: pointer; transition: color 0.2s; }
    .modal-close:hover { color: var(--text); }
    .modal h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 0.3rem; }
    .modal-company { color: var(--muted); font-size: 0.9rem; margin-bottom: 1.5rem; }
    .modal-section { margin-bottom: 1.2rem; }
    .modal-section h4 { font-size: 0.8rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.5rem; }
    .modal-section p { font-size: 0.92rem; line-height: 1.7; color: var(--muted); }
    .modal-salary { font-size: 1.3rem; font-weight: 700; color: var(--accent); margin-bottom: 1.5rem; }
    .modal .apply-btn { width: 100%; text-align: center; padding: 0.85rem; font-size: 0.95rem; display: block; background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #fff; border: none; border-radius: 10px; }
    @media (max-width: 900px) { .jobs-layout { grid-template-columns: 1fr; } .sidebar { position: static; } .job-card { grid-template-columns: auto 1fr; } .job-right { grid-column: 2; text-align: left; } }
  .footer {
  background: #0b0f1a;
  color: #8a93a8;
  padding: 50px 20px 20px;
  border-top: 1px solid #2a3450;
}

.footer-container {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 30px;
}

.footer-col h3 {
  color: #fff;
  margin-bottom: 15px;
  font-size: 16px;
}

.footer-col ul {
  list-style: none;
}

.footer-col ul li {
  margin-bottom: 8px;
}

.footer-col ul li a {
  text-decoration: none;
  color: #8a93a8;
  font-size: 14px;
  transition: 0.3s;
}

.footer-col ul li a:hover {
  color: #f4a623;
}

.logo {
  color: #f4a623;
  font-family: 'Playfair Display', serif;
}

.logo span {
  color: #fff;
}

.footer-bottom {
  text-align: center;
  margin-top: 30px;
  border-top: 1px solid #2a3450;
  padding-top: 15px;
  font-size: 14px;
}
  
  </style>
</head>
<body>
<header>
  <nav>
    <a href="index.html" class="nav-logo">Job<span>Spark</span></a>
    <div class="nav-search">
      <input type="text" id="searchInput" placeholder="Search jobs..." oninput="renderJobs()">
    </div>
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="post-job.html">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="login.html">Login</a>
      <a href="register.html" class="btn-nav">Register</a>
    </div>
  </nav>
</header>

<div class="page-hero">
  <h1>Explore <em>All Jobs</em></h1>
  <p>Browse every open position — filter by role, salary, and more.</p>
</div>

<div class="jobs-layout">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-card">
      <p class="sidebar-title">Job Type</p>
      <div class="filter-group">
        <label class="filter-check"><input type="checkbox" checked onchange="renderJobs()"> Full-time</label>
        <label class="filter-check"><input type="checkbox" onchange="renderJobs()"> Part-time</label>
        <label class="filter-check"><input type="checkbox" onchange="renderJobs()"> Remote</label>
        <label class="filter-check"><input type="checkbox" onchange="renderJobs()"> Contract</label>
      </div>
    </div>
    <div class="sidebar-card">
      <p class="sidebar-title">Salary Range</p>
      <input type="range" class="salary-range" id="salaryRange" min="6" max="25" value="25" oninput="updateSalaryLabel(); renderJobs()">
      <div class="salary-labels"><span>₹6L</span><span id="salaryLabel">Up to ₹25L</span></div>
    </div>
    <div class="sidebar-card">
      <p class="sidebar-title">Category</p>
      <div class="filter-group">
        <label class="filter-check"><input type="checkbox" data-cat="Software" onchange="renderJobs()"> 💻 Software</label>
        <label class="filter-check"><input type="checkbox" data-cat="Data" onchange="renderJobs()"> 📊 Data</label>
        <label class="filter-check"><input type="checkbox" data-cat="Design" onchange="renderJobs()"> 🎨 Design</label>
        <label class="filter-check"><input type="checkbox" data-cat="Cloud" onchange="renderJobs()"> ☁️ Cloud</label>
        <label class="filter-check"><input type="checkbox" data-cat="Mobile" onchange="renderJobs()"> 📱 Mobile</label>
        <label class="filter-check"><input type="checkbox" data-cat="Manager" onchange="renderJobs()"> 📋 Management</label>
      </div>
    </div>
    <button class="btn-clear" onclick="clearFilters()">✕ Clear All Filters</button>
  </aside>

  <!-- MAIN -->
  <main class="jobs-main">
    <div class="jobs-toolbar">
      <span class="job-count-label" id="countLabel">Loading...</span>
      <select class="sort-select" id="sortSel" onchange="renderJobs()">
        <option value="default">Sort: Default</option>
        <option value="salary-high">Salary: High → Low</option>
        <option value="salary-low">Salary: Low → High</option>
        <option value="az">A → Z</option>
      </select>
    </div>
    <div id="jobsList">
      <div class="loading"><div class="loading-spinner"></div><p>Fetching jobs...</p></div>
    </div>


    <div id="pagination" style="text-align:center; margin-top: 2rem;">
  <button id="prevPage" onclick="changePage(-1)">← </button>
  <span id="pageInfo">Page 1</span>
  <button id="nextPage" onclick="changePage(1)"> →</button>
   </div>
  </main>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="modal" onclick="if(event.target===this)closeModal()">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <h2 id="mTitle"></h2>
    <p class="modal-company" id="mCompany"></p>
    <p class="modal-salary" id="mSalary"></p>
    <div class="modal-section"><h4>Location</h4><p id="mLocation"></p></div>
    <div class="modal-section"><h4>Description</h4><p id="mDesc">This is a full-time on-site role based in India. You will work with a talented team to deliver high-quality solutions. Competitive compensation and benefits provided.</p></div>
    <div class="modal-section"><h4>Requirements</h4><p id="mReq">3+ years of relevant experience, strong communication skills, ability to work in a fast-paced environment.</p></div>
    <a href="login.html" class="apply-btn">Apply for this Position →</a>
  </div>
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
        <li><a href="#">Software Jobs</a></li>
        <li><a href="#">Data Analyst</a></li>
        <li><a href="#">Work from Home</a></li>
        <li><a href="#">Part Time Jobs</a></li>
        <li><a href="#">Fresher Jobs</a></li>
      </ul>
    </div>

    <!-- CITIES -->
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

    <!-- COMPANY -->
    <div class="footer-col">
      <h3>Company</h3>
      <ul>
        <li><a href="about_us.html">About Us</a></li>
        <li><a href="">Careers</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="post-job.html">Post a Job</a></li>
      </ul>
    </div>

    <!-- LEGAL -->
    <div class="footer-col">
      <h3>Legal</h3>
      <ul>
        <li><a href="privacy_policy.html">Privacy Policy</a></li>
        <li><a href="Terms&Conditions.html">Terms & Conditions</a></li>
      </ul>
    </div>

  </div>

  <!-- BOTTOM -->
  <div class="footer-bottom">
    <p>© 2026 JobSpark. All rights reserved.</p>
  </div>
</footer>


<script>
  let currentPage = 1;
  const jobsPerPage = 10;
  let allJobs = [];
  const EMOJIS = { 'Software':'💻','Frontend':'🎨','Backend':'⚙️','Full Stack':'🚀','Data':'📊','QA':'🔬','DevOps':'☁️','Product':'📋','UI':'✏️','Mobile':'📱','Cloud':'☁️','Digital':'📣','Business':'📈','Technical':'📝','Project':'📌','Cyber':'🔐','Machine':'🤖','Database':'🗄️','IT':'🛠️','Sales':'💼','Network':'🌐','Content':'✍️','Scrum':'🏃','SEO':'🔍','AI':'🧠','Blockchain':'⛓️','Finance':'💰','HR':'👥','Creative':'🎭' };
  function getEmoji(t) { for(const [k,v] of Object.entries(EMOJIS)) if(t.includes(k)) return v; return '💼'; }
  function getInitials(c) { return c.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase(); }
  function parseSalary(s) { const m=s.replace(/[₹,]/g,'').match(/[\d.]+/); return m?parseFloat(m[0]):0; }

  function updateSalaryLabel() {
    const v = document.getElementById('salaryRange').value;
    document.getElementById('salaryLabel').textContent = `Up to ₹${v}L`;
  }

  function clearFilters() {
    document.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false);
    document.getElementById('salaryRange').value = 25;
    document.getElementById('searchInput').value = '';
    document.getElementById('sortSel').value = 'default';
    updateSalaryLabel();
    renderJobs();
  }

  function renderJobs() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const maxSalary = parseInt(document.getElementById('salaryRange').value);
  const sort = document.getElementById('sortSel').value;
  const cats = [...document.querySelectorAll('input[data-cat]:checked')].map(c => c.dataset.cat.toLowerCase());

  let jobs = [...allJobs];

  if (search) jobs = jobs.filter(j => j.title.toLowerCase().includes(search) || j.company.toLowerCase().includes(search));
  if (cats.length) jobs = jobs.filter(j => cats.some(c => j.title.toLowerCase().includes(c)));

  // SORTING
  function parseSalary(s) {
    if (!s) return 0;
    let num = s.replace(/[₹,]/g, '');
    return parseInt(num) / 100000;
  }

  if (sort === 'salary-high') jobs.sort((a,b) => parseSalary(b.salary)-parseSalary(a.salary));
  if (sort === 'salary-low') jobs.sort((a,b) => parseSalary(a.salary)-parseSalary(b.salary));
  if (sort === 'az') jobs.sort((a,b) => a.title.localeCompare(b.title));

  // PAGINATION
  const totalPages = Math.ceil(jobs.length / jobsPerPage);
  if (currentPage > totalPages) currentPage = totalPages || 1;
  const start = (currentPage - 1) * jobsPerPage;
  const end = start + jobsPerPage;
  const paginatedJobs = jobs.slice(start, end);

  document.getElementById('countLabel').textContent = `${jobs.length} jobs found`;

  const list = document.getElementById('jobsList');
  if (!jobs.length) { 
    list.innerHTML = `<div class="empty"><span>🔍</span><p>No jobs match your filters.</p></div>`; 
    document.getElementById('pagination').style.display = 'none';
    return; 
  }

  document.getElementById('pagination').style.display = 'block';
  document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;

  list.innerHTML = paginatedJobs.map(j => `
    <div class="job-card" onclick="openModal(${j.id || 0})">
      <div class="company-logo">${getInitials(j.company || 'NA')}</div>
      <div class="job-info">
        <div class="job-title">${getEmoji(j.title || '')} ${j.title || 'No Title'}</div>
        <div class="job-company">${j.company || 'No Company'} · ${j.location || 'India'}</div>
        <div class="job-tags">
          <span class="tag">${j.job_type || 'Full-time'}</span>
          <span class="tag">${j.experience || 'Experience'}</span>
        </div>
      </div>
      <div class="job-right">
        <span class="salary">${j.salary || 'N/A'}</span><br>
        <a class="apply-btn" href="../backend/apply_job.php?job_id=${j.id || 0}" onclick="event.stopPropagation()">Apply →</a>
      </div>
    </div>
  `).join('');
   document.getElementById('prevPage').disabled = currentPage === 1;
  document.getElementById('nextPage').disabled = currentPage === tot
}

  function openModal(id) {
    const j = allJobs.find(x => x.id == id);
    if (!j) return;
    document.getElementById('mTitle').textContent = `${getEmoji(j.title)} ${j.title}`;
    document.getElementById('mCompany').textContent = j.company;
    document.getElementById('mSalary').textContent = j.salary + ' /year';
    document.getElementById('mLocation').textContent = j.location || 'India';
    document.getElementById('modal').classList.add('open');
    document.getElementById('mDesc').textContent = j.description || 'No description';
document.getElementById('mReq').textContent = j.requirements || 'No requirements';
  }
  function closeModal() { document.getElementById('modal').classList.remove('open'); }

  async function fetchJobs() {
  try {
    const res = await fetch('/jobproject/backend/get_jobs.php');
    allJobs = await res.json();

    console.log("DATA:", allJobs); // 👈 IMPORTANT

  } catch (err) {
    console.error(err);
  }

  renderJobs();
}
  fetchJobs();


  const params = new URLSearchParams(window.location.search);

if(params.get("applied") === "success"){
  alert("✅ Job Applied Successfully!");
}

if(params.get("error") === "login_required"){
  alert("⚠️ Please login first!");}


  function changePage(direction) {
  currentPage += direction;
  renderJobs();
}
</script>
</body>
</html>

