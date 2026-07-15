<?php
/**
 * save_fee.php
 * -----------------------------------------------------------------
 * Receives the JSON payload posted by add_fee.php's fetch() call:
 *   { class: "10", session: "2025-26", rows: [ {fee_type, amount,
 *     fine, start_date, due_date, status}, ... ] }
 *
 * Validates everything server-side, then inserts/updates each row
 * in fee_structure using the project's existing db.php ($conn,
 * mysqli), and returns { success, message } as JSON.
 * -----------------------------------------------------------------
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

// Uses the mysqli connection ($conn) already set up for the project.
require_once __DIR__ . '/db.php';

// ---- Same whitelists as add_fee.php, kept in sync on the server side ----
$ALLOWED_CLASSES   = ['6', '7', '8', '9', '10', '11', '12'];
$ALLOWED_SESSIONS  = ['2025-26', '2026-27', '2027-28'];
$ALLOWED_FEE_TYPES = [
    'Admission Fee', 'Tuition Fee', 'Computer Fee', 'Library Fee',
    'Exam Fee', 'Sports Fee', 'Hostel Fee', 'Transport Fee',
];
$ALLOWED_STATUS = ['Active', 'Inactive'];

function respond(bool $success, string $message, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

// ---- Only POST allowed ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

// ---- Parse JSON body ----
$raw     = file_get_contents('php://input');
$payload = json_decode($raw, true);

if (!is_array($payload)) {
    respond(false, 'Invalid or malformed JSON payload.', 400);
}

$class   = trim((string)($payload['class']   ?? ''));
$session = trim((string)($payload['session'] ?? ''));
$rows    = $payload['rows'] ?? [];

// ---- Validate batch-level fields ----
if (!in_array($class, $ALLOWED_CLASSES, true)) {
    respond(false, 'Invalid class selected.', 422);
}
if (!in_array($session, $ALLOWED_SESSIONS, true)) {
    respond(false, 'Invalid session selected.', 422);
}
if (!is_array($rows) || count($rows) === 0) {
    respond(false, 'At least one fee row is required.', 422);
}

// ---- Validate each row ----

$clean = [];
$seenFeeTypes = [];
foreach ($rows as $i => $row) {
    $feeType   = trim((string)($row['fee_type']   ?? ''));
    $amount    = $row['amount']    ?? null;
    $fine      = $row['fine']      ?? 0;
    $startDate = trim((string)($row['start_date'] ?? ''));
    $dueDate   = trim((string)($row['due_date']   ?? ''));
    $status    = trim((string)($row['status']     ?? 'Active'));

    $rowNum = $i + 1;

    if (!in_array($feeType, $ALLOWED_FEE_TYPES, true)) {
        respond(false, "Row {$rowNum}: invalid fee type.", 422);
    }
   if (!is_numeric($amount) || $amount < 0 || $amount > 100000) {
        respond(false, "Row {$rowNum}: amount must be a valid non-negative number.", 422);
    }
    if (!is_numeric($fine) || $fine < 0 || $fine > 10000){
        respond(false, "Row {$rowNum}: fine must be a valid non-negative number.", 422);
    }
    if (!DateTime::createFromFormat('Y-m-d', $startDate)) {
        respond(false, "Row {$rowNum}: start date is invalid.", 422);
    }
    if (!DateTime::createFromFormat('Y-m-d', $dueDate)) {
        respond(false, "Row {$rowNum}: due date is invalid.", 422);
    }
    if ($dueDate < $startDate) {
        respond(false, "Row {$rowNum}: due date cannot be before start date.", 422);
    }
   if (!in_array($status, $ALLOWED_STATUS, true)) {
    respond(false, "Row {$rowNum}: invalid status.", 422);
}

if (in_array($feeType, $seenFeeTypes, true)) {
    respond(false, "Row {$rowNum}: Duplicate Fee Type.");
}

$seenFeeTypes[] = $feeType;

$clean[] = [
    'fee_type'   => $feeType,
    'amount'     => (float)$amount,
    'fine'       => (float)$fine,
    'start_date' => $startDate,
    'due_date'   => $dueDate,
    'status'     => $status,
];
}

// ---- Insert / update inside a single transaction (mysqli) ----
mysqli_report(MYSQLI_REPORT_OFF); // we handle errors manually below
if (!mysqli_begin_transaction($conn)) {
    respond(false, "Unable to start database transaction.", 500);
}
mysqli_begin_transaction($conn);

// ON DUPLICATE KEY UPDATE relies on the UNIQUE KEY(class, session, fee_type)
// defined in schema.sql — re-saving the same fee type just updates it
// instead of creating a duplicate row.
$sql = "INSERT INTO fee_structure
            (class, session, fee_type, amount, fine, start_date, due_date, status)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            amount = VALUES(amount),
            fine = VALUES(fine),
            start_date = VALUES(start_date),
            due_date = VALUES(due_date),
            status = VALUES(status)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    respond(false, 'Database error: could not prepare statement.', 500);
}

$hadError = false;

foreach ($clean as $row) {
    mysqli_stmt_bind_param(
        $stmt,
        'sssddsss',
        $class,
        $session,
        $row['fee_type'],
        $row['amount'],
        $row['fine'],
        $row['start_date'],
        $row['due_date'],
        $row['status']
    );

    if (!mysqli_stmt_execute($stmt)) {
        $hadError = true;
        break;
    }
}

mysqli_stmt_close($stmt);

if ($hadError) {

    mysqli_rollback($conn);

    error_log("Fee Structure Save Error : " . mysqli_error($conn));

    respond(false, 'Database error: could not save fee structure.', 500);
}

mysqli_commit($conn);

$count = count($clean);
respond(true, "{$count} fee row(s) saved successfully for Class {$class}, Session {$session}.");