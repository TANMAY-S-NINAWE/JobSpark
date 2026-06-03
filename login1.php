<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — JobSpark</title>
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
      background: radial-gradient(ellipse 80% 50% at 10% 0%, rgba(244,166,35,0.08) 0%, transparent 60%),
                  radial-gradient(ellipse 60% 40% at 90% 100%, rgba(224,92,42,0.07) 0%, transparent 60%);
      pointer-events: none; z-index: 0;
    }

    /* NAV */
    header { position: sticky; top: 0; z-index: 100; background: rgba(11,15,26,0.85); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border); }
    nav { max-width: 1300px; margin: 0 auto; padding: 0 2rem; height: 68px; display: flex; align-items: center; justify-content: space-between; position: relative; }
    .nav-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--accent); text-decoration: none; }
    .nav-logo span { color: var(--text); }
    .nav-links { display: flex; align-items: center; gap: 0.3rem; }
    .nav-links a { color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500; padding: 0.45rem 0.85rem; border-radius: 8px; transition: color 0.2s, background 0.2s; }
    .nav-links a:hover { color: var(--text); background: var(--surface); }
    .nav-links .btn-nav { background: var(--accent); color: #0b0f1a; font-weight: 600; padding: 0.45rem 1.1rem; }
    .nav-links .btn-nav:hover { background: #f5b840; }
    
    .nav-toggle { display: none; border: none; background: transparent; cursor: pointer; width: 42px; height: 42px; align-items: center; justify-content: center; padding: 0; z-index: 101; }
    .nav-toggle span, .nav-toggle span::before, .nav-toggle span::after { display: block; width: 22px; height: 2px; background: var(--text); border-radius: 999px; position: relative; transition: transform 0.25s ease, opacity 0.25s ease; }
    .nav-toggle span::before, .nav-toggle span::after { content: ''; position: absolute; left: 0; }
    .nav-toggle span::before { top: -7px; }
    .nav-toggle span::after { top: 7px; }
    .nav-toggle.open span { background: transparent; }
    .nav-toggle.open span::before { transform: translateY(7px) rotate(45deg); }
    .nav-toggle.open span::after { transform: translateY(-7px) rotate(-45deg); }

    /* MOBILE NAV FIXES */
    @media (max-width: 900px) {
      .nav-toggle { display: flex; }
      .nav-links { 
        display: none; 
        position: absolute; 
        top: 68px; 
        left: 0; 
        right: 0; 
        flex-direction: column; 
        background: rgba(19, 25, 41, 0.98); 
        padding: 1.5rem; 
        border-bottom: 1px solid var(--border); 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        z-index: 100;
      }
      .nav-links.open { display: flex; animation: slideDown 0.3s ease-out; }
      .nav-links a { width: 100%; text-align: center; padding: 0.8rem; }
      
      @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }
    }

    /* PAGE CONTENT */
    .page { position: relative; z-index: 1; display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 68px); padding: 3rem 1.5rem; }
    .auth-wrap { display: grid; grid-template-columns: 1fr 1fr; max-width: 900px; width: 100%; background: var(--card); border: 1px solid var(--border); border-radius: 20px; overflow: hidden; box-shadow: 0 40px 100px rgba(0,0,0,0.5); animation: fadeUp 0.6s ease both; }
    
    @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }

    .auth-left { background: linear-gradient(145deg, #0f1928, #1a2235); padding: 3rem; display: flex; flex-direction: column; justify-content: center; border-right: 1px solid var(--border); position: relative; overflow: hidden; }
    .auth-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(244,166,35,0.1); border: 1px solid rgba(244,166,35,0.3); border-radius: 40px; padding: 0.35rem 1rem; font-size: 0.78rem; color: var(--accent); font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 1.5rem; }
    .auth-left h2 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; line-height: 1.2; margin-bottom: 1rem; }
    .auth-left h2 em { font-style: italic; color: var(--accent); }
    .auth-left p { color: var(--muted); font-size: 0.92rem; line-height: 1.7; margin-bottom: 2rem; }
    .auth-perks { display: flex; flex-direction: column; gap: 0.8rem; }
    .perk { display: flex; align-items: center; gap: 0.75rem; font-size: 0.88rem; color: var(--muted); }
    .perk-icon { width: 32px; height: 32px; border-radius: 8px; background: rgba(244,166,35,0.1); border: 1px solid rgba(244,166,35,0.2); display: flex; align-items: center; justify-content: center; font-size: 0.9rem; }

    .auth-right { padding: 3rem; display: flex; flex-direction: column; justify-content: center; }
    .auth-right h3 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; margin-bottom: 0.4rem; }
    .auth-right p { color: var(--muted); font-size: 0.88rem; margin-bottom: 2rem; }

    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--muted); letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 0.5rem; }
    .form-group input { width: 100%; padding: 0.8rem 1rem; background: var(--surface); border: 1.5px solid var(--border); border-radius: 10px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 0.95rem; outline: none; transition: 0.2s; }
    .form-group input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(244,166,35,0.12); }
    
    .btn-submit { width: 100%; padding: 0.9rem; background: linear-gradient(135deg, var(--accent), var(--accent2)); border: none; border-radius: 10px; color: #fff; font-weight: 600; cursor: pointer; transition: 0.2s; margin-bottom: 1.5rem; }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(244,166,35,0.3); }

    .divider { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; }
    .divider span { font-size: 0.78rem; color: var(--muted); }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; display: none; }
    .success { background: #065f46; color: #10b981; display: block; }
    .error { background: #7f1d1d; color: #f87171; display: block; }
    .warning { background: #78350f; color: #fbbf24; display: block; }

    .simple-footer { text-align: center; padding: 20px 10px; margin-top: 40px; border-top: 1px solid #2a3450; }
    .footer-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; margin-bottom: 10px; }
    .footer-links a { text-decoration: none; color: #8a93a8; font-size: 13px; transition: 0.3s; }
    .footer-links a:hover { color: var(--accent); }
    .footer-copy { font-size: 12px; color: #6b7280; }

    @media (max-width: 700px) {
      .auth-wrap { grid-template-columns: 1fr; }
      .auth-left { display: none; }
      .auth-right { padding: 2rem; }
    }
  </style>
</head>
<body>

<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation">
      <span></span>
    </button>
    <div class="nav-links">
      <a href="jobs.php">Jobs</a>
      <a href="post-job1.php">Post Job</a>
      <a href="login1.php">Dashboard</a>
      <a href="register1.php" class="btn-nav">Register</a>
    </div>
  </nav>
</header>

<div class="page">
  <div class="auth-wrap">
    <div class="auth-left">
      <div class="auth-left-content">
        <div class="auth-badge">🔥 50+ Live Jobs</div>
        <h2>Welcome Back to <em>JobSpark</em></h2>
        <p>Discover your next career move across India.</p>
        <div class="auth-perks">
          <div class="perk"><div class="perk-icon">💼</div> Browse 50+ curated listings</div>
          <div class="perk"><div class="perk-icon">📊</div> Track application status</div>
          <div class="perk"><div class="perk-icon">🚀</div> Apply with one click</div>
        </div>
      </div>
    </div>

    <div class="auth-right">
      <h3>Sign In</h3>
      <p>Don't have an account? <a href="register1.php" style="color:var(--accent); text-decoration: none;">Register here →</a></p>

      <div id="alertBox" class="alert"></div>

      <form id="loginForm" action="login.php" method="POST">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="Enter your Email" required>
        </div>
        <div class="form-group" style="position:relative;">
          <label>Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <span id="eyeIcon" onclick="togglePassword()" style="position:absolute; right:12px; top:38px; cursor:pointer; font-size:18px;">👁️</span>
        </div>
        <div class="form-extra" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; font-size:0.85rem;">
          <label style="cursor:pointer; color:var(--muted);"><input type="checkbox" name="remember"> Remember me</label>
        </div>
        <button type="submit" class="btn-submit">Sign In →</button>
      </form>

      <div class="divider"><span>or</span></div>
      <div style="text-align:center; font-size:0.85rem; color:var(--muted);">
        New to JobSpark? <a href="register1.php" style="color:var(--accent); text-decoration:none; font-weight:600;">Create an account</a>
      </div>
    </div>
  </div>
</div>

<footer class="simple-footer">
  <div class="footer-links">
    <a href="about_us1.php">About Us</a>
    <a href="contact1.php">Contact Us</a>
    <a href="faq.php">FAQs</a>
    <a href="Terms&Conditions1.php">Terms</a>
    <a href="privacy_policy1.php">Privacy Policy</a>
  </div>
  <p class="footer-copy">All rights reserved © 2026 JobSpark</p>
</footer>

<script>
// --- URL Params Handling ---
const params = new URLSearchParams(window.location.search);
const box = document.getElementById('alertBox');

if (params.get('registered') === 'true') {
    box.textContent = '✅ Registration successful! Please login.';
    box.className = 'alert success';
} else if (params.get("error") === "invalid") {
    box.textContent = '❌ Invalid Email or Password';
    box.className = 'alert error';
} else if (params.get("error") === "empty") {
    box.textContent = '⚠️ Please fill all fields';
    box.className = 'alert warning';
}

// --- Toggle Password Visibility ---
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

// --- Mobile Navigation ---
function initMobileNav() {
  const toggle = document.querySelector('.nav-toggle');
  const links = document.querySelector('.nav-links');
  
  if (!toggle || !links) return;

  toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    toggle.classList.toggle('open');
    links.classList.toggle('open');
  });

  // Close when clicking outside
  document.addEventListener('click', (e) => {
    if (!links.contains(e.target) && !toggle.contains(e.target)) {
      links.classList.remove('open');
      toggle.classList.remove('open');
    }
  });
}
initMobileNav();
</script>

</body>
</html>