
<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];

$query = mysqli_query($conn,
"SELECT * FROM student WHERE id='$id'");

$student = mysqli_fetch_assoc($query);

$student_class = $student['class'];

$materials = mysqli_query($conn,
"SELECT * FROM study_materials
WHERE class='$student_class'
ORDER BY id DESC");

$total_materials = mysqli_num_rows($materials);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Study Materials | Concept Academy</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f1f5f9;
}

/* Header */

.header{
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    color:white;
    text-align:center;
    padding:30px 20px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.logo{
    width:90px;
    height:90px;
    border-radius:50%;
    border:4px solid white;
    object-fit:cover;
    margin-bottom:10px;
}

.header h1{
    margin:10px 0;
}

.student-info{
    display:inline-block;
    margin-top:12px;
    background:rgba(255,255,255,.15);
    padding:10px 20px;
    border-radius:30px;
    font-weight:600;
}

/* Container */

.container{
    width:90%;
    max-width:1100px;
    margin:25px auto;
}

/* Count Card */

.count-card{
    background:linear-gradient(135deg,#2563eb,#4f46e5);
    color:white;
    border-radius:20px;
    padding:25px;
    text-align:center;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(37,99,235,.25);
}

.count-card h1{
    font-size:45px;
    margin-top:10px;
}

/* Material Card */

.material-card{
    background:white;
    border-radius:18px;
    padding:20px;
    margin-bottom:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.material-card:hover{
    transform:translateY(-5px);
}

.material-title{
    font-size:22px;
    font-weight:700;
    color:#1e293b;
    margin-bottom:10px;
}

.info{
    color:#64748b;
    margin-bottom:8px;
}

.download-btn{
    display:inline-block;
    margin-top:12px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:12px 18px;
    border-radius:10px;
    font-weight:600;
}

.download-btn:hover{
    background:#1d4ed8;
}

.empty{
    background:white;
    border-radius:18px;
    padding:40px;
    text-align:center;
    color:#64748b;
    font-size:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.back-btn{
    display:inline-block;
    margin-top:15px;
    background:white;
    color:#1976d2;
    text-decoration:none;
    padding:10px 18px;
    border-radius:10px;
    font-weight:bold;
}

.back-btn:hover{
    background:#f8fafc;
}

</style>
</head>
<body>

<div class="header">

<img src="Image/IMG/CONCEPTLOGO.jpeg"
class="logo">

<h1>📚 Study Materials</h1>

<p>Concept Academy Rajnagar</p>

<div class="student-info">
👨‍🎓 <?php echo $student['student_name']; ?>
&nbsp; | &nbsp;
🎓 Class <?php echo $student['class']; ?>
</div>

<br>

<a href="demostudent_dashboard.php"
class="back-btn">
⬅ Back Dashboard
</a>

</div>

<div class="container">

<div class="count-card">
<h2>Total Materials Available</h2>
<h1><?php echo $total_materials; ?></h1>
</div>

<?php
if($total_materials > 0){

mysqli_data_seek($materials,0);

while($row=mysqli_fetch_assoc($materials)){
?>

<div class="material-card">

<div class="material-title">
📄 <?php echo $row['title']; ?>
</div>

<div class="info">
🎓 Class :
<?php echo $row['class']; ?>
</div>

<div class="info">
📅 Upload Date :
<?php echo $row['upload_date']; ?>
</div>

<a class="download-btn"
href="uploads/<?php echo $row['file_name']; ?>"
download>
<i class="fa fa-download"></i>
Download Material
</a>

</div>

<?php
}
}else{
?>

<div class="empty">
📚 No Study Material Available For Your Class
</div>

<?php } ?>

</div>

</body>
</html>
