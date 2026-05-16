<?php
include "config.php";

if (!isset($_GET['class_id']) || empty($_GET['class_id'])) {
    die("Class ID missing.");
}

$class_id = (int) $_GET['class_id'];

// Fetch attendance stats (FIXED STATUS CONSISTENCY)
$result = $conn->query("
    SELECT students.name, 
    COUNT(CASE WHEN LOWER(attendance.status)='present' THEN 1 END) as present_days, 
    COUNT(attendance.id) as total_days 
    FROM students 
    LEFT JOIN attendance ON students.id = attendance.student_id 
    WHERE students.class_id = '$class_id' 
    GROUP BY students.id
");

$names = [];
$percentages = [];

while($row = $result->fetch_assoc()) {
    $names[] = $row['name'];

    $percent = ($row['total_days'] > 0)
        ? ($row['present_days'] / $row['total_days']) * 100
        : 0;

    $percentages[] = round($percent, 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Analytics</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #667eea, #764ba2);
    color: white;
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    width: 90%;
    max-width: 1000px;
    position: relative;
}

.back-link {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    border: 1px solid rgba(255,255,255,0.4);
}

.back-link:hover {
    background: white;
    color: #764ba2;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
}

canvas {
    background: white;
    border-radius: 15px;
    padding: 20px;
}
</style>
</head>

<body>

<div class="container">

    <a href="view_classes.php" class="back-link">← Back</a>

    <h2>Student Attendance Analytics</h2>

    <canvas id="chart"></canvas>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($names); ?>,
        datasets: [{
            label: 'Attendance %',
            data: <?php echo json_encode($percentages); ?>,
            backgroundColor: 'rgba(118,75,162,0.7)',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
</script>

</body>
</html>