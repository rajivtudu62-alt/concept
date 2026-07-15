<?php
session_start();
include("db.php");

if(!isset($_GET['id'])){
    die("Invalid Receipt ID");
}

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM payment WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

if(!$row){
    die("Receipt Not Found");
}

if(isset($_SESSION['admin'])){
    $back_page = "admin_dashboard.php";
}
elseif(isset($_SESSION['teacher_id'])){
    $back_page = "fees_management.php";
}
elseif(isset($_SESSION['student_id'])){
    $back_page = "demostudent_dashboard.php";
}
else{
    die("Unauthorized Access");
}
?>

<!DOCTYPE html>

<html>
<head>
<title>Fee Receipt</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f4f6f9;
padding:30px;
}

.receipt{
max-width:800px;
margin:auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.header{
text-align:center;
border-bottom:2px solid #0d47a1;
padding-bottom:15px;
margin-bottom:20px;
}

.header h1{
color:white;
font-size:38px;
font-weight:500;
letter-spacing:2px;
margin:0;
}

.header p{
color:#666;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table td{
padding:12px;
border:1px solid #ddd;
}

.label{
font-weight:bold;
background:#f8f9fa;
width:35%;
}

.print-btn{
margin-top:20px;
padding:12px 20px;
background:#198754;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

.back-btn{
padding:12px 20px;
background:#6c757d;
color:white;
text-decoration:none;
border-radius:8px;
margin-left:10px;
}

@media print{

.print-btn,
.back-btn{
display:none;
}

body{
background:white;
padding:0;
}

.receipt{
box-shadow:none;
}

}
.header{
background:linear-gradient(135deg,#0d47a1,#1565c0);
padding:25px;
border-radius:10px;
margin-bottom:25px;
}

.logo-box{
display:flex;
align-items:center;
justify-content:center;
gap:20px;
}

.logo{
width:80px;
height:80px;
border-radius:50%;
background:white;
padding:5px;
object-fit:cover;
box-shadow:0 4px 10px rgba(0,0,0,.2);
}

.header h1{
color:white;
font-size:42px;
font-weight:700;
letter-spacing:2px;
margin:0;
}

.header p{
color:white;
font-size:18px;
margin-top:8px;
opacity:.95;
}

</style>

</head>

<body>

<div class="receipt">

<div class="header">

<div class="logo-box">

<img src="Image/IMG/CONCEPTLOGO.jpeg"
class="logo">

<div>
<h1>CONCEPT ACADEMY</h1>
<p>Student Fee Collection System</p>
</div>
</div>
</div>

<h3>Receipt No :
CA-<?php echo str_pad($row['id'],5,'0',STR_PAD_LEFT); ?></h3>

<table>

<tr>
<td class="label">Student Name</td>
<td><?php echo $row['student_name']; ?></td>
</tr>

<tr>
<td class="label">User ID</td>
<td><?php echo $row['user_id']; ?></td>
</tr>

<tr>
<td class="label">Class</td>
<td><?php echo $row['class']; ?></td>
</tr>

<tr>
<td class="label">Month</td>
<td><?php echo $row['month']; ?></td>
</tr>

<tr>
<td class="label">Amount</td>
<td>₹<?php echo $row['amount']; ?></td>
</tr>

<tr>
<td class="label">Status</td>
<td><?php echo $row['status']; ?></td>
</tr>

<tr>
<td class="label">Payment Date</td>
<td><?php echo $row['payment_date']; ?></td>
</tr>

</table>

<br><br>

<div style="text-align:right;">
_____________________
<br>
Authorized Signature
</div>

<button class="print-btn"
onclick="window.print()">
🖨 Print Receipt </button>

<a href="<?php echo $back_page; ?>" class="back-btn">⬅ Back</a>
</div>

</body>
</html>
