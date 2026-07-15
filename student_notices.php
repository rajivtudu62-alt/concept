<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: studentlogin.php");
    exit();
}

include("db.php");

$user_id = $_SESSION['user_id'];

/* ===========================
   GET STUDENT DETAILS
=========================== */

$student = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM student WHERE user_id='$user_id'")
);

if(!$student){
    session_destroy();
    header("Location: studentlogin.php");
    exit();
}

$class = mysqli_real_escape_string($conn,$student['class']);

/* ===========================
   SEARCH
=========================== */

$search = "";

$sql = "SELECT * FROM notices
        WHERE (class='$class' OR class='All')";

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql .= " AND (
        title LIKE '%$search%'
        OR notice LIKE '%$search%'
    )";
}

$sql .= " ORDER BY notice_date DESC,id DESC";

$result = mysqli_query($conn,$sql);

$total_notice = mysqli_num_rows($result);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>Student Notices | Concept Academy</title>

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

padding:18px 7%;

display:flex;

justify-content:space-between;

align-items:center;

flex-wrap:wrap;

box-shadow:0 10px 25px rgba(0,0,0,.15);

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

font-weight:700;

}

.logo p{

color:#e3f2fd;

font-size:13px;

margin-top:5px;

letter-spacing:1px;

}

.header-right{

display:flex;

gap:12px;

flex-wrap:wrap;

}

.btn{

text-decoration:none;

padding:11px 22px;

border-radius:8px;

font-weight:600;

transition:.3s;

}

.back{

background:#fff;

color:#1565c0;

}

.logout{

background:#e53935;

color:#fff;

}

.btn:hover{

transform:translateY(-3px);

}

/* MAIN */

.container{

width:92%;

max-width:1300px;

margin:35px auto;

}

/* TOP CARD */

.top-card{

background:#fff;

border-radius:18px;

padding:30px;

box-shadow:0 10px 25px rgba(0,0,0,.08);

margin-bottom:25px;

display:flex;

justify-content:space-between;

align-items:center;

flex-wrap:wrap;

gap:20px;

}

.top-title h1{

color:#1565c0;

font-size:30px;

}

.top-title p{

color:#666;

margin-top:8px;

}

.notice-count{

background:linear-gradient(135deg,#1565c0,#42a5f5);

color:#fff;

padding:18px 28px;

border-radius:15px;

text-align:center;

min-width:180px;

}

.notice-count h2{

font-size:34px;

}

.notice-count span{

font-size:14px;

}

/* SEARCH */

.search-box{

background:#fff;

padding:18px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

margin-bottom:25px;

display:flex;

gap:15px;

flex-wrap:wrap;

}

.search-box input{

flex:1;

padding:13px 16px;

border:1px solid #d9e2f2;

border-radius:10px;

font-size:15px;

outline:none;

}

.search-box button{

padding:13px 22px;

background:#1565c0;

border:none;

border-radius:10px;

color:#fff;

font-weight:600;

cursor:pointer;

}

.search-box a{

padding:13px 22px;

background:#e53935;

color:#fff;

text-decoration:none;

border-radius:10px;

font-weight:600;

}

@media(max-width:768px){

.header{

justify-content:center;

gap:15px;

}

.top-card{

text-align:center;

justify-content:center;

}

.search-box{

flex-direction:column;

}

.search-box input,
.search-box button,
.search-box a{

width:100%;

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

<p>Student Notice Board</p>

</div>

</div>

<div class="header-right">

<a href="demostudent_dashboard.php" class="btn back">

<i class="fa fa-arrow-left"></i>

Dashboard

</a>

<a href="studentlogout.php" class="btn logout">

<i class="fa fa-sign-out-alt"></i>

Logout

</a>

</div>

</div>

<div class="container">

<div class="top-card">

<div class="top-title">

<h1><i class="fa-solid fa-bullhorn"></i>
Notice Board</h1>

<p>

Latest notices for
<strong>

Class <?php echo htmlspecialchars($class); ?>

</strong>

</p>

</div>

<div class="notice-count">

<h2><?php echo $total_notice; ?></h2>

<span>Total Notices</span>

</div>

</div>

<form class="search-box" method="GET">

<input
type="text"
name="search"
placeholder="Search Notice..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">

<i class="fa fa-search"></i>

Search

</button>

<a href="student_notices.php">

Reset

</a>

</form>

<!-- Part 2 se Notice Cards start honge -->
 <!-- ===========================
        NOTICE LIST
=========================== -->

<div class="notice-wrapper">

<?php

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="notice-card">

    <div class="notice-header">

        <div>

            <h2>

                <i class="fa-solid fa-bullhorn"></i>

                <?php echo htmlspecialchars($row['title']); ?>

            </h2>

            <div class="notice-meta">

                <span>

                    <i class="fa fa-calendar"></i>

                    <?php echo date("d M Y",strtotime($row['notice_date'])); ?>

                </span>

                <span>

                    <i class="fa fa-graduation-cap"></i>

                    <?php echo htmlspecialchars($row['class']); ?>

                </span>

                <span>

                    <i class="fa fa-user"></i>

                    <?php echo htmlspecialchars($row['created_by']); ?>

                </span>

            </div>

        </div>

        <div class="new-badge">

            NOTICE

        </div>

    </div>


    <div class="notice-body">

        <?php echo nl2br(htmlspecialchars($row['notice'])); ?>

    </div>


<?php

if(!empty($row['attachment']))
{

?>

<div class="attachment">

<a href="uploads/notices/<?php echo $row['attachment']; ?>"
target="_blank">

<i class="fa-solid fa-paperclip"></i>

Download Attachment

</a>

</div>

<?php

}

?>

</div>

<?php

}

}

else

{

?>

<div class="empty-box">

<i class="fa-solid fa-circle-info"></i>

<h2>No Notices Found</h2>

<p>

There are currently no notices available
for your class.

</p>

</div>

<?php

}

?>

</div>

<style>

/* NOTICE CARD */

.notice-wrapper{

display:flex;

flex-direction:column;

gap:25px;

margin-bottom:40px;

}

.notice-card{

background:#fff;

border-radius:18px;

padding:28px;

box-shadow:0 10px 25px rgba(0,0,0,.08);

transition:.35s;

border-left:6px solid #1565c0;

}

.notice-card:hover{

transform:translateY(-5px);

box-shadow:0 20px 40px rgba(0,0,0,.12);

}

.notice-header{

display:flex;

justify-content:space-between;

align-items:flex-start;

gap:20px;

flex-wrap:wrap;

margin-bottom:20px;

}

.notice-header h2{

font-size:24px;

color:#1565c0;

margin-bottom:12px;

}

.notice-meta{

display:flex;

gap:18px;

flex-wrap:wrap;

color:#666;

font-size:14px;

}

.notice-meta span{

display:flex;

align-items:center;

gap:6px;

}

.new-badge{

background:#1565c0;

color:#fff;

padding:8px 18px;

border-radius:40px;

font-size:12px;

font-weight:700;

letter-spacing:1px;

}

.notice-body{

line-height:1.9;

font-size:15px;

color:#444;

background:#f8fbff;

padding:18px;

border-radius:12px;

}

.attachment{

margin-top:22px;

}

.attachment a{

display:inline-block;

text-decoration:none;

background:#43a047;

color:#fff;

padding:12px 22px;

border-radius:10px;

font-weight:600;

transition:.3s;

}

.attachment a:hover{

background:#2e7d32;

}

.empty-box{

background:#fff;

padding:60px 20px;

text-align:center;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.empty-box i{

font-size:70px;

color:#90caf9;

margin-bottom:20px;

}

.empty-box h2{

color:#1565c0;

margin-bottom:12px;

}

.empty-box p{

color:#666;

font-size:15px;

}

@media(max-width:768px){

.notice-header{

flex-direction:column;

}

.notice-meta{

flex-direction:column;

gap:10px;

}

.notice-header h2{

font-size:20px;

}

}

</style>

<!-- Part 3 me Footer + JavaScript + Closing HTML -->
 <!-- ===========================
        FOOTER
=========================== -->

<footer class="footer">

    <div class="footer-content">

        <h3>Concept Academy</h3>

        <p>
            Stay updated with the latest notices, announcements,
            exams and important information.
        </p>

        <small>
            © <?php echo date("Y"); ?> Concept Academy.
            All Rights Reserved.
        </small>

    </div>

</footer>

</div>

<style>

/* ===========================
        FOOTER
=========================== */

.footer{

margin-top:50px;

background:linear-gradient(135deg,#0d47a1,#1976d2);

border-radius:18px;

padding:35px 20px;

text-align:center;

color:#fff;

box-shadow:0 10px 25px rgba(0,0,0,.15);

}

.footer h3{

font-size:28px;

margin-bottom:10px;

font-weight:700;

}

.footer p{

max-width:700px;

margin:auto;

line-height:1.8;

opacity:.95;

}

.footer small{

display:block;

margin-top:18px;

opacity:.85;

font-size:13px;

}

/* ===========================
      SCROLL BAR
=========================== */

::-webkit-scrollbar{

width:10px;

}

::-webkit-scrollbar-thumb{

background:#1976d2;

border-radius:20px;

}

::-webkit-scrollbar-track{

background:#eef3fb;

}

/* ===========================
      ANIMATION
=========================== */

.notice-card{

opacity:0;

transform:translateY(30px);

animation:fadeUp .6s ease forwards;

}

.notice-card:nth-child(1){animation-delay:.1s;}
.notice-card:nth-child(2){animation-delay:.2s;}
.notice-card:nth-child(3){animation-delay:.3s;}
.notice-card:nth-child(4){animation-delay:.4s;}
.notice-card:nth-child(5){animation-delay:.5s;}
.notice-card:nth-child(6){animation-delay:.6s;}
.notice-card:nth-child(7){animation-delay:.7s;}
.notice-card:nth-child(8){animation-delay:.8s;}

@keyframes fadeUp{

from{

opacity:0;

transform:translateY(30px);

}

to{

opacity:1;

transform:translateY(0);

}

}

/* ===========================
      MOBILE
=========================== */

@media(max-width:768px){

.footer h3{

font-size:22px;

}

.footer{

padding:25px 15px;

}

.notice-body{

font-size:14px;

line-height:1.8;

}

}

</style>

<script>

/* ===========================
     SEARCH AUTO FOCUS
=========================== */

window.onload=function(){

const search=document.querySelector("input[name='search']");

if(search){

search.focus();

}

};

/* ===========================
     NOTICE HOVER EFFECT
=========================== */

document.querySelectorAll(".notice-card").forEach(card=>{

card.addEventListener("mouseenter",()=>{

card.style.borderLeft="6px solid #0d47a1";

});

card.addEventListener("mouseleave",()=>{

card.style.borderLeft="6px solid #1565c0";

});

});

/* ===========================
      SMOOTH SCROLL
=========================== */

document.documentElement.style.scrollBehavior="smooth";

</script>

</body>
</html>