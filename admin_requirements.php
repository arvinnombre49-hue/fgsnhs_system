<?php

session_start();
require_once "send_email.php";

if (!isset($_SESSION["admin_id"])) {

    header("Location: login.php");

    exit;
}

require_once "config.php";


/*
|--------------------------------------------------------------------------
| GET ENROLLMENT ID
|--------------------------------------------------------------------------
*/

$enrollment_id =
    isset($_GET["id"])
    ? intval($_GET["id"])
    : 0;


if ($enrollment_id <= 0) {

    header(
        "Location: enrollment_requests.php"
    );

    exit;
}



/*
|--------------------------------------------------------------------------
| APPROVE ENROLLMENT
|--------------------------------------------------------------------------
*/

if (isset($_POST["approve"])) {

    // Get student information
    $stmt = $conn->prepare("
        SELECT
            e.user_id,
            e.first_name,
            e.middle_name,
            e.last_name,
            u.email
        FROM enrollments e
        INNER JOIN users u ON e.user_id = u.id
        WHERE e.id = ?
        LIMIT 1
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("i", $enrollment_id);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($student) {

        $student_name = trim(
            $student["first_name"] . " " .
            $student["middle_name"] . " " .
            $student["last_name"]
        );

        // Update enrollment status
        $stmt = $conn->prepare("
            UPDATE enrollments
            SET status = 'Approved'
            WHERE id = ?
        ");

        if (!$stmt) {
            die("Update Error: " . $conn->error);
        }

        $stmt->bind_param("i", $enrollment_id);
        $stmt->execute();
        $stmt->close();

        // Send Gmail notification
        $email_sent = sendEnrollmentEmail(
            $student["email"],
            $student_name,
            "Approved"
        );

        header(
            "Location: admin_requirements.php?id=" .
            $enrollment_id . "&approved=1"
        );

        exit;

    } else {
        die("Student enrollment record not found.");
    }
}


/*
|--------------------------------------------------------------------------
| REJECT ENROLLMENT
|--------------------------------------------------------------------------
*/

if (isset($_POST["reject"])) {

    // Get student information
    $stmt = $conn->prepare("
        SELECT
            e.user_id,
            e.first_name,
            e.middle_name,
            e.last_name,
            u.email
        FROM enrollments e
        INNER JOIN users u ON e.user_id = u.id
        WHERE e.id = ?
        LIMIT 1
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("i", $enrollment_id);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($student) {

        $student_name = trim(
            $student["first_name"] . " " .
            $student["middle_name"] . " " .
            $student["last_name"]
        );

        // Update enrollment status
        $stmt = $conn->prepare("
            UPDATE enrollments
            SET status = 'Rejected'
            WHERE id = ?
        ");

        if (!$stmt) {
            die("Update Error: " . $conn->error);
        }

        $stmt->bind_param("i", $enrollment_id);
        $stmt->execute();
        $stmt->close();

        // Send Gmail notification
        $email_sent = sendEnrollmentEmail(
            $student["email"],
            $student_name,
            "Rejected"
        );

        header(
            "Location: admin_requirements.php?id=" .
            $enrollment_id . "&rejected=1"
        );

        exit;

    } else {
        die("Student enrollment record not found.");
    }

}

/*
|--------------------------------------------------------------------------
| GET ENROLLMENT INFORMATION
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        e.*,
        u.email,
        r.birth_certificate,
        r.form_137,
        r.good_moral,
        r.id_picture,
        r.requirements_complete

    FROM enrollments e

    INNER JOIN users u
        ON e.user_id = u.id

    LEFT JOIN requirements r
        ON e.id = r.enrollment_id

    WHERE e.id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("i", $enrollment_id);

$stmt->execute();

$result = $stmt->get_result();

$record = $result->fetch_assoc();

$stmt->close();

if (!$record) {
    die("Enrollment record not found. Please check the enrollment ID.");
}

?>


<!DOCTYPE html>

<html>

<head>

<title>Review Enrollment</title>

<link
    rel="stylesheet"
    href="style.css"
>

</head>


<body>

<div class="layout">


<!-- SIDEBAR -->

<?php include "sidebar.php"; ?>


<main class="main">


<header class="topbar">

    <div class="school-name">

        🎓

        FLORENTINO GALANG SR.
        NATIONAL HIGH SCHOOL

    </div>


    <div class="admin-profile">

        👤 ADMIN

    </div>

</header>


<section class="content">


<div class="page-title">

    <div>

        <h1>
            Review Enrollment
        </h1>

        <p>
            Review student information and submitted requirements.
        </p>

    </div>


    <a
        href="enrollment_requests.php"
        class="btn cancel"
    >
        ← Back
    </a>

</div>


<?php if (isset($_GET["approved"])): ?>

<div class="alert success">

    Student has been officially enrolled.

</div>

<?php endif; ?>


<?php if (isset($_GET["rejected"])): ?>

<div class="alert error">

    Enrollment has been rejected.

</div>

<?php endif; ?>


<!-- =========================================
     STUDENT INFORMATION
========================================= -->

<div class="review-grid">


<div class="panel">

    <h3>
        Student Information
    </h3>


    <div class="info-row">

        <span>Full Name</span>

        <strong>
            <?= htmlspecialchars(
                $record["first_name"]
            ) ?>

            <?= htmlspecialchars(
                $record["middle_name"]
            ) ?>

            <?= htmlspecialchars(
                $record["last_name"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Birthdate</span>

        <strong>
            <?= htmlspecialchars(
                $record["birthdate"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Gender</span>

        <strong>
            <?= htmlspecialchars(
                $record["gender"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Grade Level</span>

        <strong>
            <?= htmlspecialchars(
                $record["grade_level"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Email</span>

        <strong>
            <?= htmlspecialchars(
                $record["email"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Contact Number</span>

        <strong>
            <?= htmlspecialchars(
                $record["contact_number"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Address</span>

        <strong>
            <?= htmlspecialchars(
                $record["address"]
            ) ?>
        </strong>

    </div>

</div>


<div class="panel">

    <h3>
        Parent / Guardian
    </h3>


    <div class="info-row">

        <span>Name</span>

        <strong>
            <?= htmlspecialchars(
                $record["guardian_name"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Relationship</span>

        <strong>
            <?= htmlspecialchars(
                $record["guardian_relationship"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Contact</span>

        <strong>
            <?= htmlspecialchars(
                $record["guardian_contact"]
            ) ?>
        </strong>

    </div>


    <div class="info-row">

        <span>Enrollment Status</span>

        <strong>

            <span class="status
                <?= strtolower(
                    str_replace(
                        " ",
                        "-",
                        $record["status"]
                    )
                ) ?>"
            >

                <?= htmlspecialchars(
                    $record["status"]
                ) ?>

            </span>

        </strong>

    </div>

</div>


</div>


<!-- =========================================
     REQUIREMENTS
========================================= -->

<div class="panel requirements-review">

    <h3>
        Submitted Requirements
    </h3>


    <div class="document-grid">


        <!-- BIRTH CERTIFICATE -->

        <div class="document-card">

            <div class="document-icon">
                📜
            </div>

            <div>

                <h4>
                    Birth Certificate
                </h4>

                <?php if (
                    !empty(
                        $record["birth_certificate"]
                    )
                ): ?>

                    <span class="uploaded">
                        ✓ Submitted
                    </span>

                    <a
                        href="uploads/<?= htmlspecialchars(
                            $record["birth_certificate"]
                        ) ?>"
                        target="_blank"
                        class="btn primary"
                    >
                        View Document
                    </a>

                <?php else: ?>

                    <span class="missing">
                        Not Submitted
                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- FORM 137 -->

        <div class="document-card">

            <div class="document-icon">
                📑
            </div>

            <div>

                <h4>
                    Form 137
                </h4>

                <?php if (
                    !empty(
                        $record["form_137"]
                    )
                ): ?>

                    <span class="uploaded">
                        ✓ Submitted
                    </span>

                    <a
                        href="uploads/<?= htmlspecialchars(
                            $record["form_137"]
                        ) ?>"
                        target="_blank"
                        class="btn primary"
                    >
                        View Document
                    </a>

                <?php else: ?>

                    <span class="missing">
                        Not Submitted
                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- GOOD MORAL -->

        <div class="document-card">

            <div class="document-icon">
                📄
            </div>

            <div>

                <h4>
                    Good Moral Certificate
                </h4>

                <?php if (
                    !empty(
                        $record["good_moral"]
                    )
                ): ?>

                    <span class="uploaded">
                        ✓ Submitted
                    </span>

                    <a
                        href="uploads/<?= htmlspecialchars(
                            $record["good_moral"]
                        ) ?>"
                        target="_blank"
                        class="btn primary"
                    >
                        View Document
                    </a>

                <?php else: ?>

                    <span class="missing">
                        Not Submitted
                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- ID PICTURE -->

        <div class="document-card">

            <div class="document-icon">
                🖼️
            </div>

            <div>

                <h4>
                    2×2 ID Picture
                </h4>

                <?php if (
                    !empty(
                        $record["id_picture"]
                    )
                ): ?>

                    <span class="uploaded">
                        ✓ Submitted
                    </span>

                    <a
                        href="uploads/<?= htmlspecialchars(
                            $record["id_picture"]
                        ) ?>"
                        target="_blank"
                        class="btn primary"
                    >
                        View Picture
                    </a>

                <?php else: ?>

                    <span class="missing">
                        Not Submitted
                    </span>

                <?php endif; ?>

            </div>

        </div>


    </div>

</div>


<!-- =========================================
     ADMIN ACTION
========================================= -->

<?php if (
    $record["status"] === "For Review" &&
    $record["requirements_complete"] == 1
): ?>

<div class="review-actions">

    <form method="POST">

        <button
            type="submit"
            name="reject"
            class="btn reject"
            onclick="return confirmReject()"
        >
            Reject Enrollment
        </button>


        <button
            type="submit"
            name="approve"
            class="btn approve"
            onclick="return confirmApprove()"
        >
            ✓ Approve & Officially Enroll
        </button>

    </form>

</div>

<?php endif; ?>


</section>

</main>

</div>


<script src="assets/js/script.js"></script>

</body>

</html>