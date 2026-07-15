<?php
include("db.php");

// Total Student
$student_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
$student_data = mysqli_fetch_assoc($student_result);
$total_student = (int)$student_data['total'];

// Total Active Teachers
$teacher_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers WHERE status=1");
$teacher_data = mysqli_fetch_assoc($teacher_result);
$total_teachers = (int)$teacher_data['total'];

// Success Rate
$success_rate = 95;

// Academy Start Year
$academy_start_year = 2020;
$years = date("Y") - $academy_start_year;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concept Academy – Learn Concepts, Achieve Success</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy:    #0B1929;
            --blue:    #1A56DB;
            --gold:    #F59E0B;
            --surface: #F0F5FF;
            --white:   #FFFFFF;
            --text:    #1E293B;
            --muted:   #64748B;
            --border:  #E2E8F0;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--text);
        }

        /* ── HEADER ── */
        header {
            position: fixed; top: 0; width: 100%; z-index: 1000;
            display: flex; justify-content: space-between; align-items: center;
            padding: 13px 6%;
            background: rgba(11,25,41,0.93);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }

        .logo img {
            height: 50px; width: 50px;
            object-fit: cover; border-radius: 50%;
            border: 2px solid var(--gold);
            transition: transform 0.35s;
        }
        .logo:hover img { transform: rotate(6deg) scale(1.08); }

        .logo-text h2 {
            font-family: 'Sora', sans-serif;
            font-size: 19px; font-weight: 800;
            color: var(--white); letter-spacing: 0.5px;
        }
        .logo-text span {
            font-size: 10px; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold);
        }

        /* Hamburger */
        .hamburger {
            display: none; flex-direction: column; gap: 5px;
            background: none; border: none; cursor: pointer; padding: 5px;
        }
        .hamburger span {
            display: block; width: 24px; height: 2px;
            background: var(--white); border-radius: 2px; transition: 0.3s;
        }
        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        nav ul { display: flex; gap: 24px; list-style: none; align-items: center; }

        nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none; font-size: 14px; font-weight: 600;
            position: relative; transition: color 0.25s;
        }
        nav a::after {
            content: ""; position: absolute; left: 0; bottom: -4px;
            width: 0; height: 2px; background: var(--gold); transition: width 0.25s;
        }
        nav a:hover { color: var(--gold); }
        nav a:hover::after { width: 100%; }

        /* ── DROPDOWN ── */
        .dropdown { position: relative; }

        .dropdown > a {
            display: flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.1);
            padding: 7px 16px; border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.2);
            white-space: nowrap; cursor: pointer;
        }
        .dropdown > a:hover,
        .dropdown.open > a {
            background: var(--gold);
            color: var(--navy) !important;
            border-color: var(--gold);
        }
        .dropdown > a::after { display: none !important; }

        /* Desktop: horizontal pill row */
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            display: flex;
            flex-direction: row;        /* side by side on desktop */
            gap: 8px;
            padding: 12px 14px;
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.18);
            border: 1px solid var(--border);
            list-style: none;
            white-space: nowrap;
            min-width: max-content;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.25s, transform 0.25s, visibility 0.25s;
            z-index: 2000;
        }

        /* Arrow notch */
        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -7px; right: 24px;
            width: 14px; height: 14px;
            background: var(--white);
            border-left: 1px solid var(--border);
            border-top: 1px solid var(--border);
            transform: rotate(45deg);
        }

        /* Show on hover (desktop) */
        .dropdown:hover .dropdown-menu,
        .dropdown.open .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu li { list-style: none; }

        .dropdown-menu li a {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 18px;
            border-radius: 50px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text) !important;
            font-size: 13px; font-weight: 700;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, transform 0.2s;
            white-space: nowrap;
        }
        .dropdown-menu li a::after { display: none !important; }
        .dropdown-menu li a i { font-size: 13px; }

        .dropdown-menu li:nth-child(1) a:hover { background: var(--blue); color: #fff !important; border-color: var(--blue); transform: translateY(-2px); }
        .dropdown-menu li:nth-child(2) a:hover { background: #0f766e; color: #fff !important; border-color: #0f766e; transform: translateY(-2px); }
        .dropdown-menu li:nth-child(3) a:hover { background: #7c3aed; color: #fff !important; border-color: #7c3aed; transform: translateY(-2px); }

        .fa-angle-down { transition: transform 0.3s; }
        .dropdown:hover .fa-angle-down,
        .dropdown.open .fa-angle-down { transform: rotate(180deg); }

        /* ── HERO ── */
        .hero {
            height: 100vh; min-height: 600px;
            position: relative; display: flex;
            align-items: center; justify-content: center;
            text-align: center; overflow: hidden;
        }

        .slider, .slide { position: absolute; inset: 0; }
        .slide {
            width: 100%; height: 100%; object-fit: cover;
            opacity: 0; animation: fadeSlider 16s infinite;
        }
        .s1 { animation-delay: 0s; }
        .s2 { animation-delay: 4s; }
        .s3 { animation-delay: 8s; }
        .s4 { animation-delay: 12s; }

        @keyframes fadeSlider {
            0%   { opacity: 0; transform: scale(1); }
            8%   { opacity: 1; }
            25%  { opacity: 1; transform: scale(1.06); }
            33%  { opacity: 0; }
            100% { opacity: 0; }
        }

        .hero::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(11,25,41,0.75) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative; z-index: 2;
            color: var(--white); max-width: 860px;
            padding: 20px 16px;
        }

        #typing {
            font-family: 'Sora', sans-serif;
            font-size: clamp(36px, 7vw, 72px);
            font-weight: 900; letter-spacing: 1px;
            color: var(--white); display: block;
            min-height: 1.2em; margin-bottom: 10px;
        }

        #typing::after {
            content: "|";
            animation: blink 0.8s infinite;
            color: var(--gold);
        }

        @keyframes blink { 50% { opacity: 0; } }

        .hero-sub {
            font-family: 'Sora', sans-serif;
            font-size: clamp(18px, 3vw, 28px);
            color: var(--gold); margin-bottom: 16px; font-weight: 600;
        }

        .hero-desc {
            font-size: clamp(14px, 2vw, 18px);
            color: rgba(255,255,255,0.8);
            line-height: 1.8; margin-bottom: 30px;
        }

        .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

        .btn-primary {
            display: inline-block; padding: 14px 34px;
            background: var(--gold); color: var(--navy);
            font-weight: 700; font-size: 15px;
            text-decoration: none; border-radius: 50px;
            box-shadow: 0 8px 25px rgba(245,158,11,0.4);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .btn-primary:hover { transform: translateY(-4px); box-shadow: 0 14px 35px rgba(245,158,11,0.5); }

        .btn-outline {
            display: inline-block; padding: 13px 34px;
            background: transparent; color: var(--white);
            font-weight: 700; font-size: 15px;
            text-decoration: none; border-radius: 50px;
            border: 2px solid rgba(255,255,255,0.5);
            transition: border-color 0.25s, background 0.25s;
        }
        .btn-outline:hover { border-color: var(--white); background: rgba(255,255,255,0.1); }

        /* ── SECTIONS ── */
        .section { padding: 90px 6%; }

        .section-label {
            text-align: center; margin-bottom: 55px;
        }
        .section-label h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800; color: var(--navy); margin-bottom: 12px;
        }
        .section-label h2::after {
            content: ''; display: block;
            width: 60px; height: 4px;
            background: linear-gradient(90deg, var(--blue), var(--gold));
            border-radius: 4px; margin: 14px auto 0;
        }
        .section-label p { color: var(--muted); font-size: 16px; }

        /* Why Us cards */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .why-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px; padding: 32px 24px;
            text-align: center; position: relative; overflow: hidden;
            transition: transform 0.35s, box-shadow 0.35s;
        }
        .why-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue), var(--gold));
            transform: scaleX(0); transform-origin: left;
            transition: transform 0.35s;
        }
        .why-card:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(26,86,219,0.13); }
        .why-card:hover::before { transform: scaleX(1); }

        .why-card .icon { font-size: 38px; margin-bottom: 14px; display: block; }
        .why-card h3 { font-family: 'Sora', sans-serif; font-size: 17px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .why-card p { color: var(--muted); font-size: 14px; line-height: 1.7; }

        /* Stats */
        .stats-section { background: var(--navy); padding: 80px 6%; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px; text-align: center;
        }

        .stat-item { padding: 20px 10px; }
        .stat-item h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(36px, 5vw, 52px); font-weight: 900;
            color: var(--gold); line-height: 1;
        }
        .stat-item p { color: rgba(255,255,255,0.7); margin-top: 8px; font-size: 15px; font-weight: 500; }

        /* Courses */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .course-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px; padding: 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .course-card:hover { transform: translateY(-7px); box-shadow: 0 20px 50px rgba(26,86,219,0.12); }
        .course-card .c-icon { font-size: 40px; margin-bottom: 14px; display: block; }
        .course-card h3 { font-family: 'Sora', sans-serif; font-size: 20px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
        .course-card p { color: var(--muted); font-size: 14px; }
        .course-card a {
            display: inline-block; margin-top: 18px;
            padding: 10px 26px;
            background: var(--navy); color: var(--white);
            font-size: 13px; font-weight: 700;
            text-decoration: none; border-radius: 50px;
            transition: background 0.25s;
        }
        .course-card a:hover { background: var(--blue); }

        /* Faculty */
        .faculty-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .faculty-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px; padding: 32px 24px;
            text-align: center;
            transition: transform 0.35s, box-shadow 0.35s;
        }
        .faculty-card:hover { transform: translateY(-7px); box-shadow: 0 20px 50px rgba(26,86,219,0.12); }
        .faculty-card .avatar { font-size: 50px; display: block; margin-bottom: 14px; }
        .faculty-card h3 { font-family: 'Sora', sans-serif; font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        .faculty-card .subject { color: var(--blue); font-weight: 600; font-size: 14px; margin-bottom: 4px; }
        .faculty-card .exp { color: var(--muted); font-size: 13px; }

        /* About */
        .about-box {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px; padding: 50px 40px;
            text-align: center; max-width: 820px; margin: 0 auto;
        }
        .about-box p { color: var(--muted); font-size: 16px; line-height: 1.9; }

        /* Testimonials */
        .review-slider { max-width: 740px; margin: 0 auto; position: relative; overflow: hidden; }

        .review {
            display: none;
            background: var(--white); border: 1px solid var(--border);
            padding: 44px 40px; border-radius: 20px; text-align: center;
        }
        .review.active { display: block; animation: slideLeft 0.7s ease; }
        .stars { color: var(--gold); font-size: 22px; margin-bottom: 16px; }
        .review blockquote { font-size: 16px; line-height: 1.85; color: var(--muted); font-style: italic; margin-bottom: 18px; }
        .review cite { font-size: 15px; font-weight: 700; color: var(--navy); font-style: normal; }

        @keyframes slideLeft {
            from { opacity: 0; transform: translateX(80px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* CTA banner */
        .cta-section {
            background: linear-gradient(135deg, var(--blue) 0%, #1e3a8a 100%);
            padding: 80px 6%; text-align: center;
        }
        .cta-section h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(26px, 4vw, 42px); font-weight: 800;
            color: var(--white); margin-bottom: 12px;
        }
        .cta-section p { color: rgba(255,255,255,0.75); font-size: 16px; margin-bottom: 28px; }

        /* Contact */
        .contact-box {
            max-width: 700px; margin: 0 auto;
            background: var(--white); border: 1px solid var(--border);
            padding: 50px 40px; border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.06);
        }
        .contact-item {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 16px 0; border-bottom: 1px solid var(--border);
        }
        .contact-item:last-child { border: none; }
        .contact-item .ci { font-size: 22px; flex-shrink: 0; margin-top: 2px; }
        .contact-item p { font-size: 15px; color: var(--text); font-weight: 500; }
        .contact-item small { color: var(--muted); font-size: 13px; }

        /* Footer */
        footer { background: var(--navy); color: rgba(255,255,255,0.75); padding: 55px 6% 24px; }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px; padding-bottom: 40px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .footer-brand h3 { font-family: 'Sora', sans-serif; font-size: 20px; font-weight: 800; color: var(--white); margin-bottom: 8px; }
        .footer-brand p { font-size: 14px; }

        .footer-col h4 {
            font-size: 13px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--gold); margin-bottom: 16px;
        }
        .footer-col a, .footer-col p {
            display: block; color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 14px; margin-bottom: 10px; transition: color 0.2s;
        }
        .footer-col a:hover { color: var(--gold); }

        .footer-bottom { text-align: center; padding-top: 24px; font-size: 13px; color: rgba(255,255,255,0.4); }

        /* WhatsApp + Back To Top */
        .fab-group { position: fixed; right: 22px; bottom: 22px; z-index: 999; display: flex; flex-direction: column; gap: 12px; align-items: flex-end; }

        .whatsapp-btn {
            width: 56px; height: 56px;
            background: #25D366; color: var(--white);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 26px; text-decoration: none;
            box-shadow: 0 8px 25px rgba(37,211,102,0.4);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .whatsapp-btn:hover { transform: translateY(-4px); box-shadow: 0 14px 35px rgba(37,211,102,0.5); }

        #backToTop {
            width: 48px; height: 48px;
            background: var(--blue); color: var(--white);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 18px; text-decoration: none;
            box-shadow: 0 8px 25px rgba(26,86,219,0.35);
            opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s, transform 0.25s;
        }
        #backToTop.show { opacity: 1; visibility: visible; }
        #backToTop:hover { transform: translateY(-4px); }

        /* Reveal animation */
        .reveal { opacity: 0; transform: translateY(40px); transition: opacity 0.7s ease, transform 0.7s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { opacity: 0; animation: fadeUp 0.8s ease forwards; }
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.5s; }
        .delay-3 { animation-delay: 0.8s; }
        .delay-4 { animation-delay: 1.1s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .why-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .courses-grid { grid-template-columns: repeat(2, 1fr); }
            .faculty-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 640px) {
            header { flex-wrap: wrap; padding: 13px 5%; gap: 0; }
            .hamburger { display: flex; }

            nav { width: 100%; max-height: 0; overflow: hidden; transition: max-height 0.35s ease; }
            nav.open { max-height: 400px; }

            nav ul { flex-direction: column; gap: 0; padding: 10px 0 16px; }
            nav ul li a { display: block; padding: 11px 0; border-bottom: 1px solid rgba(255,255,255,0.07); }
            nav ul .dropdown { width: 100%; }

            /* Mobile Login button - full width */
            .dropdown > a {
                border-radius: 8px !important;
                width: 100% !important;
                justify-content: space-between !important;
                padding: 11px 0 !important;
                background: transparent !important;
                border: none !important;
                border-bottom: 1px solid rgba(255,255,255,0.07) !important;
                border-radius: 0 !important;
                color: rgba(255,255,255,0.85) !important;
            }

            /* Mobile dropdown: vertical list, hidden by default */
            .dropdown-menu {
                position: static !important;
                flex-direction: column !important;
                gap: 6px !important;
                opacity: 1 !important;
                visibility: visible !important;
                transform: none !important;
                box-shadow: none !important;
                border: none !important;
                background: transparent !important;
                border-radius: 0 !important;
                padding: 8px 0 8px 10px !important;
                display: none !important;
                min-width: unset !important;
                white-space: normal !important;
            }
            .dropdown-menu::before { display: none !important; }

            /* Show when .open class added by JS */
            .dropdown.open .dropdown-menu { display: flex !important; }

            .dropdown-menu li a {
                background: rgba(255,255,255,0.08) !important;
                border: 1px solid rgba(255,255,255,0.15) !important;
                color: rgba(255,255,255,0.9) !important;
                border-radius: 8px !important;
                padding: 10px 14px !important;
                font-size: 13px !important;
                transform: none !important;
            }
            .dropdown-menu li a i { color: rgba(255,255,255,0.7) !important; }

            .hero-desc br { display: none; }

            .section { padding: 60px 5%; }
            .stats-section { padding: 60px 5%; }

            .why-grid, .courses-grid, .faculty-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }

            .about-box, .contact-box { padding: 30px 20px; }
            .cta-section { padding: 60px 5%; }
            .footer-grid { grid-template-columns: 1fr; gap: 24px; }
            footer { padding: 45px 5% 20px; }
        }
        .teacher-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #1A56DB;
    margin-bottom:15px;
}

.social{
    margin-top:15px;
}

.social a{
    width:38px;
    height:38px;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    background:#1A56DB;
    color:#fff;
    text-decoration:none;
    margin:0 5px;
    transition:.3s;
}

.social a:hover{
    background:#0B1929;
    transform:translateY(-3px);
}
    </style>
</head>

<body>

<!-- ── HEADER ── -->
<header>
    <a href="#" class="logo">
        <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">
        <div class="logo-text">
            <h2>CONCEPT ACADEMY</h2>
            <span>Learn Concepts, Achieve Success</span>
        </div>
    </a>

    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
    </button>

    <nav id="main-nav">
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="whyud.php">Why Us</a></li>
            <li><a href="course.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="cont.php">Contact</a></li>
            <li class="dropdown" id="loginDropdown">
                <a href="#">Login <i class="fa-solid fa-angle-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="adminlogin.php"><i class="fa-solid fa-shield-halved"></i> Super Admin</a></li>
                    <li><a href="teacherlogin.php"><i class="fa-solid fa-chalkboard-teacher"></i> Teacher</a></li>
                    <li><a href="studentlogin.php"><i class="fa-solid fa-user-graduate"></i> Student</a></li>
                </ul>
            </li>
        </ul>
    </nav>
</header>

<!-- ── HERO ── -->
<section class="hero">
    <div class="slider">
        <img src="./Image/IMG/cpic1.jpeg" class="slide s1" alt="">
        <img src="./Image/IMG/cimg2.jpeg" class="slide s2" alt="">
        <img src="./Image/IMG/cimg3.jpeg" class="slide s3" alt="">
        <img src="./Image/IMG/cimg4.jpeg" class="slide s4" alt="">
    </div>

    <div class="hero-content">
        <span id="typing"></span>
        <p class="hero-sub fade-up delay-1">Learn Concepts, Achieve Success</p>
        <p class="hero-desc fade-up delay-2">
            Admissions Open 2026–27 &nbsp;|&nbsp; Classes 6th to 12th<br>
            Expert Faculty &nbsp;|&nbsp; Weekly Tests &nbsp;|&nbsp; Complete Study Material
        </p>
        <div class="hero-btns fade-up delay-3">
            <a href="enrollnow.php" class="btn-primary">Enroll Now →</a>
            <a href="#contact" class="btn-outline">Contact Us</a>
        </div>
    </div>
</section>

<!-- ── WHY US ── -->
<section class="section" id="why">
    <div class="section-label reveal">
        <h2>Why Choose Us?</h2>
        <p>Four pillars that make Concept Academy stand apart</p>
    </div>
    <div class="why-grid">
        <div class="why-card reveal">
            <span class="icon">👨‍🏫</span>
            <h3>Expert Teachers</h3>
            <p>Highly qualified faculty dedicated to building strong concepts and guiding every student.</p>
        </div>
        <div class="why-card reveal">
            <span class="icon">📚</span>
            <h3>Quality Study Material</h3>
            <p>Comprehensive notes, practice papers, and exam-oriented resources for thorough preparation.</p>
        </div>
        <div class="why-card reveal">
            <span class="icon">📝</span>
            <h3>Weekly Tests</h3>
            <p>Regular assessments to track progress, identify weak areas, and improve performance.</p>
        </div>
        <div class="why-card reveal">
            <span class="icon">🏆</span>
            <h3>Best Results</h3>
            <p>Consistent academic excellence with a 95% success rate across all batches.</p>
        </div>
    </div>
</section>

<!-- ── STATS ── -->
 
<section class="stats-section">
    <div class="stats-grid">

        <div class="stat-item reveal">
            <h2 class="counter"
                data-target="<?php echo $total_student; ?>"
                data-symbol="+">0</h2>
            <p>Student Guided</p>
        </div>

        <div class="stat-item reveal">
            <h2 class="counter"
                data-target="<?php echo $total_teachers; ?>"
                data-symbol="+">0</h2>
            <p>Expert Faculty</p>
        </div>

        <div class="stat-item reveal">
            <h2 class="counter"
                data-target="<?php echo $success_rate; ?>"
                data-symbol="%">0</h2>
            <p>Success Rate</p>
        </div>

        <div class="stat-item reveal">
            <h2 class="counter"
                data-target="<?php echo $years; ?>"
                data-symbol="+">0</h2>
            <p>Years of Excellence</p>
        </div>

    </div>
</section>

<!-- ── COURSES ── -->
<section class="section" id="courses">
    <div class="section-label reveal">
        <h2>Our Courses</h2>
        <p>Structured batches for every class and stream</p>
    </div>
    <div class="courses-grid">
        <div class="course-card reveal">
            <span class="c-icon">📖</span>
            <h3>Class 6 – 8</h3>
            <p>Foundation building with Maths, Science, English & Social Science.</p>
            <a href="course.php">View Details →</a>
        </div>
        <div class="course-card reveal">
            <span class="c-icon">🔬</span>
            <h3>Class 9 – 10</h3>
            <p>Board-focused preparation with regular tests and performance tracking.</p>
            <a href="course.php">View Details →</a>
        </div>
        <div class="course-card reveal">
            <span class="c-icon">🎓</span>
            <h3>Class 11 – 12</h3>
            <p>Science & Arts streams with complete board exam guidance.</p>
            <a href="course.php">View Details →</a>
        </div>
    </div>
</section>

<!-- ── FACULTY ── -->
<section class="section" id="faculty" style="background:#fff;padding-top:0;">

    <div class="section-label reveal">
        <h2>Meet Our Faculty</h2>
        <p>Experienced educators committed to your success</p>
    </div>

    <div class="faculty-grid">

        <?php

        $query = mysqli_query($conn,"SELECT * FROM teachers WHERE status=1 ORDER BY id DESC");

        while($row = mysqli_fetch_assoc($query))
        {
        ?>

        <div class="faculty-card reveal">

            <?php if(!empty($row['photo'])) { ?>

                <img src="uploads/teachers/<?php echo $row['photo']; ?>" class="teacher-photo" alt="<?php echo $row['teacher_name']; ?>">

            <?php } else { ?>

                <span class="avatar">👨‍🏫</span>

            <?php } ?>

            <h3><?php echo $row['teacher_name']; ?></h3>

            <p class="subject">
                <?php echo $row['subject']; ?>
            </p>

            <p class="exp">
                <?php echo $row['qualification']; ?>
            </p>

            <p class="exp">
                <?php echo $row['experience']; ?>
            </p>

            <?php if(!empty($row['description'])) { ?>
            <p style="margin-top:10px;color:#64748B;font-size:14px;">
                <?php echo $row['description']; ?>
            </p>
            <?php 
            } 
            ?>
        </div>

        <?php
        }
        ?>

    </div>

</section>

<!-- ── ABOUT ── -->
<section class="section" id="about">
    <div class="section-label reveal">
        <h2>About Us</h2>
    </div>
    <div class="about-box reveal">
        <p>
            CONCEPT ACADEMY is dedicated to helping student from Class 6 to 12 build
            strong academic foundations. Through expert teaching, structured study material,
            weekly tests, and personal attention, we guide every student toward academic
            excellence and confident board exam performance.
        </p>
    </div>
</section>

<!-- ── TESTIMONIALS ── -->
<section class="section" id="reviews" style="background: var(--surface);">
    <div class="section-label reveal">
        <h2>Student Testimonials</h2>
        <p>What our students say about us</p>
    </div>
    <div class="review-slider">
        <div class="review active">
            <div class="stars">★★★★★</div>
            <blockquote>"The teachers explain every concept clearly. Weekly tests helped me score 92% in boards."</blockquote>
            <cite>— Aman Kumar</cite>
        </div>
        <div class="review">
            <div class="stars">★★★★★</div>
            <blockquote>"Best coaching institute in the area. Personal attention from teachers is excellent."</blockquote>
            <cite>— Priya Singh</cite>
        </div>
        <div class="review">
            <div class="stars">★★★★★</div>
            <blockquote>"Excellent teachers and a friendly learning environment. Highly recommended!"</blockquote>
            <cite>— Rahul Kumar</cite>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="cta-section">
    <h2>Admissions Open for 2026–27</h2>
    <p>Limited seats available. Enroll today and start your journey to excellence.</p>
    <a href="enrollnow.php" class="btn-primary">Apply Now →</a>
</section>

<!-- ── CONTACT ── -->
<section class="section" id="contact">
    <div class="section-label reveal">
        <h2>Contact Us</h2>
        <p>We're happy to help — reach out anytime</p>
    </div>
    <div class="contact-box reveal">
        <div class="contact-item">
            <span class="ci">📍</span>
            <div>
                <p>Rajnagar – Jugsalai Rd, Muriapara, Jharkhand</p>
                <small>Visit us at our campus</small>
            </div>
        </div>
        <div class="contact-item">
            <span class="ci">📞</span>
            <div>
                <p>+91 6203293204</p>
                <small>Mon–fri, 6am – 6pm</small><br>
                <small>sat: 6am – 4pm</small><br>
                <small>Sunday: Closed</small>
            </div>
        </div>
        <div class="contact-item">
            <span class="ci">📧</span>
            <div>
                <p>conceptacademyrajnagar@gmail.com</p>
                <small>We reply within 24 hours</small>
            </div>
        </div>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <h3>CONCEPT ACADEMY</h3>
            <p>Learn Concepts, Achieve Success</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="#">Home</a>
            <a href="course.php">Courses</a>
            <a href="whyud.php">Why Us</a>
            <a href="about.php">About</a>
            <a href="cont.php">Contact</a>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <p>📞 +91 6203293204</p>
            <p>📧 conceptacademyrajnagar@gmail.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        © 2026 CONCEPT ACADEMY | All Rights Reserved
    </div>
</footer>

<!-- ── FLOATING BUTTONS ── -->
<div class="fab-group">
    <a href="https://wa.me/916203293204" target="_blank" class="whatsapp-btn" aria-label="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <a href="#" id="backToTop" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </a>
</div>

<script>
    /* ── Hamburger ── */
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('main-nav');
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        nav.classList.toggle('open');
    });

    /* ── Login Dropdown ──
       Desktop: CSS :hover handles it (no JS needed)
       Mobile:  tap the Login link to toggle .open class
    ── */
    const loginDropdown = document.getElementById('loginDropdown');
    const loginToggle   = loginDropdown.querySelector('a');

    loginToggle.addEventListener('click', (e) => {
        // Only intercept on mobile (hamburger is visible)
        if (window.getComputedStyle(hamburger).display !== 'none') {
            e.preventDefault();
            loginDropdown.classList.toggle('open');
        }
        // On desktop: let the click pass through (href="#" is harmless)
        // hover CSS handles the dropdown display
    });

    /* ── Typing Effect ── */
    const text = "CONCEPT ACADEMY";
    const typingEl = document.getElementById("typing");
    let idx = 0;

    function typeText() {
        if (idx < text.length) {
            typingEl.textContent += text[idx++];
            setTimeout(typeText, 120);
        } else {
            setTimeout(() => { typingEl.textContent = ""; idx = 0; typeText(); }, 2800);
        }
    }
    typeText();

    /* ── Review Slider ── */
    const reviews = document.querySelectorAll(".review");
    let rIdx = 0;
    if (reviews.length) {
        setInterval(() => {
            reviews[rIdx].classList.remove("active");
            rIdx = (rIdx + 1) % reviews.length;
            reviews[rIdx].classList.add("active");
        }, 4000);
    }

    /* ── Counter Animation ── */
    const counters = document.querySelectorAll(".counter");
    const cObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = +el.dataset.target;
            const symbol = el.dataset.symbol;
            let count = 0;
            const step = target / 80;
            const update = () => {
                count = Math.min(count + step, target);
                el.textContent = Math.ceil(count) + (count >= target ? symbol : "");
                if (count < target) requestAnimationFrame(update);
            };
            update();
            cObserver.unobserve(el);
        });
    }, { threshold: 0.5 });
    counters.forEach(c => cObserver.observe(c));

    /* ── Scroll Reveal ── */
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    /* ── Back To Top ── */
    const backToTop = document.getElementById("backToTop");
    window.addEventListener("scroll", () => {
        backToTop.classList.toggle("show", window.scrollY > 350);
    });
    backToTop.addEventListener("click", e => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
</script>

</body>
</html>