<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - JobSpark</title>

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
  background:#0b0f1a;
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
.nav-toggle { display: none; border: none; background: transparent; cursor: pointer; width: 42px; height: 42px; align-items: center; justify-content: center; padding: 0; }
.nav-toggle span, .nav-toggle span::before, .nav-toggle span::after { display: block; width: 22px; height: 2px; background: var(--text); border-radius: 999px; position: relative; transition: transform 0.25s ease, opacity 0.25s ease; }
.nav-toggle span::before, .nav-toggle span::after { content: ''; position: absolute; left: 0; }
.nav-toggle span::before { top: -7px; }
.nav-toggle span::after { top: 7px; }
.nav-toggle.open span { background: transparent; }
.nav-toggle.open span::before { transform: translateY(7px) rotate(45deg); }
.nav-toggle.open span::after { transform: translateY(-7px) rotate(-45deg); }
.nav-links { display: flex; align-items: center; gap: 0.75rem; }
nav a:hover{color:#fff;}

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

/* CONTENT */
.container{
  max-width:1000px;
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

/* CARDS */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
}

.card{
  background:var(--card);
  padding:20px;
  border-radius:12px;
  border:1px solid var(--border);
  text-align:center;
}

.card h3{
  margin:10px 0;
}

.card p{
  font-size:14px;
  color:var(--muted);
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
  .nav-links { display: none; width: 100%; flex-direction: column; gap: 0.5rem; background: rgba(11,15,26,0.98); padding: 1rem; border-radius: 0 0 18px 18px; margin-top: 0.75rem; }
  .nav-links.open { display: flex; }
  .nav-links a { width: 100%; text-align: center; margin-left: 0; }
  .hero { padding: 40px 20px; }
  .container { padding: 15px; }
  .cards { grid-template-columns: 1fr; }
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
      <a href="login1.php">Login</a>
    </div>
  </nav>
</header>

<section class="hero">
  <h1>About <span>JobSpark</span></h1>
  <p>Connecting talent with opportunity across India</p>
</section>

<div class="container">

  <div class="section">
    <h2>Who We Are</h2>
    <p>
      JobSpark is a modern job portal designed to bridge the gap between job seekers and employers.
      Our platform helps users discover opportunities, apply easily, and grow their careers.
    </p>
  </div>

  <div class="section">
    <h2>Our Mission</h2>
    <p>
      Our mission is to simplify hiring and job searching by providing a fast, secure,
      and user-friendly platform for everyone.
    </p>
  </div>

  <div class="section">
    <h2>Why Choose Us</h2>

    <div class="cards">
      <div class="card">
        <h3>🚀 Fast Hiring</h3>
        <p>Quick and easy job application process</p>
      </div>

      <div class="card">
        <h3>🔒 Secure</h3>
        <p>Your data is protected with modern security</p>
      </div>

      <div class="card">
        <h3>🌍 Wide Reach</h3>
        <p>Jobs available across India</p>
      </div>

      <div class="card">
        <h3>💼 Career Growth</h3>
        <p>Find opportunities that match your skills</p>
      </div>
    </div>
  </div>

</div>

<footer>
  <a href="#">About Us</a>
  <a href="">Contact</a>
  <a href="faq.php">FAQs</a>
  <a href="privacy_policy1.php">Privacy</a>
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