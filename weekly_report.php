<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$class_id = $_GET['class_id'];

// Improved Query for Weekly Report
$result = $conn->query("
    SELECT students.id, students.name, students.reg_no, 
    COUNT(CASE WHEN attendance.status='present' THEN 1 END) AS present_days,
    COUNT(attendance.id) AS total_days
    FROM students 
    LEFT JOIN attendance ON students.id = attendance.student_id
    WHERE students.class_id = '$class_id'
    AND attendance.date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY students.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Report | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* matching your reference CSS exactly */
        *{margin:0;padding:0;box-sizing:border-box;}

        body {
            font-family: 'Poppins', sans-serif;
            padding: 80px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: white;
            /* MATCHING YOUR REFERENCE GRADIENT */
            background: linear-gradient(to right, #667eea, #764ba2);
            background-attachment: fixed;
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 1000px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .subtitle {
            text-align: center;
            display: block;
            margin-bottom: 30px;
            opacity: 0.8;
            font-size: 0.9rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            border-bottom: 1px solid rgba(255,255,255,0.2);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        tr {
            background: rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: 0.3s;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        /* Progress Bar for Attendance Visual */
        .progress-wrapper {
            width: 100%;
            max-width: 120px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
            margin-top: 5px;
        }

        .progress-bar {
            height: 100%;
            background: #a78bfa; /* Soft purple progress */
            border-radius: 10px;
        }

        .back-btn {
            margin-top: 30px;
            display: inline-block;
            padding: 10px 25px;
            border: 1px solid white;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: white;
            color: #764ba2;
        }

        .status-text {
            font-size: 0.9rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="glass-container">
    <h2>📅 Weekly Attendance Report</h2>
    <span class="subtitle">Summary for the last 7 days</span>

    <table>
        <thead>
            <tr>
                <th>Reg No</th>
                <th>Student Name</th>
                <th>Attendance Ratio</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    $percentage = ($row['total_days'] > 0) ? ($row['present_days'] / $row['total_days']) * 100 : 0;
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['reg_no']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <div class="status-text"><?php echo $row['present_days']; ?> / <?php echo $row['total_days']; ?> Days</div>
                        <div class="progress-wrapper">
                            <div class="progress-bar" style="width: <?php echo $percentage; ?>%;"></div>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">No attendance records found for this week.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="text-align: center;">
        <a href="view_classes.php" class="back-btn">← Back to Classes</a>
    </div>
</div>

</body>
</html>