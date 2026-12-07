
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendEnrollmentEmail($email, $student_name, $status)
{
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();

        // SMTP SETTINGS
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        $mail->setFrom(
            SMTP_USERNAME,
            'Florentino Galang Sr. National High School'
        );

        $mail->addAddress($email, $student_name);

        $mail->isHTML(true);

        $mail->Subject = "Enrollment Status Notification";

        $mail->Body = "
            <h2>Enrollment Status Update</h2>
            <p>Dear " . htmlspecialchars($student_name) . ",</p>
            <p>Your enrollment application status is:
            <strong>" . htmlspecialchars($status) . "</strong>.</p>
            <p>Florentino Galang Sr. National High School</p>
        ";

        $mail->send();

        return true;

    } catch (Exception $e) {

        error_log("Email Error: " . $mail->ErrorInfo);

        return false;
    }
}

?>