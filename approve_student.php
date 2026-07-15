<?php
include("db.php");

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM enrollnow WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

$user_id = "STU".rand(1000,9999);

$password = substr(
    str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'),
    0,
    8
);

$hashed_password =
password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn,
"INSERT INTO students
(student_name,father_name,class,mobile,user_id,password)
VALUES
(
'".$row['student_name']."',
'".$row['father_name']."',
'".$row['select_class']."',
'".$row['mobile_number']."',
'$user_id',
'$hashed_password'
)");

mysqli_query($conn,
"UPDATE enrollnow
SET status='Approved'
WHERE id='$id'");

echo "
<h2>Student Approved Successfully</h2>

User ID : $user_id <br><br>

Password : $password
";
?>