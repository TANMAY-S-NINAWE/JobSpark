<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms & Conditions - JobSpark</title>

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
<h1>Terms & Conditions</h1>

<p>Welcome to JobSpark. By using our website, you agree to the following terms and conditions.</p>

<h2>1. User Responsibility</h2>
<p>You agree to provide accurate information and not misuse the platform.</p>

<h2>2. Job Listings</h2>
<p>We are not responsible for the accuracy of job postings by employers.</p>

<h2>3. Account Security</h2>
<p>You are responsible for maintaining the confidentiality of your account credentials.</p>

<h2>4. Prohibited Activities</h2>
<p>Users must not engage in fraud, spam, or illegal activities on the platform.</p>

<h2>5. Termination</h2>
<p>We reserve the right to suspend accounts that violate our policies.</p>

<h2>6. Limitation of Liability</h2>
<p>JobSpark is not liable for any damages resulting from job applications or hiring decisions.</p>

<h2>7. Changes to Terms</h2>
<p>We may update these terms at any time without prior notice.</p>

<p>© 2026 JobSpark. All rights reserved.</p>
</div>

</body>
</html>