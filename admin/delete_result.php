
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: results.php");
    exit();
}

// Verify CSRF token
$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['admin_csrf']) ||
    !hash_equals($_SESSION['admin_csrf'], $token)
) {
    http_response_code(403);
    die("Invalid request. Please return to the results page and try again.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: results.php");
    exit();
}

try {
    $stmt = $conn->prepare("DELETE FROM results WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: results.php");
    exit();

} catch (PDOException $e) {
    error_log("Delete result error: " . $e->getMessage());
    die("Unable to delete this result. Please try again.");
}
