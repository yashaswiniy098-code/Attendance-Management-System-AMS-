<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

// Get teacher ID safely
$username = $_SESSION['teacher'];
$teacher_res = $conn->query("SELECT id FROM teachers WHERE username='$username'");

if (!$teacher_res || $teacher_res->num_rows == 0) {
    die("Teacher not found!");
}

$teacher_data = $teacher_res->fetch_assoc();
$teacher_id = $teacher_data['id'];

// Classes
$result = $conn->query("
    SELECT c.id, c.class_name, ts.subject
    FROM classes c 
    LEFT JOIN teacher_subjects ts 
        ON c.id = ts.class_id AND ts.teacher_id = '$teacher_id'
    ORDER BY c.class_name ASC
");

// Stats
$total_assigned = $conn->query("
    SELECT COUNT(*) as count 
    FROM teacher_subjects 
    WHERE teacher_id='$teacher_id'
")->fetch_assoc()['count'];

$total_students = $conn->query("
    SELECT COUNT(*) as total 
    FROM students s
    JOIN teacher_subjects ts ON ts.class_id = s.class_id
    WHERE ts.teacher_id = '$teacher_id'
")->fetch_assoc()['total'] ?? 0;

// TODAY DATE (for passing to attendance)
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Classes</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
font-family:'Poppins',sans-serif;
padding:80px 20px;
display:flex;
flex-direction:column;
align-items:center;
min-height:100vh;
color:white;
background:linear-gradient(to right,#667eea,#764ba2);
}

.top-right-nav{
position:absolute;
top:25px;
right:30px;
}

.calendar-link{
padding:12px 20px;
background:rgba(255,255,255,0.2);
color:white;
text-decoration:none;
border-radius:15px;
}

.stats-header{
display:flex;
gap:20px;
margin-bottom:30px;
}

.stat-item{text-align:center;}
.stat-number{font-size:2rem;font-weight:bold;}

.glass-container{
background:rgba(255,255,255,0.1);
padding:40px;
border-radius:20px;
width:100%;
max-width:1000px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:15px;
}

tr{
background:rgba(255,255,255,0.1);
}

.btn-group{
display:flex;
gap:8px;
flex-wrap:wrap;
}

.action-link{
padding:8px 12px;
background:rgba(255,255,255,0.2);
color:white;
text-decoration:none;
border-radius:10px;
font-size:0.9rem;
}

.action-link:hover{
background:white;
color:#764ba2;
}

.back-btn{
margin-top:30px;
display:inline-block;
padding:10px 20px;
border:1px solid white;
color:white;
text-decoration:none;
}
</style>
</head>

<body>

<div class="top-right-nav">
    <a href="calendar.php" class="calendar-link">📅 Calendar</a>
</div>

<div class="stats-header">
    <div class="stat-item">
        <div class="stat-number"><?php echo $total_assigned; ?></div>
        <div class="stat-label">Classes</div>
    </div>
    <div class="stat-item">
        <div class="stat-number"><?php echo $total_students; ?></div>
        <div class="stat-label">Students</div>
    </div>
</div>

<div class="glass-container">

<h2>📋 My Classes</h2>

<?php if ($result && $result->num_rows > 0): ?>

<table>
<tr>
<th>ID</th>
<th>Class</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): 
    $subject = $row['subject'] ?? "General";
?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>
<strong><?php echo htmlspecialchars($row['class_name']); ?></strong><br>
<span style="opacity:0.7;"><?php echo htmlspecialchars($subject); ?></span>
</td>

<td>
<div class="btn-group">

<!-- 🔥 FIXED: now passes date too -->
<a href="attendance.php?class_id=<?php echo $row['id']; ?>&date=<?php echo $today; ?>&subject=<?php echo urlencode($subject); ?>" class="action-link">📝 Attendance</a>

<a href="view_students.php?class_id=<?php echo $row['id']; ?>" class="action-link">👥 View</a>

<a href="charts.php?class_id=<?php echo $row['id']; ?>" class="action-link">📊 Charts</a>

<a href="download_report.php?class_id=<?php echo $row['id']; ?>&teacher_id=<?php echo $teacher_id; ?>&subject=<?php echo urlencode($subject); ?>" class="action-link">📄 PDF</a>

<a href="weekly_report.php?class_id=<?php echo $row['id']; ?>" class="action-link">📅 Weekly</a>

<a href="monthly_report.php?class_id=<?php echo $row['id']; ?>" class="action-link">🗓️ Monthly</a>

</div>
</td>

</tr>

<?php endwhile; ?>
</table>

<?php else: ?>
<p>No classes assigned</p>
<?php endif; ?>

<div style="text-align:center;">
<a href="teacher_dashboard.php" class="back-btn">← Back</a>
</div>

</div>

</body>
</html>