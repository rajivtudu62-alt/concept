<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

$message      = "";
$message_type = "success"; // success | error

/* ══════════════════════════════════════════════
   DELETE MATERIAL  (prepared — SQL-safe)
══════════════════════════════════════════════ */
if (isset($_GET['delete'])) {
    $id   = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT file_name FROM study_materials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row  = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $filepath = "uploads/" . $row['file_name'];
        if (file_exists($filepath)) unlink($filepath);

        $del = $conn->prepare("DELETE FROM study_materials WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
        $del->close();
    }

    header("Location: study_material.php?deleted=1");
    exit();
}

if (isset($_GET['deleted'])) {
    $message      = "🗑️ Material deleted successfully.";
    $message_type = "error";
}

/* ══════════════════════════════════════════════
   UPLOAD MATERIAL
══════════════════════════════════════════════ */
if (isset($_POST['upload'])) {
    $title = htmlspecialchars(trim($_POST['title']));
    $class = intval($_POST['class']);

    $allowed_ext = ['pdf','doc','docx','ppt','pptx','xls','xlsx','jpg','jpeg','png','zip','mp4'];
    $orig_name   = $_FILES['file']['name'];
    $tmp         = $_FILES['file']['tmp_name'];
    $ext         = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $message      = "❌ File type not allowed. Allowed: PDF, DOC, PPT, XLS, Image, ZIP, MP4";
        $message_type = "error";
    } elseif ($_FILES['file']['size'] > 20 * 1024 * 1024) {
        $message      = "❌ File size must be under 20 MB.";
        $message_type = "error";
    } else {
        // Safe unique filename
        $safe_name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig_name);
        if (!is_dir("uploads/")) mkdir("uploads/", 0755, true);
        move_uploaded_file($tmp, "uploads/" . $safe_name);

        $stmt = $conn->prepare(
            "INSERT INTO study_materials (title, class, file_name, upload_date)
             VALUES (?, ?, ?, CURDATE())"
        );
        $stmt->bind_param("sis", $title, $class, $safe_name);
        $stmt->execute();
        $stmt->close();

        $message      = "✅ Study Material uploaded successfully!";
        $message_type = "success";
    }
}

/* ══════════════════════════════════════════════
   FETCH DATA
══════════════════════════════════════════════ */
$materials = mysqli_query($conn, "SELECT * FROM study_materials ORDER BY id DESC");
$total_materials = mysqli_num_rows($materials);

$r = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT class) AS total FROM study_materials"));
$total_classes = $r['total'];

$r = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM study_materials WHERE upload_date = CURDATE()"));
$total_today = $r['total'];

// Class counts for sidebar
$classes      = [6,7,8,9,10,11,12];
$class_counts = array_fill_keys($classes, 0);
$res = mysqli_query($conn, "SELECT class, COUNT(*) AS total FROM student GROUP BY class");
while ($row = mysqli_fetch_assoc($res)) {
    if (array_key_exists($row['class'], $class_counts))
        $class_counts[$row['class']] = (int)$row['total'];
}

$teacher_name = isset($_SESSION['teacher_name'])
    ? htmlspecialchars($_SESSION['teacher_name']) : 'Teacher';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Study Material — Concept Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══ RESET ══ */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Inter',sans-serif;background:#f1f5fb;min-height:100vh;color:#1e293b;}

/* ══ VARIABLES ══ */
:root{
    --sw:260px;
    --navy:#0d2b6e; --navy2:#0a2258;
    --blue:#1d4ed8; --blue-l:#3b82f6;
    --accent:#fbbf24;
    --green:#16a34a; --red:#dc2626;
    --radius:16px;
    --shadow:0 4px 20px rgba(0,0,0,.07);
    --shadow-md:0 8px 30px rgba(0,0,0,.12);
}

::-webkit-scrollbar{width:6px;}
::-webkit-scrollbar-thumb{background:rgba(0,0,0,.18);border-radius:99px;}

/* ══ SIDEBAR ══ */
.sidebar{
    position:fixed;left:0;top:0;
    width:var(--sw);height:100%;
    background:linear-gradient(175deg,var(--navy2) 0%,var(--navy) 100%);
    display:flex;flex-direction:column;
    overflow-y:auto;z-index:900;
    transition:transform .3s cubic-bezier(.4,0,.2,1);
    scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.15) transparent;
}
.sb-logo{
    display:flex;flex-direction:column;align-items:center;
    padding:28px 20px 22px;gap:10px;
    border-bottom:1px solid rgba(255,255,255,.1);flex-shrink:0;
}
.sb-logo img{
    width:76px;height:76px;border-radius:50%;object-fit:cover;
    border:3px solid rgba(255,255,255,.3);
    box-shadow:0 0 0 5px rgba(255,255,255,.07);
}
.sb-logo h3{color:#fff;font-size:16px;font-weight:700;text-align:center;line-height:1.3;}
.sb-logo p{color:rgba(255,255,255,.45);font-size:11px;letter-spacing:.5px;}
.sb-nav{padding:12px 0 24px;flex:1;}
.sb-section{
    font-size:10px;font-weight:700;letter-spacing:1.4px;
    text-transform:uppercase;color:rgba(255,255,255,.3);
    padding:16px 18px 5px;
}
.sb-link{
    display:flex;align-items:center;gap:10px;
    color:rgba(255,255,255,.88);text-decoration:none;
    padding:10px 18px;font-size:13.5px;font-weight:500;
    border-left:3px solid transparent;transition:all .2s;
}
.sb-link:hover,.sb-link.active{
    background:rgba(255,255,255,.09);border-left-color:var(--accent);
    color:#fff;padding-left:24px;
}
.sb-link.active{background:rgba(255,255,255,.13);}
.sb-dd-toggle{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    color:rgba(255,255,255,.88);padding:10px 18px;
    font-size:13.5px;font-weight:500;
    border-left:3px solid transparent;transition:all .2s;cursor:pointer;user-select:none;
}
.sb-dd-toggle .ico{flex:1;display:flex;align-items:center;gap:10px;}
.sb-dd-toggle .arr{font-size:10px;opacity:.6;transition:transform .3s;}
.sb-dd.open .arr{transform:rotate(180deg);}
.sb-dd.open .sb-dd-toggle{background:rgba(255,255,255,.09);border-left-color:var(--accent);color:#fff;padding-left:24px;}
.sb-sub{list-style:none;max-height:0;overflow:hidden;transition:max-height .35s ease;background:rgba(0,0,0,.15);}
.sb-dd.open .sb-sub{max-height:500px;}
.sb-sub li a{
    display:flex;align-items:center;gap:8px;
    padding:9px 18px 9px 44px;font-size:12.5px;font-weight:500;
    color:rgba(255,255,255,.7);text-decoration:none;
    border-left:3px solid transparent;transition:all .2s;
}
.sb-sub li a:hover{background:rgba(255,255,255,.07);color:#fff;padding-left:48px;}

/* ══ OVERLAY ══ */
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:850;backdrop-filter:blur(2px);}
.overlay.show{display:block;}

/* ══ MAIN ══ */
.main{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column;transition:margin-left .3s;}

/* ── TOPBAR ── */
.topbar{
    position:sticky;top:0;z-index:800;
    background:linear-gradient(135deg,var(--navy) 0%,var(--blue) 100%);
    padding:14px 24px;
    display:flex;align-items:center;justify-content:space-between;gap:12px;
    box-shadow:0 4px 24px rgba(13,43,110,.35);
}
.topbar-l{display:flex;align-items:center;gap:14px;}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:6px;border:none;background:transparent;}
.hamburger span{display:block;width:22px;height:2px;background:#fff;border-radius:3px;transition:.3s;}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg);}
.hamburger.open span:nth-child(2){opacity:0;}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg);}
.topbar-title h2{color:#fff;font-size:clamp(15px,2vw,19px);font-weight:700;}
.topbar-title p{color:rgba(255,255,255,.55);font-size:12px;margin-top:1px;}
.topbar-r{display:flex;align-items:center;gap:8px;}
.tb-pill{background:rgba(255,255,255,.13);color:rgba(255,255,255,.9);font-size:12px;padding:6px 14px;border-radius:99px;white-space:nowrap;}
.tb-icon{
    width:36px;height:36px;background:rgba(255,255,255,.13);border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    color:#fff;font-size:16px;text-decoration:none;transition:.2s;
}
.tb-icon:hover{background:rgba(255,255,255,.25);}

/* ── PAGE BODY ── */
.page-body{padding:clamp(14px,2vw,26px);flex:1;}

/* ── PAGE TITLE ── */
.page-title{
    background:linear-gradient(135deg,var(--navy) 0%,var(--blue) 100%);
    border-radius:var(--radius);padding:22px 26px;
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:22px;gap:12px;box-shadow:var(--shadow-md);
}
.page-title h2{color:#fff;font-size:clamp(17px,2vw,22px);font-weight:700;}
.page-title p{color:rgba(255,255,255,.6);font-size:13px;margin-top:4px;}
.pt-badge{
    background:rgba(255,255,255,.15);border-radius:12px;
    padding:10px 18px;text-align:center;flex-shrink:0;
}
.pt-badge span{display:block;color:#fff;font-size:11px;opacity:.7;}
.pt-badge strong{color:#fbbf24;font-size:24px;font-weight:800;}

/* ── STAT CARDS ── */
.stat-cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:16px;margin-bottom:22px;
}
.stat-card{
    border-radius:var(--radius);padding:22px 20px;
    display:flex;align-items:center;gap:14px;
    box-shadow:var(--shadow);
    transition:transform .25s,box-shadow .25s;
    position:relative;overflow:hidden;
}
.stat-card::before{content:'';position:absolute;top:-24px;right:-24px;width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,.1);}
.stat-card::after{content:'';position:absolute;bottom:-30px;right:10px;width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.07);}
.stat-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-md);}
.c-blue{background:linear-gradient(135deg,#1d4ed8,#60a5fa);}
.c-green{background:linear-gradient(135deg,#166534,#4ade80);}
.c-amber{background:linear-gradient(135deg,#92400e,#fbbf24);}
.stat-icon{font-size:28px;width:52px;height:52px;background:rgba(255,255,255,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.stat-info h4{color:rgba(255,255,255,.8);font-size:12px;font-weight:600;margin-bottom:4px;}
.stat-info h1{color:#fff;font-size:clamp(26px,3.5vw,34px);font-weight:800;line-height:1;}

/* ── PANEL ── */
.panel{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:22px;}
.panel-hdr{
    padding:16px 22px;border-bottom:1px solid #f1f5f9;
    display:flex;align-items:center;justify-content:space-between;
}
.panel-hdr h3{font-size:15px;font-weight:700;color:#1e293b;}
.panel-body{padding:22px;}

/* ── ALERT ── */
.alert{
    display:flex;align-items:center;gap:12px;
    padding:14px 18px;border-radius:12px;margin-bottom:18px;
    font-size:14px;font-weight:600;
}
.alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;}
.alert-error{background:#fee2e2;color:#b91c1c;border:1px solid #fecaca;}

/* ── UPLOAD FORM ── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:600px){.form-grid{grid-template-columns:1fr;}}

.form-group{display:flex;flex-direction:column;gap:6px;}
.form-group label{font-size:13px;font-weight:600;color:#374151;}
.form-group input,
.form-group select{
    padding:12px 14px;
    border:1.5px solid #e2e8f0;border-radius:10px;
    font-size:14px;font-family:'Inter',sans-serif;
    transition:border-color .2s,box-shadow .2s;
    background:#fff;color:#1e293b;
}
.form-group input:focus,
.form-group select:focus{
    outline:none;border-color:var(--blue);
    box-shadow:0 0 0 3px rgba(29,78,216,.1);
}
.form-group.full{grid-column:1/-1;}

/* Drag & Drop Zone */
.drop-zone{
    border:2px dashed #cbd5e1;border-radius:12px;
    padding:28px 20px;text-align:center;
    cursor:pointer;transition:all .25s;background:#f8fafc;
    position:relative;
}
.drop-zone.dragover{border-color:var(--blue);background:#eff6ff;}
.drop-zone input[type=file]{
    position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;
}
.drop-icon{font-size:36px;margin-bottom:8px;}
.drop-zone p{font-size:14px;color:#64748b;font-weight:500;}
.drop-zone strong{color:var(--blue);}
.drop-zone .file-chosen{font-size:13px;color:var(--green);font-weight:600;margin-top:6px;}
.allowed-types{font-size:11px;color:#94a3b8;margin-top:6px;}

.submit-btn{
    background:linear-gradient(135deg,var(--navy),var(--blue));
    color:#fff;border:none;padding:13px 28px;
    border-radius:10px;font-size:14px;font-weight:700;
    cursor:pointer;transition:all .2s;
    display:flex;align-items:center;gap:8px;
}
.submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(29,78,216,.3);}

/* ── FILTER BAR ── */
.filter-bar{
    display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;
}
.filter-bar input,
.filter-bar select{
    padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:10px;
    font-size:13px;font-family:'Inter',sans-serif;
    transition:border-color .2s;background:#fff;color:#1e293b;
}
.filter-bar input{flex:1;min-width:180px;}
.filter-bar select{min-width:150px;}
.filter-bar input:focus,
.filter-bar select:focus{outline:none;border-color:var(--blue);}

/* ── TABLE ── */
.table-wrap{overflow-x:auto;border-radius:12px;}
table{width:100%;border-collapse:collapse;min-width:620px;}
thead tr{background:linear-gradient(135deg,var(--navy),var(--blue));}
thead th{color:#fff;padding:14px 16px;font-size:13px;font-weight:600;text-align:left;white-space:nowrap;}
thead th:first-child{border-radius:12px 0 0 0;}
thead th:last-child{border-radius:0 12px 0 0;}
tbody tr{transition:background .15s;}
tbody tr:hover td{background:#f8fafc;}
tbody td{padding:14px 16px;font-size:13.5px;color:#374151;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
.no-data td{text-align:center;color:#94a3b8;padding:40px;font-size:14px;}

/* File type badge */
.ext-badge{
    display:inline-block;font-size:10px;font-weight:800;
    padding:3px 8px;border-radius:99px;letter-spacing:.5px;
    text-transform:uppercase;margin-left:6px;
}
.ext-pdf{background:#fee2e2;color:#b91c1c;}
.ext-doc,.ext-docx{background:#dbeafe;color:#1d4ed8;}
.ext-ppt,.ext-pptx{background:#ffedd5;color:#c2410c;}
.ext-xls,.ext-xlsx{background:#dcfce7;color:#166534;}
.ext-img{background:#f3e8ff;color:#7c3aed;}
.ext-zip{background:#fef9c3;color:#854d0e;}
.ext-other{background:#f1f5f9;color:#475569;}

/* Action buttons */
.btn{
    display:inline-flex;align-items:center;gap:5px;
    font-size:12px;font-weight:600;padding:7px 14px;
    border-radius:8px;text-decoration:none;
    transition:all .2s;white-space:nowrap;
}
.btn-dl{background:#dcfce7;color:#166534;}
.btn-dl:hover{background:#16a34a;color:#fff;transform:translateY(-1px);}
.btn-del{background:#fee2e2;color:#b91c1c;}
.btn-del:hover{background:#dc2626;color:#fff;transform:translateY(-1px);}

.class-pill{
    display:inline-block;background:#eff6ff;color:var(--blue);
    font-size:12px;font-weight:700;padding:4px 12px;border-radius:99px;
}
.date-text{font-size:12px;color:#94a3b8;}

/* Empty state */
.empty-state{text-align:center;padding:48px 20px;}
.empty-state .es-icon{font-size:48px;margin-bottom:12px;}
.empty-state p{color:#94a3b8;font-size:14px;}

/* ══ FOOTER ══ */
footer{text-align:center;padding:20px;color:#94a3b8;font-size:12px;}

/* ══ RESPONSIVE ══ */
@media(max-width:768px){
    .sidebar{transform:translateX(-100%);}
    .sidebar.open{transform:translateX(0);box-shadow:4px 0 24px rgba(0,0,0,.3);}
    .main{margin-left:0;}
    .hamburger{display:flex;}
    .tb-pill{display:none;}
    .stat-cards{grid-template-columns:1fr 1fr;}
}
@media(max-width:480px){
    .stat-cards{grid-template-columns:1fr;}
    .page-title{flex-direction:column;text-align:center;}
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:none;}}
.stat-card,.panel,.page-title{animation:fadeUp .4s ease both;}
.stat-card:nth-child(1){animation-delay:.05s;}
.stat-card:nth-child(2){animation-delay:.10s;}
.stat-card:nth-child(3){animation-delay:.15s;}
</style>
</head>
<body>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ══ SIDEBAR ══ -->
<div class="sidebar" id="sidebar">
    <div class="sb-logo">
        <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo">
        <h3>Concept Academy</h3>
        <p>TEACHER PANEL</p>
    </div>

    <nav class="sb-nav">
        <div class="sb-section">Main</div>
        <a href="teacher_dashboard.php" class="sb-link">🏠&nbsp; Dashboard</a>
        <a href="add_student.php"       class="sb-link">➕&nbsp; Add Student</a>
        <a href="student_list.php"      class="sb-link">📋&nbsp; Student List</a>

        <div class="sb-section">Academics</div>

        <div class="sb-dd" id="ddClass">
            <div class="sb-dd-toggle" onclick="toggleDD('ddClass')">
                <span class="ico">📚&nbsp; Class Wise Students</span>
                <span class="arr">▾</span>
            </div>
            <ul class="sb-sub">
                <?php foreach ($classes as $c): ?>
                <li><a href="class_students.php?class=<?= $c ?>">Class <?= $c ?> &nbsp;<strong>(<?= $class_counts[$c] ?>)</strong></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a href="pending_students.php" class="sb-link">📝&nbsp; Enroll Student</a>
        <a href="marks.php"            class="sb-link">🧪&nbsp; Marks Entry</a>
        <a href="attendance1.php"      class="sb-link">📅&nbsp; Attendance</a>
        <a href="study_material.php"   class="sb-link active">📖&nbsp; Study Material</a>

        <div class="sb-section">Management</div>

        <div class="sb-dd" id="ddFees">
            <div class="sb-dd-toggle" onclick="toggleDD('ddFees')">
                <span class="ico">💰&nbsp; Fees Management</span>
                <span class="arr">▾</span>
            </div>
            <ul class="sb-sub">
                <li><a href="fees_management.php">💳&nbsp; Collect Fee</a></li>
                <li><a href="fee_history.php">📋&nbsp; Fee History</a></li>
            </ul>
        </div>

        <a href="notice.php"           class="sb-link">📢&nbsp; Notice Board</a>
        <a href="contact_messages.php" class="sb-link">📩&nbsp; Contact Messages</a>

        <div class="sb-section">Account</div>
        <a href="profile.php"          class="sb-link">👤&nbsp; Profile</a>
        <a href="change_password1.php" class="sb-link">🔑&nbsp; Change Password</a>
        <a href="logout4.php"          class="sb-link">🚪&nbsp; Logout</a>
    </nav>
</div>

<!-- ══ MAIN ══ -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-l">
            <button class="hamburger" id="hamburger" onclick="toggleSidebar()" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-title">
                <h2>📖 Study Material</h2>
                <p>Upload and manage learning resources</p>
            </div>
        </div>
        <div class="topbar-r">
            <span class="tb-pill">📅 <?= date("d M Y") ?></span>
            <a class="tb-icon" href="notice.php"  title="Notices">📢</a>
            <a class="tb-icon" href="profile.php" title="Profile">👤</a>
            <a class="tb-icon" href="logout4.php" title="Logout">🚪</a>
        </div>
    </div>

    <div class="page-body">

        <!-- Page Title Banner -->
        <div class="page-title">
            <div>
                <h2>📚 Study Material Management</h2>
                <p>Upload, manage, and share learning resources with students</p>
            </div>
            <div class="pt-badge">
                <span>Total Files</span>
                <strong><?= $total_materials ?></strong>
                <span>uploaded</span>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <div class="stat-card c-blue">
                <div class="stat-icon">📄</div>
                <div class="stat-info">
                    <h4>Total Materials</h4>
                    <h1 class="counter" data-target="<?= $total_materials ?>">0</h1>
                </div>
            </div>
            <div class="stat-card c-green">
                <div class="stat-icon">🏫</div>
                <div class="stat-info">
                    <h4>Classes Covered</h4>
                    <h1 class="counter" data-target="<?= $total_classes ?>">0</h1>
                </div>
            </div>
            <div class="stat-card c-amber">
                <div class="stat-icon">⬆️</div>
                <div class="stat-info">
                    <h4>Today's Uploads</h4>
                    <h1 class="counter" data-target="<?= $total_today ?>">0</h1>
                </div>
            </div>
        </div>

        <!-- Upload Panel -->
        <div class="panel">
            <div class="panel-hdr">
                <h3>📤 Upload Study Material</h3>
            </div>
            <div class="panel-body">

                <?php if ($message !== ""): ?>
                <div class="alert alert-<?= $message_type ?>">
                    <?= $message ?>
                </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">

                        <div class="form-group">
                            <label>📝 Material Title</label>
                            <input type="text" name="title" placeholder="e.g. Chapter 5 – Algebra Notes" required>
                        </div>

                        <div class="form-group">
                            <label>🏫 Select Class</label>
                            <select name="class" required>
                                <option value="">— Choose Class —</option>
                                <?php foreach ($classes as $c): ?>
                                <option value="<?= $c ?>">Class <?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label>📎 Select File</label>
                            <div class="drop-zone" id="dropZone">
                                <input type="file" name="file" id="fileInput" required
                                    accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip,.mp4"
                                    onchange="showFileName(this)">
                                <div class="drop-icon">📂</div>
                                <p>Drag & drop file here or <strong>click to browse</strong></p>
                                <div class="file-chosen" id="fileChosen"></div>
                                <div class="allowed-types">PDF · DOC · PPT · XLS · JPG · PNG · ZIP · MP4 &nbsp;|&nbsp; Max 20 MB</div>
                            </div>
                        </div>

                    </div>

                    <div style="margin-top:18px;">
                        <button class="submit-btn" name="upload">
                            <span>⬆️</span> Upload Material
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Materials Table Panel -->
        <div class="panel">
            <div class="panel-hdr">
                <h3>📖 All Study Materials</h3>
                <span style="font-size:12px;color:#94a3b8;"><?= $total_materials ?> file<?= $total_materials !== 1 ? 's' : '' ?> total</span>
            </div>
            <div class="panel-body">

                <!-- Filter Bar -->
                <div class="filter-bar">
                    <input type="text" id="searchInput" placeholder="🔍 Search by title or file…">
                    <select id="classFilter">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?= $c ?>">Class <?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select id="extFilter">
                        <option value="">All Types</option>
                        <option value="pdf">PDF</option>
                        <option value="doc">DOC</option>
                        <option value="docx">DOCX</option>
                        <option value="ppt">PPT</option>
                        <option value="pptx">PPTX</option>
                        <option value="jpg">Image</option>
                        <option value="zip">ZIP</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table id="materialTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Class</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 1;
                        $has_rows = false;
                        while ($row = mysqli_fetch_assoc($materials)):
                            $has_rows = true;
                            $ext = strtolower(pathinfo($row['file_name'], PATHINFO_EXTENSION));
                            $ext_class = match(true) {
                                $ext === 'pdf'              => 'ext-pdf',
                                in_array($ext,['doc','docx'])  => 'ext-doc',
                                in_array($ext,['ppt','pptx'])  => 'ext-ppt',
                                in_array($ext,['xls','xlsx'])  => 'ext-xls',
                                in_array($ext,['jpg','jpeg','png']) => 'ext-img',
                                $ext === 'zip'              => 'ext-zip',
                                default                     => 'ext-other',
                            };
                        ?>
                        <tr data-class="<?= $row['class'] ?>" data-ext="<?= $ext ?>">
                            <td><?= $i++ ?></td>
                            <td style="max-width:220px;">
                                <span style="font-weight:600;color:#1e293b;">
                                    <?= htmlspecialchars($row['title']) ?>
                                </span>
                            </td>
                            <td><span class="class-pill">Class <?= $row['class'] ?></span></td>
                            <td><span class="ext-badge <?= $ext_class ?>"><?= strtoupper($ext) ?></span></td>
                            <td><span class="date-text"><?= date("d M Y", strtotime($row['upload_date'])) ?></span></td>
                            <td>
                                <a class="btn btn-dl"
                                   href="uploads/<?= htmlspecialchars($row['file_name']) ?>" download>
                                    ⬇️ Download
                                </a>
                                &nbsp;
                                <a class="btn btn-del"
                                   href="?delete=<?= $row['id'] ?>"
                                   onclick="return confirmDelete('<?= htmlspecialchars($row['title']) ?>')">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if (!$has_rows): ?>
                        <tr class="no-data">
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="es-icon">📭</div>
                                    <p>No study materials uploaded yet.<br>Use the form above to add your first resource!</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <footer>© <?= date("Y") ?> Concept Academy Rajnagar &nbsp;·&nbsp; All rights reserved</footer>

    </div><!-- /page-body -->
</div><!-- /main -->

<script>
/* ── SIDEBAR ── */
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('hamburger').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar(){
    ['sidebar','hamburger','overlay'].forEach(id=>{
        document.getElementById(id).classList.remove('open','show');
    });
}
function toggleDD(id){ document.getElementById(id).classList.toggle('open'); }

/* ── DRAG & DROP ── */
const dropZone = document.getElementById('dropZone');
['dragenter','dragover'].forEach(ev=>{
    dropZone.addEventListener(ev, e=>{ e.preventDefault(); dropZone.classList.add('dragover'); });
});
['dragleave','drop'].forEach(ev=>{
    dropZone.addEventListener(ev, e=>{ e.preventDefault(); dropZone.classList.remove('dragover'); });
});
dropZone.addEventListener('drop', e=>{
    const file = e.dataTransfer.files[0];
    if(file){
        document.getElementById('fileInput').files = e.dataTransfer.files;
        showFileName({ files:[file] });
    }
});
function showFileName(input){
    const el = document.getElementById('fileChosen');
    if(input.files && input.files[0]){
        const size = (input.files[0].size/1024/1024).toFixed(2);
        el.textContent = '📎 ' + input.files[0].name + ' (' + size + ' MB)';
    }
}

/* ── DELETE CONFIRM ── */
function confirmDelete(title){
    return confirm('Delete "' + title + '"?\nThis action cannot be undone.');
}

/* ── TABLE FILTER ── */
const searchInput = document.getElementById('searchInput');
const classFilter = document.getElementById('classFilter');
const extFilter   = document.getElementById('extFilter');

function filterTable(){
    const q   = searchInput.value.toLowerCase();
    const cls = classFilter.value;
    const ext = extFilter.value;

    document.querySelectorAll('#materialTable tbody tr:not(.no-data)').forEach(row=>{
        const text     = row.innerText.toLowerCase();
        const rowClass = row.dataset.class || '';
        const rowExt   = row.dataset.ext   || '';

        let show = text.includes(q);
        if(cls) show = show && (rowClass === cls);
        if(ext) show = show && (rowExt === ext || (ext==='jpg' && ['jpg','jpeg','png'].includes(rowExt)));

        row.style.display = show ? '' : 'none';
    });
}
searchInput.addEventListener('keyup', filterTable);
classFilter.addEventListener('change', filterTable);
extFilter.addEventListener('change', filterTable);

/* ── COUNTER ANIMATION ── */
function animateCounter(el){
    const target = parseInt(el.dataset.target,10)||0;
    if(target===0){ el.textContent=0; return; }
    const dur = 1200, start = performance.now();
    function step(now){
        const p = Math.min((now-start)/dur,1);
        const e = 1-Math.pow(1-p,3);
        el.textContent = Math.floor(e*target);
        if(p<1) requestAnimationFrame(step);
        else el.textContent = target;
    }
    requestAnimationFrame(step);
}
const obs = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting && !entry.target.dataset.done){
            entry.target.dataset.done="1";
            animateCounter(entry.target);
        }
    });
},{threshold:0.4});
document.querySelectorAll('.counter').forEach(c=>obs.observe(c));
</script>
</body>
</html>