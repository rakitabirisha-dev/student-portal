
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

// Generate a CSRF token if one does not exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: courses.php");
    exit();
}

// Verify CSRF token
$submittedToken = $_POST['csrf_token'] ?? '';

if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
    die("Invalid request. Please return to the courses page and try again.");
}

$student_id = (int) $_SESSION["student_id"];
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

if (!$course_id || $course_id <= 0) {
    header("Location: courses.php?status=invalid");
    exit();
}

try {
    // Confirm that the selected course exists
    $check = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $check->execute([$course_id]);

    if (!$check->fetch()) {
        header("Location: courses.php?status=invalid");
        exit();
    }

    $sql = "INSERT INTO registrations (student_id, course_id)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$student_id, $course_id]);

    header("Location: courses.php?status=success");
    exit();

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        header("Location: courses.php?status=duplicate");
        exit();
    }

    error_log($e->getMessage());
    die("Registration failed. Please try again.");
}
?>
