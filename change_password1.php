<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("db.php");

/*==================================
    TEACHER LOGIN CHECK
==================================*/

if(!isset($_SESSION['teacher_id']))
{
    header("Location: teacherlogin.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$message = "";
$message_type = "";

/*==================================
    CSRF TOKEN
==================================*/

if(empty($_SESSION['csrf_token']))
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/*==================================
    CHANGE PASSWORD
==================================*/

if(isset($_POST['change_password']))
    
{

    /* CSRF CHECK */

    if(
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    )
    {
        die("Invalid Request.");
    }

    $old_password     = trim($_POST['old_password']);
    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(
        empty($old_password) ||
        empty($new_password) ||
        empty($confirm_password)
    )
    {
        $message="All fields are required.";
        $message_type="error";
    }

    elseif($new_password != $confirm_password)
    {
        $message="New Password and Confirm Password do not match.";
        $message_type="error";
    }

    elseif(
        !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/',$new_password)
    )
    {
        $message="Password must contain uppercase, lowercase, number, special character and minimum 8 characters.";
        $message_type="error";
    }

    else
    {

       $stmt = mysqli_prepare(
    $conn,
    "SELECT password FROM teachers WHERE id=?"
);
        mysqli_stmt_bind_param($stmt,"i",$teacher_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)==1)
        {

            $teacher = mysqli_fetch_assoc($result);

            if(password_verify($old_password,$teacher['password']))
            {

                if(password_verify($new_password,$teacher['password']))
                {
                    $message="New password cannot be same as old password.";
                    $message_type="error";
                }

                else
                {

                    $hashed_password = password_hash(
                        $new_password,
                        PASSWORD_DEFAULT
                    );

                    $update = mysqli_prepare(
    $conn,
    "UPDATE teachers
     SET password=?
     WHERE id=?"
);

                    mysqli_stmt_bind_param(
                        $update,
                        "si",
                        $hashed_password,
                        $teacher_id
                    );

                    if(mysqli_stmt_execute($update))
                    {

                        $_SESSION['csrf_token']=bin2hex(random_bytes(32));

                        $message="Password Updated Successfully.";
                        $message_type="success";

                    }
                    else
                    {
                        $message="Unable to update password.";
                        $message_type="error";
                    }

                }

            }
            else
            {
                $message="Old Password is incorrect.";
                $message_type="error";
            }

        }
        else
        {
            $message="Teacher account not found.";
            $message_type="error";
        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Concept Academy | Change Password</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="change_password.css">

</head>

<body>

<div class="container">

    <!-- Logo -->

    <div class="logo-box">

        <!-- Replace with your logo -->
        <img
        src="Image/IMG/CONCEPTLOGO.jpeg"
        alt="Concept Academy Logo">

        <h2>Concept Academy</h2>

        <p>Teacher Password Security</p>

    </div>

    <!-- Alert -->

    <?php if(!empty($message)){ ?>

    <div class="<?php echo $message_type; ?>">

        <?php echo htmlspecialchars($message); ?>

    </div>

    <?php } ?>

    <!-- Form -->

    <form
    method="POST"
    id="passwordForm">

        <input
        type="hidden"
        name="csrf_token"
        value="<?php echo $_SESSION['csrf_token']; ?>">

        <!-- Old Password -->

        <div class="form-group">

            <label>
                Old Password
            </label>

            <div class="password-box">

                <input
                type="password"
                id="old_password"
                name="old_password"
                required>

                <span
                onclick="togglePassword('old_password',this)">
                <i class="fa-solid fa-eye"></i>
                </span>

            </div>

        </div>

        <!-- New Password -->

        <div class="form-group">

            <label>
                New Password
            </label>

            <div class="password-box">

                <input
                type="password"
                id="new_password"
                name="new_password"
                required>

                <span
                onclick="togglePassword('new_password',this)">
                <i class="fa-solid fa-eye"></i>
                </span>

            </div>

            <div id="strengthText"></div>

        </div>

        <!-- Confirm Password -->

        <div class="form-group">

            <label>
                Confirm Password
            </label>

            <div class="password-box">

                <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                required>

                <span
                onclick="togglePassword('confirm_password',this)">
                <i class="fa-solid fa-eye"></i>
                </span>

            </div>

        </div>

        <!-- Submit -->

        <button
        class="btn"
        id="submitBtn"
        type="submit"
        name="change_password">

            <i class="fa-solid fa-key"></i>

            Update Password

        </button>

    </form>

    <div class="footer">

        © <?php echo date("Y"); ?>

        Concept Academy

    </div>

</div>

<script src="change_password.js"></script> 

</body>
</html>