```php
<?php

session_start();
require_once "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if (
        empty($full_name) ||
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($confirm)
    ) {
        $error = "Please complete all required fields.";

    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";

    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";

    } else {

        // Check if username already exists
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username is already registered.";

        } else {

            // Check if email already exists
            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Email is already registered.";

            } else {

                // Save the password as plain text
                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (username, full_name, email, password, role)
                    VALUES (?, ?, ?, ?, 'student')"
                );

                $stmt->bind_param(
                    "ssss",
                    $username,
                    $full_name,
                    $email,
                    $password
                );

                if ($stmt->execute()) {
                    $success =
                        "Registration successful! You can now login.";
                } else {
                    $error =
                        "Registration failed. Please try again.";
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
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

<div class="login-card register-card">

    <div class="school-logo">🎓</div>

    <h1>Create Account</h1>
    <p>Student Enrollment Portal</p>

    <?php if ($error): ?>
        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            placeholder="Juan Dela Cruz"
            required
        >

        <label>Username</label>
        <input
            type="text"
            name="username"
            placeholder="Choose a username"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            placeholder="student@gmail.com"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Minimum 6 characters"
            required
        >

        <label>Confirm Password</label>
        <input
            type="password"
            name="confirm_password"
            placeholder="Confirm password"
            required
        >

        <button type="submit" class="btn primary full">
            Create Account
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>