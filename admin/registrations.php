
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$sql = "SELECT
            registrations.id,
            students.admission_number,
            students.full_name,
            students.email,
            courses.course_code,
            courses.course_name,
            registrations.registration_date
        FROM registrations
        INNER JOIN students
            ON registrations.student_id = students.id
        INNER JOIN courses
            ON registrations.course_id = courses.id
        ORDER BY registrations.registration_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registrations</title>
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

        <h1>Course Registrations</h1>

        <p>View all students and the courses they have registered for.</p>

        <p>
            <strong>Total Registrations:</strong>
            <?php echo count($registrations); ?>
        </p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Admission Number</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($registrations) > 0): ?>

                        <?php foreach ($registrations as $index => $registration): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($registration['admission_number']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['full_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['email']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['course_code']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['course_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['registration_date']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">No course registrations found.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p>
            <a href="dashboard.php">Back to Admin Dashboard</a>
        </p>

    </main>

</div>

</body>
</html>
