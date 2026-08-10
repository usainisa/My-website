<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('student');

$studentId = current_user_id();

// Section 4.18: query is scoped to the logged-in student's own ID only —
// a student can never view another student's results.
$stmt = $pdo->prepare("
    SELECT reg.reg_id, reg.semester, c.course_code, c.course_title, c.credit_unit,
           r.score, r.grade, r.grade_point
    FROM registrations reg
    JOIN courses c ON c.course_code = reg.course_code
    LEFT JOIN results r ON r.reg_id = reg.reg_id
    WHERE reg.student_id = :id
    ORDER BY reg.semester, c.course_code
");
$stmt->execute([':id' => $studentId]);
$rows = $stmt->fetchAll();

// Group by semester and compute per-semester GPA (Section 4.13)
$bySemester = [];
foreach ($rows as $r) {
    $bySemester[$r['semester']][] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Results</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>My Courses &amp; Results</span>
        <a href="/logout.php">Log out</a>
    </div>
    <div class="container">
        <div class="nav-links">
            <a href="/student/dashboard.php">&larr; Back to Dashboard</a>
        </div>

        <?php foreach ($bySemester as $semester => $courses): ?>
            <h2><?= e($semester) ?></h2>
            <table class="data">
                <tr><th>Course</th><th>Units</th><th>Score</th><th>Grade</th></tr>
                <?php foreach ($courses as $c): ?>
                    <tr>
                        <td><?= e($c['course_code'] . ' — ' . $c['course_title']) ?></td>
                        <td><?= (int)$c['credit_unit'] ?></td>
                        <td><?= $c['score'] !== null ? e((string)$c['score']) : 'Pending' ?></td>
                        <td><?= e($c['grade'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p><strong>Semester GPA:</strong>
                <?php $gpa = compute_semester_gpa($pdo, $studentId, $semester); ?>
                <?= $gpa !== null ? e((string)$gpa) : 'Not yet computed' ?>
            </p>
        <?php endforeach; ?>

        <?php if (!$rows): ?>
            <p>You have no registered courses yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
