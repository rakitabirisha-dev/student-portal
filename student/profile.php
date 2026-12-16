
<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$student_id = (int) $_SESSION["student_id"];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Student Profile</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="profile-container">

    <div class="profile-header">
        <h2>My Student Profile</h2>
        <p>View your personal and academic information.</p>
    </div>

    <section class="profile-section">

        <h3>Personal Information</h3>

        <div class="profile-row">
            <strong>Admission Number</strong>
            <span><?= htmlspecialchars($student['admission_number'] ?? '') ?></span>
        </div>

        <div class="profile-row">
            <strong>Full Name</strong>
            <span><?= htmlspecialchars($student['full_name'] ?? '') ?></span>
        </div>

        <div class="profile-row">
            <strong>Email</strong>
            <span><?= htmlspecialchars($student['email'] ?? '') ?></span>
        </div>

        <div class="profile-row">
            <strong>Gender</strong>
            <span><?= htmlspecialchars($student['gender'] ?? '') ?></span>
        </div>

        <div class="profile-row">
            <strong>Phone</strong>
            <span><?= htmlspecialchars($student['phone'] ?? '') ?></span>
        </div>

    </section>

    <section class="profile-section">

        <h3>Academic Information</h3>

        <div class="profile-row">
            <strong>Programme</strong>
            <span><?= htmlspecialchars($student['programme'] ?? '') ?></span>
        </div>

        <div class="profile-row">
            <strong>Year of Study</strong>
            <span><?= htmlspecialchars($student['year_of_study'] ?? '') ?></span>
        </div>

    </section>

    <a href="../dashboard.php" class="back-button">
        Back to Dashboard
    </a>

</div>

</body>
</html>
