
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

$stmt = $conn->query("SELECT * FROM courses ORDER BY id DESC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Course Management</h2>

    <a href="admin/dashboard.php">Back to Dashboard</a>
    <a href="add_course.php">Add New Course</a>

    <br><br>

    <h3>Available Courses</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php if (count($courses) > 0): ?>
            <?php foreach ($courses as $row): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= htmlspecialchars($row['course_code']) ?></td>
                    <td><?= htmlspecialchars($row['course_name']) ?></td>
                    <td><?= htmlspecialchars($row['description'] ?? '') ?></td>
                    <td>
                        <a href="edit_course.php?id=<?= (int)$row['id'] ?>">Edit</a>

                        <form action="delete_course.php" method="POST"
                              onsubmit="return confirm('Delete this course?');"
                              style="display:inline;">

                            <input type="hidden" name="id"
                                   value="<?= (int)$row['id'] ?>">

                            <input type="hidden" name="csrf_token"
                                   value="<?= htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8') ?>">

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No courses available.</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

</body>
</html>
