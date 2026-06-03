<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy - JobSpark</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{
  font-family:'DM Sans',sans-serif;
  background:#0b0f1a;
  color:#e8eaf0;
  margin:0;
}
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


.container{
  max-width:900px;
  margin:auto;
  padding:30px;
}
h1{
  font-family:'Playfair Display',serif;
}
h2{
  color:#f4a623;
  margin-top:20px;
}
p{
  color:#8a93a8;
  line-height:1.6;
}
a{color:#f4a623;text-decoration:none;}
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


<div class="container">
<h1>Privacy Policy</h1>

<p>Your privacy is important to us. This Privacy Policy explains how JobSpark collects, uses, and protects your information.</p>

<h2>1. Information We Collect</h2>
<p>We collect personal details like your name, email, and job-related information when you register or apply for jobs.</p>

<h2>2. How We Use Information</h2>
<p>Your data is used to provide job recommendations, improve services, and connect you with employers.</p>

<h2>3. Data Protection</h2>
<p>We implement strong security measures to protect your personal information.</p>

<h2>4. Sharing of Data</h2>
<p>We do not sell your data. Information is only shared with employers when you apply for a job.</p>

<h2>5. Cookies</h2>
<p>We use cookies to improve user experience and website performance.</p>

<h2>6. Changes to Policy</h2>
<p>We may update this policy from time to time. Changes will be posted on this page.</p>

<h2>7. Contact Us</h2>
<p>If you have questions, contact us at <a href="contact1.php">Contact Page</a>.</p>

<p>© 2026 JobSpark. All rights reserved.</p>
</div>

</body>
</html>