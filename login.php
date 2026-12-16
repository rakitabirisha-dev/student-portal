
<?php
session_start();

require_once __DIR__ . '/includes/db.php';

// Redirect already logged-in students
if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $token = $_POST["csrf_token"] ?? '';

    if (!hash_equals($_SESSION['login_csrf'], $token)) {
        $message = "Invalid request. Please refresh the page.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $message = "Enter a valid email and password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM students WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student && password_verify($password, $student["password"])) {

            session_regenerate_id(true);

            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_name"] = $student["full_name"];
            $_SESSION["student_email"] = $student["email"];

            unset($_SESSION['login_csrf']);

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | University Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>Student Login</h2>

        <p>Login to access your student account.</p>

        <?php if (!empty($message)): ?>
            <p class="error-message">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_GET["registered"])): ?>
            <p class="success-message">
                Registration successful! You can now login.
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['login_csrf']) ?>">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Login</button>

        </form>

        <p class="register-link">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

</div>

</body>
</html>
