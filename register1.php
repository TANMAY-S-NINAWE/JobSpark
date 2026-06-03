<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — JobSpark</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0b0f1a; --surface: #131929; --card: #1a2235; --card-hover: #1f2a42;
      --accent: #f4a623; --accent2: #e05c2a; --text: #e8eaf0; --muted: #8a93a8;
      --border: #2a3450; --green: #2dd4a0; --red: #ff5c5c; --radius: 14px;
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }
    body::before {
      content: ''; position: fixed; inset: 0;
      background: radial-gradient(ellipse 80% 50% at 90% 0%, rgba(224,92,42,0.08) 0%, transparent 60%),
                  radial-gradient(ellipse 60% 40% at 10% 100%, rgba(244,166,35,0.07) 0%, transparent 60%);
      pointer-events: none; z-index: 0;
    }
    header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
    nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; }
    .nav-logo span { color: var(--text); }
    .nav-links { display: flex; align-items: center; gap: 0.3rem; }
    .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-nav { background: var(--accent); color: #0b0f1a; font-weight: 600; padding: 0.45rem 1.1rem; }
    .nav-links .btn-nav:hover { background: #f5b840; }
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
      .nav-links a { width: 100%; text-align: center; }
      nav { flex-wrap: wrap; justify-content: space-between; }
    }
    .page { position: relative; z-index: 1; display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 68px); padding: 3rem 1.5rem; }
    .auth-wrap { display: grid; grid-template-columns: 1fr 1fr; max-width: 900px; width: 100%; background: var(--card); border: 1px solid var(--border); border-radius: 20px; overflow: hidden; box-shadow: 0 40px 100px rgba(0,0,0,0.5); animation: fadeUp 0.6s ease both; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
    .auth-left { background: linear-gradient(145deg, #0f1928, #1a2235); padding: 3rem; display: flex; flex-direction: column; justify-content: center; border-right: 1px solid var(--border); position: relative; overflow: hidden; }
    .auth-left::before { content: ''; position: absolute; bottom: -60px; right: -60px; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(224,92,42,0.12), transparent 70%); }
    .auth-left::after { content: ''; position: absolute; top: -40px; left: -40px; width: 160px; height: 160px; border-radius: 50%; background: radial-gradient(circle, rgba(244,166,35,0.1), transparent 70%); }
    .auth-left-content { position: relative; z-index: 1; }
    .auth-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(244,166,35,0.1); border: 1px solid rgba(244,166,35,0.3); border-radius: 40px; padding: 0.35rem 1rem; font-size: 0.78rem; color: var(--accent); font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 1.5rem; }
    .auth-left h2 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; line-height: 1.2; margin-bottom: 1rem; }
    .auth-left h2 em { font-style: italic; color: var(--accent); }
    .auth-left p { color: var(--muted); font-size: 0.92rem; line-height: 1.7; margin-bottom: 2rem; }
    .auth-perks { display: flex; flex-direction: column; gap: 0.8rem; }
    .perk { display: flex; align-items: center; gap: 0.75rem; font-size: 0.88rem; color: var(--muted); }
    .perk-icon { width: 32px; height: 32px; border-radius: 8px; background: rgba(244,166,35,0.1); border: 1px solid rgba(244,166,35,0.2); display: flex; align-items: center; justify-content: center; font-size: 0.9rem; flex-shrink: 0; }
    .auth-right { padding: 3rem; display: flex; flex-direction: column; justify-content: center; }
    .auth-right h3 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; margin-bottom: 0.4rem; }
    .auth-right > p { color: var(--muted); font-size: 0.88rem; margin-bottom: 2rem; }
    .form-group { margin-bottom: 1.1rem; }
    .form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--muted); letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 0.5rem; }
    .form-group input { width: 100%; padding: 0.8rem 1rem; background: var(--surface); border: 1.5px solid var(--border); border-radius: 10px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 0.95rem; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    .form-group input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(244,166,35,0.12); }
    .form-group input::placeholder { color: var(--muted); }
    .password-hint { font-size: 0.78rem; color: var(--muted); margin-top: 0.4rem; }
    .btn-submit { width: 100%; padding: 0.9rem; background: linear-gradient(135deg, var(--accent), var(--accent2)); border: none; border-radius: 10px; color: #fff; font-family: 'DM Sans', sans-serif; font-size: 1rem; font-weight: 600; cursor: pointer; transition: transform 0.15s, box-shadow 0.2s; margin-top: 0.5rem; margin-bottom: 1.5rem; }
    .btn-submit:hover { transform: scale(1.02); box-shadow: 0 8px 24px rgba(244,166,35,0.3); }
    .auth-footer { text-align: center; font-size: 0.85rem; color: var(--muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .terms { font-size: 0.78rem; color: var(--muted); text-align: center; margin-bottom: 1rem; }
    .terms a { color: var(--accent); text-decoration: none; }
    @media (max-width: 700px) { .auth-wrap { grid-template-columns: 1fr; } .auth-left { display: none; } }

    .simple-footer {
  text-align: center;
  padding: 20px 10px;
  margin-top: 40px;
  border-top: 1px solid #2a3450;
  background: transparent;
}

.footer-links {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px;
  margin-bottom: 10px;
}

.footer-links a {
  text-decoration: none;
  color: #8a93a8;
  font-size: 13px;
  transition: 0.3s;
}

.footer-links a:hover {
  color: #f4a623;
}

.footer-copy {
  font-size: 12px;
  color: #6b7280;
}
    @media (max-width: 700px) {
      .page { padding: 2rem 1rem; }
      .nav-links { flex-wrap: wrap; justify-content: center; width: 100%; }
      .auth-right { padding: 2rem; }
      .auth-left { display: none; }
      .btn-submit { width: 100%; }
      .form-group input { padding: 0.85rem; }
    }
    @media (max-width: 500px) {
      .nav-links a { flex: 1 1 100%; text-align: center; }
    }  </style>
</head>
<body>
<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation"><span></span></button>
    <div class="nav-links">
      <a href="jobs.php">Jobs</a>
      <a href="post-job1.php">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="login1.php">Login</a>
      <a href="register1.php" class="btn-nav">Register</a>
    </div>
  </nav>
</header>

<div class="page">
  <div class="auth-wrap">
    <div class="auth-left">
      <div class="auth-left-content">
        <div class="auth-badge">✨ Join JobSpark Today</div>
        <h2>Start Your <em>Career Journey</em> Here</h2>
        <p>Create your free account and get access to hundreds of job listings from top companies across India.</p>
        <div class="auth-perks">
          <div class="perk"><div class="perk-icon">🎯</div> Access 50+ curated job listings</div>
          <div class="perk"><div class="perk-icon">📩</div> Apply directly to companies</div>
          <div class="perk"><div class="perk-icon">📈</div> Track your applications</div>
          <div class="perk"><div class="perk-icon">🆓</div> 100% free to use</div>
        </div>
      </div>
    </div>
    <div class="auth-right">
      <h3>Create Account</h3>
      <p>Already have an account? <a href="login1.php" style="color:var(--accent)">Sign in →</a></p>
      <form action="register.php" method="POST">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="username" placeholder="Enter Your Name" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" required>
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" placeholder="Enter your mobile number">
        </div>
        <div class="form-group">
  <label>Education</label>
  <input type="text" name="education" placeholder="Add your degrees, certifications, colleges, and training." style="height: 80px;">
</div>
        <div class="form-group" style="position:relative;">
  <label>Password</label>

  <input type="password" id="password" name="password" 
         placeholder="Enter your password" required>

  <span id="eyeIcon" onclick="togglePassword()" 
        style="position:absolute; right:12px; top:38px; cursor:pointer; font-size:18px;">
    👁️
  </span>
</div>
        <p class="terms">By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</p>
        <button type="submit" class="btn-submit">Create Account →</button>
      </form>
      <div class="auth-footer">Already have an account? <a href="login1.php">Sign in here</a></div>
    </div>
  </div>
</div>


<footer class="simple-footer">
  <div class="footer-links">
    <a href="#">About Us</a>
    <a href="#">Contact Us</a>
    <a href="#">FAQs</a>
    <a href="#">Terms and Conditions</a>
    <a href="#">Report a Problem</a>
    <a href="#">Privacy Policy</a>
  </div>

  <p class="footer-copy">
    All rights reserved © 2026 JobSpark
  </p>
</footer>


<script>
function togglePassword() {
  const pass = document.getElementById("password");
  const eye = document.getElementById("eyeIcon");

  if (pass.type === "password") {
    pass.type = "text";
    eye.textContent = "🙈";
  } else {
    pass.type = "password";
    eye.textContent = "👁️";
  }
}
const params = new URLSearchParams(window.location.search);

if (params.get("error") === "email_exists") {
  alert("❌ This email is already registered. Please use another email.");
}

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
</script>
</body>
</html>





















