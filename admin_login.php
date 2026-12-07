<?php
session_start();
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ? AND role = 'admin'");

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        if ($password === $admin["password"]) {

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["username"] = $admin["username"];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Admin account not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-card">

    <div class="school-logo">🎓</div>

    <h1>Admin Login</h1>
    <p>Florentino Galang Sr. National High School</p>

    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username"placeholder="Enter username"required>

        <label>Password</label>
        <input type="password" name="password"placeholder="Enter password" required>

        <button class="btn primary full">Login</button>
        <a href="login.php">back to student</a>

    </form>
</div>
</body>
</html>