<?php
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// require 'phpmailer/src/Exception.php';
// require 'phpmailer/src/PHPMailer.php';
// require 'phpmailer/src/SMTP.php';

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {

    // SMTP Settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'rajivtudu62@gmail.com';
    $mail->Password   = 'kahx kdvn lecn bjas';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Sender
    $mail->setFrom('rajivtudu62@gmail.com', 'Concept Academy');

    // Receiver
    $mail->addAddress($email, 'Rajiv Tudu');

    // Optional
    //$mail->addReplyTo('support@conceptacademy.com', 'Support');
    //$mail->addCC('cc@gmail.com');
    //$mail->addBCC('bcc@gmail.com');

    // Attachment
    //$mail->addAttachment('files/result.pdf');

    // Email Format
    $mail->isHTML(true);
    $mail->Subject = 'Admission Confirmation';

    $mail->Body = "
    <h2>Welcome to Concept Academy</h2>

    <p>Dear <b>Student Name</b>,</p>

    <p>Your admission has been completed successfully.</p>

    <table border='1' cellpadding='8' cellspacing='0'>
        <tr>
            <th>Student ID</th>
            <td>STU1001</td>
        </tr>
        <tr>
            <th>Class</th>
            <td>10</td>
        </tr>
        <tr>
            <th>Password</th>
            <td>123456</td>
        </tr>
    </table>

    <br>

    <p>Please keep your login credentials safe.</p>

    <br>

    <b>Regards,</b><br>
    Concept Academy
    ";

    $mail->AltBody = "Your admission has been completed successfully.";

    $mail->send();

    echo "Email Sent Successfully";

} catch (Exception $e) {

    echo "Email could not be sent. Error: {$mail->ErrorInfo}";

}
?>