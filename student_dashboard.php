<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

$id = $_SESSION['student_id'];

$query = mysqli_query($conn,
"SELECT * FROM students WHERE id='$id'");

$student = mysqli_fetch_assoc($query);

$name = $student['student_name'];
$user_id = $student['user_id'];
$student_class = $student['class'];

/* Class Wise Notices */

$notice_query = mysqli_query($conn,
"SELECT * FROM notices
WHERE class='$student_class'
ORDER BY id DESC
LIMIT 5");

/* Attendance Records */

$attendance_query = mysqli_query($conn,
"SELECT * FROM attendance
WHERE user_id='$user_id'
ORDER BY attendance_date DESC");

/* Monthly Attendance */

$month_attendance = mysqli_query($conn,"
SELECT
COUNT(*) as total_days,
SUM(status='Present') as present_days
FROM attendance
WHERE user_id='$user_id'
AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
");

$data = mysqli_fetch_assoc($month_attendance);

$total_days = $data['total_days'] ?? 0;
$present_days = $data['present_days'] ?? 0;

$attendance_percent =
($total_days > 0)
? round(($present_days / $total_days) * 100)
: 0;
?>
<!DOCTYPE html>
<html>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        .stats{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:20px;
    margin-top:25px;
}

.profile-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    margin-top:25px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    text-align:center;
}

.card h3{
    margin:10px 0;
}

.notice-box{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.notice-box li{
    list-style:none;
    background:#f8fafc;
    padding:12px;
    margin-bottom:10px;
    border-radius:10px;
}

.profile-table td{
    padding:12px;
    border-bottom:1px solid #eee;
}

@media(max-width:992px){

.stats{
    grid-template-columns:repeat(2,1fr);
}

.profile-grid{
    grid-template-columns:1fr;
}
}
        * {
            font-family: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f7fb;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0d6efd;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            padding: 20px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h2 {
            font-size: 24px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, .2);
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }
         .cards{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:20px;
    margin-top:25px;
}

.two-column{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-top:25px;
}
        .topbar {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }

        .card{
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 8px 20px rgba(0,0,0,.08);
transition:.3s;
border:none;
}
.progress{
width:100%;
height:12px;
background:#e5e7eb;
border-radius:20px;
overflow:hidden;
margin-top:10px;
}

.progress-fill{
height:100%;
background:linear-gradient(90deg,#10b981,#22c55e);
}
.card:hover{
transform:translateY(-8px);
}

.card i{
font-size:40px;
color:#2563eb;
margin-bottom:15px;
}

        .notice-box {
            background: white;
            margin-top: 25px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .1);
        }

        .notice-box ul {
            margin-top: 15px;
            padding-left: 20px;
        }

        .notice-box li {
            margin-bottom: 10px;
        }

        .profile{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-top:20px;
    box-shadow:0 10px 25px rgba(37,99,235,.3);
}

        .logout {
            background: red;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            float: right;
        }

        body {
            background: #eef2ff;
        }

        .sidebar {
            background: linear-gradient(180deg, #0d6efd, #003c9e);
            box-shadow: 4px 0 15px rgba(0, 0, 0, .15);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card {
            transition: .3s;
            border-left: 5px solid #0d6efd;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, .15);
        }

        .notice-box {
            border-radius: 15px;
            border-top: 4px solid #0d6efd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .profile {
            box-shadow: 0 8px 20px rgba(13, 110, 253, .3);
        }

        .menu a {
            transition: .3s;
        }

        .menu a:hover {
            transform: translateX(5px);
        }

        .logo p {
            font-size: 12px;
            color: #dbeafe;
            margin-top: 5px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            padding: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
        }

        .logo h2 {
            margin-top: 10px;
            font-size: 20px;
            color: white;
        }
        .logout-btn{
    background:#f44336;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:8px;
}
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">
            <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Logo">
            <h2>Concept Academy</h2>
            <p>Learn • Grow • Succeed</p>
        </div>

        <div class="menu">
            <a href="#"><i class="fa fa-home"></i> Dashboard</a>
            <a href="#"><i class="fa fa-user"></i> My Profile</a>
            <a href="student_materials.php"><i class="fa fa-book"></i> Study Materials</a>
            <a href="fee_status.php"><i class="fa fa-money-bill"></i> Fees Status</a>
            <a href="attendance.php"><i class="fa fa-calendar-check"></i> Attendance History</a>
            <a href="change_password.php"><i class="fa fa-key"></i> Change Password</a>
            <a href="#"><i class="fa fa-bullhorn"></i> Notices</a>
            <a href="student_logout.php"onclick="return confirm('Are you sure you want to logout?');">
               🚪 Logout</a>
           
        </div>

    </div>

    <div class="main">

        <div class="topbar">
            <h2>Welcome,
                <?php echo $name; ?>
            </h2>

            <a href="student_logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="stats">

<div class="card">
<i class="fa fa-user-graduate"></i>
<h3>Student</h3>
<p><?php echo $student['student_name']; ?></p>
</div>

<div class="card">
<i class="fa fa-school"></i>
<h3>Class</h3>
<p><?php echo $student['class']; ?></p>
</div>

<div class="card">
<i class="fa fa-phone"></i>
<h3>Mobile</h3>
<p><?php echo $student['mobile']; ?></p>
</div>

<div class="card">
<i class="fa fa-envelope"></i>
<h3>Email</h3>
<p><?php echo $student['email']; ?></p>
</div>

<div class="card">
<i class="fa fa-calendar-check"></i>
<h3>Attendance (Last 30 Days)</h3>

<p>Total Days: <?php echo $data['total_days']; ?></p>

<p>Present Days: <?php echo $data['present_days']; ?></p>

<h2><?php echo $attendance_percent; ?>%</h2>

<div class="progress">
<div class="progress-fill"
style="width:<?php echo $attendance_percent; ?>%">
</div>
</div>

</div>

</div>

<div class="profile-grid">

<div class="notice-box">

<h2>👤 My Profile</h2>

<table class="profile-table">

<tr>
<td><b>Student Name</b></td>
<td><?php echo $student['student_name']; ?></td>
</tr>

<tr>
<td><b>Father Name</b></td>
<td><?php echo $student['father_name']; ?></td>
</tr>

<tr>
<td><b>Class</b></td>
<td><?php echo $student['class']; ?></td>
</tr>

<tr>
<td><b>Mobile</b></td>
<td><?php echo $student['mobile']; ?></td>
</tr>

<tr>
<td><b>Email</b></td>
<td><?php echo $student['email']; ?></td>
</tr>

<tr>
<td><b>User ID</b></td>
<td><?php echo $student['user_id']; ?></td>
</tr>

<tr>
<td><b>Admission Date</b></td>
<td><?php echo $student['admission_date']; ?></td>
</tr>

</table>

</div>

<div class="notice-box">

<h2>📢 Latest Notices</h2>

<ul>

<?php while($notice = mysqli_fetch_assoc($notice_query)){ ?>

<li>
<?php echo $notice['title']; ?>
</li>

<?php } ?>

</ul>

</div>

</div>

</div>
    <script>
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-8px)';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>

</html>