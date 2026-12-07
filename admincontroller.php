
<?php

require_once __DIR__ . '/../config/email_config.php';

// Example student information
$studentName = "Juan Dela Cruz";
$studentEmail = "student@gmail.com";

// Send approval notification
$subject = "Enrollment Application Approved";

$message = "
    <p>Congratulations!</p>

    <p>Your enrollment application at
    Florentino Galang Sr. National High School
    has been <strong>APPROVED</strong>.</p>

    <p>Please proceed with the submission and verification
    of your required enrollment documents.</p>
";

if (sendEnrollmentEmail(
    $studentEmail,
    $studentName,
    $subject,
    $message
)) {
    echo "Approval email sent successfully!";
} else {
    echo "Enrollment approved, but email notification failed.";
}

?>