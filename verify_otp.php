<?php
session_start();
include("db.php");
require 'mail_config.php';
/* ===========================
   Session Check
=========================== */
if (
    !isset($_SESSION['mobile_number']) ||
    !isset($_SESSION['email'])
) {
    header("Location: enrollnow.php");
exit;
}

$error = "";

if (isset($_POST['verify'])) {

    $entered_otp = trim($_POST['otp']);
    $mobile      = $_SESSION['mobile_number'];

    if (empty($entered_otp)) {

        $error = "Please enter OTP.";

    } else {

        /* ===========================
           Fetch latest unverified OTP (prepared statement)
        =========================== */
        $stmt = mysqli_prepare($conn, "
            SELECT *
            FROM otp_verification
            WHERE mobile_number = ?
            AND verified = 'No'
            ORDER BY id DESC
            LIMIT 1
        ");
        mysqli_stmt_bind_param($stmt, "s", $mobile);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {

            $error = "OTP not found. Please request a new one.";

        } else {

            $row = mysqli_fetch_assoc($result);

            if (strtotime($row['expire_time']) < time()) {

                $error = "OTP Expired. Please request a new one.";

            } elseif (!hash_equals((string)$row['otp'], $entered_otp)) {

                $error = "Invalid OTP.";

            } else {

                /* ===========================
                   OTP Verified — mark it used
                =========================== */
                $upd = mysqli_prepare($conn, "
                    UPDATE otp_verification
                    SET verified = 'Yes'
                    WHERE id = ?
                ");
                mysqli_stmt_bind_param($upd, "i", $row['id']);
                mysqli_stmt_execute($upd);

                /* ===========================
                   Generate a unique Application ID
                   Format: APP-YYYYMMDD-XXXX
                =========================== */
                $application_id = "APP-" . date("Ymd") . "-" . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

                /* ===========================
                   Insert enrollment (prepared statement)
                =========================== */
                $student_name = $_SESSION['student_name'];
                $father_name  = $_SESSION['father_name'];
                $email        = $_SESSION['email'];
                $select_class = $_SESSION['select_class'];
                $address      = $_SESSION['address'];

                $ins = mysqli_prepare($conn, "
                    INSERT INTO enrollnow
                    (
                        application_id,
                        student_name,
                        father_name,
                        mobile_number,
                        email,
                        select_class,
                        address,
                        status,
                        email_verified
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', 'Yes')
                ");
                mysqli_stmt_bind_param(
                    $ins,
                    "sssssss",
                    $application_id,
                    $student_name,
                    $father_name,
                    $mobile,
                    $email,
                    $select_class,
                    $address
                );
               if (!mysqli_stmt_execute($ins)) {
    die("Enrollment failed: " . mysqli_error($conn));
}

/* ===========================
   STUDENT CONFIRMATION EMAIL
=========================== */
try {

    $teacherMail = getMailer();

    $teacherMail->addAddress("conceptacademyrajnagar@gmail.com","Teacher");

    $teacherMail->Subject = "New Admission Request";

    $teacherMail->Body = "

    <h2>New Admission Request</h2>

    <table border='1' cellpadding='8'>

    <tr>
    <td><b>Application ID</b></td>
    <td>{$application_id}</td>
    </tr>

    <tr>
    <td><b>Student Name</b></td>
    <td>{$student_name}</td>
    </tr>

    <tr>
    <td><b>Father Name</b></td>
    <td>{$father_name}</td>
    </tr>

    <tr>
    <td><b>Class</b></td>
    <td>{$select_class}</td>
    </tr>

    <tr>
    <td><b>Mobile</b></td>
    <td>{$mobile}</td>
    </tr>

    <tr>
    <td><b>Email</b></td>
    <td>{$email}</td>
    </tr>

    </table>

    <br>

    Please login to Teacher Dashboard.

    ";

    $teacherMail->send();

}catch(Exception $e){
    // Ignore email error
}
$del = mysqli_prepare($conn,"
DELETE FROM otp_verification
WHERE id=?
");

mysqli_stmt_bind_param($del,"i",$row['id']);
mysqli_stmt_execute($del);
try {

    $mail = getMailer();

    $mail->addAddress($email, $student_name);

    $mail->Subject = "Application Received - Concept Academy";

    $mail->Body = "
    <h2 style='color:#1565C0;'>Concept Academy</h2>

    <p>Dear <b>{$student_name}</b>,</p>

    <p>Thank you for submitting your admission application.</p>

    <table border='1' cellpadding='8' cellspacing='0'>
        <tr>
            <td><b>Application ID</b></td>
            <td>{$application_id}</td>
        </tr>

        <tr>
            <td><b>Class</b></td>
            <td>{$select_class}</td>
        </tr>

        <tr>
            <td><b>Status</b></td>
            <td>Pending Verification</td>
        </tr>
    </table>

    <br>

    <p>Your application has been received successfully.</p>

    <p>Please wait until the teacher approves your admission.</p>

    <br>

    <b>Concept Academy</b>
    ";

    $mail->send();

} catch (Exception $e) {
    // Email fail hone par bhi admission save rahega
}
                /* Clear enrollment session data */
                session_unset();
                session_destroy();

                header("Location: admission_success.php?app=".$application_id);
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify OTP</title>

<style>

*{
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#1565c0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.box{
    background:#fff;
    width:400px;
    max-width:90%;
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

input{
    width:100%;
    padding:12px;
    margin:15px 0;
    font-size:18px;
    text-align:center;
    border:1px solid #ccc;
    border-radius:6px;
    letter-spacing:4px;
}

button{
    width:100%;
    padding:12px;
    background:#1565c0;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#0d47a1;
}

.error{
    color:#c62828;
    margin-top:12px;
    font-size:14px;
}

</style>
</head>

<body>

<div class="box">

<h2>Verify Email OTP</h2>

<p>
OTP sent to
<b><?php echo htmlspecialchars($_SESSION['email']); ?></b>
</p>

<form method="POST" autocomplete="off">

<input
    type="text"
    name="otp"
    maxlength="6"
    inputmode="numeric"
    pattern="[0-9]{6}"
    placeholder="Enter OTP"
    required
    autofocus>

<button type="submit" name="verify">
    Verify OTP
</button>

</form>

<?php if (!empty($error)): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

</div>

</body>
</html>