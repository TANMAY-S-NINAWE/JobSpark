<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Careers - JobSpark</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}

:root{
  --bg:#0b0f1a;
  --card:#1a2235;
  --accent:#f4a623;
  --accent2:#e05c2a;
  --text:#e8eaf0;
  --muted:#8a93a8;
  --border:#2a3450;
}

body{
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
}

/* NAV */
header{
  border-bottom:1px solid var(--border);
}
nav{
  max-width:1200px;
  margin:auto;
  padding:15px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.logo{
  font-family:'Playfair Display',serif;
  font-size:22px;
  color:var(--accent);
}
.logo span{color:#fff;}
nav a{
  color:var(--muted);
  text-decoration:none;
  margin-left:15px;
}
    .nav-links { display: flex; align-items: center; gap: 0.75rem; }
    nav a:hover{color:#fff;}
    .nav-toggle { display: none; border: none; background: transparent; cursor: pointer; width: 42px; height: 42px; align-items: center; justify-content: center; padding: 0; }
    .nav-toggle span, .nav-toggle span::before, .nav-toggle span::after { display: block; width: 22px; height: 2px; background: var(--text); border-radius: 999px; position: relative; transition: transform 0.25s ease, opacity 0.25s ease; }
    .nav-toggle span::before, .nav-toggle span::after { content: ''; position: absolute; left: 0; }
    .nav-toggle span::before { top: -7px; }
    .nav-toggle span::after { top: 7px; }
    .nav-toggle.open span { background: transparent; }
    .nav-toggle.open span::before { transform: translateY(7px) rotate(45deg); }
    .nav-toggle.open span::after { transform: translateY(-7px) rotate(-45deg); }
    @media (max-width: 900px) {
      .nav-toggle { display: flex; }
      .nav-links { display: none; width: 100%; flex-direction: column; gap: 0.5rem; background: rgba(11,15,26,0.98); padding: 1rem; border-radius: 0 0 18px 18px; margin-top: 0.75rem; }
      .nav-links.open { display: flex; }
      .nav-links a { width: 100%; text-align: center; margin-left: 0; }
      nav { flex-wrap: wrap; justify-content: space-between; }
    }

/* HERO */
.hero{
  text-align:center;
  padding:60px 20px;
}
.hero h1{
  font-family:'Playfair Display',serif;
  font-size:40px;
}
.hero span{color:var(--accent);}
.hero p{
  margin-top:10px;
  color:var(--muted);
}

/* SECTION */
.container{
  max-width:1100px;
  margin:auto;
  padding:20px;
}

.section{
  margin-bottom:40px;
}

.section h2{
  color:var(--accent);
  margin-bottom:10px;
}

.section p{
  color:var(--muted);
  line-height:1.6;
}

/* JOB CARDS */
.jobs{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
}

.job-card{
  background:var(--card);
  padding:20px;
  border-radius:12px;
  border:1px solid var(--border);
  transition:0.3s;
}
.job-card:hover{
  transform:translateY(-5px);
  border-color:var(--accent);
}

.job-card h3{
  margin-bottom:8px;
}

.job-card p{
  font-size:14px;
  color:var(--muted);
}

.apply-btn{
  display:inline-block;
  margin-top:10px;
  padding:8px 14px;
  border-radius:8px;
  background:linear-gradient(90deg,#f59e0b,#ea580c);
  color:#fff;
  text-decoration:none;
  font-size:14px;
}

/* FOOTER */
footer{
  text-align:center;
  padding:20px;
  border-top:1px solid var(--border);
  margin-top:40px;
  color:var(--muted);
}
footer a{
  margin:0 10px;
  color:var(--muted);
  text-decoration:none;
}
footer a:hover{color:var(--accent);}

@media (max-width: 900px) {
  .nav-toggle { display: flex; }
  nav { flex-wrap: wrap; justify-content: center; gap: 1rem; padding: 0 1rem; }
  .nav-links { flex-wrap: wrap; justify-content: center; width: 100%; }
  .hero { padding: 40px 20px; }
  .container { padding: 15px; }
  .jobs { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
  .hero h1 { font-size: 2.6rem; }
}

</style>
</head>

<body>

<header>
  <nav>
    <div class="logo">Job<span>Spark</span></div>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation"><span></span></button>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="jobs.php">Jobs</a>
      <a href="contact1.php">Contact</a>
    </div>
  </nav>
</header>

<section class="hero">
  <h1>Join Our <span>Team</span></h1>
  <p>Build your career with JobSpark</p>
</section>

<div class="container">

  <div class="section">
    <h2>Why Work With Us</h2>
    <p>
      At JobSpark, we believe in innovation, growth, and opportunity. We provide a dynamic
      environment where you can learn, grow, and make an impact.
    </p>
  </div>

  <div class="section">
    <h2>Open Positions</h2>

    <div class="jobs">

      <div class="job-card">
        <h3>💻 Frontend Developer</h3>
        <p>Experience with HTML, CSS, JavaScript required.</p>
        <a href="jobs.php" class="apply-btn">Apply Now</a>
      </div>

      <div class="job-card">
        <h3>⚙️ Backend Developer</h3>
        <p>Knowledge of PHP & MySQL preferred.</p>
        <a href="jobs.php" class="apply-btn">Apply Now</a>
      </div>

      <div class="job-card">
        <h3>📊 Data Analyst</h3>
        <p>Analyze and visualize data insights.</p>
        <a href="jobs.php" class="apply-btn">Apply Now</a>
      </div>

      <div class="job-card">
        <h3>🎨 UI/UX Designer</h3>
        <p>Create modern and user-friendly designs.</p>
        <a href="jobs.php" class="apply-btn">Apply Now</a>
      </div>

    </div>
  </div>

</div>

<footer>
  <a href="about1.php">About Us</a>
  <a href="privacy1.php">Privacy Policy</a>
  <a href="terms1.php">Terms</a>
  <p>© 2026 JobSpark. All rights reserved.</p>
</footer>
<script>
  function initMobileNav() {
    const toggle = document.querySelector('.nav-toggle');
    const links = document.querySelector('.nav-links');
    if (!toggle || !links) return;
    toggle.addEventListener('click', () => {
      toggle.classList.toggle('open');
      links.classList.toggle('open');
    });
  }
  document.addEventListener('DOMContentLoaded', initMobileNav);
</script>

</body>
</html>