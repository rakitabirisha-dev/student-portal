
<?php
session_start();

require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (empty($_SESSION['admin_login_csrf'])) {
    $_SESSION['admin_login_csrf'] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['admin_login_csrf'], $token)) {
        $error = "Invalid request. Please refresh the page.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = "Enter a valid email address and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM admins WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];

            unset($_SESSION['admin_login_csrf']);

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid email address or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>Administrator Login</h2>

        <p>University Student Information Portal</p>

        <?php if ($error): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['admin_login_csrf']) ?>">

            <label>Email Address</label>

            <input type="email" name="email"
                   placeholder="Enter administrator email"
                   required>

            <label>Password</label>

            <input type="password" name="password"
                   placeholder="Enter password"
                   required>

            <button type="submit">Login to Dashboard</button>

        </form>

        <p>
            <a href="../index.php">Return to Homepage</a>
        </p>

    </div>

</div>

</body>
</html>
