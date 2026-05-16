<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Attendance System</title>
    <style>
        /* Core Reset & Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Modern Purple Gradient */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        /* Container Box */
        .box {
            background: rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 20px;
            backdrop-filter: blur(10px); /* Glassmorphism effect */
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            width: 350px;
            text-align: center;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 2rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Button Styling */
        a {
            display: block;
            margin: 15px auto;
            padding: 12px;
            background: white;
            color: #764ba2; /* Matching the purple theme */
            text-decoration: none;
            font-weight: bold;
            border-radius: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Hover Effects */
        a:hover {
            transform: translateY(-3px);
            background: #f0f0f0;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            color: #5a3a7e;
        }

        a:active {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Smart Attendance</h1>
    <a href="admin_login.php">Admin Login</a>
    <a href="teacher_login.php">Teacher Login</a>
</div>

</body>
</html>