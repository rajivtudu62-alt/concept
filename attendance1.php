<?php
session_start();

if (!isset($_SESSION['teacher_id']) && !isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

$msg = "";

if(isset($_POST['save'])){

    $user_id = mysqli_real_escape_string($conn,$_POST['user_id']);
    $date = mysqli_real_escape_string($conn,$_POST['attendance_date']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    $student_query = mysqli_query($conn,"SELECT * FROM student WHERE user_id='$user_id'");

    if(mysqli_num_rows($student_query)>0){

        $student = mysqli_fetch_assoc($student_query);

        $student_name = $student['student_name'];

        $check = mysqli_query($conn,"
        SELECT *
        FROM attendance
        WHERE user_id='$user_id'
        AND attendance_date='$date'
        ");

        if(mysqli_num_rows($check)>0){

            $msg="<div class='error'>
            ⚠ Attendance Already Marked For This Date!
            </div>";

        }else{

            mysqli_query($conn,"
            INSERT INTO attendance
            (student_name,user_id,attendance_date,status)
            VALUES
            ('$student_name','$user_id','$date','$status')
            ");

            $msg="<div class='success'>
            ✅ Attendance Saved Successfully
            </div>";
        }

    }else{

        $msg="<div class='error'>
        ❌ Student Not Found
        </div>";

    }

}

$class=$_GET['class']??"";

if($class!=""){

$students=mysqli_query($conn,"
SELECT *
FROM student
WHERE class='$class'
ORDER BY student_name ASC
");

}else{

$students=mysqli_query($conn,"
SELECT *
FROM student
ORDER BY student_name ASC
");

}

$total_students=mysqli_num_rows($students);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Attendance Management

</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f4f7fb;
padding:20px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:15px;
background:#fff;
padding:15px 20px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
margin-bottom:20px;
}

.topbar h2{
color:#1565c0;
}

.back-btn{
background:#1565c0;
color:#fff;
text-decoration:none;
padding:10px 18px;
border-radius:8px;
font-weight:600;
transition:.3s;
}

.back-btn:hover{
background:#0d47a1;
}

.container{
max-width:900px;
margin:auto;
background:#fff;
padding:30px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.header{
text-align:center;
margin-bottom:25px;
}

.header h1{
color:#1565c0;
margin-bottom:8px;
}

.header p{
color:#666;
}

.stats{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;
margin-bottom:25px;
}

.card{
padding:25px;
border-radius:15px;
color:#fff;
text-align:center;
box-shadow:0 8px 20px rgba(0,0,0,.12);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.blue{
background:linear-gradient(135deg,#1565c0,#42a5f5);
}

.green{
background:linear-gradient(135deg,#16a34a,#4ade80);
}

.card h1{
margin-top:10px;
font-size:34px;
}

.card h2{
margin-top:10px;
}

label{
display:block;
margin-top:18px;
margin-bottom:6px;
font-weight:600;
}

input,
select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:15px;
outline:none;
}

input:focus,
select:focus{
border-color:#1565c0;
box-shadow:0 0 8px rgba(21,101,192,.2);
}

button{
width:100%;
margin-top:25px;
padding:14px;
background:#1565c0;
color:white;
border:none;
border-radius:8px;
font-size:16px;
font-weight:bold;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#0d47a1;
}

.success{
background:#d1fae5;
color:#065f46;
padding:14px;
border-radius:8px;
text-align:center;
margin-bottom:20px;
font-weight:bold;
}

.error{
background:#fee2e2;
color:#991b1b;
padding:14px;
border-radius:8px;
text-align:center;
margin-bottom:20px;
font-weight:bold;
}

.footer{
margin-top:30px;
text-align:center;
color:#777;
font-size:14px;
}

@media(max-width:768px){

body{
padding:12px;
}

.topbar{
flex-direction:column;
align-items:flex-start;
}

.back-btn{
width:100%;
text-align:center;
}

.stats{
grid-template-columns:1fr;
}

.container{
padding:20px;
}

.card h1{
font-size:28px;
}

}

@media(max-width:480px){

.container{
padding:15px;
}

.header h1{
font-size:24px;
}

.topbar h2{
font-size:20px;
}

button{
font-size:15px;
}

}

</style>

</head>

<body>
<?php
if(isset($_SESSION['admin'])){
    $dashboard = "admin_dashboard.php";
}else{
    $dashboard = "teacher_dashboard.php";
}
?>

<div class="topbar">

<a href="<?php echo $dashboard; ?>" class="back-btn">

<i class="fa fa-arrow-left"></i>

Back Dashboard

</a>

<h2>

<i class="fa fa-calendar-check"></i>

Attendance Management

</h2>

</div>

<div class="container">

<div class="header">

<h1>

📅 Mark Student Attendance

</h1>

<p>

Concept Academy Attendance Portal

</p>

</div>

<div class="stats">

<div class="card blue">

<h3>Total Student</h3>

<h1>

<?php echo $total_students; ?>

</h1>

</div>

<div class="card green">

<h3>Today's Date</h3>

<h2>

<?php echo date("d M Y"); ?>

</h2>

</div>

</div>

<?php

echo $msg;

?>

<form method="POST">

<label>

Select Class

</label>

<select
name="class"
onchange="window.location='attendance1.php?class='+this.value">

<option value="">

Choose Class

</option>

<option value="6" <?php if($class=="6") echo "selected"; ?>>

Class 6

</option>

<option value="7" <?php if($class=="7") echo "selected"; ?>>

Class 7

</option>

<option value="8" <?php if($class=="8") echo "selected"; ?>>

Class 8

</option>

<option value="9" <?php if($class=="9") echo "selected"; ?>>

Class 9

</option>

<option value="10" <?php if($class=="10") echo "selected"; ?>>

Class 10

</option>

<option value="11" <?php if($class=="11") echo "selected"; ?>>

Class 11

</option>

<option value="12" <?php if($class=="12") echo "selected"; ?>>

Class 12

</option>

</select>

<label>

Search Student

</label>

<input
type="text"
id="searchStudent"
placeholder="🔍 Search by Name or User ID">

<label>

Select Student

</label>

<select
name="user_id"
required>

<option value="">

Choose Student

</option>

<?php

mysqli_data_seek($students,0);

while($row=mysqli_fetch_assoc($students)){

?>

<option
value="<?php echo $row['user_id'];?>">

<?php

echo $row['student_name'];

?>

(

<?php

echo $row['user_id'];

?>

)

</option>

<?php

}

?>

</select>

<label>

Attendance Date

</label>

<input
type="date"
name="attendance_date"
value="<?php echo date('Y-m-d');?>"
required>

<label>

Attendance Status

</label>

<select name="status">

<option value="Present">

✅ Present

</option>

<option value="Absent">

❌ Absent

</option>

</select>

<button
type="submit"
name="save">

<i class="fa fa-floppy-disk"></i>

Save Attendance

</button>

</form>
<script>

const search=document.getElementById("searchStudent");

search.addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let options=document.querySelectorAll("select[name='user_id'] option");

options.forEach(function(option){

if(option.textContent.toLowerCase().includes(value)||option.value==""){

option.style.display="block";

}else{

option.style.display="none";

}

});

});

setTimeout(function(){

let success=document.querySelector(".success");
let error=document.querySelector(".error");

if(success){

success.style.display="none";

}

if(error){

error.style.display="none";

}

},3000);

</script>

<div class="footer">

© <?php echo date("Y"); ?>

Concept Academy |

Attendance Management System

</div>

</body>

</html>