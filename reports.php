<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('admin');

// Class-list / result-summary report (Section 4.11: Output Design)
$rows = $pdo->query("
    SELECT s.student_id, s.full_name, c.course_code, c.course_title,
           r.score, r.grade, reg.semester
    FROM registrations reg
    JOIN students s ON s.student_id = reg.student_id
    JOIN courses  c ON c.course_code = reg.course_code
    LEFT JOIN results r ON r.reg_id = reg.reg_id
    ORDER BY s.full_name, reg.semester, c.course_code
")->fetchAll();

// CGPA per student (Section 4.13 algorithm, reused via functions.php)
$studentIds = $pdo->query("SELECT student_id, full_name FROM students ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>Admin — Reports</span>
        <a href="/logout.php">Log out</a>
    </div>
    <div class="container">
        <div class="nav-links">
            <a href="/admin/dashboard.php">Dashboard</a>
            <a href="/admin/manage_students.php">Manage Students</a>
            <a href="/admin/manage_courses.php">Manage Courses</a>
            <a href="/admin/reports.php">Reports</a>
        </div>

        <h2>Class List / Result Summary</h2>
        <table class="data">
            <tr><th>Student ID</th><th>Name</th><th>Semester</th><th>Course</th><th>Score</th><th>Grade</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['student_id']) ?></td>
                    <td><?= e($r['full_name']) ?></td>
                    <td><?= e($r['semester']) ?></td>
                    <td><?= e($r['course_code'] . ' — ' . $r['course_title']) ?></td>
                    <td><?= $r['score'] !== null ? e((string)$r['score']) : '—' ?></td>
                    <td><?= e($r['grade'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h2>CGPA Summary</h2>
        <table class="data">
            <tr><th>Student ID</th><th>Name</th><th>CGPA</th></tr>
            <?php foreach ($studentIds as $s): ?>
                <?php $cgpa = compute_cgpa($pdo, $s['student_id']); ?>
                <tr>
                    <td><?= e($s['student_id']) ?></td>
                    <td><?= e($s['full_name']) ?></td>
                    <td><?= $cgpa !== null ? e((string)$cgpa) : 'No results yet' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
