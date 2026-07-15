<?php

include "mail_config.php";

try {

    $mail = getMailer();

    $mail->addAddress("conceptacademyrajnagar@gmail.com");

    $mail->Subject = "Testing";

    $mail->Body = "Hello";

    $mail->send();

    echo "Mail Sent Successfully";

} catch (Exception $e) {

    echo $mail->ErrorInfo;
}