
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$totalStudents = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalRegistrations = $conn->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$totalResults = $conn->query("SELECT COUNT(*) FROM results")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

        <h1>Administrator Dashboard</h1>

        <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>.</p>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Students</h3>
                <p><?php echo $totalStudents; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Courses</h3>
                <p><?php echo $totalCourses; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Registrations</h3>
                <p><?php echo $totalRegistrations; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Results</h3>
                <p><?php echo $totalResults; ?></p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
