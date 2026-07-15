<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: studentlogin.php");
    exit();
}

$msg = "";

$id = $_SESSION['student_id'];

$query = mysqli_query($conn,"SELECT * FROM student WHERE id='$id'");
$student = mysqli_fetch_assoc($query);

if(isset($_POST['change_password'])){

    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Teacher/Admin ne password reset kiya hai
    if($student['must_change_password'] == 1){

        if($new_password != $confirm_password){

            $msg = "<div class='error'>
            ❌ New Password and Confirm Password do not match!
            </div>";

        }
        elseif(password_verify($new_password, $student['password'])){

            $msg = "<div class='error'>
            ❌ New Password cannot be the same as Temporary Password!
            </div>";

        }
        else{

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            mysqli_query($conn,"
            UPDATE student
            SET
                password='$hashed_password',
                must_change_password='0'
            WHERE id='$id'
            ");

            $_SESSION['success'] = "Password Changed Successfully.";

            header("Location: demostudent_dashboard.php");
            exit();
        }

    }
    else{

        $old_password = trim($_POST['old_password']);

        if(!password_verify($old_password, $student['password'])){

            $msg = "<div class='error'>
            ❌ Old Password Incorrect!
            </div>";

        }
        elseif($new_password != $confirm_password){

            $msg = "<div class='error'>
            ❌ New Password and Confirm Password do not match!
            </div>";

        }
        elseif(password_verify($new_password, $student['password'])){

            $msg = "<div class='error'>
            ❌ New Password cannot be the same as Old Password!
            </div>";

        }
        else{

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            mysqli_query($conn,"
            UPDATE student
            SET
                password='$hashed_password',
                must_change_password='0'
            WHERE id='$id'
            ");

            $_SESSION['success'] = "Password Changed Successfully.";

            header("Location: demostudent_dashboard.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<meta charset="UTF-8">
<title>Change Password</title>

<style>
.password-box{
    position:relative;
    margin:10px 0;
}

.password-box input{
    width:100%;
    padding:12px 45px 12px 12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

.toggle-password{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#666;
    font-size:18px;
}
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#eef2ff;
}

/* Header */

.header{
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    padding:18px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

/* Academy */

.academy-header{
    display:flex;
    align-items:center;
    gap:15px;
}

.academy-logo{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #fff;
    box-shadow:0 8px 20px rgba(0,0,0,.2);
}

.academy-header h1{
    margin:0;
    color:#fff;
    font-size:32px;
    font-weight:700;
}

.academy-header p{
    margin-top:5px;
    color:#e3f2fd;
    font-size:14px;
    letter-spacing:1px;
}

/* Back Button */

.back-btn{
    background:#fff;
    color:#1565c0;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.back-btn:hover{
    background:#e3f2fd;
}

/* Card */

.container{
    width:100%;
    max-width:450px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,.12);
}

h2{
    text-align:center;
    color:#2563eb;
    margin-bottom:20px;
}

/* Inputs */

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.3s;
}

input:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 8px rgba(37,99,235,.25);
}

/* Button */

button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    font-weight:bold;
    transition:.3s;
}

button:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

/* Messages */

.success{
    background:#d1fae5;
    color:#065f46;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}

.error{
    background:#fee2e2;
    color:#991b1b;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}

/* Tablet */

@media(max-width:768px){

.header{
    flex-direction:column;
    text-align:center;
}

.academy-header{
    flex-direction:column;
}

.academy-logo{
    width:65px;
    height:65px;
}

.academy-header h1{
    font-size:24px;
}

.academy-header p{
    font-size:12px;
}

.container{
    width:92%;
    padding:22px;
}

}

/* Mobile */

@media(max-width:480px){

.container{
    width:95%;
    padding:18px;
}

input{
    padding:11px;
}

button{
    padding:12px;
}

.back-btn{
    width:100%;
    text-align:center;
}

}
</style>
</head>

<body>

<div class="header">

    <div class="academy-header">

        <img src="Image/IMG/CONCEPTLOGO.jpeg"
             alt="Concept Academy Logo"
             class="academy-logo">

        <div>
            <h1>Concept Academy</h1>
            <p>Excellence in Education</p>
        </div>

    </div>

    <?php if($student['must_change_password'] == 0){ ?>
<a href="demostudent_dashboard.php" class="back-btn">
    ← Back to Dashboard
</a>
<?php } ?>

</div>
<div class="container">
<h2>
<?php
if($student['must_change_password'] == 1){
    echo "🔒 Set New Password";
}else{
    echo "🔑 Change Password";
}
?>
</h2>

<?php echo $msg; ?>

<form method="POST">

<?php if($student['must_change_password'] == 0){ ?>

<div class="password-box">
    <input type="password"
           id="old_password"
           name="old_password"
           placeholder="Old Password"
           required>

    <span class="toggle-password"
          onclick="togglePassword('old_password', this)">
        <i class="fa-solid fa-eye"></i>
    </span>
</div>

<?php } ?>

<div class="password-box">
    <input type="password"
           id="new_password"
           name="new_password"
           placeholder="New Password"
           required>

    <span class="toggle-password"
          onclick="togglePassword('new_password', this)">
        <i class="fa-solid fa-eye"></i>
    </span>
</div>

<div class="password-box">
    <input type="password"
           id="confirm_password"
           name="confirm_password"
           placeholder="Confirm Password"
           required>

    <span class="toggle-password"
          onclick="togglePassword('confirm_password', this)">
        <i class="fa-solid fa-eye"></i>
    </span>
</div>

<button type="submit" name="change_password">
<?php
if($student['must_change_password']==1){
    echo "Set Password";
}else{
    echo "Change Password";
}
?>
</button>

</form>

</div>
<script>
function togglePassword(id, element){

    let input = document.getElementById(id);
    let icon = element.querySelector("i");

    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }else{
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
</body>
</html>
