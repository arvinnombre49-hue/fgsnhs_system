
<?php

session_start();
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Compare the plain-text password directly
        if ($password === $user["password"]) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "admin") {

                $_SESSION["admin_id"] = $user["id"];

                header("Location: dashboard.php");
                exit;

            } else {

                $_SESSION["student_id"] = $user["id"];

                header("Location: student_dashboard.php");
                exit;
            }

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Account not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

<div class="login-card">

    <div class="school-logo">🎓</div>

    <h1>Student Login</h1>

    <p>Florentino Galang Sr. National High School</p>

    <?php if ($error): ?>
        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input
            type="text"
            name="username"
            placeholder="Enter username"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button type="submit" class="btn primary full">
            Login
        </button>

    </form>

    <div class="login-link">
        Don't have an account?
        <a href="register.php">Register</a>
    </div>

    <div class="admin-login">
        <a href="admin_login.php">Administrator Login</a>
    </div>

</div>

</body>
</html>