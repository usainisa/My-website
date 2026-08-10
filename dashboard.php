<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('student');

$studentId = current_user_id();

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :id");
$stmt->execute([':id' => $studentId]);
$student = $stmt->fetch();

$cgpa = compute_cgpa($pdo, $studentId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>Welcome, <?= e($student['full_name']) ?></span>
        <a href="/logout.php">Log out</a>
    </div>
    <div class="container">
        <div class="nav-links">
            <a href="/student/dashboard.php">Dashboard</a>
            <a href="/student/view_results.php">View Courses &amp; Results</a>
        </div>

        <h2>My Profile</h2>
        <table class="data">
            <tr><th>Student ID</th><td><?= e($student['student_id']) ?></td></tr>
            <tr><th>Department</th><td><?= e($student['department']) ?></td></tr>
            <tr><th>Level</th><td><?= e($student['level']) ?></td></tr>
            <tr><th>CGPA</th><td><?= $cgpa !== null ? e((string)$cgpa) : 'No results recorded yet' ?></td></tr>
        </table>
    </div>
</body>
</html>
