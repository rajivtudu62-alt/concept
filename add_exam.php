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
// Save Exam
// ===============================
if (isset($_POST['save_exam'])) {

    $exam_name  = trim($_POST['exam_name']);
    $class      = trim($_POST['class']);
    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];

    // Default Status
    $status = "Draft";

    // ===============================
    // Validation
    // ===============================
    if (
        empty($exam_name) ||
        empty($class) ||
        empty($start_date) ||
        empty($end_date)
    ) {

        $msg = "<div class='error'>All fields are required.</div>";

    } elseif ($end_date < $start_date) {

        $msg = "<div class='error'>End Date cannot be earlier than Start Date.</div>";

    } else {

        // ===============================
        // Duplicate Check
        // ===============================
        $check = mysqli_prepare($conn, "
            SELECT id
            FROM exams
            WHERE exam_name = ?
            AND class = ?
            AND start_date = ?
        ");

        mysqli_stmt_bind_param(
            $check,
            "sss",
            $exam_name,
            $class,
            $start_date
        );

        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {

            $msg = "<div class='error'>
                        This exam already exists for the selected class.
                    </div>";

        } else {

            // ===============================
            // Insert Exam
            // ===============================
            $insert = mysqli_prepare($conn, "
                INSERT INTO exams
                (
                    exam_name,
                    class,
                    start_date,
                    end_date,
                    status
                )
                VALUES
                (
                    ?, ?, ?, ?, ?
                )
            ");

            mysqli_stmt_bind_param(
                $insert,
                "sssss",
                $exam_name,
                $class,
                $start_date,
                $end_date,
                $status
            );

            if (mysqli_stmt_execute($insert)) {

                $msg = "<div class='success'>
                            Exam created successfully.
                            Now add exam subjects before publishing.
                        </div>";

            } else {

                $msg = "<div class='error'>
                            Failed to create exam.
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
    <title>Add Exam | Concept Academy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="add_exam.css">
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        <i class="fas fa-file-signature"></i>
                        Add New Exam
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

                        <!-- Exam Name -->
                        <div class="mb-3">

                            <label class="form-label">
                                Exam Name
                            </label>

                            <select
                                name="exam_name"
                                class="form-select"
                                required>

                                <option value="">Select Exam</option>

                                <option>Unit Test 1</option>

                                <option>Unit Test 2</option>

                                <option>Mid Term Examination</option>

                                <option>Half Yearly Examination</option>

                                <option>Pre Board Examination</option>

                                <option>Final Examination</option>

                                <option>Annual Examination</option>

                            </select>

                        </div>

                        <!-- Class -->
                        <div class="mb-3">

                            <label class="form-label">
                                Class
                            </label>

                            <select
                                name="class"
                                class="form-select"
                                required>

                                <option value="">Select Class</option>

                                <option>Class 6</option>
                                <option>Class 7</option>
                                <option>Class 8</option>
                                <option>Class 9</option>
                                <option>Class 10</option>
                                <option>Class 11</option>
                                <option>Class 12</option>

                            </select>

                        </div>

                        <!-- Dates -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Start Date
                                </label>

                                <input
                                    type="date"
                                    name="start_date"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    End Date
                                </label>

                                <input
                                    type="date"
                                    name="end_date"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4">

                            <a href="admin_dashboard.php"
                               class="btn btn-secondary">

                                <i class="fas fa-arrow-left"></i>
                                Back

                            </a>

                            <button
                                type="submit"
                                name="save_exam"
                                class="btn btn-primary">

                                <i class="fas fa-save"></i>
                                Save Exam

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<script>

// ===============================
// Get Form
// ===============================

const examForm = document.querySelector("form");

// ===============================
// Form Validation
// ===============================

examForm.addEventListener("submit", function(e){

    const examName = document.querySelector("[name='exam_name']").value.trim();

    const className = document.querySelector("[name='class']").value.trim();

    const startDate = document.querySelector("[name='start_date']").value;

    const endDate = document.querySelector("[name='end_date']").value;

    // Empty Validation

    if(
        examName === "" ||
        className === "" ||
        startDate === "" ||
        endDate === ""
    ){

        alert("Please fill all required fields.");

        e.preventDefault();

        return;
    }

    // Date Validation

    if(endDate < startDate){

        alert("End Date cannot be earlier than Start Date.");

        e.preventDefault();

        return;
    }

});

// ===============================
// Minimum Date = Today
// ===============================

const today = new Date().toISOString().split("T")[0];

document.querySelector("[name='start_date']").setAttribute("min", today);

document.querySelector("[name='end_date']").setAttribute("min", today);

// ===============================
// Auto Update End Date Min
// ===============================

document.querySelector("[name='start_date']").addEventListener("change", function(){

    document.querySelector("[name='end_date']").min = this.value;

});

</script>
</body>
</html>