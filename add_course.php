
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

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {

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
                $sql = "INSERT INTO courses
                        (course_code, course_name, description)
                        VALUES (:code, :name, :description)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    'code' => $code,
                    'name' => $name,
                    'description' => $description
                ]);

                header("Location: courses.php");
                exit();

            } catch (PDOException $e) {
                error_log("Add course error: " . $e->getMessage());
                $message = "Unable to add course. The course code may already exist.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Add New Course</h2>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Course Code</label>
        <input type="text" name="course_code" required>

        <label>Course Name</label>
        <input type="text" name="course_name" required>

        <label>Description</label>
        <textarea name="description"></textarea>

        <button type="submit" name="add_course">Add Course</button>

    </form>

    <br>

    <a href="courses.php">Back to Courses</a>

</div>

</body>
</html>
