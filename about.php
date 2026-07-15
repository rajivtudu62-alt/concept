<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM teachers WHERE status='1' ORDER BY id DESC");

// Total Students
$student = mysqli_query($conn,"SELECT COUNT(*) AS total FROM student");
$studentCount = mysqli_fetch_assoc($student)['total'];

// Total Active Teachers
$teacher = mysqli_query($conn,"SELECT COUNT(*) AS total FROM teachers WHERE status=1");
$teacherCount = mysqli_fetch_assoc($teacher)['total'];

// Success Rate (manual for now)
$successRate = 95;

// Years Experience (Highest Experience)
$experience = date("Y") - 2020;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — Concept Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:    #0D1B3E;
            --blue:    #1A3A8F;
            --gold:    #F5A623;
            --gold-lt: #FFF3D6;
            --white:   #FFFFFF;
            --off:     #F7F8FC;
            --text:    #1C2340;
            --muted:   #5E6A8A;
            --border:  #E2E7F0;
            --radius:  14px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--white);
            line-height: 1.6;
        }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            height: 68px;
            box-shadow: 0 2px 12px rgba(0,0,0,.2);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        .logo-text h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--white);
            letter-spacing: .5px;
        }

        .logo-text span {
            font-size: 10px;
            color: var(--gold);
            letter-spacing: .3px;
        }

        nav ul {
            display: flex;
            gap: 6px;
            list-style: none;
        }

        nav ul li a {
            color: rgba(255,255,255,.8);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all .2s;
        }

        nav ul li a:hover,
        nav ul li a.active {
            color: var(--white);
            background: rgba(255,255,255,.12);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: all .3s;
        }

        .hamburger.active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            padding: 90px 5% 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-badge {
            display: inline-block;
            background: rgba(245,166,35,.15);
            color: var(--gold);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            border: 1px solid rgba(245,166,35,.3);
            margin-bottom: 24px;
        }

        .hero h1 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(28px, 5vw, 52px);
            font-weight: 800;
            color: var(--white);
            line-height: 1.18;
            max-width: 700px;
            margin: 0 auto 20px;
        }

        .hero h1 span { color: var(--gold); }

        .hero p {
            color: rgba(255,255,255,.75);
            font-size: clamp(15px, 2vw, 17px);
            max-width: 520px;
            margin: 0 auto 36px;
        }

        .btn-row {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: 14px;
            padding: 13px 30px;
            border-radius: 50px;
            text-decoration: none;
            transition: all .2s;
            display: inline-block;
        }

        .btn-primary:hover { background: #e69510; transform: translateY(-2px); }

        .btn-outline {
            background: transparent;
            color: var(--white);
            font-weight: 600;
            font-size: 14px;
            padding: 13px 30px;
            border-radius: 50px;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,.4);
            transition: all .2s;
            display: inline-block;
        }

        .btn-outline:hover { border-color: var(--white); background: rgba(255,255,255,.08); }

        /* ── SECTION COMMON ── */
        section { padding: 80px 5%; }

        .section-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            display: block;
            margin-bottom: 10px;
        }

        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(22px, 3.5vw, 36px);
            font-weight: 700;
            color: var(--navy);
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .section-sub {
            color: var(--muted);
            font-size: 15px;
            max-width: 560px;
            line-height: 1.7;
        }

        /* ── ABOUT WHO WE ARE ── */
        .about {
            background: var(--white);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-img-wrap {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
        }

        .about-img-wrap img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 20px;
            display: block;
        }

        .about-img-badge {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: var(--white);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,.12);
        }

        .about-img-badge .icon {
            width: 42px;
            height: 42px;
            background: var(--gold-lt);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .about-img-badge strong {
            font-size: 18px;
            font-weight: 800;
            color: var(--navy);
            display: block;
        }

        .about-img-badge span {
            font-size: 11px;
            color: var(--muted);
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 28px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--off);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
        }

        .feature-item .tick {
            width: 22px;
            height: 22px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: var(--navy);
            font-weight: 700;
            flex-shrink: 0;
        }

        /* ── STATS ── */
        .stats {
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            padding: 60px 5%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255,255,255,.08);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.1);
        }

        .stat-card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            color: var(--gold);
            line-height: 1;
        }

        .stat-card p {
            font-size: 13px;
            color: rgba(255,255,255,.7);
            margin-top: 6px;
            font-weight: 500;
        }

        /* ── MISSION VISION ── */
        .mission-vision {
            background: var(--off);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .mv-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 36px 32px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .mv-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--gold), var(--blue));
        }

        .mv-icon {
            font-size: 32px;
            margin-bottom: 16px;
            display: block;
        }

        .mv-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 12px;
        }

        .mv-card p {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        /* ── WHY US ── */
        .why-us {
            background: var(--white);
            text-align: center;
        }

        .why-us .section-title,
        .why-us .section-sub { margin-left: auto; margin-right: auto; text-align: center; }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 48px;
        }

        .why-card {
            background: var(--off);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px 20px;
            text-align: center;
            transition: all .25s;
            cursor: default;
        }

        .why-card:hover {
            background: var(--navy);
            border-color: var(--navy);
            transform: translateY(-4px);
        }

        .why-card:hover .why-icon,
        .why-card:hover .why-label { color: var(--white); }

        .why-card:hover .why-label { color: rgba(255,255,255,.8); }

        .why-icon {
            font-size: 32px;
            display: block;
            margin-bottom: 12px;
            transition: color .25s;
        }

        .why-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            transition: color .25s;
        }

        .why-sub {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
            transition: color .25s;
        }

        .why-card:hover .why-sub { color: rgba(255,255,255,.6); }

        /* ── FACULTY ── */
        .faculty {
            background: var(--off);
            text-align: center;
        }

        .faculty-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .faculty-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 32px 24px;
            border: 1px solid var(--border);
            text-align: center;
            transition: all .25s;
        }

        .faculty-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(13,27,62,.1);
        }

        .faculty-card img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gold);
            margin-bottom: 16px;
        }

        .faculty-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--navy);
        }

        .faculty-card .role {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        .faculty-card .exp-badge {
            display: inline-block;
            margin-top: 12px;
            background: var(--gold-lt);
            color: #a06b00;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 14px;
            border-radius: 50px;
        }

        /* ── TESTIMONIALS ── */
        .testimonials {
            background: var(--white);
            text-align: center;
        }

        .testi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 48px;
        }

        .testi-card {
            background: var(--off);
            border-radius: var(--radius);
            padding: 32px 28px;
            border: 1px solid var(--border);
            text-align: left;
            position: relative;
        }

        .testi-quote {
            font-size: 48px;
            line-height: 1;
            color: var(--gold);
            font-family: Georgia, serif;
            position: absolute;
            top: 16px;
            left: 24px;
            opacity: .5;
        }

        .testi-card p {
            font-size: 15px;
            color: var(--text);
            line-height: 1.7;
            padding-top: 24px;
        }

        .testi-card h4 {
            margin-top: 20px;
            font-weight: 700;
            font-size: 14px;
            color: var(--navy);
        }

        .testi-stars {
            color: var(--gold);
            font-size: 14px;
            margin-bottom: 8px;
            padding-top: 24px;
        }

        /* ── CTA ── */
        .cta {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            text-align: center;
            padding: 80px 5%;
        }

        .cta h2 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(24px, 4vw, 40px);
            font-weight: 800;
            color: var(--white);
            margin-bottom: 14px;
        }

        .cta p {
            color: rgba(255,255,255,.75);
            font-size: 16px;
            margin-bottom: 36px;
        }

        /* ── FOOTER ── */
        footer {
            background: #080F22;
            padding: 48px 5% 28px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1.5fr;
            gap: 40px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            padding-bottom: 36px;
        }

        .footer-grid h3 {
            font-family: 'Poppins', sans-serif;
            color: var(--white);
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .footer-grid p, .footer-grid a {
            color: rgba(255,255,255,.55);
            font-size: 14px;
            line-height: 2;
            text-decoration: none;
            display: block;
            transition: color .2s;
        }

        .footer-grid a:hover { color: var(--gold); }

        .footer-bottom {
            text-align: center;
            padding-top: 24px;
            color: rgba(255,255,255,.3);
            font-size: 13px;
        }

        /* ── REVEAL ── */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity .65s ease, transform .65s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .about { grid-template-columns: 1fr; gap: 36px; }
            .why-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .mission-vision { grid-template-columns: 1fr; }
            .faculty-grid { grid-template-columns: 1fr 1fr; }
            .testi-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 4%; }
            nav ul { display: none; }
            .hamburger { display: flex; }

            nav.open ul {
                display: flex;
                flex-direction: column;
                position: fixed;
                top: 68px; left: 0; right: 0;
                background: var(--navy);
                padding: 16px 5% 24px;
                gap: 4px;
                box-shadow: 0 8px 24px rgba(0,0,0,.3);
            }

            nav.open ul li a {
                display: block;
                padding: 12px 16px;
                font-size: 15px;
                border-radius: 10px;
            }

            .hero { padding: 64px 5% 56px; }
            .about-img-wrap img { height: 240px; }
            .features-grid { grid-template-columns: 1fr; }
            .why-grid { grid-template-columns: 1fr 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .faculty-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
        }
        .hero{
    position: relative;
    z-index: 1;
}

.btn-row{
    position: relative;
    z-index: 9999;
}

.btn-primary,
.btn-outline{
    position: relative;
    z-index: 9999;
    pointer-events: auto;
}
.reveal{
    opacity:0;
    transform:translateY(60px);
    transition:all .8s ease;
}

.reveal.visible{
    opacity:1;
    transform:translateY(0);
}

.delay-1{transition-delay:.2s;}
.delay-2{transition-delay:.4s;}
.delay-3{transition-delay:.6s;}
.delay-4{transition-delay:.8s;}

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

        /* Faculty Heading Center */

#faculty .section-label{
    display:block;
    text-align:center;
    margin-bottom:15px;
}

#faculty .section-label h2{
    font-family:'Poppins',sans-serif;
    font-size:38px;
    font-weight:700;
    color:#0D1B3E;
    margin-bottom:10px;
    text-align:center;
}

#faculty .section-label p{
    font-size:16px;
    color:#64748B;
    text-align:center;
    max-width:600px;
    margin:0 auto;
}
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<header class="navbar">
    <a href="conceptACDEMY.php" class="logo">
        <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy Logo">
        <div class="logo-text">
            <h2>CONCEPT ACADEMY</h2>
            <span>Learn Concepts, Achieve Success</span>
        </div>
    </a>
    <nav id="mainNav">
        <ul>
            <li><a href="conceptACDEMY.php">Home</a></li>
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="course.php">Courses</a></li>
            <li><a href="whyud.php">Why Us</a></li>
            <li><a href="cont.php">Contact</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>
    </nav>
</header>

<!-- ── HERO ── -->
<section class="hero">

    <div class="hero-badge reveal delay-1">
        About Concept Academy
    </div>

    <h1 class="reveal delay-2">
        Building Strong Concepts,<br>
        <span>Creating Bright Futures</span>
    </h1>

    <p class="reveal delay-3">
        Quality education, expert guidance, and a result-oriented learning environment for every student.
    </p>

    <div class="btn-row reveal delay-4">
        <a href="course.php" class="btn-primary">Explore Courses</a>
        <a href="cont.php" class="btn-outline">Contact Us</a>
    </div>

</section>

<!-- ── WHO WE ARE ── -->
<section class="about reveal">
    <div class="about-img-wrap">
        <img src="./Image/IMG/cimg2.jpeg" alt="Concept Academy students">
        <div class="about-img-badge">
            <div class="icon">🏆</div>
            <div>
                <strong>95%</strong>
                <span>Success Rate</span>
            </div>
        </div>
    </div>
    <div class="about-content">
        <span class="section-label">Who We Are</span>
        <h2 class="section-title">A Trusted Institute For Academic Excellence</h2>
        <p class="section-sub">Concept Academy is dedicated to providing quality education through experienced faculty, structured study material, regular assessments, and personalized guidance.</p>
        <div class="features-grid">
            <div class="feature-item"><div class="tick">✓</div> Experienced Teachers</div>
            <div class="feature-item"><div class="tick">✓</div> Weekly Tests</div>
            <div class="feature-item"><div class="tick">✓</div> Personal Attention</div>
            <div class="feature-item"><div class="tick">✓</div> Study Material</div>
            <div class="feature-item"><div class="tick">✓</div> Doubt Support</div>
            <div class="feature-item"><div class="tick">✓</div> Affordable Fees</div>
        </div>
    </div>
</section>

<!-- ── STATS ── -->
<section class="stats">
    <div class="stats-grid">

        <div class="stat-card reveal">
            <h2 data-target="<?php echo $studentCount; ?>" data-suffix="+">0+</h2>
            <p>Students Guided</p>
        </div>

        <div class="stat-card reveal">
            <h2 data-target="<?php echo $successRate; ?>" data-suffix="%">0%</h2>
            <p>Success Rate</p>
        </div>

        <div class="stat-card reveal">
            <h2 data-target="<?php echo $teacherCount; ?>" data-suffix="+">0+</h2>
            <p>Expert Teachers</p>
        </div>

        <div class="stat-card reveal">
            <h2 data-target="<?php echo $experience; ?>" data-suffix="+">0+</h2>
            <p>Years Experience</p>
        </div>

    </div>
</section>

<!-- ── MISSION & VISION ── -->
<section class="mission-vision">
    <div class="mv-card reveal">
        <span class="mv-icon">🎯</span>
        <h3>Our Mission</h3>
        <p>To provide affordable and quality education that empowers students academically and helps them achieve their goals with confidence.</p>
    </div>
    <div class="mv-card reveal">
        <span class="mv-icon">👁</span>
        <h3>Our Vision</h3>
        <p>To become one of the most trusted coaching institutes by building future-ready learners with strong conceptual foundations.</p>
    </div>
</section>

<!-- ── WHY US ── -->
<section class="why-us">
    <span class="section-label">Our Strengths</span>
    <h2 class="section-title">Why Students Choose Us</h2>
    <p class="section-sub">We combine expert teaching with a caring environment so every student can grow.</p>
    <div class="why-grid">
        <div class="why-card reveal">
            <span class="why-icon">🎓</span>
            <div class="why-label">Experienced Faculty</div>
            <div class="why-sub">Experts in every subject</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">📚</span>
            <div class="why-label">Study Material</div>
            <div class="why-sub">Structured & exam-focused</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">📝</span>
            <div class="why-label">Weekly Tests</div>
            <div class="why-sub">Track your progress</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">💬</span>
            <div class="why-label">WhatsApp Support</div>
            <div class="why-sub">Instant doubt resolution</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">🕒</span>
            <div class="why-label">Flexible Timings</div>
            <div class="why-sub">Morning & evening batches</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">🏆</span>
            <div class="why-label">Proven Results</div>
            <div class="why-sub">350+ students excelled</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">💰</span>
            <div class="why-label">Affordable Fees</div>
            <div class="why-sub">Quality at low cost</div>
        </div>
        <div class="why-card reveal">
            <span class="why-icon">👨‍🏫</span>
            <div class="why-label">Personal Attention</div>
            <div class="why-sub">Small batch sizes</div>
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


<!-- ── TESTIMONIALS ── -->
<section class="testimonials">
    <span class="section-label">Student Voice</span>
    <h2 class="section-title">What Students Say</h2>
    <div class="testi-grid">
        <div class="testi-card reveal">
            <div class="testi-quote">"</div>
            <div class="testi-stars">★★★★★</div>
            <p>The teachers explain every concept clearly. Weekly tests helped me stay consistent and I scored 92% in my boards.</p>
            <h4>— Aman Kumar</h4>
        </div>
        <div class="testi-card reveal">
            <div class="testi-quote">"</div>
            <div class="testi-stars">★★★★★</div>
            <p>Best coaching institute in the area. Personal attention from every teacher made a huge difference in my preparation.</p>
            <h4>— Priya Singh</h4>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="cta reveal">
    <h2>Ready to Start Your Success Journey?</h2>
    <p>Join Concept Academy today and achieve your academic goals.</p>
    <a href="enrollnow.php" class="btn-primary">Enroll Now</a>
</section>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-grid">
        <div>
            <h3>CONCEPT ACADEMY</h3>
            <p>Learn Concepts, Achieve Success.<br>Empowering students since 2019.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <a href="conceptACDEMY.php">Home</a>
            <a href="course.php">Courses</a>
            <a href="about.php">About</a>
            <a href="cont.php">Contact</a>
        </div>
        <div>
            <h3>Contact Us</h3>
            <p>📞 +91 6203293204</p>
            <p>📧 conceptacademyrajnagar@gmail.com</p>
            <p>📍 Jugsali Road, Rajnagar, Orange Building</p>
        </div>
    </div>
    <div class="footer-bottom">© 2025 Concept Academy. All rights reserved.</div>
</footer>

<script>
/* ── HAMBURGER ── */
const hamburger = document.getElementById('hamburger');
const nav = document.getElementById('mainNav');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    nav.classList.toggle('open');
});

document.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        nav.classList.remove('open');
    });
});

/* ── SCROLL REVEAL ── */
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ── COUNTER ── */
const counterObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseInt(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 60));
        const tick = () => {
            current = Math.min(current + step, target);
            el.textContent = current + suffix;
            if (current < target) requestAnimationFrame(tick);
        };
        tick();
        counterObs.unobserve(el);
    });
}, { threshold: 0.5 });

document.querySelectorAll('[data-target]').forEach(el => counterObs.observe(el));

/* ── ACTIVE LINK ── */
const page = window.location.pathname.split('/').pop();
document.querySelectorAll('nav a').forEach(a => {
    if (a.getAttribute('href') === page) a.classList.add('active');
});
window.addEventListener("load", () => {
    document.querySelectorAll(".hero .reveal").forEach((el, i) => {
        setTimeout(() => {
            el.classList.add("visible");
        }, i * 200);
    });
});
</script>
</body>
</html>