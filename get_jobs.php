<?php
require_once 'db.php';

header('Content-Type: application/json');

try {
    try {
        $stmt = $pdo->query("SELECT * FROM jobs WHERE status = 'open' ORDER BY id DESC");
    } catch (PDOException $e) {
        $stmt = $pdo->query("SELECT * FROM jobs ORDER BY id DESC");
    }
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($jobs);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>

