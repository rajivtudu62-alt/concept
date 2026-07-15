<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Enroll Now | Concept Academy</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:linear-gradient(135deg,#1565c0,#42a5f5);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

.container{
width:100%;
max-width:500px;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.logo{
text-align:center;
margin-bottom:20px;
}

.logo img{
width:100px;
height:100px;
border-radius:50%;
object-fit:cover;
border:4px solid #1565c0;
}

.logo h2{
color:#1565c0;
margin-top:10px;
}

input,select,textarea{
width:100%;
padding:12px;
margin-top:5px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:8px;
}

button{
width:100%;
padding:12px;
background:#1565c0;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#0d47a1;
}

.success{
text-align:center;
padding:30px;
}

.success h2{
color:green;
margin-bottom:15px;
}

.success p{
font-size:18px;
}

</style>

</head>
<body>

<div class="container">

<div class="logo">
<img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo">
<h2>Concept Academy</h2>
<p>Student Enrollment Form</p>
</div>
<form action="send_otp.php" method="POST" autocomplete="off">

<label>Student Name</label>
<input
type="text"
name="student_name"
maxlength="60"
pattern="[A-Za-z ]+"
placeholder="Enter Student Name"
required>

<label>Father Name</label>
<input
type="text"
name="father_name"
maxlength="60"
pattern="[A-Za-z ]+"
placeholder="Enter Father Name"
required>

<label>Mobile Number</label>
<input
type="text"
name="mobile_number"
maxlength="10"
minlength="10"
pattern="[0-9]{10}"
inputmode="numeric"
autocomplete="tel"
placeholder="Enter Mobile Number"
oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
required>
<label>Email Address</label>
<input
type="email"
name="email"
placeholder="Enter Email Address"
autocomplete="email"
required>
<label>Select Class</label>
<select name="select_class" required>
<option value="">Choose Class</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>
<option>11</option>
<option>12</option>
</select>

<label>Address</label>
<textarea
name="address"
rows="4"
required
placeholder="Enter Complete Address"></textarea>

<button type="submit" name="submit">
Enroll & Verify Email
</button>

</form>
</div>

</body>
</html>