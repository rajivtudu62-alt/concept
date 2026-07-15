<?php
session_start();

if(!isset($_SESSION['teacher_id']))
{
    header("Location: teacherlogin.php");
    exit();
}

include("db.php");

$fee_not_submitted = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total
FROM student s
LEFT JOIN payment p
ON s.user_id = p.user_id
WHERE p.user_id IS NULL")
)['total'];

/* Dashboard Cards */

$total_students = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) total FROM student")
)['total'];

$total_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'")
)['total'] ?? 0;

$pending_fees = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Pending'")
)['total'] ?? 0;

$monthly_collection = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT SUM(amount) total
FROM payment
WHERE status='Paid'
AND MONTH(payment_date)=MONTH(CURDATE())
AND YEAR(payment_date)=YEAR(CURDATE())")
)['total'] ?? 0;

$class = $_GET['class'] ?? '';

if($class !== '')
{
    $class_safe = mysqli_real_escape_string($conn, $class);
    $students = mysqli_query($conn,
    "SELECT * FROM student
    WHERE class='$class_safe'
    ORDER BY student_name ASC");
}
else
{
    $students = mysqli_query($conn,
    "SELECT * FROM student
    ORDER BY student_name ASC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Concept Academy | Fees Management</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

:root{
  --blue-dark:#0d47a1;
  --blue:#1565c0;
  --blue-light:#e8f1ff;
  --ink:#1b2430;
  --muted:#64748b;
  --border:#e6eaf0;
  --bg:#f1f4f9;
  --card-bg:#ffffff;
  --purple:#6f42c1;
  --green:#198754;
  --orange:#fd7e14;
  --red:#dc3545;
  --radius-lg:18px;
  --radius-md:12px;
  --shadow:0 6px 18px rgba(19,38,73,.07);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',system-ui,sans-serif;
}

body{
  background:var(--bg);
  color:var(--ink);
}

/* Header */

.header{
  background:linear-gradient(135deg,var(--blue-dark),var(--blue));
  color:#fff;
  padding:18px 25px;
  border-radius:0 0 24px 24px;
  box-shadow:0 8px 20px rgba(13,71,161,.25);
  position:sticky;
  top:0;
  z-index:20;
}

.header-bar{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:16px;
  max-width:1200px;
  margin:0 auto;
}

.back-link{
  display:inline-flex;
  align-items:center;
  gap:8px;
  color:#fff;
  text-decoration:none;
  background:rgba(255,255,255,.15);
  padding:10px 16px;
  border-radius:12px;
  font-size:14px;
  font-weight:600;
  white-space:nowrap;
  transition:.2s;
  border:1px solid rgba(255,255,255,.25);
}

.back-link:hover{
  background:rgba(255,255,255,.28);
  transform:translateX(-2px);
}

.header-content{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:16px;
  flex:1;
}

.academy-logo{
  width:56px;
  height:56px;
  border-radius:50%;
  background:#fff;
  padding:4px;
  object-fit:cover;
  flex-shrink:0;
}

.header-text h1{
  font-size:22px;
  font-weight:700;
  letter-spacing:1.5px;
}

.header-text p{
  margin-top:2px;
  font-size:14px;
  opacity:.9;
}

.header-spacer{
  width:100px;
}

/* Layout */

.container{
  padding:22px;
  max-width:1200px;
  margin:0 auto;
}

/* Cards */

.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(210px,1fr));
  gap:18px;
  margin-top:6px;
}

.card{
  background:var(--card-bg);
  padding:22px;
  border-radius:var(--radius-lg);
  box-shadow:var(--shadow);
  transition:.25s;
  color:#fff;
  position:relative;
  overflow:hidden;
}

.card:hover{
  transform:translateY(-4px);
  box-shadow:0 12px 24px rgba(19,38,73,.14);
}

.card i{
  font-size:26px;
  margin-bottom:10px;
  opacity:.9;
}

.card h3{
  font-size:13px;
  font-weight:600;
  text-transform:uppercase;
  letter-spacing:.4px;
  opacity:.9;
}

.card h2{
  margin-top:8px;
  font-size:26px;
  font-weight:700;
}

.card1{ background:linear-gradient(135deg,#6f42c1,#8a63d2); }
.card2{ background:linear-gradient(135deg,#198754,#22a366); }
.card3{ background:linear-gradient(135deg,#fd7e14,#ffa245); }
.card4{ background:linear-gradient(135deg,#dc3545,#ef5a68); }

/* Filter box */

.filter-box{
  margin-top:22px;
  background:var(--card-bg);
  padding:18px;
  border-radius:var(--radius-lg);
  box-shadow:var(--shadow);
  display:flex;
  flex-wrap:wrap;
  gap:14px;
  align-items:center;
}

.filter-box select,
.filter-box input{
  padding:12px 14px;
  border:1px solid var(--border);
  border-radius:10px;
  flex:1;
  min-width:180px;
  font-size:14px;
  background:#fbfcfe;
  color:var(--ink);
}

.filter-box select:focus,
.filter-box input:focus{
  outline:2px solid var(--blue);
  outline-offset:1px;
  border-color:var(--blue);
}

.filter-box button{
  padding:12px 22px;
  border:none;
  border-radius:10px;
  background:var(--blue);
  color:#fff;
  cursor:pointer;
  font-weight:600;
  font-size:14px;
  transition:.2s;
  white-space:nowrap;
}

.filter-box button:hover{
  background:var(--blue-dark);
}

/* Table */

.table-box{
  margin-top:22px;
  background:var(--card-bg);
  padding:20px;
  border-radius:var(--radius-lg);
  box-shadow:var(--shadow);
  overflow:auto;
}

.title{
  margin-bottom:16px;
  font-size:19px;
  font-weight:700;
  color:var(--blue-dark);
  display:flex;
  align-items:center;
  gap:8px;
}

table{
  width:100%;
  border-collapse:collapse;
  min-width:560px;
}

th{
  background:var(--blue-light);
  color:var(--blue-dark);
  padding:13px 14px;
  text-align:center;
  font-size:13px;
  text-transform:uppercase;
  letter-spacing:.4px;
  font-weight:700;
  position:sticky;
  top:0;
}

th:first-child{ border-radius:10px 0 0 10px; text-align:left; }
th:last-child{ border-radius:0 10px 10px 0; }

td{
  padding:13px 14px;
  border-bottom:1px solid var(--border);
  text-align:center;
  font-size:14px;
}

td:first-child{
  text-align:left;
  font-weight:600;
}

tbody tr{
  transition:.15s;
}

tbody tr:hover{
  background:#f6f9ff;
}

.paid,
.pending{
  display:inline-flex;
  justify-content:center;
  align-items:center;
  width:100px;
  height:32px;
  border-radius:30px;
  font-weight:600;
  color:#fff;
  font-size:13px;
  gap:6px;
}

.paid{ background:var(--green); }
.pending{ background:var(--red); }

.btn{
  background:var(--green);
  color:#fff;
  padding:9px 16px;
  border-radius:8px;
  text-decoration:none;
  font-size:13px;
  font-weight:600;
  display:inline-flex;
  align-items:center;
  gap:6px;
  transition:.2s;
}

.btn:hover{
  background:#157347;
  transform:translateY(-1px);
}

.empty-state{
  text-align:center;
  padding:40px 16px;
  color:var(--muted);
}

.empty-state i{
  font-size:34px;
  margin-bottom:10px;
  color:#c6d0dc;
}

/* Responsive: stacked "card" table for small screens */

@media (max-width:700px){

  .header-text h1{ font-size:18px; }
  .header-text p{ font-size:12px; }
  .academy-logo{ width:44px; height:44px; }
  .back-link span{ display:none; }
  .back-link{ padding:10px 12px; }
  .header-spacer{ display:none; }

  .table-box{ padding:12px; overflow:visible; }

  table, thead, tbody, th, td, tr{ display:block; width:100%; }

  thead{
    position:absolute;
    top:-9999px;
    left:-9999px;
  }

  tbody tr{
    background:#fff;
    border:1px solid var(--border);
    border-radius:14px;
    margin-bottom:14px;
    padding:12px 14px;
    box-shadow:0 2px 8px rgba(19,38,73,.05);
  }

  td{
    display:flex;
    justify-content:space-between;
    align-items:center;
    text-align:right;
    border-bottom:1px dashed var(--border);
    padding:10px 4px;
  }

  td:last-child{ border-bottom:none; }

  td::before{
    content:attr(data-label);
    font-weight:700;
    color:var(--blue-dark);
    text-align:left;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.3px;
  }

  td:first-child{ text-align:right; }
}

@media (max-width:420px){
  .cards{ grid-template-columns:1fr 1fr; }
  .card h2{ font-size:20px; }
}

</style>
</head>

<body>

<div class="header">
  <div class="header-bar">

    <a href="teacher_dashboard.php" class="back-link">
      <i class="fas fa-arrow-left"></i>
      <span>Back to Dashboard</span>
    </a>

    <div class="header-content">
      <img src="Image/IMG/CONCEPTLOGO.jpeg" class="academy-logo" alt="Concept Academy logo">
      <div class="header-text">
        <h1>CONCEPT ACADEMY</h1>
        <p>💰 Fees Management</p>
      </div>
    </div>

    <div class="header-spacer"></div>

  </div>
</div>

<div class="container">

  <div class="cards">

    <div class="card card1">
      <i class="fas fa-user-graduate"></i>
      <h3>Total Students</h3>
      <h2><?php echo $total_students; ?></h2>
    </div>

    <div class="card card2">
      <i class="fas fa-money-bill-wave"></i>
      <h3>Total Collection</h3>
      <h2>₹<?php echo number_format((float)$total_collection); ?></h2>
    </div>

    <div class="card card3">
      <i class="fas fa-calendar-check"></i>
      <h3>Monthly Collection</h3>
      <h2>₹<?php echo number_format((float)$monthly_collection); ?></h2>
    </div>

    <div class="card card4">
      <i class="fas fa-exclamation-circle"></i>
      <h3>❌ Fee Not Submitted</h3>
      <h2><?php echo $fee_not_submitted; ?></h2>
    </div>

  </div>

  <form method="GET">
    <div class="filter-box">

      <select name="class">
        <option value="">All Classes</option>
        <?php for($c=6;$c<=12;$c++): ?>
          <option value="<?php echo $c; ?>" <?php echo ($class==$c)?'selected':''; ?>>
            Class <?php echo $c; ?>
          </option>
        <?php endfor; ?>
      </select>

      <input type="text" id="searchStudent" placeholder="🔍 Search student by name or ID">

      <button type="submit"><i class="fas fa-filter"></i> Filter</button>

    </div>
  </form>

  <div class="table-box">

    <div class="title">👨‍🎓 Student Fee Collection</div>

    <table id="studentTable">

      <thead>
      <tr>
        <th>Student Name</th>
        <th>User ID</th>
        <th>Class</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      </thead>

      <tbody>
      <?php
      $has_rows = false;
      while($row = mysqli_fetch_assoc($students)):
        $has_rows = true;

        $fee = mysqli_query($conn,
        "SELECT status
        FROM payment
        WHERE user_id='".mysqli_real_escape_string($conn,$row['user_id'])."'
        ORDER BY id DESC
        LIMIT 1");

        $fee_row = mysqli_fetch_assoc($fee);
        $is_paid = $fee_row && $fee_row['status']=="Paid";
      ?>

      <tr>
        <td data-label="Student Name"><?php echo htmlspecialchars($row['student_name']); ?></td>
        <td data-label="User ID"><?php echo htmlspecialchars($row['user_id']); ?></td>
        <td data-label="Class"><?php echo htmlspecialchars($row['class']); ?></td>
        <td data-label="Status">
          <?php if($is_paid): ?>
            <span class="paid"><i class="fas fa-check"></i> Paid</span>
          <?php else: ?>
            <span class="pending"><i class="fas fa-clock"></i> Pending</span>
          <?php endif; ?>
        </td>
        <td data-label="Action">
    <a class="btn"
       href="collect_fee.php?id=<?php echo urlencode($row['id']); ?>">
        <i class="fas fa-plus-circle"></i> Add Fee
    </a>
</td>
      </tr>

      <?php endwhile; ?>

      <?php if(!$has_rows): ?>
      <tr>
        <td colspan="5">
          <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>No students found for this filter.</p>
          </div>
        </td>
      </tr>
      <?php endif; ?>
      </tbody>

    </table>

  </div>

</div>

<script>
document.getElementById("searchStudent").addEventListener("keyup", function(){
  let value = this.value.toLowerCase();
  let rows = document.querySelectorAll("#studentTable tbody tr");

  rows.forEach((row) => {
    let text = row.textContent.toLowerCase();
    row.style.display = text.includes(value) ? "" : "none";
  });
});
</script>

</body>
</html>