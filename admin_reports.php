<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$reports = $conn->query("
    SELECT r.*, c.class_name 
    FROM reports r
    JOIN classes c ON r.class_id = c.id
    ORDER BY r.date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Reports</title>

<style>
body{
font-family:Poppins;
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
padding:30px;
}

h2{
text-align:center;
margin-bottom:30px;
}

table{
width:100%;
border-collapse:collapse;
background:rgba(255,255,255,0.1);
border-radius:15px;
overflow:hidden;
}

th{
background:rgba(0,0,0,0.2);
padding:15px;
}

td{
padding:15px;
text-align:center;
}

tr:hover{
background:rgba(255,255,255,0.1);
}

a{
color:white;
text-decoration:none;
background:rgba(255,255,255,0.2);
padding:8px 15px;
border-radius:10px;
}

a:hover{
background:white;
color:#764ba2;
}
</style>

</head>

<body>

<h2>📄 Attendance Reports</h2>

<table>
<tr>
<th>Class</th>
<th>Date</th>
<th>Download</th>
</tr>

<?php if($reports && $reports->num_rows > 0): ?>
    <?php while($r = $reports->fetch_assoc()): ?>
    <tr>
        <td><?php echo $r['class_name']; ?></td>
        <td><?php echo $r['date']; ?></td>
        <td>
            <a href="attendance_reports/<?php echo $r['file_name']; ?>" target="_blank">
                Download
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="3">No reports available</td>
</tr>
<?php endif; ?>

</table>

</body>
</html>