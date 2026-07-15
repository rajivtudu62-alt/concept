<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

/* Total Student */
$student_query = mysqli_query($conn, "SELECT COUNT(*) total FROM student");
$total_student = mysqli_fetch_assoc($student_query)['total'];

/* Total Teachers */
$teacher_query = mysqli_query($conn, "SELECT COUNT(*) total FROM teachers");
$total_teachers = mysqli_fetch_assoc($teacher_query)['total'];

/* Total Classes */
$class_query = mysqli_query($conn, "SELECT COUNT(DISTINCT class) total FROM student");
$total_classes = mysqli_fetch_assoc($class_query)['total'];

/* Pending Admissions */
$pending_query = mysqli_query($conn, "SELECT COUNT(*) total FROM enrollnow WHERE status='Pending'");
$pending_students = mysqli_fetch_assoc($pending_query)['total'];

/* Present Today */
$attendance_query = mysqli_query($conn, "SELECT COUNT(*) total FROM attendance WHERE attendance_date=CURDATE() AND status='Present'");
$present_today = mysqli_fetch_assoc($attendance_query)['total'];

/* Total Notices */
$notice_query = mysqli_query($conn, "SELECT COUNT(*) total FROM notices");
$total_notices = mysqli_fetch_assoc($notice_query)['total'];

/* Recent Students */
$recent_student = mysqli_query($conn, "SELECT * FROM student ORDER BY id DESC LIMIT 5");

/* Recent Notices */
$recent_notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Concept Academy</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

:root{
    --sidebar-width:260px;
    --primary:#0d47a1;
    --primary-light:#1565c0;
    --primary-lighter:#42a5f5;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f6f9;
    overflow-x:hidden;
}

/* ===================== SIDEBAR ===================== */

.sidebar{
    width:var(--sidebar-width);
    height:100vh;
    background:var(--primary);
    position:fixed;
    top:0;
    left:0;
    overflow-y:auto;
    z-index:1000;
    transition:.35s ease;
}

.sidebar::-webkit-scrollbar{ width:6px; }
.sidebar::-webkit-scrollbar-thumb{ background:rgba(255,255,255,.3); border-radius:10px; }

.logo{
    text-align:center;
    padding:25px 15px;
    color:#fff;
    border-bottom:1px solid rgba(255,255,255,.15);
}

.logo img{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#fff;
    padding:5px;
    object-fit:cover;
}

.logo h3{
    margin-top:12px;
    font-size:17px;
    font-weight:600;
}

.logo p{
    font-size:12px;
    opacity:.75;
    margin-top:3px;
}

.sidebar ul{
    list-style:none;
    padding:10px 0;
}

.sidebar ul li a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#fff;
    text-decoration:none;
    padding:13px 22px;
    font-size:14.5px;
    border-left:4px solid transparent;
    transition:.25s;
}

.sidebar ul li a i{
    width:18px;
    text-align:center;
}

.sidebar ul li a:hover,
.sidebar ul li a.active{
    background:var(--primary-light);
    border-left:4px solid #ffb300;
}

/* ===================== TOPBAR (mobile) ===================== */

.topbar{
    display:none;
    align-items:center;
    justify-content:space-between;
    background:#fff;
    padding:14px 20px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    position:sticky;
    top:0;
    z-index:900;
}

.topbar .menu-btn{
    background:none;
    border:none;
    font-size:22px;
    color:var(--primary);
    cursor:pointer;
}

.topbar h3{
    font-size:16px;
    color:var(--primary);
}

.overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    z-index:999;
}

.overlay.show{ display:block; }

/* ===================== MAIN ===================== */

.main{
    margin-left:var(--sidebar-width);
    padding:25px;
    width:calc(100% - var(--sidebar-width));
    transition:.35s ease;
}

.header{
    background:linear-gradient(135deg,var(--primary-light),var(--primary-lighter));
    color:#fff;
    padding:28px;
    border-radius:16px;
    margin-bottom:25px;
}

.header h1{ font-size:24px; margin-bottom:6px; }
.header h3{ font-weight:400; font-size:14px; opacity:.9; }

/* ===================== CARDS ===================== */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(150px,1fr));
    gap:14px;
    margin-bottom:30px;
}

.card{
    padding:14px 16px;
    border-radius:12px;
    color:#fff;
    font-weight:600;
    font-size:12.5px;
    box-shadow:0 4px 12px rgba(0,0,0,.10);
    transition:.3s;
    display:flex;
    flex-direction:column;
    gap:5px;
}

.card .icon{
    font-size:16px;
    opacity:.9;
}

.card:hover{ transform:translateY(-3px); }

.blue{background:linear-gradient(135deg,#2196f3,#1976d2);}
.green{background:linear-gradient(135deg,#4caf50,#388e3c);}
.orange{background:linear-gradient(135deg,#ff9800,#f57c00);}
.red{background:linear-gradient(135deg,#f44336,#d32f2f);}
.purple{background:linear-gradient(135deg,#9c27b0,#7b1fa2);}
.teal{background:linear-gradient(135deg,#009688,#00796b);}

.card h1{
    font-size:24px;
    font-weight:700;
}

/* ===================== TABLES ===================== */

.table-box{
    background:#fff;
    padding:22px;
    border-radius:16px;
    margin-bottom:25px;
    box-shadow:0 3px 12px rgba(0,0,0,.08);
}

.table-box h2{
    margin-bottom:18px;
    font-size:18px;
    color:#0f172a;
}

.table-scroll{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:480px;
}

table th{
    background:var(--primary-light);
    color:#fff;
    padding:12px;
    font-size:13.5px;
    white-space:nowrap;
}

table td{
    padding:11px;
    border-bottom:1px solid #eef1f5;
    font-size:13.5px;
}

table th,
table td{ text-align:center; }

table tr:nth-child(even){ background:#f8fafc; }
table tr:hover{ background:#eef4ff; }

.empty-row td{
    padding:18px;
    color:#94a3b8;
    font-style:italic;
}

/* ===================== RESPONSIVE ===================== */

@media(max-width:992px){
    .sidebar{
        left:calc(-1 * var(--sidebar-width));
    }
    .sidebar.show{ left:0; box-shadow:0 0 30px rgba(0,0,0,.3); }
    .main{
        margin-left:0;
        width:100%;
    }
    .topbar{ display:flex; }
}

@media(max-width:480px){
    .main{ padding:15px; }
    .header{ padding:20px; }
    .header h1{ font-size:20px; }
    .card h1{ font-size:20px; }
    .cards{ grid-template-columns:repeat(auto-fit,minmax(120px,1fr)); gap:10px; }
}
.sidebar a{
    text-decoration: none;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar li{
    list-style: none;
}
.dropdown .submenu{
    display:none;
    list-style:none;
    padding-left:20px;
}

.dropdown.active .submenu{
    display:block;
}

.dropdown .arrow{
    float:right;
    transition:.3s;
}

.dropdown.active .arrow{
    transform:rotate(180deg);
}
</style>
</head>
<body>

<!-- Mobile Topbar -->
<div class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <h3><i class="fas fa-graduation-cap"></i> Concept Academy</h3>
    <div style="width:22px;"></div>
</div>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">

    <div class="logo">
        <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">
        <h3>Concept Academy</h3>
        <p>Admin Panel</p>
    </div>

   <ul>

    <li><a href="admin_dashboard.php" class="active"><i class="fas fa-house"></i> Dashboard</a></li>

    <li><a href="add_student.php"><i class="fas fa-user-graduate"></i> Add Student</a></li>

    <li><a href="student_list.php"><i class="fas fa-list"></i> Student List</a></li>
    <li>
    <a href="fee_structure.php">
        <i class="fas fa-plus-circle"></i> Add Fee Structure
    </a>
</li>

<li>
    <a href="publish_fee.php">
        <i class="fas fa-upload"></i> Publish Fee
    </a>
</li>

    <!-- Exam Dropdown -->

    <li class="dropdown">

        <a href="javascript:void(0);" class="dropdown-btn">

            <i class="fas fa-file-alt"></i>

            Exam Management

            <i class="fas fa-chevron-down arrow"></i>

        </a>

        <ul class="submenu">

            <li><a href="add_exam.php"><i class="fas fa-plus"></i> Add Exam</a></li>

            <li><a href="add_exam_subject.php"><i class="fas fa-book-open"></i> Add Exam Subject</a></li>

            <li><a href="manage_exam.php"><i class="fas fa-calendar-check"></i> Manage Exams</a></li>

        </ul>

    </li>

    <li><a href="add_teacher1.php"><i class="fas fa-chalkboard-user"></i> Add Teacher</a></li>

    <li><a href="teacher_list.php"><i class="fas fa-list"></i> Teacher List</a></li>

    <li><a href="attendance1.php"><i class="fas fa-calendar-check"></i> Attendance</a></li>

    <li><a href="pending_student.php"><i class="fas fa-clipboard-list"></i> Pending Admissions</a></li>

    <li><a href="notice.php"><i class="fas fa-bullhorn"></i> Notice Board</a></li>

    <li><a href="logout3.php"><i class="fas fa-right-from-bracket"></i> Logout</a></li>

</ul>

</div>

li><a href="publish_fee.php"><i class="fas fa-upload"></i> Publish Fee</a></li>
<li><a href="fee_reports.php"><i class="fas fa-chart-line"></i> Fee Reports</a></li>

<div class="main">

    <div class="header">
        <h1><i class="fas fa-graduation-cap"></i> Concept Academy</h1>
        <h3>Welcome Admin</h3>
    </div>

    <div class="cards">

        <div class="card blue">
            <i class="fas fa-user-graduate icon"></i>
            Total Student
            <h1><?php echo (int)$total_student; ?></h1>
        </div>

        <div class="card green">
            <i class="fas fa-chalkboard-user icon"></i>
            Total Teachers
            <h1><?php echo (int)$total_teachers; ?></h1>
        </div>

        <div class="card orange">
            <i class="fas fa-school icon"></i>
            Total Classes
            <h1><?php echo (int)$total_classes; ?></h1>
        </div>

        <div class="card red">
            <i class="fas fa-clipboard-list icon"></i>
            Pending Admissions
            <h1><?php echo (int)$pending_students; ?></h1>
        </div>

        <div class="card purple">
            <i class="fas fa-calendar-check icon"></i>
            Present Today
            <h1><?php echo (int)$present_today; ?></h1>
        </div>

        <div class="card teal">
            <i class="fas fa-bullhorn icon"></i>
            Total Notices
            <h1><?php echo (int)$total_notices; ?></h1>
        </div>

    </div> <!-- cards close -->

    <div class="table-box">

        <h2><i class="fas fa-user-graduate"></i> Recent Student</h2>

        <div class="table-scroll">
        <table>
        <tr>
            <th>S.no</th>
            <th>Name</th>
            <th>Class</th>
            <th>Mobile</th>
            <th>User ID</th>
        </tr>

        <?php
        $i = 1;
        $has_student = false;

        while ($row = mysqli_fetch_assoc($recent_student)) {
            $has_student = true;
        ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['class']); ?></td>
            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
            <td><?php echo htmlspecialchars($row['user_id']); ?></td>
        </tr>
        <?php } ?>

        <?php if (!$has_student) { ?>
        <tr class="empty-row">
            <td colspan="5">No recent student found.</td>
        </tr>
        <?php } ?>

        </table>
        </div>

    </div>

    <div class="table-box">

        <h2><i class="fas fa-bullhorn"></i> Recent Notices</h2>

        <div class="table-scroll">
        <table>
        <tr>
            <th>Title</th>
            <th>Date</th>
        </tr>

        <?php
        $has_notices = false;
        while ($notice = mysqli_fetch_assoc($recent_notices)) {
            $has_notices = true;
        ?>
        <tr>
            <td><?php echo htmlspecialchars($notice['title']); ?></td>
            <td><?php echo htmlspecialchars($notice['notice_date']); ?></td>
        </tr>
        <?php } ?>

        <?php if (!$has_notices) { ?>
        <tr class="empty-row">
            <td colspan="2">No recent notices found.</td>
        </tr>
        <?php } ?>

        </table>
        </div>

    </div>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}
document.querySelectorAll(".dropdown-btn").forEach(function(btn){

    btn.addEventListener("click",function(){

        this.parentElement.classList.toggle("active");

    });

});
</script>

</body>
</html>
