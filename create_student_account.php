<?php
include("db.php");

if(!isset($_GET['id']))
{
    die("Invalid Request");
}

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM enrollnow WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

if(!$row)
{
    die("Student Record Not Found");
}

$user_id = "STU".rand(1000,9999);
?>
<!DOCTYPE html>
<html>
<head>
<title>Create Student Account</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.form-box{
    width:450px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

h2{
    text-align:center;
    color:#1565c0;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-top:5px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:8px;
    background:#4caf50;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#388e3c;
}

.readonly{
    background:#f1f1f1;
}

</style>
</head>
<body>

<div class="form-box">

<h2>🎓 Create Student Account</h2>

<form action="save_student.php" method="POST">

<input type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<label>Student Name</label>
<input type="text"
value="<?php echo $row['student_name']; ?>"
readonly
class="readonly">

<label>Class</label>
<input type="text"
value="<?php echo $row['select_class']; ?>"
readonly
class="readonly">

<label>User ID</label>
<input type="text"
name="user_id"
value="<?php echo $user_id; ?>"
readonly
class="readonly">

<label>Create Password</label>
<input type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit" name="create_account" value="1">
✅ Create Account
</button>

</form>

</div>

</body>
</html>