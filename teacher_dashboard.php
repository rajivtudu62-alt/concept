<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

// ══════════════════════════════════════════════
// SECURE & OPTIMISED QUERIES
// ══════════════════════════════════════════════

// Total students
$res            = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
$total_students = mysqli_fetch_assoc($res)['total'];

// Total distinct classes
$res            = mysqli_query($conn, "SELECT COUNT(DISTINCT class) AS total FROM student");
$total_classes  = mysqli_fetch_assoc($res)['total'];

// Present today  (prepared statement — safe)
$today = date("Y-m-d");
$stmt  = $conn->prepare("SELECT COUNT(*) AS total FROM attendance WHERE attendance_date = ? AND status = 'Present'");
$stmt->bind_param("s", $today);
$stmt->execute();
$present_today = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Absent today
$stmt2 = $conn->prepare("SELECT COUNT(*) AS total FROM attendance WHERE attendance_date = ? AND status = 'Absent'");
$stmt2->bind_param("s", $today);
$stmt2->execute();
$absent_today = $stmt2->get_result()->fetch_assoc()['total'];
$stmt2->close();

// Notices count
$res           = mysqli_query($conn, "SELECT COUNT(*) AS total FROM notices");
$total_notices = mysqli_fetch_assoc($res)['total'];

// Class-wise counts — single query instead of 7
$classes      = [6, 7, 8, 9, 10, 11, 12];
$class_counts = array_fill_keys($classes, 0);
$res          = mysqli_query($conn, "SELECT class, COUNT(*) AS total FROM student GROUP BY class");
while ($row = mysqli_fetch_assoc($res)) {
    if (array_key_exists($row['class'], $class_counts)) {
        $class_counts[$row['class']] = (int)$row['total'];
    }
}

// Recently added students
$recent = mysqli_query($conn, "SELECT student_name, class, admission_date FROM student ORDER BY id DESC LIMIT 6");

// Teacher name from session
$teacher_name = isset($_SESSION['teacher_name']) ? htmlspecialchars($_SESSION['teacher_name']) : 'Teacher';

// Greeting set by JS on client side (real browser time)

// Attendance percentage (avoid division by zero)
$total_marked   = $present_today + $absent_today;
$attend_percent = $total_marked > 0 ? round(($present_today / $total_marked) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard — Concept Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══ RESET & BASE ══ */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html  { scroll-behavior:smooth; }
body  { font-family:'Inter',sans-serif; background:#f1f5fb; min-height:100vh; color:#1e293b; }

/* ══ CSS VARIABLES ══ */
:root {
    --sw:260px;
    --navy:#0d2b6e;
    --navy2:#0a2258;
    --blue:#1d4ed8;
    --blue-l:#3b82f6;
    --accent:#fbbf24;
    --sidebar-text:rgba(255,255,255,.88);
    --radius:16px;
    --shadow:0 4px 20px rgba(0,0,0,.07);
    --shadow-md:0 8px 30px rgba(0,0,0,.12);
}

/* ══ SCROLLBAR ══ */
::-webkit-scrollbar{width:6px;height:6px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:rgba(0,0,0,.18);border-radius:99px}

/* ══════════════════════════
   SIDEBAR
══════════════════════════ */
.sidebar {
    position:fixed; left:0; top:0;
    width:var(--sw); height:100%;
    background:linear-gradient(175deg, var(--navy2) 0%, var(--navy) 100%);
    display:flex; flex-direction:column;
    overflow-y:auto; z-index:900;
    transition:transform .3s cubic-bezier(.4,0,.2,1);
    scrollbar-width:thin; scrollbar-color:rgba(255,255,255,.15) transparent;
}

/* Logo block */
.sb-logo {
    display:flex; flex-direction:column; align-items:center;
    padding:28px 20px 22px; gap:10px;
    border-bottom:1px solid rgba(255,255,255,.1);
    flex-shrink:0;
}
.sb-logo img {
    width:76px; height:76px; border-radius:50%;
    object-fit:cover;
    border:3px solid rgba(255,255,255,.3);
    box-shadow:0 0 0 5px rgba(255,255,255,.07);
}
.sb-logo h3 { color:#fff; font-size:16px; font-weight:700; text-align:center; line-height:1.3; }
.sb-logo p  { color:rgba(255,255,255,.45); font-size:11px; letter-spacing:.5px; }

/* Nav */
.sb-nav { padding:12px 0 24px; flex:1; }
.sb-section {
    font-size:10px; font-weight:700; letter-spacing:1.4px;
    text-transform:uppercase; color:rgba(255,255,255,.3);
    padding:16px 18px 5px;
}
.sb-link {
    display:flex; align-items:center; gap:10px;
    color:var(--sidebar-text); text-decoration:none;
    padding:10px 18px; font-size:13.5px; font-weight:500;
    border-left:3px solid transparent;
    transition:all .2s; cursor:pointer;
    border-radius:0;
}
.sb-link:hover, .sb-link.active {
    background:rgba(255,255,255,.09);
    border-left-color:var(--accent);
    color:#fff; padding-left:24px;
}
.sb-link.active { background:rgba(255,255,255,.13); }

/* Dropdown */
.sb-dd { position:relative; }
.sb-dd-toggle {
    display:flex; align-items:center; justify-content:space-between;
    gap:10px;
    color:var(--sidebar-text); padding:10px 18px;
    font-size:13.5px; font-weight:500;
    border-left:3px solid transparent;
    transition:all .2s; cursor:pointer;
    user-select:none;
}
.sb-dd-toggle .ico { flex:1; display:flex; align-items:center; gap:10px; }
.sb-dd-toggle .arr { font-size:10px; opacity:.6; transition:transform .3s; }
.sb-dd.open .arr   { transform:rotate(180deg); }
.sb-dd.open .sb-dd-toggle {
    background:rgba(255,255,255,.09);
    border-left-color:var(--accent); color:#fff; padding-left:24px;
}
.sb-sub {
    list-style:none;
    max-height:0; overflow:hidden;
    transition:max-height .35s ease;
    background:rgba(0,0,0,.15);
}
.sb-dd.open .sb-sub { max-height:500px; }
.sb-sub li a {
    display:flex; align-items:center; gap:8px;
    padding:9px 18px 9px 44px;
    font-size:12.5px; font-weight:500;
    color:rgba(255,255,255,.7); text-decoration:none;
    border-left:3px solid transparent;
    transition:all .2s;
}
.sb-sub li a:hover { background:rgba(255,255,255,.07); color:#fff; padding-left:48px; }

/* ══ OVERLAY ══ */
.overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.4); z-index:850; backdrop-filter:blur(2px);
}
.overlay.show { display:block; }

/* ══════════════════════════
   MAIN
══════════════════════════ */
.main {
    margin-left:var(--sw); min-height:100vh;
    display:flex; flex-direction:column;
    transition:margin-left .3s;
}

/* ── TOPBAR ── */
.topbar {
    position:sticky; top:0; z-index:800;
    background:linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
    padding:14px 24px;
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    box-shadow:0 4px 24px rgba(13,43,110,.35);
}
.topbar-l { display:flex; align-items:center; gap:14px; }
.hamburger {
    display:none; flex-direction:column; gap:5px;
    cursor:pointer; padding:6px; border:none; background:transparent;
}
.hamburger span {
    display:block; width:22px; height:2px;
    background:#fff; border-radius:3px; transition:.3s;
}
.hamburger.open span:nth-child(1){ transform:translateY(7px) rotate(45deg); }
.hamburger.open span:nth-child(2){ opacity:0; }
.hamburger.open span:nth-child(3){ transform:translateY(-7px) rotate(-45deg); }

.topbar-title h2 { color:#fff; font-size:clamp(15px,2vw,19px); font-weight:700; }
.topbar-title p  { color:rgba(255,255,255,.55); font-size:12px; margin-top:1px; }

.topbar-r { display:flex; align-items:center; gap:8px; }
.tb-pill {
    background:rgba(255,255,255,.13); color:rgba(255,255,255,.9);
    font-size:12px; padding:6px 14px; border-radius:99px;
    white-space:nowrap;
}
.tb-icon {
    width:36px; height:36px;
    background:rgba(255,255,255,.13); border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:16px; text-decoration:none;
    transition:.2s; flex-shrink:0; position:relative;
}
.tb-icon:hover { background:rgba(255,255,255,.25); }
.tb-badge-dot {
    position:absolute; top:5px; right:5px;
    width:8px; height:8px; background:#ef4444;
    border-radius:50%; border:2px solid var(--navy);
}

/* ── PAGE BODY ── */
.page-body { padding:clamp(14px,2vw,26px); flex:1; }

/* ── GREETING ── */
.greeting {
    background:linear-gradient(135deg,var(--navy) 0%,var(--blue) 100%);
    border-radius:var(--radius); padding:22px 26px;
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:22px; gap:12px;
    box-shadow:var(--shadow-md);
}
.greeting-text h2 { color:#fff; font-size:clamp(17px,2vw,22px); font-weight:700; }
.greeting-text p  { color:rgba(255,255,255,.6); font-size:13px; margin-top:4px; }
.greeting-badge {
    background:rgba(255,255,255,.15); border-radius:12px;
    padding:10px 18px; text-align:center; flex-shrink:0;
}
.greeting-badge span { display:block; color:#fff; font-size:11px; opacity:.7; }
.greeting-badge strong { color:#fbbf24; font-size:24px; font-weight:800; }

/* ── STAT CARDS ── */
.stat-cards {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:16px; margin-bottom:22px;
}
.stat-card {
    border-radius:var(--radius); padding:22px 20px;
    display:flex; align-items:center; gap:14px;
    box-shadow:var(--shadow); cursor:pointer;
    transition:transform .25s, box-shadow .25s;
    position:relative; overflow:hidden; text-decoration:none;
}
.stat-card::before {
    content:''; position:absolute;
    top:-24px; right:-24px; width:90px; height:90px;
    border-radius:50%; background:rgba(255,255,255,.1);
}
.stat-card::after {
    content:''; position:absolute;
    bottom:-30px; right:10px; width:60px; height:60px;
    border-radius:50%; background:rgba(255,255,255,.07);
}
.stat-card:hover { transform:translateY(-5px); box-shadow:var(--shadow-md); }
.c-blue   { background:linear-gradient(135deg,#1d4ed8,#60a5fa); }
.c-green  { background:linear-gradient(135deg,#166534,#4ade80); }
.c-red    { background:linear-gradient(135deg,#9f1239,#f87171); }
.c-amber  { background:linear-gradient(135deg,#92400e,#fbbf24); }

.stat-icon {
    font-size:28px; width:52px; height:52px;
    background:rgba(255,255,255,.2); border-radius:12px;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.stat-info h4 { color:rgba(255,255,255,.8); font-size:12px; font-weight:600; margin-bottom:4px; }
.stat-info h1 { color:#fff; font-size:clamp(26px,3.5vw,34px); font-weight:800; line-height:1; }

/* ── ATTENDANCE BAR ── */
.attend-bar-wrap {
    background:#fff; border-radius:var(--radius);
    padding:18px 22px; margin-bottom:22px;
    box-shadow:var(--shadow);
    display:flex; align-items:center; gap:18px; flex-wrap:wrap;
}
.attend-bar-wrap h4 { font-size:14px; font-weight:700; color:#1e293b; white-space:nowrap; }
.bar-outer {
    flex:1; min-width:120px;
    height:12px; background:#e2e8f0; border-radius:99px; overflow:hidden;
}
.bar-inner {
    height:100%; border-radius:99px;
    background:linear-gradient(90deg,#22c55e,#86efac);
    transition:width 1s ease;
}
.attend-bar-wrap .pct { font-size:14px; font-weight:700; color:#16a34a; white-space:nowrap; }
.attend-counts { display:flex; gap:16px; flex-wrap:wrap; }
.attend-chip {
    font-size:12px; font-weight:600; padding:4px 12px;
    border-radius:99px; white-space:nowrap;
}
.chip-present { background:#dcfce7; color:#15803d; }
.chip-absent  { background:#fee2e2; color:#b91c1c; }

/* ── QUICK ACTIONS ── */
.section-title {
    font-size:15px; font-weight:700; color:#1e293b;
    margin-bottom:12px; display:flex; align-items:center; gap:8px;
}
.section-title::after {
    content:''; flex:1; height:1px; background:#e2e8f0;
}

.quick-actions {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(120px,1fr));
    gap:12px; margin-bottom:22px;
}
.qa-btn {
    background:#fff; border:1.5px solid #e2e8f0; border-radius:14px;
    padding:18px 12px 14px; text-align:center; text-decoration:none;
    transition:all .22s; display:flex; flex-direction:column; align-items:center; gap:8px;
}
.qa-btn:hover {
    background:linear-gradient(135deg,var(--navy),var(--blue));
    border-color:transparent;
    transform:translateY(-4px); box-shadow:0 8px 24px rgba(29,78,216,.22);
}
.qa-btn:hover .qa-icon,
.qa-btn:hover .qa-label { color:#fff; }
.qa-icon  { font-size:26px; display:block; }
.qa-label { font-size:12px; font-weight:600; color:#475569; }

/* ── GRID ROW ── */
.grid-row {
    display:grid; grid-template-columns:1fr 1fr;
    gap:18px; margin-bottom:22px;
}

/* ── PANEL ── */
.panel { background:#fff; border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; }
.panel-hdr {
    padding:15px 20px;
    border-bottom:1px solid #f1f5f9;
    display:flex; align-items:center; justify-content:space-between;
}
.panel-hdr h3 { font-size:14px; font-weight:700; color:#1e293b; }
.panel-hdr a  { font-size:12px; color:var(--blue); text-decoration:none; font-weight:600; }
.panel-hdr a:hover { text-decoration:underline; }
.panel-body { padding:16px 20px; }

/* Class chips */
.class-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(82px,1fr));
    gap:10px;
}
.c-chip {
    background:#f8fafc; border:1.5px solid #e2e8f0;
    border-radius:12px; padding:12px 8px;
    text-align:center; text-decoration:none;
    transition:.22s; display:block;
}
.c-chip:hover { background:linear-gradient(135deg,var(--navy),var(--blue)); border-color:transparent; }
.c-chip:hover .cc-label, .c-chip:hover .cc-num { color:#fff; }
.cc-label { font-size:11px; color:#64748b; font-weight:600; }
.cc-num   { font-size:22px; font-weight:800; color:var(--blue); margin-top:2px; }

/* Recent students */
.activity-item {
    display:flex; align-items:center; gap:12px;
    padding:10px 0; border-bottom:1px solid #f8fafc;
}
.activity-item:last-child { border-bottom:none; }
.av {
    width:36px; height:36px; border-radius:50%;
    background:linear-gradient(135deg,var(--navy),var(--blue-l));
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:15px; flex-shrink:0; font-weight:700;
}
.av-text p    { font-size:13.5px; color:#1e293b; font-weight:600; }
.av-text span { font-size:11px; color:#94a3b8; }
.class-badge {
    margin-left:auto; background:#eff6ff; color:var(--blue);
    font-size:11px; font-weight:700; padding:3px 10px;
    border-radius:99px; white-space:nowrap; flex-shrink:0;
}

/* ══ RESPONSIVE ══ */
@media(max-width:900px){ .grid-row{ grid-template-columns:1fr; } }

@media(max-width:768px){
    .sidebar{ transform:translateX(-100%); }
    .sidebar.open{ transform:translateX(0); box-shadow:4px 0 24px rgba(0,0,0,.3); }
    .main{ margin-left:0; }
    .hamburger{ display:flex; }
    .tb-pill{ display:none; }
    .stat-cards{ grid-template-columns:1fr 1fr; }
}

@media(max-width:440px){
    .stat-cards{ grid-template-columns:1fr; }
    .quick-actions{ grid-template-columns:repeat(3,1fr); }
    .greeting{ flex-direction:column; text-align:center; }
}

/* ══ FADE-IN ANIMATION ══ */
@keyframes fadeUp { from{ opacity:0; transform:translateY(16px); } to{ opacity:1; transform:none; } }
.stat-card, .panel, .qa-btn, .greeting, .attend-bar-wrap {
    animation:fadeUp .45s ease both;
}
.stat-card:nth-child(1){ animation-delay:.05s; }
.stat-card:nth-child(2){ animation-delay:.10s; }
.stat-card:nth-child(3){ animation-delay:.15s; }
.stat-card:nth-child(4){ animation-delay:.20s; }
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
        <a href="teacher_dashboard.php" class="sb-link active">🏠&nbsp; Dashboard</a>
        <a href="add_student.php"       class="sb-link">➕&nbsp; Add Student</a>
        <a href="student_list.php"      class="sb-link">📋&nbsp; Student List</a>

        <div class="sb-section">Academics</div>

        <!-- Class Wise -->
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

        <a href="pending_student.php" class="sb-link">📝&nbsp; Enroll Student</a>
        <a href="marks.php"            class="sb-link">🧪&nbsp; Marks Entry</a>
        <a href="attendance1.php"      class="sb-link">📅&nbsp; Attendance</a>
        <a href="study_material.php"   class="sb-link">📖&nbsp; Study Material</a>

        <div class="sb-section">Management</div>

        <!-- Fees -->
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

    <!-- Top Bar -->
    <div class="topbar">
        <div class="topbar-l">
            <button class="hamburger" id="hamburger" onclick="toggleSidebar()" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-title">
                <h2>🎓 Teacher Dashboard</h2>
                <p><span id="topGreet"></span>, <?= $teacher_name ?>!</p>
            </div>
        </div>
        <div class="topbar-r">
            <span class="tb-pill">📅 <?= date("d M Y") ?></span>
            <a class="tb-icon" href="notice.php" title="Notices">
                📢
                <?php if ($total_notices > 0): ?>
                <span class="tb-badge-dot"></span>
                <?php endif; ?>
            </a>
            <a class="tb-icon" href="profile.php" title="Profile">👤</a>
            <a class="tb-icon" href="logout4.php" title="Logout">🚪</a>
        </div>
    </div>

    <div class="page-body">

        <!-- Greeting Banner -->
        <div class="greeting">
            <div class="greeting-text">
                <h2><span id="bannerGreet"></span>, <?= $teacher_name ?>! 👋</h2>
                <p>Here's what's happening at Concept Academy today.</p>
            </div>
            <div class="greeting-badge">
                <span>Today</span>
                <strong><?= date("d") ?></strong>
                <span><?= date("M Y") ?></span>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <a href="student_list.php" class="stat-card c-blue">
                <div class="stat-icon">🎓</div>
                <div class="stat-info">
                    <h4>Total Students</h4>
                    <h1 class="counter" data-target="<?= $total_students ?>">0</h1>
                </div>
            </a>
            <a href="student_list.php" class="stat-card c-green">
                <div class="stat-icon">🏫</div>
                <div class="stat-info">
                    <h4>Total Classes</h4>
                    <h1 class="counter" data-target="<?= $total_classes ?>">0</h1>
                </div>
            </a>
            <a href="attendance1.php" class="stat-card c-red">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h4>Present Today</h4>
                    <h1 class="counter" data-target="<?= $present_today ?>">0</h1>
                </div>
            </a>
            <a href="notice.php" class="stat-card c-amber">
                <div class="stat-icon">📢</div>
                <div class="stat-info">
                    <h4>Total Notices</h4>
                    <h1 class="counter" data-target="<?= $total_notices ?>">0</h1>
                </div>
            </a>
        </div>

        <!-- Attendance Bar -->
        <div class="attend-bar-wrap">
            <h4>📊 Today's Attendance</h4>
            <div class="bar-outer">
                <div class="bar-inner" id="attendBar" style="width:0%"></div>
            </div>
            <div class="pct"><?= $attend_percent ?>%</div>
            <div class="attend-counts">
                <span class="attend-chip chip-present">✅ Present: <?= $present_today ?></span>
                <span class="attend-chip chip-absent">❌ Absent: <?= $absent_today ?></span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="section-title">⚡ Quick Actions</div>
        <div class="quick-actions">
            <a href="add_student.php"      class="qa-btn"><span class="qa-icon">➕</span><span class="qa-label">Add Student</span></a>
            <a href="attendance1.php"      class="qa-btn"><span class="qa-icon">📅</span><span class="qa-label">Attendance</span></a>
            <a href="marks.php"            class="qa-btn"><span class="qa-icon">🧪</span><span class="qa-label">Marks Entry</span></a>
            <a href="fees_management.php"  class="qa-btn"><span class="qa-icon">💰</span><span class="qa-label">Collect Fee</span></a>
            <a href="notice.php"           class="qa-btn"><span class="qa-icon">📢</span><span class="qa-label">Notice</span></a>
            <a href="study_material.php"   class="qa-btn"><span class="qa-icon">📖</span><span class="qa-label">Material</span></a>
            <a href="fee_history.php"      class="qa-btn"><span class="qa-icon">📋</span><span class="qa-label">Fee History</span></a>
            <a href="pending_student.php" class="qa-btn"><span class="qa-icon">📝</span><span class="qa-label">Enroll</span></a>
        </div>

        <!-- Grid Row -->
        <div class="grid-row">

            <!-- Class Wise -->
            <div class="panel">
                <div class="panel-hdr">
                    <h3>📚 Class Wise Students</h3>
                    <a href="student_list.php">View All →</a>
                </div>
                <div class="panel-body">
                    <div class="class-grid">
                        <?php foreach ($classes as $c): ?>
                        <a href="class_student.php?class=<?= $c ?>" class="c-chip">
                            <div class="cc-label">Class <?= $c ?></div>
                            <div class="cc-num"><?= $class_counts[$c] ?></div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recently Added -->
            <div class="panel">
                <div class="panel-hdr">
                    <h3>🕐 Recently Added</h3>
                    <a href="student_list.php">View All →</a>
                </div>
                <div class="panel-body">
                    <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                    <div class="activity-item">
                        <div class="av"><?= mb_strtoupper(mb_substr($row['student_name'], 0, 1)) ?></div>
                        <div class="av-text">
                            <p><?= htmlspecialchars($row['student_name']) ?></p>
                            <span><?= date("d M Y", strtotime($row['admission_date'])) ?></span>
                        </div>
                        <span class="class-badge">Cls <?= $row['class'] ?></span>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

        </div><!-- /grid-row -->

    </div><!-- /page-body -->
</div><!-- /main -->

<script>
// ══ GREETING (real browser time) ══
function setGreeting() {
    const h = new Date().getHours();
    const g = h < 12 ? "Good Morning 🌅"
            : h < 17 ? "Good Afternoon ☀️"
            : h < 21 ? "Good Evening 🌇"
            :           "Good Night 🌙";
    const els = document.querySelectorAll('#topGreet, #bannerGreet');
    els.forEach(el => { if(el) el.textContent = g; });
}
setGreeting();
// Update every minute in case page stays open across time boundary
setInterval(setGreeting, 60000);

// ══ COUNTER ANIMATION ══
function animateCounter(el) {
    const target = parseInt(el.dataset.target, 10) || 0;
    if (target === 0) { el.textContent = 0; return; }

    const duration = 1200; // ms
    const startTime = performance.now();

    function step(now) {
        const elapsed  = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Ease-out cubic
        const eased    = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target);
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = target; // ensure exact final value
    }
    requestAnimationFrame(step);
}

// Start counters when cards enter viewport
const counters = document.querySelectorAll('.counter');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.dataset.done) {
            entry.target.dataset.done = "1";
            animateCounter(entry.target);
        }
    });
}, { threshold: 0.4 });
counters.forEach(c => observer.observe(c));

// ══ SIDEBAR TOGGLE ══
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('hamburger').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('hamburger').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
}

// ══ SIDEBAR DROPDOWN ══
function toggleDD(id){
    document.getElementById(id).classList.toggle('open');
}

// ══ ATTENDANCE BAR ══
window.addEventListener('load', () => {
    const bar = document.getElementById('attendBar');
    if(bar) setTimeout(() => bar.style.width = '<?= $attend_percent ?>%', 400);
});
</script>
</body>
</html>