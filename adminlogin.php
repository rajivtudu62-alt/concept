<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin Login | Concept Academy</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(
    135deg,
    #0d47a1,
    #1565c0,
    #42a5f5
    );
}

.login-box{

    width:400px;
    background:#fff;

    padding:40px;
    border-radius:20px;

    box-shadow:
    0 20px 50px rgba(0,0,0,.2);

    text-align:center;
}

.logo{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;

    margin-bottom:15px;

    border:4px solid #0d47a1;
}

h2{
    color:#0d47a1;
    margin-bottom:8px;
}

.subtitle{
    color:#777;
    margin-bottom:30px;
    font-size:14px;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

/* Left Icons */
.input-group > .fa-user-shield,
.input-group > .fa-lock{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#0d47a1;
    font-size:16px;
}

/* Input */
.input-group input{
    width:100%;
    padding:14px 50px 14px 45px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    font-size:15px;
}

/* Eye Toggle */
.toggle-password{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#0d47a1;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:16px;
}

.toggle-password i{
    position:static !important;
    transform:none !important;
    color:#0d47a1;
}
.input-group input{

    width:100%;
    padding:14px 14px 14px 45px;

    border:1px solid #ddd;
    border-radius:10px;

    outline:none;
    font-size:15px;
}

.input-group input:focus{
    border-color:#0d47a1;
}

button{

    width:100%;
    padding:14px;

    border:none;
    border-radius:10px;

    background:linear-gradient(
    135deg,
    #ff9800,
    #ffb300
    );

    color:#fff;
    font-size:16px;
    font-weight:600;

    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
}

.footer{
    margin-top:20px;
    color:#777;
    font-size:13px;
}
.toggle-password{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#0d47a1;
    font-size:16px;
}

</style>
</head>
<body>

<div class="login-box">

    <!-- Logo -->
    <img src="Image/IMG/CONCEPTLOGO.jpeg" class="logo">

    <h2>Super Admin Login</h2>
    <p class="subtitle">Concept Academy Management System</p>
    <?php
if(isset($_SESSION['error']))
{
?>
<div id="errorAlert" style="
    background:#ffebee;
    color:#d32f2f;
    border:1px solid #ef9a9a;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
    font-weight:600;
    text-align:center;
">
    <i class="fa-solid fa-circle-exclamation"></i>
    <?php
        echo $_SESSION['error'];
        unset($_SESSION['error']);
    ?>
</div>
<?php
}
?>

    <form action="admin_process.php" method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user-shield"></i>
            <input type="text"
                   name="username"
                   placeholder="Enter User ID"
                   required>
        </div>

        <div class="input-group">
    <i class="fa-solid fa-lock"></i>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Enter Password"
        required>

    <span class="toggle-password" onclick="togglePassword()">
        <i class="fa-solid fa-eye" id="toggleIcon"></i>
    </span>
</div>

        <button type="submit">
            Login
        </button>

    </form>

    <div class="footer">
        © 2026 Concept Academy
    </div>

</div>
<script>
function togglePassword(){

    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if(password.type === "password"){
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }else{
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

// Auto hide error after 3 seconds
const errorAlert = document.getElementById("errorAlert");

if(errorAlert){
    setTimeout(function(){

        errorAlert.style.transition = "0.5s";
        errorAlert.style.opacity = "0";

        setTimeout(function(){
            errorAlert.remove();
        },500);

    },3000);
}
</script>
</body>
</html>