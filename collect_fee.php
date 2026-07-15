<?php
session_start();
include("db.php");
require "mail_config.php";

if(!isset($_SESSION['teacher_id']))
{
    header("Location: teacherlogin.php");
    exit();
}

if(!isset($_GET['id']))
{
    die("Invalid Student ID");
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM student WHERE id='$id'");

$row = mysqli_fetch_assoc($query);

if(!$row)
{
    die("Student Not Found");
}

$class = $row['class'];

// ---- Fetch this class's Active fee particulars from fee_structure ----
$class_esc = mysqli_real_escape_string($conn, $class);


$class_esc = mysqli_real_escape_string($conn, $class);

$fee_types_query = mysqli_query($conn, "
    SELECT
        id,
        fee_structure_id,
        fee_type,
        amount,
        late_fine,
        due_date,
        session
    FROM fee_publish
    WHERE class = '$class_esc'
      AND status = 'Active'
    ORDER BY session DESC, fee_type ASC
");

$fee_types = [];
while ($ft = mysqli_fetch_assoc($fee_types_query)) {
    $fee_types[] = $ft;
}
$msg = "";

if(isset($_POST['save']))
{
    $user_id = $row['user_id'];
    $student_name = $row['student_name'];

    $fee_structure_id = (int)$_POST['fee_structure_id'];
    $month  = mysqli_real_escape_string($conn, $_POST['month']);
    $year   = date("Y");
    $payment_mode  = mysqli_real_escape_string($conn, $_POST['payment_mode']);
    $remarks       = mysqli_real_escape_string($conn, $_POST['remarks']);
    $payment_date  = mysqli_real_escape_string($conn, $_POST['payment_date']);

    // FIX: this check now actually stops the insert below instead of
    // just setting $msg and letting execution continue past it.
    if(strtotime($payment_date) > time())
    {
        $msg = "<div class='error'>⚠ Future payment date is not allowed.</div>";
    }
    else
    {
        // Look up the chosen fee_structure row again server-side (never trust
        // the amount/fee_type the browser sends back — re-fetch from DB).
        $ft_check = mysqli_query($conn,
        "SELECT * FROM fee_structure
        WHERE id='$fee_structure_id' AND class='$class_esc' AND status='Active'");

        $ft_row = mysqli_fetch_assoc($ft_check);

        if(!$ft_row)
        {
            $msg = "<div class='error'>⚠ Invalid fee type selected. Please refresh and try again.</div>";
        }
        else
        {
            $fee_type = $ft_row['fee_type'];
            $amount = (float)$ft_row['amount'];
            $receipt_no = "REC-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -6));

            // Automatic Dates
            $start_date = date("Y-m-01");
            $due_date   = date("Y-m-10");

            // Status & Payment Type
            if(strtotime($payment_date) <= strtotime($due_date))
            {
                $status = "Paid";
                $payment_type = "Normal";
            }
            else
            {
                $status = "Late";
                $payment_type = "Late";
            }

            // Duplicate Check — same student, same month/year, same fee type
            $check = mysqli_query($conn,
            "SELECT * FROM payment
            WHERE user_id='$user_id'
            AND month='$month'
            AND year='$year'
            AND fee_structure_id='$fee_structure_id'");

            if(mysqli_num_rows($check) > 0)
            {
                $msg = "<div class='error'>⚠ $fee_type Already Added For $month $year</div>";
            }
            else
            {
                $insert = mysqli_query($conn,"
INSERT INTO payment
(
    receipt_no,
    student_id,
    user_id,
    fee_structure_id,
    fee_type,
    student_name,
    class,
    month,
    start_date,
    due_date,
    year,
    amount,
    status,
    payment_type,
    payment_mode,
    remarks,
    payment_date
)
VALUES
(
    '$receipt_no',
    '$id',
    '$user_id',
    '$fee_structure_id',
    '$fee_type',
    '$student_name',
    '$class_esc',
    '$month',
    '$start_date',
    '$due_date',
    '$year',
    '$amount',
    '$status',
    '$payment_type',
    '$payment_mode',
    '$remarks',
    '$payment_date'
)");

                if(!$insert)
                {
                    die("Payment Insert Error: " . mysqli_error($conn));
                }

                // FIX: this was missing entirely — without it, the email-status
                // update below and the receipt link had no valid row to point to.
                $payment_id = mysqli_insert_id($conn);

                /* ===========================
                   Send Fee Receipt Email
                =========================== */
                try{

                    $mail = getMailer();

                    $mail->addAddress($row['email'], $row['student_name']);

                    $mail->Subject = "Concept Academy Fee Payment Receipt";

                    $mail->Body = "

                    <h2 style='color:#1565C0'>Concept Academy</h2>

                    <p>Dear <b>" . htmlspecialchars($row['student_name']) . "</b>,</p>

                    <p>Your fee has been received successfully.</p>

                    <table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>
                    <tr><td><b>Receipt No</b></td><td>{$receipt_no}</td></tr>
                    <tr><td><b>User ID</b></td><td>" . htmlspecialchars($row['user_id']) . "</td></tr>
                    <tr><td><b>Fee Type</b></td><td>" . htmlspecialchars($fee_type) . "</td></tr>
                    <tr><td><b>Month</b></td><td>" . htmlspecialchars($month) . "</td></tr>
                    <tr><td><b>Session</b></td><td>" . htmlspecialchars($ft_row['session']) . "</td></tr>
                    <tr><td><b>Amount Paid</b></td><td>₹ " . number_format($amount, 2) . "</td></tr>
                    <tr><td><b>Payment Mode</b></td><td>" . htmlspecialchars($payment_mode) . "</td></tr>
                    <tr><td><b>Payment Date</b></td><td>{$payment_date}</td></tr>
                    <tr><td><b>Status</b></td><td>{$status}</td></tr>
                    </table>

                    <br>
                    <p>Thank you for paying your fee.</p>
                    <p>Keep this email for future reference.</p>
                    <br>
                    <b>Concept Academy</b>
                    ";

                    $mail->send();

                    mysqli_query($conn,"
                    UPDATE payment
                    SET email_status='Sent'
                    WHERE id='$payment_id'
                    ");

                }
                catch(Exception $e){

                    mysqli_query($conn,"
                    UPDATE payment
                    SET email_status='Failed'
                    WHERE id='$payment_id'
                    ");

                    error_log($mail->ErrorInfo);
                }

                // FIX: removed the earlier "echo ...; exit;" that was stopping
                // execution right after insert — email sending and this success
                // message (with Print Receipt / Fee History links) never ran.
                $msg = "
                <div class='success'>
                ✅ Fee Added Successfully
                </div>

                <div class='action-buttons'>
                <a href='fee_receipt.php?id={$payment_id}&from=teacher' class='btn-print'>🖨 Print Receipt</a>
                <a href='fee_history.php?user_id=" . urlencode($user_id) . "' class='btn-history'>📋 Fee History</a>
                <a href='collect_fee.php' class='btn-back'>⬅ Back To Fees Management</a>
                </div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Collect Fee</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#eef2f7;
}

.header{
background:linear-gradient(135deg,#0d47a1,#1565c0);
color:white;
padding:25px;
text-align:center;
}

.container{
max-width:700px;
margin:30px auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}

h2{
color:#0d47a1;
margin-bottom:20px;
text-align:center;
}

.info{
background:#f8f9fa;
padding:15px;
border-radius:12px;
margin-bottom:20px;
line-height:30px;
}

label{
font-weight:bold;
display:block;
margin-top:12px;
margin-bottom:5px;
}

input,select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:10px;
}

input[readonly]{
background:#f1f3f5;
color:#495057;
}

.btn{
width:100%;
padding:14px;
margin-top:20px;
background:#198754;
color:white;
border:none;
border-radius:10px;
font-size:16px;
cursor:pointer;
}

.btn:hover{
background:#157347;
}

.success{
background:#d1e7dd;
color:#0f5132;
padding:12px;
border-radius:10px;
margin-bottom:15px;
}

.error{
background:#f8d7da;
color:#842029;
padding:12px;
border-radius:10px;
margin-bottom:15px;
}

.back{
display:inline-block;
margin-top:15px;
text-decoration:none;
color:#0d6efd;
font-weight:bold;
}
.header{
background:linear-gradient(135deg,#0d47a1,#1565c0);
padding:20px;
color:white;
}

.logo-box{
display:flex;
align-items:center;
justify-content:center;
gap:15px;
}

.logo{
width:70px;
height:70px;
border-radius:50%;
background:white;
padding:5px;
object-fit:cover;
}

.action-buttons{
display:flex;
gap:10px;
flex-wrap:wrap;
margin-bottom:15px;
}

.action-buttons a{
flex:1;
min-width:150px;
text-align:center;
padding:10px;
border-radius:10px;
text-decoration:none;
font-weight:bold;
color:#fff;
}

.btn-print{ background:#0d6efd; }
.btn-history{ background:#6f42c1; }
.btn-back{ background:#6c757d; }

</style>

</head>

<body>

<div class="header">
<div class="logo-box">
<img src="Image/IMG/CONCEPTLOGO.jpeg" class="logo">

<div>
<h1>CONCEPT ACADEMY</h1>
<p>Student Fee Management System</p>
</div>

</div>
</div>

<div class="container">

<h2>💰 Add Student Fee</h2>

<?php echo $msg; ?>

<div class="info">

<b>Student Name :</b>
<?php echo htmlspecialchars($row['student_name']); ?>

<br><br>

<b>User ID :</b>
<?php echo htmlspecialchars($row['user_id']); ?>

<br><br>

<b>Class :</b>
<?php echo htmlspecialchars($row['class']); ?>

</div>

<?php if(count($fee_types) === 0){ ?>

<div class="error">
⚠ No Active fee particulars found for Class <?php echo htmlspecialchars($class); ?>.
Please add one from "Add Fee Structure" first.
</div>

<?php } else { ?>

<form method="POST" id="feeForm">

<label>Fee Type</label>

<select name="fee_structure_id" id="feeTypeSelect" required>
    <option value="" selected disabled>Select Fee Type</option>
    <?php foreach($fee_types as $ft){ ?>
        <option
           value="<?php echo $ft['fee_structure_id']; ?>"
            data-amount="<?php echo $ft['amount']; ?>">
            <?php echo htmlspecialchars($ft['fee_type']); ?>
            (Session <?php echo htmlspecialchars($ft['session']); ?>)
            — ₹<?php echo number_format((float)$ft['amount'], 2); ?>
        </option>
    <?php } ?>
</select>

<label>Month</label>

<input
type="text"
name="month"
value="<?php echo date('F'); ?>"
readonly>

<label>Amount (₹)</label>

<input
type="number"
name="amount"
id="amountInput"
placeholder="Select a fee type above"
readonly
required>

<label>Payment Mode</label>

<select name="payment_mode" required>
<option value="Cash">Cash</option>
<option value="UPI">UPI</option>
<option value="Bank">Bank Transfer</option>
<option value="Card">Card</option>
</select>

<label>Remarks (Optional)</label>

<textarea
name="remarks"
rows="3"
maxlength="200"
placeholder="Enter remarks if any..."></textarea>

<label>Payment Date</label>

<input
type="date"
name="payment_date"
value="<?php echo date('Y-m-d'); ?>"
max="<?php echo date('Y-m-d'); ?>"
required>

<button
type="submit"
name="save"
class="btn">

💰 Add Fee

</button>

</form>

<?php } ?>

<a href="fees_management.php" class="back">
← Back to Fees Management
</a>

</div>

<script>
// Auto-fill the (readonly) Amount field from the selected fee_structure row.
// The server still re-checks the real amount from the DB on save, so this
// is purely for a smooth UI — it is not trusted as the source of truth.
document.getElementById('feeTypeSelect')?.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const amount = selected.getAttribute('data-amount') || '';
    document.getElementById('amountInput').value = amount;
});
</script>

</body>
</html>