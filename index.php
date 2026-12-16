
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department of Computing | University Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>UNIVERSITY STUDENT INFORMATION PORTAL</h1>
    <p>Department of Computing and Information Technology</p>

    <nav>
        <a href="index.php">Home</a> |
        <a href="#about">About Us</a> |
        <a href="#programmes">Programmes</a> |
        <?php if (isset($_SESSION["student_id"])): ?>
            <a href="dashboard.php">Dashboard</a> |
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a> |
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<hr>

<main>

<section>
    <h2>Welcome to the Department of Computing</h2>

    <p>
        Welcome to our University Student Information Management Portal.
        This platform provides students with access to academic information,
        student registration and personal academic records.
    </p>

    <p>
        Our department is committed to developing innovative,
        skilled and responsible computing professionals.
    </p>

    <?php if (isset($_SESSION["student_id"])): ?>
        <a href="dashboard.php">Go to Student Dashboard</a>
    <?php else: ?>
        <a href="register.php">Get Started - Register</a>
        |
        <a href="login.php">Student Login</a>
    <?php endif; ?>
</section>

<hr>

<section id="about">
    <h2>About Our Department</h2>

    <p>
        The Department of Computing and Information Technology
        focuses on computer science, software development,
        information systems and emerging technologies.
    </p>

    <p>
        We aim to equip students with practical knowledge,
        technical skills and problem-solving abilities.
    </p>
</section>

<hr>

<section id="programmes">
    <h2>Academic Programmes</h2>

    <ul>
        <li>Bachelor of Science in Computer Science</li>
        <li>Bachelor of Science in Information Technology</li>
        <li>Diploma in Information Technology</li>
        <li>Certificate in Computer Studies</li>
    </ul>
</section>

<hr>

<section>
    <h2>Student Services</h2>

    <ul>
        <li>Online Student Registration</li>
        <li>Student Information Management</li>
        <li>Academic Records Access</li>
        <li>Student Profile Management</li>
    </ul>
</section>

<hr>

<section>
    <h2>Contact Information</h2>

    <p>Email: info@university.ac.ke</p>
    <p>Department: Computing and Information Technology</p>
</section>

</main>

<hr>

<footer>
    <p>
        &copy; <?php echo date("Y"); ?>
        University Student Information Management Portal.
        All Rights Reserved.
    </p>
</footer>

</body>
</html>
