<?php
/**
 * Authentication Module (Section 4.4).
 * Single login form for Admin, Lecturer, and Student — the role
 * dropdown determines which table is checked, matching the
 * role-based access model described in Section 2.9 / 4.12.
 */
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';
session_start();

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
if (isset($_GET['denied'])) {
    $error = "Please log in to continue.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = $_POST['role'] ?? '';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $tableMap = [
        'admin'    => ['table' => 'admins',    'id' => 'admin_id'],
        'lecturer' => ['table' => 'lecturers', 'id' => 'lecturer_id'],
        'student'  => ['table' => 'students',  'id' => 'student_id'],
    ];

    if (!isset($tableMap[$role]) || $email === '' || $password === '') {
        $error = "Please select a role and enter valid credentials.";
    } else {
        $t = $tableMap[$role];
        $stmt = $pdo->prepare("SELECT * FROM {$t['table']} WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = $user[$t['id']];
            $_SESSION['role']          = $role;
            $_SESSION['full_name']     = $user['full_name'];
            $_SESSION['last_activity'] = time();

            header("Location: /{$role}/dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Student Records and Result Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <h1>Student Records &amp; Result Management System</h1>
        <p class="subtitle">Federal Polytechnic Kabo — Dept. of Computer Science and Technology</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/login.php">
            <label for="role">Login as</label>
            <select name="role" id="role" required>
                <option value="">-- Select role --</option>
                <option value="admin">Administrator</option>
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Log In</button>
        </form>
    </div>
</body>
</html>
