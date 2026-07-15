<?php
session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

$class = isset($_GET['class']) ? mysqli_real_escape_string($conn,$_GET['class']) : '';

if($class==''){
    header("Location: teacher_dashboard.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM student WHERE class='$class' ORDER BY student_name ASC");

$total = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Concept Academy | Class <?php echo $class; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<!--================ HEADER =================-->

<header class="top-header">

<div class="logo-box">

<img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Logo">

<div>

<h2>Concept Academy</h2>

<p>Excellence In Education</p>

</div>

</div>

<div class="header-right">

<a href="teacher_dashboard.php" class="dashboard-btn">

<i class="fa-solid fa-table-columns"></i>

Dashboard

</a>

</div>

</header>

<!--================ PAGE TITLE =================-->

<section class="page-title">

<div>

<h1>

<i class="fa-solid fa-graduation-cap"></i>

Class <?php echo $class; ?> Student

</h1>

<p>

Manage and View Students of Class <?php echo $class; ?>

</p>

</div>

<div>

<span class="today">

<i class="fa-solid fa-calendar-days"></i>

<?php echo date("d M Y"); ?>

</span>

</div>

</section>

<!--================ STATS =================-->

<section class="stats">

<div class="card blue">

<div class="icon">

<i class="fa-solid fa-users"></i>

</div>

<div>

<h2><?php echo $total; ?></h2>

<p>Total Students</p>

</div>

</div>

<div class="card green">

<div class="icon">

<i class="fa-solid fa-school"></i>

</div>

<div>

<h2>Class <?php echo $class; ?></h2>

<p>Current Class</p>

</div>

</div>

<div class="card orange">

<div class="icon">

<i class="fa-solid fa-calendar"></i>

</div>

<div>

<h2><?php echo date("d M Y"); ?></h2>

<p>Today</p>

</div>

</div>

</section>

<!--================ TABLE CARD =================-->

<div class="table-card">

<div class="toolbar">

<div class="search-box">

<i class="fa fa-search"></i>

<input
type="text"
id="searchInput"
placeholder="Search Student...">

</div>

<div class="toolbar-btns">

<button onclick="window.print()" class="print-btn">

<i class="fa fa-print"></i>

Print

</button>

<button class="excel-btn">

<i class="fa-solid fa-file-excel"></i>

Excel

</button>

</div>

</div>

<table id="studentTable">

<thead>

<tr>

<th>#</th>

<th>Student Name</th>

<th>Father Name</th>

<th>Mobile</th>

<th>User ID</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$i=1;

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $i++; ?></td>

<td>

<div class="student">

<div class="avatar">

<?php echo strtoupper(substr($row['student_name'],0,1)); ?>

</div>

<?php echo htmlspecialchars($row['student_name']); ?>

</div>

</td>

<td><?php echo htmlspecialchars($row['father_name']); ?></td>

<td><?php echo htmlspecialchars($row['mobile']); ?></td>

<td><?php echo htmlspecialchars($row['user_id']); ?></td>

<td>

<a href="view_student.php?id=<?php echo $row['id']; ?>" class="view">

<i class="fa fa-eye"></i>

</a>

<a href="edit_student.php?id=<?php echo $row['id']; ?>" class="edit">

<i class="fa fa-pen"></i>

</a>

<a href="delete_student.php?id=<?php echo $row['id']; ?>" class="delete">

<i class="fa fa-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<footer>

© <?php echo date("Y"); ?>

Concept Academy | All Rights Reserved

</footer>

<script src="script.js"></script>

</body>

</html>