<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

$success  = "";
$error    = "";
$user_id  = "";
$password = "";
echo $_SERVER['REQUEST_METHOD'];
echo "<br>";
var_dump(isset($_POST['submit']));

echo "<pre>";
print_r($_POST);
echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    // ==========================
    // Get Form Data
    // ==========================

    echo $instructor_name = mysqli_real_escape_string($conn, trim($_POST['instructor_name'] ?? ''));
    echo $mobile           = mysqli_real_escape_string($conn, trim($_POST['mobile'] ?? ''));
    $email            = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $subject          = mysqli_real_escape_string($conn, trim($_POST['subject'] ?? ''));
    $qualification    = mysqli_real_escape_string($conn, trim($_POST['qualification'] ?? ''));
    $experience       = mysqli_real_escape_string($conn, trim($_POST['experience'] ?? ''));
    $description      = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $status           = (isset($_POST['status']) && $_POST['status'] == '1') ? 1 : 0;

    // ==========================
    // Validation
    // ==========================

    if (
        $instructor_name === '' ||
        $mobile === '' ||
        $email === '' ||
        $subject === '' ||
        $qualification === '' ||
        $experience === '' ||
        $description === ''
    ) {
        $error = "Please fill all required fields.";
    }

    // ==========================
    // Check Duplicate Email
    // ==========================

    if ($error === "") {

        $checkEmail = mysqli_query($conn, "SELECT id FROM instructors WHERE email = '$email'");

        if ($checkEmail && mysqli_num_rows($checkEmail) > 0) {
            $error = "Email already exists.";
        }
    }

    // ==========================
    // Upload Photo
    // ==========================

    $photo = "";

    if ($error === "" && isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

        $folder = "uploads/instructors/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = array("jpg", "jpeg", "png", "webp");

        if (!in_array($ext, $allowed)) {

            $error = "Only JPG, JPEG, PNG and WEBP files are allowed.";

        } else {

            $photo = time() . rand(100, 999) . "." . $ext;

            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $folder . $photo)) {
                $error = "Photo upload failed.";
            }
        }
    }

    // ==========================
    // Generate Unique User ID
    // ==========================

    if ($error === "") {

        do {
            $user_id = "INS" . rand(1000, 9999);
            $check   = mysqli_query($conn, "SELECT id FROM instructors WHERE user_id = '$user_id'");
        } while ($check && mysqli_num_rows($check) > 0);
    }

    // ==========================
    // Generate Password
    // ==========================

    if ($error === "") {

        $password = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ123456789"), 0, 8);
        $hash     = password_hash($password, PASSWORD_DEFAULT);
    }

    // ==========================
    // Insert Instructor (prepared statement)
    // ==========================

    if ($error === "") {

        $sql = "INSERT INTO instructors
                (instructor_name, mobile, email, subject, qualification, experience,
                 description, photo, status, user_id, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt === false) {

            $error = "Database Error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "sssssssssss",
                $instructor_name,
                $mobile,
                $email,
                $subject,
                $qualification,
                $experience,
                $description,
                $photo,
                $status,
                $user_id,
                $hash
            );

            if (mysqli_stmt_execute($stmt)) {
                $success = "Instructor Added Successfully.";
            } else {
                $error = "Database Error: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Instructor | Concept Academy</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.container{
    width:100%;
    max-width:1000px;
    margin:auto;
}

.card{
    background:rgba(255,255,255,.97);
    backdrop-filter:blur(18px);
    border-radius:24px;
    padding:45px;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
    animation:fadeUp .6s ease;
}

.header{
    text-align:center;
    margin-bottom:35px;
}

.logo{
    width:110px;
    height:110px;
    margin:auto;
    margin-bottom:18px;
}

.logo img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #2563eb;
    box-shadow:0 12px 35px rgba(37,99,235,.35);
}

.header h2{
    font-size:34px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:8px;
}

.header p{
    font-size:15px;
    color:#64748b;
}

.alert{
    display:flex;
    align-items:center;
    gap:12px;
    padding:18px 20px;
    border-radius:14px;
    margin-bottom:25px;
    font-size:15px;
    font-weight:600;
}

.alert i{ font-size:22px; }

.alert.success{
    background:#ecfdf5;
    color:#15803d;
    border-left:5px solid #22c55e;
}

.alert.error{
    background:#fef2f2;
    color:#b91c1c;
    border-left:5px solid #ef4444;
}

.credential-card{
    background:#f8fafc;
    border-radius:18px;
    padding:22px;
    margin-bottom:30px;
    border:1px solid #e2e8f0;
}

.credential-card h3{
    margin-bottom:18px;
    color:#0f172a;
}

.credential-box{ margin-bottom:18px; }
.credential-box:last-child{ margin-bottom:0; }

.credential-box label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.copy-area{ display:flex; gap:10px; }

.copy-area input{
    flex:1;
    height:52px;
    border:none;
    background:#fff;
    border-radius:12px;
    padding:0 16px;
    font-weight:600;
    color:#2563eb;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.copy-area button{
    width:55px;
    border:none;
    border-radius:12px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
    transition:.3s;
}

.copy-area button:hover{
    background:#1d4ed8;
    transform:scale(1.05);
}

@keyframes fadeUp{
    from{ opacity:0; transform:translateY(25px); }
    to{ opacity:1; transform:translateY(0); }
}

form{ width:100%; }

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:22px;
}

.input-group{ width:100%; }

.input-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
    color:#334155;
}

.input-box{ position:relative; }

.input-box i{
    position:absolute;
    left:18px;
    top:50%;
    transform:translateY(-50%);
    color:#2563eb;
    font-size:18px;
    transition:.3s;
}

.input-box input{
    width:100%;
    height:56px;
    border:2px solid #e2e8f0;
    border-radius:14px;
    padding-left:55px;
    padding-right:16px;
    font-size:15px;
    background:#fff;
    transition:.35s;
}

.input-box input:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 5px rgba(37,99,235,.12);
}

.input-box input:focus+i{ color:#1d4ed8; }

textarea{
    width:100%;
    min-height:130px;
    border:2px solid #e2e8f0;
    border-radius:14px;
    padding:15px;
    font-size:15px;
    resize:vertical;
    transition:.35s;
    background:#fff;
}

textarea:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 5px rgba(37,99,235,.12);
}

select{
    width:100%;
    height:56px;
    border:2px solid #e2e8f0;
    border-radius:14px;
    padding:0 15px;
    font-size:15px;
    background:#fff;
    cursor:pointer;
    transition:.35s;
}

select:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 5px rgba(37,99,235,.12);
}

input[type=file]{
    width:100%;
    border:2px dashed #94a3b8;
    border-radius:14px;
    padding:14px;
    background:#fff;
    cursor:pointer;
    transition:.35s;
}

input[type=file]:hover{
    border-color:#2563eb;
    background:#f8fbff;
}

::placeholder{ color:#94a3b8; }

label span{
    color:#ef4444;
    margin-left:3px;
}

.button-group{
    display:flex;
    gap:15px;
    margin-top:30px;
}

.btn{
    flex:1;
    height:58px;
    border:none;
    border-radius:14px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    font-size:16px;
    font-weight:600;
    text-decoration:none;
    cursor:pointer;
    transition:.35s;
}

.btn.primary{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    box-shadow:0 10px 25px rgba(37,99,235,.30);
}

.btn.primary:hover{
    transform:translateY(-3px);
    box-shadow:0 18px 35px rgba(37,99,235,.40);
}

.btn.secondary{
    background:#f1f5f9;
    color:#334155;
    border:2px solid #e2e8f0;
}

.btn.secondary:hover{
    background:#e2e8f0;
    transform:translateY(-3px);
}

.input-box input:hover,
textarea:hover,
select:hover{ border-color:#3b82f6; }

.card:hover{ transform:translateY(-3px); transition:.35s; }

::-webkit-scrollbar{ width:10px; }
::-webkit-scrollbar-thumb{ background:#2563eb; border-radius:10px; }
::-webkit-scrollbar-track{ background:#f1f5f9; }

@media(max-width:768px){
    .container{ padding:10px; }
    .card{ padding:25px; }
    .header h2{ font-size:28px; }
    .logo{ width:85px; height:85px; }
    .row{ grid-template-columns:1fr; }
    .button-group{ flex-direction:column; }
    .btn{ width:100%; }
    .copy-area{ flex-direction:column; }
    .copy-area button{ width:100%; height:50px; }
}

@media(max-width:480px){
    body{ padding:15px; }
    .card{ padding:18px; }
    .header h2{ font-size:24px; }
    .header p{ font-size:14px; }
    .input-box input{ height:52px; }
    textarea{ min-height:110px; }
}

*{ scroll-behavior:smooth; }

input, textarea, select, button, a{ transition:.30s ease; }

</style>

<body>

<div class="container">

    <div class="card">

        <div class="header">
            <div class="logo">
                <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">
            </div>

            <h2><i class="fas fa-chalkboard-teacher"></i> Add Instructor</h2>
            <p>Create a New Instructor Account for Concept Academy</p>
        </div>

        <?php if ($error !== "") { ?>
        <div class="alert error">
            <i class="fas fa-circle-xmark"></i>
            <div><strong>Error!</strong><br><?php echo htmlspecialchars($error); ?></div>
        </div>
        <?php } ?>

        <?php if ($success !== "") { ?>
        <div class="alert success">
            <i class="fas fa-circle-check"></i>
            <div><strong>Success!</strong><br><?php echo htmlspecialchars($success); ?></div>
        </div>

        <div class="credential-card">
            <h3><i class="fas fa-key"></i> Instructor Login Details</h3>

            <div class="credential-box">
                <label><i class="fas fa-user"></i> User ID</label>
                <div class="copy-area">
                    <input type="text" id="userid" value="<?php echo htmlspecialchars($user_id); ?>" readonly>
                    <button type="button" onclick="copyUserID()"><i class="fas fa-copy"></i></button>
                </div>
            </div>

            <div class="credential-box">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="copy-area">
                    <input type="text" id="password" value="<?php echo htmlspecialchars($password); ?>" readonly>
                    <button type="button" onclick="copyPassword()"><i class="fas fa-copy"></i></button>
                </div>
            </div>
        </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row">
                <div class="input-group">
                    <label>Instructor Name <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-user"></i>
                        <input type="text" name="instructor_name" placeholder="Enter Instructor Name" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Mobile Number <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="mobile" maxlength="10" placeholder="Enter Mobile Number" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="input-group">
                    <label>Email Address <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Enter Email Address" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Subject <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-book-open"></i>
                        <input type="text" name="subject" placeholder="Enter Subject" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="input-group">
                    <label>Qualification <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-graduation-cap"></i>
                        <input type="text" name="qualification" placeholder="Enter Qualification" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Experience <span>*</span></label>
                    <div class="input-box">
                        <i class="fas fa-briefcase"></i>
                        <input type="text" name="experience" placeholder="Example: 5 Years" required>
                    </div>
                </div>
            </div>

            <div class="input-group">
                <label>Instructor Description <span>*</span></label>
                <textarea name="description" rows="5" placeholder="Write Instructor Description..." required></textarea>
            </div>

            <div class="row">
                <div class="input-group">
                    <label>Instructor Photo</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="input-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="button-group">
                <button type="submit" name="submit" class="btn primary">
                    <i class="fas fa-user-plus"></i> Add Instructor
                </button>

                <a href="admin_dashboard.php" class="btn secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

        </form>

    </div>

</div>

<script>

<?php if ($error !== "") { ?>
    alert("<?php echo addslashes($error); ?>");
<?php } ?>

<?php if ($success !== "") { ?>
    alert("<?php echo addslashes($success); ?>");
<?php } ?>

function copyUserID(){
    let copyText = document.getElementById("userid");
    navigator.clipboard.writeText(copyText.value);
    alert("User ID Copied Successfully");
}

function copyPassword(){
    let copyText = document.getElementById("password");
    navigator.clipboard.writeText(copyText.value);
    alert("Password Copied Successfully");
}

const form = document.querySelector("form");

if (form) {
    form.addEventListener("submit", function(){
        let btn = document.querySelector(".btn.primary");
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Instructor...';
        // btn.disabled = true;
    });
}

</script>

</body>
</html>