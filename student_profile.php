<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: studentlogin.php");
    exit();
}

include("db.php");

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"SELECT * FROM student WHERE user_id='$user_id'");

if(mysqli_num_rows($query)==0)
{
    session_destroy();
    header("Location: studentlogin.php");
    exit();
}

$row = mysqli_fetch_assoc($query);

$photo = !empty($row['photo'])
    ? "uploads/students/".$row['photo']
    : "Image/default-user.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | Concept Academy</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f3f7ff;
}

/* HEADER */

.header{

background:linear-gradient(135deg,#0d47a1,#1976d2);

padding:18px 8%;

display:flex;

justify-content:space-between;

align-items:center;

flex-wrap:wrap;

box-shadow:0 8px 25px rgba(0,0,0,.15);

}

.logo{

display:flex;

align-items:center;

gap:15px;

}

.logo img{

width:65px;

height:65px;

border-radius:50%;

background:#fff;

padding:3px;

}

.logo h2{

color:#fff;

font-size:28px;

font-weight:700;

}

.logo p{

color:#e3f2fd;

font-size:13px;

margin-top:3px;

}

.header-btns{

display:flex;

gap:12px;

flex-wrap:wrap;

}

.btn{

text-decoration:none;

padding:11px 22px;

border-radius:8px;

font-size:14px;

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

/* PROFILE CARD */

.container{

width:92%;

max-width:1200px;

margin:40px auto;

}

.profile-card{

background:#fff;

border-radius:18px;

overflow:hidden;

box-shadow:0 10px 30px rgba(0,0,0,.08);

}

.cover{

height:170px;

background:linear-gradient(135deg,#1565c0,#42a5f5);

}

.profile-top{

margin-top:-70px;

padding:0 40px 30px;

display:flex;

align-items:center;

gap:30px;

flex-wrap:wrap;

}

.profile-photo{

width:150px;

height:150px;

border-radius:50%;

border:6px solid #fff;

object-fit:cover;

box-shadow:0 10px 25px rgba(0,0,0,.2);

background:#fff;

}

.profile-info h1{

font-size:32px;

color:#0d47a1;

}

.profile-info p{

margin-top:8px;

color:#666;

font-size:15px;

}

.badge{

display:inline-block;

margin-top:12px;

background:#4caf50;

color:#fff;

padding:6px 18px;

border-radius:50px;

font-size:13px;

font-weight:600;

}

.grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

gap:25px;

padding:35px;

}

.card{

background:#f8fbff;

border-radius:15px;

padding:25px;

border-left:5px solid #1976d2;

}

.card h3{

color:#1565c0;

margin-bottom:20px;

font-size:20px;

display:flex;

align-items:center;

gap:10px;

}

.info{

display:flex;

justify-content:space-between;

padding:12px 0;

border-bottom:1px solid #e6ecf5;

}

.info:last-child{

border:none;

}

.info span{

color:#555;

font-size:14px;

}

.info strong{

color:#222;

font-size:14px;

}

.action-buttons{

padding:0 35px 35px;

display:flex;

gap:15px;

flex-wrap:wrap;

}

.action{

text-decoration:none;

padding:13px 24px;

border-radius:10px;

font-weight:600;

color:#fff;

transition:.3s;

}

.edit{

background:#1565c0;

}

.password{

background:#43a047;

}

.action:hover{

transform:translateY(-3px);

}

@media(max-width:768px){

.profile-top{

justify-content:center;

text-align:center;

padding:0 20px 30px;

}

.profile-info h1{

font-size:25px;

}

.header{

justify-content:center;

gap:15px;

}

.action-buttons{

justify-content:center;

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

<p>Student Profile</p>

</div>

</div>

<div class="header-btns">

<a href="demostudent_dashboard.php" class="btn back">

<i class="fa fa-arrow-left"></i>

Back Dashboard

</a>

<a href="studentlogout.php" class="btn logout">

<i class="fa fa-sign-out-alt"></i>

Logout

</a>

</div>

</div>

<div class="container">

<div class="profile-card">

<div class="cover"></div>

<div class="profile-top">

<img src="<?php echo $photo; ?>" class="profile-photo">

<div class="profile-info">

<h1><?php echo htmlspecialchars($row['student_name']); ?></h1>

<p><?php echo htmlspecialchars($row['user_id']); ?></p>

<span class="badge">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</div>

</div>
<!-- ===========================
     PROFILE DETAILS
=========================== -->

<div class="grid">

    <!-- Personal Information -->
    <div class="card">

        <h3>
            <i class="fa-solid fa-user"></i>
            Personal Information
        </h3>

        <div class="info">
            <span>Student Name</span>
            <strong><?php echo htmlspecialchars($row['student_name']); ?></strong>
        </div>

        <div class="info">
            <span>Father's Name</span>
            <strong><?php echo htmlspecialchars($row['father_name']); ?></strong>
        </div>

    </div>


    <!-- Academic Information -->
    <div class="card">

        <h3>
            <i class="fa-solid fa-graduation-cap"></i>
            Academic Information
        </h3>

        <div class="info">
            <span>Class</span>
            <strong><?php echo htmlspecialchars($row['class']); ?></strong>
        </div>

        <div class="info">
            <span>Admission Date</span>
            <strong>
                <?php
                echo !empty($row['admission_date'])
                    ? date("d M Y", strtotime($row['admission_date']))
                    : "Not Available";
                ?>
            </strong>
        </div>

        <div class="info">
            <span>Status</span>
            <strong style="color:#16a34a;">
                <?php echo htmlspecialchars($row['status']); ?>
            </strong>
        </div>

        <div class="info">
            <span>User ID</span>
            <strong><?php echo htmlspecialchars($row['user_id']); ?></strong>
        </div>

    </div>


    <!-- Contact Information -->
    <div class="card">

        <h3>
            <i class="fa-solid fa-address-book"></i>
            Contact Information
        </h3>

        <div class="info">
            <span>Mobile</span>
            <strong><?php echo htmlspecialchars($row['mobile']); ?></strong>
        </div>

        <div class="info">
            <span>Email</span>
            <strong>
                <?php
                echo !empty($row['email'])
                    ? htmlspecialchars($row['email'])
                    : "Not Available";
                ?>
            </strong>
        </div>

        <div class="info">
            <span>Address</span>
            <strong>
                <?php
                echo !empty($row['address'])
                    ? htmlspecialchars($row['address'])
                    : "Not Available";
                ?>
            </strong>
        </div>

    </div>


    <!-- Account Information -->
    <div class="card">

        <h3>
            <i class="fa-solid fa-shield-halved"></i>
            Account Information
        </h3>

        <div class="info">
            <span>Account Status</span>
            <strong style="color:#16a34a;">
                Active
            </strong>
        </div>

        <div class="info">
            <span>Profile Photo</span>
            <strong>
                <?php
                echo !empty($row['photo'])
                    ? "Uploaded"
                    : "Default Photo";
                ?>
            </strong>
        </div>

        <div class="info">
            <span>Last Login</span>
            <strong>Available Soon</strong>
        </div>

        <div class="info">
            <span>Security</span>
            <strong style="color:#1565c0;">
                Protected
            </strong>
        </div>

    </div>


</div>
<!-- ===========================
     ACTION BUTTONS
=========================== -->

<div class="action-buttons">
    <a href="change_password.php" class="action password">
        <i class="fa-solid fa-key"></i>
        Change Password
    </a>

</div>

</div>
</div>

<!-- ===========================
        FOOTER
=========================== -->

<footer class="footer">

    <p>
        © <?php echo date("Y"); ?> Concept Academy |
        All Rights Reserved
    </p>

</footer>

<style>

.footer{
    margin-top:40px;
    text-align:center;
    padding:20px;
    color:#666;
    font-size:14px;
}

.footer p{
    margin:0;
}

.action i{
    margin-right:8px;
}

.badge{
    text-transform:capitalize;
}

</style>

<script>

// Small hover animation
document.querySelectorAll(".card").forEach(card=>{

    card.addEventListener("mouseenter",()=>{

        card.style.transform="translateY(-5px)";
        card.style.transition=".3s";

    });

    card.addEventListener("mouseleave",()=>{

        card.style.transform="translateY(0px)";

    });

});

// Fade animation
window.addEventListener("load",()=>{

    document.querySelector(".profile-card").style.opacity="1";
    document.querySelector(".profile-card").style.transform="translateY(0px)";

});

</script>

</body>
</html>