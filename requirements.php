```php
<?php

session_start();

// Make sure the student is logged in
if (
    !isset($_SESSION["student_id"]) ||
    $_SESSION["role"] !== "student"
) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["student_id"];

$error = "";
$success = "";


/*
|--------------------------------------------------------------------------
| GET STUDENT ENROLLMENT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT *
     FROM enrollments
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 1"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$enrollment = $stmt->get_result()->fetch_assoc();

if (!$enrollment) {
    header("Location: enrollment.php");
    exit;
}

$enrollment_id = $enrollment["id"];


/*
|--------------------------------------------------------------------------
| CREATE REQUIREMENTS RECORD IF NEEDED
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT *
     FROM requirements
     WHERE enrollment_id = ?
     LIMIT 1"
);

$stmt->bind_param("i", $enrollment_id);
$stmt->execute();

$requirements = $stmt->get_result()->fetch_assoc();

if (!$requirements) {

    $stmt = $conn->prepare(
        "INSERT INTO requirements
        (
            enrollment_id,
            user_id
        )
        VALUES (?, ?)"
    );

    $stmt->bind_param(
        "ii",
        $enrollment_id,
        $user_id
    );

    $stmt->execute();

    // Get the newly created requirements record
    $stmt = $conn->prepare(
        "SELECT *
         FROM requirements
         WHERE enrollment_id = ?
         LIMIT 1"
    );

    $stmt->bind_param(
        "i",
        $enrollment_id
    );

    $stmt->execute();

    $requirements = $stmt->get_result()->fetch_assoc();
}


/*
|--------------------------------------------------------------------------
| FILE UPLOAD FUNCTION
|--------------------------------------------------------------------------
*/

function uploadRequirement($file, $folder, &$error)
{
    // No file was selected
    if (
        !isset($file) ||
        $file["error"] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    // Check if there was an upload error
    if ($file["error"] !== UPLOAD_ERR_OK) {

        $error = "There was a problem uploading the file.";

        return null;
    }

    // Maximum file size is 5 MB
    $max_size = 5 * 1024 * 1024;

    if ($file["size"] > $max_size) {

        $error = "Each file must not exceed 5 MB.";

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK FILE EXTENSION
    |--------------------------------------------------------------------------
    */

    $allowed_extensions = [
        "jpg",
        "jpeg",
        "png",
        "pdf"
    ];

    $extension = strtolower(
        pathinfo(
            $file["name"],
            PATHINFO_EXTENSION
        )
    );

    if (!in_array($extension, $allowed_extensions)) {

        $error = "Only JPG, JPEG, PNG, and PDF files are allowed.";

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK FILE MIME TYPE
    |--------------------------------------------------------------------------
    */

    $allowed_mimes = [
        "image/jpeg",
        "image/png",
        "application/pdf"
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file(
        $finfo,
        $file["tmp_name"]
    );

    finfo_close($finfo);

    if (!in_array($mime, $allowed_mimes)) {

        $error = "Invalid file type.";

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE A UNIQUE FILE NAME
    |--------------------------------------------------------------------------
    */

    $new_name = uniqid("req_", true) . "." . $extension;

    $destination = $folder . $new_name;

    if (
        move_uploaded_file(
            $file["tmp_name"],
            $destination
        )
    ) {
        return $new_name;
    }

    $error = "Unable to save uploaded file.";

    return null;
}


/*
|--------------------------------------------------------------------------
| PROCESS FILE UPLOAD
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $upload_folder = __DIR__ . "/uploads/";


    /*
    |--------------------------------------------------------------------------
    | BIRTH CERTIFICATE
    |--------------------------------------------------------------------------
    */

    if (isset($_FILES["birth_certificate"])) {

        $file = uploadRequirement(
            $_FILES["birth_certificate"],
            $upload_folder,
            $error
        );

        if ($file) {

            $stmt = $conn->prepare(
                "UPDATE requirements
                 SET birth_certificate = ?
                 WHERE enrollment_id = ?"
            );

            $stmt->bind_param(
                "si",
                $file,
                $enrollment_id
            );

            $stmt->execute();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | FORM 137
    |--------------------------------------------------------------------------
    */

    if (
        !$error &&
        isset($_FILES["form_137"])
    ) {

        $file = uploadRequirement(
            $_FILES["form_137"],
            $upload_folder,
            $error
        );

        if ($file) {

            $stmt = $conn->prepare(
                "UPDATE requirements
                 SET form_137 = ?
                 WHERE enrollment_id = ?"
            );

            $stmt->bind_param(
                "si",
                $file,
                $enrollment_id
            );

            $stmt->execute();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | GOOD MORAL CERTIFICATE
    |--------------------------------------------------------------------------
    */

    if (
        !$error &&
        isset($_FILES["good_moral"])
    ) {

        $file = uploadRequirement(
            $_FILES["good_moral"],
            $upload_folder,
            $error
        );

        if ($file) {

            $stmt = $conn->prepare(
                "UPDATE requirements
                 SET good_moral = ?
                 WHERE enrollment_id = ?"
            );

            $stmt->bind_param(
                "si",
                $file,
                $enrollment_id
            );

            $stmt->execute();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ID PICTURE
    |--------------------------------------------------------------------------
    */

    if (
        !$error &&
        isset($_FILES["id_picture"])
    ) {

        $file = uploadRequirement(
            $_FILES["id_picture"],
            $upload_folder,
            $error
        );

        if ($file) {

            $stmt = $conn->prepare(
                "UPDATE requirements
                 SET id_picture = ?
                 WHERE enrollment_id = ?"
            );

            $stmt->bind_param(
                "si",
                $file,
                $enrollment_id
            );

            $stmt->execute();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF ALL REQUIREMENTS ARE COMPLETE
    |--------------------------------------------------------------------------
    */

    if (!$error) {

        $stmt = $conn->prepare(
            "SELECT *
             FROM requirements
             WHERE enrollment_id = ?"
        );

        $stmt->bind_param(
            "i",
            $enrollment_id
        );

        $stmt->execute();

        $updated = $stmt->get_result()->fetch_assoc();

        if (
            !empty($updated["birth_certificate"]) &&
            !empty($updated["form_137"]) &&
            !empty($updated["good_moral"]) &&
            !empty($updated["id_picture"])
        ) {

            // Mark all requirements as complete
            $stmt = $conn->prepare(
                "UPDATE requirements
                 SET requirements_complete = 1
                 WHERE enrollment_id = ?"
            );

            $stmt->bind_param(
                "i",
                $enrollment_id
            );

            $stmt->execute();


            // Change the enrollment status to For Review
            $stmt = $conn->prepare(
                "UPDATE enrollments
                 SET status = 'For Review'
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "i",
                $enrollment_id
            );

            $stmt->execute();


            // Get the student's email
            $email_stmt = $conn->prepare(
                "SELECT email
                 FROM users
                 WHERE id = ?"
            );

            $email_stmt->bind_param(
                "i",
                $user_id
            );

            $email_stmt->execute();

            $user = $email_stmt
                ->get_result()
                ->fetch_assoc();


            // Update student status
            $stmt = $conn->prepare(
                "UPDATE students
                 SET status = 'Pending'
                 WHERE email = ?"
            );

            $stmt->bind_param(
                "s",
                $user["email"]
            );

            $stmt->execute();


            // Update enrollment request status
            $stmt = $conn->prepare(
                "UPDATE enrollment_requests er
                 INNER JOIN students s
                 ON er.student_id = s.id
                 SET er.status = 'Pending'
                 WHERE s.email = ?"
            );

            $stmt->bind_param(
                "s",
                $user["email"]
            );

            $stmt->execute();


            $success =
                "All requirements have been uploaded. Your enrollment is now for review.";

        } else {

            $success =
                "Your uploaded requirements have been saved.";
        }


        // Refresh the requirements data
        $stmt = $conn->prepare(
            "SELECT *
             FROM requirements
             WHERE enrollment_id = ?"
        );

        $stmt->bind_param(
            "i",
            $enrollment_id
        );

        $stmt->execute();

        $requirements = $stmt->get_result()->fetch_assoc();
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Requirements</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>


<body>

<div class="layout">


    <!-- SIDEBAR -->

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

            <a href="enrollment.php">
                📝 Pre-Enroll
            </a>

            <a
                href="requirements.php"
                class="active"
            >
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


    <!-- MAIN CONTENT -->

    <main class="main">


        <header class="topbar">

            <div class="school-name">

                🎓

                FLORENTINO GALANG SR.
                NATIONAL HIGH SCHOOL

            </div>


            <div class="admin-profile">

                👤 Student

            </div>

        </header>


        <section class="content">


            <div class="page-title">

                <div>

                    <h1>
                        Enrollment Requirements
                    </h1>

                    <p>
                        Upload all required documents for verification.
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

                </div>

            <?php endif; ?>


            <!-- ENROLLMENT STATUS -->

            <div class="requirement-status-card">

                <div>

                    <span>
                        Enrollment Status
                    </span>

                    <h2>

                        <?php
                        echo htmlspecialchars(
                            $enrollment["status"]
                        );
                        ?>

                    </h2>

                </div>


                <?php if (
                    $enrollment["status"] === "For Review"
                ): ?>

                    <div class="status-badge review">
                        ✓ All Requirements Submitted
                    </div>

                <?php elseif (
                    $enrollment["status"] === "Approved"
                ): ?>

                    <div class="status-badge approved">
                        ✓ Officially Enrolled
                    </div>

                <?php else: ?>

                    <div class="status-badge pending">
                        Documents Required
                    </div>

                <?php endif; ?>

            </div>


            <!-- REQUIREMENTS UPLOAD FORM -->

            <form
                method="POST"
                enctype="multipart/form-data"
                class="requirements-grid"
            >


                <!-- BIRTH CERTIFICATE -->

                <div class="requirement-card">

                    <div class="requirement-icon">
                        📜
                    </div>

                    <h3>
                        Birth Certificate
                    </h3>

                    <p>
                        Upload a clear copy of your birth certificate.
                    </p>


                    <?php if (
                        !empty(
                            $requirements["birth_certificate"]
                        )
                    ): ?>

                        <div class="uploaded">
                            ✓ Uploaded
                        </div>

                    <?php endif; ?>


                    <label class="file-upload">

                        <span>
                            Choose File
                        </span>

                        <input
                            type="file"
                            name="birth_certificate"
                            accept=".jpg,.jpeg,.png,.pdf"
                        >

                    </label>

                    <small>
                        JPG, PNG or PDF • Maximum 5 MB
                    </small>

                </div>


                <!-- FORM 137 -->

                <div class="requirement-card">

                    <div class="requirement-icon">
                        📑
                    </div>

                    <h3>
                        Form 137
                    </h3>

                    <p>
                        Upload your Form 137 / permanent record.
                    </p>


                    <?php if (
                        !empty(
                            $requirements["form_137"]
                        )
                    ): ?>

                        <div class="uploaded">
                            ✓ Uploaded
                        </div>

                    <?php endif; ?>


                    <label class="file-upload">

                        <span>
                            Choose File
                        </span>

                        <input
                            type="file"
                            name="form_137"
                            accept=".jpg,.jpeg,.png,.pdf"
                        >

                    </label>

                    <small>
                        JPG, PNG or PDF • Maximum 5 MB
                    </small>

                </div>


                <!-- GOOD MORAL -->

                <div class="requirement-card">

                    <div class="requirement-icon">
                        📄
                    </div>

                    <h3>
                        Good Moral Certificate
                    </h3>

                    <p>
                        Upload your certificate of good moral character.
                    </p>


                    <?php if (
                        !empty(
                            $requirements["good_moral"]
                        )
                    ): ?>

                        <div class="uploaded">
                            ✓ Uploaded
                        </div>

                    <?php endif; ?>


                    <label class="file-upload">

                        <span>
                            Choose File
                        </span>

                        <input
                            type="file"
                            name="good_moral"
                            accept=".jpg,.jpeg,.png,.pdf"
                        >

                    </label>

                    <small>
                        JPG, PNG or PDF • Maximum 5 MB
                    </small>

                </div>


                <!-- ID PICTURE -->

                <div class="requirement-card">

                    <div class="requirement-icon">
                        🖼️
                    </div>

                    <h3>
                        2×2 ID Picture
                    </h3>

                    <p>
                        Upload a recent 2×2 identification picture.
                    </p>


                    <?php if (
                        !empty(
                            $requirements["id_picture"]
                        )
                    ): ?>

                        <div class="uploaded">
                            ✓ Uploaded
                        </div>

                    <?php endif; ?>


                    <label class="file-upload">

                        <span>
                            Choose File
                        </span>

                        <input
                            type="file"
                            name="id_picture"
                            accept=".jpg,.jpeg,.png"
                        >

                    </label>

                    <small>
                        JPG or PNG • Maximum 5 MB
                    </small>

                </div>


                <!-- SUBMIT BUTTON -->

                <div class="requirements-submit">

                    <?php if (
                        $enrollment["status"] !== "Approved"
                    ): ?>

                        <button
                            type="submit"
                            class="btn primary"
                        >
                            Upload Requirements
                        </button>

                    <?php endif; ?>

                </div>


            </form>


        </section>

    </main>

</div>


<script src="assets/js/script.js"></script>

</body>

</html>
```