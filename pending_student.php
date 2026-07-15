
<?php
session_start();

if(
    !isset($_SESSION['admin']) &&
    !isset($_SESSION['teacher_id'])
)
{
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");
$class = isset($_GET['class']) ? $_GET['class'] : '';

$pending_count = 0;
$approved_count = 0;
$total_students = 0;

if($class != '')
{
    $pending_result = mysqli_query($conn,
    "SELECT * FROM enrollnow
    WHERE select_class='$class'
    AND status='Pending'");

    $approved_result = mysqli_query($conn,
    "SELECT * FROM enrollnow
    WHERE select_class='$class'
    AND status='Approved'");

    $pending_count = mysqli_num_rows($pending_result);
    $approved_count = mysqli_num_rows($approved_result);

    $total_students = $pending_count + $approved_count;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
      /* ===============================
   GOOGLE FONT
=================================*/
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

/* ===============================
   RESET
=================================*/

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#eef3fb;
    padding:20px;
    color:#333;
}

/* ===============================
   TOP BAR
=================================*/

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    background:#fff;
    padding:18px 25px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.top-bar h3{
    color:#1565c0;
    font-size:28px;
    font-weight:700;
}

/* ===============================
   BACK BUTTON
=================================*/

.back-btn{
    background:linear-gradient(135deg,#1565c0,#0d47a1);
    color:#fff;
    text-decoration:none;
    padding:12px 22px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.back-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(21,101,192,.3);
}

/* ===============================
   HEADER
=================================*/

.header{
    background:linear-gradient(135deg,#0d47a1,#1565c0,#42a5f5);
    color:#fff;
    padding:60px 20px;
    text-align:center;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 15px 35px rgba(0,0,0,.18);
}

.header h1{
    font-size:42px;
    margin-bottom:10px;
    font-weight:700;
}

.header p{
    font-size:18px;
    opacity:.95;
}

/* ===============================
   CLASS FORM
=================================*/

.class-form{
    background:#fff;
    padding:25px;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

select{
    width:260px;
    padding:14px;
    border:2px solid #e3e8ef;
    border-radius:10px;
    outline:none;
    font-size:15px;
}

select:focus{
    border-color:#1565c0;
}

button{
    background:linear-gradient(135deg,#1565c0,#0d47a1);
    color:#fff;
    border:none;
    padding:14px 24px;
    border-radius:10px;
    cursor:pointer;
    font-size:15px;
    font-weight:600;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
}

/* ===============================
   DASHBOARD CARDS
=================================*/

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:22px;
    margin-bottom:35px;
}

.card{
    border-radius:20px;
    padding:30px;
    text-align:center;
    color:#fff;
    transition:.35s;
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}

.card:hover{
    transform:translateY(-8px);
}

.card .icon{
    font-size:48px;
    margin-bottom:12px;
}

.card h3{
    font-size:22px;
    margin-bottom:10px;
    font-weight:600;
}

.card h1{
    font-size:46px;
    font-weight:700;
}

.pending-card{
    background:linear-gradient(135deg,#ff9800,#ffb74d);
}

.approved-card{
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
}

.total-card{
    background:linear-gradient(135deg,#1565c0,#42a5f5);
}

/* ===============================
   TABLE
=================================*/

.table-box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    margin-bottom:30px;
    overflow:auto;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.table-box h2{
    color:#1565c0;
    margin-bottom:18px;
}

table{
    width:100%;
    min-width:700px;
    border-collapse:collapse;
}

th{
    background:#1565c0;
    color:#fff;
    padding:15px;
    position:sticky;
    top:0;
}

td{
    padding:14px;
    border-bottom:1px solid #eee;
    text-align:center;
}

tbody tr:hover{
    background:#f5f9ff;
}

/* ===============================
   APPROVE BUTTON
=================================*/

.approve-btn{
    display:inline-block;
    background:#28a745;
    color:#fff;
    padding:9px 18px;
    text-decoration:none;
    border-radius:30px;
    font-weight:600;
    transition:.3s;
}

.approve-btn:hover{
    background:#1f8a39;
    transform:scale(1.05);
}

/* ===============================
   STATUS
=================================*/

.status-pending{
    background:#fff3cd;
    color:#856404;
    padding:7px 15px;
    border-radius:25px;
    font-size:13px;
    font-weight:600;
}

.status-approved{
    background:#d4edda;
    color:#155724;
    padding:7px 15px;
    border-radius:25px;
    font-size:13px;
    font-weight:600;
}

/* ===============================
   RESPONSIVE
=================================*/

@media(max-width:992px){

.cards{
    grid-template-columns:repeat(2,1fr);
}

}

@media(max-width:768px){

body{
    padding:12px;
}

.top-bar{
    flex-direction:column;
    align-items:flex-start;
}

.header{
    padding:40px 20px;
}

.header h1{
    font-size:30px;
}

.header p{
    font-size:15px;
}

.class-form{
    flex-direction:column;
}

select,
button{
    width:100%;
}

.cards{
    grid-template-columns:1fr;
}

.card .icon{
    font-size:40px;
}

.card h3{
    font-size:20px;
}

.card h1{
    font-size:36px;
}

table{
    min-width:650px;
}

.back-btn{
    width:100%;
    text-align:center;
}

}

@media(max-width:480px){

.header h1{
    font-size:25px;
}

.header p{
    font-size:14px;
}

.top-bar h3{
    font-size:22px;
}

th,
td{
    font-size:13px;
    padding:10px;
}

}
    </style>
</head>

<body>
    <div class="top-bar">

<?php
$dashboard = isset($_SESSION['admin'])
    ? "admin_dashboard.php"
    : "teacher_dashboard.php";
?>

<a href="<?php echo $dashboard; ?>" class="back-btn">
    ⬅ Back Dashboard
</a>
<h3>
📚 Student Management
</h3>

</div>
    <div class="header">
    <h1>🎓 Concept Academy</h1>
    <p>Student Admission & Enrollment Management System</p>
</div>
    <form method="GET" class="class-form">
        <select name="class" required>
            <option value="">Select Class</option>
            <option value="6">Class 6</option>
            <option value="7">Class 7</option>
            <option value="8">Class 8</option>
            <option value="9">Class 9</option>
            <option value="10">Class 10</option>
            <option value="11">Class 11</option>
            <option value="12">Class 12</option>
        </select>
        <button type="submit"> View Students </button>
    </form>
    <?php if($class!=''){ ?>

<div class="cards">

    <div class="card pending-card">
        <div class="icon">⏳</div>
        <h3>Pending Students</h3>
        <h1><?php echo $pending_count; ?></h1>
    </div>

    <div class="card approved-card">
        <div class="icon">✅</div>
        <h3>Approved Students</h3>
        <h1><?php echo $approved_count; ?></h1>
    </div>

    <div class="card total-card">
        <div class="icon">🎓</div>
        <h3>Total Students</h3>
        <h1><?php echo $total_students; ?></h1>
    </div>

</div>

<div class="table-box">

<h2>🟡 Pending Students</h2>
<br>

<table>

<tr>
    <th>SI.NO</th>
    <th>Name</th>
    <th>Father Name</th>
    <th>Mobile</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

$i=1;

if(mysqli_num_rows($pending_result)>0)
{

while($row=mysqli_fetch_assoc($pending_result))
{

?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['father_name']; ?></td>

<td><?php echo $row['mobile_number']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<span class="status-pending">
Pending
</span>
</td>

<td>

<a class="approve-btn"
href="create_student_account.php?id=<?php echo $row['id']; ?>">
Approve
</a>

</td>

</tr>

<?php

}

}

else

{

?>

<tr>

<td colspan="6">
No Pending Students Found.
</td>

</tr>

<?php } ?>

</table>

</div>


<div class="table-box">

<h2>🟢 Approved Students</h2>

<br>

<table>

<tr>

<th>SI.NO</th>
<th>Name</th>
<th>Father Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Status</th>

</tr>

<?php

$i=1;

if(mysqli_num_rows($approved_result)>0)
{

while($row=mysqli_fetch_assoc($approved_result))
{

?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['father_name']; ?></td>

<td><?php echo $row['mobile_number']; ?></td>

<td>

<span class="status-approved">
Approved
</span>

</td>

</tr>

<?php

}

}

else

{

?>

<tr>

<td colspan="5">
No Approved Students Found.
</td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

</body>

</html>