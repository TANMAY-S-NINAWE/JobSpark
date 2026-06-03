<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $education = trim($_POST['education'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $email && $password) {
        try {

                   $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->execute([$email]);

        if ($checkStmt->fetch()) {
            header('Location: register1.php?error=email_exists');
            exit();
        }



            $hash = password_hash($password, PASSWORD_DEFAULT);

            $columns = ['username', 'email', 'password'];
            $placeholders = ['?', '?', '?'];
            $values = [$username, $email, $hash];

            try {
                $hasPhone = (bool)$pdo->query("SHOW COLUMNS FROM users LIKE 'phone'")->fetch();
            } catch (Exception $e) {
                $hasPhone = false;
            }

            try {
                $hasEducation = (bool)$pdo->query("SHOW COLUMNS FROM users LIKE 'education'")->fetch();
            } catch (Exception $e) {
                $hasEducation = false;
            }

            if ($hasPhone) {
                array_unshift($columns, 'phone');
                array_unshift($placeholders, '?');
                array_unshift($values, $phone);
            }
            if ($hasEducation) {
                array_unshift($columns, 'education');
                array_unshift($placeholders, '?');
                array_unshift($values, $education);
            }

            $sql = 'INSERT INTO users (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);

            header('Location: login1.php?registered=true');
            exit();

        } catch (PDOException $e) {
            http_response_code(500);
            echo '❌ Database error: ' . $e->getMessage();
        }
    } else {
        http_response_code(400);
        echo '❌ All fields (username, email, password) are required.';
    }

} else {
    http_response_code(405);
    echo '❌ Method not allowed. Use POST.';
}
?>