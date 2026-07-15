
<?php
session_start();

// Agar teacher login hua tha to uska session hata do
unset($_SESSION['teacher_id']);
unset($_SESSION['teacher_name']);
unset($_SESSION['teacher']);

include("db.php");

$userid = $_POST['userid'];
$password = $_POST['password'];
$query = mysqli_query($conn,
"SELECT * FROM student WHERE user_id='$userid'");

if(mysqli_num_rows($query) > 0)
{
    $student = mysqli_fetch_assoc($query);

    if(password_verify($password, $student['password']))
    {
        $_SESSION['student_id'] = $student['id'];
$_SESSION['student_name'] = $student['student_name'];
$_SESSION['user_id'] = $student['user_id'];
$_SESSION['class'] = $student['class'];

if($student['must_change_password'] == 1)
{
    header("Location: change_password.php");
    exit();
}

header("Location: demostudent_dashboard.php");
exit();
    }
    else
    {
        header("Location: studentlogin.php?error=1");
        exit();
    }
}
else
{
    header("Location: studentlogin.php?error=1");
    exit();
}
?>