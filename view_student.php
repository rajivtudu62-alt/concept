<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])){
    header("Location: teacherlogin.php");   // या login.php
    exit();
}

include("db.php");

if(!isset($_GET['id']))
{
    die("Student ID Missing.");
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM student WHERE id='$id'");

if(mysqli_num_rows($query)==0)
{
    die("Student Not Found.");
}

$row = mysqli_fetch_assoc($query);

$photo = "Image/default-user.png";

if (!empty($row['photo'])) {
    $imagePath = "uploads/students/" . $row['photo'];

    if (file_exists($imagePath)) {
        $photo = $imagePath;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Student</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#eef2f7;
padding:30px;
}

.container{
max-width:900px;
margin:auto;
}

.card{
background:#fff;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
overflow:hidden;
}

.header{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
color:#fff;
padding:25px;
text-align:center;
}

.profile{
text-align:center;
padding:25px;
}

.profile img{
width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
border:5px solid #0d6efd;
}

.profile h2{
margin-top:15px;
}

.info{
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
}

table td{
padding:12px;
border-bottom:1px solid #eee;
}

table td:first-child{
font-weight:bold;
width:220px;
background:#f8f9fa;
}

.status{
padding:5px 12px;
border-radius:20px;
color:#fff;
font-size:14px;
}

.active{
background:#198754;
}

.inactive{
background:#dc3545;
}

.buttons{
padding:20px;
text-align:center;
}

.btn{
display:inline-block;
padding:12px 22px;
margin:5px;
border-radius:8px;
text-decoration:none;
color:#fff;
font-weight:bold;
}

.back{
background:#6c757d;
}

.edit{
background:#ffc107;
color:#000;
}

.print{
background:#198754;
}

@media(max-width:768px){

body{
padding:10px;
}

table td{
display:block;
width:100%;
}

table td:first-child{
background:#0d6efd;
color:white;
margin-top:10px;
}

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="header">

<h1>
<i class="fa-solid fa-user-graduate"></i>
Student Profile
</h1>

</div>

<div class="profile">

    <img src="<?php echo $photo; ?>" alt="Student Photo">

    <h2><?php echo htmlspecialchars($row['student_name']); ?></h2>

    <p>Class <?php echo htmlspecialchars($row['class']); ?></p>

</div>

<div class="info">

<table>

<tr>
<td>Student Name</td>
<td><?php echo htmlspecialchars($row['student_name']); ?></td>
</tr>

<tr>
<td>Father Name</td>
<td><?php echo htmlspecialchars($row['father_name']); ?></td>
</tr>

<tr>
<td>Class</td>
<td><?php echo $row['class']; ?></td>
</tr>

<tr>
<td>Mobile</td>
<td><?php echo htmlspecialchars($row['mobile']); ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
</tr>

<tr>
<td>Address</td>
<td><?php echo nl2br(htmlspecialchars($row['address'])); ?></td>
</tr>

<tr>
<td>Admission Date</td>
<td><?php echo $row['admission_date']; ?></td>
</tr>

<tr>
<td>User ID</td>
<td><?php echo htmlspecialchars($row['user_id']); ?></td>
</tr>

<tr>
<td>Status</td>

<td>

<span class="status <?php echo strtolower($row['status'])=='active'?'active':'inactive'; ?>">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</td>

</tr>

</table>

</div>

<div class="buttons">

<a href="student_list.php" class="btn back">
<i class="fa fa-arrow-left"></i>
Back
</a>

<a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn edit">
<i class="fa fa-pen"></i>
Edit
</a>

<a href="#" onclick="window.print()" class="btn print">
<i class="fa fa-print"></i>
Print
</a>

</div>

</div>

</div>

</body>
</html>