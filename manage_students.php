<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';
require_role('admin');

$message = '';

// --- Add a new student (Section 4.10: input validation) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $id    = trim($_POST['student_id'] ?? '');
    $name  = trim($_POST['full_name'] ?? '');
    $dept  = trim($_POST['department'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($id === '' || $name === '' || $email === '' || $pass === '') {
        $message = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO students (student_id, full_name, department, level, email, password)
            VALUES (:id, :name, :dept, :level, :email, :password)
        ");
        try {
            $stmt->execute([
                ':id'       => $id,
                ':name'     => $name,
                ':dept'     => $dept,
                ':level'    => $level,
                ':email'    => $email,
                ':password' => password_hash($pass, PASSWORD_BCRYPT),
            ]);
            $message = "Student added successfully.";
        } catch (PDOException $e) {
            $message = "Could not add student (ID or email may already exist).";
        }
    }
}

// --- Delete a student ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = :id");
    $stmt->execute([':id' => $_POST['student_id']]);
    $message = "Student removed.";
}

$students = $pdo->query("SELECT * FROM students ORDER BY full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="topbar">
        <span>Admin — Manage Students</span>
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

        <h2>Students</h2>
        <table class="data">
            <tr><th>ID</th><th>Name</th><th>Department</th><th>Level</th><th>Email</th><th></th></tr>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= e($s['student_id']) ?></td>
                    <td><?= e($s['full_name']) ?></td>
                    <td><?= e($s['department']) ?></td>
                    <td><?= e($s['level']) ?></td>
                    <td><?= e($s['email']) ?></td>
                    <td>
                        <form method="post" style="display:inline" onsubmit="return confirm('Remove this student?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="student_id" value="<?= e($s['student_id']) ?>">
                            <button type="submit">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <form class="inline" method="post">
            <h2>Add Student</h2>
            <input type="hidden" name="action" value="add">
            <label>Student ID</label>
            <input type="text" name="student_id" required>
            <label>Full Name</label>
            <input type="text" name="full_name" required>
            <label>Department</label>
            <input type="text" name="department" value="Computer Science and Technology" required>
            <label>Level</label>
            <input type="text" name="level" placeholder="e.g. ND1, ND2" required>
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Add Student</button>
        </form>
    </div>
</body>
</html>
