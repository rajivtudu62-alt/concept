<?php
session_start();

include("db.php");
require "mail_config.php";

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$student_id = (int)$_GET['id'];

/* ===========================
   Fetch Student
=========================== */

$stmt = mysqli_prepare($conn,"
SELECT id,student_name,email,user_id
FROM student
WHERE id=?
LIMIT 1
");

mysqli_stmt_bind_param($stmt,"i",$student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0)
{
    die("Student Not Found");
}

$student = mysqli_fetch_assoc($result);

$email = $student['email'];
$name  = $student['student_name'];

/* ===========================
   Generate OTP
=========================== */

$otp = random_int(100000,999999);

$expire = date("Y-m-d H:i:s",strtotime("+3 minutes"));

/* Delete Old OTP */

mysqli_query($conn,"
DELETE FROM password_reset_otp
WHERE student_id='$student_id'
");

/* Save New OTP */

$save = mysqli_query($conn,"
INSERT INTO password_reset_otp
(student_id,otp,expire_time,verified,attempts)
VALUES
(
'$student_id',
'$otp',
'$expire',
'No',
0
)
");

if(!$save)
{
    die(mysqli_error($conn));
}

/* ===========================
   Send Email
=========================== */

try{

$mail = getMailer();

$mail->addAddress($email,$name);

$mail->Subject="Concept Academy Password Reset OTP";

$mail->Body="

<h2 style='color:#1565C0'>
Concept Academy
</h2>

<p>Dear <b>$name</b>,</p>

<p>Your Password Reset OTP is:</p>

<h1 style='letter-spacing:5px;color:#1565C0'>
$otp
</h1>

<p>
OTP Valid for
<b>3 Minutes</b>.
</p>

<p>
Do not share this OTP with anyone.
</p>

<br>

<b>Concept Academy</b>

";

$mail->send();

header("Location: reset_student_password.php?id=".$student_id);

exit;

}
catch(Exception $e)
{

echo "<h3>Mail Error</h3>";

echo $mail->ErrorInfo;

exit;

}
?>