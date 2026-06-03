<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['is_admin'] ?? 0) != 1) {
    header('Location: login1.php');
    exit();
}

$action = $_POST['action'] ?? '';
$redirect = 'admin.php';
$message = '';

$hasStatus = function () use ($pdo) {
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM jobs LIKE 'status'");
        return (bool)$stmt->fetch();
    } catch (Exception $e) {
        return false;
    }
};

try {
    switch ($action) {
        case 'add_job':
            $title = trim($_POST['title'] ?? '');
            $company = trim($_POST['company'] ?? '');
            $location = trim($_POST['location'] ?? 'India');
            $salary = trim($_POST['salary'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $status = in_array($_POST['status'] ?? 'open', ['open', 'closed']) ? $_POST['status'] : 'open';
            $hasStatusColumn = $hasStatus();

            if ($title && $company && $salary && $description) {
                if ($hasStatusColumn) {
                    $stmt = $pdo->prepare('INSERT INTO jobs (title, company, location, salary, description, status) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$title, $company, $location, $salary, $description, $status]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO jobs (title, company, location, salary, description) VALUES (?, ?, ?, ?, ?)');
                    $stmt->execute([$title, $company, $location, $salary, $description]);
                }
                $message = 'Job posted successfully.';
            } else {
                $message = 'Please fill all required job fields.';
            }
            break;
        case 'update_job':
            $job_id = (int)($_POST['job_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $company = trim($_POST['company'] ?? '');
            $location = trim($_POST['location'] ?? 'India');
            $salary = trim($_POST['salary'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $status = in_array($_POST['status'] ?? 'open', ['open', 'closed']) ? $_POST['status'] : 'open';
            $hasStatusColumn = $hasStatus();

            if ($job_id && $title && $company && $salary && $description) {
                if ($hasStatusColumn) {
                    $stmt = $pdo->prepare('UPDATE jobs SET title=?, company=?, location=?, salary=?, description=?, status=? WHERE id=?');
                    $stmt->execute([$title, $company, $location, $salary, $description, $status, $job_id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE jobs SET title=?, company=?, location=?, salary=?, description=? WHERE id=?');
                    $stmt->execute([$title, $company, $location, $salary, $description, $job_id]);
                }
                $message = 'Job updated successfully.';
            } else {
                $message = 'Please fill all required job fields.';
            }
            break;
        case 'delete_job':
            $job_id = (int)($_POST['job_id'] ?? 0);
            if ($job_id) {
                $stmt = $pdo->prepare('DELETE FROM jobs WHERE id=?');
                $stmt->execute([$job_id]);
                $message = 'Job deleted successfully.';
            }
            break;
        case 'update_application':
            $application_id = (int)($_POST['application_id'] ?? 0);
            $status = in_array($_POST['status'] ?? 'pending', ['pending','shortlisted','interview_scheduled','rejected','hired']) ? $_POST['status'] : 'pending';
            $interview_date = trim($_POST['interview_date'] ?? '');
            if ($application_id) {
                $stmt = $pdo->prepare('UPDATE applications SET status=?, interview_date=? WHERE id=?');
                $stmt->execute([$status, $interview_date ?: null, $application_id]);
                $message = 'Application updated.';
            }
            break;
        case 'delete_application':
            $application_id = (int)($_POST['application_id'] ?? 0);
            if ($application_id) {
                $stmt = $pdo->prepare('DELETE FROM applications WHERE id=?');
                $stmt->execute([$application_id]);
                $message = 'Application removed.';
            }
            break;
        case 'update_user_role':
            $user_id = (int)($_POST['user_id'] ?? 0);
            $role = (int)($_POST['role'] ?? 0);
            if ($user_id && $user_id !== $_SESSION['user_id']) {
                $stmt = $pdo->prepare('UPDATE users SET is_admin=? WHERE id=?');
                $stmt->execute([$role ? 1 : 0, $user_id]);
                $message = 'User role updated.';
            } else {
                $message = 'Cannot change your own role.';
            }
            break;
        default:
            $message = 'Invalid action.';
    }
} catch (Exception $e) {
    $message = 'Error: ' . $e->getMessage();
}

header('Location: ' . $redirect . '?msg=' . urlencode($message));
exit();
