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

$msg = "";


if(isset($_SESSION['success'])){

    echo "<div class='success'>".$_SESSION['success']."</div>";

    unset($_SESSION['success']);

}

if(isset($_SESSION['error'])){

    echo "<div class='error'>".$_SESSION['error']."</div>";

    unset($_SESSION['error']);

}


// ==============================
// Fetch Exams
// ==============================
$query = "
SELECT
    e.id,
    e.exam_name,
    e.class,
    e.status,
    COUNT(es.id) AS total_subjects
FROM exams e
LEFT JOIN exam_subjects es
ON e.id = es.exam_id
GROUP BY
    e.id,
    e.exam_name,
    e.class,
    e.status
ORDER BY e.id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed : " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Exams | Concept Academy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="manage_exam.css">

</head>

<body>

<div class="container py-5">

    <!-- Header -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="fas fa-calendar-alt"></i>
            Manage Exams
        </h2>

        <a href="add_exam.php" class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Add Exam

        </a>

    </div>

    <!-- Message -->

    <?php
    if(isset($msg)){
        echo $msg;
    }
    ?>

    <!-- Search -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <input
                type="text"
                id="searchExam"
                class="form-control"
                placeholder="Search Exam...">

        </div>

    </div>

    <!-- Table -->

    <div class="card shadow">

        <div class="card-body table-responsive">

            <table
                class="table table-bordered table-hover align-middle"
                id="examTable">

                <thead class="table-primary">

                <tr>

                    <th>Si.No</th>

                    <th>Exam</th>

                    <th>Class</th>

                    <th>Total Subjects</th>

                    <th>Status</th>

                    <th width="320">Actions</th>

                </tr>

                </thead>

                <tbody>

                <?php

                $i=1;

                while($row=mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td><?= $i++; ?></td>

                    <td>

                        <?= htmlspecialchars($row['exam_name']); ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($row['class']); ?>

                    </td>

                    <td>

                        <span class="badge bg-info">

                            <?= $row['total_subjects']; ?>

                        </span>

                    </td>

                    <td>

                        <?php
                        if($row['status']=="Published"){
                        ?>

                        <span class="badge bg-success">

                            Published

                        </span>

                        <?php
                        }else{
                        ?>

                        <span class="badge bg-warning text-dark">

                            Draft

                        </span>

                        <?php
                        }
                        ?>

                    </td>

                    <td>

                        <!-- View -->

                        <a
                        href="view_exam.php?id=<?= $row['id']; ?>"
                        class="btn btn-info btn-sm">

                        <i class="fas fa-eye"></i>

                        </a>

                        <!-- Add Subject -->

                        <a
                        href="add_exam_subject.php?exam_id=<?= $row['id']; ?>"
                        class="btn btn-success btn-sm">

                        <i class="fas fa-plus"></i>

                        </a>

                        <!-- Edit -->

                        <a
                        href="edit_exam.php?id=<?= $row['id']; ?>"
                        class="btn btn-warning btn-sm">

                        <i class="fas fa-edit"></i>

                        </a>

                        <!-- Delete -->

                        <a
                        href="delete_exam.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this exam?')">

                        <i class="fas fa-trash"></i>

                        </a>

                        <!-- Publish -->

                        <a
                        href="publish_exam.php?id=<?= $row['id']; ?>"
                        class="btn btn-primary btn-sm">

                        <i class="fas fa-paper-plane"></i>

                        </a>

                    </td>

                </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>

// ==========================================
// Live Search
// ==========================================

document.getElementById("searchExam").addEventListener("keyup", function () {

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll("#examTable tbody tr");

    rows.forEach(function(row){

        row.style.display =
        row.innerText.toLowerCase().includes(value)
        ? ""
        : "none";

    });

});

// ==========================================
// Delete Confirmation
// ==========================================

document.querySelectorAll(".deleteExam").forEach(function(button){

    button.addEventListener("click", function(e){

        if(!confirm("Are you sure you want to delete this exam?")){

            e.preventDefault();

        }

    });

});

// ==========================================
// Publish Confirmation
// ==========================================

document.querySelectorAll(".publishExam").forEach(function(button){

    button.addEventListener("click", function(e){

        if(!confirm("Publish this exam and send email to all students of this class?")){

            e.preventDefault();

        }

    });

});

// ==========================================
// Button Loading Effect
// ==========================================

document.querySelectorAll(".btn").forEach(function(btn){

    btn.addEventListener("click", function(){

        if(
            this.classList.contains("deleteExam") ||
            this.classList.contains("publishExam")
        ){

            this.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i>';

        }

    });

});

</script>
</body>

</html>