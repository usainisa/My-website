<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $code   = trim($_POST['course_code'] ?? '');
    $title  = trim($_POST['course_title'] ?? '');
    $units  = (int)($_POST['credit_unit'] ?? 0);
    $lect   = $_POST['lecturer_id'] ?: null;

    if ($code === '' || $title === '' || $units <= 0) {
        $message = "Please provide a valid course code, title, and credit unit.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO courses (course_code, course_title, credit_unit, lecturer_id)
            VALUES (:code, :title, :units, :lect)
        ");
        try {
            $stmt->execute([':code' => $code, ':title' => $title, ':units' => $units, ':lect' => $lect]);
            $message = "Course added successfully.";
        } catch (PDOException $e) {
            $message = "Could not add course (code may already exist).";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'assign') {
    $stmt = $pdo->prepare("UPDATE courses SET lecturer_id = :lect WHERE course_code = :code");
    $stmt->execute([':lect' => $_POST['lecturer_id'] ?: null, ':code' => $_POST['course_code']]);
    $message = "Lecturer assignment updated.";
}

$courses   = $pdo->query("
    SELECT c.*, l.full_name AS lecturer_name
    FROM courses c LEFT JOIN lecturers l ON l.lecturer_id = c.lecturer_id
    ORDER BY c.course_code
")->fetchAll();
$lecturers = $pdo->query("SELECT * FROM lecturers ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>Admin — Manage Courses</span>
        <a href="/logout.php">Log out</a>
    </div>
    <div class="container">
        <div class="nav-links">
            <a href="/admin/dashboard.php">Dashboard</a>
            <a href="/admin/manage_students.php">Manage Students</a>
            <a href="/admin/manage_courses.php">Manage Courses</a>
            <a href="/admin/reports.php">Reports</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>

        <h2>Courses</h2>
        <table class="data">
            <tr><th>Code</th><th>Title</th><th>Units</th><th>Lecturer</th><th>Reassign</th></tr>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= e($c['course_code']) ?></td>
                    <td><?= e($c['course_title']) ?></td>
                    <td><?= (int)$c['credit_unit'] ?></td>
                    <td><?= e($c['lecturer_name'] ?? '— unassigned —') ?></td>
                    <td>
                        <form method="post" style="display:flex; gap:6px;">
                            <input type="hidden" name="action" value="assign">
                            <input type="hidden" name="course_code" value="<?= e($c['course_code']) ?>">
                            <select name="lecturer_id">
                                <option value="">-- none --</option>
                                <?php foreach ($lecturers as $l): ?>
                                    <option value="<?= e($l['lecturer_id']) ?>" <?= $l['lecturer_id'] === $c['lecturer_id'] ? 'selected' : '' ?>>
                                        <?= e($l['full_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <form class="inline" method="post">
            <h2>Add Course</h2>
            <input type="hidden" name="action" value="add">
            <label>Course Code</label>
            <input type="text" name="course_code" required>
            <label>Course Title</label>
            <input type="text" name="course_title" required>
            <label>Credit Unit</label>
            <input type="number" name="credit_unit" min="1" max="6" required>
            <label>Assign Lecturer (optional)</label>
            <select name="lecturer_id">
                <option value="">-- none --</option>
                <?php foreach ($lecturers as $l): ?>
                    <option value="<?= e($l['lecturer_id']) ?>"><?= e($l['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Add Course</button>
        </form>
    </div>
</body>
</html>
