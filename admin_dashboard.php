<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$error = "";

// CREATE CLASS
if (isset($_POST['add_class'])) {
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $check = mysqli_query($conn, "SELECT id FROM classes WHERE class_name='$class_name'");
    
    if (mysqli_num_rows($check) > 0) {
        $error = "Class already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO classes (class_name) VALUES ('$class_name')");
        $message = "Class created successfully!";
    }
}

// ADD TEACHER
if (isset($_POST['add_teacher'])) {
    $user = $_POST['t_username'];
    $pass = $_POST['t_password'];

    mysqli_query($conn, "INSERT INTO teachers (username,password) VALUES ('$user','$pass')");
    $message = "Teacher added!";
}

// ADD STUDENT
if (isset($_POST['add_student'])) {
    $name = $_POST['s_name'];
    $reg  = $_POST['s_reg'];
    $cid  = $_POST['class_id'];

    mysqli_query($conn, "INSERT INTO students (name,reg_no,class_id) VALUES ('$name','$reg','$cid')");
    $message = "Student added!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#667eea,#764ba2);
margin:0;
color:white;
padding:30px;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h2{
margin:0;
}

.logout{
padding:10px 18px;
border-radius:10px;
border:1px solid white;
text-decoration:none;
color:white;
}

.container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:25px;
}

.card{
background:rgba(255,255,255,0.1);
padding:25px;
border-radius:20px;
backdrop-filter:blur(15px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.card h3{
margin-bottom:15px;
}

input,select{
width:100%;
padding:12px;
margin:8px 0;
border-radius:10px;
border:none;
outline:none;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:12px;
background:white;
color:#764ba2;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#f1f1f1;
transform:translateY(-2px);
}

.msg{
text-align:center;
margin-bottom:15px;
font-weight:600;
}

.success{color:#2ed573;}
.error{color:#ff4757;}
</style>

</head>

<body>

<div class="header">
<h2>🎓 Admin Dashboard</h2>
<a href="logout.php" class="logout">Logout</a>
</div>

<?php if($message): ?><div class="msg success"><?php echo $message; ?></div><?php endif; ?>
<?php if($error): ?><div class="msg error"><?php echo $error; ?></div><?php endif; ?>

<div class="container">

<!-- CLASS -->
<div class="card">
<h3>🏫 Create Class</h3>
<form method="POST">
<input type="text" name="class_name" placeholder="Class Name" required>
<button name="add_class">Create</button>
</form>
</div>

<!-- TEACHER -->
<div class="card">
<h3>👨‍🏫 Add Teacher</h3>
<form method="POST">
<input type="text" name="t_username" placeholder="Username" required>
<input type="password" name="t_password" placeholder="Password" required>
<button name="add_teacher">Add Teacher</button>
</form>
</div>

<!-- STUDENT -->
<div class="card">
<h3>👤 Add Student</h3>
<form method="POST">
<input type="text" name="s_name" placeholder="Student Name" required>
<input type="text" name="s_reg" placeholder="Reg No" required>

<select name="class_id" required>
<option value="">Select Class</option>
<?php
$res = mysqli_query($conn,"SELECT * FROM classes");
while($c=mysqli_fetch_assoc($res)){
echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
}
?>
</select>

<button name="add_student">Add Student</button>
</form>
</div>

<!-- REPORT -->
<div class="card">
<h3>📄 Attendance Report</h3>

<form method="GET" action="download_report.php" target="_blank">

<label>Class</label>
<select name="class_id" required>
<option value="">Select</option>
<?php
$res = mysqli_query($conn,"SELECT * FROM classes");
while($c=mysqli_fetch_assoc($res)){
echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
}
?>
</select>

<label>Teacher</label>
<select name="teacher_id" required>
<option value="">Select</option>
<?php
$res = mysqli_query($conn,"SELECT * FROM teachers");
while($t=mysqli_fetch_assoc($res)){
echo "<option value='{$t['id']}'>{$t['username']}</option>";
}
?>
</select>

<label>Subject</label>
<select name="subject" required>
<option value="">Select</option>
<?php
$res = mysqli_query($conn,"SELECT DISTINCT subject FROM teacher_subjects");
while($s=mysqli_fetch_assoc($res)){
echo "<option value='{$s['subject']}'>{$s['subject']}</option>";
}
?>
</select>

<label>Date</label>
<input type="date" name="date" required>

<button>Download Absentees PDF</button>

</form>
</div>

</div>

</body>
</html>