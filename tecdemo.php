<?php
session_start();

if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

/* Total Students */
$student_query = mysqli_query($conn, "SELECT COUNT(*) as total_students FROM students");
$student_data  = mysqli_fetch_assoc($student_query);
$total_students = $student_data['total_students'];

/* Total Classes */
$class_query  = mysqli_query($conn, "SELECT COUNT(DISTINCT class) as total_classes FROM students");
$class_data   = mysqli_fetch_assoc($class_query);
$total_classes = $class_data['total_classes'];

$c6  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='6'"));
$c7  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='7'"));
$c8  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='8'"));
$c9  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='9'"));
$c10 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='10'"));
$c11 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='11'"));
$c12 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students WHERE class='12'"));

/* Present Today */
$today = date("Y-m-d");
$present_query = mysqli_query($conn,
    "SELECT COUNT(*) as total_present FROM attendance
     WHERE attendance_date='$today' AND status='Present'");
$present_data  = mysqli_fetch_assoc($present_query);
$present_today = $present_data['total_present'];

/* Total Notices */
$notice_query  = mysqli_query($conn, "SELECT COUNT(*) total FROM notices");
$total_notices = mysqli_fetch_assoc($notice_query)['total'];

/* Attendance % */
$attendance_pct = $total_students > 0 ? round(($present_today / $total_students) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard — Concept Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
<style>
/* ── CSS Variables ─────────────────────────────────────── */
:root {
  --navy:       #0B1E3F;
  --blue:       #1A56DB;
  --blue-light: #3B82F6;
  --sky:        #EFF6FF;
  --emerald:    #059669;
  --amber:      #D97706;
  --rose:       #E11D48;
  --slate-50:   #F8FAFC;
  --slate-100:  #F1F5F9;
  --slate-200:  #E2E8F0;
  --slate-400:  #94A3B8;
  --slate-600:  #475569;
  --slate-800:  #1E293B;
  --white:      #FFFFFF;
  --sidebar-w:  260px;
  --radius:     14px;
  --shadow-sm:  0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
  --shadow-md:  0 4px 16px rgba(0,0,0,.10);
  --shadow-lg:  0 10px 40px rgba(0,0,0,.13);
  --transition: .22s cubic-bezier(.4,0,.2,1);
}

/* ── Reset ─────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: 'Inter', sans-serif;
  background: var(--slate-100);
  color: var(--slate-800);
  min-height: 100vh;
}
a { text-decoration: none; color: inherit; }
ul, li { list-style: none; }

/* ── Page Loader ────────────────────────────────────────── */
#page-loader {
  position: fixed; inset: 0; z-index: 9999;
  background: var(--navy);
  display: flex; align-items: center; justify-content: center;
  transition: opacity .5s ease;
}
.loader-logo {
  display: flex; flex-direction: column; align-items: center; gap: 16px;
}
.loader-logo span {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.5rem; font-weight: 800; color: #fff; letter-spacing: -.5px;
}
.loader-bar {
  width: 160px; height: 3px; background: rgba(255,255,255,.15);
  border-radius: 99px; overflow: hidden;
}
.loader-bar-fill {
  height: 100%; width: 0; background: var(--blue-light);
  border-radius: 99px;
  animation: loadbar 1.2s ease forwards;
}
@keyframes loadbar { to { width: 100%; } }

/* ── Sidebar ────────────────────────────────────────────── */
.sidebar {
  position: fixed; left: 0; top: 0;
  width: var(--sidebar-w); height: 100%;
  background: var(--navy);
  display: flex; flex-direction: column;
  overflow-y: auto; overflow-x: hidden;
  z-index: 500;
  transition: transform var(--transition);
}

/* Scrollbar */
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

.sidebar-brand {
  padding: 28px 20px 24px;
  border-bottom: 1px solid rgba(255,255,255,.08);
  display: flex; align-items: center; gap: 12px;
}
.sidebar-brand img {
  width: 48px; height: 48px; border-radius: 12px;
  object-fit: cover; background: #fff;
  box-shadow: 0 0 0 3px rgba(255,255,255,.15);
}
.sidebar-brand-text h3 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: .95rem; font-weight: 800; color: #fff;
}
.sidebar-brand-text p {
  font-size: .72rem; color: rgba(255,255,255,.5); margin-top: 2px;
}

.sidebar-section-label {
  font-size: .65rem; font-weight: 600; letter-spacing: .1em;
  color: rgba(255,255,255,.35); text-transform: uppercase;
  padding: 20px 20px 6px;
}

.sidebar nav { flex: 1; padding-bottom: 20px; }

.sidebar nav a,
.sidebar nav .nav-parent {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 20px; font-size: .875rem; font-weight: 500;
  color: rgba(255,255,255,.65);
  border-left: 3px solid transparent;
  transition: var(--transition);
  cursor: pointer;
}
.sidebar nav a:hover,
.sidebar nav .nav-parent:hover {
  background: rgba(255,255,255,.08);
  color: #fff;
  border-left-color: var(--blue-light);
}
.sidebar nav a.active {
  background: rgba(59,130,246,.2);
  color: #fff; border-left-color: var(--blue-light);
}
.nav-icon { font-size: 1rem; width: 20px; text-align: center; }
.nav-arrow {
  margin-left: auto; font-size: .7rem;
  transition: transform var(--transition);
}
.nav-group.open .nav-arrow { transform: rotate(90deg); }

.nav-sub {
  display: none; padding: 4px 0;
  background: rgba(0,0,0,.15);
}
.nav-group.open .nav-sub { display: block; }
.nav-sub a {
  padding: 8px 20px 8px 50px;
  font-size: .82rem; color: rgba(255,255,255,.55);
  border-left: none;
  display: flex; justify-content: space-between; align-items: center;
}
.nav-sub a:hover { color: #fff; background: rgba(255,255,255,.06); }
.nav-sub .badge {
  font-size: .68rem; padding: 1px 7px;
  background: rgba(255,255,255,.12); border-radius: 99px;
  color: rgba(255,255,255,.7);
}

.sidebar-footer {
  padding: 16px 20px;
  border-top: 1px solid rgba(255,255,255,.08);
}
.sidebar-footer a {
  display: flex; align-items: center; gap: 10px;
  color: rgba(255,255,255,.55); font-size: .85rem;
  padding: 10px 0; transition: color var(--transition);
}
.sidebar-footer a:hover { color: #fff; }

/* ── Topbar ─────────────────────────────────────────────── */
.topbar {
  position: sticky; top: 0; z-index: 100;
  margin-left: var(--sidebar-w);
  background: rgba(248,250,252,.88);
  backdrop-filter: blur(16px);
  border-bottom: 1px solid var(--slate-200);
  padding: 0 28px;
  display: flex; align-items: center; gap: 16px;
  height: 64px;
}
.topbar-title {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 800; font-size: 1.05rem; color: var(--navy);
  flex: 1;
}
.topbar-date {
  font-size: .8rem; color: var(--slate-400);
}
.topbar-actions { display: flex; align-items: center; gap: 10px; }

.icon-btn {
  width: 38px; height: 38px; border-radius: 10px;
  border: 1.5px solid var(--slate-200);
  background: #fff; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem; transition: var(--transition);
  position: relative;
}
.icon-btn:hover { background: var(--sky); border-color: var(--blue-light); }
.notif-dot {
  position: absolute; top: 6px; right: 6px;
  width: 7px; height: 7px; border-radius: 50%;
  background: var(--rose); border: 1.5px solid #fff;
}

.avatar-btn {
  width: 38px; height: 38px; border-radius: 50%;
  background: linear-gradient(135deg, var(--blue), var(--blue-light));
  color: #fff; font-weight: 700; font-size: .9rem;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; border: 2px solid var(--slate-200);
  flex-shrink: 0;
}

/* Hamburger */
#sidebar-toggle {
  display: none; background: none; border: none;
  font-size: 1.4rem; cursor: pointer; color: var(--navy);
}

/* ── Main Content ────────────────────────────────────────── */
.main {
  margin-left: var(--sidebar-w);
  padding: 28px;
  min-height: calc(100vh - 64px);
}

/* ── Greeting Banner ─────────────────────────────────────── */
.greeting-banner {
  background: linear-gradient(120deg, var(--navy) 0%, #1A3A7A 60%, #1A56DB 100%);
  border-radius: var(--radius);
  padding: 28px 32px;
  color: #fff;
  margin-bottom: 24px;
  position: relative;
  overflow: hidden;
  display: flex; align-items: center; justify-content: space-between;
}
.greeting-banner::after {
  content: '🎓';
  position: absolute; right: 32px; top: 50%;
  transform: translateY(-50%);
  font-size: 5rem; opacity: .12;
  pointer-events: none;
}
.greeting-banner h2 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.5rem; font-weight: 800; margin-bottom: 6px;
}
.greeting-banner p { font-size: .88rem; opacity: .7; }
.greeting-clock {
  text-align: right;
}
.greeting-clock #live-time {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 2rem; font-weight: 800; letter-spacing: -.5px;
}
.greeting-clock #live-date {
  font-size: .78rem; opacity: .6; margin-top: 2px;
}

/* ── Stat Cards ──────────────────────────────────────────── */
.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 18px;
  margin-bottom: 24px;
}

.stat-card {
  background: #fff;
  border-radius: var(--radius);
  padding: 24px 26px 22px;
  box-shadow: 0 2px 8px rgba(0,0,0,.06), 0 0 0 1px rgba(0,0,0,.04);
  border: 1px solid var(--slate-200);
  transition: transform var(--transition), box-shadow var(--transition);
  cursor: default;
  position: relative; overflow: hidden;
}

/* Top accent bar */
.stat-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0; height: 4px;
  border-radius: var(--radius) var(--radius) 0 0;
}
.stat-card.blue::before  { background: linear-gradient(90deg,#1A56DB,#60A5FA); }
.stat-card.green::before { background: linear-gradient(90deg,#059669,#34D399); }
.stat-card.amber::before { background: linear-gradient(90deg,#D97706,#FCD34D); }
.stat-card.rose::before  { background: linear-gradient(90deg,#E11D48,#FB7185); }

/* Subtle glow on hover — color per card */
.stat-card.blue:hover  { box-shadow: 0 8px 28px rgba(26,86,219,.18),  0 2px 8px rgba(0,0,0,.06); }
.stat-card.green:hover { box-shadow: 0 8px 28px rgba(5,150,105,.18),  0 2px 8px rgba(0,0,0,.06); }
.stat-card.amber:hover { box-shadow: 0 8px 28px rgba(217,119,6,.18),  0 2px 8px rgba(0,0,0,.06); }
.stat-card.rose:hover  { box-shadow: 0 8px 28px rgba(225,29,72,.18),  0 2px 8px rgba(0,0,0,.06); }

.stat-card:hover { transform: translateY(-5px); }

.stat-card-top {
  display: flex; align-items: flex-start; justify-content: space-between;
  margin-bottom: 16px;
}

/* Icon box — tinted background matching card color */
.stat-icon {
  width: 46px; height: 46px; border-radius: 13px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.35rem;
}
.stat-card.blue  .stat-icon { background: #DBEAFE; box-shadow: 0 0 0 6px #EFF6FF; }
.stat-card.green .stat-icon { background: #D1FAE5; box-shadow: 0 0 0 6px #ECFDF5; }
.stat-card.amber .stat-icon { background: #FEF3C7; box-shadow: 0 0 0 6px #FFFBEB; }
.stat-card.rose  .stat-icon { background: #FFE4E6; box-shadow: 0 0 0 6px #FFF1F2; }

.stat-trend {
  font-size: .72rem; font-weight: 600; padding: 3px 9px;
  border-radius: 99px; letter-spacing: .01em;
}
.stat-trend.up   { background: #DCFCE7; color: #15803D; }
.stat-trend.down { background: #FFE4E6; color: var(--rose); }

/* Colored stat numbers — the key upgrade */
.stat-card h1 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 2.2rem; font-weight: 800;
  line-height: 1; letter-spacing: -1px;
}
.stat-card.blue  h1 { color: #1A56DB; }
.stat-card.green h1 { color: #059669; }
.stat-card.amber h1 { color: #B45309; }
.stat-card.rose  h1 { color: #E11D48; }

.stat-card h3 {
  font-size: .78rem; font-weight: 500; color: var(--slate-400);
  margin-top: 5px; letter-spacing: .01em;
}

/* Dark mode */
.dark-mode .stat-card {
  background: #1E293B;
  border-color: rgba(255,255,255,.08);
}
.dark-mode .stat-card h3 { color: #64748B; }
.dark-mode .stat-card.blue  .stat-icon { background: #1e3a5f; box-shadow: 0 0 0 6px #172d4a; }
.dark-mode .stat-card.green .stat-icon { background: #064e3b; box-shadow: 0 0 0 6px #022c22; }
.dark-mode .stat-card.amber .stat-icon { background: #451a03; box-shadow: 0 0 0 6px #1c0a00; }
.dark-mode .stat-card.rose  .stat-icon { background: #4c0519; box-shadow: 0 0 0 6px #2d0210; }

/* ── Content Row ─────────────────────────────────────────── */
.content-row {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 20px;
  margin-bottom: 24px;
}

/* ── Section Card ────────────────────────────────────────── */
.section-card {
  background: #fff;
  border-radius: var(--radius);
  border: 1px solid var(--slate-200);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
}
.section-card-header {
  padding: 18px 22px;
  border-bottom: 1px solid var(--slate-100);
  display: flex; align-items: center; justify-content: space-between;
}
.section-card-header h3 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700; font-size: .95rem; color: var(--slate-800);
}
.view-all {
  font-size: .78rem; color: var(--blue); font-weight: 600;
  transition: color var(--transition);
}
.view-all:hover { color: var(--navy); }

/* Recent Students Table */
.student-table { width: 100%; border-collapse: collapse; }
.student-table th {
  font-size: .72rem; font-weight: 600; letter-spacing: .06em;
  text-transform: uppercase; color: var(--slate-400);
  padding: 10px 22px; text-align: left;
  background: var(--slate-50); border-bottom: 1px solid var(--slate-100);
}
.student-table td {
  padding: 13px 22px; font-size: .875rem;
  border-bottom: 1px solid var(--slate-100);
  color: var(--slate-600);
}
.student-table tr:last-child td { border-bottom: none; }
.student-table tbody tr {
  transition: background var(--transition);
}
.student-table tbody tr:hover { background: var(--sky); }

.stu-name {
  display: flex; align-items: center; gap: 10px;
}
.stu-avatar {
  width: 32px; height: 32px; border-radius: 50%;
  background: linear-gradient(135deg, var(--blue), var(--blue-light));
  color: #fff; font-size: .75rem; font-weight: 700;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.badge-new {
  font-size: .68rem; font-weight: 600; padding: 2px 8px;
  background: #EFF6FF; color: var(--blue);
  border-radius: 99px;
}

/* Class Breakdown Panel */
.class-list { padding: 10px 0; }
.class-row {
  display: flex; align-items: center; gap: 12px;
  padding: 11px 22px;
  border-bottom: 1px solid var(--slate-100);
  transition: background var(--transition);
}
.class-row:last-child { border-bottom: none; }
.class-row:hover { background: var(--sky); }
.class-label {
  font-size: .82rem; font-weight: 600; color: var(--slate-800);
  width: 56px; flex-shrink: 0;
}
.class-bar-wrap {
  flex: 1; height: 6px; background: var(--slate-100);
  border-radius: 99px; overflow: hidden;
}
.class-bar-fill {
  height: 100%; border-radius: 99px;
  background: linear-gradient(90deg, var(--blue), var(--blue-light));
  width: 0; transition: width 1.2s cubic-bezier(.4,0,.2,1);
}
.class-count {
  font-size: .78rem; color: var(--slate-400); font-weight: 600;
  width: 28px; text-align: right; flex-shrink: 0;
}

/* Attendance Ring */
.attendance-ring-wrap {
  display: flex; flex-direction: column; align-items: center;
  padding: 24px 22px;
  border-bottom: 1px solid var(--slate-100);
}
.ring-container { position: relative; width: 120px; height: 120px; }
.ring-svg { width: 120px; height: 120px; transform: rotate(-90deg); }
.ring-bg   { fill: none; stroke: var(--slate-100); stroke-width: 10; }
.ring-fill { fill: none; stroke: var(--blue); stroke-width: 10;
             stroke-linecap: round; stroke-dasharray: 283;
             stroke-dashoffset: 283; transition: stroke-dashoffset 1.4s ease; }
.ring-label {
  position: absolute; inset: 0;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.ring-pct {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.6rem; font-weight: 800; color: var(--slate-800);
}
.ring-sub { font-size: .65rem; color: var(--slate-400); margin-top: -2px; }
.ring-meta {
  margin-top: 14px; text-align: center;
}
.ring-meta p { font-size: .8rem; color: var(--slate-400); }
.ring-meta strong { color: var(--slate-800); }

/* ── Quick Links ─────────────────────────────────────────── */
.quick-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 14px;
  margin-bottom: 24px;
}
.quick-card {
  background: #fff;
  border: 1px solid var(--slate-200);
  border-radius: var(--radius);
  padding: 18px 16px;
  text-align: center;
  transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
  cursor: pointer;
}
.quick-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
  border-color: var(--blue-light);
}
.quick-card .q-icon { font-size: 1.8rem; margin-bottom: 8px; }
.quick-card p {
  font-size: .78rem; font-weight: 600; color: var(--slate-600);
}

/* ── Responsive ──────────────────────────────────────────── */
@media (max-width: 900px) {
  .content-row { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
  :root { --sidebar-w: 0px; }
  .sidebar {
    transform: translateX(-260px);
    width: 260px;
  }
  .sidebar.open { transform: translateX(0); }
  .topbar { margin-left: 0; padding: 0 16px; }
  .main { margin-left: 0; padding: 16px; }
  #sidebar-toggle { display: flex; align-items: center; }
  .greeting-clock { display: none; }
  .greeting-banner h2 { font-size: 1.15rem; }
  .stat-grid { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 400px) {
  .stat-grid { grid-template-columns: 1fr; }
  .quick-grid { grid-template-columns: repeat(2,1fr); }
}

/* ── Dark Mode Global ────────────────────────────────────── */
.dark-mode {
  background: #0F172A;
  color: #E2E8F0;
}
.dark-mode .topbar {
  background: rgba(15,23,42,.92);
  border-bottom-color: rgba(255,255,255,.07);
}
.dark-mode .topbar-title { color: #E2E8F0; }
.dark-mode .topbar-date  { color: #475569; }
.dark-mode .icon-btn {
  background: #1E293B; border-color: rgba(255,255,255,.1); color: #CBD5E1;
}
.dark-mode .icon-btn:hover { background: #273549; }
.dark-mode .section-card {
  background: #1E293B; border-color: rgba(255,255,255,.07);
}
.dark-mode .section-card-header { border-bottom-color: rgba(255,255,255,.06); }
.dark-mode .section-card-header h3 { color: #E2E8F0; }
.dark-mode .student-table th { background: #151f30; color: #475569; border-bottom-color: rgba(255,255,255,.06); }
.dark-mode .student-table td { color: #94A3B8; border-bottom-color: rgba(255,255,255,.05); }
.dark-mode .student-table tbody tr:hover { background: rgba(59,130,246,.08); }
.dark-mode .class-row { border-bottom-color: rgba(255,255,255,.05); }
.dark-mode .class-row:hover { background: rgba(59,130,246,.08); }
.dark-mode .class-label { color: #CBD5E1; }
.dark-mode .class-bar-wrap { background: rgba(255,255,255,.07); }
.dark-mode .quick-card {
  background: #1E293B; border-color: rgba(255,255,255,.07);
}
.dark-mode .quick-card p { color: #94A3B8; }
.dark-mode .quick-card:hover { border-color: var(--blue-light); background: #273549; }
.dark-mode .ring-bg { stroke: rgba(255,255,255,.08); }
.dark-mode .ring-pct { color: #E2E8F0; }
.dark-mode .stat-card { background: #1E293B; border-color: rgba(255,255,255,.08); }
.dark-mode .stat-card h3 { color: #64748B; }
.dark-mode .attendance-ring-wrap { background: transparent; }
.dark-mode .ring-meta p { color: #64748B; }
.dark-mode .ring-meta strong { color: #CBD5E1; }

#dark-toggle {
  background: none; border: 1.5px solid var(--slate-200);
  border-radius: 10px; width: 38px; height: 38px;
  cursor: pointer; font-size: 1rem;
  display: flex; align-items: center; justify-content: center;
  transition: var(--transition); color: var(--slate-600);
}
#dark-toggle:hover { background: var(--sky); border-color: var(--blue-light); }
.dark-mode #dark-toggle { background: #1E293B; border-color: rgba(255,255,255,.1); color: #E2E8F0; }

/* ── Overlay ─────────────────────────────────────────────── */
#sidebar-overlay {
  display: none; position: fixed; inset: 0; z-index: 490;
  background: rgba(0,0,0,.4);
}
#sidebar-overlay.active { display: block; }

/* ── Scroll reveal ───────────────────────────────────────── */
.reveal {
  opacity: 0; transform: translateY(18px);
  transition: opacity .5s ease, transform .5s ease;
}
.reveal.visible { opacity: 1; transform: none; }

/* ── Toast ───────────────────────────────────────────────── */
#toast-container {
  position: fixed; top: 16px; right: 16px; z-index: 9000;
  display: flex; flex-direction: column; gap: 8px;
}
.toast {
  display: flex; align-items: center; gap: 10px;
  background: #fff; border-radius: 10px;
  padding: 12px 16px;
  box-shadow: var(--shadow-lg);
  border-left: 4px solid var(--blue);
  font-size: .85rem; color: var(--slate-800);
  animation: slide-in .3s ease;
  min-width: 240px;
}
.toast.success { border-color: var(--emerald); }
.toast.error   { border-color: var(--rose); }
@keyframes slide-in {
  from { opacity: 0; transform: translateX(30px); }
  to   { opacity: 1; transform: none; }
}
</style>
</head>
<body>

<!-- ═══════════ PAGE LOADER ═══════════ -->
<div id="page-loader">
  <div class="loader-logo">
    <span>Concept Academy</span>
    <div class="loader-bar"><div class="loader-bar-fill"></div></div>
  </div>
</div>

<!-- ═══════════ SIDEBAR OVERLAY ═══════════ -->
<div id="sidebar-overlay"></div>

<!-- ═══════════ SIDEBAR ═══════════ -->
<aside class="sidebar" id="sidebar">

  <div class="sidebar-brand">
    <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo">
    <div class="sidebar-brand-text">
      <h3>Concept Academy</h3>
      <p>Teacher Portal</p>
    </div>
  </div>

  <nav>
    <div class="sidebar-section-label">Main Menu</div>

    <a href="teacher_dashboard.php" class="active">
      <span class="nav-icon">📊</span> Dashboard
    </a>
    <a href="add_student.php">
      <span class="nav-icon">➕</span> Add Student
    </a>
    <a href="student_list.php">
      <span class="nav-icon">📋</span> Student List
    </a>

    <!-- Class Wise Dropdown -->
    <div class="nav-group" id="nav-class">
      <div class="nav-parent" onclick="toggleNav('nav-class')">
        <span class="nav-icon">📚</span> Class Wise Students
        <span class="nav-arrow">›</span>
      </div>
      <div class="nav-sub">
        <a href="class_students.php?class=6">Class 6 <span class="badge"><?php echo $c6['total']; ?></span></a>
        <a href="class_students.php?class=7">Class 7 <span class="badge"><?php echo $c7['total']; ?></span></a>
        <a href="class_students.php?class=8">Class 8 <span class="badge"><?php echo $c8['total']; ?></span></a>
        <a href="class_students.php?class=9">Class 9 <span class="badge"><?php echo $c9['total']; ?></span></a>
        <a href="class_students.php?class=10">Class 10 <span class="badge"><?php echo $c10['total']; ?></span></a>
        <a href="class_students.php?class=11">Class 11 <span class="badge"><?php echo $c11['total']; ?></span></a>
        <a href="class_students.php?class=12">Class 12 <span class="badge"><?php echo $c12['total']; ?></span></a>
      </div>
    </div>

    <div class="sidebar-section-label">Academics</div>
    <a href="pending_students.php"><span class="nav-icon">📝</span> Enroll Student</a>
    <a href="study_material.php"><span class="nav-icon">📖</span> Study Material</a>
    <a href="marks.php"><span class="nav-icon">🧪</span> Marks Entry</a>
    <a href="attendance1.php"><span class="nav-icon">📅</span> Attendance</a>

    <!-- Fees Dropdown -->
    <div class="nav-group" id="nav-fees">
      <div class="nav-parent" onclick="toggleNav('nav-fees')">
        <span class="nav-icon">💰</span> Fees Management
        <span class="nav-arrow">›</span>
      </div>
      <div class="nav-sub">
        <a href="fees_management.php">Collect Fee</a>
        <a href="fee_history.php">Fee History</a>
      </div>
    </div>

    <div class="sidebar-section-label">Other</div>
    <a href="notice.php"><span class="nav-icon">📢</span> Notice Board</a>
  </nav>

  <div class="sidebar-footer">
    <a href="profile.php"><span class="nav-icon">👤</span> Profile</a>
    <a href="change_password1.php"><span class="nav-icon">🔑</span> Change Password</a>
    <a href="logout4.php"><span class="nav-icon">🚪</span> Logout</a>
  </div>

</aside>

<!-- ═══════════ TOPBAR ═══════════ -->
<header class="topbar">
  <button id="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">☰</button>
  <div class="topbar-title">Teacher Dashboard</div>
  <span class="topbar-date" id="topbar-date"></span>
  <div class="topbar-actions">
    <button id="dark-toggle" title="Toggle dark mode" onclick="toggleDark()">🌙</button>
    <button class="icon-btn" title="Notifications" onclick="showToast('You have <?php echo $total_notices; ?> active notices','info')">
      🔔 <span class="notif-dot"></span>
    </button>
    <div class="avatar-btn" title="Profile">T</div>
  </div>
</header>

<!-- ═══════════ MAIN ═══════════ -->
<main class="main">

  <!-- Greeting Banner -->
  <div class="greeting-banner reveal">
    <div>
      <h2 id="greeting">Welcome back! 👋</h2>
      <p id="live-date"></p>
    </div>
    <div class="greeting-clock">
      <div id="live-time">--:--:--</div>
    </div>
  </div>

  <!-- Stat Cards -->
  <div class="stat-grid">

    <div class="stat-card blue reveal">
      <div class="stat-card-top">
        <div class="stat-icon">👨‍🎓</div>
        <span class="stat-trend up">↑ Active</span>
      </div>
      <h1 data-counter="<?php echo $total_students; ?>"><?php echo $total_students; ?></h1>
      <h3>Total Students</h3>
    </div>

    <div class="stat-card green reveal">
      <div class="stat-card-top">
        <div class="stat-icon">🏫</div>
        <span class="stat-trend up">Grade 6–12</span>
      </div>
      <h1 data-counter="<?php echo $total_classes; ?>"><?php echo $total_classes; ?></h1>
      <h3>Total Classes</h3>
    </div>

    <div class="stat-card amber reveal">
      <div class="stat-card-top">
        <div class="stat-icon">✅</div>
        <span class="stat-trend <?php echo $attendance_pct >= 75 ? 'up' : 'down'; ?>">
          <?php echo $attendance_pct; ?>%
        </span>
      </div>
      <h1 data-counter="<?php echo $present_today; ?>"><?php echo $present_today; ?></h1>
      <h3>Present Today</h3>
    </div>

    <div class="stat-card rose reveal">
      <div class="stat-card-top">
        <div class="stat-icon">📢</div>
        <span class="stat-trend up">Board</span>
      </div>
      <h1 data-counter="<?php echo $total_notices; ?>"><?php echo $total_notices; ?></h1>
      <h3>Total Notices</h3>
    </div>

  </div>

  <!-- Quick Links -->
  <div class="quick-grid reveal">
    <a class="quick-card" href="add_student.php">
      <div class="q-icon">➕</div><p>Add Student</p>
    </a>
    <a class="quick-card" href="attendance1.php">
      <div class="q-icon">📅</div><p>Attendance</p>
    </a>
    <a class="quick-card" href="marks.php">
      <div class="q-icon">🧪</div><p>Marks Entry</p>
    </a>
    <a class="quick-card" href="fees_management.php">
      <div class="q-icon">💰</div><p>Collect Fee</p>
    </a>
    <a class="quick-card" href="notice.php">
      <div class="q-icon">📢</div><p>Notice Board</p>
    </a>
    <a class="quick-card" href="study_material.php">
      <div class="q-icon">📖</div><p>Study Material</p>
    </a>
  </div>

  <!-- Two-column content -->
  <div class="content-row">

    <!-- Recent Students -->
    <div class="section-card reveal">
      <div class="section-card-header">
        <h3>Recently Added Students</h3>
        <a class="view-all" href="student_list.php">View all →</a>
      </div>
      <table class="student-table">
        <thead>
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $recent = mysqli_query($conn,
              "SELECT * FROM students ORDER BY id DESC LIMIT 6");
          while ($row = mysqli_fetch_assoc($recent)):
            $initials = strtoupper(substr($row['student_name'], 0, 1));
            $class    = isset($row['class']) ? $row['class'] : '—';
          ?>
          <tr>
            <td>
              <div class="stu-name">
                <div class="stu-avatar"><?php echo $initials; ?></div>
                <?php echo htmlspecialchars($row['student_name']); ?>
              </div>
            </td>
            <td>Class <?php echo htmlspecialchars($class); ?></td>
            <td><span class="badge-new">New</span></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Right Column -->
    <div style="display:flex;flex-direction:column;gap:18px;">

      <!-- Attendance Ring -->
      <div class="section-card reveal">
        <div class="section-card-header">
          <h3>Today's Attendance</h3>
        </div>
        <div class="attendance-ring-wrap">
          <div class="ring-container">
            <svg class="ring-svg" viewBox="0 0 100 100">
              <circle class="ring-bg"   cx="50" cy="50" r="45"/>
              <circle class="ring-fill" cx="50" cy="50" r="45"
                      id="att-ring"
                      data-pct="<?php echo $attendance_pct; ?>"/>
            </svg>
            <div class="ring-label">
              <div class="ring-pct" id="att-pct">0%</div>
              <div class="ring-sub">Present</div>
            </div>
          </div>
          <div class="ring-meta">
            <p><strong><?php echo $present_today; ?></strong> out of <strong><?php echo $total_students; ?></strong> students</p>
          </div>
        </div>
      </div>

      <!-- Class Breakdown -->
      <div class="section-card reveal">
        <div class="section-card-header">
          <h3>Class Breakdown</h3>
        </div>
        <div class="class-list">
          <?php
          $classes = [
            6  => $c6['total'],
            7  => $c7['total'],
            8  => $c8['total'],
            9  => $c9['total'],
            10 => $c10['total'],
            11 => $c11['total'],
            12 => $c12['total'],
          ];
          $max = max($classes) ?: 1;
          foreach ($classes as $cls => $cnt):
            $pct = round(($cnt / $max) * 100);
          ?>
          <div class="class-row">
            <span class="class-label">Class <?php echo $cls; ?></span>
            <div class="class-bar-wrap">
              <div class="class-bar-fill" data-width="<?php echo $pct; ?>"></div>
            </div>
            <span class="class-count"><?php echo $cnt; ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div><!-- /right col -->
  </div><!-- /content-row -->

</main>

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- ═══════════ JAVASCRIPT ═══════════ -->
<script>
/* ── Dark Mode ── */
function toggleDark() {
  const isDark = document.documentElement.classList.toggle('dark-mode');
  document.body.classList.toggle('dark-mode', isDark);
  const btn = document.getElementById('dark-toggle');
  btn.textContent = isDark ? '☀️' : '🌙';
  localStorage.setItem('ca_dark', isDark ? '1' : '0');
}
// Apply saved preference
(function(){
  const saved = localStorage.getItem('ca_dark');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  if (saved === '1' || (saved === null && prefersDark)) {
    document.body.classList.add('dark-mode');
    document.documentElement.classList.add('dark-mode');
    const btn = document.getElementById('dark-toggle');
    if (btn) btn.textContent = '☀️';
  }
})();

/* ── Page Loader ── */
window.addEventListener('load', () => {
  const loader = document.getElementById('page-loader');
  loader.style.opacity = '0';
  setTimeout(() => loader.remove(), 500);
});

/* ── Clock & Greeting ── */
function tickClock() {
  const now  = new Date();
  const time = document.getElementById('live-time');
  const date = document.getElementById('live-date');
  const greet= document.getElementById('greeting');
  const topD = document.getElementById('topbar-date');

  if (time) time.textContent = now.toLocaleTimeString('en-IN', {
    hour:'2-digit', minute:'2-digit', second:'2-digit'
  });
  if (date) date.textContent = now.toLocaleDateString('en-IN', {
    weekday:'long', year:'numeric', month:'long', day:'numeric'
  });
  if (topD) topD.textContent = now.toLocaleDateString('en-IN', {
    weekday:'short', month:'short', day:'numeric'
  });

  if (greet) {
    const h = now.getHours();
    const s = h < 12 ? '🌅 Good Morning' : h < 17 ? '☀️ Good Afternoon' : h < 21 ? '🌆 Good Evening' : '🌙 Good Night';
    greet.textContent = s + ', Teacher!';
  }
}
tickClock();
setInterval(tickClock, 1000);

/* ── Sidebar Toggle ── */
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const ov = document.getElementById('sidebar-overlay');
  sb.classList.toggle('open');
  ov.classList.toggle('active');
}
document.getElementById('sidebar-overlay').addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebar-overlay').classList.remove('active');
});

/* ── Nav Accordion ── */
function toggleNav(id) {
  const group = document.getElementById(id);
  group.classList.toggle('open');
}

/* ── Counter Animation ── */
function animateCounters() {
  document.querySelectorAll('[data-counter]').forEach(el => {
    const target = parseInt(el.dataset.counter) || 0;
    let start = null;
    const duration = 1600;
    const step = (ts) => {
      if (!start) start = ts;
      const progress = Math.min((ts - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(target * eased).toLocaleString('en-IN');
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });
}

/* ── Attendance Ring ── */
function animateRing() {
  const ring = document.getElementById('att-ring');
  const pctEl= document.getElementById('att-pct');
  if (!ring) return;
  const pct = parseFloat(ring.dataset.pct) || 0;
  const circumference = 2 * Math.PI * 45; // ≈ 282.7
  const offset = circumference - (pct / 100) * circumference;
  setTimeout(() => {
    ring.style.strokeDashoffset = offset;
  }, 300);
  // Number count-up
  let count = 0;
  const interval = setInterval(() => {
    count += 1;
    if (pctEl) pctEl.textContent = count + '%';
    if (count >= pct) clearInterval(interval);
  }, 1400 / (pct || 1));
}

/* ── Class Bar Animation ── */
function animateBars() {
  document.querySelectorAll('.class-bar-fill').forEach(el => {
    setTimeout(() => {
      el.style.width = (el.dataset.width || 0) + '%';
    }, 200);
  });
}

/* ── Scroll Reveal ── */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

/* ── Toast ── */
function showToast(msg, type = 'info') {
  const icons = { success:'✅', error:'❌', info:'ℹ️', warning:'⚠️' };
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = 'toast ' + type;
  toast.innerHTML = `<span>${icons[type]||'ℹ️'}</span><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity .3s';
    setTimeout(() => toast.remove(), 350);
  }, 3500);
}

/* ── Run All ── */
window.addEventListener('load', () => {
  animateCounters();
  animateRing();
  animateBars();
  // Welcome toast
  setTimeout(() => showToast('Dashboard loaded successfully 🎓', 'success'), 800);
});
</script>

</body>
</html>