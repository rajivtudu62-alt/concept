<?php
session_start();

// =========================================
// Admin Login Check
// =========================================
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

$msg = "";

// =========================================
// Check ID
// =========================================
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_exam.php");
    exit();
}

$id = intval($_GET['id']);

// =========================================
// Fetch Exam Details
// =========================================
$stmt = mysqli_prepare($conn, "
    SELECT *
    FROM exams
    WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Exam not found.");
}

$exam = mysqli_fetch_assoc($result);

// =========================================
// Update Exam
// =========================================

if (isset($_POST['update_exam'])) {

    $exam_name = trim($_POST['exam_name']);
    $class     = trim($_POST['class']);

    // ==============================
    // Validation
    // ==============================
    if (empty($exam_name) || empty($class)) {

        $msg = "<div class='error'>
                    All fields are required.
                </div>";

    } else {

        // ==============================
        // Duplicate Check
        // ==============================
        $check = mysqli_prepare($conn,"
            SELECT id
            FROM exams
            WHERE exam_name = ?
            AND class = ?
            AND id != ?
        ");

        mysqli_stmt_bind_param(
            $check,
            "ssi",
            $exam_name,
            $class,
            $id
        );

        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check)>0){

            $msg = "<div class='error'>
                        This exam already exists.
                    </div>";

        }else{

            // ==============================
            // Update Query
            // ==============================
            $update = mysqli_prepare($conn,"
                UPDATE exams
                SET
                    exam_name = ?,
                    class = ?
                WHERE id = ?
            ");

            mysqli_stmt_bind_param(
                $update,
                "ssi",
                $exam_name,
                $class,
                $id
            );

            if(mysqli_stmt_execute($update)){

                $msg = "<div class='success'>
                            Exam updated successfully.
                        </div>";

                // Refresh Data
                $stmt = mysqli_prepare($conn,"
                    SELECT *
                    FROM exams
                    WHERE id = ?
                ");

                mysqli_stmt_bind_param($stmt,"i",$id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);

                $exam = mysqli_fetch_assoc($result);

            }else{

    die("Update Error: " . mysqli_stmt_error($update));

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

    <title>Edit Exam | Concept Academy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/edit_exam.css">

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">

                        <i class="fas fa-edit"></i>

                        Edit Exam

                    </h3>

                </div>

                <div class="card-body">

                    <!-- Message -->

                    <?php
                    if(isset($msg)){
                        echo $msg;
                    }
                    ?>

                    <form method="POST" action="edit_exam.php?id=<?= $id; ?>">

                        <!-- Exam Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Exam Name

                            </label>

                            <select
                                name="exam_name"
                                class="form-select"
                                required>

                                <?php

                                $examNames = [
                                    "Unit Test 1",
                                    "Unit Test 2",
                                    "Mid Term Examination",
                                    "Half Yearly Examination",
                                    "Pre Board Examination",
                                    "Final Examination",
                                    "Annual Examination"
                                ];

                                foreach($examNames as $name){

                                ?>

                                <option
                                    value="<?= $name; ?>"
                                    <?= ($exam['exam_name']==$name) ? 'selected' : ''; ?>>

                                    <?= $name; ?>

                                </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- Class -->

                        <div class="mb-4">

                            <label class="form-label">

                                Class

                            </label>

                            <select
                                name="class"
                                class="form-select"
                                required>

                                <?php

                                for($i=6;$i<=12;$i++){

                                ?>

                                <option
                                    value="Class <?= $i; ?>"
                                    <?= ($exam['class']=="Class $i") ? 'selected' : ''; ?>>

                                    Class <?= $i; ?>

                                </option>

                                <?php } ?>

                            </select>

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
                            name="update_exam"
                            class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                Update Exam

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

// =====================================
// Get Form
// =====================================

const form = document.querySelector("form");

// =====================================
// Form Validation
// =====================================

form.addEventListener("submit", function(e){

    const examName = document.querySelector("[name='exam_name']").value.trim();

    const className = document.querySelector("[name='class']").value.trim();

    if(examName === ""){

        alert("Please select exam name.");

        e.preventDefault();

        return;

    }

    if(className === ""){

        alert("Please select class.");

        e.preventDefault();

        return;

    }

    // Final Confirmation

    if(!confirm("Are you sure you want to update this exam?")){

        e.preventDefault();

        return;

    }

});

// =====================================
// Disable Button After Submit
// =====================================

const form = document.querySelector("form");

form.addEventListener("submit", function(e) {

    const examName = document.querySelector("[name='exam_name']").value;
    const className = document.querySelector("[name='class']").value;

    if (examName === "" || className === "") {
        e.preventDefault();
        alert("Please fill all fields.");
        return;
    }

    if (!confirm("Are you sure you want to update this exam?")) {
        e.preventDefault();
        return;
    }

    // Disable button only after confirmation
    const btn = document.querySelector("[name='update_exam']");
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';

});
</script>

</body>

</html>