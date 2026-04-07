<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $company = $_POST['company'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    if ($title && $description && $company && $contact_email && $phone && $address) {
        $stmt = $pdo->prepare('INSERT INTO jobs (title, description, company,contact_email,phone,address) VALUES (?, ?, ?)');
        $stmt->execute([$title, $description, $company,$contact_email,$phone,$address]);
        header("Location: ../frontend/index.html?success=job_posted");
exit();
    } else {
        http_response_code(400);
        echo 'Title, description, and company are required.';
    }
} else {
    http_response_code(405);
    echo 'Method not allowed.';
} ?>
