<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: studentlogin.php");
    exit();
}

include("db.php");

$user_id = $_SESSION['user_id'];
//echo "Session User ID: " . $user_id . "<br>";

$student_query = mysqli_query($conn,
"SELECT * FROM student WHERE user_id='$user_id'");

//echo "Rows: " . mysqli_num_rows($student_query);

$student = mysqli_fetch_assoc($student_query);

//print_r($student);
$user_id = $_SESSION['user_id'];

$student_query = mysqli_query($conn,
"SELECT * FROM student
WHERE user_id='$user_id'");

$student = mysqli_fetch_assoc($student_query);

$fee_query = mysqli_query($conn,
"SELECT * FROM payment
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT 1");

$fee = mysqli_fetch_assoc($fee_query);
?>

<!DOCTYPE html>

<html>
<head>
<title>Fee Status | Concept Academy</title>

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
background:#eef2f7;
}

.header{
background:linear-gradient(135deg,#0d47a1,#1565c0);
padding:25px;
color:white;
}

.header-content{
display:flex;
align-items:center;
justify-content:center;
gap:20px;
flex-wrap:wrap;
text-align:center;
}

.logo{
width:80px;
height:80px;
border-radius:50%;
background:white;
padding:5px;
object-fit:cover;
}

.container{
max-width:900px;
margin:30px auto;
padding:20px;
}

.fee-card{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.title{
text-align:center;
color:#0d47a1;
margin-bottom:25px;
}

.info-box{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:15px;
margin-bottom:25px;
}

.info{
background:#f8f9fa;
padding:15px;
border-radius:12px;
}

.info strong{
display:block;
color:#666;
margin-bottom:5px;
}

.status-paid{
background:linear-gradient(135deg,#198754,#20c997);
color:white;
padding:12px 25px;
border-radius:30px;
display:inline-block;
font-weight:bold;
}

.status-pending{
background:linear-gradient(135deg,#dc3545,#ff6b6b);
color:white;
padding:12px 25px;
border-radius:30px;
display:inline-block;
font-weight:bold;
}

.status-box{
text-align:center;
margin:25px 0;
}

.receipt-btn{
display:inline-block;
margin-top:20px;
padding:12px 20px;
background:#0d6efd;
color:white;
text-decoration:none;
border-radius:10px;
}

.receipt-btn:hover{
background:#0b5ed7;
}

.no-fee{
background:#fff3cd;
color:#856404;
padding:20px;
border-radius:12px;
text-align:center;
font-weight:bold;
}
/* ==========================
   RESPONSIVE DESIGN
========================== */

@media (max-width:992px){

.container{
    max-width:95%;
    padding:15px;
}

.header{
    padding:20px 15px;
}

.header-content{
    flex-direction:column;
    text-align:center;
}

.logo{
    width:70px;
    height:70px;
}

.header h1{
    font-size:28px;
}

.header p{
    font-size:14px;
}

.fee-card{
    padding:25px 20px;
}

}

@media (max-width:768px){

body{
    background:#f5f7fb;
}

.container{
    margin:20px auto;
    padding:12px;
}

.fee-card{
    padding:20px 15px;
    border-radius:15px;
}

.title{
    font-size:24px;
}

.info-box{
    grid-template-columns:1fr;
    gap:12px;
}

.info{
    padding:14px;
}

.status-paid,
.status-pending{
    display:block;
    width:100%;
    font-size:15px;
    padding:14px;
}

.receipt-btn{
    display:block;
    width:100%;
    text-align:center;
    margin-top:15px;
}

}

@media (max-width:480px){

.header{
    padding:18px 10px;
}

.logo{
    width:60px;
    height:60px;
}

.header h1{
    font-size:22px;
}

.header p{
    font-size:12px;
}

.title{
    font-size:20px;
}

.info{
    font-size:14px;
}

.info strong{
    font-size:13px;
}

.status-paid,
.status-pending{
    font-size:14px;
}

.receipt-btn{
    padding:12px;
    font-size:14px;
}

.no-fee{
    padding:15px;
    font-size:14px;
}

}
</style>

</head>

<body>

<div class="header">

<div class="header-content">

<img src="Image/IMG/CONCEPTLOGO.jpeg"
class="logo">

<div>
<h1>🏫 CONCEPT ACADEMY</h1>
<p>📍 Rajnagar, Seraikela-Kharsawan, Jharkhand</p>
<p>Student Dashboard → Fee Status</p>
</div>

</div>

</div>

<div class="container">

<div class="fee-card">

<h2 class="title">
💰 My Fee Status
</h2>

<div class="info-box">

<div class="info">
<strong>Student Name</strong>
<?php echo $student['student_name']; ?>
</div>

<div class="info">
<strong>User ID</strong>
<?php echo $student['user_id']; ?>
</div>

<div class="info">
<strong>Class</strong>
<?php echo $student['class']; ?>
</div>

</div>

<?php if($fee){ ?>

<div class="status-box">

<?php
if($fee['status']=="Paid")
{
echo "<span class='status-paid'>
✅ Fee Paid Successfully
</span>";
}
else
{
echo "<span class='status-pending'>
❌ Fee Pending
</span>";
}
?>

</div>

<div class="info-box">

<div class="info">
<strong>Month</strong>
<?php echo $fee['month']; ?>
</div>

<div class="info">
<strong>Amount</strong>
₹<?php echo $fee['amount']; ?>
</div>

<div class="info">
<strong>Payment Date</strong>
<?php echo $fee['payment_date']; ?>
</div>

</div>

<a href="fee_receipt.php?id=<?php echo $fee['id']; ?>&from=student"
class="receipt-btn">
🖨 Download Receipt
</a>
<div style="text-align:center; margin-top:25px;">
    <a href="demostudent_dashboard.php" class="receipt-btn">
        🏠 Back to Student Dashboard
    </a>
</div>
<?php } else { ?>

<div class="no-fee">

⚠ No Fee Record Found

<br><br>

Please Contact Office

</div>

<?php } ?>

</div>

</div>

</body>
</html>
