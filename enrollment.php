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

$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| CHECK IF STUDENT ALREADY HAS AN ENROLLMENT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT * FROM enrollments
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 1"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$existing = $stmt->get_result()->fetch_assoc();


/*
|--------------------------------------------------------------------------
| SUBMIT ENROLLMENT
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name =
        trim($_POST["first_name"]);

    $middle_name =
        trim($_POST["middle_name"]);

    $last_name =
        trim($_POST["last_name"]);

    $birthdate =
        $_POST["birthdate"];

    $gender =
        $_POST["gender"];

    $grade_level =
        $_POST["grade_level"];

    $contact_number =
        trim($_POST["contact_number"]);

    $address =
        trim($_POST["address"]);

    $guardian_name =
        trim($_POST["guardian_name"]);

    $guardian_contact =
        trim($_POST["guardian_contact"]);

    $guardian_relationship =
        trim($_POST["guardian_relationship"]);


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        empty($first_name) ||
        empty($last_name) ||
        empty($birthdate) ||
        empty($gender) ||
        empty($grade_level) ||
        empty($contact_number) ||
        empty($address) ||
        empty($guardian_name) ||
        empty($guardian_contact) ||
        empty($guardian_relationship)
    ) {

        $error =
            "Please complete all required fields.";

    } elseif ($existing) {

        $error =
            "You already submitted an enrollment form.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | INSERT ENROLLMENT
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare(
            "INSERT INTO enrollments
            (
                user_id,
                first_name,
                middle_name,
                last_name,
                birthdate,
                gender,
                grade_level,
                contact_number,
                address,
                guardian_name,
                guardian_contact,
                guardian_relationship,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending Requirements')"
        );

        $stmt->bind_param(
            "isssssssssss",
            $student_id,
            $first_name,
            $middle_name,
            $last_name,
            $birthdate,
            $gender,
            $grade_level,
            $contact_number,
            $address,
            $guardian_name,
            $guardian_contact,
            $guardian_relationship
        );


        if ($stmt->execute()) {

            /*
            |--------------------------------------------------------------------------
            | ALSO CREATE / UPDATE STUDENT RECORD
            |--------------------------------------------------------------------------
            */

            $full_name =
                $first_name . " " .
                ($middle_name ?
                    $middle_name . " " :
                    "") .
                $last_name;


            $email_stmt = $conn->prepare(
                "SELECT email
                 FROM users
                 WHERE id = ?"
            );

            $email_stmt->bind_param(
                "i",
                $student_id
            );

            $email_stmt->execute();

            $user_data =
                $email_stmt->get_result()
                ->fetch_assoc();

            $email =
                $user_data["email"];


            /*
            |--------------------------------------------------------------------------
            | CHECK STUDENTS TABLE
            |--------------------------------------------------------------------------
            */

            $check = $conn->prepare(
                "SELECT id
                 FROM students
                 WHERE email = ?"
            );

            $check->bind_param(
                "s",
                $email
            );

            $check->execute();

            $student_exists =
                $check->get_result();


            if ($student_exists->num_rows > 0) {

                $update = $conn->prepare(
                    "UPDATE students
                     SET full_name = ?,
                         grade_level = ?,
                         gender = ?,
                         status = 'Pending'
                     WHERE email = ?"
                );

                $update->bind_param(
                    "ssss",
                    $full_name,
                    $grade_level,
                    $gender,
                    $email
                );

                $update->execute();

            } else {

                $insert = $conn->prepare(
                    "INSERT INTO students
                    (
                        full_name,
                        grade_level,
                        gender,
                        email,
                        status
                    )
                    VALUES (?, ?, ?, ?, 'Pending')"
                );

                $insert->bind_param(
                    "ssss",
                    $full_name,
                    $grade_level,
                    $gender,
                    $email
                );

                $insert->execute();

                $new_student_id =
                    $conn->insert_id;


                /*
                |--------------------------------------------------------------------------
                | CREATE ENROLLMENT REQUEST
                |--------------------------------------------------------------------------
                */

                $request = $conn->prepare(
                    "INSERT INTO enrollment_requests
                    (
                        student_id,
                        status
                    )
                    VALUES (?, 'Pending')"
                );

                $request->bind_param(
                    "i",
                    $new_student_id
                );

                $request->execute();
            }


            $success =
                "Your enrollment form has been submitted successfully.";

            $existing = true;

        } else {

            $error =
                "Something went wrong while submitting your enrollment.";
        }
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Pre-Enrollment</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>

<div class="layout">


<!-- =========================================
     STUDENT SIDEBAR
========================================= -->

<aside class="student-sidebar">

    <div class="student-info">

        <div class="student-avatar">
            👤
        </div>

        <div>

            <strong>
                Student
            </strong>

            <small>
                Enrollment Portal
            </small>

        </div>

    </div>


    <nav>

        <a href="student_dashboard.php">
            🏠 Dashboard
        </a>

        <a
            href="enrollment.php"
            class="active"
        >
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


<!-- =========================================
     MAIN
========================================= -->

<main class="main">


<header class="topbar">

    <div class="school-name">

        🎓

        FLORENTINO GALANG SR.
        NATIONAL HIGH SCHOOL

    </div>


    <div class="admin-profile">

        👤

        Student

    </div>

</header>


<section class="content">


<!-- PAGE TITLE -->

<div class="page-title">

    <div>

        <h1>
            Student Enrollment
        </h1>

        <p>
            Complete your enrollment information.
        </p>

    </div>

</div>


<?php if ($error): ?>

<div class="alert error">

    <?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>


<?php if ($success): ?>

<div class="alert success">

    <?= htmlspecialchars($success) ?>

    <br><br>

    <a
        href="requirements.php"
        class="btn primary"
    >
        Continue to Requirements
    </a>

</div>

<?php endif; ?>


<?php if (!$existing): ?>


<form
    method="POST"
    class="enrollment-form"
>


<!-- =========================================
     PERSONAL INFORMATION
========================================= -->

<div class="form-section">

    <div class="form-section-title">

        <div class="section-icon">
            👤
        </div>

        <div>

            <h2>
                Personal Information
            </h2>

            <p>
                Enter your basic personal information.
            </p>

        </div>

    </div>


    <div class="form-grid">


        <div class="form-group">

            <label>
                First Name
                <span>*</span>
            </label>

            <input
                type="text"
                name="first_name"
                placeholder="Enter first name"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Middle Name
            </label>

            <input
                type="text"
                name="middle_name"
                placeholder="Enter middle name"
            >

        </div>


        <div class="form-group">

            <label>
                Last Name
                <span>*</span>
            </label>

            <input
                type="text"
                name="last_name"
                placeholder="Enter last name"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Birthdate
                <span>*</span>
            </label>

            <input
                type="date"
                name="birthdate"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Gender
                <span>*</span>
            </label>

            <select
                name="gender"
                required
            >

                <option value="">
                    Select gender
                </option>

                <option value="Male">
                    Male
                </option>

                <option value="Female">
                    Female
                </option>

            </select>

        </div>


    </div>

</div>


<!-- =========================================
     ACADEMIC INFORMATION
========================================= -->

<div class="form-section">

    <div class="form-section-title">

        <div class="section-icon">
            🎓
        </div>

        <div>

            <h2>
                Academic Information
            </h2>

            <p>
                Select the grade level you are enrolling in.
            </p>

        </div>

    </div>


    <div class="form-grid">


        <div class="form-group">

            <label>
                Grade Level
                <span>*</span>
            </label>

            <select
                name="grade_level"
                required
            >

                <option value="">
                    Select grade level
                </option>

                <option value="Grade 7">
                    Grade 7
                </option>

                <option value="Grade 8">
                    Grade 8
                </option>

                <option value="Grade 9">
                    Grade 9
                </option>

                <option value="Grade 10">
                    Grade 10
                </option>

                <option value="Grade 11">
                    Grade 11
                </option>

                <option value="Grade 12">
                    Grade 12
                </option>

            </select>

        </div>

    </div>

</div>


<!-- =========================================
     CONTACT INFORMATION
========================================= -->

<div class="form-section">

    <div class="form-section-title">

        <div class="section-icon">
            📱
        </div>

        <div>

            <h2>
                Contact Information
            </h2>

            <p>
                Provide your current contact details.
            </p>

        </div>

    </div>


    <div class="form-grid">


        <div class="form-group">

            <label>
                Contact Number
                <span>*</span>
            </label>

            <input
                type="tel"
                name="contact_number"
                placeholder="09XXXXXXXXX"
                required
            >

        </div>


        <div class="form-group full-width">

            <label>
                Complete Address
                <span>*</span>
            </label>

            <textarea
                name="address"
                rows="4"
                placeholder="House No., Street, Barangay, Municipality/City, Province"
                required
            ></textarea>

        </div>


    </div>

</div>


<!-- =========================================
     PARENT / GUARDIAN
========================================= -->

<div class="form-section">

    <div class="form-section-title">

        <div class="section-icon">
            👨‍👩‍👦
        </div>

        <div>

            <h2>
                Parent / Guardian Information
            </h2>

            <p>
                Provide your parent or guardian's information.
            </p>

        </div>

    </div>


    <div class="form-grid">


        <div class="form-group">

            <label>
                Parent / Guardian Name
                <span>*</span>
            </label>

            <input
                type="text"
                name="guardian_name"
                placeholder="Full name"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Relationship
                <span>*</span>
            </label>

            <select
                name="guardian_relationship"
                required
            >

                <option value="">
                    Select relationship
                </option>

                <option value="Mother">
                    Mother
                </option>

                <option value="Father">
                    Father
                </option>

                <option value="Guardian">
                    Guardian
                </option>

                <option value="Grandparent">
                    Grandparent
                </option>

                <option value="Other">
                    Other
                </option>

            </select>

        </div>


        <div class="form-group">

            <label>
                Guardian Contact Number
                <span>*</span>
            </label>

            <input
                type="tel"
                name="guardian_contact"
                placeholder="09XXXXXXXXX"
                required
            >

        </div>


    </div>

</div>


<!-- =========================================
     SUBMIT
========================================= -->

<div class="form-actions">

    <a
        href="student_dashboard.php"
        class="btn cancel"
    >
        Cancel
    </a>


    <button
        type="submit"
        class="btn primary submit-btn"
    >
        Submit Enrollment
    </button>

</div>


</form>


<?php else: ?>


<!-- ALREADY SUBMITTED -->

<div class="panel submitted-panel">

    <div class="submitted-icon">
        ✓
    </div>

    <h2>
        Enrollment Form Submitted
    </h2>

    <p>
        Your enrollment information has already
        been submitted.
    </p>

    <p>
        Please continue to the requirements page
        to upload your required documents.
    </p>


    <a
        href="requirements.php"
        class="btn primary"
    >
        Continue to Requirements
    </a>

</div>


<?php endif; ?>


</section>

</main>

</div>

</body>

</html>