<?php
session_start();

if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])) {
    header("Location: adminlogin.php"); // ya apna common landing page
    exit();
}

include("db.php");
// Summary
$totalStudents = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM student"))['total'];
$totalClasses  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(DISTINCT class) total FROM student"))['total'];

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$class  = isset($_GET['class']) ? trim($_GET['class']) : "";

$sql = "SELECT * FROM student WHERE 1";

if($class != ""){
    $class = mysqli_real_escape_string($conn,$class);
    $sql .= " AND class='$class'";
}

if($search != ""){
    $s = mysqli_real_escape_string($conn,$search);
    $sql .= " AND (
        student_name LIKE '%$s%' OR
        father_name LIKE '%$s%' OR
        mobile LIKE '%$s%' OR
        user_id LIKE '%$s%'
    )";
}

$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/student_list.css">
    <script src="js/student_list.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif
        }

        body {
            background: #f3f5fb;
            padding: 20px
        }

        .container {
            max-width: 1300px;
            margin: auto
        }

        .header {
            background: linear-gradient(135deg, #0d6efd, #3b82f6);
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 20px
        }

        .card {
            background: #fff;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08)
        }

        .card h2 {
            color: #0d6efd;
            font-size: 30px;
            margin-top: 8px
        }

        .filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            margin-bottom: 20px
        }

        .filter input,
        .filter select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            min-width: 220px
        }

        .filter button,
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background: #0d6efd;
            color: #fff;
            cursor: pointer;
            text-decoration: none
        }

        .table-box {
            overflow: auto;
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08)
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 12px
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: center
        }

        tr:hover {
            background: #f7f9ff
        }

        .photo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: #fff;
            font-size: 12px
        }

        .active {
            background: #16a34a
        }

        .inactive {
            background: #dc2626
        }

        .action a {
            text-decoration: none;
            margin: 0 4px
        }

        .view {
            color: #2563eb
        }

        .edit {
            color: #eab308
        }

        .delete {
            color: #dc2626
        }

        @media(max-width:768px) {
            .filter {
                flex-direction: column
            }

            .filter input,
            .filter select,
            .filter button {
                width: 100%
            }
        }
        .back-btn{
    display:inline-block;
    background:#fff;
    color:#0d6efd;
    text-decoration:none;
    padding:8px 15px;
    border-radius:8px;
    font-weight:bold;
    margin-bottom:15px;
    transition:0.3s;
}

.back-btn:hover{
    background:#e9ecef;
}
.reset{
    color:#8b5cf6;
    margin:0 5px;
}

.reset:hover{
    color:#6d28d9;
}
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
    <?php
$dashboard = isset($_SESSION['admin'])
    ? "admin_dashboard.php"
    : "teacher_dashboard.php";
?>

<a href="<?php echo $dashboard; ?>" class="back-btn">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

    <h1><i class="fa-solid fa-user-graduate"></i> Student Management</h1>
    <p>Concept Academy</p>
</div>

        <div class="cards">
            <div class="card">
                <div>Total Students</div>
                <h2>
                    <?php echo $totalStudents; ?>
                </h2>
            </div>
            <div class="card">
                <div>Total Classes</div>
                <h2>
                    <?php echo $totalClasses; ?>
                </h2>
            </div>
        </div>

        <form class="filter" method="GET">
            <input type="text" name="search" placeholder="Search Name / Mobile / User ID"
                value="<?php echo htmlspecialchars($search); ?>">

            <select name="class">
                <option value="">All Classes</option>
                <?php
for($i=6;$i<=12;$i++){
    $sel=($class==$i)?"selected":"";
    echo "<option value='$i' $sel>Class $i</option>";
}
?>
            </select>

            <button type="submit"><i class="fa fa-search"></i> Search</button>
            <a href="student_list.php" class="btn">Reset</a>
        </form>

        <div class="table-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>Class</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Admission</th>
                    <th>Status</th>
                    <th>User ID</th>
                    <th>Action</th>
                </tr>

                <?php
if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){
$img = !empty($row['photo'])
    ? "uploads/students/" . $row['photo']
    : "Image/default-user.png";

$statusClass = strtolower($row['status'])=="active" ? "active":"inactive";
echo "<tr>";
echo "<td>{$row['id']}</td>";
echo "<td><img class='photo' src='{$img}'></td>";
echo "<td>".htmlspecialchars($row['student_name'])."</td>";
echo "<td>".htmlspecialchars($row['father_name'])."</td>";
echo "<td>{$row['class']}</td>";
echo "<td>".htmlspecialchars($row['mobile'])."</td>";
echo "<td>".htmlspecialchars($row['email'])."</td>";
echo "<td>{$row['admission_date']}</td>";
echo "<td><span class='badge {$statusClass}'>{$row['status']}</span></td>";
echo "<td>".htmlspecialchars($row['user_id'])."</td>";
echo "<td class='action'>
<a class='view' href='view_student.php?id={$row['id']}' title='View'><i class='fa fa-eye'></i></a>

<a class='edit' href='edit_student.php?id={$row['id']}' title='Edit'><i class='fa fa-pen'></i></a>

<a href='reset_student_password.php?id={$row['id']}'
class='reset'
onclick=\"return confirm('Reset this student password?')\"
title='Reset Password'>
<i class='fa fa-key'></i>
</a>

<a class='delete'
onclick=\"return confirm('Delete this student?')\"
href='delete_student.php?id={$row['id']}'
title='Delete'>
<i class='fa fa-trash'></i>
</a>
</td>";
}
}else{
echo "<tr><td colspan='11'>No students found.</td></tr>";
}
?>
            </table>
        </div>
    </div>
</body>

</html>