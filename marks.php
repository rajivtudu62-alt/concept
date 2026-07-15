<?php
session_start();
include("db.php");

// ── AUTH CHECK ──
// Agar teacher login nahi hai toh redirect karo
if(!isset($_SESSION['teacher_user_id'])) {
    header("Location: teacherlogin.php");
    exit();
}

$teacher_id = $_SESSION['teacher_user_id'];
$msg = "";
$msg_type = "";

// ── DELETE ──
if(isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM marks WHERE id='$del_id' AND teacher_user_id='$teacher_id'");
    if($del) { $msg = "✅ Record deleted successfully."; $msg_type = "success"; }
    else      { $msg = "❌ Delete failed."; $msg_type = "error"; }
}

// ── FETCH FOR EDIT ──
$edit_data = null;
if(isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM marks WHERE id='$edit_id' AND teacher_user_id='$teacher_id'");
    $edit_data = mysqli_fetch_assoc($res);
}

// ── UPDATE ──
if(isset($_POST['update_marks'])) {
    $id             = intval($_POST['id']);
    $user_id        = mysqli_real_escape_string($conn, $_POST['user_id']);
    $class          = intval($_POST['class']);
    $exam_type      = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $subject        = mysqli_real_escape_string($conn, $_POST['subject']);
    $max_marks      = intval($_POST['max_marks']);
    $obtained_marks = intval($_POST['obtained_marks']);

    if($obtained_marks > $max_marks) {
        $msg = "❌ Obtained marks cannot exceed max marks ($max_marks).";
        $msg_type = "error";
    } else {
        $sql = "UPDATE marks SET
                    user_id='$user_id',
                    class='$class',
                    exam_type='$exam_type',
                    subject='$subject',
                    max_marks='$max_marks',
                    obtained_marks='$obtained_marks'
                WHERE id='$id' AND teacher_user_id='$teacher_id'";
        if(mysqli_query($conn, $sql)) {
            $msg = "✅ Marks updated successfully.";
            $msg_type = "success";
            $edit_data = null;
        } else {
            $msg = "❌ Update failed: " . mysqli_error($conn);
            $msg_type = "error";
        }
    }
}

// ── INSERT ──
if(isset($_POST['add_marks'])) {
    $user_id        = mysqli_real_escape_string($conn, $_POST['user_id']);
    $class          = intval($_POST['class']);
    $exam_type      = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $subject        = mysqli_real_escape_string($conn, $_POST['subject']);
    $max_marks      = intval($_POST['max_marks']);
    $obtained_marks = intval($_POST['obtained_marks']);

    if($obtained_marks > $max_marks) {
        $msg = "❌ Obtained marks cannot exceed max marks.";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO marks(user_id, teacher_user_id, class, exam_type, subject, max_marks, obtained_marks)
                VALUES('$user_id','$teacher_id','$class','$exam_type','$subject','$max_marks','$obtained_marks')";
        if(mysqli_query($conn, $sql)) {
            $msg = "✅ Marks added successfully!";
            $msg_type = "success";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
    }
}

// ── FILTERS ──
$filter_class   = isset($_GET['f_class']) ? intval($_GET['f_class']) : 0;
$filter_exam    = isset($_GET['f_exam']) ? mysqli_real_escape_string($conn, $_GET['f_exam']) : '';
$filter_subject = isset($_GET['f_subject']) ? mysqli_real_escape_string($conn, $_GET['f_subject']) : '';
$search_student = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where = "WHERE m.teacher_user_id='$teacher_id'";

if($filter_class){
    $where .= " AND m.class='$filter_class'";
}

if($filter_exam){
    $where .= " AND m.exam_type='$filter_exam'";
}

if($filter_subject){
    $where .= " AND m.subject='$filter_subject'";
}

if($search_student){
    $where .= " AND (
        m.user_id LIKE '%$search_student%'
        OR s.student_name LIKE '%$search_student%'
    )";
}

// ── FETCH RECORDS WITH STUDENT NAME ──
$records = mysqli_query($conn, "
SELECT
    m.*,
    s.student_name
FROM marks m
LEFT JOIN student s
    ON m.user_id = s.user_id
$where
ORDER BY m.entry_date DESC
");
// ── STATS ──
$total_q   = mysqli_query($conn, "SELECT COUNT(*) as c FROM marks WHERE teacher_user_id='$teacher_id'");
$total_row = mysqli_fetch_assoc($total_q);
$total_entries = $total_row['c'];

$avg_q   = mysqli_query($conn, "SELECT AVG(obtained_marks/max_marks*100) as avg FROM marks WHERE teacher_user_id='$teacher_id'");
$avg_row = mysqli_fetch_assoc($avg_q);
$avg_pct = $avg_row['avg'] ? round($avg_row['avg'], 1) : 0;

$pass_q   = mysqli_query($conn, "SELECT COUNT(*) as c FROM marks WHERE teacher_user_id='$teacher_id' AND (obtained_marks/max_marks*100) >= 35");
$pass_row = mysqli_fetch_assoc($pass_q);
$pass_count = $pass_row['c'];

// ── STUDENTS LIST (for datalist autocomplete) ──
$students_q = mysqli_query($conn, "SELECT DISTINCT user_id FROM marks WHERE teacher_user_id='$teacher_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks Management — Teacher Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #0D1B3E;
            --blue:   #1A3A8F;
            --gold:   #F5A623;
            --glt:    #FFF3D6;
            --white:  #FFFFFF;
            --off:    #F7F8FC;
            --text:   #1C2340;
            --muted:  #5E6A8A;
            --border: #E2E7F0;
            --green:  #16A34A;
            --red:    #DC2626;
            --r:      12px;
        }

        body { font-family:'Inter',sans-serif; background:var(--off); color:var(--text); min-height:100vh; }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--navy);
            padding: 0 24px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 12px rgba(0,0,0,.25);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-logo {
            width: 36px;
            height: 36px;
            background: var(--gold);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .topbar h1 {
            font-family: 'Poppins',sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--white);
        }

        .topbar h1 span { color: var(--gold); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .teacher-badge {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            color: rgba(255,255,255,.85);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 500;
        }

        .logout-btn {
            background: rgba(220,38,38,.15);
            color: #FCA5A5;
            border: 1px solid rgba(220,38,38,.25);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }

        .logout-btn:hover { background: rgba(220,38,38,.3); }

        /* ── LAYOUT ── */
        .page { max-width: 1280px; margin: 0 auto; padding: 28px 20px 48px; }

        /* ── ALERT ── */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            animation: fadeIn .4s ease;
        }

        @keyframes fadeIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }

        .alert-success { background:#DCFCE7; color:#15803D; border:1px solid #86EFAC; }
        .alert-error   { background:#FEE2E2; color:#B91C1C; border:1px solid #FCA5A5; }

        /* ── STATS ── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 22px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-icon.blue  { background: #EEF2FF; }
        .stat-icon.gold  { background: var(--glt); }
        .stat-icon.green { background: #DCFCE7; }

        .stat-card h3 {
            font-family: 'Poppins',sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1;
        }

        .stat-card p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* ── GRID: FORM + TABLE ── */
        .main-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
            align-items: start;
        }

        /* ── CARD ── */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header .ch-icon {
            width: 34px;
            height: 34px;
            background: var(--glt);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .card-header h2 {
            font-family: 'Poppins',sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
        }

        .card-body { padding: 24px; }

        /* ── FORM ── */
        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-family: 'Inter',sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--off);
            outline: none;
            transition: all .2s;
            appearance: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,58,143,.08);
        }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        .marks-preview {
            background: var(--off);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 13px;
            color: var(--muted);
            margin-top: -8px;
            margin-bottom: 14px;
        }

        .marks-preview strong { color: var(--navy); }

        .btn-submit {
            width: 100%;
            background: var(--navy);
            color: var(--white);
            font-family: 'Poppins',sans-serif;
            font-size: 14px;
            font-weight: 700;
            padding: 13px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-submit:hover { background: var(--blue); transform: translateY(-1px); }

        .btn-submit.gold {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-submit.gold:hover { background: #e69510; }

        .cancel-edit {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
        }

        .cancel-edit:hover { color: var(--red); }

        /* ── FILTERS ── */
        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            align-items: center;
        }

        .filters input,
        .filters select {
            padding: 8px 12px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-family: 'Inter',sans-serif;
            font-size: 13px;
            color: var(--text);
            background: var(--off);
            outline: none;
            transition: border-color .2s;
        }

        .filters input:focus,
        .filters select:focus { border-color: var(--blue); }

        .filters input[type="text"] { flex: 1; min-width: 140px; }

        .filter-btn {
            background: var(--navy);
            color: var(--white);
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .filter-btn:hover { background: var(--blue); }

        .clear-btn {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 8px;
            transition: all .2s;
        }

        .clear-btn:hover { background: var(--off); color: var(--red); }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead th {
            background: var(--off);
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }

        tbody tr:hover { background: #FAFBFF; }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 13px 16px;
            color: var(--text);
            vertical-align: middle;
        }

        .student-id {
            font-weight: 700;
            color: var(--navy);
            font-family: 'Poppins',sans-serif;
            font-size: 13px;
        }

        .class-badge {
            display: inline-block;
            background: #EEF2FF;
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
        }

        .exam-badge {
            display: inline-block;
            background: var(--glt);
            color: #a06b00;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
        }

        .marks-bar-wrap { display: flex; align-items: center; gap: 8px; }

        .marks-bar {
            flex: 1;
            height: 6px;
            background: var(--border);
            border-radius: 50px;
            overflow: hidden;
            min-width: 60px;
        }

        .marks-fill {
            height: 100%;
            border-radius: 50px;
            background: var(--green);
            transition: width .3s;
        }

        .marks-fill.mid  { background: var(--gold); }
        .marks-fill.low  { background: var(--red); }

        .pct-text { font-size: 12px; font-weight: 700; color: var(--muted); min-width: 36px; }

        .grade-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
        }

        .grade-A  { background:#DCFCE7; color:#15803D; }
        .grade-B  { background:#DBEAFE; color:#1D4ED8; }
        .grade-C  { background:var(--glt); color:#a06b00; }
        .grade-D  { background:#FEE2E2; color:#B91C1C; }
        .grade-F  { background:#F1F5F9; color:var(--muted); }

        .action-btns { display: flex; gap: 6px; }

        .btn-edit, .btn-del {
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-edit { background:#EEF2FF; color:var(--blue); }
        .btn-edit:hover { background:var(--blue); color:var(--white); }

        .btn-del { background:#FEE2E2; color:var(--red); }
        .btn-del:hover { background:var(--red); color:var(--white); }

        .no-data {
            text-align: center;
            padding: 56px 20px;
            color: var(--muted);
        }

        .no-data .nd-icon { font-size: 48px; margin-bottom: 12px; }
        .no-data p { font-size: 15px; }

        /* ── FOOTER ── */
        .table-footer {
            padding: 12px 20px;
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--muted);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 960px) {
            .main-grid { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 540px) {
            .stats-row { grid-template-columns: 1fr; }
            .topbar h1 span { display: none; }
            .teacher-badge { display: none; }
        }
        .dashboard-btn{
    background:#2563eb;
    color:#fff;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    transition:.3s;
}

.dashboard-btn:hover{
    background:#1d4ed8;
}
    </style>
</head>
<body>

<!-- ── TOP BAR ── -->
<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">📊</div>
        <h1>Concept Academy <span>— Teacher Panel</span></h1>
    </div>
    <a href="teacher_dashboard.php" class="dashboard-btn">
    🏠 Dashboard
</a>
    <div class="topbar-right">
        <span class="teacher-badge">👨‍🏫 <?php echo htmlspecialchars($teacher_id); ?></span>
        <a href="logout4.php" class="logout-btn">Logout</a>
    </div>
</header>

<div class="page">

    <!-- ── ALERT ── -->
    <?php if($msg): ?>
    <div class="alert alert-<?php echo $msg_type; ?>" id="alertBox">
        <?php echo $msg; ?>
    </div>
    <?php endif; ?>

    <!-- ── STATS ── -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📝</div>
            <div>
                <h3><?php echo $total_entries; ?></h3>
                <p>Total Mark Entries</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold">📈</div>
            <div>
                <h3><?php echo $avg_pct; ?>%</h3>
                <p>Average Score</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div>
                <h3><?php echo $pass_count; ?></h3>
                <p>Students Passed (≥35%)</p>
            </div>
        </div>
    </div>

    <!-- ── MAIN GRID ── -->
    <div class="main-grid">

        <!-- ── FORM CARD ── -->
        <div class="card">
            <?php if($edit_data): ?>
            <!-- EDIT FORM -->
            <div class="card-header">
                <div class="ch-icon">✏️</div>
                <h2>Edit Marks</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" name="user_id" value="<?php echo htmlspecialchars($edit_data['user_id']); ?>" required>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Class</label>
                            <select name="class" required>
                                <?php for($c=6;$c<=12;$c++): ?>
                                <option value="<?php echo $c; ?>" <?php if($edit_data['class']==$c) echo 'selected'; ?>>Class <?php echo $c; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Exam Type</label>
                            <select name="exam_type" required>
                                <?php
                                $exams = ['Weekly Test','Monthly Test','Half Yearly','Final Exam','Unit Test'];
                                foreach($exams as $e):
                                ?>
                                <option <?php if($edit_data['exam_type']==$e) echo 'selected'; ?>><?php echo $e; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject" required>
                            <?php
                            $subjects = ['Mathematics','Science','English','Hindi','Social Science','Physics','Chemistry','Biology','Computer'];
                            foreach($subjects as $s):
                            ?>
                            <option <?php if($edit_data['subject']==$s) echo 'selected'; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Max Marks</label>
                            <input type="number" name="max_marks" id="edit_max" value="<?php echo $edit_data['max_marks']; ?>" min="1" max="200" required>
                        </div>
                        <div class="form-group">
                            <label>Obtained Marks</label>
                            <input type="number" name="obtained_marks" id="edit_obt" value="<?php echo $edit_data['obtained_marks']; ?>" min="0" required>
                        </div>
                    </div>

                    <div class="marks-preview" id="edit_preview">
                        <?php
                        $pct = round($edit_data['obtained_marks']/$edit_data['max_marks']*100, 1);
                        echo "<strong>{$edit_data['obtained_marks']}</strong> / {$edit_data['max_marks']} marks &nbsp;|&nbsp; <strong>{$pct}%</strong>";
                        ?>
                    </div>

                    <button type="submit" name="update_marks" class="btn-submit gold">✅ Update Marks</button>
                    <a href="teacher_marks.php" class="cancel-edit">✕ Cancel Edit</a>
                </form>
            </div>

            <?php else: ?>
            <!-- ADD FORM -->
            <div class="card-header">
                <div class="ch-icon">➕</div>
                <h2>Add Marks</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="">

                    <datalist id="student_list">
                        <?php while($s = mysqli_fetch_assoc($students_q)): ?>
                        <option value="<?php echo htmlspecialchars($s['user_id']); ?>">
                        <?php endwhile; ?>
                    </datalist>

                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" name="user_id" placeholder="Enter student user ID" list="student_list" required>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Class</label>
                            <select name="class" required>
                                <option value="">Select</option>
                                <?php for($c=6;$c<=12;$c++): ?>
                                <option value="<?php echo $c; ?>">Class <?php echo $c; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Exam Type</label>
                            <select name="exam_type" required>
                                <option value="">Select</option>
                                <option>Weekly Test</option>
                                <option>Monthly Test</option>
                                <option>Half Yearly</option>
                                <option>Final Exam</option>
                                <option>Unit Test</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject" required>
                            <option value="">Select Subject</option>
                            <option>Mathematics</option>
                            <option>Science</option>
                            <option>English</option>
                            <option>Hindi</option>
                            <option>Social Science</option>
                            <option>Physics</option>
                            <option>Chemistry</option>
                            <option>Biology</option>
                            <option>Computer</option>
                        </select>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Max Marks</label>
                            <input type="number" name="max_marks" id="add_max" placeholder="100" value="100" min="1" max="200" required>
                        </div>
                        <div class="form-group">
                            <label>Obtained Marks</label>
                            <input type="number" name="obtained_marks" id="add_obt" placeholder="0" min="0" required>
                        </div>
                    </div>

                    <div class="marks-preview" id="add_preview">Enter marks above to see percentage</div>

                    <button type="submit" name="add_marks" class="btn-submit">➕ Add Marks</button>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <!-- ── TABLE CARD ── -->
        <div class="card">
            <div class="card-header">
                <div class="ch-icon">📋</div>
                <h2>Marks Records</h2>
            </div>

            <!-- FILTERS -->
            <form method="GET" action="">
                <div class="filters">
                    <input type="text" name="search" placeholder="🔍 Search by Student ID" value="<?php echo htmlspecialchars($search_student); ?>">

                    <select name="f_class">
                        <option value="">All Classes</option>
                        <?php for($c=6;$c<=12;$c++): ?>
                        <option value="<?php echo $c; ?>" <?php if($filter_class==$c) echo 'selected'; ?>>Class <?php echo $c; ?></option>
                        <?php endfor; ?>
                    </select>

                    <select name="f_exam">
                        <option value="">All Exams</option>
                        <?php foreach(['Weekly Test','Monthly Test','Half Yearly','Final Exam','Unit Test'] as $e): ?>
                        <option <?php if($filter_exam==$e) echo 'selected'; ?>><?php echo $e; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select name="f_subject">
                        <option value="">All Subjects</option>
                        <?php foreach(['Mathematics','Science','English','Hindi','Social Science','Physics','Chemistry','Biology','Computer'] as $s): ?>
                        <option <?php if($filter_subject==$s) echo 'selected'; ?>><?php echo $s; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="filter-btn">Filter</button>
                    <a href="teacher_marks.php" class="clear-btn">Clear</a>
                </div>
            </form>

            <!-- TABLE -->
            <div class="table-wrap">
                <?php $count = mysqli_num_rows($records); ?>
                <?php if($count > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>SI.NO</th>
                            <th>Student ID</th>
                            <th>Class</th>
                            <th>Exam</th>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Grade</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $sr=1; while($row = mysqli_fetch_assoc($records)):
                        $pct = ($row['max_marks'] > 0) ? round($row['obtained_marks']/$row['max_marks']*100, 1) : 0;
                        $fill_class = $pct >= 60 ? '' : ($pct >= 35 ? 'mid' : 'low');

                        if($pct >= 90)      { $grade='A+'; $gc='grade-A'; }
                        elseif($pct >= 75)  { $grade='A';  $gc='grade-A'; }
                        elseif($pct >= 60)  { $grade='B';  $gc='grade-B'; }
                        elseif($pct >= 45)  { $grade='C';  $gc='grade-C'; }
                        elseif($pct >= 35)  { $grade='D';  $gc='grade-D'; }
                        else                { $grade='F';  $gc='grade-F'; }
                    ?>
                    <tr>
                        <td><?php echo $sr++; ?></td>
                       <td>
    <span class="student-id">
        <?php echo htmlspecialchars($row['user_id']); ?>
    </span>

    <br>

    <small style="color:#666;font-size:12px;">
        <?php
        if(!empty($row['student_name'])){
            echo htmlspecialchars($row['student_name']);
        }else{
            echo "Name Not Found";
        }
        ?>
    </small>
</td>
                        <td><span class="class-badge">Class <?php echo $row['class']; ?></span></td>
                        <td><span class="exam-badge"><?php echo htmlspecialchars($row['exam_type']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                        <td>
                            <div class="marks-bar-wrap">
                                <div class="marks-bar">
                                    <div class="marks-fill <?php echo $fill_class; ?>" style="width:<?php echo $pct; ?>%"></div>
                                </div>
                                <span class="pct-text"><?php echo $row['obtained_marks'].'/'.$row['max_marks']; ?></span>
                            </div>
                        </td>
                        <td><span class="grade-badge <?php echo $gc; ?>"><?php echo $grade; ?> (<?php echo $pct; ?>%)</span></td>
                        <td><?php echo date('d M Y', strtotime($row['entry_date'])); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn-edit">✏️ Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn-del"
                                   onclick="return confirm('Delete this record?')">🗑</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="table-footer">Showing <?php echo $count; ?> record(s)</div>

                <?php else: ?>
                <div class="no-data">
                    <div class="nd-icon">📭</div>
                    <p>No records found. Add marks using the form.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div><!-- end main-grid -->
</div><!-- end page -->

<script>
/* ── AUTO HIDE ALERT ── */
const alertBox = document.getElementById('alertBox');
if(alertBox) {
    setTimeout(() => {
        alertBox.style.transition = '.5s';
        alertBox.style.opacity = '0';
        setTimeout(() => alertBox.remove(), 500);
    }, 4000);
}

/* ── LIVE MARKS PREVIEW (Add Form) ── */
function updatePreview(maxId, obtId, previewId) {
    const max = document.getElementById(maxId);
    const obt = document.getElementById(obtId);
    const prev = document.getElementById(previewId);
    if(!max || !obt || !prev) return;

    function calc() {
        const m = parseInt(max.value) || 0;
        const o = parseInt(obt.value) || 0;
        if(m > 0 && o >= 0) {
            const pct = ((o/m)*100).toFixed(1);
            let grade = '';
            if(pct >= 90) grade = 'A+';
            else if(pct >= 75) grade = 'A';
            else if(pct >= 60) grade = 'B';
            else if(pct >= 45) grade = 'C';
            else if(pct >= 35) grade = 'D';
            else grade = 'F';
            prev.innerHTML = `<strong>${o}</strong> / ${m} marks &nbsp;|&nbsp; <strong>${pct}%</strong> &nbsp;|&nbsp; Grade: <strong>${grade}</strong>`;
            if(o > m) prev.style.color = '#B91C1C';
            else prev.style.color = '';
        } else {
            prev.innerHTML = 'Enter marks above to see percentage';
        }
    }

    max.addEventListener('input', calc);
    obt.addEventListener('input', calc);
}

updatePreview('add_max', 'add_obt', 'add_preview');
updatePreview('edit_max', 'edit_obt', 'edit_preview');
</script>

</body>
</html>