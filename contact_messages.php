<?php
session_start();
include("db.php");

/* ==========================
   ADMIN LOGIN CHECK
========================== */

if(!isset($_SESSION['teacher_id']))
{
    header("Location: teacherlogin.php");
    exit();
}

/* ==========================
   GET CONTACT MESSAGES
========================== */

$sql = "SELECT id,name,email,mobile,subject,message,created_at
        FROM contact_messages
        ORDER BY created_at DESC";

$result = mysqli_query($conn,$sql);

if(!$result){
    die("Database Error : ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Messages</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f3f6fb;
padding:30px;
}

.container{
max-width:1400px;
margin:auto;
background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
flex-wrap:wrap;
gap:10px;
}

.header h2{
color:#2563eb;
}

.total{
background:#2563eb;
color:#fff;
padding:10px 18px;
border-radius:30px;
font-weight:bold;
}

.table-box{
overflow:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:1100px;
}

thead{
background:#2563eb;
color:white;
position:sticky;
top:0;
}

th,
td{
padding:12px;
border:1px solid #ddd;
text-align:left;
vertical-align:top;
}

tbody tr:nth-child(even){
background:#f8f9ff;
}

tbody tr:hover{
background:#eef4ff;
}

.message{
max-width:350px;
white-space:pre-wrap;
word-break:break-word;
}

.empty{
padding:30px;
text-align:center;
font-size:18px;
color:#777;
}

@media(max-width:768px){

body{
padding:10px;
}

.container{
padding:15px;
}

}
.back-btn{
    background:#10b981;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    transition:.3s;
}

.back-btn:hover{
    background:#059669;
}
</style>

</head>
<body>

<div class="container">

<div class="header">

<h2>📩 Contact Messages</h2>

<div class="total">
Total :
<?php echo mysqli_num_rows($result); ?>
</div>
<a href="teacher_dashboard.php" class="back-btn">
    ← Back to Dashboard
</a>
</div>

<div class="table-box">

<table>

<thead>

<tr>

<th>Si.No</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0)
{

$sn=1;

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $sn++; ?></td>

<td>
<?php echo htmlspecialchars($row['name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['email']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['mobile']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['subject']); ?>
</td>

<td class="message">
<?php echo nl2br(htmlspecialchars($row['message'])); ?>
</td>

<td>
<?php echo htmlspecialchars($row['created_at']); ?>
</td>

</tr>

<?php
}

}
else
{
?>

<tr>

<td colspan="7" class="empty">
No Contact Messages Found.
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</body>
</html>