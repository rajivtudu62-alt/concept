<?php
session_start();
include("db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Courses – Concept Academy</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy:    #0B1929;
            --blue:    #1A56DB;
            --blue-lt: #3B82F6;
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
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 6%;
            background: rgba(11, 25, 41, 0.93);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo img {
            height: 52px; width: 52px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--gold);
            transition: transform 0.3s;
        }

        .logo:hover img { transform: rotate(5deg) scale(1.07); }

        .logo-text h2 {
            font-family: 'Sora', sans-serif;
            font-size: 20px; font-weight: 800;
            color: var(--white);
            letter-spacing: 0.5px;
        }

        .logo-text span {
            font-size: 10px; font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none; border: none;
            cursor: pointer; padding: 5px;
        }

        .hamburger span {
            display: block;
            width: 24px; height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: 0.3s;
        }

        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        nav ul {
            display: flex; gap: 28px;
            list-style: none;
        }

        nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 14px; font-weight: 600;
            position: relative;
            transition: color 0.25s;
        }

        nav a::after {
            content: "";
            position: absolute;
            left: 0; bottom: -4px;
            width: 0; height: 2px;
            background: var(--gold);
            transition: width 0.25s;
        }

        nav a:hover { color: var(--gold); }
        nav a:hover::after { width: 100%; }

        /* ── HERO ── */
        .hero {
            text-align: center;
            padding: 90px 6% 70px;
            background: linear-gradient(160deg, #0B1929 0%, #1a2e4a 55%, #0f2a50 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 40% 40%, rgba(26,86,219,0.3) 0%, transparent 65%);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(245,158,11,0.15);
            border: 1px solid rgba(245,158,11,0.4);
            color: var(--gold);
            font-size: 12px; font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(30px, 5vw, 52px);
            font-weight: 800;
            color: var(--white);
            line-height: 1.15;
            max-width: 700px;
            margin: 0 auto 18px;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--gold);
        }

        .hero p {
            max-width: 580px;
            margin: 0 auto;
            color: rgba(255,255,255,0.65);
            font-size: 16px;
        }

        /* ── SECTION ── */
        .section {
            padding: 80px 6%;
        }

        .section-label {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-label h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(24px, 3.5vw, 36px);
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .section-label p {
            color: var(--muted);
            max-width: 540px;
            margin: 0 auto;
            font-size: 15px;
        }

        /* ── COURSE CARDS ── */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .course-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            display: flex;
            flex-direction: column;
        }

        .course-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 22px 55px rgba(26,86,219,0.13);
        }

        /* accent top bar color per card */
        .course-card:nth-child(1) .card-top { background: linear-gradient(135deg, #1A56DB, #2563eb); }
        .course-card:nth-child(2) .card-top { background: linear-gradient(135deg, #0f766e, #14b8a6); }
        .course-card:nth-child(3) .card-top { background: linear-gradient(135deg, #7c3aed, #a855f7); }
        .course-card:nth-child(4) .card-top { background: linear-gradient(135deg, #b45309, #f59e0b); }

        .card-top {
            padding: 28px 28px 22px;
            color: var(--white);
            position: relative;
        }

        .card-top .tag {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0.75;
            margin-bottom: 8px;
        }

        .card-top h3 {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }

        .card-top .emoji {
            position: absolute;
            right: 24px; top: 22px;
            font-size: 38px;
            opacity: 0.25;
        }

        .card-body {
            padding: 24px 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .subject-list {
            list-style: none;
            margin-bottom: 24px;
            flex: 1;
        }

        .subject-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
        }

        .subject-list li:last-child { border: none; }

        .subject-list li::before {
            content: "✓";
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px; height: 20px;
            background: #DCFCE7;
            color: #16a34a;
            font-size: 11px;
            font-weight: 800;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .enroll-btn {
            display: block;
            text-align: center;
            background: var(--navy);
            color: var(--white);
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: background 0.25s, transform 0.2s;
        }

        .enroll-btn:hover {
            background: var(--blue);
            transform: scale(1.02);
        }

        /* ── ADMISSION BANNER ── */
        .admission-wrap {
            margin: 0 6% 80px;
        }

        .admission-banner {
            background: linear-gradient(135deg, var(--navy) 0%, #1e3a5f 100%);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .admission-banner::before {
            content: "2026";
            font-family: 'Sora', sans-serif;
            font-size: 160px;
            font-weight: 900;
            color: rgba(255,255,255,0.03);
            position: absolute;
            top: -20px; right: -10px;
            line-height: 1;
        }

        .admission-banner .badge {
            display: inline-block;
            background: rgba(245,158,11,0.2);
            border: 1px solid rgba(245,158,11,0.45);
            color: var(--gold);
            font-size: 12px; font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 5px 16px;
            border-radius: 50px;
            margin-bottom: 18px;
        }

        .admission-banner h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(24px, 4vw, 38px);
            font-weight: 800;
            color: var(--white);
            margin-bottom: 12px;
        }

        .admission-banner p {
            color: rgba(255,255,255,0.7);
            font-size: 16px;
            margin-bottom: 30px;
        }

        .btn-gold {
            display: inline-block;
            padding: 15px 40px;
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            border-radius: 50px;
            transition: transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 4px 20px rgba(245,158,11,0.4);
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(245,158,11,0.5);
        }

        /* ── FOOTER ── */
        footer {
            background: var(--navy);
            color: rgba(255,255,255,0.75);
            padding: 55px 6% 24px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .footer-brand h3 {
            font-family: 'Sora', sans-serif;
            font-size: 20px; font-weight: 800;
            color: var(--white);
            margin-bottom: 8px;
        }

        .footer-brand p { font-size: 14px; }

        .footer-col h4 {
            font-size: 13px; font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold);
            margin-bottom: 16px;
        }

        .footer-col a, .footer-col p {
            display: block;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
            transition: color 0.2s;
        }

        .footer-col a:hover { color: var(--gold); }

        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up { opacity: 0; animation: fadeUp 0.7s ease forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.35s; }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .course-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 640px) {
            header {
                flex-wrap: wrap;
                padding: 14px 5%;
                gap: 0;
            }

            .hamburger { display: flex; }

            nav {
                width: 100%;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.35s ease;
            }

            nav.open { max-height: 300px; }

            nav ul {
                flex-direction: column;
                gap: 0;
                padding: 10px 0 16px;
            }

            nav ul li a {
                display: block;
                padding: 10px 0;
                border-bottom: 1px solid rgba(255,255,255,0.07);
            }

            .hero { padding: 60px 5% 50px; }

            .section { padding: 60px 5%; }

            .course-grid {
                grid-template-columns: 1fr;
            }

            .admission-wrap { margin: 0 5% 60px; }

            .admission-banner { padding: 40px 24px; }

            .footer-grid { grid-template-columns: 1fr; gap: 24px; }

            footer { padding: 45px 5% 20px; }
        }
    </style>
</head>

<body>

<!-- ── HEADER ── -->
<header>
    <a href="conceptACDEMY.php" class="logo">
        <img src="./Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo">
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
            <li><a href="conceptACDEMY.php">Home</a></li>
            <li><a href="whyud.php">Why Us</a></li>
            <li><a href="course.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="cont.php">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- ── HERO ── -->
<section class="hero">
    <p class="hero-badge fade-up delay-1">Our Courses</p>
    <h1 class="fade-up delay-2">Quality Education for <em>Every Student</em></h1>
    <p class="fade-up delay-3">
        Class 6 to 12, Science & Arts streams — comprehensive coaching
        with weekly tests, doubt sessions, and board exam preparation.
    </p>
</section>

<!-- ── COURSES ── -->
<section class="section">
    <div class="section-label reveal">
        <h2>Choose Your Course</h2>
        <p>Structured batches designed for academic excellence and board success</p>
    </div>

    <div class="course-grid">

        <div class="course-card reveal">
            <div class="card-top">
                <div class="tag">Foundation</div>
                <h3>Class 6 – 10</h3>
                <span class="emoji">📖</span>
            </div>
            <div class="card-body">
                <ul class="subject-list">
                    <li>Mathematics</li>
                    <li>Science</li>
                    <li>English</li>
                    <li>Social Science</li>
                    <li>Weekly Tests</li>
                    <li>Doubt Solving Sessions</li>
                </ul>
                <a href="enrollnow.php" class="enroll-btn">Enroll Now →</a>
            </div>
        </div>

        <div class="course-card reveal">
            <div class="card-top">
                <div class="tag">Senior Science</div>
                <h3>Class 11 – 12 Science</h3>
                <span class="emoji">🔬</span>
            </div>
            <div class="card-body">
                <ul class="subject-list">
                    <li>Physics</li>
                    <li>Chemistry</li>
                    <li>Mathematics</li>
                    <li>Board Preparation</li>
                    <li>Regular Test Series</li>
                </ul>
                <a href="enrollnow.php" class="enroll-btn">Enroll Now →</a>
            </div>
        </div>

        <div class="course-card reveal">
            <div class="card-top">
                <div class="tag">Special Batch</div>
                <h3>Board Exam Preparation</h3>
                <span class="emoji">🏆</span>
            </div>
            <div class="card-body">
                <ul class="subject-list">
                    <li>Special Board Batches</li>
                    <li>Previous Year Papers</li>
                    <li>Model Test Series</li>
                    <li>Revision Classes</li>
                    <li>Answer Writing Practice</li>
                    <li>Performance Analysis</li>
                </ul>
                <a href="enrollnow.php" class="enroll-btn">Join Batch →</a>
            </div>
        </div>

    </div>
</section>

<!-- ── ADMISSION BANNER ── -->
<div class="admission-wrap">
    <div class="admission-banner reveal">
        <div class="badge">Admissions Open</div>
        <h2>2026–27 Batches Starting Soon</h2>
        <p>Limited seats available. Secure your spot today for better results.</p>
        <a href="enrollnow.php" class="btn-gold">Apply for Admission →</a>
    </div>
</div>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <h3>CONCEPT ACADEMY</h3>
            <p>Learn Concepts, Achieve Success</p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="conceptACDEMY.php">Home</a>
            <a href="course.php">Courses</a>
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

<script>
    /* Hamburger */
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('main-nav');
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        nav.classList.toggle('open');
    });

    /* Reveal on scroll */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

</body>
</html>