<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

// Security: Cast class_id to integer
$class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$message = "";

if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);

    $conn->query("INSERT INTO students (class_id, reg_no, name) VALUES ('$class_id','$reg_no','$name')");
    $message = "Student Added Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Students | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
            /* SOFT PURPLE GRADIENT - Matches other pages */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 45px;
            width: 100%;
            max-width: 450px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            text-align: center;
        }

        h2 {
            margin-top: 0;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .alert {
            background: rgba(76, 175, 80, 0.2); /* Soft green for success */
            padding: 12px;
            border-radius: 12px;
            font-size: 1rem;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-group {
            text-align: left;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 1rem;
            font-weight: 500;
            opacity: 0.9;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffffff;
        }

        button {
            width: 100%;
            padding: 16px;
            background: #ffffff;
            color: #764ba2; /* Matches the theme */
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.4s;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            background: #f8f9fa;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 1rem;
            padding: 8px 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            transition: 0.3s;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h2>Add New Student</h2>

    <?php if($message != ""): ?>
        <div class="alert"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Student Full Name</label>
            <input type="text" name="name" placeholder="e.g. John Doe" required>
        </div>

        <div class="form-group">
            <label>Registration Number</label>
            <input type="text" name="reg_no" placeholder="e.g. 2024-001" required>
        </div>

        <button name="add" type="submit">Add to Class</button>
    </form>

    <a href="view_classes.php" class="back-link">← Back to Classes</a>
</div>

</body>
</html>