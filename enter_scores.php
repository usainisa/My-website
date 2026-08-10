<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('lecturer');

$courseCode = $_GET['course'] ?? ($_POST['course_code'] ?? '');

// --- Enforce that this lecturer owns this course (Section 4.18: role restriction) ---
$stmt = $pdo->prepare("SELECT * FROM courses WHERE course_code = :code AND lecturer_id = :lid");
$stmt->execute([':code' => $courseCode, ':lid' => current_user_id()]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(403);
    die("Access denied: this course is not assigned to you.");
}

$message = '';

// --- Save/update a score (Section 4.13: triggers GPA recomputation on view) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reg_id'])) {
    $score = $_POST['score'];

    // Section 4.10: Input validation — numeric-only, capped 0-100
    if (!is_numeric($score) || $score < 0 || $score > 100) {
        $message = "Score must be a number between 0 and 100.";
    } else {
        save_result($pdo, (int)$_POST['reg_id'], (float)$score);
        $message = "Score saved.";
    }
}

// Students registered for this course
$stmt = $pdo->prepare("
    SELECT reg.reg_id, reg.student_id, s.full_name, reg.semester, r.score
    FROM registrations reg
    JOIN students s ON s.student_id = reg.student_id
    LEFT JOIN results r ON r.reg_id = reg.reg_id
    WHERE reg.course_code = :code
    ORDER BY s.full_name
");
$stmt->execute([':code' => $courseCode]);
$registrations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Scores — <?= e($course['course_code']) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>Enter Scores — <?= e($course['course_code'] . ': ' . $course['course_title']) ?></span>
        <a href="/logout.php">Log out</a>
    </div>
    <div class="container">
        <div class="nav-links">
            <a href="/lecturer/dashboard.php">&larr; Back to My Courses</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>

        <table class="data">
            <tr><th>Student</th><th>Semester</th><th>Current Score</th><th>Update Score</th></tr>
            <?php foreach ($registrations as $r): ?>
                <tr>
                    <td><?= e($r['full_name']) ?> (<?= e($r['student_id']) ?>)</td>
                    <td><?= e($r['semester']) ?></td>
                    <td><?= $r['score'] !== null ? e((string)$r['score']) : '—' ?></td>
                    <td>
                        <form method="post" style="display:flex; gap:6px;">
                            <input type="hidden" name="reg_id" value="<?= (int)$r['reg_id'] ?>">
                            <input type="number" name="score" min="0" max="100" step="0.01"
                                   value="<?= e((string)($r['score'] ?? '')) ?>" required>
                            <button type="submit">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$registrations): ?>
                <tr><td colspan="4">No students registered for this course yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
