<?php
session_start();
include("db.php");

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$sql = "SELECT * FROM admins
        WHERE username='$username'
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    // Admin ka record fetch karo
    $admin = mysqli_fetch_assoc($result);

    // Session create karo
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin']    = $admin['username'];

    header("Location: admin_dashboard.php");
    exit();

}else{

    $_SESSION['error'] = "Invalid User ID or Password";
    header("Location: adminlogin.php");
    exit();

}
?>