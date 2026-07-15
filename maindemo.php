<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONCEPT ACADEMY</title>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        *, *::before, *::after {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        html { scroll-behavior: smooth; }
        body { background: #f5f7fa; color: #333; }

        /* ══════════════════════════════
           HEADER / NAV
        ══════════════════════════════ */
        header {
            position: fixed;
            top: 0; width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 6%;
            background: rgba(13,71,161,.9);
            backdrop-filter: blur(10px);
        }

        .logo { display: flex; align-items: center; gap: 12px; }

        .logo img {
            width: 55px; height: 55px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,.3);
            box-shadow: 0 0 15px rgba(255,255,255,.25);
            transition: .4s;
            flex-shrink: 0;
        }
        .logo img:hover { transform: rotate(8deg) scale(1.08); }

        .logo-text h2 {
            color: #fff;
            font-size: clamp(16px, 2.5vw, 22px);
            font-weight: 800; line-height: 1.1;
        }
        .logo-text span {
            color: #ffd54f;
            font-size: clamp(10px, 1.2vw, 12px);
            letter-spacing: 1px; font-weight: 600;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
            z-index: 1100;
        }
        .hamburger span {
            display: block;
            width: 26px; height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: .3s;
        }
        .hamburger.open span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }

        nav { position: relative; }

        nav ul {
            display: flex;
            gap: 20px;
            list-style: none;
            align-items: center;
        }

        nav a {
            position: relative;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
        }
        nav a::after {
            content: '';
            position: absolute;
            left: 0; bottom: -5px;
            width: 0; height: 2px;
            background: #ffd54f;
            transition: .3s;
        }
        nav a:hover::after { width: 100%; }

        /* Dropdown */
        .dropdown { position: relative; }

        .dropdown > a {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.12);
            padding: 6px 14px;
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,.2);
            transition: .3s;
        }
        .dropdown > a:hover { background: #ffd54f; color: #000; }
        .dropdown > a:hover::after { display: none; }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 14px);
            left: 50%;
            transform: translateX(-50%);
            min-width: 200px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
            opacity: 0; visibility: hidden;
            transition: .3s;
            z-index: 500;
        }
        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -7px; left: 50%;
            transform: translateX(-50%) rotate(45deg);
            width: 14px; height: 14px;
            background: #fff;
        }
        .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; }
        .dropdown:hover .fa-angle-down { transform: rotate(180deg); }
        .fa-angle-down { transition: .3s; }

        .dropdown-menu li { list-style: none; }
        .dropdown-menu{
    display:flex;
    flex-direction:column;
    gap:0;
}

.dropdown-menu li{
    width:100%;
    list-style:none;
}

.dropdown-menu li a{
    display:block;
    width:100%;
    padding:12px 20px;
    color:#333 !important;
    text-decoration:none;
    border-radius:0;
}

.dropdown-menu li a:hover{
    background:linear-gradient(135deg,#0d47a1,#1565c0);
    color:#fff !important;
}
        .dropdown-menu li a:hover {
            background: linear-gradient(135deg,#0d47a1,#1565c0);
            color: #fff !important;
            padding-left: 26px;
        }
        .dropdown-menu li a::after { display: none; }

        /* Mobile Nav Overlay */
        @media (max-width: 820px) {
            .hamburger { display: flex; }

            nav {
                position: fixed;
                top: 0; right: -100%;
                width: min(280px, 80vw);
                height: 100vh;
                background: #0d47a1;
                padding: 80px 24px 40px;
                transition: right .35s ease;
                overflow-y: auto;
                box-shadow: -4px 0 20px rgba(0,0,0,.25);
            }
            nav.open { right: 0; }

            nav ul {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            nav ul li { width: 100%; }
            nav a { font-size: 16px; display: block; padding: 10px 0; }

            .dropdown > a {
                background: rgba(255,255,255,.1);
                width: 100%; justify-content: space-between;
            }
            .dropdown-menu {
                position: static;
                transform:none;
                opacity:1;
                visibility:visible;
                background:rgba(255,255,255,.08);
                border-radius:10px;
                margin-top:6px;
                box-shadow:none;
                display:none;
                width:100%;
            }
            .dropdown-menu li a{
    display:block;
    width:100%;
    padding:12px 20px;
    color:#cce !important;
    border-bottom:1px solid rgba(255,255,255,.15);
}
            .dropdown.open .dropdown-menu{
                display:flex;
                flex-direction:column;
            }
            .dropdown-menu li a { color: #cce !important; }
            .dropdown-menu li a:hover { background: rgba(255,255,255,.15); color: #fff !important; }
        }

        /* ══════════════════════════════
           HERO
        ══════════════════════════════ */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }
        .slider, .slide { position: absolute; inset: 0; }
        .slide {
            width: 100%; height: 100%;
            object-fit: cover;
            opacity: 0;
            animation: fadeSlider 16s infinite;
        }
        .s1 { animation-delay: 0s; }
        .s2 { animation-delay: 4s; }
        .s3 { animation-delay: 8s; }
        .s4 { animation-delay: 12s; }
        @keyframes fadeSlider {
            0%  { opacity:0; transform:scale(1); }
            8%  { opacity:1; }
            25% { opacity:1; transform:scale(1.08); }
            33% { opacity:0; }
            100%{ opacity:0; }
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 1;
        }
        .hero-content {
            position: relative; z-index: 2;
            color: #fff;
            max-width: 900px;
            padding: 20px 16px;
            transition: .5s;
        }
        .hero-content:hover { transform: translateY(-6px); }

        #typing {
            font-size: clamp(36px, 8vw, 70px);
            font-weight: 900; color: #fff;
            letter-spacing: 2px;
            min-height: 1.2em;
        }
        #typing::after { content:"|"; animation:blink .8s infinite; }
        @keyframes blink { 50%{ opacity:0; } }

        .hero-content h2 {
            color: #ffd54f;
            font-size: clamp(18px, 4vw, 30px);
            margin: 10px 0 16px;
            animation: fadeUp 1.5s ease;
        }
        .hero-content p {
            font-size: clamp(14px, 2.5vw, 20px);
            line-height: 1.8;
            color: #f0f0f0;
            animation: fadeUp 2s ease;
            margin-bottom: 24px;
        }
        .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }

        .btn {
            display: inline-block;
            padding: 13px 30px;
            border-radius: 50px;
            background: linear-gradient(135deg,#ff9800,#ffb300);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            transition: .4s;
            box-shadow: 0 8px 20px rgba(255,152,0,.35);
        }
        .btn:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(255,152,0,.45); }
        .btn.outline {
            background: transparent;
            border: 2px solid #fff;
        }
        .btn.outline:hover { background: #fff; color: #0d47a1; }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(40px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ══════════════════════════════
           SECTIONS
        ══════════════════════════════ */
        section { padding: clamp(50px,8vw,100px) clamp(16px,6%,8%); }

        .section-title {
            text-align: center;
            font-size: clamp(26px, 5vw, 42px);
            color: #0d47a1;
            margin-bottom: 50px;
            position: relative;
        }
        .section-title::after {
            content: '';
            width: 70px; height: 4px;
            background: #ff9800;
            display: block;
            margin: 12px auto 0;
            border-radius: 10px;
        }

        /* ══════════════════════════════
           GRID + CARDS
        ══════════════════════════════ */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px,1fr));
            gap: 24px;
        }
        .card {
            background: #fff;
            padding: 32px 24px;
            border-radius: 22px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            transition: transform .4s ease, box-shadow .4s ease;
            cursor: pointer;
        }
        .card::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 100%; height: 5px;
            background: linear-gradient(90deg,#ff9800,#0d47a1);
        }
        .card:hover { transform: translateY(-12px) scale(1.03); box-shadow: 0 20px 40px rgba(13,71,161,.18); }
        .card h3 { font-size: clamp(17px,2vw,22px); color: #0d47a1; margin-bottom: 12px; transition: .3s; }
        .card:hover h3 { color: #ff9800; }
        .card p { color: #666; line-height: 1.7; font-size: 15px; }
        .card::after {
            content: '';
            position: absolute;
            top: -120%; left: -120%;
            width: 200%; height: 200%;
            background: linear-gradient(120deg,transparent,rgba(255,255,255,.4),transparent);
            transform: rotate(25deg);
            transition: .6s;
        }
        .card:hover::after { top: 100%; left: 100%; }

        /* ══════════════════════════════
           STATS
        ══════════════════════════════ */
        .stats-section {
            padding: clamp(50px,8vw,100px) clamp(16px,6%,8%);
            background: linear-gradient(135deg,#f8fbff,#eef4ff);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(160px,1fr));
            gap: 24px;
        }
        .stat {
            background: #fff;
            padding: clamp(24px,4vw,40px) 20px;
            text-align: center;
            border-radius: 22px;
            position: relative; overflow: hidden;
            box-shadow: 0 10px 28px rgba(0,0,0,.08);
            transition: .4s;
        }
        .stat::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 100%; height: 5px;
            background: linear-gradient(90deg,#ff9800,#0d47a1);
        }
        .stat:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 20px 40px rgba(13,71,161,.18); }
        .stat h2 {
            font-size: clamp(36px,6vw,52px);
            font-weight: 800; margin-bottom: 8px;
            background: linear-gradient(135deg,#0d47a1,#42a5f5);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat p { font-size: 16px; color: #666; font-weight: 600; letter-spacing: 1px; }

        /* ══════════════════════════════
           REVIEWS
        ══════════════════════════════ */
        .review-slider {
            max-width: 720px;
            margin: auto;
            overflow: hidden;
        }
        .review {
            display: none;
            background: #fff;
            padding: clamp(24px,4vw,40px);
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }
        .review.active { display: block; animation: slideLeft .8s ease; }
        .review h3 { color: #ff9800; font-size: 26px; margin-bottom: 12px; }
        .review p { font-size: clamp(15px,2vw,18px); line-height: 1.8; color: #555; }
        .review h4 { margin-top: 18px; color: #0d47a1; font-size: 16px; }
        @keyframes slideLeft {
            from { opacity:0; transform:translateX(80px); }
            to   { opacity:1; transform:translateX(0); }
        }

        /* ══════════════════════════════
           CTA
        ══════════════════════════════ */
        .cta-section {
            background: linear-gradient(135deg,#0d47a1,#1565c0);
            color: #fff;
            text-align: center;
            padding: clamp(50px,8vw,90px) 16px;
        }
        .cta-section h2 { font-size: clamp(24px,4vw,38px); margin-bottom: 10px; }
        .cta-section p { font-size: clamp(14px,2vw,18px); margin-bottom: 26px; color: #cce; }

        /* ══════════════════════════════
           CONTACT
        ══════════════════════════════ */
        .contact-box {
            max-width: 680px;
            margin: auto;
            background: #fff;
            padding: clamp(24px,4vw,48px);
            border-radius: 22px;
            box-shadow: 0 15px 35px rgba(0,0,0,.08);
            transition: .4s;
        }
        .contact-box:hover { transform: translateY(-6px); }
        .contact-box p {
            font-size: clamp(14px,2vw,17px);
            color: #444;
            margin-bottom: 14px;
            line-height: 1.6;
        }

        /* ══════════════════════════════
           FOOTER
        ══════════════════════════════ */
        footer {
            background: #111827;
            color: #ccc;
            padding: clamp(40px,6vw,60px) clamp(16px,6%,8%) 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
            gap: 28px;
            margin-bottom: 20px;
        }
        .footer-grid h3 { color: #fff; font-size: 17px; margin-bottom: 10px; }
        .footer-grid p { font-size: 14px; margin-bottom: 6px; }
        footer hr { border: none; height: 1px; background: #333; margin: 16px 0; }
        footer .copy { text-align: center; font-size: 13px; color: #888; }

        /* ══════════════════════════════
           FLOATING BUTTONS
        ══════════════════════════════ */
        .whatsapp {
            position: fixed;
            right: 20px; bottom: 20px;
            width: 56px; height: 56px;
            background: #25d366;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 28px;
            text-decoration: none;
            z-index: 999;
            box-shadow: 0 6px 20px rgba(37,211,102,.4);
            transition: .3s;
        }
        .whatsapp:hover { transform: scale(1.12); }

        #backToTop {
            position: fixed;
            right: 20px; bottom: 88px;
            width: 50px; height: 50px;
            background: linear-gradient(135deg,#0d47a1,#1565c0);
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(13,71,161,.35);
            opacity: 0; visibility: hidden;
            transition: .4s;
            z-index: 999;
        }
        #backToTop:hover { background: linear-gradient(135deg,#ff9800,#ffb300); transform: translateY(-4px); }
        #backToTop.show { opacity: 1; visibility: visible; }

        /* ══════════════════════════════
           ABOUT text
        ══════════════════════════════ */
        .about-text {
            max-width: 860px;
            margin: auto;
            text-align: center;
            line-height: 1.9;
            font-size: clamp(14px,2vw,17px);
            color: #555;
        }
        
    </style>
</head>
<body>

<!-- ── HEADER ── -->
<header>
    <div class="logo">
        <img src="Image/IMG/CONCEPTLOGO.jpeg" alt="Concept Academy">
        <div class="logo-text">
            <h2>CONCEPT ACADEMY</h2>
            <span>Learn Concepts, Achieve Success</span>
        </div>
    </div>

    <!-- Hamburger -->
    <div class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
    </div>

    <nav id="mainNav">
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="whyud.php">Why Us</a></li>
            <li><a href="course.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="cont.php">Contact</a></li>
            <li class="dropdown" id="loginDropdown">
                <a href="#">Login <i class="fa-solid fa-angle-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="adminlogin.php">Super Admin Login</a></li>
                    <li><a href="teacherlogin.php">Teacher Login</a></li>
                    <li><a href="studentlogin.php">Student Login</a></li>
                </ul>
            </li>
        </ul>
    </nav>
</header>

<!-- ── HERO ── -->
<section class="hero">
    <div class="slider">
        <img src="./Image/IMG/cpic1.jpeg"  class="slide s1" alt="">
        <img src="./Image/IMG/cimg2.jpeg"  class="slide s2" alt="">
        <img src="./Image/IMG/cimg3.jpeg"  class="slide s3" alt="">
        <img src="./Image/IMG/cimg4.jpeg"  class="slide s4" alt="">
    </div>
    <div class="hero-content">
        <h1 id="typing"></h1>
        <h2>Learn Concepts, Achieve Success</h2>
        <p>Admissions Open 2026–27 · Classes 6th to 12th<br>Expert Faculty · Weekly Tests · Complete Study Material</p>
        <div class="hero-btns">
            <a href="enrollnow.php" class="btn">Enroll Now</a>
            <a href="#contact" class="btn outline">Contact Us</a>
        </div>
    </div>
</section>

<!-- ── WHY US ── -->
<section id="why" data-aos="fade-up">
    <h2 class="section-title">Why Choose Us?</h2>
    <div class="grid">
        <div class="card" data-aos="fade-up" data-aos-delay="100">
            <h3>👨‍🏫 Expert Teachers</h3>
            <p>Experienced faculty dedicated to building strong concepts in every student.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="200">
            <h3>📚 Study Material</h3>
            <p>Complete, exam-focused notes prepared by subject experts.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="300">
            <h3>📝 Weekly Tests</h3>
            <p>Regular assessments to track progress and identify weak areas.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="400">
            <h3>🏆 Best Results</h3>
            <p>Consistent academic excellence year after year.</p>
        </div>
    </div>
</section>

<!-- ── STATS ── -->
<section class="stats-section" data-aos="fade-up">
    <h2 class="section-title">Our Numbers</h2>
    <div class="stats">
        <div class="stat" data-aos="zoom-in" data-aos-delay="100">
            <h2 class="counter" data-target="50" data-symbol="+">0</h2>
            <p>Students</p>
        </div>
        <div class="stat" data-aos="zoom-in" data-aos-delay="200">
            <h2 class="counter" data-target="3" data-symbol="+">0</h2>
            <p>Faculty</p>
        </div>
        <div class="stat" data-aos="zoom-in" data-aos-delay="300">
            <h2 class="counter" data-target="95" data-symbol="%">0</h2>
            <p>Success Rate</p>
        </div>
        <div class="stat" data-aos="zoom-in" data-aos-delay="400">
            <h2 class="counter" data-target="6" data-symbol="+">0</h2>
            <p>Years</p>
        </div>
    </div>
</section>

<!-- ── COURSES ── -->
<section id="courses" data-aos="fade-up">
    <h2 class="section-title">Our Courses</h2>
    <div class="grid">
        <div class="card" data-aos="fade-up" data-aos-delay="100">
            <h3>Class 6–8</h3>
            <p>Foundation building with strong basics in Math, Science & English.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="200">
            <h3>Class 9–10</h3>
            <p>Board exam preparation with chapter-wise tests and revision sessions.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="300">
            <h3>Class 11–12</h3>
            <p>Advanced concepts and competitive exam guidance for Science & Commerce.</p>
        </div>
    </div>
</section>

<!-- ── FACULTY ── -->
<section id="faculty" data-aos="fade-up">
    <h2 class="section-title">Meet Our Faculty</h2>
    <div class="grid">
        <div class="card" data-aos="zoom-in-up" data-aos-delay="100">
            <h3>👨‍🏫 Mukesh Sir</h3>
            <p>Mathematics Expert</p>
            <p style="margin-top:6px;color:#0d47a1;font-weight:600;">6+ Years Experience</p>
        </div>
        <div class="card" data-aos="zoom-in-up" data-aos-delay="200">
            <h3>🧪 Anjali Singh</h3>
            <p>Science Faculty</p>
            <p style="margin-top:6px;color:#0d47a1;font-weight:600;">8+ Years Experience</p>
        </div>
        <div class="card" data-aos="zoom-in-up" data-aos-delay="300">
            <h3>📖 Amit Kumar</h3>
            <p>English Faculty</p>
            <p style="margin-top:6px;color:#0d47a1;font-weight:600;">6+ Years Experience</p>
        </div>
    </div>
</section>

<!-- ── ABOUT ── -->
<section id="about" data-aos="fade-right">
    <h2 class="section-title">About Us</h2>
    <p class="about-text" data-aos="fade-up" data-aos-delay="200">
        CONCEPT ACADEMY helps students from Class 6 to 12 build strong conceptual foundations and achieve academic excellence through expert guidance, regular tests, and personalised attention.
    </p>
</section>

<!-- ── REVIEWS ── -->
<section id="reviews" data-aos="fade-up">
    <h2 class="section-title">Student Testimonials</h2>
    <div class="review-slider">
        <div class="review active">
            <h3>⭐⭐⭐⭐⭐</h3>
            <p>"The teachers explain every concept clearly. Weekly tests helped me score 92%."</p>
            <h4>— Aman Kumar</h4>
        </div>
        <div class="review">
            <h3>⭐⭐⭐⭐⭐</h3>
            <p>"Best coaching institute in the area. Personal attention is excellent."</p>
            <h4>— Priya Singh</h4>
        </div>
        <div class="review">
            <h3>⭐⭐⭐⭐⭐</h3>
            <p>"Excellent teachers and a very friendly environment. Highly recommend!"</p>
            <h4>— Rahul Kumar</h4>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="cta-section">
    <h2>Admissions Open Now</h2>
    <p>Limited Seats Available — Register Today</p>
    <a href="enrollnow.php" class="btn">Apply Now</a>
</section>

<!-- ── CONTACT ── -->
<section id="contact">
    <h2 class="section-title">Contact Us</h2>
    <div class="contact-box">
        <p>📍 Rajnagar - Jugsalai Rd, Muriapara, Jharkhand</p>
        <p>📞 <a href="tel:+916203293204" style="color:#0d47a1;text-decoration:none;">+91 6203293204</a></p>
        <p>📧 <a href="mailto:conceptacademy@gmail.com" style="color:#0d47a1;text-decoration:none;">conceptacademy@gmail.com</a></p>
    </div>
</section>

<!-- ── WHATSAPP ── -->
<a class="whatsapp" href="https://wa.me/916203293204" target="_blank">
   <i class="fa-solid fa-phone"></i>
</a>

<!-- ── BACK TO TOP ── -->
<a href="#" id="backToTop" aria-label="Back to top">
    <i class="fa-solid fa-arrow-up"></i>
</a>

<!-- ── FOOTER ── -->
<footer>
    <div class="footer-grid">
        <div>
            <h3>CONCEPT ACADEMY</h3>
            <p>Learn Concepts, Achieve Success</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <p><a href="#" style="color:#ccc;text-decoration:none;">Home</a></p>
            <p><a href="course.php" style="color:#ccc;text-decoration:none;">Courses</a></p>
            <p><a href="#contact" style="color:#ccc;text-decoration:none;">Contact</a></p>
        </div>
        <div>
            <h3>Contact</h3>
            <p>+91 6203293204</p>
            <p>conceptacademy@gmail.com</p>
        </div>
    </div>
    <hr>
    <p class="copy">© 2026 CONCEPT ACADEMY | All Rights Reserved</p>
</footer>

<!-- ── SCRIPTS ── -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration:900, once:true, easing:'ease-in-out' });

/* ── Hamburger ── */
const hamburger = document.getElementById('hamburger');
const mainNav   = document.getElementById('mainNav');
const loginDD   = document.getElementById('loginDropdown');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('open');
    mainNav.classList.toggle('open');
});

/* Mobile dropdown toggle */
loginDD.querySelector('a').addEventListener('click', (e) => {
    if (window.innerWidth <= 820) {
        e.preventDefault();
        loginDD.classList.toggle('open');
    }
});

/* Close nav when a link is clicked on mobile */
mainNav.querySelectorAll('a:not(.dropdown > a)').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mainNav.classList.remove('open');
    });
});

/* Close nav when clicking outside */
document.addEventListener('click', (e) => {
    if (!mainNav.contains(e.target) && !hamburger.contains(e.target)) {
        mainNav.classList.remove('open');
        hamburger.classList.remove('open');
    }
});

/* ── Typing Effect ── */
const text = "CONCEPT ACADEMY";
const typingEl = document.getElementById("typing");
let typingIndex = 0;
function typeText() {
    if (typingIndex < text.length) {
        typingEl.innerHTML += text.charAt(typingIndex++);
        setTimeout(typeText, 120);
    } else {
        setTimeout(() => { typingEl.innerHTML = ""; typingIndex = 0; typeText(); }, 2500);
    }
}
typeText();

/* ── Review Slider ── */
const reviews = document.querySelectorAll(".review");
let reviewIndex = 0;
function nextReview() {
    reviews[reviewIndex].classList.remove("active");
    reviewIndex = (reviewIndex + 1) % reviews.length;
    reviews[reviewIndex].classList.add("active");
}
if (reviews.length > 0) setInterval(nextReview, 4000);

/* ── Counter Animation ── */
const counters = document.querySelectorAll(".counter");
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = +el.dataset.target;
        const symbol = el.dataset.symbol;
        let count = 0;
        const speed = target / 80;
        (function updateCounter() {
            count += speed;
            if (count < target) {
                el.textContent = Math.ceil(count);
                requestAnimationFrame(updateCounter);
            } else {
                el.textContent = target + symbol;
            }
        })();
        observer.unobserve(el);
    });
}, { threshold: 0.5 });
counters.forEach(c => observer.observe(c));

/* ── Back to Top ── */
const backToTop = document.getElementById("backToTop");
window.addEventListener("scroll", () => {
    backToTop.classList.toggle("show", window.scrollY > 300);
});
backToTop.addEventListener("click", (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
});
</script>
</body>
</html>