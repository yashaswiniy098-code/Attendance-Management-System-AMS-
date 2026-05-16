<?php
session_start();
include "config.php";

// 1. PROTECTION - Ensure only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// 2. CAPTURE SEARCH FILTERS
$f_date    = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';
$f_class   = isset($_GET['class']) ? mysqli_real_escape_string($conn, $_GET['class']) : '';
$f_teacher = isset($_GET['teacher']) ? mysqli_real_escape_string($conn, $_GET['teacher']) : '';

/**
 * 3. THE MASTER QUERY
 * We use 't.username' because that is the column you confirmed exists.
 */
$query = "SELECT 
            a.date, 
            a.status, 
            s.name AS student_name, 
            s.reg_no, 
            c.class_name, 
            t.username AS teacher_username
          FROM attendance a
          INNER JOIN students s ON a.student_id = s.id
          INNER JOIN classes c ON s.class_id = c.id
          INNER JOIN teachers t ON c.teacher_id = t.id
          WHERE 1=1";

// Apply dynamic search logic
if ($f_date)    $query .= " AND a.date = '$f_date'";
if ($f_class)   $query .= " AND c.class_name LIKE '%$f_class%'";
if ($f_teacher) $query .= " AND t.username LIKE '%$f_teacher%'";

$query .= " ORDER BY a.date DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Logs | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #00d2ff;
            --present: #2ed573;
            --absent: #ff4757;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #24243e, #302b63, #0f0c29);
            color: white;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            max-width: 1200px;
            margin: 20px auto;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .input-group label { display: block; font-size: 0.75rem; color: var(--accent); margin-bottom: 8px; text-transform: uppercase; }
        .input-group input {
            width: 100%;
            padding: 10px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            color: white;
            box-sizing: border-box;
        }

        .search-btn {
            background: #6a11cb;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            align-self: end;
        }

        .search-btn:hover { background: #2575fc; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid rgba(255,255,255,0.1); color: var(--accent); font-size: 0.85rem; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        
        .status { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .present { background: rgba(46, 213, 115, 0.2); color: var(--present); border: 1px solid var(--present); }
        .absent { background: rgba(255, 71, 87, 0.2); color: var(--absent); border: 1px solid var(--absent); }

        .back-btn { display: inline-block; margin-top: 30px; color: #aaa; text-decoration: none; font-size: 0.9rem; }
        .back-btn:hover { color: white; }
    </style>
</head>
<body>

<div class="glass-card">
    <h2 style="margin-top:0;">Detailed Attendance Logs</h2>

    <form method="GET">
        <div class="filter-grid">
            <div class="input-group">
                <label>Date</label>
                <input type="date" name="date" value="<?php echo $f_date; ?>">
            </div>
            <div class="input-group">
                <label>Class Name</label>
                <input type="text" name="class" placeholder="e.g. Science" value="<?php echo $f_class; ?>">
            </div>
            <div class="input-group">
                <label>Teacher (Username)</label>
                <input type="text" name="teacher" placeholder="Search teacher..." value="<?php echo $f_teacher; ?>">
            </div>
            <button type="submit" class="search-btn">Filter Records</button>
        </div>
    </form>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Reg No</th>
                    <th>Class</th>
                    <th>Teacher</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                        <td><strong><?php echo htmlspecialchars($row['student_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['teacher_username']); ?></td>
                        <td>
                            <span class="status <?php echo ($row['status'] == 'present') ? 'present' : 'absent'; ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 50px; opacity: 0.5;">No attendance matches found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align: center;">
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>