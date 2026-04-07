<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');

$email = $_SESSION['email'] ?? '';

// Total jobs
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();

// Total applications (based on email)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE email = ?");
$stmt->execute([$email]);
$totalApps = $stmt->fetchColumn();

echo json_encode([
    "jobs" => $totalJobs,
    "applications" => $totalApps
]);
?>