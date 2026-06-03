<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - JobSpark</title>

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

/* CONTAINER */
.container{
  max-width:1000px;
  margin:auto;
  padding:20px;
}

/* CONTACT GRID */
.contact-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:30px;
}

/* FORM */
.form{
  background:var(--card);
  padding:25px;
  border-radius:12px;
  border:1px solid var(--border);
}

.form h2{
  margin-bottom:15px;
}

input, textarea{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border-radius:8px;
  border:none;
  background:#0f172a;
  color:#fff;
}

textarea{
  resize:none;
  height:120px;
}

button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:8px;
  background:linear-gradient(90deg,#f59e0b,#ea580c);
  color:#fff;
  font-weight:bold;
  cursor:pointer;
}

button:hover{opacity:0.9;}

/* INFO */
.info{
  background:var(--card);
  padding:25px;
  border-radius:12px;
  border:1px solid var(--border);
}

.info h2{
  margin-bottom:15px;
}

.info p{
  margin-bottom:10px;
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

/* MOBILE */
@media(max-width:768px){
  .contact-grid{
    grid-template-columns:1fr;
  }
  nav { flex-wrap: wrap; justify-content: center; gap: 1rem; }
  nav div { width: 100%; text-align: center; margin-top: 1rem; }
  .hero { padding: 40px 20px 20px; }
  .container { padding: 15px; }
}

@media (max-width: 480px) {
  .hero h1 { font-size: 2.4rem; }
  .form, .info { padding: 20px; }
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
  <h1>Contact <span>Us</span></h1>
  <p>We’d love to hear from you</p>
</section>

<div class="container">

  <div class="contact-grid">

    <!-- FORM -->
    <div class="form">
      <h2>Send Message</h2>

      <form action="contact.php" method="POST" onsubmit="return showAlert()">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>

    <!-- INFO -->
    <div class="info">
      <h2>Get in Touch</h2>
      <p>📧 Email: support@jobspark.com</p>
      <p>📞 Phone: +91 9876543210</p>
      <p>📍 Address: Nagpur, Maharashtra, India</p>

      <p style="margin-top:15px;">
        Our team will respond within 24 hours.
      </p>
    </div>

  </div>

</div>

<footer>
  <a href="about1.php">About Us</a>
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
  document.addEventListener('click', e => {
    if (!e.target.closest('nav')) {
      links.classList.remove('open');
      toggle.classList.remove('open');
    }
  });
}
initMobileNav();

function showAlert() {
  alert("Your message has been sent successfully!");
  return true; // allow form to submit
}
</script>
</body>
</html>