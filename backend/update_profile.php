<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit();
}

$name = $_POST['username'];
$email = $_POST['email'];
$education = $_POST['education'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
  UPDATE users 
  SET username=?, email=?, education=? 
  WHERE id=?
");

$stmt->execute([$name, $email, $education, $user_id]);

// Update session also
$_SESSION['email'] = $email;

header("Location: ../frontend/dashboard.php?updated=success");
exit();
?>