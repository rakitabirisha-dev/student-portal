
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$student_id = (int) $_SESSION["student_id"];

$sql = "SELECT courses.course_code,
               courses.course_name,
               results.marks,
               results.grade
        FROM results
        JOIN courses ON results.course_id = courses.id
        WHERE results.student_id = ?
        ORDER BY results.exam_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$student_id]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Results</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h2>My Academic Results</h2>

    <a href="../dashboard.php">Back to Dashboard</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>

        <?php if (count($results) > 0): ?>

            <?php foreach ($results as $row): ?>

                <tr>
                    <td><?= htmlspecialchars($row['course_code']) ?></td>
                    <td><?= htmlspecialchars($row['course_name']) ?></td>
                    <td><?= htmlspecialchars($row['marks']) ?></td>
                    <td><?= htmlspecialchars($row['grade']) ?></td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No academic results available yet.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
