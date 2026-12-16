
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$student_id = $_SESSION["student_id"];

// Fetch registered courses
$sql = "SELECT courses.*
        FROM registrations
        JOIN courses ON registrations.course_id = courses.id
        WHERE registrations.student_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$student_id]);
$registered = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch available courses
$sql = "SELECT * FROM courses
        WHERE id NOT IN (
            SELECT course_id FROM registrations
            WHERE student_id = ?
        )
        ORDER BY course_name";

$stmt = $conn->prepare($sql);
$stmt->execute([$student_id]);
$available = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>Course Registration</h2>

    <a href="../dashboard.php">Back to Dashboard</a>

    <br><br>

    <?php if (isset($_GET['status'])) { ?>

        <?php if ($_GET['status'] === 'success') { ?>
            <p style="color:green;">Course registered successfully!</p>

        <?php } elseif ($_GET['status'] === 'duplicate') { ?>
            <p style="color:red;">You have already registered for this course.</p>

        <?php } elseif ($_GET['status'] === 'invalid') { ?>
            <p style="color:red;">Invalid course selected.</p>
        <?php } ?>

    <?php } ?>

    <h3>Available Courses</h3>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php if (count($available) > 0) { ?>

            <?php foreach ($available as $course) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>

                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>

                    <td><?php echo htmlspecialchars($course['description'] ?? ''); ?></td>

                    <td>
                        <form action="register_course.php" method="POST">

                            <input type="hidden" name="course_id"
                            value="<?php echo (int)$course['id']; ?>">

                            <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <button type="submit">Register</button>

                        </form>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="4">No available courses.</td>
            </tr>

        <?php } ?>

    </table>

    <br><br>

    <h3>My Registered Courses</h3>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Description</th>
        </tr>

        <?php if (count($registered) > 0) { ?>

            <?php foreach ($registered as $course) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($course['course_code']); ?></td>

                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>

                    <td><?php echo htmlspecialchars($course['description'] ?? ''); ?></td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="3">You have not registered for any courses yet.</td>
            </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
