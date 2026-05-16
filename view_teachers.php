<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            /* MIXED BACKGROUND: Midnight Blue + Deep Purple + Electric Cyan Glow */
            background: radial-gradient(circle at top right, #302b63, transparent),
                        radial-gradient(circle at bottom left, #0f0c29, transparent),
                        linear-gradient(135deg, #0f0c29 0%, #24243e 40%, #00d2ff 100%);
            background-attachment: fixed;
            background-size: cover;
            color: white;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        h1 {
            margin-top: 50px;
            font-weight: 300;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 210, 255, 0.5);
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin-top: 40px;
            padding: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 35px;
            width: 280px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            transition: 0.4s ease;
        }

        .card:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-10px);
            border-color: rgba(0, 210, 255, 0.5);
        }

        h3 {
            margin-top: 0;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #00d2ff; /* The accent color matching the background mix */
        }

        a {
            display: block;
            margin: 15px 0;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        a:hover {
            background: #00d2ff;
            color: #0f0c29;
            font-weight: bold;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.6);
        }

        .logout-btn {
            background: rgba(255, 71, 87, 0.15) !important;
            border-color: rgba(255, 71, 87, 0.3) !important;
        }

        .logout-btn:hover {
            background: #ff4757 !important;
            color: white !important;
            box-shadow: 0 0 20px rgba(255, 71, 87, 0.6) !important;
        }
    </style>
</head>
<body>

<h1>Control Panel</h1>
<p>Admin Session: <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong></p>

<div class="container">
    <div class="card">
        <h3>Staff Management</h3>
        <a href="add_teacher.php">Register Teacher</a>
        <a href="view_teachers.php">Records List</a>
    </div>

    <div class="card">
        <h3>Reports</h3>
        <a href="admin_view_attendance.php">Attendance Logs</a>
    </div>

    <div class="card">
        <h3>Security</h3>
        <a href="logout.php" class="logout-btn">Log Out</a>
    </div>
</div>

</body>
</html>