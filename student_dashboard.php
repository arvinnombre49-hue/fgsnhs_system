<?php

session_start();

if (
    !isset($_SESSION["student_id"]) ||
    $_SESSION["role"] !== "student"
) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

$student_id = $_SESSION["student_id"];

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE id = ?"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare(
    "SELECT status
     FROM enrollments
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 1"
);

$stmt->bind_param(
    "i",
    $student_id
);

$stmt->execute();

$enrollment_status =
    $stmt->get_result()->fetch_assoc();

$enrollment_status =
    $enrollment_status
    ? $enrollment_status["status"]
    : "Not Started";

?>

<!DOCTYPE html>

<html>

<head>

<title>Student Dashboard</title>

<link rel="stylesheet"
      href="style.css">

</head>

<body>

<div class="student-status-box">

    <span>Current Enrollment Status</span>

    <h2>
        <?= htmlspecialchars(
            $enrollment_status
        ) ?>
    </h2>

</div>

<div class="layout">

<aside class="student-sidebar">

    <div class="student-info">

        <div class="student-avatar">
            👤
        </div>

        <div>

            <strong>
                <?= htmlspecialchars(
                    $student["full_name"]
                ) ?>
            </strong>

            <small>Student</small>

        </div>

    </div>


    <nav>

        <a
            href="student_dashboard.php"
            class="active"
        >
            🏠 Dashboard
        </a>


        <a href="enrollment.php">
            📝 Pre-Enroll
        </a>


        <a href="requirements.php">
            📄 Requirements
        </a>


        <a href="profile.php">
            👤 My Profile
        </a>


        <a href="logout.php">
            🚪 Log Out
        </a>

    </nav>

</aside>


<main class="main">

<header class="topbar">

    <div class="school-name">

        🎓
        FLORENTINO GALANG SR. NATIONAL HIGH SCHOOL

    </div>


    <div class="admin-profile">

        👤
        <?= htmlspecialchars(
            $student["full_name"]
        ) ?>

    </div>

</header>


<section class="content">

<div class="page-title">

    <div>

        <h1>
            Student Dashboard
        </h1>

        <p>
            Welcome back,
            <?= htmlspecialchars(
                $student["full_name"]
            ) ?>!
        </p>

    </div>

</div>


<div class="student-welcome">

    <div>

        <h2>
            Start your enrollment
        </h2>

        <p>
            Complete your enrollment form
            and upload your required documents.
        </p>

        <a
            href="enrollment.php"
            class="btn primary"
        >
            Start Enrollment
        </a>

    </div>

    <div class="welcome-icon">
        📝
    </div>

</div>


<div class="student-cards">


    <div class="student-card">

        <div class="student-card-icon">
            📝
        </div>

        <h3>Enrollment Form</h3>

        <p>
            Submit your personal and academic
            information.
        </p>

        <a href="enrollment.php">
            Open Form →
        </a>

    </div>


    <div class="student-card">

        <div class="student-card-icon">
            📄
        </div>

        <h3>Requirements</h3>

        <p>
            Upload your required enrollment
            documents.
        </p>

        <a href="requirements.php">
            Upload Files →
        </a>

    </div>


    <div class="student-card">

        <div class="student-card-icon">
            👤
        </div>

        <h3>My Profile</h3>

        <p>
            View your account information.
        </p>

        <a href="profile.php">
            View Profile →
        </a>

    </div>

</div>


<div class="panel">

    <h3>Enrollment Status</h3>

    <div class="status-timeline">

        <div class="timeline-item active">

            <div class="timeline-number">
                1
            </div>

            <div>
                <strong>Registration</strong>
                <small>Account created</small>
            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-number">
                2
            </div>

            <div>
                <strong>Enrollment Form</strong>
                <small>Complete your information</small>
            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-number">
                3
            </div>

            <div>
                <strong>Requirements</strong>
                <small>Upload required documents</small>
            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-number">
                4
            </div>

            <div>
                <strong>Admin Review</strong>
                <small>Waiting for school verification</small>
            </div>

        </div>


        <div class="timeline-item">

            <div class="timeline-number">
                5
            </div>

            <div>
                <strong>Officially Enrolled</strong>
                <small>Final enrollment confirmation</small>
            </div>

        </div>

    </div>

</div>

</section>

</main>

</div>

</body>

</html>