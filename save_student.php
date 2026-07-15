<?php
include("db.php");
require 'mail_config.php';

/* ===========================
   Form Validation
=========================== */

if (!isset($_POST['create_account'])) {
    die("Invalid Request");
}

$id       = mysqli_real_escape_string($conn, $_POST['id']);
$user_id  = trim($_POST['user_id']);
$password = trim($_POST['password']);

if (empty($password)) {
    die("Password cannot be empty.");
}

/* ===========================
   Duplicate User ID Check
=========================== */

$checkUser = mysqli_query($conn,"
SELECT id
FROM student
WHERE user_id='$user_id'
LIMIT 1
");

if(mysqli_num_rows($checkUser)>0)
{
    die("User ID already exists. Please try again.");
}

/* ===========================
   Password Hash
=========================== */

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

/* ===========================
   Get Student Data
=========================== */

$query = mysqli_query($conn,"
SELECT *
FROM enrollnow
WHERE id='$id'
LIMIT 1
");

if(mysqli_num_rows($query)==0)
{
    die("Student Record Not Found.");
}

$row = mysqli_fetch_assoc($query);

$student_name = $row['student_name'];
$father_name  = $row['father_name'];
$class        = $row['select_class'];
$mobile       = $row['mobile_number'];
$email        = $row['email'];
$address      = $row['address'];
/* ===========================
   Insert Student Account
=========================== */

$insert = mysqli_query($conn,"
INSERT INTO student
(
student_name,
father_name,
class,
mobile,
email,
address,
user_id,
password,
admission_date,
status,
email_status,
must_change_password
)

VALUES
(
'$student_name',
'$father_name',
'$class',
'$mobile',
'$email',
'$address',
'$user_id',
'$hashed_password',
CURDATE(),
'Active',
'Failed',
1
)
");

if(!$insert)
{
    die("Student Insert Failed : ".mysqli_error($conn));
}

/* ===========================
   Approve Admission
=========================== */

$approve = mysqli_query($conn,"
UPDATE enrollnow
SET
status='Approved',
approval_date=NOW()
WHERE id='$id'
");

if(!$approve)
{
    die("Approval Failed : ".mysqli_error($conn));
}
/* ===========================
   Send Login Details to Student
=========================== */

try {

    $mail = getMailer();

    $mail->addAddress($email, $student_name);

    $mail->Subject = "Admission Approved | Concept Academy";

    $mail->Body = "

    <div style='font-family:Arial,sans-serif;padding:20px;'>

        <h2 style='color:#1565C0;'>
            🎉 Congratulations {$student_name}
        </h2>

        <p>
        Your admission has been approved successfully.
        </p>

        <table border='1' cellpadding='10' cellspacing='0'
        style='border-collapse:collapse;width:100%;'>

            <tr>
                <td><b>Student Name</b></td>
                <td>{$student_name}</td>
            </tr>

            <tr>
                <td><b>Class</b></td>
                <td>{$class}</td>
            </tr>

            <tr>
                <td><b>User ID</b></td>
                <td>{$user_id}</td>
            </tr>

            <tr>
                <td><b>Password</b></td>
                <td>{$password}</td>
            </tr>

        </table>

        <br>

        <p>
        Please login using the above User ID and Password.
        </p>

        <p>
        <b>Important:</b> For your security, please change your password after your first login.
        </p>

        <br>

        <p>
        Regards,<br>
        <b>Concept Academy</b>
        </p>

    </div>

    ";

    $mail->send();

    /* Email Sent */
    mysqli_query($conn,"
    UPDATE student
    SET email_status='Sent'
    WHERE user_id='$user_id'
    ");

}
catch(Exception $e)
{

    /* Email Failed */
    mysqli_query($conn,"
    UPDATE student
    SET email_status='Failed'
    WHERE user_id='$user_id'
    ");

    error_log($e->getMessage());
}
/* ===========================
   Success Page
=========================== */
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Account Created Successfully</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:linear-gradient(135deg,#1565c0,#42a5f5);
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
padding:20px;
}

.card{

width:550px;
max-width:100%;
background:#fff;
padding:35px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,.2);
text-align:center;

}

.logo{

width:90px;
height:90px;
border-radius:50%;
border:4px solid #1565c0;
object-fit:cover;
margin-bottom:15px;

}

.success{

font-size:30px;
font-weight:bold;
color:#2e7d32;
margin-bottom:15px;

}

.subtitle{

font-size:17px;
color:#555;
margin-bottom:25px;

}

.info{

background:#f8f9fa;
border-radius:12px;
padding:20px;
text-align:left;
margin-bottom:25px;

}

.info table{

width:100%;
border-collapse:collapse;

}

.info td{

padding:10px;
border-bottom:1px solid #ddd;

}

.info td:first-child{

font-weight:bold;
width:45%;

}

.note{

background:#fff8e1;
padding:15px;
border-left:5px solid orange;
border-radius:8px;
font-size:15px;
margin-bottom:25px;

}

.btn{

display:inline-block;
padding:14px 28px;
background:#1565c0;
color:#fff;
text-decoration:none;
border-radius:8px;
font-weight:bold;
transition:.3s;

}

.btn:hover{

background:#0d47a1;

}

</style>

</head>

<body>

<div class="card">

<img src="Image/IMG/CONCEPTLOGO.jpeg"
class="logo"
alt="Concept Academy">

<div class="success">
✅ Account Created Successfully
</div>

<div class="subtitle">
Student account has been created successfully.
</div>

<div class="info">

<table>

<tr>
<td>Student Name</td>
<td><?php echo htmlspecialchars($student_name); ?></td>
</tr>

<tr>
<td>Class</td>
<td><?php echo htmlspecialchars($class); ?></td>
</tr>

<tr>
<td>User ID</td>
<td><?php echo htmlspecialchars($user_id); ?></td>
</tr>

<tr>
<td>Password</td>
<td><?php echo htmlspecialchars($password); ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo htmlspecialchars($email); ?></td>
</tr>

</table>

</div>

<div class="note">

📧 Login credentials have been sent to the student's registered email address (if email delivery was successful).

</div>

<a
class="btn"
href="pending_student.php?class=<?php echo urlencode($class); ?>">
⬅ Back to Pending Students
</a>

</div>

</body>
</html>