<?php
session_start();

if (!isset($_SESSION['teacher_id']) && !isset($_SESSION['admin'])) {
    header("Location: adminlogin.php"); // ya common login page
    exit();
}

include("db.php");

// ── PHPMailer (composer se install karein: composer require phpmailer/phpmailer) ──
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$success = false;
$new_user_id = '';
$new_password = '';
$new_name = '';
$email_status = ''; // email bheja gaya ya nahi, isko success card me dikhayenge

if (isset($_POST['submit'])) {

    $student_name   = trim($_POST['student_name']);
    $father_name    = trim($_POST['father_name']);
    $class          = trim($_POST['class']);
    $mobile         = trim($_POST['mobile']);

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        die("Mobile number must contain exactly 10 digits.");
    }

    $email          = trim($_POST['email']);
    $address        = trim($_POST['address']);
    $admission_date = trim($_POST['admission_date']);
    $password       = $_POST['password'];

    $user_id = "STU" . rand(1000, 9999);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ── Photo Upload ──
    $photo = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

        $upload_dir = "uploads/students/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Sirf allowed image extensions accept karo (security)
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {
            $photo = time() . "_" . rand(100, 999) . "." . $ext;
            move_uploaded_file(
                $_FILES['photo']['tmp_name'],
                $upload_dir . $photo
            );
        }
    }

    // ── Prepared Statement (SQL Injection se bachne ke liye) ──
    $stmt = mysqli_prepare($conn, "
        INSERT INTO student
        (student_name, father_name, class, mobile, email, address, admission_date, user_id, password, photo)
        VALUES (?,?,?,?,?,?,?,?,?,?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssss",
        $student_name,
        $father_name,
        $class,
        $mobile,
        $email,
        $address,
        $admission_date,
        $user_id,
        $hashed_password,
        $photo
    );

    if (mysqli_stmt_execute($stmt)) {

        $success = true;
        $new_user_id = $user_id;
        $new_password = $password;
        $new_name = $student_name;

        // ── SEND EMAIL TO STUDENT ──
        if (!empty($email)) {
            $mail = new PHPMailer(true);
            try {
               $mail->isSMTP();
$mail->Host       = $_ENV['MAIL_HOST'];
$mail->SMTPAuth   = true;
$mail->Username   = $_ENV['MAIL_USERNAME'];
$mail->Password   = $_ENV['MAIL_PASSWORD'];
$mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
$mail->Port       = (int) $_ENV['MAIL_PORT'];

$mail->setFrom($_ENV['MAIL_USERNAME'], $_ENV['MAIL_FROM_NAME']);
$mail->addAddress($email, $student_name);



                // Yahan apna student login page ka actual URL daalo
                $login_url = "https://yourdomain.com/studentlogin.php";

                $mail->isHTML(true);
                $mail->Subject = 'Welcome to Concept Academy - Your Login Details';
                $mail->Body    = "
                <div style='margin:0;padding:0;background:#eef2fb;font-family:Poppins,Arial,sans-serif;'>
                  <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='background:#eef2fb;padding:30px 0;'>
                    <tr>
                      <td align='center'>
                        <table role='presentation' width='500' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,0.08);'>

                          <!-- Header -->
                          <tr>
                            <td style='background:linear-gradient(135deg,#1a237e,#1565c0);padding:28px 30px;text-align:center;'>
                              <div style='font-size:20px;font-weight:700;color:#ffffff;'>Concept Academy</div>
                              <div style='font-size:11px;color:#90caf9;letter-spacing:1px;text-transform:uppercase;margin-top:4px;'>Excellence in Education</div>
                            </td>
                          </tr>

                          <!-- Body -->
                          <tr>
                            <td style='padding:32px 30px;'>
                              <h2 style='margin:0 0 8px;color:#1a237e;font-size:19px;'>Welcome, {$student_name}! 🎓</h2>
                              <p style='margin:0 0 20px;color:#455a64;font-size:14px;line-height:1.6;'>
                                Your student account has been created successfully. Use the credentials below to log in to your student portal.
                              </p>

                              <!-- Credential Boxes -->
                              <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='margin-bottom:20px;'>
                                <tr>
                                  <td style='background:#f5f7ff;border:1.5px solid #dce3f5;border-radius:10px;padding:14px 18px;'>
                                    <div style='font-size:11px;font-weight:700;color:#1565c0;text-transform:uppercase;letter-spacing:0.5px;'>User ID</div>
                                    <div style='font-size:18px;font-weight:700;color:#212121;letter-spacing:0.5px;margin-top:2px;'>{$user_id}</div>
                                  </td>
                                </tr>
                                <tr><td style='height:12px;'></td></tr>
                                <tr>
                                  <td style='background:#f5f7ff;border:1.5px solid #dce3f5;border-radius:10px;padding:14px 18px;'>
                                    <div style='font-size:11px;font-weight:700;color:#1565c0;text-transform:uppercase;letter-spacing:0.5px;'>Password</div>
                                    <div style='font-size:18px;font-weight:700;color:#212121;letter-spacing:0.5px;margin-top:2px;'>" . htmlspecialchars($password) . "</div>
                                  </td>
                                </tr>
                              </table>

                              <!-- CTA Button -->
                              <table role='presentation' width='100%' cellpadding='0' cellspacing='0'>
                                <tr>
                                  <td align='center'>
                                    <a href='{$login_url}' style='display:inline-block;background:linear-gradient(135deg,#1a237e,#1565c0);color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:13px 32px;border-radius:10px;'>
                                      Login to Student Portal
                                    </a>
                                  </td>
                                </tr>
                              </table>

                              <!-- Warning -->
                              <div style='margin-top:24px;background:#fff3e0;border:1px solid #ffcc80;border-radius:10px;padding:12px 16px;font-size:12.5px;color:#e65100;'>
                                ⚠️ For security, please change your password immediately after your first login.
                              </div>
                            </td>
                          </tr>

                          <!-- Footer -->
                          <tr>
                            <td style='background:#f5f7ff;padding:16px 30px;text-align:center;'>
                              <div style='font-size:11px;color:#78909c;'>This is an automated email from Concept Academy. Please do not reply.</div>
                            </td>
                          </tr>

                        </table>
                      </td>
                    </tr>
                  </table>
                </div>
                ";
                $mail->AltBody = "Welcome to Concept Academy, {$student_name}!\n\nYour student account has been created.\n\nUser ID: {$user_id}\nPassword: {$password}\n\nLogin here: {$login_url}\n\nPlease change your password after your first login.";

                $mail->send();
                $email_status = "sent";
            } catch (Exception $e) {
                // Student add ho chuka hai, sirf email fail hua — error log karo, form ko fail mat karo
                error_log("Email send failed: " . $mail->ErrorInfo);
                $email_status = "failed";
            }
        } else {
            $email_status = "no_email";
        }

    } else {
        die("Error adding student: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Student — Bright Future Academy</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #eef2fb;
      min-height: 100vh;
      padding: 30px 16px 50px;
    }

    /* ── HEADER ── */
    .academy-header {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      margin-bottom: 32px;
    }

    .logo-circle {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: linear-gradient(135deg, #1a237e, #1565c0);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(21, 101, 192, 0.4);
      flex-shrink: 0;
    }

    .logo-circle svg {
      width: 36px;
      height: 36px;
      fill: #fff;
    }

    .academy-info h1 {
      font-size: 22px;
      font-weight: 700;
      color: #1a237e;
      line-height: 1.2;
    }

    .academy-info p {
      font-size: 12px;
      color: #5c6bc0;
      font-weight: 500;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    /* ── CARD ── */
    .card {
      max-width: 680px;
      margin: 0 auto;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
      overflow: hidden;
    }

    .card-header {
      background: linear-gradient(135deg, #1a237e, #1565c0);
      padding: 22px 30px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .card-header svg {
      width: 24px;
      height: 24px;
      fill: #90caf9;
      flex-shrink: 0;
    }

    .card-header h2 {
      color: #fff;
      font-size: 18px;
      font-weight: 600;
    }

    .card-header p {
      color: #90caf9;
      font-size: 12px;
      margin-top: 2px;
    }

    .card-body {
      padding: 30px;
    }

    /* ── SUCCESS CARD ── */
    .success-card {
      background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
      border: 1.5px solid #a5d6a7;
      border-radius: 16px;
      padding: 28px 24px;
      margin-bottom: 28px;
      text-align: center;
      animation: popIn .35s cubic-bezier(.34, 1.56, .64, 1) both;
    }

    @keyframes popIn {
      from {
        opacity: 0;
        transform: scale(.88);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .success-card .tick {
      width: 56px;
      height: 56px;
      background: linear-gradient(135deg, #43a047, #66bb6a);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 14px;
      box-shadow: 0 4px 16px rgba(67, 160, 71, 0.35);
    }

    .success-card .tick svg {
      width: 28px;
      height: 28px;
      fill: #fff;
    }

    .success-card h3 {
      font-size: 17px;
      font-weight: 700;
      color: #2e7d32;
      margin-bottom: 4px;
    }

    .success-card .student-name-badge {
      display: inline-block;
      background: #c8e6c9;
      color: #1b5e20;
      font-weight: 600;
      font-size: 14px;
      border-radius: 30px;
      padding: 4px 18px;
      margin: 8px 0 16px;
    }

    .creds {
      display: flex;
      gap: 12px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 4px;
    }

    .cred-box {
      background: #fff;
      border: 1.5px solid #a5d6a7;
      border-radius: 12px;
      padding: 12px 22px;
      min-width: 150px;
    }

    .cred-box .cred-label {
      font-size: 11px;
      color: #66bb6a;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-bottom: 4px;
    }

    .cred-box .cred-value {
      font-size: 18px;
      font-weight: 700;
      color: #1b5e20;
      letter-spacing: 1px;
    }

    .success-card .note {
      font-size: 11px;
      color: #558b2f;
      margin-top: 14px;
    }

    .email-status {
      font-size: 12px;
      font-weight: 600;
      margin-top: 10px;
      padding: 6px 14px;
      border-radius: 20px;
      display: inline-block;
    }

    .email-status.sent {
      background: #e3f2fd;
      color: #1565c0;
    }

    .email-status.failed {
      background: #ffebee;
      color: #c62828;
    }

    .email-status.no_email {
      background: #fff3e0;
      color: #ef6c00;
    }

    /* ── FORM ── */
    .section-label {
      font-size: 11px;
      font-weight: 700;
      color: #1565c0;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin: 24px 0 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .section-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e3eaf8;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .form-grid.full {
      grid-template-columns: 1fr;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    label {
      font-size: 12px;
      font-weight: 600;
      color: #455a64;
      letter-spacing: 0.2px;
    }

    label span.req {
      color: #e53935;
      margin-left: 2px;
    }

    input,
    select,
    textarea {
      padding: 11px 14px;
      border: 1.5px solid #dce3f5;
      border-radius: 10px;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
      color: #212121;
      background: #fafbff;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
      width: 100%;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: #1565c0;
      box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.12);
      background: #fff;
    }

    textarea {
      resize: none;
      height: 90px;
    }

    select {
      cursor: pointer;
    }

    /* file input */
    .file-wrapper {
      border: 1.5px dashed #b0bec5;
      border-radius: 10px;
      padding: 14px;
      background: #f9faff;
      cursor: pointer;
      text-align: center;
      color: #78909c;
      font-size: 13px;
      transition: border-color .2s;
    }

    .file-wrapper:hover {
      border-color: #1565c0;
      color: #1565c0;
    }

    .file-wrapper input[type="file"] {
      display: none;
    }

    .file-wrapper svg {
      width: 22px;
      height: 22px;
      fill: currentColor;
      margin-bottom: 5px;
    }

    /* ── SUBMIT ── */
    .btn-submit {
      width: 100%;
      margin-top: 24px;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #1a237e, #1565c0);
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      font-family: 'Poppins', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      letter-spacing: 0.3px;
      transition: transform .15s, box-shadow .15s;
      box-shadow: 0 4px 16px rgba(21, 101, 192, 0.3);
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(21, 101, 192, 0.4);
    }

    .btn-submit svg {
      width: 18px;
      height: 18px;
      fill: #fff;
    }

    @media (max-width: 540px) {
      .form-grid {
        grid-template-columns: 1fr;
      }

      .creds {
        flex-direction: column;
        align-items: center;
      }
    }

    .academy-header {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 30px;
    }

    .academy-logo {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    }

    .academy-info h1 {
      margin: 0;
      font-size: 38px;
      color: #0d47a1;
      font-weight: 700;
    }

    .academy-info p {
      margin-top: 8px;
      font-size: 18px;
      color: #4b5cc4;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    /* ===========================
   BACK TO DASHBOARD BUTTON
=========================== */

    .back-dashboard {
      margin-top: 25px;
      display: flex;
      justify-content: center;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 22px;
      text-decoration: none;
      background: #f5f7ff;
      color: #1565c0;
      border: 2px solid #1565c0;
      border-radius: 12px;
      font-weight: 600;
      font-size: 15px;
      transition: .3s;
    }

    .back-btn svg {
      width: 18px;
      height: 18px;
      fill: currentColor;
    }

    .back-btn:hover {
      background: #1565c0;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(21, 101, 192, .25);
    }

    /* ===========================
   RESPONSIVE
=========================== */

    @media (max-width:768px) {

      body {
        padding: 15px;
      }

      .academy-header {
        flex-direction: column;
        text-align: center;
        gap: 12px;
        margin-bottom: 20px;
      }

      .academy-logo {
        width: 75px;
        height: 75px;
      }

      .academy-info h1 {
        font-size: 28px;
      }

      .academy-info p {
        font-size: 14px;
        letter-spacing: 1px;
      }

      .card {
        border-radius: 15px;
      }

      .card-header {
        padding: 18px;
      }

      .card-body {
        padding: 18px;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      .creds {
        flex-direction: column;
        align-items: center;
      }

      .cred-box {
        width: 100%;
        max-width: 280px;
      }

      .btn-submit,
      .back-btn {
        width: 100%;
        justify-content: center;
      }
    }

    @media (max-width:480px) {

      .academy-info h1 {
        font-size: 24px;
      }

      .academy-info p {
        font-size: 12px;
      }

      .card-header h2 {
        font-size: 17px;
      }

      .card-header p {
        font-size: 11px;
      }

      input,
      select,
      textarea {
        font-size: 14px;
        padding: 10px 12px;
      }

      .btn-submit {
        font-size: 14px;
        padding: 13px;
      }

      .back-btn {
        font-size: 14px;
        padding: 12px;
      }

      .success-card {
        padding: 20px 15px;
      }

      .cred-box .cred-value {
        font-size: 16px;
      }
    }
  </style>
</head>

<body>

  <div class="academy-header">

    <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo" class="academy-logo">

    <div class="academy-info">
      <h1>Concept Academy</h1>
      <p>Excellence in Education</p>
    </div>

  </div>

  <!-- ── MAIN CARD ── -->
  <div class="card">
    <div class="card-header">
      <svg viewBox="0 0 24 24">
        <path
          d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
      </svg>
      <div>
        <h2>Add New Student</h2>
        <p>Fill in the details below to register a student</p>
      </div>
    </div>

    <div class="card-body">

      <?php if($success): ?>
      <!-- ── SUCCESS CARD ── -->
      <div class="success-card">
        <div class="tick">
          <svg viewBox="0 0 24 24">
            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
          </svg>
        </div>
        <h3>Student Added Successfully!</h3>
        <div class="student-name-badge">👤
          <?php echo htmlspecialchars($new_name); ?>
        </div>
        <div class="creds">
          <div class="cred-box">
            <div class="cred-label">User ID</div>
            <div class="cred-value">
              <?php echo htmlspecialchars($new_user_id); ?>
            </div>
          </div>
          <div class="cred-box">
            <div class="cred-label">Password</div>
            <div class="cred-value">
              <?php echo htmlspecialchars($new_password); ?>
            </div>
          </div>
        </div>

        <?php if ($email_status === "sent"): ?>
        <div class="email-status sent">📧 Credentials emailed to the student successfully</div>
        <?php elseif ($email_status === "failed"): ?>
        <div class="email-status failed">⚠️ Could not send email — please share credentials manually</div>
        <?php elseif ($email_status === "no_email"): ?>
        <div class="email-status no_email">ℹ️ No email address provided — credentials not sent</div>
        <?php endif; ?>

        <p class="note">⚠️ Please share the credentials with the student and ask them to change the password after first
          login.</p>
      </div>
      <?php endif; ?>

      <!-- ── FORM ── -->
      <form method="POST" enctype="multipart/form-data">

        <div class="section-label">Personal Information</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Student Name <span class="req">*</span></label>
            <input type="text" name="student_name" placeholder="Enter full name" required />
          </div>
          <div class="form-group">
            <label>Father's Name <span class="req">*</span></label>
            <input type="text" name="father_name" placeholder="Enter father's name" required />
          </div>
        </div>

        <div class="section-label">Contact Details</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Mobile Number <span class="req">*</span></label>
            <input type="tel" name="mobile" placeholder="10-digit number" maxlength="10" pattern="[0-9]{10}"
              inputmode="numeric" required />
          </div>
          <div class="form-group">
            <label>Email Address <span class="req">*</span></label>
            <input type="email" name="email" placeholder="student@email.com" required />
          </div>
        </div>
        <div class="form-group" style="margin-top:14px;">
          <label>Address</label>
          <textarea name="address" placeholder="Enter full address..."></textarea>
        </div>

        <div class="section-label">Academic Information</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Class <span class="req">*</span></label>
            <select name="class" required>
              <option value="">Select Class</option>
              <?php foreach([6,7,8,9,10,11,12] as $c): ?>
              <option value="<?php echo $c; ?>">Class
                <?php echo $c; ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Admission Date <span class="req">*</span></label>
            <input type="date" name="admission_date" required />
          </div>
        </div>

        <div class="section-label">Account & Photo</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Password <span class="req">*</span></label>
            <input type="password" name="password" placeholder="Set a strong password" required />
          </div>
          <div class="form-group">
            <label>Student Photo</label>
            <label class="file-wrapper" id="file-label">
              <input type="file" name="photo" accept="image/*" onchange="updateLabel(this)" />
              <svg viewBox="0 0 24 24">
                <path
                  d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z" />
              </svg>
              <span id="file-name">Click to upload photo</span>
            </label>
          </div>
        </div>

        <button type="submit" name="submit" class="btn-submit">
          <svg viewBox="0 0 24 24">
            <path
              d="M19 11H7.83l4.88-4.88c.39-.39.39-1.03 0-1.42-.39-.39-1.02-.39-1.41 0l-6.59 6.59c-.39.39-.39 1.02 0 1.41l6.59 6.59c.39.39 1.02.39 1.41 0 .39-.39.39-1.02 0-1.41L7.83 13H19c.55 0 1-.45 1-1s-.45-1-1-1z" />
          </svg>
          Add Student
        </button>

      </form>
      <div class="back-dashboard">
        <?php
if (isset($_SESSION['admin'])) {
    $dashboard = "admin_dashboard.php";
} else {
    $dashboard = "teacher_dashboard.php";
}
?>

        <a href="<?php echo $dashboard; ?>" class="back-btn">
          <svg viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
          </svg>
          Back to Dashboard
        </a>
      </div>

      <script>
        function updateLabel(input) {
          const label = document.getElementById('file-name');
          label.textContent = input.files[0] ? input.files[0].name : 'Click to upload photo';
        }
      </script>
</body>

</html>