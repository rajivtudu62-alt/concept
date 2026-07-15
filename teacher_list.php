<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: adminlogin.php");
    exit();
}

include("db.php");
$result = mysqli_query($conn, "SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher List</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
}

.container{
    width:95%;
    margin:30px auto;
}

h2{
    text-align:center;
    color:#0d47a1;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#0d47a1;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f5f5f5;
}

.edit{
    background:#28a745;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:#dc3545;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
}

.header{
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    color:white;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.logo{
    font-size:32px;
    font-weight:bold;
}

.subtitle{
    font-size:14px;
    opacity:0.9;
}

.container{
    width:95%;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d47a1;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f8f9fa;
}

.edit{
    background:#28a745;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
}

.delete{
    background:#dc3545;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
}

.total{
    margin-bottom:15px;
    font-size:18px;
    font-weight:bold;
    color:#0d47a1;
}
</style>

</head>
<body>

<div class="container">

<div class="card">

<div class="total">
Total Teachers :
<?php echo mysqli_num_rows($result); ?>
</div>

<h2>Teacher List</h2>
<div class="header">
    <div class="logo">🎓 Concept Academy</div>
    <div class="subtitle">
        Teacher Management System
    </div>
</div>
<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Mobile</th>
    <th>Email</th>
    <th>Subject</th>
    <th>User ID</th>
    <th>Password</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['teacher_name']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['user_id']; ?></td>
    <td>********</td>

    <td>
        <a class="edit"
        href="edit_teacher.php?id=<?php echo $row['id']; ?>">
        Edit
        </a>

        <a class="delete"
        href="delete_teacher.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Are you sure you want to delete this teacher?');">
        Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>