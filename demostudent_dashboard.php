<?php
session_start();

include("db.php");

/* ===========================
   Login Check
=========================== */

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

$id = (int)$_SESSION['student_id'];

/* ===========================
   Student Details
=========================== */

$query = mysqli_query($conn, "SELECT * FROM student WHERE id='$id'");

if (!$query || mysqli_num_rows($query) == 0) {
    session_destroy();
    header("Location: studentlogin.php");
    exit();
}

$student = mysqli_fetch_assoc($query);

$name          = $student['student_name'];
$user_id       = $student['user_id'];
$student_class = $student['class'];

/* ===========================
   Latest Notices
=========================== */

$notice_query = mysqli_query($conn, "
SELECT *
FROM notices
WHERE class='$student_class'
ORDER BY id DESC
LIMIT 5
");

/* ===========================
   Attendance History
=========================== */

$attendance_query = mysqli_query($conn, "
SELECT *
FROM attendance
WHERE user_id='$user_id'
ORDER BY attendance_date DESC
");

/* ===========================
   Attendance Summary
=========================== */

$attendance_sql = mysqli_query($conn, "
SELECT
COUNT(*) AS total_days,
SUM(status='Present') AS present_days
FROM attendance
WHERE user_id='$user_id'
AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
");

$data = mysqli_fetch_assoc($attendance_sql);

$total_days    = (int)($data['total_days'] ?? 0);
$present_days  = (int)($data['present_days'] ?? 0);

$attendance_percent =
($total_days > 0)
? round(($present_days / $total_days) * 100)
: 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Student Dashboard | Concept Academy
    </title>

    <!-- Google Font -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Dashboard CSS -->

    <link rel="stylesheet" href="stddashboard.css">

    <!-- Favicon -->

    <link rel="icon" type="image/png" href="Image/IMG/CONCEPTLOGO.jpeg">

</head>

<body>

    <!-- Loader -->

    <div class="loader"></div>

    <!-- Sidebar Overlay -->

    <div class="sidebar-overlay"></div>
    <!-- ==========================
     SIDEBAR START
========================== -->

    <aside class="sidebar">

        <!-- Logo -->

        <div class="logo">

            <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">

            <h2>Concept Academy</h2>

            <p>Learn • Grow • Succeed</p>

        </div>

        <!-- Student Profile -->

        <div class="sidebar-profile">

            <div class="profile-image">

<?php
if (!empty($student['photo']) && file_exists("uploads/students/".$student['photo'])) {
    $photo = "uploads/students/".$student['photo'];
} else {
    $photo = "Image/default-user.png";
}
?>



</div>

        <!-- Navigation -->

        <nav class="menu">

            <a href="demostudent_dashboard.php" class="active">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="student_profile.php">
                <i class="fas fa-user"></i>
                <span>My Profile</span>
            </a>

            <a href="student_materials.php">
                <i class="fas fa-book-open"></i>
                <span>Study Materials</span>
            </a>

            <a href="attendance.php">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
            </a>

            <a href="fee_status.php">
                <i class="fas fa-money-bill-wave"></i>
                <span>Fee Status</span>
            </a>

            <a href="change_password.php">
                <i class="fas fa-key"></i>
                <span>Change Password</span>
            </a>

            <a href="student_notices.php">
                <i class="fas fa-bullhorn"></i>
                <span>Notice Board</span>
            </a>

            <a href="student_results.php">
                <i class="fas fa-chart-line"></i>
                <span>Results</span>
            </a>

            <a href="student_logout.php" onclick="return confirm('Are you sure you want to logout?');">

                <i class="fas fa-right-from-bracket"></i>
                <span>Logout</span>

            </a>

        </nav>

    </aside>

    <!-- ==========================
     MAIN CONTENT START
========================== -->

    <div class="main">
        <!-- ======================================
     TOPBAR START
====================================== -->

        <header class="topbar">

            <!-- Left Section -->

            <div class="topbar-left">

                <!-- Mobile Menu -->

                <button class="menu-toggle">

                    <i class="fas fa-bars"></i>

                </button>

                <div>

                    <h2>

                        Welcome,
                        <?php echo htmlspecialchars($student['student_name']); ?>

                    </h2>

                    <span class="greeting"></span>

                </div>

            </div>


            <!-- Right Section -->

            <div class="topbar-right">

                <!-- Live Clock -->

                <div class="clock-box">
    <i class="fas fa-clock"></i>
    <span class="clock"></span>
</div>


                <!-- Dark Mode -->

                <button class="icon-btn dark-mode" title="Dark Mode">

                    <i class="fas fa-moon"></i>

                </button>


                <!-- Notification -->

                <div class="icon-btn notification-btn">

                    <i class="fas fa-bell"></i>

                    <?php

            $noticeCount = mysqli_num_rows($notice_query);

            if($noticeCount>0){

                echo "<span class='badge-notification'>{$noticeCount}</span>";

            }

            ?>

                </div>


                <!-- Profile -->

                <div class="profile-btn">

                   <?php
if (!empty($student['photo']) && file_exists("uploads/students/".$student['photo'])) {
    $photo = "uploads/students/".$student['photo'];
} else {
    $photo = "Image/default-user.png";
}
?>

<img src="<?php echo htmlspecialchars($photo); ?>" alt="Student">

                    <div>

                        <h4>

                            <?php echo htmlspecialchars($student['student_name']); ?>

                        </h4>

                        <small>

                            Student

                        </small>

                    </div>

                </div>


                <!-- Logout -->

                <a href="student_logout.php" class="logout-btn" onclick="return confirm('Logout from your account?')">

                    <i class="fas fa-right-from-bracket"></i>

                    Logout

                </a>

            </div>

        </header>
        <?php
if(isset($_SESSION['success'])){
?>
<div style="
    background:#d1fae5;
    color:#065f46;
    padding:15px 20px;
    margin:20px;
    border-left:5px solid #10b981;
    border-radius:8px;
    font-weight:bold;
">
    <i class="fa-solid fa-circle-check"></i>
    <?php
        echo $_SESSION['success'];
        unset($_SESSION['success']);
    ?>
</div>
<?php
}
?>

        <!-- ===============================
     PAGE TITLE
=============================== -->

        <div class="page-title">

            <h1>

                Student Dashboard

            </h1>

            <p>

                Welcome to Concept Academy Student Portal

            </p>

        </div>
        <!-- =====================================
     DASHBOARD STATISTICS
===================================== -->

        <div class="stats fade-up">

            <!-- Student Card -->

            <div class="card">

                <div class="icon-circle">
                    <i class="fas fa-user-graduate"></i>
                </div>

                <h3>Student Name</h3>

                <p>
                    <?php echo htmlspecialchars($student['student_name']); ?>
                </p>

            </div>


            <!-- Class Card -->

            <div class="card">

                <div class="icon-circle">
                    <i class="fas fa-school"></i>
                </div>

                <h3>Class</h3>

                <h2 class="counter">
                    <?php echo htmlspecialchars($student['class']); ?>
                </h2>

            </div>


            <!-- Mobile -->

            <div class="card">

                <div class="icon-circle">
                    <i class="fas fa-phone"></i>
                </div>

                <h3>Mobile Number</h3>

                <p>

                    <?php echo htmlspecialchars($student['mobile']); ?>

                </p>

            </div>


            <!-- Email -->

            <div class="card">

                <div class="icon-circle">
                    <i class="fas fa-envelope"></i>
                </div>

                <h3>Email Address</h3>

                <p>

                    <?php echo htmlspecialchars($student['email']); ?>

                </p>

            </div>


            <!-- Attendance -->

            <div class="card">

                <div class="icon-circle">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <h3>Attendance</h3>

                <h2 class="counter">

                    <?php echo $attendance_percent; ?>%

                </h2>

                <div class="progress">

                    <div class="progress-fill" style="width:<?php echo $attendance_percent; ?>%;">

                    </div>

                </div>

                <p class="mt-10">

                    Present :
                    <strong>

                        <?php echo $present_days; ?>

                    </strong>

                    /

                    <?php echo $total_days; ?>

                    Days

                </p>

            </div>

        </div>
        <!-- =====================================
     ATTENDANCE & PERFORMANCE
===================================== -->

        <?php

/* Performance Status */

if ($attendance_percent >= 90) {
    $performance = "Excellent";
    $badge = "badge-success";
    $icon = "fa-trophy";
} elseif ($attendance_percent >= 75) {
    $performance = "Good";
    $badge = "badge-success";
    $icon = "fa-thumbs-up";
} elseif ($attendance_percent >= 60) {
    $performance = "Average";
    $badge = "badge-warning";
    $icon = "fa-chart-line";
} else {
    $performance = "Needs Improvement";
    $badge = "badge-danger";
    $icon = "fa-triangle-exclamation";
}

/* Last Attendance */

$lastAttendance = mysqli_fetch_assoc($attendance_query);

?>

        <div class="profile-grid mt-30">

            <!-- Attendance Summary -->

            <div class="notice-box fade-up">

                <h2>
                    <i class="fas fa-calendar-check"></i>
                    Attendance Summary
                </h2>

                <table class="profile-table">

                    <tr>
                        <td>Total Working Days</td>
                        <td>
                            <strong>
                                <?php echo $total_days; ?>
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <td>Present Days</td>
                        <td>
                            <strong style="color:#16a34a">
                                <?php echo $present_days; ?>
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <td>Absent Days</td>
                        <td>
                            <strong style="color:#dc2626">
                                <?php echo max(0,$total_days-$present_days); ?>
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <td>Attendance Percentage</td>
                        <td>

                            <strong>

                                <?php echo $attendance_percent; ?>%

                            </strong>

                            <div class="progress mt-10">

                                <div class="progress-fill" style="width:<?php echo $attendance_percent; ?>%">

                                </div>

                            </div>

                        </td>

                    </tr>

                    <tr>

                        <td>Performance</td>

                        <td>

                            <span class="badge <?php echo $badge; ?>">

                                <i class="fas <?php echo $icon; ?>"></i>

                                <?php echo $performance; ?>

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>Last Attendance</td>

                        <td>

                            <?php

                    if($lastAttendance){

                        echo date(
                        "d M Y",
                        strtotime(
                        $lastAttendance['attendance_date']
                        ));

                    }else{

                        echo "No Record";

                    }

                    ?>

                        </td>

                    </tr>

                </table>

            </div>

            <!-- Attendance Insights -->

            <div class="notice-box fade-up">

                <h2>

                    <i class="fas fa-chart-pie"></i>

                    Attendance Insights

                </h2>

                <div class="card shadow-none">

                    <div class="icon-circle">

                        <i class="fas <?php echo $icon; ?>"></i>

                    </div>

                    <h3>

                        <?php echo $performance; ?>

                    </h3>

                    <h2 class="counter">

                        <?php echo $attendance_percent; ?>

                    </h2>

                    <p>

                        Attendance Percentage

                    </p>

                    <div class="progress">

                        <div class="progress-fill" style="width:<?php echo $attendance_percent; ?>%">

                        </div>

                    </div>

                </div>

                <div class="mt-20">

                    <?php

            if($attendance_percent>=90){

                echo "<p>🏆 Excellent attendance. Keep maintaining your consistency.</p>";

            }elseif($attendance_percent>=75){

                echo "<p>👍 Good attendance. Try to reach above 90%.</p>";

            }elseif($attendance_percent>=60){

                echo "<p>📈 Improve your attendance to maintain better academic performance.</p>";

            }else{

                echo "<p>⚠ Your attendance is low. Please attend classes regularly.</p>";

            }

            ?>

                </div>

            </div>

        </div>
        <!-- =====================================
     PROFILE & NOTICE SECTION
===================================== -->

        <div class="profile-grid mt-30">

            <!-- Student Profile -->

            <div class="notice-box fade-up">

                <h2>
                    <i class="fas fa-user-circle"></i>
                    Student Profile
                </h2>

                <table class="profile-table">

                    <tr>
                        <td>Student Name</td>
                        <td>
                            <?php echo htmlspecialchars($student['student_name']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Father Name</td>
                        <td>
                            <?php echo htmlspecialchars($student['father_name']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Class</td>
                        <td>
                            Class
                            <?php echo htmlspecialchars($student['class']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>User ID</td>
                        <td>
                            <?php echo htmlspecialchars($student['user_id']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Mobile Number</td>
                        <td>
                            <?php echo htmlspecialchars($student['mobile']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Email Address</td>
                        <td>
                            <?php echo htmlspecialchars($student['email']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Admission Date</td>
                        <td>
                            <?php
                    if(!empty($student['admission_date'])){
                        echo date(
                            "d M Y",
                            strtotime($student['admission_date'])
                        );
                    }else{
                        echo "Not Available";
                    }
                    ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Account Status</td>
                        <td>

                            <?php
                    $status = strtolower($student['status'] ?? 'active');

                    if($status=="active"){
                        echo "<span class='badge badge-success'>Active</span>";
                    }else{
                        echo "<span class='badge badge-danger'>Inactive</span>";
                    }
                    ?>

                        </td>
                    </tr>

                </table>

            </div>



            <!-- Latest Notices -->

            <div class="notice-box fade-up">

                <h2>

                    <i class="fas fa-bullhorn"></i>

                    Latest Notices

                </h2>

                <ul class="notice-list">

                    <?php

        if(mysqli_num_rows($notice_query)>0){

            while($notice=mysqli_fetch_assoc($notice_query)){

        ?>

                    <li>

                        <div class="notice-icon">

                            <i class="fas fa-bell"></i>

                        </div>

                        <div class="notice-content">

                            <h4>

                                <?php echo htmlspecialchars($notice['title']); ?>

                            </h4>

                            <?php

                    if(!empty($notice['notice'])){

                    ?>

                            <p>

                                <?php

                        echo htmlspecialchars(
                        substr($notice['notice'],0,80)
                        );

                        if(strlen($notice['notice'])>80){

                            echo "...";

                        }

                        ?>

                            </p>

                            <?php } ?>

                            <?php
                    if(isset($notice['created_at'])){
                    ?>

                            <small>

                                <i class="fas fa-calendar"></i>

                                <?php
                        echo date(
                        "d M Y",
                        strtotime($notice['created_at'])
                        );
                        ?>

                            </small>

                            <?php } ?>

                        </div>

                    </li>

                    <?php

            }

        }else{

            ?>

                    <div class="empty">

                        <i class="fas fa-inbox"></i>

                        <p>

                            No Notices Available

                        </p>

                    </div>

                    <?php

        }

        ?>

                </ul>

            </div>

        </div>
        <!-- =====================================
     ATTENDANCE HISTORY
===================================== -->

        <div class="notice-box mt-30 fade-up">

            <h2>
                <i class="fas fa-calendar-alt"></i>
                Recent Attendance History
            </h2>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>Date</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

            mysqli_data_seek($attendance_query,0);

            if(mysqli_num_rows($attendance_query)>0){

                while($row=mysqli_fetch_assoc($attendance_query)){

            ?>

                        <tr>

                            <td>

                                <?php
                        echo date(
                        "d M Y",
                        strtotime($row['attendance_date'])
                        );
                        ?>

                            </td>

                            <td>

                                <?php

                    if($row['status']=="Present"){

                        echo "<span class='badge badge-success'>Present</span>";

                    }else{

                        echo "<span class='badge badge-danger'>Absent</span>";

                    }

                    ?>

                            </td>

                        </tr>

                        <?php

                }

            }else{

            ?>

                        <tr>

                            <td colspan="2">

                                No attendance record found.

                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>



        <!-- =====================================
     QUICK ACTIONS
===================================== -->

        <div class="stats mt-30">

            <a href="student_profile.php" class="card text-center">

                <div class="icon-circle">
                    <i class="fas fa-user"></i>
                </div>

                <h3>My Profile</h3>

                <p>View profile details</p>

            </a>

            <a href="attendance.php" class="card text-center">

                <div class="icon-circle">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <h3>Attendance</h3>

                <p>Attendance history</p>

            </a>

            <a href="fee_status.php" class="card text-center">

                <div class="icon-circle">
                    <i class="fas fa-money-bill-wave"></i>
                </div>

                <h3>Fees</h3>

                <p>Check fee status</p>

            </a>

            <a href="student_materials.php" class="card text-center">

                <div class="icon-circle">
                    <i class="fas fa-book-open"></i>
                </div>

                <h3>Study Material</h3>

                <p>Download notes</p>

            </a>

        </div>



        <!-- =====================================
     MOTIVATION CARD
===================================== -->

        <div class="notice-box mt-30 fade-up">

            <h2>

                <i class="fas fa-lightbulb"></i>

                Daily Motivation

            </h2>

            <p style="font-size:17px;line-height:1.8;">

                <strong>

                    "Success doesn't come from what you do occasionally.
                    It comes from what you do consistently."

                </strong>

            </p>

        </div>



        <!-- =====================================
     FOOTER
===================================== -->

        <footer class="footer mt-30">

            <p>

                ©
                <?php echo date("Y"); ?>

                Concept Academy

                | Student Portal

                | Developed with ❤️

            </p>

        </footer>

    </div>
    <!-- main end -->



    <!-- Scroll Button -->

    <button class="scroll-top">

        <i class="fas fa-arrow-up"></i>

    </button>



    <!-- Dashboard JS -->

    <script src="dddashboard.js"></script>

</body>

</html>