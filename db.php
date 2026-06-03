<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host   = "localhost";
$dbname = "job_portal";
$user   = "root";
$pass   = ""; // empty password in XAMPP

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // ❌ REMOVED: echo "✅ Database connected!"; ← This was breaking everything

} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
?>