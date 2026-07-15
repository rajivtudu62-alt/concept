<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id']))
{
    header("Location: studentlogin.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$student_name = $_SESSION['student_name'];
$class = $_SESSION['class'];

// Student ke result fetch karo
$results = mysqli_query($conn,"
SELECT *
FROM marks
WHERE user_id='$user_id'
ORDER BY entry_date DESC
");

if(!$results){
    die("Query Error: ".mysqli_error($conn));
}
if(!isset($_SESSION['student_id']))
{
    header("Location: studentlogin.php");
    exit();
}

$student_id   = $_SESSION['student_id'];
$user_id      = $_SESSION['user_id'];
$student_name = $_SESSION['student_name'];
$class        = $_SESSION['class'];

/* ==========================
   STUDENT RESULT
========================== */

$result = mysqli_query($conn,"
SELECT *
FROM marks
WHERE user_id='$user_id'
ORDER BY entry_date DESC
");

/* ==========================
   TOTAL SUBJECTS
========================== */

$total_subjects = mysqli_num_rows($result);

/* ==========================
   TOTAL MARKS
========================== */

$total_obtained = 0;
$total_max = 0;

$temp = mysqli_query($conn,"
SELECT
SUM(obtained_marks) total_obtained,
SUM(max_marks) total_max
FROM marks
WHERE user_id='$user_id'
");

$data = mysqli_fetch_assoc($temp);

$total_obtained = $data['total_obtained'];
$total_max      = $data['total_max'];

if($total_max>0)
{
    $overall_percentage = round(($total_obtained/$total_max)*100,2);
}
else
{
    $overall_percentage = 0;
}

/* ==========================
   GRADE
========================== */

if($overall_percentage>=90)
{
    $grade="A+";
    $grade_color="#16a34a";
}
elseif($overall_percentage>=75)
{
    $grade="A";
    $grade_color="#2563eb";
}
elseif($overall_percentage>=60)
{
    $grade="B";
    $grade_color="#0891b2";
}
elseif($overall_percentage>=45)
{
    $grade="C";
    $grade_color="#f59e0b";
}
elseif($overall_percentage>=35)
{
    $grade="D";
    $grade_color="#ea580c";
}
else
{
    $grade="F";
    $grade_color="#dc2626";
}

$status = ($overall_percentage>=35) ? "PASS" : "FAIL";
?>
<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Student Result | Concept Academy</title>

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
background:#f5f7fb;
}

/* =====================
TOP BAR
===================== */

.topbar{
height:70px;
background:#0f172a;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 35px;
color:#fff;
box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.logo{
display:flex;
align-items:center;
gap:15px;
}

.logo img{
width:48px;
height:48px;
border-radius:50%;
}

.logo h2{
font-size:22px;
}

.right{
display:flex;
align-items:center;
gap:15px;
}

.back-btn{
background:#2563eb;
color:#fff;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-weight:bold;
}

.back-btn:hover{
background:#1d4ed8;
}

/* =====================
CONTAINER
===================== */

.container{
width:95%;
max-width:1400px;
margin:30px auto;
}

/* =====================
PROFILE CARD
===================== */

.profile{
background:#fff;
border-radius:18px;
padding:30px;
box-shadow:0 10px 30px rgba(0,0,0,.08);

display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
margin-bottom:25px;
}

.profile-left h1{
font-size:30px;
color:#0f172a;
margin-bottom:10px;
}

.profile-left p{
font-size:15px;
color:#666;
margin:5px 0;
}

.profile-right{
text-align:center;
}

.grade-circle{
width:120px;
height:120px;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
font-size:42px;
font-weight:bold;
color:#fff;
margin:auto;
}

/* =====================
STATS
===================== */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:30px;
}

.card{
background:#fff;
padding:25px;
border-radius:18px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.card i{
font-size:30px;
margin-bottom:15px;
color:#2563eb;
}

.card h2{
font-size:28px;
margin-bottom:8px;
}

.card p{
color:#666;
font-size:15px;
}
@media(max-width:992px){

.stats{
grid-template-columns:repeat(2,1fr);
}

.profile{
flex-direction:column;
text-align:center;
}

.topbar{
padding:15px;
}

}

@media(max-width:768px){

.topbar{
flex-direction:column;
gap:15px;
height:auto;
padding:15px;
text-align:center;
}

.logo{
flex-direction:column;
}

.profile h1{
font-size:25px;
}

.grade-circle{
width:90px;
height:90px;
font-size:30px;
}

.stats{
grid-template-columns:1fr;
}

.card{
padding:0;
}

.card h2{
font-size:24px;
}

table{
font-size:13px;
}

table th,
table td{
padding:10px;
}

.back-btn{
display:block;
width:100%;
text-align:center;
}

}

@media(max-width:480px){

.container{
width:98%;
}

.profile{
padding:15px;
}

.profile h1{
font-size:22px;
}

.card-header{
font-size:17px;
padding:12px;
}

.footer{
font-size:13px;
}

}
</style>

</head>

<body>

<div class="topbar">

<div class="logo">

<img src="Image/IMG/CONCEPTLOGO.jpeg">

<h2>Concept Academy</h2>

</div>

<div class="right">

<a href="demostudent_dashboard.php" class="back-btn">
<i class="fas fa-arrow-left"></i>
Back Dashboard
</a>

</div>

</div>

<div class="container">

<div class="profile">

<div class="profile-left">

<h1><?php echo $student_name; ?></h1>

<p><b>User ID :</b> <?php echo $user_id; ?></p>

<p><b>Class :</b> <?php echo $class; ?></p>

<p><b>Status :</b>

<span style="color:<?php echo ($status=="PASS")?"green":"red"; ?>;font-weight:bold;">
<?php echo $status; ?>
</span>

</p>

</div>

<div class="profile-right">

<div class="grade-circle"
style="background:<?php echo $grade_color;?>">

<?php echo $grade; ?>

</div>

</div>

</div>

<div class="stats">

<div class="card">

<i class="fas fa-book"></i>

<h2><?php echo $total_subjects; ?></h2>

<p>Total Subjects</p>

</div>

<div class="card">

<i class="fas fa-pen"></i>

<h2><?php echo $total_obtained; ?></h2>

<p>Obtained Marks</p>

</div>

<div class="card">

<i class="fas fa-star"></i>

<h2><?php echo $total_max; ?></h2>

<p>Total Marks</p>

</div>

<div class="card">

<i class="fas fa-chart-line"></i>

<h2><?php echo $overall_percentage; ?>%</h2>

<p>Overall Percentage</p>

</div>

</div>

<!-- Part 2 yahin se start hoga -->
 <!-- =========================
     RESULTS TABLE
========================= -->

<div class="card">

    <div class="card-header">
        📋 My Results
    </div>

    <?php
    if(mysqli_num_rows($results)>0)
    {
    ?>

    <div style="overflow-x:auto;">

    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>Exam</th>
                <th>Subject</th>
                <th>Max</th>
                <th>Obtained</th>
                <th>%</th>
                <th>Grade</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

        <?php

        $i=1;

        while($row=mysqli_fetch_assoc($results))
        {

            $percent=round(($row['obtained_marks']/$row['max_marks'])*100,1);

            if($percent>=90){
                $grade="A+";
                $color="#16a34a";
            }
            elseif($percent>=75){
                $grade="A";
                $color="#22c55e";
            }
            elseif($percent>=60){
                $grade="B";
                $color="#2563eb";
            }
            elseif($percent>=45){
                $grade="C";
                $color="#f59e0b";
            }
            elseif($percent>=35){
                $grade="D";
                $color="#ea580c";
            }
            else{
                $grade="F";
                $color="#dc2626";
            }

        ?>

        <tr>

            <td><?php echo $i++; ?></td>

            <td>
                <?php echo htmlspecialchars($row['exam_type']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['subject']); ?>
            </td>

            <td>
                <?php echo $row['max_marks']; ?>
            </td>

            <td>
                <strong>
                    <?php echo $row['obtained_marks']; ?>
                </strong>
            </td>

            <td>

                <div class="progress">

                    <div class="fill"
                    style="width:<?php echo $percent; ?>%;">
                    </div>

                </div>

                <small>
                    <?php echo $percent; ?>%
                </small>

            </td>

            <td>

                <span style="
                background:<?php echo $color; ?>;
                color:#fff;
                padding:5px 12px;
                border-radius:20px;
                font-size:13px;
                font-weight:bold;">

                <?php echo $grade; ?>

                </span>

            </td>

            <td>

                <?php
                echo date("d M Y",
                strtotime($row['entry_date']));
                ?>

            </td>

        </tr>

        <?php
        }
        ?>

        </tbody>

    </table>

    </div>

    <?php
    }
    else
    {
    ?>

    <div class="empty">

        <h3>📄 No Result Found</h3>

        <p>
            Your teacher has not uploaded your marks yet.
        </p>

    </div>

    <?php
    }
    ?>

</div>
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f5f7fb;
}

.container{
    width:95%;
    max-width:1200px;
    margin:25px auto;
}

.topbar{
    background:#0d47a1;
    color:#fff;
    padding:18px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:12px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.topbar h2{
    font-size:24px;
}

.topbar p{
    margin-top:5px;
    color:#dbeafe;
}

.logout{
    background:#ef4444;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.logout:hover{
    background:#dc2626;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:#fff;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    overflow:hidden;
}

.stat{
    text-align:center;
    padding:25px;
}

.stat h3{
    color:#0d47a1;
    font-size:32px;
}

.stat p{
    color:#666;
    margin-top:8px;
}

.card-header{
    background:#0d47a1;
    color:#fff;
    padding:15px 20px;
    font-size:20px;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#1976d2;
    color:#fff;
    padding:14px;
    text-align:center;
}

table td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

table tr:hover{
    background:#f8fbff;
}

.progress{
    width:100%;
    height:8px;
    background:#ddd;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:5px;
}

.fill{
    height:100%;
    background:#16a34a;
}

.empty{
    text-align:center;
    padding:60px;
}

.empty h3{
    color:#0d47a1;
    margin-bottom:10px;
}

.empty p{
    color:#666;
}

.footer{
    text-align:center;
    margin-top:30px;
    color:#666;
    padding:20px;
}

@media(max-width:768px){

.topbar{
flex-direction:column;
text-align:center;
gap:15px;
}

table{
font-size:13px;
}

table th,
table td{
padding:10px;
}

}

@media(max-width:600px){

table{
display:block;
overflow-x:auto;
white-space:nowrap;
}

}

</style>

<div class="footer">
    © 2026 <strong>Concept Academy Rajnagar</strong><br>
    Student Result Portal
</div>

</div>

</body>
</html>