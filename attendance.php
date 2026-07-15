
<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];

$student_query = mysqli_query($conn,
"SELECT * FROM student WHERE id='$id'");

$student = mysqli_fetch_assoc($student_query);

$user_id = $student['user_id'];

$attendance_query = mysqli_query($conn,
"SELECT * FROM attendance
WHERE user_id='$user_id'
ORDER BY attendance_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Attendance History</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#eef2ff;
    padding:30px;
}

.container{
    max-width:900px;
    margin:auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

h2{
    color:#2563eb;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
}

th,td{
    padding:12px;
    text-align:center;
    border:1px solid #ddd;
}

.present{
    color:green;
    font-weight:bold;
}

.absent{
    color:red;
    font-weight:bold;
}

.back-btn{
    display:inline-block;
    margin-bottom:20px;
    background:#2563eb;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:8px;
}

</style>
</head>

<body>

<div class="container">

<a href="demostudent_dashboard.php" class="back-btn">
← Back to Dashboard
</a>

<div class="card">

<h2>
<i class="fa fa-calendar-check"></i>
 Attendance History
</h2>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($attendance_query)){ ?>

<tr>

<td>
<?php echo date("d-m-Y",
strtotime($row['attendance_date'])); ?>
</td>

<td>

<?php
if($row['status']=="Present"){
    echo "<span class='present'>Present</span>";
}else{
    echo "<span class='absent'>Absent</span>";
}
?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
