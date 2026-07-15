<?php
session_start();
include("db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Total Students
$total_students = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_students = (int)$row['total'];
} else {
    error_log("Students query failed: " . mysqli_error($conn));
}

// Total Active Teachers
$total_teachers = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers WHERE status=1");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_teachers = (int)$row['total'];
} else {
    error_log("Teachers query failed: " . mysqli_error($conn));
}

// Total Tests
$total_tests = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tests");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_tests = (int)$row['total'];
} else {
    error_log("Tests query failed: " . mysqli_error($conn));
}

// Success Rate
$success_rate = 95;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Why Choose Us – Concept Academy</title>

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy:    #0B1929;
            --blue:    #1A56DB;
            --blue-lt: #3B82F6;
            --gold:    #F59E0B;
            --gold-lt: #FDE68A;
            --surface: #F0F5FF;
            --white:   #FFFFFF;
            --text:    #1E293B;
            --muted:   #64748B;
            --card-bg: #FFFFFF;
            --border:  #E2E8F0;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--text);
            line-height: 1.6;
        }

        /* ── HEADER ─────────────────────────────── */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 6%;
            background: rgba(11, 25, 41, 0.92);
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
            height: 52px;
            width: 52px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--gold);
        }

        .logo-text h2 {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--white);
            letter-spacing: 0.5px;
        }

        .logo-text span {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
            background: none;
            border: none;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: 0.3s;
        }

        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        nav ul {
            display: flex;
            gap: 28px;
            list-style: none;
        }

        nav a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            position: relative;
            transition: color 0.25s;
        }

        nav a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.25s;
        }

        nav a:hover { color: var(--gold); }
        nav a:hover::after { width: 100%; }

        /* ── HERO ─────────────────────────────────── */
        .hero {
            text-align: center;
            padding: 90px 6% 70px;
            background: linear-gradient(160deg, #0B1929 0%, #1a2e4a 55%, #0f2a50 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 60% 40%, rgba(26,86,219,0.35) 0%, transparent 65%);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(245,158,11,0.15);
            border: 1px solid rgba(245,158,11,0.4);
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(32px, 5vw, 56px);
            font-weight: 800;
            color: var(--white);
            line-height: 1.15;
            max-width: 780px;
            margin: 0 auto 20px;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--gold);
        }

        .hero p {
            max-width: 600px;
            margin: 0 auto;
            color: rgba(255,255,255,0.65);
            font-size: 16px;
        }

        /* ── FEATURES GRID ─────────────────────────── */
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
            max-width: 550px;
            margin: 0 auto;
            font-size: 15px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .card::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue), var(--gold));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.35s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(26,86,219,0.12);
        }

        .card:hover::after { transform: scaleX(1); }

        .card-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-family: 'Sora', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.75;
        }

        /* ── STATS ─────────────────────────────────── */
        .stats-wrap {
            background: var(--navy);
            border-radius: 20px;
            padding: 55px 50px;
            margin: 0 6% 80px;
            position: relative;
            overflow: hidden;
        }

        .stats-wrap::before {
            content: "";
            position: absolute;
            top: -60px; right: -60px;
            width: 250px; height: 250px;
            background: rgba(26,86,219,0.2);
            border-radius: 50%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            text-align: center;
        }

        .stat-item {
            padding: 20px 10px;
        }

        .stat-item h2 {
            font-family: 'Sora', sans-serif;
            font-size: 44px;
            font-weight: 800;
            color: var(--gold);
            line-height: 1;
        }

        .stat-item p {
            color: rgba(255,255,255,0.7);
            margin-top: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.1);
        }

        /* ── FAQ ─────────────────────────────────── */
        .faq-wrap {
            padding: 0 6% 80px;
        }

        .faq-wrap .section-label { margin-bottom: 36px; }

        .faq-list {
            max-width: 760px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .faq-item {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .faq-btn {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 20px 24px;
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            transition: color 0.2s;
        }

        .faq-btn:hover { color: var(--blue); }

        .faq-btn .arrow {
            font-size: 18px;
            transition: transform 0.3s;
            flex-shrink: 0;
        }

        .faq-item.open .faq-btn { color: var(--blue); }
        .faq-item.open .arrow { transform: rotate(45deg); }

        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease, padding 0.35s;
            padding: 0 24px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.75;
        }

        .faq-item.open .faq-content {
            max-height: 200px;
            padding: 0 24px 20px;
        }

        /* ── CTA ─────────────────────────────────── */
        .cta-wrap {
            margin: 0 6% 80px;
            background: linear-gradient(135deg, var(--blue) 0%, #1e3a8a 100%);
            border-radius: 20px;
            padding: 70px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-wrap::before {
            content: "✦";
            font-size: 200px;
            color: rgba(255,255,255,0.03);
            position: absolute;
            top: -50px;
            right: -20px;
            font-family: serif;
            line-height: 1;
        }

        .cta-wrap h2 {
            font-family: 'Sora', sans-serif;
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 800;
            color: var(--white);
            margin-bottom: 14px;
        }

        .cta-wrap p {
            color: rgba(255,255,255,0.75);
            max-width: 560px;
            margin: 0 auto 32px;
            font-size: 16px;
        }

        .btn-primary {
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

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(245,158,11,0.5);
        }

        /* ── FOOTER ─────────────────────────────── */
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
            font-size: 20px;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 8px;
        }

        .footer-brand p { font-size: 14px; }

        .footer-col h4 {
            font-size: 13px;
            font-weight: 700;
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

        /* ── ANIMATIONS ─────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up {
            opacity: 0;
            animation: fadeUp 0.7s ease forwards;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.35s; }
        .delay-4 { animation-delay: 0.5s; }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── RESPONSIVE ──────────────────────────── */
        @media (max-width: 900px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-divider { display: none; }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 640px) {
            header {
                flex-wrap: wrap;
                gap: 0;
                padding: 14px 5%;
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

            .features {
                grid-template-columns: 1fr;
            }

            .stats-wrap {
                margin: 0 5% 60px;
                padding: 35px 25px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }

            .stat-item h2 { font-size: 34px; }

            .faq-wrap { padding: 0 5% 60px; }

            .cta-wrap {
                margin: 0 5% 60px;
                padding: 50px 24px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            footer { padding: 45px 5% 20px; }
        }
    </style>
</head>

<body>

<!-- ── HEADER ──────────────────────────────── -->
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

<!-- ── HERO ────────────────────────────────── -->
<section class="hero">
    <p class="hero-badge fade-up delay-1">Why Choose Us</p>
    <h1 class="fade-up delay-2">Your Success Is Our <em>Top Priority</em></h1>
    <p class="fade-up delay-3">
        Expert teachers, quality study material, regular assessments,
        and full student support — everything you need to excel academically.
    </p>
</section>

<!-- ── FEATURES ────────────────────────────── -->
<section class="section">
    <div class="section-label reveal">
        <h2>What Makes Us Different</h2>
        <p>Six pillars that define the Concept Academy experience</p>
    </div>

    <div class="features">
        <div class="card reveal">
            <div class="card-icon">🎓</div>
            <h3>Experienced & Expert Teachers</h3>
            <p>Highly qualified faculty dedicated to building strong concepts and guiding students toward academic excellence.</p>
        </div>

        <div class="card reveal">
            <div class="card-icon">📚</div>
            <h3>High-Quality Study Material</h3>
            <p>Comprehensive notes, assignments, practice papers, and exam-oriented resources designed for thorough preparation.</p>
        </div>

        <div class="card reveal">
            <div class="card-icon">📝</div>
            <h3>Weekly Tests & Analysis</h3>
            <p>Regular tests to evaluate progress, identify weak areas, and improve performance through detailed feedback.</p>
        </div>

        <div class="card reveal">
            <div class="card-icon">💬</div>
            <h3>Daily Doubt Support</h3>
            <p>Clear doubts during class or get extra help anytime on WhatsApp — we're always there for you.</p>
        </div>

        <div class="card reveal">
            <div class="card-icon">🕒</div>
            <h3>Flexible Batch Timings</h3>
            <p>Multiple batches available so every student can learn at the time that suits them best.</p>
        </div>

        <div class="card reveal">
            <div class="card-icon">💰</div>
            <h3>Affordable Fees</h3>
            <p>Quality education at a budget-friendly fee structure — because great learning shouldn't be out of reach.</p>
        </div>
    </div>
</section>

<!-- ── STATS ────────────────────────────────── -->
<div class="stats-wrap reveal">
    <div class="stats-grid">
        <div class="stat-item">
            <h2 id="students">0</h2>
            <p>Students Guided</p>
        </div>
        <div class="stat-item">
            <h2 id="teachers">0</h2>
            <p>Expert Teachers</p>
        </div>
        <div class="stat-item">
            <h2 id="tests">0</h2>
            <p>Weekly Tests</p>
        </div>
        <div class="stat-item">
            <h2 id="success">0</h2>
            <p>Success Rate</p>
        </div>
    </div>
</div>

<!-- ── FAQ ──────────────────────────────────── -->
<div class="faq-wrap">
    <div class="section-label reveal">
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers to common questions</p>
    </div>

    <div class="faq-list">

        <div class="faq-item reveal">
            <button class="faq-btn">
                Do you provide study materials?
                <span class="arrow">+</span>
            </button>
            <div class="faq-content">
                Yes! High-quality notes, practice sets, and exam-focused resources are provided to every enrolled student.
            </div>
        </div>

        <div class="faq-item reveal">
            <button class="faq-btn">
                Are classes offline or online?
                <span class="arrow">+</span>
            </button>
            <div class="faq-content">
                All regular classes are conducted offline at our centre. Doubt support is also available on WhatsApp.
            </div>
        </div>

        <div class="faq-item reveal">
            <button class="faq-btn">
                How often are tests conducted?
                <span class="arrow">+</span>
            </button>
            <div class="faq-content">
                Tests are held every week, covering recent topics. Detailed performance feedback is shared after each test.
            </div>
        </div>

        <div class="faq-item reveal">
            <button class="faq-btn">
                What batch timings are available?
                <span class="arrow">+</span>
            </button>
            <div class="faq-content">
                We offer multiple morning and evening batches. Contact us to find the slot that fits your schedule.
            </div>
        </div>

    </div>
</div>

<!-- ── CTA ──────────────────────────────────── -->
<div class="cta-wrap reveal">
    <h2>Begin Your Learning Journey Today</h2>
    <p>
        Join Concept Academy and experience expert teaching, quality study material,
        regular assessments, and full academic support.
    </p>
    <a href="enrollnow.php" class="btn-primary">Enroll Now →</a>
</div>

<!-- ── FOOTER ───────────────────────────────── -->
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
    /* ── Hamburger ── */
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('main-nav');

    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        nav.classList.toggle('open');
    });

    /* ── Counter ── */
    function animateCounter(id, target, suffix = "+") {
        const el = document.getElementById(id);
        let count = 0;
        const step = Math.ceil(target / 60);
        const interval = setInterval(() => {
            count = Math.min(count + step, target);
            el.textContent = count + suffix;
            if (count >= target) clearInterval(interval);
        }, 25);
    }

    /* ── Intersection Observer for reveal & counters ── */
    let countersStarted = false;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    /* Start counters when stats section enters view */
    const statsObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !countersStarted) {
            countersStarted = true;
            animateCounter("students", <?php echo $total_students; ?>);
animateCounter("teachers", <?php echo $total_teachers; ?>);
animateCounter("tests", <?php echo $total_tests; ?>);
animateCounter("success", <?php echo $success_rate; ?>, "%");
        }
    }, { threshold: 0.3 });

    statsObserver.observe(document.querySelector('.stats-wrap'));

    /* ── FAQ Accordion ── */
    document.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const isOpen = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

            // Toggle clicked
            if (!isOpen) item.classList.add('open');
        });
    });
</script>

</body>
</html>