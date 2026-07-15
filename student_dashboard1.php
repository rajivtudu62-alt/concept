<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];
$query = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");
$student = mysqli_fetch_assoc($query);

$name = $student['student_name'];
$user_id = $student['user_id'];
$class = $student['class'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Concept Academy Student Dashboard V2</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet" href="dashboard.js">
</head>

<body>

<div class="sidebar">
    <div>
        <div class="logo">
            <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Logo">
            <h2>Concept Academy</h2>
            <p>Learn • Grow • Succeed</p>
        </div>

        <div class="menu">
            <a href="#" class="active"><i class="fa fa-home"></i> Dashboard</a>
            <a href="student_profile.php"><i class="fa fa-user"></i> My Profile</a>
            <a href="student_materials.php"><i class="fa fa-book"></i> Study Materials</a>
            <a href="fee_status.php"><i class="fa fa-money-bill-wave"></i> Fee Status</a>
            <a href="attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a>
            <a href="change_password.php"><i class="fa fa-key"></i> Change Password</a>
            <a href="notice_board.php"><i class="fa fa-bullhorn"></i> Notice Board</a>
        </div>
    </div>

    <div class="logout">
        <a href="student_logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">

<div class="topbar">
    <div class="welcome">
        <h1>👋 Welcome Back, <?php echo $name; ?></h1>
        <p>User ID: <b><?php echo $user_id; ?></b> | Class: <b><?php echo $class; ?></b></p>
    </div>

    <div class="top-right">
        <div class="notification">
            <i class="fa-solid fa-bell"></i>
            <span class="badge">3</span>
        </div>

        <div class="datetime">
            <div id="liveDate"></div>
            <div id="liveTime"></div>
        </div>

        <div class="student-photo">
            <img src="Image/IMG/student.png" alt="Student">
        </div>
    </div>
</div>

<div class="welcome-banner">
    <div class="banner-left">
        <h2>🎓 Student Dashboard</h2>
        <p>Manage your profile, attendance, fees and study materials from one place.</p>
        <a href="student_profile.php" class="profile-btn">View Profile</a>
    </div>

    <div class="banner-right">
        <img src="Image/IMG/student-banner.png" alt="Banner">
    </div>
</div>

<div class="dashboard-cards">
    <div class="dash-card blue">
        <i class="fa-solid fa-user-graduate"></i>
        <h3>Student</h3>
        <p><?php echo $student['student_name']; ?></p>
    </div>

    <div class="dash-card green">
        <i class="fa-solid fa-id-card"></i>
        <h3>User ID</h3>
        <p><?php echo $student['user_id']; ?></p>
    </div>

    <div class="dash-card orange">
        <i class="fa-solid fa-school"></i>
        <h3>Class</h3>
        <p><?php echo $student['class']; ?></p>
    </div>

    <div class="dash-card red">
        <i class="fa-solid fa-phone"></i>
        <h3>Mobile</h3>
        <p><?php echo $student['mobile']; ?></p>
    </div>

    <div class="dash-card purple">
        <i class="fa-solid fa-envelope"></i>
        <h3>Email</h3>
        <p><?php echo $student['email']; ?></p>
    </div>

    <div class="dash-card cyan">
        <i class="fa-solid fa-calendar-check"></i>
        <h3>Attendance</h3>
        <p>Loading...</p>
    </div>
</div>

<!-- Part 3 will continue here -->

</div>

<script src="dashboard.js"></script>
</body>
</html>
