<?php
include("db.php");

if(!isset($_GET['id']))
{
    die("Invalid Request");
}

$id = (int)$_GET['id'];

// Teacher Data
$result = mysqli_query($conn,"SELECT photo FROM teachers WHERE id='$id'");

if(mysqli_num_rows($result) > 0)
{
    $row = mysqli_fetch_assoc($result);

    if(!empty($row['photo']) && file_exists("uploads/teachers/".$row['photo']))
    {
        unlink("uploads/teachers/".$row['photo']);
    }

    mysqli_query($conn,"DELETE FROM teachers WHERE id='$id'");
}

header("Location: teacher_list.php");
exit();
?>