<?php
session_start();
include("db.php");

// Agar student login hua tha to uska session hata do
unset($_SESSION['student_id']);
unset($_SESSION['student_name']);
unset($_SESSION['user_id']);
unset($_SESSION['class']);

$user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM teachers WHERE user_id='$user_id'");

if(mysqli_num_rows($query) > 0)
{
    $row = mysqli_fetch_assoc($query);

    // Hashed Password Verify
    if(password_verify($password, $row['password']))
    {
        $_SESSION['teacher_id'] = $row['id'];
$_SESSION['teacher_user_id'] = $row['user_id'];
$_SESSION['teacher_name'] = $row['teacher_name'];
        header("Location: teacher_dashboard.php");
        exit();
    }
    else
    {
        $_SESSION['error'] = "Invalid User ID or Password!";
        header("Location: teacherlogin.php");
        exit();
    }
}
else
{
    $_SESSION['error'] = "Invalid User ID or Password!";
    header("Location: teacherlogin.php");
    exit();
}
?>