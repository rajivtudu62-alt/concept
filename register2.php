
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account</title>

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
    background:linear-gradient(135deg,#0f172a,#1e293b,#2563eb);
}

.register-box{
    width:430px;
    padding:35px;
    border-radius:20px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    box-shadow:0 15px 35px rgba(0,0,0,.3);
    border:1px solid rgba(255,255,255,.2);
}

.register-box h1{
    text-align:center;
    color:#fff;
    margin-bottom:10px;
}

.register-box p{
    text-align:center;
    color:#dbeafe;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:6px;
    color:#fff;
    font-size:14px;
}

.input-group input{
    width:100%;
    padding:12px;
    border:none;
    outline:none;
    border-radius:10px;
    background:rgba(255,255,255,.15);
    color:#fff;
    font-size:15px;
    transition:.3s;
}

.input-group input::placeholder{
    color:#d1d5db;
}

.input-group input:focus{
    box-shadow:0 0 12px rgba(214, 108, 235, 0.8);
}

.password-box{
    position:relative;
}

.password-box button{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    border:none;
    background:none;
    color:white;
    cursor:pointer;
}

.register-btn{
    width:100%;
    padding:13px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.register-btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

.login-link{
    margin-top:20px;
    text-align:center;
    color:white;
}

.login-link a{
    color:#93c5fd;
    text-decoration:none;
    font-weight:bold;
}

.login-link a:hover{
    color:white;
}

@media(max-width:500px){
    .register-box{
        width:95%;
        padding:25px;
    }
}

</style>
</head>
<body>

<div class="register-box">

    <h1>Create Account</h1>
    <p>Register your account</p>

    <form action="register1_process.php" method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="Username" placeholder="Enter User name" required>
        </div>

        <div class="input-group">
            <label>Password</label>

            <div class="password-box">
                <input type="password" id="password" name="Password" placeholder="Enter Password" required>
                <button type="button" onclick="togglePassword()">👁</button>
            </div>

        </div>

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter Full Name" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="input-group">
            <label>Mobile Number</label>
            <input type="text" name="mobile" placeholder="Enter Mobile Number" required>
        </div>

        <button type="submit" class="register-btn">
            Create Account
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

<script>
function togglePassword() {
    let password = document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>

</body>
</html>
