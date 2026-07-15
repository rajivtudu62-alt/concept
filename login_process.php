
<?php

session_start();

$conn = new mysqli("localhost", "root", "", "phpmyadmin1");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if(isset($_POST['login'])){

    $userid = trim($_POST['userid']);
    $password = trim($_POST['password']);
    

    $sql = "SELECT * FROM registationform WHERE Username='$userid'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){

        $row = $result->fetch_assoc();

        // Verify hashed password
        if(password_verify($password, $row['Password'])){

            $_SESSION['userid'] = $row['Username'];
            $_SESSION['fullname'] = $row['Fullname'];
            $_SESSION['username'] = $row['Username'];

            header("Location: dashboard.php");
            exit();
        }
    }

    header("Location: login.php?error=1");
    exit();
}
?>
