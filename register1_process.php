
<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "phpmyadmin1";

$conn = mysqli_connect($server, $username, $password, $database);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$Username = $_POST['Username'];

// Password Hashing
$Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO registationform
(Fullname, Email, mobile_number, Username, Password, dt)
VALUES
('$fullname', '$email', '$mobile', '$Username', '$Password', NOW())";

if(mysqli_query($conn, $sql)){
    echo "Registration Successful!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>
