<?php
session_start();

// ==============================
// Admin Login Check
// ==============================
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

// ==============================
// Check Exam ID
// ==============================
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_exam.php");
    exit();
}

$exam_id = intval($_GET['id']);

// ==============================
// Fetch Exam Details
// ==============================
$examQuery = mysqli_prepare($conn,"
    SELECT *
    FROM exams
    WHERE id=?
");

mysqli_stmt_bind_param($examQuery,"i",$exam_id);
mysqli_stmt_execute($examQuery);

$examResult = mysqli_stmt_get_result($examQuery);

if(mysqli_num_rows($examResult)==0){

    die("Exam not found.");

}

$exam = mysqli_fetch_assoc($examResult);

// ==============================
// Fetch Subjects
// ==============================
$subjectQuery = mysqli_prepare($conn,"
    SELECT *
    FROM exam_subjects
    WHERE exam_id=?
    ORDER BY exam_date ASC
");

mysqli_stmt_bind_param($subjectQuery,"i",$exam_id);
mysqli_stmt_execute($subjectQuery);

$subjects = mysqli_stmt_get_result($subjectQuery);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Exam | Concept Academy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="view_exam.css">

</head>

<body>

<div class="container py-5">

    <!-- Heading -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>

            <i class="fas fa-calendar-alt text-primary"></i>

            View Exam Schedule

        </h2>

        <div>

            <button onclick="window.print()" class="btn btn-success">

                <i class="fas fa-print"></i>

                Print

            </button>

            <a href="manage_exam.php" class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Back

            </a>

        </div>

    </div>

    <!-- Exam Details -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <?= htmlspecialchars($exam['exam_name']); ?>

            </h4>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">

                    <strong>Class</strong>

                    <p><?= htmlspecialchars($exam['class']); ?></p>

                </div>

                <div class="col-md-4">

                    <strong>Status</strong>

                    <p>

                        <?php if($exam['status']=="Published"){ ?>

                            <span class="badge bg-success">

                                Published

                            </span>

                        <?php }else{ ?>

                            <span class="badge bg-warning text-dark">

                                Draft

                            </span>

                        <?php } ?>

                    </p>

                </div>

                <div class="col-md-4">

                    <strong>Total Subjects</strong>

                    

                      <p id="subjectCount"><?= mysqli_num_rows($subjects); ?></p>

                

                </div>

            </div>

        </div>

    </div>
<div class="mb-3">
    <input
        type="text"
        id="searchSubject"
        class="form-control"
        placeholder="Search Subject...">
</div>
    <!-- Subject Table -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                Subject Schedule

            </h5>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>

                        <th>Si.No</th>

                        <th>Subject</th>

                        <th>Date</th>

                        <th>Time</th>

                        <th>Room No.</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($subjects)>0){

                    $i=1;

                    while($row=mysqli_fetch_assoc($subjects)){

                ?>

                    <tr>

    <td><?= $i++; ?></td>

    <td><?= htmlspecialchars($row['subject']); ?></td>

    <td data-date="<?= $row['exam_date']; ?>">
        <?= date("d M Y", strtotime($row['exam_date'])); ?>
    </td>

    <td><?= htmlspecialchars($row['exam_time']); ?></td>

    <td><?= htmlspecialchars($row['room_no']); ?></td>

</tr>
                <?php

                    }

                }else{

                ?>

                    <tr>

                        <td colspan="5" class="text-center text-danger">

                            No subjects added yet.

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>

// ===========================================
// Print Exam Schedule
// ===========================================

function printExam(){

    window.print();

}

// ===========================================
// Search Subjects
// ===========================================

const searchBox = document.getElementById("searchSubject");

if(searchBox){

    searchBox.addEventListener("keyup",function(){

        let value = this.value.toLowerCase();

        let rows = document.querySelectorAll("tbody tr");

        rows.forEach(function(row){

            row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";

        });

    });

}

// ===========================================
// Highlight Today's Exam
// ===========================================

const today = new Date().toISOString().split("T")[0];

document.querySelectorAll("tbody tr").forEach(function(row){

    let dateCell = row.cells[2];

    if(!dateCell) return;

    let examDate = dateCell.getAttribute("data-date");

    if(examDate === today){

        row.classList.add("table-warning");

    }

});

// ===========================================
// Subject Counter
// ===========================================

const subjectCount = document.querySelectorAll("tbody tr").length;

const totalBox = document.getElementById("subjectCount");

if(totalBox){

    totalBox.innerHTML = subjectCount;

}

// ===========================================
// Loading Animation
// ===========================================

window.addEventListener("load",function(){

    document.body.classList.add("loaded");

});

</script>
</body>

</html>