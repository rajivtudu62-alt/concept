<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Login | Concept Academy</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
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
    top:-120px;
    left:-120px;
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
    border-radius:20px;
    padding:35px;
    box-shadow:0 20px 45px rgba(0,0,0,.25);
    animation:fadeIn .7s ease;
}

@keyframes fadeIn{

from{
opacity:0;
transform:translateY(25px);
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

.logo img{
    width:95px;
    height:95px;
    object-fit:cover;
    border-radius:50%;
    background:#fff;
    padding:5px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.logo h1{
    margin-top:12px;
    color:#0d47a1;
    font-size:28px;
}

.logo p{
    color:#666;
    font-size:14px;
}

.login-title{
    text-align:center;
    color:#333;
    margin-bottom:25px;
    font-size:22px;
    font-weight:bold;
}

.error-msg{
    background:#ffebee;
    color:#d32f2f;
    padding:12px;
    border-radius:8px;
    margin-bottom:18px;
    text-align:center;
    border-left:5px solid #d32f2f;
    font-weight:bold;
}

.input-group{
    position:relative;
    margin-bottom:18px;
}

.input-group{
    position:relative;
    margin-bottom:18px;
}

.left-icon{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#1565c0;
    z-index:2;
}

.input-group input{
    width:100%;
    height:52px;
    padding-left:45px;
    padding-right:45px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
}

.toggle-password{
    position:absolute;
    top:50%;
    right:15px;
    transform:translateY(-50%);
    cursor:pointer;
    color:#1565c0;
    z-index:100;
    display:flex;
    align-items:center;
    justify-content:center;
}

.input-group input{
    width:100%;
    padding:14px 48px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    transition:.3s;
    font-size:15px;
}

.input-group input:focus{
    border-color:#1976d2;
    box-shadow:0 0 10px rgba(25,118,210,.2);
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
    padding:14px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#0d47a1,#1976d2);
    color:#fff;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
    font-weight:bold;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,0,0,.2);
}

.footer{
    margin-top:25px;
    text-align:center;
    color:#777;
    font-size:13px;
}

.footer span{
    color:#0d47a1;
    font-weight:bold;
}

@media(max-width:500px){

.login-box{
padding:25px;
}

.logo img{
width:80px;
height:80px;
}

.logo h1{
font-size:23px;
}

.login-title{
font-size:20px;
}

}


</style>

</head>

<body>

<div class="login-box">

<div class="logo">

<img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">

<h1>Concept Academy</h1>

<p>Student Management Portal</p>

</div>

<div class="login-title">
🎓 Student Login
</div>

<?php
if(isset($_GET['error'])){
?>

<div class="error-msg" id="errorBox">
<i class="fas fa-circle-exclamation"></i>
Invalid User ID or Password
</div>

<?php
}
?>

<form action="student_process.php" method="POST">

<div class="input-group">

<i class="fas fa-user left-icon"></i>

<input
type="text"
name="userid"
placeholder="Enter User ID"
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

© 2026 <span>Concept Academy Rajnagar</span>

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