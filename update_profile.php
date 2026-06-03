<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login1.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$education = trim($_POST['education'] ?? '');
$user_id = $_SESSION['user_id'];

$columns = ['username' => $username, 'email' => $email];
try {
    if ($pdo->query("SHOW COLUMNS FROM users LIKE 'phone'")->fetch()) {
        $columns['phone'] = $phone;
    }
} catch (Exception $e) {
}
try {
    if ($pdo->query("SHOW COLUMNS FROM users LIKE 'education'")->fetch()) {
        $columns['education'] = $education;
    }
} catch (Exception $e) {
}

$setParts = [];
$values = [];
foreach ($columns as $column => $value) {
    $setParts[] = "$column=?";
    $values[] = $value;
}
$values[] = $user_id;

$stmt = $pdo->prepare("UPDATE users SET " . implode(', ', $setParts) . " WHERE id=?");
$stmt->execute($values);

// Update session also
$_SESSION['email'] = $email;
$_SESSION['username'] = $username;

header("Location: dashboard.php?updated=success");
exit();
?>