<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'auth.php';
require_once 'db.php';

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login1.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT a.*, 
           j.title AS job_title, 
           j.company AS job_company, 
           j.location AS job_location, 
           j.salary AS job_salary 
    FROM applications a 
    JOIN jobs j ON a.job_id = j.id 
    WHERE a.user_id = ? 
    ORDER BY a.created_at DESC
");

$stmt->execute([$user_id]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];

$allowedStatuses = ['pending', 'shortlisted', 'interview_scheduled', 'rejected', 'hired'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Applications — JobSpark</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root{
  --bg:#0b0f1a;
  --card:#1a2235;
  --text:#e8eaf0;
  --muted:#8a93a8;
  --border:#2a3450;
  --accent:#f4a623;
  --blue:#5b8ef0;
  --green:#2dd4a0;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
}

/* NAVBAR */
nav{
  position:relative;
  display:flex;
  justify-content:space-between;
  align-items:center;
  height:70px;
  padding:0 1rem;
  background:rgba(11,15,26,0.95);
  border-bottom:1px solid var(--border);
}

.nav-logo{
  font-family:'Playfair Display',serif;
  color:var(--accent);
  font-size:1.4rem;
  text-decoration:none;
}
.nav-logo span{color:var(--text);}

.nav-links{
  display:flex;
  gap:12px;
}

.nav-links a{
  color:var(--text);
  text-decoration:none;
  padding:6px 10px;
  border-radius:8px;
}

.nav-links a:hover{
  background:#1a2235;
}

/* HAMBURGER */
.nav-toggle{
  display:none;
  width:44px;
  height:44px;
  background:none;
  border:none;
  cursor:pointer;
  position:relative;
}

.nav-toggle span{
  position:absolute;
  width:24px;
  height:2px;
  background:var(--text);
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  transition:0.3s;
}

.nav-toggle span::before,
.nav-toggle span::after{
  content:"";
  position:absolute;
  width:24px;
  height:2px;
  background:var(--text);
  left:0;
  transition:0.3s;
}

.nav-toggle span::before{transform:translateY(-8px);}
.nav-toggle span::after{transform:translateY(8px);}

/* X animation */
.nav-toggle.active span{background:transparent;}
.nav-toggle.active span::before{transform:rotate(45deg);}
.nav-toggle.active span::after{transform:rotate(-45deg);}

/* PAGE */
.page{
  max-width:1200px;
  margin:30px auto;
  padding:0 1rem;
}

h1{
  font-family:'Playfair Display',serif;
  margin-bottom:6px;
}

p{color:var(--muted);}

/* CARDS */
.grid{
  display:grid;
  gap:15px;
  margin-top:20px;
}

.card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:12px;
  padding:16px;
  display:flex;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:12px;
}

.info{flex:1; min-width:200px;}

.title{font-weight:700;}
.company{color:var(--muted); font-size:0.9rem;}

.meta{
  margin-top:8px;
  color:var(--muted);
  font-size:0.85rem;
  display:flex;
  flex-direction:column;
  gap:4px;
}

/* STATUS */
.status{
  padding:5px 10px;
  border-radius:999px;
  font-size:0.75rem;
  font-weight:700;
  text-transform:uppercase;
}

.status-pending{color:#f4a623;background:rgba(244,166,35,0.15);}
.status-shortlisted{color:#5b8ef0;background:rgba(91,142,240,0.15);}
.status-interview_scheduled{color:#2dd4a0;background:rgba(45,212,160,0.15);}
.status-rejected{color:#ff5c5c;background:rgba(255,92,92,0.15);}
.status-hired{color:#2dd4a0;background:rgba(45,212,160,0.2);}

.no-data{
  text-align:center;
  padding:40px;
  color:var(--muted);
}

/* MOBILE */
@media(max-width:768px){
  .nav-toggle{display:block;}

  .nav-links{
    display:none;
    position:absolute;
    top:70px;
    left:0;
    right:0;
    flex-direction:column;
    background:rgba(11,15,26,0.98);
    border-bottom:1px solid var(--border);
  }

  .nav-links a{
    padding:14px;
    text-align:center;
    border-top:1px solid var(--border);
  }

  .nav-links.show{display:flex;}

  .card{flex-direction:column;}
}
</style>
</head>

<body>

<nav>
  <a class="nav-logo" href="index.php">Job<span>Spark</span></a>

  <button class="nav-toggle" id="navToggle">
    <span></span>
  </button>

  <div class="nav-links" id="navLinks">
    <a href="dashboard.php">Dashboard</a>
    <a href="jobs.php">Jobs</a>
    <a href="edit-profile.php">Edit Profile</a>
    <a href="logout.php">Logout</a>
  </div>
</nav>

<div class="page">
  <h1>My Applications</h1>
  <p>Track your job applications easily</p>

  <div class="grid">

    <?php if (count($applications) === 0): ?>
      <div class="card no-data">
        <p>No applications found.</p>
      </div>
    <?php endif; ?>

    <?php foreach ($applications as $app): ?>
      <?php
        $status = in_array($app['status'], $allowedStatuses)
          ? $app['status']
          : 'pending';
      ?>

      <div class="card">
        <div class="info">
          <div class="title"><?= e($app['job_title']) ?></div>
          <div class="company">
            <?= e($app['job_company']) ?> • <?= e($app['job_location']) ?>
          </div>

          <div class="meta">
            <span>Applied: <?= date('d M Y', strtotime($app['created_at'])) ?></span>
            <span>Salary: <?= e($app['job_salary']) ?></span>

            <?php if (!empty($app['interview_date'])): ?>
              <span>Interview: <?= date('d M Y H:i', strtotime($app['interview_date'])) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <span class="status status-<?= e($status) ?>">
            <?= ucfirst(str_replace('_',' ', $status)) ?>
          </span>
        </div>
      </div>

    <?php endforeach; ?>

  </div>
</div>

<script>
const toggle = document.getElementById("navToggle");
const links = document.getElementById("navLinks");

toggle.addEventListener("click", () => {
  toggle.classList.toggle("active");
  links.classList.toggle("show");
});

document.addEventListener("click", (e) => {
  if (!e.target.closest("nav")) {
    toggle.classList.remove("active");
    links.classList.remove("show");
  }
});
</script>

</body>
</html>