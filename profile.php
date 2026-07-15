<?php
session_start();
include("db.php");

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacherlogin.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$success = "";

if (isset($_POST['update'])) {
    $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $mobile       = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $subject      = mysqli_real_escape_string($conn, $_POST['subject']);

    // Handle photo upload (optional)
    $photo_sql = "";
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed) && $_FILES['photo']['size'] <= 2 * 1024 * 1024) {
            $new_name = "teacher_" . $teacher_id . "_" . time() . "." . $ext;
            $upload_path = "uploads/teachers/" . $new_name;

            if (!is_dir("uploads/teachers")) {
                mkdir("uploads/teachers", 0755, true);
            }

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $photo_sql = ", photo='$upload_path'";
            }
        }
    }

    mysqli_query($conn, "
        UPDATE teachers
        SET teacher_name='$teacher_name',
            mobile='$mobile',
            email='$email',
            subject='$subject'
            $photo_sql
        WHERE id='$teacher_id'
    ");

    $success = "Profile Updated Successfully!";
}

$query = mysqli_query($conn, "SELECT * FROM teachers WHERE id='$teacher_id'");
$row = mysqli_fetch_assoc($query);

// Stats (with safe fallbacks if columns/tables don't exist yet)
$total_classes  = $row['total_classes']  ?? 0;
$experience     = $row['experience']     ?? 0;
$subject_name   = $row['subject']        ?? 'Not Set';
$photo_path = !empty($row['photo'])
    ? "uploads/teachers/" . $row['photo']
    : "Image/default-user.png";

// Total students (overall count — not subject-filtered, since students table has no subject column)
$students_count = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM student");
if ($res) {
    $students_count = (int) mysqli_fetch_assoc($res)['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Profile – Concept Academy</title>
<style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

    :root {
        --navy: #0d2b6b;
        --blue: #1A56DB;
        --blue-lt: #3B82F6;
        --green: #10B981;
        --purple: #8B5CF6;
        --gold: #F59E0B;
        --bg: #F4F6FB;
        --text: #1E293B;
        --muted: #64748B;
        --border: #E2E8F0;
    }

    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
    }

    .page { max-width: 1100px; margin: 30px auto; padding: 0 20px 60px; }

    /* ── Banner ── */
    .banner {
        background: linear-gradient(120deg, var(--navy), var(--blue));
        border-radius: 18px;
        padding: 56px 40px 36px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 28px;
        position: relative;
        overflow: hidden;
        margin-bottom: 26px;
    }

    .banner::before {
        content: "";
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }

    .banner-photo {
        width: 100px; height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.6);
        flex-shrink: 0;
    }

    .banner-info h1 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .banner-info p {
        color: rgba(255,255,255,0.75);
        font-size: 14px;
        margin-bottom: 14px;
    }

    .banner-meta {
        display: flex;
        gap: 26px;
        flex-wrap: wrap;
        font-size: 13px;
        color: rgba(255,255,255,0.9);
    }

    .banner-meta span { display:block; color: rgba(255,255,255,0.6); font-size: 11px; }

    .back-btn {
        position: absolute;
        top: 24px;
        left: 30px;
        background: rgba(255,255,255,0.15);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: background .2s;
    }

    .back-btn:hover { background: rgba(255,255,255,0.25); }

    /* ── Stats ── */
    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 26px;
    }

    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }

    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: #fff;
        flex-shrink: 0;
    }

    .stat-card:nth-child(1) .stat-icon { background: var(--blue); }
    .stat-card:nth-child(2) .stat-icon { background: var(--green); }
    .stat-card:nth-child(3) .stat-icon { background: var(--purple); }
    .stat-card:nth-child(4) .stat-icon { background: var(--gold); }

    .stat-card h3 { font-size: 22px; font-weight: 700; line-height: 1; }
    .stat-card p { font-size: 12px; color: var(--muted); margin-top: 4px; }

    /* ── Grid layout ── */
    .grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 24px;
    }

    .card {
        background: #fff;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }

    .card h2 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }

    label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 6px;
        margin-top: 16px;
    }

    input[type=text], input[type=email] {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--border);
        border-radius: 9px;
        font-size: 14px;
        transition: border-color .2s;
    }

    input:focus { outline:none; border-color: var(--blue); }

    input[readonly] { background: #f1f5f9; color: var(--muted); }

    input[type=file] {
        width: 100%;
        padding: 9px;
        border: 1px dashed var(--border);
        border-radius: 9px;
        font-size: 13px;
    }

    .hint { font-size: 12px; color: var(--muted); margin-top: 4px; }

    button.submit-btn {
        width: 100%;
        margin-top: 24px;
        padding: 13px;
        background: var(--blue);
        color: #fff;
        border: none;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    button.submit-btn:hover { background: var(--navy); }

    .success {
        background: #DCFCE7;
        color: #15803D;
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 10px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ── Preview card ── */
    .preview-photo-wrap { text-align: center; }

    .preview-photo {
        width: 110px; height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--blue-lt);
        margin-bottom: 12px;
    }

    .preview-name { font-size: 18px; font-weight: 700; text-align:center; }

    .preview-badge {
        display: inline-block;
        background: #DBEAFE;
        color: var(--blue);
        font-size: 12px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 20px;
        margin: 6px auto 16px;
        text-align: center;
    }

    .preview-badge-wrap { text-align: center; }

    .preview-detail {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        color: var(--text);
        padding: 10px 0;
        border-top: 1px solid var(--border);
    }

    .preview-detail:first-of-type { border-top: none; }

    @media (max-width: 850px) {
        .stats { grid-template-columns: repeat(2, 1fr); }
        .grid { grid-template-columns: 1fr; }
        .banner { flex-direction: column; text-align: center; }
        .banner-meta { justify-content: center; }
        .back-btn { position: static; display: inline-block; margin-bottom: 16px; }
    }
</style>
</head>
<body>

<div class="page">

    <!-- Banner -->
    <div class="banner">
        <a href="teacher_dashboard.php" class="back-btn">← Back to Dashboard</a>
        <img src="<?php echo htmlspecialchars($photo_path); ?>" class="banner-photo" alt="Teacher">
        <div class="banner-info">
            <h1>Teacher Profile</h1>
            <p>Manage your personal information</p>
            <div class="banner-meta">
                <div><?php echo htmlspecialchars($row['user_id']); ?><span>User ID</span></div>
                <div><?php echo htmlspecialchars($row['email']); ?><span>Email</span></div>
                <div><?php echo htmlspecialchars($row['mobile']); ?><span>Mobile</span></div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon">🎓</div>
            <div><h3><?php echo $total_classes; ?></h3><p>Total Classes</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div><h3><?php echo $students_count; ?></h3><p>Total Students</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div><h3><?php echo $experience; ?>+</h3><p>Years Experience</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div><h3 style="font-size:15px;"><?php echo htmlspecialchars($subject_name); ?></h3><p>Specialization</p></div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid">

        <!-- Update Form -->
        <div class="card">
            <h2>👤 Update Profile</h2>

            <?php if ($success): ?>
                <div class="success">✅ <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <label>Teacher Name</label>
                <input type="text" name="teacher_name" value="<?php echo htmlspecialchars($row['teacher_name']); ?>" required>

                <label>Mobile</label>
                <input type="text" name="mobile" value="<?php echo htmlspecialchars($row['mobile']); ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

                <label>Subject</label>
                <input type="text" name="subject" value="<?php echo htmlspecialchars($row['subject']); ?>" required>

                <label>User ID</label>
                <input type="text" value="<?php echo htmlspecialchars($row['user_id']); ?>" readonly>

                <label>Profile Photo</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.gif">
                <p class="hint">JPG, PNG or GIF (Max. 2MB)</p>

                <button type="submit" name="update" class="submit-btn">💾 Update Profile</button>
            </form>
        </div>

        <!-- Profile Preview -->
        <div class="card">
            <h2>👁 Profile Preview</h2>

            <div class="preview-photo-wrap">
                <img src="<?php echo htmlspecialchars($photo_path); ?>" class="preview-photo" alt="Preview">
                <div class="preview-name"><?php echo htmlspecialchars($row['teacher_name']); ?></div>
                <div class="preview-badge-wrap">
                    <span class="preview-badge"><?php echo htmlspecialchars($row['subject']); ?> Teacher</span>
                </div>
            </div>

            <div class="preview-detail">📧 <?php echo htmlspecialchars($row['email']); ?></div>
            <div class="preview-detail">📞 <?php echo htmlspecialchars($row['mobile']); ?></div>
            <div class="preview-detail">🪪 User ID: <?php echo htmlspecialchars($row['user_id']); ?></div>
        </div>

    </div>

</div>

</body>
</html>