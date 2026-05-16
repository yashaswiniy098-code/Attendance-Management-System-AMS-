<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$class_id = $_GET['class_id'];
$current_month = date('F Y');

// Improved Query for Monthly Report
$result = $conn->query("
    SELECT students.id, students.name, students.reg_no, 
    COUNT(CASE WHEN attendance.status='present' THEN 1 END) AS present_days,
    COUNT(attendance.id) AS total_days
    FROM students 
    LEFT JOIN attendance ON students.id = attendance.student_id
    WHERE students.class_id = '$class_id'
    AND MONTH(attendance.date) = MONTH(CURDATE())
    AND YEAR(attendance.date) = YEAR(CURDATE())
    GROUP BY students.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 50px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: white;
            /* STATIC TEAL-TO-BLUE GRADIENT */
            background: linear-gradient(to right, #43cea2, #185a9d);
            background-attachment: fixed;
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 1000px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        h2 {
            text-align: center;
            margin-top: 0;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            display: block;
            font-size: 1.1rem;
            opacity: 0.8;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        th {
            background: rgba(0, 0, 0, 0.15);
            padding: 20px;
            text-align: left;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr {
            background: rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: scale(1.01);
        }

        td {
            padding: 22px;
            font-size: 1.1rem;
            vertical-align: middle;
        }

        /* Monthly Progress Bar */
        .progress-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .progress-wrapper {
            flex-grow: 1;
            max-width: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            height: 12px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: #43cea2; /* Teal highlight */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(67, 206, 162, 0.5);
        }

        .stats-text {
            font-weight: 600;
            font-size: 1.1rem;
            min-width: 80px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 40px;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 12px 35px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 15px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: white;
            color: #185a9d;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<div class="glass-container">
    <h2>Monthly Attendance Summary</h2>
    <span class="subtitle">Data for <?php echo $current_month; ?></span>

    <table>
        <thead>
            <tr>
                <th style="border-radius: 15px 0 0 15px;">Reg No</th>
                <th>Student Name</th>
                <th style="border-radius: 0 15px 15px 0;">Attendance Performance</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): 
                $percentage = ($row['total_days'] > 0) ? ($row['present_days'] / $row['total_days']) * 100 : 0;
            ?>
            <tr>
                <td style="border-radius: 15px 0 0 15px;"><strong><?php echo htmlspecialchars($row['reg_no']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td style="border-radius: 0 15px 15px 0;">
                    <div class="progress-container">
                        <span class="stats-text"><?php echo $row['present_days'] . " / " . $row['total_days']; ?></span>
                        <div class="progress-wrapper">
                            <div class="progress-bar" style="width: <?php echo $percentage; ?>%;"></div>
                        </div>
                        <span style="font-size: 0.9rem; opacity: 0.8;"><?php echo round($percentage); ?>%</span>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="text-align: center;">
        <a href="view_classes.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>