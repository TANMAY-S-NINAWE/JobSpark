<?php
session_start();
require_once '../backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$stmt = $pdo->prepare("SELECT username, email, education FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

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
  position:sticky;
  top:0;
  background:rgba(11,15,26,0.85);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
}

nav {
  max-width:1300px;
  margin:auto;
  padding:0 2rem;
  height:68px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}

.nav-logo {
  font-family:'Playfair Display',serif;
  font-size:1.5rem;
  font-weight:900;
  color:var(--accent);
  text-decoration:none;
}
.nav-logo span { color:var(--text); }

.nav-links a {
  color:var(--muted);
  text-decoration:none;
  margin-left:15px;
}

/* PAGE */
.page {
  display:flex;
  justify-content:center;
  align-items:center;
  padding:3rem 1rem;
}

.card {
  width:100%;
  max-width:500px;
  background:var(--card);
  padding:2rem;
  border-radius:16px;
  border:1px solid var(--border);
  box-shadow:0 30px 80px rgba(0,0,0,0.5);
}

.card h2 {
  font-family:'Playfair Display',serif;
  margin-bottom:1.5rem;
}

/* FORM */
.form-group {
  margin-bottom:1.2rem;
}

.form-group label {
  font-size:0.8rem;
  color:var(--muted);
  text-transform:uppercase;
}

.form-group input {
  width:100%;
  padding:0.8rem;
  border-radius:8px;
  border:1px solid var(--border);
  background:var(--surface);
  color:var(--text);
  margin-top:5px;
}

.form-group input:focus {
  border-color:var(--accent);
  outline:none;
}

/* BUTTON */
.btn {
  width:100%;
  padding:0.9rem;
  border:none;
  border-radius:10px;
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  color:#fff;
  font-weight:600;
  cursor:pointer;
}

.btn:hover {
  transform:scale(1.02);
}

/* FOOTER */
.simple-footer {
  text-align:center;
  padding:20px;
  border-top:1px solid var(--border);
  margin-top:40px;
}

.footer-links a {
  margin:0 10px;
  color:var(--muted);
  font-size:13px;
  text-decoration:none;
}
.footer-links a:hover { color:var(--accent); }

.footer-copy {
  font-size:12px;
  color:#6b7280;
  margin-top:10px;
}
</style>
</head>

<body>

<header>
  <nav>
    <a href="index.html" class="nav-logo">Job<span>Spark</span></a>
    <div class="nav-links">
      <a href="jobs.php">Jobs</a>
      <a href="post-job.html">Post Job</a>
      <a href="dashboard.php">Dashboard</a>
    </div>
  </nav>
</header>

<div class="page">
  <div class="card">
    <h2>Edit Profile</h2>

    <form action="../backend/update_profile.php" method="POST">

      <div class="form-group">
        <lable>Username</lable>
        <input type="text" name="name" 
value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="form-group">
        <label>Education</label>
        <input type="text" name="education" value="<?= htmlspecialchars($user['education'] ?? '') ?>">
      </div>

      <button type="submit" class="btn">Update Profile →</button>

    </form>
  </div>
</div>

<footer class="simple-footer">
  <div class="footer-links">
    <a href="#">About Us</a>
    <a href="#">Contact Us</a>
    <a href="#">FAQs</a>
    <a href="#">Privacy Policy</a>
  </div>

  <p class="footer-copy">
    © 2026 JobSpark
  </p>
</footer>

</body>
</html>