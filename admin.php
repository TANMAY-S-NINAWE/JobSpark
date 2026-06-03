<?php
session_start();
require_once 'auth.php';
require_once 'db.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('Location: dashboard.php');
    exit();
}

$msg = $_GET['msg'] ?? '';
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

try {
    $stmt = $pdo->prepare("SELECT * FROM jobs ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$jobs = $stmt->fetchAll();
} catch (PDOException $e) {
    $jobs = $pdo->query("SELECT * FROM jobs ORDER BY id DESC ")->fetchAll();
}
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$totalPages = ceil($totalJobs / $limit);


$appLimit = 5;
$appPage = isset($_GET['app_page']) ? (int)$_GET['app_page'] : 1;
if ($appPage < 1) $appPage = 1;

$appOffset = ($appPage - 1) * $appLimit;
$appStmt = $pdo->prepare("
    SELECT a.*, j.title AS job_title, j.company AS job_company, 
           u.username AS user_name, u.email AS user_email
    FROM applications a
    LEFT JOIN jobs j ON a.job_id = j.id
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
    LIMIT :limit OFFSET :offset
");

$appStmt->bindValue(':limit', $appLimit, PDO::PARAM_INT);
$appStmt->bindValue(':offset', $appOffset, PDO::PARAM_INT);
$appStmt->execute();
$applications = $appStmt->fetchAll();

$totalApps = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$totalAppPages = ceil($totalApps / $appLimit);

$userLimit = 5;
$userPage = isset($_GET['user_page']) ? (int)$_GET['user_page'] : 1;
if ($userPage < 1) $userPage = 1;

$userOffset = ($userPage - 1) * $userLimit;

$userStmt = $pdo->prepare("
    SELECT id, username, email, phone, education, is_admin, created_at 
    FROM users 
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
");

$userStmt->bindValue(':limit', $userLimit, PDO::PARAM_INT);
$userStmt->bindValue(':offset', $userOffset, PDO::PARAM_INT);
$userStmt->execute();
$users = $userStmt->fetchAll();

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalUserPages = ceil($totalUsers / $userLimit);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel — JobSpark</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --bg:#0b0f1a; --surface:#131929; --card:#1a2235; --accent:#f4a623; --accent2:#e05c2a; --text:#e8eaf0; --muted:#8a93a8; --border:#2a3450; --green:#2dd4a0; --blue:#5b8ef0; --red:#ff5c5c; --radius:14px; }
    body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }
    header { position:sticky; top:0; background:rgba(11,15,26,0.95); border-bottom:1px solid var(--border); z-index:10; }
    nav { max-width:1300px; margin:0 auto; padding:0 2rem; height:68px; display:flex; align-items:center; justify-content:space-between; }
    .nav-logo { font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:900; color:var(--accent); text-decoration:none; }
    .nav-logo span { color:var(--text); }
    .nav-links { display:flex; align-items:center; gap:0.75rem; }
    .nav-links a { color:var(--muted); text-decoration:none; padding:0.55rem 0.95rem; border-radius:10px; transition:0.2s; }
    .nav-toggle { display: none; border: none; background: transparent; cursor: pointer; width: 42px; height: 42px; align-items: center; justify-content: center; padding: 0; }
    .nav-toggle span, .nav-toggle span::before, .nav-toggle span::after { display: block; width: 22px; height: 2px; background: var(--text); border-radius: 999px; position: relative; transition: transform 0.25s ease, opacity 0.25s ease; }
    .nav-toggle span::before, .nav-toggle span::after { content: ''; position: absolute; left: 0; }
    .nav-toggle span::before { top: -7px; }
    .nav-toggle span::after { top: 7px; }
    .nav-toggle.open span { background: transparent; }
    .nav-toggle.open span::before { transform: translateY(7px) rotate(45deg); }
    .nav-toggle.open span::after { transform: translateY(-7px) rotate(-45deg); }
    .nav-links { display:flex; align-items:center; gap:0.75rem; }
    .nav-links a:hover, .nav-links .active { background:var(--surface); color:var(--text); }
    .nav-links .btn-logout { border:1px solid rgba(255,92,92,0.4); color:#ff5c5c; }
    .page-title { max-width:1300px; margin:1.5rem auto 0; padding:0 2rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; }
    .page-title h1 { font-family:'Playfair Display',serif; font-size:2rem; }
    .message { max-width:1300px; margin:1rem auto; padding:0 2rem; }
    .message div { padding:1rem 1.2rem; border-radius:12px; background:rgba(45,212,160,0.12); border:1px solid rgba(45,212,160,0.25); color:var(--green); }
    .grid { max-width:1300px; margin:0 auto; padding:0 2rem 2rem; display:grid; gap:2rem; }
    .card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:1.5rem; }
    .section-title { display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem; }
    .section-title h2 { font-family:'Playfair Display',serif; font-size:1.2rem; }
    .small { font-size:0.9rem; color:var(--muted); }
    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:0.95rem 0.85rem; border-bottom:1px solid var(--border); text-align:left; font-size:0.9rem; color:var(--muted); }
    th { color:#fff; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.08em; }
    tr:hover td { background:rgba(244,166,35,0.06); }
    td strong { color:var(--text); }
    .status { padding:0.25rem 0.65rem; border-radius:999px; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; font-weight:700; }
    .status-open { background:rgba(45,212,160,0.12); color:var(--green); border:1px solid rgba(45,212,160,0.3); }
    .status-closed { background:rgba(255,92,92,0.12); color:var(--red); border:1px solid rgba(255,92,92,0.3); }
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:0.35rem; background:var(--accent); color:#0b0f1a; border:none; border-radius:10px; padding:0.6rem 0.95rem; font-weight:700; cursor:pointer; transition:0.2s; }
    .btn-secondary { background:var(--surface); color:var(--text); border:1px solid var(--border); }
    .btn-danger { background:var(--red); color:#fff; }
    .btn-small { font-size:0.82rem; padding:0.45rem 0.75rem; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .form-group { display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1rem; }
    .form-group label { font-size:0.8rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--muted); }
    .form-group input, .form-group textarea, .form-group select { width:100%; background:var(--surface); border:1px solid var(--border); border-radius:12px; color:var(--text); padding:0.85rem 1rem; font:inherit; }
    .form-group textarea { min-height:120px; resize:vertical; }
    .form-group select { appearance:none; }
    .footer { background:#0b0f1a; color:#8a93a8; padding:40px 20px 20px; border-top:1px solid #2a3450; }
    .footer-container { max-width:1300px; margin:auto; display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:20px; }
    .footer-col h3 { color:#fff; margin-bottom:12px; font-size:16px; }
    .footer-col ul { list-style:none; padding:0; }
    .footer-col ul li { margin-bottom:8px; }
    .footer-col ul li a { color:#8a93a8; text-decoration:none; font-size:14px; }
    .footer-col ul li a:hover { color:#f4a623; }
    @media (max-width: 900px) {
      .nav-toggle { display: flex; }
      .form-grid { grid-template-columns: 1fr; }
      nav { padding: 1rem; flex-wrap: wrap; justify-content: center; gap: 1rem; height: auto; }
      .nav-links { display: none; width: 100%; flex-direction: column; gap: 0.5rem; background: rgba(11,15,26,0.98); padding: 1rem; border-radius: 0 0 18px 18px; margin-top: 0.75rem; }
      .nav-links.open { display: flex; }
      .nav-links a { width: 100%; text-align: center; margin-left: 0; }
      .page-title { padding: 0 1rem; flex-direction: column; align-items: flex-start; }
      .grid { padding: 0 1rem 2rem; }
    }
    @media (max-width: 600px) {
      .nav-links a { flex: 1 1 100%; text-align: center; }
      .card { padding: 1.2rem; width: 44vh; }
      
    }
  </style>
</head>
<body>
<header>
  <nav>
    <a href="index.php" class="nav-logo">Job<span>Spark</span></a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation"><span></span></button>
    <div class="nav-links">
      <a href="admin.php" class="active">Dashboard</a>
      <a href="jobs.php">Browse Jobs</a>
      <a href="my-applications.php">My Applications</a>
      <a href="logout.php" class="btn btn-secondary btn-small">Logout</a>
    </div>
  </nav>
</header>
<div class="page-title">
  <div>
    <h1>Admin Control Center</h1>
    <p class="small">Manage jobs, review candidate applications, and control user roles.</p>
  </div>
</div>
<?php if ($msg): ?>
  <div class="message"><div><?= htmlspecialchars($msg) ?></div></div>
<?php endif; ?>
<div class="grid">
  <div class="card">
    <div class="section-title"><h2>Post a New Job</h2><span class="small">Add or close listings</span></div>
    <form action="admin_actions.php" method="POST" id="jobForm">
      <input type="hidden" name="action" value="add_job" id="jobAction">
      <input type="hidden" name="job_id" id="job_id" value="">
      <div class="form-grid">
        <div class="form-group"><label>Job Title</label><input type="text" name="title" id="job_title" required></div>
        <div class="form-group"><label>Company</label><input type="text" name="company" id="job_company" required></div>
        <div class="form-group"><label>Location</label><input type="text" name="location" id="job_location" value="India" required></div>
        <div class="form-group"><label>Salary</label><input type="text" name="salary" id="job_salary" placeholder="₹12,00,000" required></div>
      </div>
      <div class="form-group"><label>Description</label><textarea name="description" id="job_description" required></textarea></div>
      <div class="form-group"><label>Status</label><select name="status" id="job_status"><option value="open">Open</option><option value="closed">Closed</option></select></div>
      <div style="display:flex; gap:1rem; flex-wrap:wrap;"><button type="submit" class="btn">Save Job</button><button type="button" onclick="resetJobForm()" class="btn btn-secondary btn-small">New Job</button></div>
    </form>
  </div>
  <div class="card">
    <div class="section-title"><h2>Manage Jobs</h2><span class="small">Close or delete job postings</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Company</th><th>Salary</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($jobs as $job): ?>
          <tr>
            <td><strong><?php echo htmlspecialchars($job['title']); ?></strong><br>
<span class="small"><?php echo htmlspecialchars($job['location']); ?></span></td>
            <td><?= htmlspecialchars($job['company']) ?></td>
            <td class="salary-cell"><?= htmlspecialchars($job['salary']) ?></td>
            <?php $jobStatus = isset($job['status']) ? $job['status'] : 'open'; ?>
            <td><span class="status status-<?= $jobStatus === 'closed' ? 'closed' : 'open' ?>"><?= htmlspecialchars(ucfirst($jobStatus)) ?></span></td>
            <td>
             
              <form action="admin_actions.php" method="POST" style="display:inline-block; margin-left:0.4rem;">
                <input type="hidden" name="action" value="delete_job">
                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Delete this job?');">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        
      </table>
      <div style="display:flex; justify-content:space-between; margin-top:1rem; align-items:center;">
  
  <!-- Previous -->
  <?php if ($page > 1): ?>
    <a class="btn btn-secondary btn-small" href="?page=<?= $page - 1 ?>">
      ← Previous
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

  <!-- Page Info -->
  <span class="small">
    Page <?= $page ?> of <?= $totalPages ?>
  </span>

  <!-- Next -->
  <?php if ($page < $totalPages): ?>
    <a class="btn btn-secondary btn-small" href="?page=<?= $page + 1 ?>">
      Next →
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

</div>
    </div>
  </div>
  <div class="card">
    <div class="section-title"><h2>Candidate Applications</h2><span class="small">Review, shortlist, and schedule interviews</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Candidate</th><th>Job</th><th>Status</th><th>Interview</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if (count($applications) === 0): ?>
            <tr><td colspan="5" style="text-align:center; color:var(--muted);">No applications yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($applications as $app): ?>
          <tr>
            <td><strong><?= htmlspecialchars((string)($app['user_name'] ?: $app['name'] ?? '')) ?></strong><br><span class="small"><?= htmlspecialchars($app['user_email'] ?: $app['email']) ?></span></td>
            <td><strong><?= htmlspecialchars($app['job_title']) ?></strong><br><span class="small"><?= htmlspecialchars($app['job_company']) ?></span></td>
            <td>
              <form action="admin_actions.php" method="POST" style="display:grid; gap:0.5rem;">
                <input type="hidden" name="action" value="update_application">
                <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                <select name="status">
                  <?php foreach (['pending','shortlisted','interview_scheduled','rejected','hired'] as $status): ?>
                    <option value="<?= $status ?>" <?= $app['status'] === $status ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$status)) ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="datetime-local" name="interview_date" value="<?= $app['interview_date'] ? date('Y-m-d\TH:i', strtotime($app['interview_date'])) : '' ?>" placeholder="Interview date">
                <button type="submit" class="btn btn-small">Update</button>
              </form>
            </td>
            <td><span class="small"><?= $app['interview_date'] ? date('d M Y H:i', strtotime($app['interview_date'])) : 'Not scheduled' ?></span></td>
            <td>
              <form action="admin_actions.php" method="POST">
                <input type="hidden" name="action" value="delete_application">
                <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Remove this candidate from the job?');">Remove</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
<div style="display:flex; justify-content:space-between; margin-top:1rem; align-items:center;">

  <!-- Previous -->
  <?php if ($appPage > 1): ?>
    <a class="btn btn-secondary btn-small" href="?app_page=<?= $appPage - 1 ?>">
      ← Previous
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

  <!-- Page Info -->
  <span class="small">
    Page <?= $appPage ?> of <?= $totalAppPages ?>
  </span>

  <!-- Next -->
  <?php if ($appPage < $totalAppPages): ?>
    <a class="btn btn-secondary btn-small" href="?app_page=<?= $appPage + 1 ?>">
      Next →
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

</div>

    </div>
  </div>
  <div class="card">
    <div class="section-title"><h2>User & Role Management</h2><span class="small">Promote or revoke admin access</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>User</th><th>Contact</th><th>Role</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($users as $user): ?>
          <tr>
            <td><strong><?= htmlspecialchars($user['username']) ?></strong><br><span class="small"><?= htmlspecialchars($user['created_at']) ?></span></td>
            <td><span class="small"><?= htmlspecialchars($user['email']) ?></span><br><?= htmlspecialchars($user['phone'] ?: 'No phone') ?></td>
            <td><?= $user['is_admin'] ? 'Admin' : 'Candidate' ?></td>
            <td>
              <?php if ($user['id'] !== $_SESSION['user_id']): ?>
              <form action="admin_actions.php" method="POST" style="display:inline-block;">
                <input type="hidden" name="action" value="update_user_role">
                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                <input type="hidden" name="role" value="<?= $user['is_admin'] ? '0' : '1' ?>">
                <button type="submit" class="btn btn-small">Make <?= $user['is_admin'] ? 'Candidate' : 'Admin' ?></button>
              </form>
              <?php else: ?>
                <span class="small">Current user</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      
      <div style="display:flex; justify-content:space-between; margin-top:1rem; align-items:center;">

  <!-- Previous -->
  <?php if ($userPage > 1): ?>
    <a class="btn btn-secondary btn-small" href="?user_page=<?= $userPage - 1 ?>">
      ← Previous
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

  <!-- Page Info -->
  <span class="small">
    Page <?= $userPage ?> of <?= $totalUserPages ?>
  </span>

  <!-- Next -->
  <?php if ($userPage < $totalUserPages): ?>
    <a class="btn btn-secondary btn-small" href="?user_page=<?= $userPage + 1 ?>">
      Next →
    </a>
  <?php else: ?>
    <span></span>
  <?php endif; ?>

</div>

    </div>
  </div>
</div>
<footer class="footer">
  <div class="footer-container">
    <div class="footer-col"><h3>JobSpark</h3><p>Admin panel for managing postings and candidate workflows.</p></div>
    <div class="footer-col"><h3>Links</h3><ul><li><a href="jobs.php">Jobs</a></li><li><a href="dashboard.php">Dashboard</a></li><li><a href="my-applications.php">Applications</a></li></ul></div>
  </div>
</footer>
<script>
function editJob(id, title, company, location, salary, description, status) {
  document.getElementById('jobAction').value = 'update_job';
  document.getElementById('job_id').value = id;
  document.getElementById('job_title').value = title;
  document.getElementById('job_company').value = company;
  document.getElementById('job_location').value = location;
  document.getElementById('job_salary').value = salary;
  document.getElementById('job_description').value = description;
  document.getElementById('job_status').value = status;
}
function resetJobForm() {
  document.getElementById('jobAction').value = 'add_job';
  document.getElementById('job_id').value = '';
  document.getElementById('jobForm').reset();
}
function initMobileNav() {
  const toggle = document.querySelector('.nav-toggle');
  const links = document.querySelector('.nav-links');
  if (!toggle || !links) return;
  toggle.addEventListener('click', () => {
    toggle.classList.toggle('open');
    links.classList.toggle('open');
  });
}
initMobileNav();
</script>
</body>
</html>
