<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])){
    header("Location: teacherlogin.php");   // या login.php
    exit();
}

include("db.php");

if(!isset($_GET['id'])){
    die("Student ID Missing");
}
$id=(int)$_GET['id'];
$res=mysqli_query($conn,"SELECT * FROM student WHERE id='$id'");
if(mysqli_num_rows($res)==0){
    die("Student not found");
}
$row=mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Student</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#eef2f7;padding:25px}
.container{max-width:900px;margin:auto;background:#fff;padding:25px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,.1)}
h2{text-align:center;color:#0d6efd;margin-bottom:20px}
.row{display:grid;grid-template-columns:1fr 1fr;gap:15px}
.group{display:flex;flex-direction:column}
label{margin-bottom:6px;font-weight:bold}
input,select,textarea{padding:10px;border:1px solid #ccc;border-radius:8px}
textarea{height:90px;resize:vertical}
.photo{text-align:center;margin-bottom:20px}
.photo img{width:130px;height:130px;border-radius:50%;object-fit:cover;border:4px solid #0d6efd}
.buttons{margin-top:20px;text-align:center}
.btn{display:inline-block;padding:12px 20px;border:none;border-radius:8px;text-decoration:none;cursor:pointer}
.save{background:#0d6efd;color:#fff}
.back{background:#6c757d;color:#fff}
@media(max-width:768px){.row{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="container">
<h2><i class="fa fa-user-pen"></i> Edit Student</h2>

<form action="update_student.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="old_photo" value="<?php echo htmlspecialchars($row['photo']); ?>">

<div class="photo">
<?php
$img = "Image/default-user.png";

if (!empty($row['photo']) && file_exists("uploads/students/" . $row['photo'])) {
    $img = "uploads/students/" . $row['photo'];
}
?>
<img src="<?php echo $img; ?>" id="preview">
<br><br>
<input type="file" name="photo" accept="image/*" onchange="previewImage(event)">
</div>

<div class="row">
<div class="group">
<label>Student Name</label>
<input type="text" name="student_name" required value="<?php echo htmlspecialchars($row['student_name']); ?>">
</div>

<div class="group">
<label>Father Name</label>
<input type="text" name="father_name" required value="<?php echo htmlspecialchars($row['father_name']); ?>">
</div>

<div class="group">
<label>Class</label>
<select name="class" required>
<?php
for($i=6;$i<=12;$i++){
$s=$row['class']==$i?"selected":"";
echo "<option value='$i' $s>Class $i</option>";
}
?>
</select>
</div>

<div class="group">
<label>Mobile</label>
<input type="text" name="mobile" value="<?php echo htmlspecialchars($row['mobile']); ?>">
</div>

<div class="group">
<label>Email</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
</div>

<div class="group">
<label>Admission Date</label>
<input type="date" name="admission_date" value="<?php echo $row['admission_date']; ?>">
</div>

<div class="group">
<label>Status</label>
<select name="status">
<option value="Active" <?php if($row['status']=="Active") echo "selected"; ?>>Active</option>
<option value="Inactive" <?php if($row['status']=="Inactive") echo "selected"; ?>>Inactive</option>
</select>
</div>

<div class="group">
<label>User ID</label>
<input type="text" readonly value="<?php echo htmlspecialchars($row['user_id']); ?>">
</div>

<div class="group" style="grid-column:1/-1">
<label>Address</label>
<textarea name="address"><?php echo htmlspecialchars($row['address']); ?></textarea>
</div>
</div>

<div class="buttons">
<button class="btn save" type="submit"><i class="fa fa-save"></i> Update Student</button>
<a class="btn back" href="student_list.php"><i class="fa fa-arrow-left"></i> Back</a>
</div>

</form>
</div>

<script>
function previewImage(e){
const reader=new FileReader();
reader.onload=function(){
document.getElementById('preview').src=reader.result;
}
reader.readAsDataURL(e.target.files[0]);
}
</script>

</body>
</html>
