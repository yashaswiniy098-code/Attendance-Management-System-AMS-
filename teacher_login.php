<?php
session_start();
include "config.php";

$error = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Note: Use prepared statements in production to prevent SQL Injection
    $result = $conn->query("SELECT * FROM teachers WHERE username='$username' AND password='$password'");

    if ($result->num_rows > 0) {
        $_SESSION['teacher'] = $username;
        header("Location: teacher_dashboard.php");
        exit();
    } else {
        $error = "Invalid Teacher Login!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Portal | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* THE ANIMATED BACKGROUND */
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
            overflow: hidden;
            background: linear-gradient(-45deg, #4facfe, #00f2fe, #302b63, #0f0c29);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 380px;
            border-radius: 28px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            text-align: center;
            z-index: 1;
        }

        h2 {
            margin-top: 0;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 30px;
        }

        .error-msg {
            background: rgba(255, 71, 87, 0.3);
            color: #fff;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #00f2fe;
        }

        /* BUTTON BASE STYLES */
        .btn {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.4s;
            display: block;
            text-decoration: none;
            box-sizing: border-box;
            border: none;
        }

        .btn-login {
            background: #fff;
            color: #302b63;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
        }

        /* NEW LOGOUT BUTTON STYLE */
        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            margin-top: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-size: 0.9rem;
        }

        .btn-logout:hover {
            background: rgba(255, 71, 87, 0.3);
            border-color: rgba(255, 71, 87, 0.5);
        }

        .footer-text {
            margin-top: 25px;
            font-size: 0.8rem;
            opacity: 0.6;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Teacher Portal</h2>

    <?php if($error != ""): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter teacher ID" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button name="login" type="submit" class="btn btn-login">Access Dashboard</button>
    </form>

    <a href="logout.php" class="btn btn-logout">Logout</a>

    <div class="footer-text">Secure Access Control</div>
</div>

</body>
</html>