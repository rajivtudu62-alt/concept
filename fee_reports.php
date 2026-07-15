<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

/* Dashboard Cards */

$total_students = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total FROM student")
)['total'];

$total_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'")
)['total'] ?? 0;

$monthly_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'
AND MONTH(payment_date)=MONTH(CURDATE())
AND YEAR(payment_date)=YEAR(CURDATE())")
)['total'] ?? 0;

$paid_students = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(DISTINCT user_id) total
FROM payment
WHERE status='Paid'")
)['total'];

$fee_not_submitted = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM student s
LEFT JOIN payment p
ON s.user_id=p.user_id
WHERE p.user_id IS NULL")
)['total'];

$total_transactions = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM payment")
)['total'];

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
<title>Fee Reports</title>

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
background:linear-gradient(135deg,#0f172a,#1e3a8a);
padding:30px;
color:white;
box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.header-content{
display:flex;
align-items:center;
justify-content:center;
gap:20px;
}

.logo{
width:90px;
height:90px;
border-radius:50%;
background:white;
padding:5px;
object-fit:cover;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;
padding:25px;
}

.card{
position:relative;
overflow:hidden;
padding:25px;
border-radius:22px;
color:white;
box-shadow:0 12px 25px rgba(0,0,0,.12);
transition:.4s;
cursor:pointer;
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 20px 35px rgba(0,0,0,.18);
}

.card::before{
content:'';
position:absolute;
width:180px;
height:180px;
border-radius:50%;
background:rgba(255,255,255,.15);
top:-70px;
right:-50px;
}

.card h3{
font-size:16px;
margin-bottom:10px;
}

.card h2{
font-size:34px;
font-weight:700;
}

.card1{
background:linear-gradient(135deg,#2563eb,#60a5fa);
}

.card2{
background:linear-gradient(135deg,#16a34a,#4ade80);
}

.card3{
background:linear-gradient(135deg,#f97316,#fdba74);
}

.card4{
background:linear-gradient(135deg,#14b8a6,#5eead4);
}

.card5{
background:linear-gradient(135deg,#dc2626,#f87171);
}

.card6{
background:linear-gradient(135deg,#7c3aed,#c084fc);
}

.filter-box{
background:white;
margin:0 25px 20px;
padding:25px;
border-radius:20px;
box-shadow:0 5px 20px rgba(0,0,0,.08);
display:flex;
gap:15px;
flex-wrap:wrap;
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
}

.table-box{
background:white;
margin:0 25px 25px;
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
padding:6px 12px;
border-radius:20px;
}

.pending{
background:#dc3545;
color:white;
padding:6px 12px;
border-radius:20px;
}

.receipt-btn{
background:#0d6efd;
color:white;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
}
.header-content{
display:flex;
align-items:center;
justify-content:space-between;
gap:20px;
flex-wrap:wrap;
}

.title-box{
display:flex;
align-items:center;
gap:20px;
}

.back-btn{
display:inline-flex;
align-items:center;
gap:8px;
padding:12px 18px;
background:#ffffff;
color:#0d6efd;
text-decoration:none;
border-radius:10px;
font-weight:600;
transition:.3s;
}

.back-btn:hover{
background:#0d6efd;
color:#fff;
}
</style>

</head>

<body>

<div class="header">
<div class="header-content">

<a href="admin_dashboard.php" class="back-btn">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

<div class="title-box">
    <img src="Image/IMG/CONCEPTLOGO.jpeg" class="logo">

    <div>
        <h1>CONCEPT ACADEMY</h1>

        <p>📍 Rajnagar, Seraikela-Kharsawan, Jharkhand</p>

        <p>Admin Dashboard → 💰 Fee Reports</p>
    </div>
</div>

</div>

</div>

<div class="cards">

<div class="card card1">
<h3>👨‍🎓 Total Students</h3>
<h2><?php echo $total_students; ?></h2>
</div>

<div class="card card2">
<h3>💰 Total Collection</h3>
<h2>₹<?php echo $total_collection; ?></h2>
</div>

<div class="card card3">
<h3>📅 Monthly Collection</h3>
<h2>₹<?php echo $monthly_collection; ?></h2>
</div>

<div class="card card4">
<h3>🟢 Paid Students</h3>
<h2><?php echo $paid_students; ?></h2>
</div>

<div class="card card5">
<h3>❌ Fee Not Submitted</h3>
<h2><?php echo $fee_not_submitted; ?></h2>
</div>

<div class="card card6">
<h3>📄 Transactions</h3>
<h2><?php echo $total_transactions; ?></h2>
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

<table id="reportTable">

<tr>
<th>Student</th>
<th>User ID</th>
<th>Class</th>
<th>Month</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
<th>Receipt</th>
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
class="receipt-btn">
🖨 Print
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>