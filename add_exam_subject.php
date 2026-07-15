<?php
session_start();

// ===============================
// Admin Login Check
// ===============================
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

$msg = "";

// ===============================
// Fetch Draft Exams
// ===============================
$examQuery = mysqli_query($conn, "
    SELECT id, exam_name, class
    FROM exams
    WHERE status='Draft'
    ORDER BY id DESC
");

// ===============================
// Save Subject
// ===============================
if (isset($_POST['save_subject'])) {

    $exam_id    = intval($_POST['exam_id']);
    $subject    = trim($_POST['subject']);
    $exam_date  = $_POST['exam_date'];
    $exam_time  = trim($_POST['exam_time']);
    $room_no    = trim($_POST['room_no']);

    // ===============================
    // Validation
    // ===============================
    if (
        empty($exam_id) ||
        empty($subject) ||
        empty($exam_date) ||
        empty($exam_time)
    ) {

        $msg = "<div class='error'>All fields are required.</div>";

    } else {

        // ===============================
        // Duplicate Check
        // Same Subject + Same Exam
        // ===============================
        $check = mysqli_prepare($conn,"
            SELECT id
            FROM exam_subjects
            WHERE exam_id=?
            AND subject=?
        ");

        mysqli_stmt_bind_param(
            $check,
            "is",
            $exam_id,
            $subject
        );

        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check)>0){

            $msg = "<div class='error'>
                        Subject already exists for this exam.
                    </div>";

        }else{

            // ===============================
            // Insert Subject
            // ===============================
            $insert = mysqli_prepare($conn,"
                INSERT INTO exam_subjects
                (
                    exam_id,
                    subject,
                    exam_date,
                    exam_time,
                    room_no
                )
                VALUES
                (
                    ?,?,?,?,?
                )
            ");

            mysqli_stmt_bind_param(
                $insert,
                "issss",
                $exam_id,
                $subject,
                $exam_date,
                $exam_time,
                $room_no
            );

            if(mysqli_stmt_execute($insert)){

                $msg = "<div class='success'>
                            Subject added successfully.
                        </div>";

            }else{

                $msg = "<div class='error'>
                            Failed to save subject.
                        </div>";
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

    <title>Add Exam Subject | Concept Academy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/add_exam_subject.css">

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg border-0">

                <div class="card-header bg-primary text-white">

                    <h3>
                        <i class="fas fa-book-open"></i>
                        Add Exam Subject
                    </h3>

                </div>

                <div class="card-body">

                    <!-- Success / Error Message -->
                    <?php
                    if(isset($msg)){
                        echo $msg;
                    }
                    ?>

                    <form method="POST">

                        <!-- Select Exam -->
                        <div class="mb-3">

                            <label class="form-label">
                                Select Exam
                            </label>

                            <select
                                name="exam_id"
                                class="form-select"
                                required>

                                <option value="">
                                    Select Exam
                                </option>

                                <?php
                                while($exam=mysqli_fetch_assoc($examQuery)){
                                ?>

                                <option value="<?= $exam['id']; ?>">

                                    <?= $exam['exam_name']; ?>

                                    -

                                    <?= $exam['class']; ?>

                                </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- Subject -->

                        <div class="mb-3">

                            <label class="form-label">

                                Subject

                            </label>

                            <select name="subject" class="form-select" required>
    <option value="">Select Subject</option>
    <option>Mathematics</option>
    <option>Science</option>
    <option>Physics</option>
    <option>Chemistry</option>
    <option>Biology</option>
    <option>English</option>
    <option>Hindi</option>
    <option>Sanskrit</option>
    <option>Computer</option>
    <option>Social Science</option>
</select>

                        </div>

                        <!-- Date & Time -->

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Exam Date

                                </label>

                                <input
                                    type="date"
                                    name="exam_date"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Exam Time

                                </label>

                                <input
                                    type="time"
                                    name="exam_time"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <!-- Room -->

                        <div class="mb-4">

                            <label class="form-label">

                                Room Number

                            </label>

                            <input
                                type="text"
                                name="room_no"
                                class="form-control"
                                placeholder="Example: Room-101">

                        </div>

                        <!-- Buttons -->

                        <div class="d-flex justify-content-between">

                            <a
                                href="manage_exam.php"
                                class="btn btn-secondary">

                                <i class="fas fa-arrow-left"></i>

                                Back

                            </a>

                            <button
                                type="submit"
                                name="save_subject"
                                class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                Save Subject

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<script>

// ==========================================
// Get Form
// ==========================================
const form = document.querySelector("form");

// ==========================================
// Today's Date
// ==========================================
const today = new Date().toISOString().split("T")[0];

document.querySelector("[name='exam_date']").min = today;

// ==========================================
// Form Validation
// ==========================================
form.addEventListener("submit", function(e){

    let exam = document.querySelector("[name='exam_id']").value;

    let subject = document.querySelector("[name='subject']").value.trim();

    let examDate = document.querySelector("[name='exam_date']").value;

    let examTime = document.querySelector("[name='exam_time']").value;

    let room = document.querySelector("[name='room_no']").value.trim();

    if(exam==""){
        alert("Please select an exam.");
        e.preventDefault();
        return;
    }

    if(subject==""){
        alert("Please enter subject name.");
        e.preventDefault();
        return;
    }

    if(examDate==""){
        alert("Please select exam date.");
        e.preventDefault();
        return;
    }

    if(examTime==""){
        alert("Please select exam time.");
        e.preventDefault();
        return;
    }

});

// ==========================================
// Subject Formatting
// ==========================================
document.querySelector("[name='subject']").addEventListener("input", function(){

    this.value = this.value.replace(/\b\w/g,function(letter){
        return letter.toUpperCase();
    });

});

// ==========================================
// Room Number Formatting
// ==========================================
document.querySelector("[name='room_no']").addEventListener("input", function(){

    this.value = this.value.toUpperCase();

});

</script>
</body>

</html>