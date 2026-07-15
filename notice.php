<?php
session_start();

/* ===========================
   LOGIN CHECK
=========================== */

if(!isset($_SESSION['teacher_id']) && !isset($_SESSION['admin']))
{
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

/* ===========================
   CREATED BY
=========================== */

$created_by = isset($_SESSION['admin'])
    ? "Admin"
    : "Teacher";

$message = "";

/* ===========================
   CREATE UPLOAD FOLDER
=========================== */

$upload_dir = "uploads/notices/";

if(!is_dir($upload_dir))
{
    mkdir($upload_dir,0777,true);
}

/* ===========================
   DELETE NOTICE
=========================== */

if(isset($_GET['delete']))
{
    $id = intval($_GET['delete']);

    $old = mysqli_fetch_assoc(
        mysqli_query($conn,
        "SELECT attachment
        FROM notices
        WHERE id='$id'")
    );

    if(!empty($old['attachment']))
    {
        $file = $upload_dir.$old['attachment'];

        if(file_exists($file))
        {
            unlink($file);
        }
    }

    mysqli_query($conn,
    "DELETE FROM notices WHERE id='$id'");

    header("Location:notice.php");
    exit();
}

/* ===========================
   EDIT FETCH
=========================== */

$edit = false;

$editData = [];

if(isset($_GET['edit']))
{
    $id = intval($_GET['edit']);

    $q = mysqli_query($conn,
    "SELECT * FROM notices
    WHERE id='$id'");

    if(mysqli_num_rows($q))
    {
        $edit = true;
        $editData = mysqli_fetch_assoc($q);
    }
}

/* ===========================
   UPDATE NOTICE
=========================== */

if(isset($_POST['update']))
{
    $id = intval($_POST['id']);

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $notice = mysqli_real_escape_string(
        $conn,
        $_POST['notice']
    );

    $class = mysqli_real_escape_string(
        $conn,
        $_POST['class']
    );

    $attachment = $editData['attachment'];

    if(isset($_FILES['attachment']) &&
       $_FILES['attachment']['error']==0)
    {
        $ext = strtolower(
        pathinfo(
        $_FILES['attachment']['name'],
        PATHINFO_EXTENSION));

        $attachment =
        time().rand(100,999).".".$ext;

        move_uploaded_file(
        $_FILES['attachment']['tmp_name'],
        $upload_dir.$attachment
        );
    }

    mysqli_query($conn,"
    UPDATE notices SET

    title='$title',
    notice='$notice',
    class='$class',
    attachment='$attachment',
    created_by='$created_by'

    WHERE id='$id'
    ");

    $message="✅ Notice Updated Successfully.";

    $edit=false;
}

/* ===========================
   ADD NOTICE
=========================== */

if(isset($_POST['submit']))
{
    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $notice = mysqli_real_escape_string(
        $conn,
        $_POST['notice']
    );

    $class = mysqli_real_escape_string(
        $conn,
        $_POST['class']
    );

    $attachment="";

    if(isset($_FILES['attachment']) &&
       $_FILES['attachment']['error']==0)
    {
        $ext = strtolower(
        pathinfo(
        $_FILES['attachment']['name'],
        PATHINFO_EXTENSION));

        $attachment =
        time().rand(100,999).".".$ext;

        move_uploaded_file(
        $_FILES['attachment']['tmp_name'],
        $upload_dir.$attachment
        );
    }

    mysqli_query($conn,"
    INSERT INTO notices
    (
        title,
        notice,
        class,
        notice_date,
        attachment,
        created_by
    )

    VALUES
    (
        '$title',
        '$notice',
        '$class',
        CURDATE(),
        '$attachment',
        '$created_by'
    )
    ");

    $message="✅ Notice Published Successfully.";
}

/* ===========================
   TOTAL NOTICE
=========================== */

$totalNotice = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM notices")
)['total'];

/* ===========================
   SEARCH
=========================== */

$search = "";

$sql = "SELECT * FROM notices WHERE 1";

if(isset($_GET['search']) &&
$_GET['search']!="")
{
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $sql .= "
    AND
    (
        title LIKE '%$search%'
        OR
        notice LIKE '%$search%'
    )";
}

$sql .= " ORDER BY id DESC";

$noticeQuery = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Notice Management | Concept Academy</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#eef3fb;
}

/* HEADER */

.header{

background:linear-gradient(135deg,#0d47a1,#1976d2);

padding:18px 6%;

display:flex;

justify-content:space-between;

align-items:center;

flex-wrap:wrap;

box-shadow:0 10px 25px rgba(0,0,0,.12);

}

.logo{

display:flex;

align-items:center;

gap:15px;

}

.logo img{

width:70px;
height:70px;
border-radius:50%;
background:#fff;
padding:4px;

}

.logo h2{

color:#fff;
font-size:28px;

}

.logo p{

color:#e3f2fd;
font-size:13px;

}

.back-btn{

background:#fff;
color:#1565c0;
text-decoration:none;
padding:12px 20px;
border-radius:10px;
font-weight:600;

}

/* CONTAINER */

.container{

width:92%;
max-width:1300px;
margin:35px auto;

}

/* DASHBOARD */

.dashboard{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(260px,1fr));

gap:20px;

margin-bottom:30px;

}

.card{

background:#fff;

padding:25px;

border-radius:18px;

box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.card h3{

font-size:17px;
color:#777;

}

.card h1{

margin-top:12px;

font-size:42px;

color:#1565c0;

}

/* MESSAGE */

.message{

background:#d1fae5;

color:#065f46;

padding:15px;

border-radius:12px;

margin-bottom:20px;

font-weight:600;

}

/* FORM */

.form-card{

background:#fff;

padding:30px;

border-radius:20px;

box-shadow:0 10px 25px rgba(0,0,0,.08);

margin-bottom:35px;

}

.form-card h2{

color:#1565c0;

margin-bottom:20px;

}

.row{

display:grid;

grid-template-columns:1fr 1fr;

gap:20px;

margin-bottom:20px;

}

.group{

display:flex;

flex-direction:column;

}

.group label{

margin-bottom:8px;

font-weight:600;

color:#444;

}

.group input,
.group textarea,
.group select{

padding:13px;

border:1px solid #d9e2f2;

border-radius:10px;

font-size:15px;

outline:none;

}

.group textarea{

height:170px;

resize:none;

}

.full{

grid-column:1/-1;

}

button{

background:#1565c0;

color:#fff;

border:none;

padding:14px 25px;

border-radius:10px;

cursor:pointer;

font-size:15px;

font-weight:600;

}

button:hover{

background:#0d47a1;

}

@media(max-width:768px){

.row{

grid-template-columns:1fr;

}

.header{

justify-content:center;

gap:20px;

text-align:center;

}

}

</style>

</head>

<body>

<div class="header">

<div class="logo">

<img src="Image/IMG/CONCEPTLOGO.jpeg">

<div>

<h2>Concept Academy</h2>

<p>Notice Management System</p>

</div>

</div>

<a href="<?php echo isset($_SESSION['admin']) ? 'admin_dashboard.php' : 'teacher_dashboard.php'; ?>" class="back-btn">

<i class="fa fa-arrow-left"></i>

Dashboard

</a>

</div>

<div class="container">

<div class="dashboard">

<div class="card">

<h3>Total Notices</h3>

<h1><?php echo $totalNotice; ?></h1>

</div>

</div>

<?php if($message!=""){ ?>

<div class="message">

<?php echo $message; ?>

</div>

<?php } ?>

<div class="form-card">

<h2>

<?php echo $edit ? "✏ Edit Notice" : "📢 Publish New Notice"; ?>

</h2>

<form method="POST" enctype="multipart/form-data">

<?php if($edit){ ?>

<input type="hidden"
name="id"
value="<?php echo $editData['id']; ?>">

<?php } ?>

<div class="row">

<div class="group">

<label>Notice Title</label>

<input
type="text"
name="title"
required
value="<?php echo $edit ? htmlspecialchars($editData['title']) : ''; ?>">

</div>

<div class="group">

<label>Select Class</label>

<select name="class" required>

<?php

$classes=["All","6","7","8","9","10","11","12"];

foreach($classes as $c){

$sel="";

if($edit && $editData['class']==$c){

$sel="selected";

}

echo "<option value='$c' $sel>";

echo $c=="All" ? "All Classes" : "Class $c";

echo "</option>";

}

?>

</select>

</div>

<div class="group full">

<label>Notice Description</label>

<textarea
name="notice"
required><?php echo $edit ? htmlspecialchars($editData['notice']) : ''; ?></textarea>

</div>

<div class="group">

<label>Attachment (PDF / Image)</label>

<input
type="file"
name="attachment">

</div>

</div>

<button
type="submit"
name="<?php echo $edit ? "update" : "submit"; ?>">

<?php echo $edit ? "Update Notice" : "Publish Notice"; ?>

</button>

</form>

</div>

<!-- Part 3 starts here -->
 <!-- ===========================
      SEARCH BOX
=========================== -->

<div class="form-card">

<h2><i class="fa fa-search"></i> Search Notice</h2>

<form method="GET">

<div class="row">

<div class="group full">

<input
type="text"
name="search"
placeholder="Search by Title or Notice..."
value="<?php echo htmlspecialchars($search); ?>">

</div>

</div>

<button type="submit">

<i class="fa fa-search"></i>

Search

</button>

<a href="notice.php"
style="margin-left:10px;
display:inline-block;
padding:14px 20px;
background:#ef4444;
color:#fff;
text-decoration:none;
border-radius:10px;
font-weight:600;">

Reset

</a>

</form>

</div>


<!-- ===========================
      NOTICE TABLE
=========================== -->

<div class="form-card">

<h2>

<i class="fa-solid fa-list"></i>

Published Notices

</h2>

<div style="overflow-x:auto;">

<table width="100%"
style="border-collapse:collapse;">

<thead>

<tr
style="background:#1565c0;
color:#fff;">

<th style="padding:14px;">ID</th>

<th>Title</th>

<th>Description</th>

<th>Class</th>

<th>Date</th>

<th>Attachment</th>

<th>Created By</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($noticeQuery)>0)
{

while($row=mysqli_fetch_assoc($noticeQuery))
{

?>

<tr
style="border-bottom:1px solid #e5e7eb;">

<td style="padding:14px;">
<?php echo $row['id']; ?>
</td>

<td>
<strong>

<?php
echo htmlspecialchars($row['title']);
?>

</strong>
</td>

<td
style="max-width:350px;">

<?php

echo nl2br(
htmlspecialchars($row['notice'])
);

?>

</td>

<td>

<?php

echo htmlspecialchars($row['class']);

?>

</td>

<td>

<?php

echo date(
"d M Y",
strtotime($row['notice_date'])
);

?>

</td>

<td>

<?php

if(!empty($row['attachment']))
{

?>

<a
href="uploads/notices/<?php echo $row['attachment']; ?>"
target="_blank">

Download

</a>

<?php

}
else
{

echo "-";

}

?>

</td>

<td>

<?php

echo htmlspecialchars($row['created_by']);

?>

</td>

<td>

<a
href="notice.php?edit=<?php echo $row['id']; ?>"
style="
background:#f59e0b;
color:#fff;
padding:8px 12px;
border-radius:8px;
text-decoration:none;">

Edit

</a>

<a
href="notice.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this notice?')"
style="
background:#dc2626;
color:#fff;
padding:8px 12px;
border-radius:8px;
text-decoration:none;
margin-left:6px;">

Delete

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

<td
colspan="8"
style="padding:30px;
text-align:center;">

No Notices Found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

<!-- Part 4 : Premium Footer + CSS Improvements + JavaScript -->
 <!-- ===========================
        FOOTER
=========================== -->

<footer class="footer">

    <h2>Concept Academy</h2>

    <p>
        Notice Management System
    </p>

    <small>
        © <?php echo date("Y"); ?> Concept Academy.
        All Rights Reserved.
    </small>

</footer>

<!-- ===========================
      SCROLL TO TOP BUTTON
=========================== -->

<button id="topBtn" title="Go to Top">
    <i class="fa fa-arrow-up"></i>
</button>

<style>

/* ===========================
      TABLE
=========================== */

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#1565c0;
    color:#fff;
    padding:14px;
    text-align:center;
}

table td{
    padding:14px;
    text-align:center;
    background:#fff;
}

table tbody tr:hover{
    background:#f8fbff;
    transition:.3s;
}

/* ===========================
      BUTTONS
=========================== */

.action-btn{
    display:inline-block;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    color:#fff;
    font-size:14px;
    margin:2px;
}

.edit-btn{
    background:#f59e0b;
}

.delete-btn{
    background:#dc2626;
}

.download-btn{
    background:#16a34a;
}

.action-btn:hover{
    opacity:.9;
    transform:translateY(-2px);
    transition:.3s;
}

/* ===========================
      FOOTER
=========================== */

.footer{

margin-top:40px;

background:linear-gradient(135deg,#0d47a1,#1976d2);

padding:35px;

text-align:center;

color:#fff;

border-radius:20px;

box-shadow:0 10px 25px rgba(0,0,0,.15);

}

.footer h2{

margin-bottom:8px;

font-size:28px;

}

.footer p{

margin-bottom:10px;

opacity:.95;

}

.footer small{

opacity:.8;

}

/* ===========================
      SCROLL BUTTON
=========================== */

#topBtn{

display:none;

position:fixed;

bottom:25px;

right:25px;

background:#1565c0;

color:#fff;

border:none;

width:50px;

height:50px;

border-radius:50%;

cursor:pointer;

font-size:20px;

box-shadow:0 8px 18px rgba(0,0,0,.25);

z-index:999;

}

#topBtn:hover{

background:#0d47a1;

}

/* ===========================
      MOBILE
=========================== */

@media(max-width:768px){

.header{
    flex-direction:column;
    text-align:center;
}

.logo{
    justify-content:center;
}

.card h1{
    font-size:32px;
}

.form-card{
    padding:18px;
}

table{
    font-size:13px;
}

table th,
table td{
    padding:10px;
}

.footer h2{
    font-size:22px;
}

}

/* ===========================
      ANIMATION
=========================== */

.form-card,
.card{

animation:fadeUp .6s ease;

}

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(25px);

}

to{

opacity:1;

transform:translateY(0);

}

}

</style>

<script>

/* ===========================
      AUTO HIDE MESSAGE
=========================== */

setTimeout(function(){

let msg=document.querySelector(".message");

if(msg){

msg.style.transition="0.5s";

msg.style.opacity="0";

setTimeout(function(){

msg.remove();

},500);

}

},3000);

/* ===========================
      SCROLL TO TOP
=========================== */

let topBtn=document.getElementById("topBtn");

window.onscroll=function(){

if(document.body.scrollTop>200 ||
document.documentElement.scrollTop>200){

topBtn.style.display="block";

}else{

topBtn.style.display="none";

}

};

topBtn.onclick=function(){

window.scrollTo({

top:0,

behavior:"smooth"

});

};

</script>

</body>
</html>