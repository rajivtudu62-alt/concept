<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Concept Academy | Teacher Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0d47a1,#1565c0,#42a5f5);
    padding:20px;
    overflow:hidden;
}

body::before{
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    left:-100px;
}

body::after{
    content:"";
    position:absolute;
    width:450px;
    height:450px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    bottom:-150px;
    right:-150px;
}

.login-box{
    position:relative;
    z-index:10;
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(12px);
    padding:35px;
    border-radius:20px;
    box-shadow:0 20px 45px rgba(0,0,0,.25);
    animation:fadeIn .7s ease;
}

@keyframes fadeIn{

from{
opacity:0;
transform:translateY(30px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.logo{
    text-align:center;
    margin-bottom:20px;
}

.logo .icon{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#0d47a1,#1976d2);
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    font-size:40px;
    box-shadow:0 10px 25px rgba(13,71,161,.3);
}

.logo h1{
    margin-top:15px;
    color:#0d47a1;
    font-size:28px;
}

.logo p{
    color:#777;
    margin-top:5px;
    font-size:14px;
}

.login-title{
    text-align:center;
    color:#333;
    margin-bottom:25px;
    font-size:22px;
}

.input-group{
    position:relative;
    margin-bottom:18px;
}

.input-group input{
    width:100%;
    padding:14px 48px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    font-size:15px;
    transition:.3s;
}

.input-group input:focus{
    border-color:#1976d2;
    box-shadow:0 0 10px rgba(25,118,210,.2);
}

.input-group .left-icon{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    color:#1976d2;
}

.toggle-password{
    position:absolute;
    right:16px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#666;
}

button{
    width:100%;
    border:none;
    padding:14px;
    background:linear-gradient(90deg,#0d47a1,#1976d2);
    color:white;
    border-radius:10px;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
    font-weight:bold;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(13,71,161,.25);
}

.error-box{
    background:#ffebee;
    color:#d32f2f;
    padding:12px;
    border-radius:8px;
    margin-bottom:18px;
    text-align:center;
    border-left:5px solid #d32f2f;
    font-weight:bold;
}

.footer{
    margin-top:25px;
    text-align:center;
    font-size:13px;
    color:#777;
}

.footer span{
    color:#0d47a1;
    font-weight:bold;
}

@media(max-width:500px){

.login-box{
padding:25px;
border-radius:15px;
}

.logo .icon{
width:75px;
height:75px;
font-size:32px;
}

.logo h1{
font-size:24px;
}

.login-title{
font-size:20px;
}

button{
font-size:15px;
}

}
.logo{
    text-align:center;
    margin-bottom:20px;
}

.academy-logo{
    width:100px;
    height:100px;
    object-fit:contain;
    background:#fff;
    border-radius:50%;
    padding:8px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
    margin-bottom:12px;
}

.logo h1{
    color:#0d47a1;
    font-size:28px;
    font-weight:700;
    margin-bottom:5px;
}

.logo p{
    color:#666;
    font-size:14px;
}

@media(max-width:500px){

.academy-logo{
    width:80px;
    height:80px;
}

.logo h1{
    font-size:22px;
}

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

    <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo" class="academy-logo">

    <h1>Concept Academy</h1>

    <p>Teacher Management Portal</p>

</div>

<div class="login-title">
Teacher Login
</div>

<?php
if(isset($_SESSION['error']))
{
?>

<div class="error-box" id="errorBox">
<i class="fas fa-circle-exclamation"></i>
<?php echo $_SESSION['error']; ?>
</div>

<?php
unset($_SESSION['error']);
}
?>

<form action="teacher_process.php" method="POST">

<div class="input-group">

<i class="fas fa-user left-icon"></i>

<input
type="text"
name="user_id"
placeholder="Teacher User ID"
required>

</div>

<div class="input-group">

<i class="fas fa-lock left-icon"></i>

<input
type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<span class="toggle-password" onclick="togglePassword()">
<i class="fas fa-eye" id="eyeIcon"></i>
</span>

</div>

<button type="submit">

<i class="fas fa-right-to-bracket"></i>

Login

</button>

</form>

<div class="footer">

© 2026 <span>Concept Academy</span><br>

All Rights Reserved.

</div>

</div>

<script>

function togglePassword(){

let password=document.getElementById("password");
let eye=document.getElementById("eyeIcon");

if(password.type==="password")
{
password.type="text";
eye.classList.remove("fa-eye");
eye.classList.add("fa-eye-slash");
}
else
{
password.type="password";
eye.classList.remove("fa-eye-slash");
eye.classList.add("fa-eye");
}

}

setTimeout(function(){

let box=document.getElementById("errorBox");

if(box)
{
box.style.transition=".5s";
box.style.opacity="0";

setTimeout(function(){

box.style.display="none";

},500);

}

},3000);

</script>

</body>
</html>