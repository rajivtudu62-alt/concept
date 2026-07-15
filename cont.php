<?php
session_start();
include("db.php");

$success = "";

if(isset($_POST['send']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $success = "error";
} else {

    $sql = "INSERT INTO contact_messages(name,email,mobile,subject,message)
            VALUES('$name','$email','$mobile','$subject','$message')";

    if(mysqli_query($conn,$sql))
    {
        $success = "success";
    }
    else
    {
        $success = "error";
    }
}
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $sql = "INSERT INTO contact_messages(name,email,mobile,subject,message)
            VALUES('$name','$email','$mobile','$subject','$message')";

    if(mysqli_query($conn,$sql))
    {
        $success = "success";
    }
    else
    {
        $success = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us — Concept Academy</title>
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

        nav ul li a:hover, nav ul li a.active {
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
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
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
            font-size: clamp(28px, 5vw, 50px);
            font-weight: 800;
            color: var(--white);
            line-height: 1.18;
            margin-bottom: 16px;
        }

        .hero h1 span { color: var(--gold); }

        .hero p {
            color: rgba(255,255,255,.75);
            font-size: clamp(14px, 2vw, 17px);
            max-width: 500px;
            margin: 0 auto;
        }

        /* ── SECTION SHARED ── */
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
            font-size: clamp(22px, 3.5vw, 34px);
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        /* ── CONTACT INFO CARDS ── */
        .info-strip {
            background: var(--off);
            padding: 60px 5%;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .info-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px 20px;
            text-align: center;
            transition: all .25s;
        }

        .info-card:hover {
            transform: translateY(-4px);
            border-color: var(--gold);
            box-shadow: 0 8px 24px rgba(245,166,35,.12);
        }

        .info-icon {
            width: 52px;
            height: 52px;
            background: var(--gold-lt);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 14px;
        }

        .info-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .info-card p, .info-card a {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            line-height: 1.6;
            display: block;
        }

        .info-card a:hover { color: var(--gold); }

        /* ── CONTACT MAIN ── */
        .contact-section {
            padding: 72px 5%;
            background: var(--white);
        }

        .contact-wrap {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 40px;
            max-width: 1100px;
            margin: 0 auto;
            align-items: start;
        }

        /* Left side */
        .contact-left {}

        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 28px;
        }

        .quick-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--off);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 18px;
            text-decoration: none;
            transition: all .2s;
        }

        .quick-btn:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .quick-btn:hover .qb-icon { background: rgba(255,255,255,.1); }
        .quick-btn:hover .qb-title { color: var(--white); }
        .quick-btn:hover .qb-sub { color: rgba(255,255,255,.6); }

        .qb-icon {
            width: 42px;
            height: 42px;
            background: var(--gold-lt);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            transition: background .2s;
        }

        .qb-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--navy);
            transition: color .2s;
        }

        .qb-sub {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
            transition: color .2s;
        }

        /* Hours card */
        .hours-card {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            border-radius: var(--radius);
            padding: 24px 20px;
            margin-top: 20px;
        }

        .hours-card h4 {
            font-family: 'Poppins', sans-serif;
            color: var(--gold);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .hours-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .hours-row:last-child { border-bottom: none; }

        .hours-row span:first-child { font-size: 13px; color: rgba(255,255,255,.75); }
        .hours-row span:last-child { font-size: 13px; color: var(--white); font-weight: 600; }

        /* Right: Form */
        .form-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 4px 24px rgba(13,27,62,.06);
        }

        .form-card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .form-card .form-sub {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 28px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--off);
            transition: all .2s;
            outline: none;
            appearance: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(26,58,143,.08);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .submit-btn {
            width: 100%;
            background: var(--navy);
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            padding: 15px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all .2s;
            margin-top: 4px;
        }

        .submit-btn:hover {
            background: var(--blue);
            transform: translateY(-1px);
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 16px;
            animation: fadeIn .4s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        .alert-success {
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #A5D6A7;
        }

        .alert-error {
            background: #FFEBEE;
            color: #C62828;
            border: 1px solid #EF9A9A;
        }

        /* ── MAP ── */
        .map-section {
            padding: 0 5% 72px;
            background: var(--white);
        }

        .map-wrap {
            max-width: 1100px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .map-wrap iframe {
            width: 100%;
            height: 320px;
            display: block;
            border: none;
        }

        /* ── ADMISSION BANNER ── */
        .admission {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            padding: 56px 5%;
            text-align: center;
        }

        .admission-badge {
            display: inline-block;
            background: rgba(245,166,35,.2);
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            border: 1px solid rgba(245,166,35,.35);
            margin-bottom: 20px;
        }

        .admission h2 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(22px, 4vw, 36px);
            font-weight: 800;
            color: var(--white);
            margin-bottom: 12px;
        }

        .admission p {
            color: rgba(255,255,255,.75);
            font-size: 15px;
            margin-bottom: 32px;
        }

        .btn-gold {
            display: inline-block;
            background: var(--gold);
            color: var(--navy);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
            padding: 14px 36px;
            border-radius: 50px;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-gold:hover { background: #e69510; transform: translateY(-2px); }

        /* ── FAQ ── */
        .faq {
            background: var(--off);
            padding: 72px 5%;
            text-align: center;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            max-width: 900px;
            margin: 40px auto 0;
            text-align: left;
        }

        .faq-item {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 24px;
            transition: all .2s;
            cursor: pointer;
            position: relative;
        }

        .faq-item::before {
            content: '';
            position: absolute;
            top: 0; left: 0; bottom: 0;
            width: 4px;
            background: var(--gold);
            border-radius: 4px 0 0 4px;
            opacity: 0;
            transition: opacity .2s;
        }

        .faq-item:hover { border-color: var(--gold); }
        .faq-item:hover::before { opacity: 1; }

        .faq-item h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .faq-item p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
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

        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .info-grid { grid-template-columns: 1fr 1fr; }
            .contact-wrap { grid-template-columns: 1fr; }
            .faq-grid { grid-template-columns: 1fr; }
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
            .info-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .form-row { grid-template-columns: 1fr; }
            .form-card { padding: 28px 20px; }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
        }
        .hero-content{
    position:relative;
    z-index:2;
}
.hero-content{
    opacity:0;
    transform:translateY(60px) scale(.95);
    transition:all .9s ease;
}

.hero-content.visible{
    opacity:1;
    transform:translateY(0) scale(1);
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
            <li><a href="whyud.php">Why Us</a></li>
            <li><a href="course.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="cont.php" class="active">Contact</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>
    </nav>
</header>

<!-- ── HERO ── -->
<section class="hero">
    <div class="hero-content reveal">
        <div class="hero-badge">Get In Touch</div>

        <h1>
            We're Here To
            <span>Help You</span><br>
            Achieve Excellence
        </h1>

        <p>
            Have questions about admissions, fees, or courses?
            Reach out — we'll respond within a few hours.
        </p>
    </div>
</section>

<!-- ── INFO CARDS ── -->
<section class="info-strip">
    <div class="info-grid">
        <div class="info-card reveal">
            <div class="info-icon">📞</div>
            <h3>Call Us</h3>
            <a href="tel:+916203293204">+91 6203293204</a>
            <p>Mon – Sat, 6 AM – 6 PM</p>
        </div>
        <div class="info-card reveal">
            <div class="info-icon">📧</div>
            <h3>Email Us</h3>
            <a href="mailto:conceptacademyrajnagar@gmail.com">conceptacademyrajnagar@gmail.com</a>
            <p>We reply within 24 hours</p>
        </div>
        <div class="info-card reveal">
            <div class="info-icon">📍</div>
            <h3>Visit Us</h3>
            <p>Jugsali Road, Rajnagar</p>
            <p>Orange Building, Jharkhand</p>
        </div>
        <div class="info-card reveal">
            <div class="info-icon">🕒</div>
            <h3>Office Hours</h3>
            <p>Mon – Sat: 6 AM – 6 PM</p>
            <p>Sunday: Closed</p>
        </div>
    </div>
</section>

<!-- ── CONTACT FORM + QUICK ACTIONS ── -->
<section class="contact-section">
    <div class="contact-wrap">

        <!-- Left -->
        <div class="contact-left reveal">
            <span class="section-label">Reach Out</span>
            <h2 class="section-title">Let's Talk About Your Future</h2>
            <p style="color:var(--muted);font-size:15px;margin-top:8px;line-height:1.7;">Whether you're a student looking to enroll or a parent with questions — we're just a call or message away.</p>

            <div class="quick-actions">
                <a href="tel:+916203293204" class="quick-btn">
                    <div class="qb-icon">📞</div>
                    <div>
                        <div class="qb-title">Call Now</div>
                        <div class="qb-sub">+91 6203293204</div>
                    </div>
                </a>
                <a href="mailto:conceptacademy@gmail.com" class="quick-btn">
                    <div class="qb-icon">📧</div>
                    <div>
                        <div class="qb-title">Send Email</div>
                        <div class="qb-sub">conceptacademy@gmail.com</div>
                    </div>
                </a>
                <a href="https://wa.me/916203293204" target="_blank" class="quick-btn">
                    <div class="qb-icon">💬</div>
                    <div>
                        <div class="qb-title">WhatsApp Us</div>
                        <div class="qb-sub">Quick response guaranteed</div>
                    </div>
                </a>
            </div>

            <div class="hours-card">
                <h4>🕒 Office Hours</h4>
                <div class="hours-row">
                    <span>Monday – Friday</span>
                    <span>6:00 AM – 6:00 PM</span>
                </div>
                <div class="hours-row">
                    <span>Saturday</span>
                    <span>6:00 AM – 4:00 PM</span>
                </div>
                <div class="hours-row">
                    <span>Sunday</span>
                    <span>Closed</span>
                </div>
            </div>
        </div>

        <!-- Right: Form -->
        <div class="form-card reveal">
            <h2>Send Us a Message</h2>
            <p class="form-sub">Fill in the details below and we'll get back to you soon.</p>

            <?php if($success == "success"): ?>
            <div class="alert alert-success" id="alertMsg">
                ✅ Your inquiry has been submitted! We will contact you soon.
            </div>
            <?php elseif($success == "error"): ?>
            <div class="alert alert-error" id="alertMsg">
                ❌ Something went wrong. Please try again or call us directly.
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="Rahul Sharma" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                       <input type="tel"
       name="mobile"
       placeholder="Enter 10-digit Mobile Number"
       maxlength="10"
       pattern="[0-9]{10}"
       oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
       required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label>Select Class / Course</label>
                    <select name="subject" required>
                        <option value="">— Choose a class —</option>
                        <option>Class 6 – 10</option>
                        <option>Class 11 – 12 Science</option>
                        <option>Class 11 – 12 Arts</option>
                        <option>Board Preparation</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Your Message</label>
                    <textarea name="message" placeholder="Write your question or enquiry here…" required></textarea>
                </div>

                <button type="submit" name="send" class="submit-btn">Submit Inquiry →</button>
            </form>
        </div>

    </div>
</section>

<!-- ── MAP ── -->
<section class="map-section">
    <div class="map-wrap reveal">
        <iframe src="https://www.google.com/maps/embed?pb=!4v1781242437655!6m8!1m7!1sa3ZGfw4f2bzBvyAeyO8iaA!2m2!1d22.63737198085975!2d86.02072247745707!3f-5.702054794520553!4f-13.298036340554745!5f0.4000000000000002" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<!-- ── ADMISSION BANNER ── -->
<section class="admission reveal">
    <div class="admission-badge">🎓 Admissions Open 2026–27</div>
    <h2>Limited Seats Available — Enroll Now</h2>
    <p>Join Concept Academy and build a strong academic foundation for your future.</p>
    <a href="enrollnow.php" class="btn-gold">Apply For Admission</a>
</section>

<!-- ── FAQ ── -->
<section class="faq">
    <span class="section-label">FAQs</span>
    <h2 class="section-title">Frequently Asked Questions</h2>
    <div class="faq-grid">
        <div class="faq-item reveal">
            <h4>Do you provide demo classes?</h4>
            <p>Yes, demo classes are available before admission so you can experience our teaching style.</p>
        </div>
        <div class="faq-item reveal">
            <h4>What is the fee structure?</h4>
            <p>Fees depend on the class and course selected. Contact us for detailed fee information.</p>
        </div>
        <div class="faq-item reveal">
            <h4>Do you prepare for board exams?</h4>
            <p>Yes, we offer dedicated board examination batches with special study material.</p>
        </div>
        <div class="faq-item reveal">
            <h4>Are weekly tests conducted?</h4>
            <p>Yes, regular tests and detailed performance analysis are provided for every student.</p>
        </div>
    </div>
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
    <div class="footer-bottom">© 2026 Concept Academy. All rights reserved.</div>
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
        if (entry.isIntersecting) entry.target.classList.add('visible');
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ── AUTO HIDE ALERT ── */
const alertMsg = document.getElementById('alertMsg');
if (alertMsg) {
    setTimeout(() => {
        alertMsg.style.transition = '.5s';
        alertMsg.style.opacity = '0';
        setTimeout(() => alertMsg.remove(), 500);
    }, 4000);
}
</script>
</body>
</html>