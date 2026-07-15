<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

include("db.php");

/* ==========================================
   Flash Messages (from redirect after submit)
========================================== */

$msg = "";

if (isset($_SESSION['success_msg'])) {
    $msg = "<div class='success'>" . $_SESSION['success_msg'] . "</div>";
    unset($_SESSION['success_msg']);
}

if (isset($_SESSION['error_msg'])) {
    $msg = "<div class='error'>" . $_SESSION['error_msg'] . "</div>";
    unset($_SESSION['error_msg']);
}

/* ==========================================
   Fetch Active Fee Structures
========================================== */

$feeQuery = mysqli_query($conn, "
    SELECT *
    FROM fee_structure
    WHERE status='Active'
    ORDER BY class ASC, fee_type ASC
");

/* ==========================================
   Publish Fee
========================================== */

if (isset($_POST['publish'])) {

    $fee_structure_id = (int)$_POST['fee_structure_id'];
    $session          = trim($_POST['session']);
    $start_date       = $_POST['start_date'];
    $due_date         = $_POST['due_date'];
    $late_fine        = (float)$_POST['late_fine'];
    $status           = $_POST['status'];

    /* ===========================
       Validation
    =========================== */

    if ($fee_structure_id <= 0) {

        $_SESSION['error_msg'] = "Please select Fee Structure.";
        header("Location: publish_fee.php");
        exit();

    } else {

        /* ===========================
           Get Fee Structure
        =========================== */

        $stmt = $conn->prepare("
            SELECT class, fee_type, amount
            FROM fee_structure
            WHERE id=?
            LIMIT 1
        ");

        $stmt->bind_param("i", $fee_structure_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 0) {

            $_SESSION['error_msg'] = "Fee Structure not found.";
            header("Location: publish_fee.php");
            exit();

        } else {

            $fee = $result->fetch_assoc();

            $class    = $fee['class'];
            $fee_type = $fee['fee_type'];
            $amount   = $fee['amount'];

            $stmt->close();

            /* ===========================
               Duplicate Check
            =========================== */

            $check = $conn->prepare("
                SELECT id
                FROM fee_publish
                WHERE
                    fee_structure_id=?
                    AND session=?
                    AND status='Active'
                LIMIT 1
            ");

            $check->bind_param(
                "is",
                $fee_structure_id,
                $session
            );

            $check->execute();

            $dup = $check->get_result();

            if ($dup->num_rows > 0) {

                $_SESSION['error_msg'] = "This fee is already published for this session.";
                header("Location: publish_fee.php");
                exit();

            } else {

                $check->close();

                /* ===========================
                   INSERT
                =========================== */

                $insert = $conn->prepare("
                    INSERT INTO fee_publish
                    (
                        fee_structure_id,
                        class,
                        session,
                        start_date,
                        due_date,
                        late_fine,
                        status,
                        fee_type,
                        amount
                    )
                    VALUES
                    (?,?,?,?,?,?,?,?,?)
                ");

                $insert->bind_param(
                    "issssdssd",
                    $fee_structure_id,
                    $class,
                    $session,
                    $start_date,
                    $due_date,
                    $late_fine,
                    $status,
                    $fee_type,
                    $amount
                );

                /* ===========================
                   Execute Insert
                =========================== */

                if ($insert->execute()) {

                    $_SESSION['success_msg'] = "✅ Fee Published Successfully";
                    header("Location: publish_fee.php");
                    exit();

                } else {

                    $_SESSION['error_msg'] = "Insert Error: " . $insert->error;
                    header("Location: publish_fee.php");
                    exit();

                }

                $insert->close();

            }

        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Publish Fee | Concept Academy</title>

    <!-- Font Awesome -->

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
    href="publish_fee.css">

</head>

<body>

<div class="container">

    <div class="publish-card">

        <div class="card-header">

            <h2>

                <i class="fas fa-file-invoice-dollar"></i>

                Publish Fee

            </h2>

        </div>

        <div class="card-body">

            <?php echo $msg; ?>

            <form method="POST" id="publishForm">

                <!-- =========================
                     Fee Structure
                ========================== -->

                <div class="form-group">

                    <label>

                        Fee Structure

                    </label>

                    <select
                    name="fee_structure_id"
                    id="fee_structure"
                    required>

                        <option value="">

                            Select Fee Structure

                        </option>

                        <?php

                        mysqli_data_seek($feeQuery,0);

                        while($row=mysqli_fetch_assoc($feeQuery))
                        {

                        ?>

                        <option

                            value="<?php echo $row['id']; ?>"

                            data-class="<?php echo $row['class']; ?>"

                            data-feetype="<?php echo $row['fee_type']; ?>"

                            data-amount="<?php echo $row['amount']; ?>"

                        >

                            Class <?php echo $row['class']; ?>

                            -

                            <?php echo $row['fee_type']; ?>

                            -

                            ₹<?php echo number_format($row['amount'],2); ?>

                        </option>

                        <?php

                        }

                        ?>

                    </select>

                </div>


                <!-- =========================
                     Class
                ========================== -->

                <div class="form-group">

                    <label>

                        Class

                    </label>

                    <input
                    type="text"
                    id="class"
                    readonly>

                </div>



                <!-- =========================
                     Fee Type
                ========================== -->

                <div class="form-group">

                    <label>

                        Fee Type

                    </label>

                    <input
                    type="text"
                    id="fee_type"
                    readonly>

                </div>



                <!-- =========================
                     Amount
                ========================== -->

                <div class="form-group">

                    <label>

                        Amount

                    </label>

                    <input
                    type="text"
                    id="amount"
                    readonly>

                </div>



                <!-- =========================
                     Session
                ========================== -->

                <div class="form-group">

                    <label>

                        Session

                    </label>

                    <select
                    name="session"
                    required>

                        <option value="2025-26">

                            2025-26

                        </option>

                        <option value="2026-27">

                            2026-27

                        </option>

                        <option value="2027-28">

                            2027-28

                        </option>

                    </select>

                </div>
                                <!-- =========================
                     Start Date
                ========================== -->

                <div class="form-group">

                    <label>

                        Start Date

                    </label>

                    <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    required>

                </div>


                <!-- =========================
                     Due Date
                ========================== -->

                <div class="form-group">

                    <label>

                        Due Date

                    </label>

                    <input
                    type="date"
                    name="due_date"
                    id="due_date"
                    required>

                </div>


                <!-- =========================
                     Late Fine
                ========================== -->

                <div class="form-group">

                    <label>

                        Late Fine (₹)

                    </label>

                    <input
                    type="number"
                    name="late_fine"
                    id="late_fine"
                    value="0"
                    min="0"
                    step="0.01"
                    required>

                </div>


                <!-- =========================
                     Status
                ========================== -->

                <div class="form-group">

                    <label>

                        Status

                    </label>

                    <select
                    name="status"
                    required>

                        <option value="Active">

                            Active

                        </option>

                        <option value="Closed">

                            Closed

                        </option>

                    </select>

                </div>


                <!-- =========================
                     Submit Button
                ========================== -->

                <div class="form-group">

                    <button
                    type="submit"
                    name="publish"
                    class="publish-btn">

                        <i class="fas fa-paper-plane"></i>

                        Publish Fee

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JavaScript -->
<script src="publish_fee.js"></script>

</body>
</html>