<?php
require_once 'db.php';
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $company = $_POST['company'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $salary = $_POST['salary'] ?? '';
    $address = $_POST['address'] ?? '';
    $job_type = $_POST['job_type'] ?? '';
    $experience= $_POST['experience'] ?? '';
    $requirements= $_POST['requirements'] ?? '';

    if ($title && $description && $company && $contact_email) {
        $stmt = $pdo->prepare(
            'INSERT INTO jobs (title, description, company, contact_email, salary , phone, address, job_type, experience ,requirements) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ? )'
        );

        $stmt->execute([$title, $description, $company, $contact_email, $salary , $phone, $address, $job_type, $experience , $requirements]);

        header("Location: index.php?success=job_posted");
        exit();
    } else {
        http_response_code(400);
        echo 'Required fields missing.';
    }
} else {
    http_response_code(405);
    echo 'Method not allowed.';
}
?>



