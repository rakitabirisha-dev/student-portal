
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

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM students
        WHERE full_name LIKE :search
        OR admission_number LIKE :search
        OR email LIKE :search
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'search' => '%' . $search . '%'
]);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Manage Students</h2>

    <p><a href="admin/dashboard.php">Back to Admin Dashboard</a></p>

    <h3>Search Students</h3>

    <form method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search by name, admission number or email"
            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
        >
        <button type="submit">Search</button>
    </form>

    <br>

    <p>Total Students: <?php echo count($students); ?></p>

    <div class="table-container">
        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Admission Number</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Programme</th>
                    <th>Year of Study</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($students) > 0): ?>

                <?php foreach ($students as $row): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['admission_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['programme']); ?></td>
                        <td><?php echo htmlspecialchars($row['year_of_study']); ?></td>

                        <td>
                            <a href="edit_student.php?id=<?php echo urlencode($row['id']); ?>">
                                Edit
                            </a>

                            <form action="delete_student.php" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this student?');"
                                  style="display:inline;">

                                <input type="hidden" name="id"
                                       value="<?php echo (int)$row['id']; ?>">

                                <input type="hidden" name="csrf_token"
                                       value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">No students found.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
