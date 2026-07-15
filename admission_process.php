<?php

include "db1.php";

$student_name = $_POST['student_name'];
$father_name = $_POST['father_name'];
$mobile = $_POST['mobile'];
$student_class = $_POST['student_class'];
$address = $_POST['address'];

$sql = "INSERT INTO enrollnow
(`Student Name`,`Father's Name`,`Mobile Number`,`Select Class`,`Address`)
VALUES
('$student_name','$father_name','$mobile','$student_class','$address')";

if(mysqli_query($conn,$sql)){
    echo "<h2>Admission Submitted Successfully</h2>";
}else{
    echo mysqli_error($conn);
}

?>