<?php
session_start();
include("db.php");
require 'mail_config.php';
if(isset($_POST['submit']))
{
    $student_name  = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name   = mysqli_real_escape_string($conn, $_POST['father_name']);
    $mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);

      $email = mysqli_real_escape_string($conn, $_POST['email']);

    $select_class  = mysqli_real_escape_string($conn, $_POST['select_class']);
    $address       = mysqli_real_escape_string($conn, $_POST['address']);

    // Duplicate Email Check
   $checkEmail = mysqli_query($conn,"
SELECT id
FROM enrollnow
WHERE email='$email'
AND status IN ('Pending','Approved')
");

if(mysqli_num_rows($checkEmail) > 0)
{
    echo "<script>
    alert('This Email Address is already registered.');
    window.location='enrollnow.php';
    </script>";
    exit;
}
$check = mysqli_query($conn,"
SELECT id
FROM enrollnow
WHERE mobile_number='$mobile_number'
AND status IN ('Pending','Approved')
");

if(mysqli_num_rows($check) > 0)
{
    echo "<script>
    alert('This Mobile Number is already registered.');
    window.location='enrollnow.php';
    </script>";
    exit;
}

    // Generate 6 Digit OTP
    $otp = random_int(100000,999999);

    // OTP Expiry (5 Minutes)
    $expire = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    // Delete Previous OTP
    mysqli_query($conn, "
        DELETE FROM otp_verification
        WHERE mobile_number='$mobile_number'
    ");

    // Save OTP
    $save = mysqli_query($conn, "
        INSERT INTO otp_verification
        (mobile_number, otp, attempts, expire_time)
        VALUES
        ('$mobile_number', '$otp', 0, '$expire')
    ");
if(!$save)
{
    die("OTP Save Failed : " . mysqli_error($conn));
}

try {

    $mail = getMailer();

    $mail->addAddress($email, $student_name);

    $mail->Subject = "Concept Academy - Email Verification OTP";

    $mail->Body = "
    <h2>Concept Academy</h2>

    <p>Dear <b>{$student_name}</b>,</p>

    <p>Your verification OTP is:</p>

    <h1 style='color:#1565C0;'>{$otp}</h1>

    <p>This OTP is valid for <b>5 minutes</b>.</p>

    <p>If you did not request this OTP, please ignore this email.</p>

    <br>

    <p>Regards,<br><b>Concept Academy</b></p>
    ";

    $mail->send();

}
catch (Exception $e) {
    echo "<script>
    alert('OTP could not be sent. Please try again.');
    window.location='enrollnow.php';
    </script>";
    exit;
}

    // Store Student Data in Session
    $_SESSION['student_name']  = $student_name;
$_SESSION['father_name']   = $father_name;
$_SESSION['mobile_number'] = $mobile_number;
$_SESSION['email']         = $email;
$_SESSION['select_class']  = $select_class;
$_SESSION['address']       = $address;
    // Development Mode (Abhi OTP Screen Par Dikhega)

    // Redirect to OTP Verification Page
    header("Location: verify_otp.php");
    exit;
}
?>