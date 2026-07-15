<?php
session_start();

if(!isset($_SESSION['teacher_id']))
{
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

$fee_not_submitted = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM student s
LEFT JOIN payment p
ON s.user_id = p.user_id
WHERE p.user_id IS NULL")
)['total'];

/* Dashboard Cards */

$total_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'")
)['total'] ?? 0;

$paid_fees = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM payment
WHERE status='Paid'")
)['total'];

$pending_fees = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM payment
WHERE status='Pending'")
)['total'];

$monthly_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'
AND MONTH(payment_date)=MONTH(CURDATE())
AND YEAR(payment_date)=YEAR(CURDATE())")
)['total'] ?? 0;

/* Filters */

$class = $_GET['class'] ?? '';
$month = $_GET['month'] ?? '';

$sql = "SELECT * FROM payment WHERE 1=1";

if($class!='')
{
    $sql .= " AND class='$class'";
}

if($month!='')
{
    $sql .= " AND month='$month'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Fee History</title>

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
padding:25px;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:25px;
}

.card{
padding:25px;
border-radius:18px;
color:white;
}

.card1{background:#6f42c1;}
.card2{background:#198754;}
.card3{background:#dc3545;}
.card4{background:#fd7e14;}

.card h2{
margin-top:10px;
}

.filter-box{
background:white;
padding:20px;
border-radius:15px;
display:flex;
gap:10px;
flex-wrap:wrap;
margin-bottom:20px;
}

.filter-box select,
.filter-box input{
padding:12px;
border:1px solid #ddd;
border-radius:10px;
}

.filter-box button{
padding:12px 20px;
background:#0d6efd;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
}

.table-box{
background:white;
padding:20px;
border-radius:15px;
overflow:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#0d6efd;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

.paid{
background:#198754;
color:white;
padding:6px 15px;
border-radius:20px;
font-weight:bold;
}

.pending{
background:#dc3545;
color:white;
padding:6px 15px;
border-radius:20px;
font-weight:bold;
}

.print-btn{
background:#0d6efd;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
}

.view-btn{
background:#6f42c1;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
margin-left:5px;
}

</style>

</head>

<body>

<div class="header">

<div class="header-content">

<img src="Image/IMG/CONCEPTLOGO.jpeg"
class="logo">

<div>
<h1>CONCEPT ACADEMY</h1>
<p>Teacher Dashboard → Fee History</p>
</div>

</div>

</div>

<div class="container">

<div class="cards">

<div class="card card1">
<h3>💰 Total Collection</h3>
<h2>₹<?php echo $total_collection; ?></h2>
</div>

<div class="card card2">
<h3>🟢 Paid Fees</h3>
<h2><?php echo $paid_fees; ?></h2>
</div>

<div class="card card3">
<h3>❌ Fee Not Submitted</h3>
<h2><?php echo $fee_not_submitted; ?></h2>
</div>

<div class="card card4">
<h3>📅 Monthly Collection</h3>
<h2>₹<?php echo $monthly_collection; ?></h2>
</div>

</div>

<form method="GET">

<div class="filter-box">

<select name="class">
<option value="">All Classes</option>
<option value="6">Class 6</option>
<option value="7">Class 7</option>
<option value="8">Class 8</option>
<option value="9">Class 9</option>
<option value="10">Class 10</option>
<option value="11">Class 11</option>
<option value="12">Class 12</option>
</select>

<select name="month">
<option value="">All Months</option>
<option>January</option>
<option>February</option>
<option>March</option>
<option>April</option>
<option>May</option>
<option>June</option>
<option>July</option>
<option>August</option>
<option>September</option>
<option>October</option>
<option>November</option>
<option>December</option>
</select>

<input type="text"
id="searchStudent"
placeholder="🔍 Search Student">

<button type="submit">
Filter
</button>

</div>

</form>

<div class="table-box">

<table id="historyTable">

<tr>
<th>Student</th>
<th>User ID</th>
<th>Class</th>
<th>Month</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['class']; ?></td>
<td><?php echo $row['month']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>

<td>

<?php
if($row['status']=="Paid")
{
echo "<span class='paid'>Paid</span>";
}
else
{
echo "<span class='pending'>Pending</span>";
}
?>

</td>

<td><?php echo $row['payment_date']; ?></td>

<td>

<a href="fee_receipt.php?id=<?php echo $row['id']; ?>"
class="print-btn">
🖨 Print </a>

<a href="fee_receipt.php?id=<?php echo $row['id']; ?>"
class="view-btn">
👁 View </a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<script>

document.getElementById("searchStudent")
.addEventListener("keyup",function(){

let value =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
"#historyTable tr"
);

rows.forEach((row,index)=>{

if(index===0) return;

let text =
row.textContent.toLowerCase();

row.style.display =
text.includes(value)
? ""
: "none";

});

});

</script>

</body>
</html>
