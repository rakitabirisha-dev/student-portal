
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin/login.php");
    exit();
}

require_once __DIR__ . '/includes/db.php';

// Generate CSRF token
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: students.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['admin_csrf'], $token)) {

        http_response_code(403);
        die("Invalid request. Please return to the students page and try again.");
    }

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $programme = trim($_POST['programme'] ?? '');
    $year = $_POST['year_of_study'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email address.";

    } elseif (
        filter_var($year, FILTER_VALIDATE_INT) === false ||
        (int)$year < 1 ||
        (int)$year > 8
    ) {
        $error = "Please enter a valid year of study.";

    } else {

        $update = $conn->prepare(
            "UPDATE students
             SET full_name = ?,
                 email = ?,
                 phone = ?,
                 programme = ?,
                 year_of_study = ?
             WHERE id = ?"
        );

        try {
            $update->execute([
                $name,
                $email,
                $phone,
                $programme,
                (int)$year,
                $id
            ]);

            header("Location: students.php");
            exit();

        } catch (PDOException $e) {
            error_log("Student update error: " . $e->getMessage());
            $error = "Unable to update student. The email may already be in use.";
        }
    }

    $student['full_name'] = $name;
    $student['email'] = $email;
    $student['phone'] = $phone;
    $student['programme'] = $programme;
    $student['year_of_study'] = $year;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Student Information</h2>

    <?php if ($error): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

        <label>Full Name</label>
        <input type="text" name="full_name"
            value="<?php echo htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <label>Email Address</label>
        <input type="email" name="email"
            value="<?php echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <label>Phone Number</label>
        <input type="text" name="phone"
            value="<?php echo htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8'); ?>">

        <label>Programme</label>
        <input type="text" name="programme"
            value="<?php echo htmlspecialchars($student['programme'], ENT_QUOTES, 'UTF-8'); ?>">

        <label>Year of Study</label>
        <input type="number" name="year_of_study"
            min="1" max="8"
            value="<?php echo htmlspecialchars($student['year_of_study'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <p><a href="students.php">Back to Students</a></p>

</div>

</body>
</html>
