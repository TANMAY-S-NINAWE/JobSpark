<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email && $password) {

        // ✅ Fetch user
        $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            // 🔐 VERY IMPORTANT (security)
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../frontend/dashboard.php");
            exit();
        } else {
            header("Location: ../frontend/login.html?error=invalid");
            exit();
        }

    } else {
        header("Location: ../frontend/login.html?error=empty");
        exit();
    }

} else {
    header("Location: ../frontend/login.html");
    exit();
}
?>