
<?php
session_start();

require_once __DIR__ . "/includes/db.php";

// Redirect students who are already logged in.
if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Generate CSRF token.
if (empty($_SESSION['register_csrf'])) {
    $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['register_csrf'], $token)) {
        $message = "Invalid request. Please refresh the page and try again.";

    } else {

        $admission_number = trim($_POST["admission_number"] ?? "");
        $full_name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $gender = $_POST["gender"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $programme = trim($_POST["programme"] ?? "");
        $year_of_study = filter_var(
            $_POST["year_of_study"] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $admission_number === "" ||
            $full_name === "" ||
            $email === "" ||
            $password === "" ||
            $gender === "" ||
            $phone === "" ||
            $programme === "" ||
            $year_of_study === false
        ) {
            $message = "Please fill in all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";

        } elseif (strlen($password) < 8) {
            $message = "Password must contain at least 8 characters.";

        } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
            $message = "Please select a valid gender.";

        } elseif ($year_of_study < 1 || $year_of_study > 6) {
            $message = "Please select a valid year of study.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            try {

                $sql = "INSERT INTO students
                (admission_number, full_name, email, password,
                gender, phone, programme, year_of_study)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $admission_number,
                    $full_name,
                    $email,
                    $hashed_password,
                    $gender,
                    $phone,
                    $programme,
                    $year_of_study
                ]);

                unset($_SESSION['register_csrf']);

                header("Location: login.php?registered=1");
                exit();

            } catch (PDOException $e) {

                if ($e->getCode() === "23000") {
                    $message = "Admission number or email already exists.";
                } else {
                    error_log("Student registration error: " . $e->getMessage());
                    $message = "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | University Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="registration-container">

    <div class="registration-box">

        <div class="registration-header">
            <h2>University Student Registration</h2>
            <p>Create your student account to access the portal.</p>
        </div>

        <?php if (!empty($message)): ?>
            <p class="error-message">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['register_csrf'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="registration-grid">

                <div class="form-group">
                    <label>Admission Number</label>
                    <input type="text" name="admission_number"
                           placeholder="Enter admission number" required>
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name"
                           placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email"
                           placeholder="Enter email address" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                           placeholder="Minimum 8 characters"
                           minlength="8" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone"
                           placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label>Academic Programme</label>
                    <input type="text" name="programme"
                           placeholder="e.g. Computer Science" required>
                </div>

                <div class="form-group">
                    <label>Year of Study</label>
                    <select name="year_of_study" required>
                        <option value="">Select Year</option>
                        <option value="1">Year 1</option>
                        <option value="2">Year 2</option>
                        <option value="3">Year 3</option>
                        <option value="4">Year 4</option>
                        <option value="5">Year 5</option>
                        <option value="6">Year 6</option>
                    </select>
                </div>

            </div>

            <button type="submit">Create Student Account</button>

        </form>

        <p class="registration-footer">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

</div>

</body>
</html>
