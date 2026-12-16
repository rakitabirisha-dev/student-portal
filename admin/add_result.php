
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

$students = $conn->query(
    "SELECT id, admission_number, full_name FROM students ORDER BY full_name"
)->fetchAll(PDO::FETCH_ASSOC);

$courses = $conn->query(
    "SELECT id, course_code, course_name FROM courses ORDER BY course_code"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['admin_csrf'], $token)) {

        http_response_code(403);
        die("Invalid request. Please return to the results page and try again.");
    }

    $student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
    $course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
    $marks = filter_input(INPUT_POST, 'marks', FILTER_VALIDATE_FLOAT);
    $grade = strtoupper(trim($_POST['grade'] ?? ''));
    $exam_date = $_POST['exam_date'] ?? '';

    if (
        !$student_id ||
        !$course_id ||
        $marks === false ||
        $marks === null ||
        $marks < 0 ||
        $marks > 100 ||
        $grade === "" ||
        $exam_date === ""
    ) {
        $error = "Please enter valid details. Marks must be between 0 and 100.";

    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $exam_date) ||
        !checkdate(
            (int)substr($exam_date, 5, 2),
            (int)substr($exam_date, 8, 2),
            (int)substr($exam_date, 0, 4)
        )
    ) {
        $error = "Please enter a valid examination date.";

    } else {

        $checkStudent = $conn->prepare(
            "SELECT id FROM students WHERE id = ?"
        );
        $checkStudent->execute([$student_id]);

        $checkCourse = $conn->prepare(
            "SELECT id FROM courses WHERE id = ?"
        );
        $checkCourse->execute([$course_id]);

        if (!$checkStudent->fetch() || !$checkCourse->fetch()) {

            $error = "The selected student or course does not exist.";

        } else {

            try {
                $sql = "INSERT INTO results
                        (student_id, course_id, marks, grade, exam_date)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $student_id,
                    $course_id,
                    $marks,
                    $grade,
                    $exam_date
                ]);

                $success = "Academic result added successfully.";

            } catch (PDOException $e) {
                error_log("Add result error: " . $e->getMessage());
                $error = "Unable to save the result. Please check the details and try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Academic Result</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <h2>Admin Portal</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="../students.php">Manage Students</a></li>
            <li><a href="../courses.php">Manage Courses</a></li>
            <li><a href="registrations.php">Registrations</a></li>
            <li><a href="results.php">Results</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">

        <h1>Add Academic Result</h1>

        <p>Enter examination performance for a student.</p>

        <?php if ($error): ?>
            <p class="error-message">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="login-box">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

            <label>Select Student</label>

            <select name="student_id" required>
                <option value="">Choose Student</option>

                <?php foreach ($students as $student): ?>
                    <option value="<?php echo (int)$student['id']; ?>"
                        <?php echo (isset($_POST['student_id']) && $_POST['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(
                            $student['admission_number'] . " - " . $student['full_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Select Course</label>

            <select name="course_id" required>
                <option value="">Choose Course</option>

                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo (int)$course['id']; ?>"
                        <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(
                            $course['course_code'] . " - " . $course['course_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Examination Marks (0-100)</label>
            <input type="number" name="marks" min="0" max="100" step="0.01"
                   value="<?php echo htmlspecialchars($_POST['marks'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   required>

            <label>Grade</label>
            <input type="text" name="grade" placeholder="Example: A, B, C"
                   maxlength="5"
                   value="<?php echo htmlspecialchars($_POST['grade'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   required>

            <label>Examination Date</label>
            <input type="date" name="exam_date"
                   value="<?php echo htmlspecialchars($_POST['exam_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   required>

            <button type="submit">Save Result</button>

        </form>

        <p><a href="results.php">Back to Academic Results</a></p>

    </main>

</div>

</body>
</html>
