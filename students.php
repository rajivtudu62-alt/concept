<?php
include "students_process.php";
$success = "";
if(isset($_POST['add_student'])){

    $photo = time().'_'.$_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
   move_uploaded_file($tmp,"Image/IMG/uploads/".$photo);

    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $class = $_POST['class'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $admission_date = $_POST['admission_date'];
    
    $user_id = "STU".rand(1000,9999);

    $hash_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO students
    (student_name,father_name,class,mobile,email,address,
    admission_date,user_id,password,photo)
    VALUES
    ('$student_name','$father_name','$class','$mobile',
    '$email','$address','$admission_date',
    '$user_id','$hash_password','$photo')";

    if(mysqli_query($conn,$sql)){

        $success = "✅ Student Added Successfully!<br>
        User ID: <b>$user_id</b><br>
        Password: <b>$password</b>";

    }else{

        $success = "❌ Error : ".mysqli_error($conn);

    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>
<body>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:500px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#0d47a1;
    margin-bottom:25px;
}

input,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:15px;
}

input:focus,
textarea:focus{
    outline:none;
    border-color:#0d47a1;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#0d47a1;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#1565c0;
}

textarea{
    resize:none;
    height:100px;
}
input,
select,
textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:15px;
}

select:focus{
    outline:none;
    border-color:#0d47a1;
}
.success-msg{
    background:#d4edda;
    color:#155724;
    padding:12px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}
</style>
<div class="container">

<h2>🎓 Add Student</h2>
<?php if($success != ""){ ?>
<div class="success-msg">
    <?php echo $success; ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="student_name" placeholder="Student Name" required>
<input type="text" name="father_name" placeholder="Father Name" required>

    <select name="class" required>
    <option value="">Select Class</option>
    <option value="6">Class 6</option>
    <option value="7">Class 7</option>
    <option value="8">Class 8</option>
    <option value="9">Class 9</option>
    <option value="10">Class 10</option>
    <option value="11">Class 11</option>
    <option value="12">Class 12</option>
</select>
    <input type="text" name="mobile" placeholder="Mobile Number" required>

    <textarea name="address" placeholder="Address"></textarea>

<input type="email" name="email" placeholder="Email">

<input type="date" name="admission_date" required>

<input type="password"
       name="password"
       placeholder="Enter Password"
       required>

<label>Student Photo</label>

<input type="file"
       name="photo"
       accept="image/*"
       required>
    <button type="submit" name="add_student">
        Add Student
    </button>

</form>

</div>

</body>
</html>