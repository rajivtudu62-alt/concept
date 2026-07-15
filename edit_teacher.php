<?php
include("db3.php");

if(!isset($_GET['id']))
{
    die("Invalid Request");
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM teachers WHERE id='$id'");

if(mysqli_num_rows($result)==0)
{
    die("Teacher Not Found");
}

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $teacher_name  = mysqli_real_escape_string($conn,$_POST['teacher_name']);
    $mobile        = mysqli_real_escape_string($conn,$_POST['mobile']);
    $email         = mysqli_real_escape_string($conn,$_POST['email']);
    $subject       = mysqli_real_escape_string($conn,$_POST['subject']);
    $qualification = mysqli_real_escape_string($conn,$_POST['qualification']);
    $experience    = mysqli_real_escape_string($conn,$_POST['experience']);
    $description   = mysqli_real_escape_string($conn,$_POST['description']);
    $status        = mysqli_real_escape_string($conn,$_POST['status']);
    // Current Photo
    $photo = $row['photo'];

    // New Photo Upload
    if(isset($_FILES['photo']) && $_FILES['photo']['error']==0)
    {
        $photo = time()."_".$_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "uploads/teachers/".$photo
        );
    }

    $update = mysqli_query($conn,"UPDATE teachers SET
    teacher_name='$teacher_name',
    mobile='$mobile',
    email='$email',
    subject='$subject',
    qualification='$qualification',
    experience='$experience',
    description='$description',
    photo='$photo',
    status='$status'
    WHERE id='$id'
");

    if($update)
    {
        echo "<script>
        alert('Teacher Updated Successfully');
        window.location='teacher_list.php';
        </script>";
        exit();
    }
    else
    {
        die(mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Teacher | Concept Academy</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6f9;
}

.header{
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    color:white;
    text-align:center;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
}

.header h1{
    font-size:32px;
}

.header p{
    margin-top:5px;
}

.container{
    width:100%;
    max-width:1000px;
    margin:auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.card h2{
    text-align:center;
    color:#0d47a1;
    margin-bottom:20px;
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:8px;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:20px;
    font-size:16px;
}

button{
    width:100%;
    background:#0d47a1;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1565c0;
}

.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#0d47a1;
    font-weight:bold;
}
.logo{
    width:90px;
    height:90px;
    margin:0 auto 15px;
}

.logo img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #2563eb;
    box-shadow:0 10px 25px rgba(37,99,235,.35);
}
.btn-group{
    display:flex;
    gap:15px;
    margin-top:25px;
}

.btn-group .btn{
    flex:1;
    height:55px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    border:none;
    border-radius:12px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.update-btn{
    background:#1d4ed8;
    color:#fff;
}

.update-btn:hover{
    background:#1e40af;
}

.list-btn{
    background:#0f766e;
    color:#fff;
}

.list-btn:hover{
    background:#115e59;
}

.dashboard-btn{
    background:#475569;
    color:#fff;
}

.dashboard-btn:hover{
    background:#334155;
}

@media(max-width:768px){

.btn-group{
    flex-direction:column;
}

}
.card{
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
    margin-top:30px;
}
/* ==========================
   Responsive
========================== */

@media (max-width:992px){

.container{
    width:95%;
    max-width:800px;
}

.card{
    padding:25px;
}

}

@media (max-width:768px){

body{
    padding:15px;
}

.container{
    width:100%;
    max-width:100%;
}

.card{
    padding:20px;
    border-radius:12px;
}

.header h1{
    font-size:26px;
}

.header p{
    font-size:14px;
}

.card h2{
    font-size:24px;
}

.logo{
    width:70px;
    height:70px;
}

input,
textarea,
select{
    font-size:15px;
    padding:12px;
}

.teacher-photo{
    width:100px;
    height:100px;
}

.btn-group{
    flex-direction:column;
    gap:12px;
}

.btn-group .btn{
    width:100%;
    height:50px;
    font-size:15px;
}

}

@media (max-width:480px){

body{
    padding:10px;
}

.card{
    padding:15px;
}

.header h1{
    font-size:22px;
}

.header p{
    font-size:13px;
}

.card h2{
    font-size:20px;
}

.logo{
    width:60px;
    height:60px;
}

label{
    font-size:14px;
}

input,
textarea,
select{
    font-size:14px;
    padding:10px;
}

.teacher-photo{
    width:80px;
    height:80px;
}

.btn-group .btn{
    height:45px;
    font-size:14px;
}

}
</style>

</head>
<body>
 <div class="header">
            <div class="logo">
                <img src="Image/IMG/CONCEPTLOGO.jpeg">
            </div>
    <h1>🎓 Concept Academy</h1>
    <p>Teacher Management System</p>
</div>

<div class="container">

<div class="card">

<h2>Edit Teacher</h2>

<form method="POST" enctype="multipart/form-data">


<label>Teacher Name</label>
<input type="text" name="teacher_name"
value="<?php echo $row['teacher_name']; ?>" required>

<label>Mobile</label>
<input type="text" name="mobile"
value="<?php echo $row['mobile']; ?>" required>

<label>Email</label>
<input type="email" name="email"
value="<?php echo $row['email']; ?>" required>

<label>Subject</label>
<input type="text" name="subject"
value="<?php echo $row['subject']; ?>" required>

<label>Qualification</label>
<input type="text" name="qualification"
value="<?php echo $row['qualification']; ?>" required>

<label>Experience</label>
<input type="text" name="experience"
value="<?php echo $row['experience']; ?>" required>

<label>About Teacher</label>
<textarea name="description"><?php echo $row['description']; ?></textarea>

<label>Current Photo</label><br>
<img src="uploads/teachers/<?php echo $row['photo']; ?>"
width="120" style="border-radius:10px;"><br><br>

<label>Change Photo</label>
<input type="file" name="photo">

<label>Status</label>
<select name="status">
    <option value="1" <?php if($row['status']==1) echo "selected"; ?>>Active</option>
    <option value="0" <?php if($row['status']==0) echo "selected"; ?>>Inactive</option>
</select>

<div class="btn-group">

    <button type="submit" class="btn update-btn" name="update">
        💾 Update Teacher
    </button>

    <a href="teacher_list.php" class="btn list-btn">
        📋 Teacher List
    </a>

    <a href="admin_dashboard.php" class="btn dashboard-btn">
        🏠 Dashboard
    </a>

</div>

</div>

</body>
</html>
