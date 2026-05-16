<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include __DIR__ . "/config.php";

if (!$conn) {
    die("Database connection not working!");
}

$error = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Note: Consider using prepared statements for security!
    $result = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if ($result && $result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Login!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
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
            padding: 45px;
            width: 100%;
            max-width: 420px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        h2 {
            margin-top: 0;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .error-msg {
            background: rgba(255, 71, 87, 0.3);
            color: #fff;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-group {
            text-align: left;
            margin-bottom: 25px;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 16px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: white;
            font-size: 1.1rem;
            outline: none;
            box-sizing: border-box;
        }

        /* BUTTON STYLES */
        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.4s;
            display: block;
            text-decoration: none;
            box-sizing: border-box;
        }

        .btn-login {
            background: #ffffff;
            color: #0f0c29;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.9);
        }

        /* NEW LOGOUT BUTTON STYLE */
        .btn-logout {
            background: rgba(255, 71, 87, 0.2);
            color: #ffffff;
            margin-top: 15px;
            border: 1px solid rgba(255, 71, 87, 0.5);
        }

        .btn-logout:hover {
            background: rgba(255, 71, 87, 0.4);
            transform: translateY(-2px);
        }

        .footer-tag {
            margin-top: 30px;
            font-size: 0.85rem;
            opacity: 0.6;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>

    <?php if($error != ""): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Admin Username</label>
            <input type="text" name="username" placeholder="Enter username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login" class="btn btn-login">Login to Dashboard</button>
    </form>

    <a href="logout.php" class="btn btn-logout">Logout </a>

    <div class="footer-tag">Administrative Access Only</div>
</div>

</body>
</html>