<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email && $password) {

        // ✅ Fetch user with optional is_admin support
        $hasAdminColumn = false;
        try {
            $check = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
            $hasAdminColumn = (bool)$check->fetch();
        } catch (Exception $e) {
            $hasAdminColumn = false;
        }

        if ($hasAdminColumn) {
            $stmt = $pdo->prepare('SELECT id, username, email, password, is_admin FROM users WHERE email = ?');
        } else {
            $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE email = ?');
        }
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['is_admin'] = $user['is_admin'] ?? 0; // ✅ IMPORTANT

            // 🔀 Redirect based on role
            if ($user['is_admin'] == 1) {
                header("Location: admin.php"); // ✅ ADMIN PANEL
            } else {
                header("Location: dashboard.php"); // ✅ USER DASHBOARD
            }

            exit();

        } else {
            header("Location: login1.php?error=invalid");
            exit();
        }

    } else {
        header("Location: login1.php?error=empty");
        exit();
    }

} else {
    header("Location: login1.php");
    exit();
}
?>