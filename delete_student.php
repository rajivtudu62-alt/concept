<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])){
    header("Location: teacherlogin.php");   // या login.php
    exit();
}

include("db.php");

if(!isset($_GET['id'])){
    header("Location: student_list.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn,"SELECT photo FROM student WHERE id='$id'");

if(mysqli_num_rows($result)==0){
    echo "<script>
    alert('Student not found.');
    window.location='student_list.php';
    </script>";
    exit();
}

$row = mysqli_fetch_assoc($result);

if(!empty($row['photo']) && file_exists($row['photo'])){
    @unlink($row['photo']);
}

$delete = mysqli_query($conn,"DELETE FROM student WHERE id='$id'");

if($delete){
    echo "<script>
    alert('Student deleted successfully.');
    window.location='student_list.php';
    </script>";
}else{
    echo "<script>
    alert('Unable to delete student.');
    window.location='student_list.php';
    </script>";
}
?>