<?php
session_start();
include("db.php");

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $test_name = trim($_POST['test_name']);
    $subject   = trim($_POST['subject']);
    $test_date = $_POST['test_date'];
    $batch     = trim($_POST['batch']);

    if ($test_name && $test_date) {
        $stmt = mysqli_prepare($conn, "INSERT INTO tests (test_name, subject, test_date, batch) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $test_name, $subject, $test_date, $batch);

        if (mysqli_stmt_execute($stmt)) {
            $message = "✅ Test added successfully!";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $message = "⚠️ Test name and date are required.";
    }
}

// Fetch all tests to display
$tests = mysqli_query($conn, "SELECT * FROM tests ORDER BY test_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Weekly Tests</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f5ff; padding: 30px; }
        .box { max-width: 700px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { color: #0B1929; }
        input, select { width: 100%; padding: 10px; margin: 6px 0 14px; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #1A56DB; color: #fff; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .msg { padding: 10px; border-radius: 6px; margin-bottom: 15px; background: #FDE68A; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; font-size: 14px; }
        th { background: #0B1929; color: #fff; }
    </style>
</head>
<body>
<div class="box">
    <h2>Add Weekly Test</h2>

    <?php if ($message): ?>
        <div class="msg"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Test Name</label>
        <input type="text" name="test_name" placeholder="e.g. Physics Weekly Test" required>

        <label>Subject</label>
        <input type="text" name="subject" placeholder="e.g. Physics">

        <label>Test Date</label>
        <input type="date" name="test_date" required>

        <label>Batch</label>
        <input type="text" name="batch" placeholder="e.g. Batch A">

        <button type="submit">Add Test</button>
    </form>

    <h2>All Tests</h2>
    <table>
        <tr><th>Test Name</th><th>Subject</th><th>Date</th><th>Batch</th></tr>
        <?php while ($row = mysqli_fetch_assoc($tests)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['test_name']); ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars($row['test_date']); ?></td>
            <td><?php echo htmlspecialchars($row['batch']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>