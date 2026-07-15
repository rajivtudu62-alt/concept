<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])){
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: student_list.php");
    exit();
}

$id = (int)$_POST['id'];

$student_name   = mysqli_real_escape_string($conn,$_POST['student_name']);
$father_name    = mysqli_real_escape_string($conn,$_POST['father_name']);
$class          = mysqli_real_escape_string($conn,$_POST['class']);
$mobile         = mysqli_real_escape_string($conn,$_POST['mobile']);
$email          = mysqli_real_escape_string($conn,$_POST['email']);
$address        = mysqli_real_escape_string($conn,$_POST['address']);
$admission_date = mysqli_real_escape_string($conn,$_POST['admission_date']);
$status         = mysqli_real_escape_string($conn,$_POST['status']);

$photo = $_POST['old_photo'];

// ================= PHOTO UPLOAD =================
if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){

    $folder = "uploads/students/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = array("jpg","jpeg","png","webp");

    if(in_array($ext,$allowed)){

        // New File Name
        $newPhoto = time().".".$ext;

        $target = $folder.$newPhoto;

        if(move_uploaded_file($_FILES['photo']['tmp_name'],$target)){

            // Delete Old Photo
            if(!empty($_POST['old_photo']) && file_exists($folder.$_POST['old_photo'])){
                unlink($folder.$_POST['old_photo']);
            }

            // Save only filename
            $photo = $newPhoto;
        }
    }
}
// =================================================

$sql = "UPDATE student SET
student_name='$student_name',
father_name='$father_name',
class='$class',
mobile='$mobile',
email='$email',
address='$address',
admission_date='$admission_date',
status='$status',
photo='$photo'
WHERE id='$id'";

if(mysqli_query($conn,$sql)){
    echo "<script>
        alert('Student Updated Successfully');
        window.location='student_list.php';
    </script>";
}else{
    echo "Database Error : ".mysqli_error($conn);
}
?>