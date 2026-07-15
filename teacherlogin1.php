<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login System</title>
<link rel="stylesheet" href="style.css">
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(
        135deg,
        #0f172a,
        #1e293b,
        #2563eb
    );
}

.container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.login-box{
    width:420px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:20px;
    padding:40px;
    box-shadow:
    0 15px 35px rgba(0,0,0,0.3);
}

.login-box h1{
    text-align:center;
    color:white;
    margin-bottom:10px;
}

.login-box p{
    text-align:center;
    color:#dbeafe;
    margin-bottom:35px;
}

.input-group{
    position:relative;
    margin-bottom:25px;
}

.input-group input{
    width:100%;
    padding:15px;
    border:none;
    outline:none;
    border-radius:10px;
    background:rgba(255,255,255,0.15);
    color:white;
    font-size:16px;
}

.input-group label{
    position:absolute;
    top:15px;
    left:15px;
    color:#d1d5db;
    transition:0.3s;
    pointer-events:none;
}

.input-group input:focus,
.input-group input:valid{
    border:1px solid #60a5fa;
}

.input-group input:focus + label,
.input-group input:valid + label{
    top:-10px;
    left:10px;
    background:#2563eb;
    padding:2px 8px;
    border-radius:5px;
    font-size:12px;
    color:white;
}

.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    background:#1d4ed8;
}

.links{
    margin-top:20px;
    display:flex;
    justify-content:space-between;
}

.links a{
    color:#bfdbfe;
    text-decoration:none;
    font-size:14px;
}

.links a:hover{
    color:white;
}

@media(max-width:500px){

.login-box{
    width:100%;
    padding:30px;
}

}
.error-msg{
    margin-top:15px;
    padding:12px;
    text-align:center;
    border-radius:8px;
    background:rgba(255,0,0,0.15);
    border:1px solid rgba(255,0,0,0.3);
    color:#ffb4b4;
    font-size:14px;
}

</style>
</head>
<body>

<div class="container">

    <div class="login-box">

        <h1>Welcome Back</h1>
        <p>Login to continue</p>

        <form action="teacherlogin_process.php" method="POST">

            <div class="input-group">
                <input type="text" name="userid" required>
                <label>User ID</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
<button type="submit" name="login" class="btn">
    Login
</button>

<?php
if(isset($_GET['error'])){
    echo '<div class="error-msg">
            Invalid User ID or Password
          </div>';
}
?>


        </form>

        <div class="links">
            <a href="#">Forgot Password?</a>
            <a href="register.php">Create Account</a>
        </div>

    </div>

</div>

</body>
</html>