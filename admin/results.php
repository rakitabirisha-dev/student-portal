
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

$sql = "SELECT
            results.id,
            students.admission_number,
            students.full_name,
            courses.course_code,
            courses.course_name,
            results.marks,
            results.grade,
            results.exam_date
        FROM results
        INNER JOIN students ON results.student_id = students.id
        INNER JOIN courses ON results.course_id = courses.id
        ORDER BY results.exam_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Results</title>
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

        <h1>Academic Results</h1>

        <p><a href="add_result.php">+ Add New Result</a></p>

        <p>View students' examination performance and grades.</p>

        <p>
            <strong>Total Results:</strong>
            <?php echo count($results); ?>
        </p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Admission Number</th>
                        <th>Student Name</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Exam Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($results) > 0): ?>

                        <?php foreach ($results as $index => $result): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($result['admission_number']); ?></td>
                                <td><?php echo htmlspecialchars($result['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($result['course_code']); ?></td>
                                <td><?php echo htmlspecialchars($result['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($result['marks']); ?></td>
                                <td><?php echo htmlspecialchars($result['grade']); ?></td>
                                <td><?php echo htmlspecialchars($result['exam_date']); ?></td>

                                <td>
                                    <a href="edit_result.php?id=<?php echo (int)$result['id']; ?>">
                                        Edit
                                    </a>

                                    <form method="POST" action="delete_result.php"
                                          onsubmit="return confirm('Are you sure you want to delete this result?');"
                                          style="display:inline;">

                                        <input type="hidden" name="id"
                                               value="<?php echo (int)$result['id']; ?>">

                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

                                        <button type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9">No academic results found.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p><a href="dashboard.php">Back to Admin Dashboard</a></p>

    </main>

</div>

</body>
</html>
