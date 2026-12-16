
<?php
session_start();

// Remove student session information
unset(
    $_SESSION['student_id'],
    $_SESSION['student_name'],
    $_SESSION['student_email'],
    $_SESSION['csrf_token'],
    $_SESSION['login_csrf']
);

// Regenerate the session ID
session_regenerate_id(true);

// If no administrator is logged in, destroy the session
if (!isset($_SESSION['admin_id'])) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]);
    }

    session_destroy();
}

header("Location: login.php");
exit();
?>
