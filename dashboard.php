
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <h2>University Portal</h2>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="student/profile.php">My Profile</a>
            <a href="student/courses.php">My Courses</a>
            <a href="student/results.php">My Results</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Student Dashboard</h2>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION["student_name"]); ?></span>
        </header>

        <section class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION["student_name"]); ?>!</h1>
            <p>You have successfully logged into the University Student Portal.</p>
        </section>

        <section class="student-info">
            <h2>Student Information</h2>

            <p><strong>Full Name:</strong>
                <?php echo htmlspecialchars($_SESSION["student_name"]); ?>
            </p>

            <p><strong>Email:</strong>
                <?php echo htmlspecialchars($_SESSION["student_email"]); ?>
            </p>

            <p><strong>Student ID:</strong>
                <?php echo htmlspecialchars($_SESSION["student_id"]); ?>
            </p>
        </section>

        <section class="dashboard-cards">

            <div class="dashboard-card">
                <h3>My Profile</h3>
                <p>View and update your personal information.</p>
                <a href="student/profile.php">View Profile</a>
            </div>

            <div class="dashboard-card">
                <h3>My Courses</h3>
                <p>View your registered academic courses.</p>
                <a href="student/courses.php">View Courses</a>
            </div>

            <div class="dashboard-card">
                <h3>My Results</h3>
                <p>Check your academic performance.</p>
                <a href="student/results.php">View Results</a>
            </div>

        </section>

    </main>

</div>

</body>
</html>
