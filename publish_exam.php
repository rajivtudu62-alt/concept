<?php
session_start();

// ===========================================
// Admin Login Check
// ===========================================
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");
include("mail_config.php");   // getMailer()

$msg = "";

// ===========================================
// Check Exam ID
// ===========================================
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_exam.php");
    exit();
}

$exam_id = intval($_GET['id']);
// ===========================================
// Fetch Exam Details
// ===========================================
$examStmt = mysqli_prepare($conn, "
SELECT *
FROM exams
WHERE id = ?
");

mysqli_stmt_bind_param($examStmt, "i", $exam_id);
mysqli_stmt_execute($examStmt);

$examResult = mysqli_stmt_get_result($examStmt);

if (mysqli_num_rows($examResult) == 0) {
    die("Exam not found.");
}

$exam = mysqli_fetch_assoc($examResult);
// ===========================================
// Fetch Students
// ===========================================
$class = str_replace("Class ", "", $exam['class']);

$studentStmt = mysqli_prepare($conn,"
SELECT
student_name,
email
FROM student
WHERE class = ?
AND email IS NOT NULL
AND email != ''
");
// ===========================================
// Already Published?
// ===========================================
if($exam['status']=="Published"){

    $_SESSION['success']="Exam already published.";

    header("Location: manage_exam.php");
    exit();
}

// ===========================================
// Fetch Subjects
// ===========================================
$subjectStmt = mysqli_prepare($conn,"
SELECT *
FROM exam_subjects
WHERE exam_id=?
ORDER BY exam_date ASC
");

mysqli_stmt_bind_param($subjectStmt,"i",$exam_id);
mysqli_stmt_execute($subjectStmt);

$subjects = mysqli_stmt_get_result($subjectStmt);

if(mysqli_num_rows($subjects)==0){

    $_SESSION['error']="Please add subjects before publishing.";

    header("Location: manage_exam.php");
    exit();
}

// ===========================================
// Fetch Students
// ===========================================
$studentStmt = mysqli_prepare($conn,"
SELECT
student_name,
email
FROM student
WHERE class = ?
AND email IS NOT NULL
AND email != ''
");

mysqli_stmt_bind_param(
    $studentStmt,
    "s",
    $class
);

mysqli_stmt_execute($studentStmt);

$students = mysqli_stmt_get_result($studentStmt);

mysqli_stmt_execute($studentStmt);

$students = mysqli_stmt_get_result($studentStmt);

mysqli_data_seek($students, 0);
// ===========================================
// Professional HTML Email
// ===========================================

// Subject table
$tableRows = "";

mysqli_data_seek($subjects, 0);

$sl = 1;
while($subject = mysqli_fetch_assoc($subjects)){

    $tableRows .= "
    <tr>
        <td style='padding:10px;border:1px solid #ddd;text-align:center;'>".$sl++."</td>

        <td style='padding:10px;border:1px solid #ddd;'>
            ".$subject['subject']."
        </td>

        <td style='padding:10px;border:1px solid #ddd;text-align:center;'>
            ".date("d M Y",strtotime($subject['exam_date']))."
        </td>

        <td style='padding:10px;border:1px solid #ddd;text-align:center;'>
            ".$subject['exam_time']."
        </td>

        <td style='padding:10px;border:1px solid #ddd;text-align:center;'>
            ".$subject['room_no']."
        </td>

    </tr>";
}
$emailBody = "

<!DOCTYPE html>

<html>

<head>

<meta charset='UTF-8'>

</head>

<body style='margin:0;background:#f4f6f9;font-family:Arial,sans-serif;'>

<div style='max-width:800px;
margin:30px auto;
background:#ffffff;
border-radius:12px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,.15);'>

<!-- Header -->

<div style='background:#0d6efd;
padding:30px;
text-align:center;
color:#fff;'>

<h1 style='margin:0;font-size:32px;'>

📚 Concept Academy

</h1>

<p style='margin-top:10px;font-size:18px;'>

Exam Schedule Published

</p>

</div>

<!-- Body -->

<div style='padding:35px;'>

<h2 style='color:#0d6efd;'>

".$exam['exam_name']."

</h2>

<p>

<b>Class :</b>

".$exam['class']."

</p>

<p>

Dear Student,

</p>

<p>

Your examination schedule has been published.

Please check the complete timetable below.

</p>

<table
width='100%'
cellspacing='0'
style='border-collapse:collapse;
margin-top:25px;'>

<tr style='background:#0d6efd;color:white;'>

<th style='padding:12px;border:1px solid #ddd;'>#</th>

<th style='padding:12px;border:1px solid #ddd;'>Subject</th>

<th style='padding:12px;border:1px solid #ddd;'>Date</th>

<th style='padding:12px;border:1px solid #ddd;'>Time</th>

<th style='padding:12px;border:1px solid #ddd;'>Room</th>

</tr>

".$tableRows."

</table>

<div style='margin-top:35px;
padding:18px;
background:#eaf7ea;
border-left:5px solid green;'>

<strong>

Important Instructions

</strong>

<ul>

<li>Reach the examination hall at least 30 minutes before the exam.</li>

<li>Carry your Admit Card and ID Card.</li>

<li>Electronic gadgets are not allowed.</li>

<li>Follow all examination rules.</li>

</ul>

</div>

<div style='margin-top:30px;
text-align:center;'>

<h3 style='color:#198754;'>

Best of Luck for Your Examination!

</h3>

</div>

</div>

<!-- Footer -->

<div style='background:#2c3e50;
padding:20px;
color:#fff;
text-align:center;'>

Concept Academy

<br>

Email : support@conceptacademy.in

<br>

© ".date("Y")." All Rights Reserved.

</div>

</div>

</body>

</html>

";
// ===========================================
// Send Email to Students
// ===========================================

$successCount = 0;
$failedCount  = 0;

mysqli_data_seek($students, 0);

while ($student = mysqli_fetch_assoc($students)) {

    try {

        $mail = getMailer();

        // Receiver
        $mail->addAddress(
    $student['email'],
    $student['student_name']
);

    

        // Email Subject
        $mail->Subject = "Exam Schedule Published | Concept Academy";

        // Personalized Email
        $studentBody = str_replace(
            "Dear Student",
           "Dear <b>".$student['student_name']."</b>",
            $emailBody
        );

        $mail->isHTML(true);
        $mail->Body = $studentBody;

        $mail->send();

        $successCount++;

        $mail->clearAddresses();
        $mail->clearAttachments();

    } catch (Exception $e) {

    echo "<pre>";
    echo "Student: " . $student['student_name'] . PHP_EOL;
    echo "Email: " . $student['email'] . PHP_EOL;
    echo "PHPMailer Error: " . $mail->ErrorInfo . PHP_EOL;
    echo "Exception: " . $e->getMessage();
    echo "</pre>";
    exit();
}
}

// Update Exam Status
// ===========================================

if ($successCount > 0) {

    $status = "Published";

    $update = mysqli_prepare($conn,"
        UPDATE exams
        SET status = ?
        WHERE id = ?
    ");

    mysqli_stmt_bind_param(
        $update,
        "si",
        $status,
        $exam_id
    );

    mysqli_stmt_execute($update);

    $_SESSION['success'] = "
        Exam published successfully.<br><br>

        <strong>Total Emails Sent :</strong> {$successCount}<br>

        <strong>Failed :</strong> {$failedCount}
    ";

} else {

    $_SESSION['error'] = "
        No email could be sent.<br>
        Exam status was NOT updated.
    ";

}

header("Location: manage_exam.php");
exit();