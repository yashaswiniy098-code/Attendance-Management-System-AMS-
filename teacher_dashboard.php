<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $conn->query("SELECT id FROM teachers WHERE username='".$_SESSION['teacher']."'")->fetch_assoc()['id'];

$total_classes = $conn->query("SELECT COUNT(DISTINCT class_id) as count FROM teacher_subjects WHERE teacher_id='$teacher_id'")->fetch_assoc()['count'];

$total_students = $conn->query("SELECT COUNT(DISTINCT s.id) as count 
FROM students s 
JOIN classes c ON s.class_id=c.id 
JOIN teacher_subjects ts ON c.id=ts.class_id 
WHERE ts.teacher_id='$teacher_id'")->fetch_assoc()['count'];

$today_attendance = $conn->query("SELECT COUNT(*) as count 
FROM attendance a 
JOIN students s ON a.student_id=s.id 
JOIN classes c ON s.class_id=c.id 
JOIN teacher_subjects ts ON c.id=ts.class_id 
WHERE ts.teacher_id='$teacher_id' AND DATE(a.date)=CURDATE()")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
font-family:'Poppins',sans-serif;
min-height:100vh;
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
padding:30px;
}

.header{text-align:center;margin-bottom:40px;}
.header h1{font-size:2.8rem;font-weight:700;}
.header p{opacity:0.85;font-size:1.1rem;}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:40px;
}

.stat{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(15px);
padding:25px;
border-radius:20px;
text-align:center;
transition:0.3s;
}

.stat:hover{
transform:translateY(-8px);
background:rgba(255,255,255,0.2);
}

.stat h2{font-size:2.2rem;margin-bottom:5px;}
.stat span{font-size:0.9rem;opacity:0.8;}

.container{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:30px;
}

.card{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(20px);
padding:30px;
border-radius:25px;
width:320px;
text-align:center;
transition:0.4s;
}

.card:hover{
transform:translateY(-10px) scale(1.03);
background:rgba(255,255,255,0.2);
}

.card h3{margin-bottom:20px;font-size:1.3rem;}

.card a{
display:block;
margin:12px 0;
padding:14px;
border-radius:12px;
text-decoration:none;
color:#333;
font-weight:600;
background:rgba(255, 255, 255, 0.54);
border:1px solid rgba(255,255,255,0.6);
backdrop-filter:blur(10px);
transition:0.3s;
}

.card a:hover{
transform:translateY(-3px);
background:white;
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.logout a{
background:rgba(255,80,80,0.9);
color:white;
border:none;
}

.logout a:hover{
background:red;
}

.footer{
margin-top:50px;
text-align:center;
opacity:0.6;
font-size:0.9rem;
}
</style>
</head>

<body>

<div class="header">
<h1>🎓 Teacher Dashboard</h1>
<p>Welcome, <b><?php echo htmlspecialchars($_SESSION['teacher']); ?></b></p>
</div>

<div class="stats">
<div class="stat">
<h2><?php echo $total_classes; ?></h2>
<span>Classes</span>
</div>

<div class="stat">
<h2><?php echo $total_students; ?></h2>
<span>Students</span>
</div>

<div class="stat">
<h2><?php echo $today_attendance; ?></h2>
<span>Today's Attendance</span>
</div>
</div>

<div class="container">

<div class="card">
<h3>📅 Quick Access</h3>
<a href="calendar.php">📅 View Calendar</a>
</div>

<div class="card">
<h3>📋 Classes</h3>
<a href="add_class.php">➕ Create Class</a>
<a href="view_classes.php">👀 View Classes</a>
</div>

<div class="card">
<h3>📊 Reports</h3>
<a href="view_attendance.php">📋 Attendance Report</a>
</div>

<div class="card logout">
<h3>🔐 Logout</h3>
<a href="logout.php">🚪 Logout</a>
</div>

</div>

<div class="footer">
Smart Attendance System © <?php echo date('Y'); ?>
</div>

</body>
</html>