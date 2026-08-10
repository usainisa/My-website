<?php
/**
 * Authentication Module (Section 4.4).
 * Handles session start, login checks, role-based access control
 * (Section 4.18), and session timeout after inactivity.
 */

session_start();

// Section 4.18: session timeout after inactivity (20 minutes)
$TIMEOUT_SECONDS = 20 * 60;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $TIMEOUT_SECONDS)) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['login_error'] = "Your session expired due to inactivity. Please log in again.";
    header("Location: /login.php");
    exit;
}
$_SESSION['last_activity'] = time();

/**
 * Require that a user is logged in with a specific role.
 * Redirects to the login page (with an access-denied message) if not.
 */
function require_role(string $role): void
{
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== $role) {
        session_unset();
        session_destroy();
        header("Location: /login.php?denied=1");
        exit;
    }
}

function current_user_id(): ?string
{
    return $_SESSION['user_id'] ?? null;
}

function current_user_name(): string
{
    return $_SESSION['full_name'] ?? '';
}
