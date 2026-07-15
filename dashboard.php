<?php
session_start();

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Concept Academy Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
}
.sidebar{
    height:100vh;
    width:250px;
    position:fixed;
    background:#0d47a1;
    color:white;
}
.sidebar h3{
    text-align:center;
    padding:20px;
}
.sidebar a{
    display:block;
    color:white;
    padding:15px 20px;
    text-decoration:none;
}
.sidebar a:hover{
    background:#1565c0;
}
.main{
    margin-left:250px;
    padding:20px;
}
.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}
</style>
</head>
<body>

<div class="sidebar">
    <h3>Concept Academy</h3>

    <a href="#">🏠 Dashboard</a>
    <a href="#">👨‍🎓 Students</a>
    <a href="#">👨‍🏫 Teachers</a>
    <a href="#">📚 Courses</a>
    <a href="#">💰 Fees</a>
    <a href="#">📝 Attendance</a>
    <a href="#">📊 Results</a>
    <a href="#">📢 Notices</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<div class="row mt-4">

<div class="col-md-3">
<div class="card p-3">
<h3>150</h3>
<p>Total Students</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h3>12</h3>
<p>Total Teachers</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h3>8</h3>
<p>Total Courses</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<h3>₹50,000</h3>
<p>Monthly Fees</p>
</div>
</div>

</div>

<div class="card mt-4 p-4">
<h4>Recent Activities</h4>
<hr>
<p>✅ New Student Added</p>
<p>✅ Fee Submitted</p>
<p>✅ Attendance Updated</p>
</div>

</div>

</body>
</html>