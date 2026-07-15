<?php
session_start();

$application_id = "";

if(isset($_GET['app']))
{
    $application_id = htmlspecialchars($_GET['app']);
}
else
{
    header("Location: enrollnow.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admission Submitted | Concept Academy</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{

background:linear-gradient(135deg,#1565C0,#42A5F5);

display:flex;
justify-content:center;
align-items:center;

min-height:100vh;

padding:20px;

}

.card{

width:600px;
max-width:100%;

background:#fff;

border-radius:15px;

padding:35px;

text-align:center;

box-shadow:0 10px 30px rgba(0,0,0,.2);

}

.success{

font-size:80px;

margin-bottom:15px;

}

h2{

color:#2E7D32;

margin-bottom:15px;

}

.message{

font-size:17px;

color:#555;

margin-bottom:25px;

line-height:28px;

}

.table{

width:100%;

border-collapse:collapse;

margin:25px 0;

}

.table td{

border:1px solid #ddd;

padding:12px;

text-align:left;

}

.table td:first-child{

font-weight:bold;

background:#f5f5f5;

width:45%;

}

.badge{

display:inline-block;

padding:8px 18px;

background:#FFC107;

color:#000;

border-radius:30px;

font-weight:bold;

}

.note{

margin-top:25px;

background:#E3F2FD;

padding:15px;

border-left:5px solid #1565C0;

text-align:left;

line-height:28px;

}

.btn{

display:inline-block;

margin-top:30px;

padding:12px 30px;

background:#1565C0;

color:#fff;

text-decoration:none;

border-radius:8px;

font-size:16px;

transition:.3s;

}

.btn:hover{

background:#0D47A1;

}

.footer{

margin-top:25px;

font-size:14px;

color:#777;

}

</style>

</head>

<body>

<div class="card">

<div class="success">
✅
</div>

<h2>Admission Submitted Successfully</h2>

<p class="message">

Thank you for choosing
<b>Concept Academy</b>.

Your admission request has been submitted successfully.

</p>

<table class="table">

<tr>

<td>Application ID</td>

<td><?php echo $application_id; ?></td>

</tr>

<tr>

<td>Status</td>

<td>

<span class="badge">

Pending Verification

</span>

</td>

</tr>

<tr>

<td>Email Status</td>

<td>

Confirmation Email Sent

</td>

</tr>

</table>

<div class="note">

<b>Next Step</b>

<ul style="margin-top:10px;margin-left:20px;">

<li>Your application is under verification.</li>

<li>The teacher will review your admission request.</li>

<li>Once approved, your User ID and Password will be sent to your registered email.</li>

<li>Please keep your Application ID for future reference.</li>

</ul>

</div>

<a href="conceptACDEMY.php" class="btn">

Go To Home

</a>

<div class="footer">

© <?php echo date("Y"); ?>

Concept Academy

All Rights Reserved.

</div>

</div>

</body>
</html>