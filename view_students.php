<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$class_id = $_GET['class_id'];
$date = date("Y-m-d");
$message = "";

// Fetch students
$students = $conn->query("SELECT * FROM students WHERE class_id='$class_id'");

// SAVE ATTENDANCE (ALL PRESENT)
if (isset($_POST['save'])) {
    foreach ($_POST['students'] as $student_id) {
        $conn->query("INSERT INTO attendance (student_id, date, status) 
                      VALUES ('$student_id', '$date', 'present')");
    }
    $message = "Attendance Saved Successfully for " . $date;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
font-family:'Poppins',sans-serif;
padding:40px;
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
display:flex;
justify-content:center;
min-height:100vh;
}

.container{
background:rgba(255,255,255,0.12);
backdrop-filter:blur(15px);
padding:30px;
border-radius:20px;
width:100%;
max-width:850px;
box-shadow:0 15px 40px rgba(0,0,0,0.3);
}

h2{
text-align:center;
margin-bottom:10px;
}

.date{
text-align:center;
opacity:0.8;
margin-bottom:20px;
}

.alert{
background:rgba(76,175,80,0.3);
padding:12px;
border-radius:10px;
text-align:center;
margin-bottom:15px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
text-align:left;
padding:15px;
background:rgba(0,0,0,0.2);
font-weight:600;
}

td{
padding:15px;
}

tr{
background:rgba(255,255,255,0.1);
border-bottom:8px solid transparent;
}

tr:hover{
background:rgba(255,255,255,0.2);
}

button{
margin-top:20px;
padding:15px;
width:100%;
border:none;
border-radius:12px;
background:white;
color:#764ba2;
font-weight:600;
font-size:1rem;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

.back-btn{
display:block;
text-align:center;
margin-top:20px;
color:white;
text-decoration:none;
opacity:0.8;
}
</style>
</head>

<body>

<div class="container">

<h2>📋 Attendance</h2>
<div class="date">📅 <?php echo $date; ?></div>

<?php if($message): ?>
<div class="alert"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST">

<table>
<thead>
<tr>
<th>#</th>
<th>Student Name</th>
<th>Reg No</th>
</tr>
</thead>

<tbody>
<?php 
$i = 1;
while($row = $students->fetch_assoc()):
?>
<tr>
<td><?php echo $i++; ?></td>

<td>
<?php echo htmlspecialchars($row['name']); ?>
<input type="hidden" name="students[]" value="<?php echo $row['id']; ?>">
</td>

<td><?php echo htmlspecialchars($row['reg_no']); ?></td>
</tr>
<?php endwhile; ?>
</tbody>

</table>

<button name="save">Save Attendance</button>

</form>

<a href="view_classes.php" class="back-btn">← Back to Classes</a>

</div>

</body>
</html>