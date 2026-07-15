<?php
session_start();

include("db.php");
require "mail_config.php";
/* ===========================
   Login Check
=========================== */

if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher_id'])) {
    header("Location: adminlogin.php");
    exit();
}

/* ===========================
   Student ID Check
=========================== */

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: student_list.php?error=invalid_student");
    exit();
}

$student_id = (int)$_GET['id'];

/* ===========================
   Fetch Student
=========================== */

$stmt = mysqli_prepare($conn, "
SELECT id, student_name, email, user_id, password
FROM student
WHERE id=?
LIMIT 1
");

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: student_list.php?error=student_not_found");
    exit();
}

$student = mysqli_fetch_assoc($result);

$email        = trim($student['email']);
$user_id      = $student['user_id'];
$student_name = $student['student_name'];

$msg = "";

/* ===========================
   Verify OTP
=========================== */

if (isset($_POST['verify_otp'])) {

    $entered_otp = trim($_POST['otp']);

    if (empty($entered_otp)) {

        $msg = "<div class='error'>Please enter OTP.</div>";

    } else {

        /* Fetch Latest OTP */
        $stmt = mysqli_prepare($conn, "
        SELECT * FROM password_reset_otp
        WHERE student_id=?
        ORDER BY id DESC
        LIMIT 1
        ");

        mysqli_stmt_bind_param($stmt, "i", $student_id);
        mysqli_stmt_execute($stmt);

        $otpResult = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($otpResult) == 0) {

            $msg = "<div class='error'>OTP not found.</div>";

        } else {

            $otpData = mysqli_fetch_assoc($otpResult);

            /* Already Verified */
            if ($otpData['verified'] == "Yes") {

                $msg = "<div class='error'>OTP already used.</div>";

            }
            /* Expired */
            elseif (strtotime($otpData['expire_time']) < time()) {

                $del = mysqli_prepare($conn, "DELETE FROM password_reset_otp WHERE id=?");
                mysqli_stmt_bind_param($del, "i", $otpData['id']);
                mysqli_stmt_execute($del);

                $msg = "<div class='error'>OTP has expired. Please generate a new OTP.</div>";

            }
            /* Attempts */
            elseif ($otpData['attempts'] >= 5) {

                $msg = "<div class='error'>Maximum OTP attempts exceeded. Please generate a new OTP.</div>";

            }
            /* Wrong OTP */
            elseif ($entered_otp != $otpData['otp']) {

                $upd = mysqli_prepare($conn, "UPDATE password_reset_otp SET attempts=attempts+1 WHERE id=?");
                mysqli_stmt_bind_param($upd, "i", $otpData['id']);
                mysqli_stmt_execute($upd);

                $remaining = 4 - $otpData['attempts'];
                if ($remaining < 0) {
                    $remaining = 0;
                }

                $msg = "<div class='error'>Invalid OTP.<br>Remaining Attempts : {$remaining}</div>";

            }
            /* Correct OTP */
            else {

                /* ===========================
                   Generate Temporary Password
                =========================== */

                $characters = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$";
                $temp_password = "";

                for ($i = 0; $i < 8; $i++) {
                    $temp_password .= $characters[random_int(0, strlen($characters) - 1)];
                }

                /* ===========================
                   Email the new credentials FIRST.
                   Only update the database if the email
                   actually sends — otherwise the student
                   would be locked out with a password they
                   never received.
                =========================== */

                               try {

$mail = getMailer();

$mail->addAddress($email, $student_name);

$mail->Subject = "Concept Academy - New Login Credentials";
                

                    $mail->isHTML(true);
                    $mail->Subject = "Concept Academy - New Login Credentials";

                    $mail->Body = "
                    <div style='font-family:Arial;padding:25px;'>
                        <h2 style='color:#2563eb;'>Concept Academy</h2>
                        <hr>
                        <p>Dear <b>{$student_name}</b>,</p>
                        <p>Your password has been reset successfully.</p>
                        <table cellpadding='10' cellspacing='0' border='1' style='border-collapse:collapse;width:100%;'>
                            <tr>
                                <td width='40%'><b>User ID</b></td>
                                <td>{$user_id}</td>
                            </tr>
                            <tr>
                                <td><b>Temporary Password</b></td>
                                <td>{$temp_password}</td>
                            </tr>
                        </table>
                        <br>
                        <p style='color:red;'>Please login immediately and change your password.</p>
                        <p>Regards,<br>Concept Academy</p>
                    </div>
                    ";

                    $mail->send();

                    /* ===========================
                       Email Sent Successfully
                       NOW Update Database
                    =========================== */

                    $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);

                    $upd = mysqli_prepare($conn, "
                    UPDATE student
                    SET password=?, must_change_password='1'
                    WHERE id=?
                    ");
                    mysqli_stmt_bind_param($upd, "si", $hashed_password, $student_id);
                    mysqli_stmt_execute($upd);

                    /* Mark OTP verified, then remove it */
                    $mark = mysqli_prepare($conn, "UPDATE password_reset_otp SET verified='Yes' WHERE id=?");
                    mysqli_stmt_bind_param($mark, "i", $otpData['id']);
                    mysqli_stmt_execute($mark);

                    $del = mysqli_prepare($conn, "DELETE FROM password_reset_otp WHERE student_id=?");
                    mysqli_stmt_bind_param($del, "i", $student_id);
                    mysqli_stmt_execute($del);

                    $_SESSION['success'] = "Password Reset Successfully. New credentials emailed to the student.";

                    header("Location: student_list.php");
                    exit();

                } catch (Exception $e) {

                    /* Email Failed — do NOT touch the student's password.
                       Leave the OTP as-is (still unverified) so the student
                       can simply retry the same OTP if it hasn't expired. */

    echo "<h2>PHPMailer Error</h2>";
    echo "<b>ErrorInfo:</b><br>";
    echo $mail->ErrorInfo;

    echo "<br><br><b>Exception:</b><br>";
    echo $e->getMessage();

    exit();
}
                }
            }
        }
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verify OTP</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {

            background: #eef3fb;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px;

        }

        .wrapper {

            width: 100%;

            max-width: 520px;

        }

        .card {

            background: #fff;

            border-radius: 18px;

            box-shadow: 0 15px 35px rgba(0, 0, 0, .12);

            overflow: hidden;

        }

        .card-header {

            background: linear-gradient(135deg, #0d6efd, #2563eb);

            color: #fff;

            padding: 30px;

            text-align: center;

        }

        .card-header i {

            font-size: 55px;

            margin-bottom: 12px;

        }

        .card-header h2 {

            font-size: 30px;

            margin-bottom: 8px;

        }

        .card-header p {

            font-size: 15px;

            opacity: .95;

        }

        .card-body {

            padding: 35px;

        }

        .student-box {

            background: #f8fafc;

            border-left: 5px solid #2563eb;

            padding: 15px;

            border-radius: 10px;

            margin-bottom: 25px;

        }

        .student-box h4 {

            color: #2563eb;

            margin-bottom: 10px;

        }

        .student-box p {

            margin: 6px 0;

            font-size: 15px;

        }

        .student-box strong {

            color: #111827;

        }

        .timer {

            background: #fee2e2;

            color: #b91c1c;

            padding: 12px;

            border-radius: 10px;

            text-align: center;

            font-size: 20px;

            font-weight: bold;

            margin-bottom: 20px;

        }

        .message {

            margin-bottom: 20px;

        }

        .success {

            background: #dcfce7;

            color: #166534;

            padding: 12px;

            border-radius: 8px;

        }

        .error {

            background: #fee2e2;

            color: #991b1b;

            padding: 12px;

            border-radius: 8px;

        }

        .form-group {

            margin-bottom: 20px;

        }

        label {

            display: block;

            margin-bottom: 8px;

            font-weight: bold;

        }

        input[type=text] {

            width: 100%;

            padding: 14px;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            font-size: 18px;

            text-align: center;

            letter-spacing: 6px;

            outline: none;

            transition: .3s;

        }

        input[type=text]:focus {

            border-color: #2563eb;

            box-shadow: 0 0 8px rgba(37, 99, 235, .2);

        }

        .btn {

            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 10px;

            background: #2563eb;

            color: #fff;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;

        }

        .btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);

        }

        .resend-box {

            margin-top: 20px;

            text-align: center;

        }

        .resend-btn {

            display: inline-block;

            padding: 12px 22px;

            background: #f59e0b;

            color: #fff;

            text-decoration: none;

            font-weight: bold;

            border-radius: 8px;

            transition: .3s;

        }

        .resend-btn:hover {

            background: #d97706;

        }

        .back-btn {

            display: inline-block;

            margin-top: 18px;

            text-decoration: none;

            color: #2563eb;

            font-weight: bold;

            transition: .3s;

        }

        .back-btn:hover {

            color: #1d4ed8;

        }

        .note {

            margin-top: 25px;

            padding: 15px;

            background: #eff6ff;

            border-left: 5px solid #2563eb;

            border-radius: 10px;

            font-size: 14px;

            line-height: 24px;

            color: #374151;

        }

        .footer {

            margin-top: 30px;

            text-align: center;

            font-size: 13px;

            color: #6b7280;

        }

        .footer i {

            color: #2563eb;

            margin-right: 5px;

        }

        /* ===========================
   Tablet
=========================== */

        @media(max-width:768px) {

            .card-header {

                padding: 22px;

            }

            .card-header h2 {

                font-size: 24px;

            }

            .card-body {

                padding: 25px;

            }

            .student-box {

                padding: 12px;

            }

            .timer {

                font-size: 18px;

            }

            input[type=text] {

                font-size: 16px;

                letter-spacing: 5px;

            }

            .btn {

                padding: 13px;

                font-size: 16px;

            }

        }

        /* ===========================
   Mobile
=========================== */

        @media(max-width:480px) {

            body {

                padding: 15px;

            }

            .card {

                border-radius: 14px;

            }

            .card-header {

                padding: 18px;

            }

            .card-header i {

                font-size: 42px;

            }

            .card-header h2 {

                font-size: 20px;

            }

            .card-header p {

                font-size: 13px;

            }

            .card-body {

                padding: 18px;

            }

            .student-box p {

                font-size: 14px;

            }

            .timer {

                font-size: 16px;

                padding: 10px;

            }

            input[type=text] {

                padding: 12px;

                font-size: 15px;

                letter-spacing: 4px;

            }

            .btn {

                padding: 12px;

                font-size: 15px;

            }

            .resend-btn {

                width: 100%;

                display: block;

            }

            .back-btn {

                display: block;

                text-align: center;

            }

            .note {

                font-size: 13px;

                line-height: 22px;

            }

        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div class="card">

            <div class="card-header">

                <i class="fa-solid fa-shield-halved"></i>

                <h2>OTP Verification</h2>

                <p>
                    Concept Academy Password Reset
                </p>

            </div>

            <div class="card-body">

                <?php echo $msg; ?>

                <div class="student-box">

                    <h4>

                        <i class="fa-solid fa-user-graduate"></i>

                        Student Details

                    </h4>

                    <p>

                        <strong>Name :</strong>

                        <?php echo htmlspecialchars($student_name); ?>

                    </p>

                    <p>

                        <strong>User ID :</strong>

                        <?php echo htmlspecialchars($user_id); ?>

                    </p>

                    <p>

                        <strong>Email :</strong>

                        <?php echo htmlspecialchars($email); ?>

                    </p>

                </div>

                <div class="timer">

                    <i class="fa-solid fa-clock"></i>

                    <span id="countdown">

                        03:00

                    </span>

                </div>

                <form method="POST" autocomplete="off">

                    <div class="form-group">

                        <label>

                            Enter 6 Digit OTP

                        </label>

                        <input type="text" name="otp" id="otp" maxlength="6" placeholder="******" required>

                    </div>

                    <button type="submit" name="verify_otp" class="btn">

                        <i class="fa-solid fa-check"></i>

                        Verify OTP

                    </button>

                </form>

                <div class="resend-box">

                    <a href="send_reset_otp.php?id=<?php echo $student_id; ?>" class="resend-btn"
                        onclick="return confirm('Send New OTP?');">

                        <i class="fa-solid fa-rotate-right"></i>

                        Resend OTP

                    </a>

                </div>

                <a href="student_list.php" class="back-btn">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back To Student List

                </a>

                <div class="note">

                    <b>Important :</b>

                    <ul style="margin-top:10px;padding-left:18px;">

                        <li>

                            OTP is valid for only

                            <b>3 Minutes</b>.

                        </li>

                        <li>

                            Maximum

                            <b>5 attempts</b>

                            allowed.

                        </li>

                        <li>

                            After successful verification,

                            temporary password will be emailed automatically.

                        </li>

                        <li>

                            Student must change password

                            after first login.

                        </li>

                    </ul>

                </div>

                <div class="footer">

                    <i class="fa-solid fa-graduation-cap"></i>

                    Concept Academy

                    &copy;

                    <?php echo date("Y"); ?>

                </div>

            </div>

        </div>

    </div>
    <script>

        /* ===========================
           OTP Input Validation
        =========================== */

        const otpInput = document.getElementById("otp");

        otpInput.addEventListener("input", function () {

            this.value = this.value.replace(/[^0-9]/g, '');

        });


        /* ===========================
           Countdown Timer (3 Minutes)
        =========================== */

        let totalSeconds = 180;

        const timer = document.getElementById("countdown");

        const verifyBtn =
            document.querySelector("button[name='verify_otp']");

        const resendBtn =
            document.querySelector(".resend-btn");

        resendBtn.style.pointerEvents = "none";
        resendBtn.style.opacity = ".5";

        const countdown = setInterval(function () {

            let minutes = Math.floor(totalSeconds / 60);

            let seconds = totalSeconds % 60;

            if (seconds < 10) {

                seconds = "0" + seconds;

            }

            timer.innerHTML = minutes + ":" + seconds;

            totalSeconds--;

            if (totalSeconds < 0) {

                clearInterval(countdown);

                timer.innerHTML = "Expired";

                timer.style.color = "#dc2626";

                verifyBtn.disabled = true;

                verifyBtn.style.background = "#9ca3af";

                verifyBtn.style.cursor = "not-allowed";

                resendBtn.style.pointerEvents = "auto";

                resendBtn.style.opacity = "1";

                alert("OTP has expired.\nPlease click Resend OTP.");

            }

        }, 1000);


        /* ===========================
           Form Validation
        =========================== */

        document.querySelector("form")
            .addEventListener("submit", function (e) {

                let otp = otpInput.value.trim();

                if (otp.length != 6) {

                    alert("Please enter a valid 6-digit OTP.");

                    e.preventDefault();

                    return;

                }

            });


        /* ===========================
           Auto Focus
        =========================== */

        window.onload = function () {

            otpInput.focus();

        };

    </script>

</body>

</html>