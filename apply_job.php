<?php
session_start();
require_once 'db.php';

// 🚫 Not logged in → redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

// Validate job ID
if (!isset($_GET['job_id']) || !is_numeric($_GET['job_id'])) {
    die("Invalid job ID");
}

$user_id = $_SESSION['user_id'];
$job_id = (int) $_GET['job_id'];

// Prevent duplicate applications
$stmt = $pdo->prepare("SELECT id FROM applications WHERE user_id = ? AND job_id = ?");
$stmt->execute([$user_id, $job_id]);

if ($stmt->rowCount() > 0) {
    header("Location: jobs.php?status=already_applied");
    exit();
}

// Insert application
$stmt = $pdo->prepare("INSERT INTO applications (user_id, job_id) VALUES (?, ?)");
$stmt->execute([$user_id, $job_id]);

// ✅ Redirect with success flag
header("Location: jobs.php?status=applied");
exit();