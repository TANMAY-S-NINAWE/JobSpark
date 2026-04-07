<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html?error=login_required");
    exit();
}

$user_id = $_SESSION['user_id'];
$email   = $_SESSION['email'];
$job_id  = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

if ($job_id <= 0) {
    die("Invalid job ID");
}

// Fetch user name from users table
$stmt = $pdo->prepare("SELECT username FROM users WHERE id=?");
$stmt->execute([$user_id]);
$userData = $stmt->fetch();
$name = $userData['username'] ?? 'User';

// Prevent duplicate applications for this user
$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE job_id=? AND user_id=?");
$stmt->execute([$job_id, $user_id]);

if ($stmt->fetchColumn() > 0) {
    header("Location: ../frontend/jobs.php?applied=already");
    exit();
}

// Insert application
$stmt = $pdo->prepare("
  INSERT INTO applications (job_id, user_id, name, email)
  VALUES (?, ?, ?, ?)
");
$stmt->execute([$job_id, $user_id, $name, $email]);

header("Location: ../frontend/jobs.php?applied=success");
exit();
?>