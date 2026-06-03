<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile — JobSpark</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:#0b0f1a; --surface:#131929; --card:#1a2235;
  --accent:#f4a623; --accent2:#e05c2a;
  --text:#e8eaf0; --muted:#8a93a8;
  --border:#2a3450;
}

body {
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
}

/* NAV */
header {
  position: sticky;
  top: 0;
  background: rgba(11, 15, 26, 0.95);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
  z-index: 1000;
}

nav {
  max-width: 1300px;
  margin: auto;
  padding: 0 2rem;
  height: 70px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
}

.nav-logo {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  font-weight: 900;
  color: var(--accent);
  text-decoration: none;
}
.nav-logo span { color: var(--text); }

.nav-links {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.nav-links a {
  color: var(--muted);
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s;
}

.nav-links a:hover { color: var(--accent); }

/* HAMBURGER BUTTON */
.nav-toggle {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 10px;
  z-index: 1100;
}

.nav-toggle .bar {
  display: block;
  width: 25px;
  height: 2px;
  background: var(--text);
  margin: 5px 0;
  transition: 0.4s;
}

/* Transform to X */
.nav-toggle.open .bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.nav-toggle.open .bar:nth-child(2) { opacity: 0; }
.nav-toggle.open .bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

/* PAGE CONTENT */
.page {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 3rem 1rem;
}

.card {
  width: 100%;
  max-width: 500px;
  background: var(--card);
  padding: 2.5rem;
  border-radius: 16px;
  border: 1px solid var(--border);
  box-shadow: 0 30px 80px rgba(0,0,0,0.5);
}

.card h2 {
  font-family: 'Playfair Display', serif;
  margin-bottom: 1.5rem;
  font-size: 1.8rem;
}

/* FORM */
.form-group { margin-bottom: 1.2rem; }
.form-group label {
  display: block;
  font-size: 0.75rem;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 6px;
}
.form-group input {
  width: 100%;
  padding: 0.9rem;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: var(--surface);
  color: var(--text);
  transition: border-color 0.3s;
}
.form-group input:focus { border-color: var(--accent); outline: none; }

.btn {
  width: 100%;
  padding: 1rem;
  border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s;
  margin-top: 1rem;
}
.btn:hover { transform: translateY(-2px); }

/* FOOTER */
.simple-footer {
  text-align: center;
  padding: 40px 20px;
  border-top: 1px solid var(--border);
  margin-top: 40px;
}
.footer-links a { margin: 0 10px; color: var(--muted); font-size: 13px; text-decoration: none; }
.footer-copy { font-size: 12px; color: #6b7280; margin-top: 15px; }

/* MOBILE RESPONSIVE */
@media (max-width: 768px) {
  .nav-toggle { display: block; }

  .nav-links {
    position: absolute;
    top: 70px;
    left: 0;
    width: 100%;
    background: var(--surface);
    flex-direction: column;
    gap: 0;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease-in-out;
    border-bottom: 0px solid var(--border);
  }

  .nav-links.open {
    max-height: 300px; /* Adjust based on content */
    border-bottom: 1px solid var(--border);
  }

  .nav-links a {
    width: 100%;
    padding: 1.5rem;
    text-align: center;
    border-top: 1px solid var(--border);
  }
}
</style>
</head>

<body>

<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    
    <button class="nav-toggle" id="navToggle" aria-label="Menu">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </button>

    <div class="nav-links" id="navLinks">
      <a href="jobs.php">Jobs</a>
      <a href="post-job1.php">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
    </div>
  </nav>
</header>

<div class="page">
  <div class="card">
    <h2>Edit Profile</h2>
    <form action="update_profile.php" method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Enter your mobile number">
      </div>
      <div class="form-group">
        <label>Education</label>
        <input type="text" name="education" placeholder="Add your education details." value="<?= htmlspecialchars($user['education'] ?? '') ?>">
      </div>
      <button type="submit" class="btn">Update Profile →</button>
    </form>
  </div>
</div>

<footer class="simple-footer">
  <div class="footer-links">
    <a href="about_us1.php">About Us</a>
    <a href="contact1.php">Contact Us</a>
    <a href="faq.php">FAQs</a>
    <a href="privacy_policy1.php">Privacy Policy</a>
  </div>
  <p class="footer-copy">© 2026 JobSpark</p>
</footer>

<script>
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  navToggle.addEventListener('click', () => {
    navToggle.classList.toggle('open');
    navLinks.classList.toggle('open');
  });

  // Close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
      navToggle.classList.remove('open');
      navLinks.classList.remove('open');
    }
  });
</script>

</body>
</html>