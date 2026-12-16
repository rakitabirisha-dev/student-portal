
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin/login.php");
    exit();
}

require_once __DIR__ . '/includes/db.php';

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid course ID.");
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_course'])) {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['admin_csrf'], $token)) {

        $message = "Invalid request. Please refresh the page.";

    } else {

        $code = trim($_POST['course_code'] ?? '');
        $name = trim($_POST['course_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($code === '' || $name === '') {
            $message = "Course code and course name are required.";
        } else {
            try {
                $sql = "UPDATE courses
                        SET course_code = ?,
                            course_name = ?,
                            description = ?
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);
                $stmt->execute([$code, $name, $description, $id]);

                header("Location: courses.php");
                exit();

            } catch (PDOException $e) {
                error_log("Edit course error: " . $e->getMessage());
                $message = "Unable to update course. Check whether the course code already exists.";
            }
        }
    }

    // Preserve submitted values when validation fails.
    $course['course_code'] = $code;
    $course['course_name'] = $name;
    $course['description'] = $description;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Course</h2>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Course Code</label>
        <input
            type="text"
            name="course_code"
            value="<?= htmlspecialchars($course['course_code'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Course Name</label>
        <input
            type="text"
            name="course_name"
            value="<?= htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($course['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <button type="submit" name="update_course">Update Course</button>

    </form>

    <br>

    <a href="courses.php">Back to Courses</a>

</div>

</body>
</html>
s