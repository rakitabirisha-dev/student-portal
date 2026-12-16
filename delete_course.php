
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin/login.php");
    exit();
}

require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Invalid request method.");
}

$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) ||
    empty($_SESSION['admin_csrf']) ||
    !hash_equals($_SESSION['admin_csrf'], $token)) {

    http_response_code(403);
    die("Invalid security token. Please return to the courses page and try again.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid course ID.");
}

try {
    $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: courses.php");
    exit();

} catch (PDOException $e) {
    error_log("Delete course error: " . $e->getMessage());

    die("Unable to delete this course. It may be linked to student registrations or results.");
}
?>
