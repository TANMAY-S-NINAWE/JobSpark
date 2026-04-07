<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $email && $password) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, $hash]);

            // ✅ Redirect with success message in URL
            header('Location: ../frontend/login.html?registered=true');
            exit();

        } catch (PDOException $e) {
            http_response_code(500);
            echo '❌ Database error: ' . $e->getMessage();
        }
    } else {
        http_response_code(400);
        echo '❌ All fields (username, phone, email, password) are required.';
    }

} else {
    http_response_code(405);
    echo '❌ Method not allowed. Use POST.';
}
?>