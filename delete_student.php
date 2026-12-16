
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin/login.php");
    exit();
}

require_once __DIR__ . '/includes/db.php';

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: students.php");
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
    die("Invalid request. Please return to the students page and try again.");
}

// Validate student ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: students.php");
    exit();
}

try {

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: students.php");
    exit();

} catch (PDOException $e) {

    error_log("Student deletion error: " . $e->getMessage());

    die("Unable to delete this student. The student may have associated registrations or results.");
}
