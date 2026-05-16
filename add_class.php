<?php
session_start();
include "config.php";

// ✅ TEACHER ACCESS ONLY
if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

// Get teacher details
$username = $_SESSION['teacher'];
$teacher_res = mysqli_query($conn, "SELECT id, username FROM teachers WHERE username='$username'");
$teacher_data = mysqli_fetch_assoc($teacher_res);
$teacher_id = $teacher_data['id'];

// Initialize variables
$message = $error = $success_message = "";
$teacher_classes = [];

// Handle form submission
if (isset($_POST['add'])) {
    $class_id = (int)$_POST['class_id'];
    $subject_name = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    
    // Validation
    if ($class_id <= 0) {
        $error = "❌ Please select a valid class!";
    } elseif (empty($subject_name)) {
        $error = "❌ Subject name cannot be empty!";
    } elseif (strlen($subject_name) < 2) {
        $error = "❌ Subject name must be at least 2 characters!";
    } else {
        // Get class name for better messages
        $class_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT class_name FROM classes WHERE id='$class_id'"));
        $class_name = $class_info['class_name'];
        
        // Check if teacher already has this combination
        $check_duplicate = mysqli_query($conn, "SELECT id FROM teacher_subjects WHERE teacher_id='$teacher_id' AND class_id='$class_id' AND subject='$subject_name'");
        
        if (mysqli_num_rows($check_duplicate) > 0) {
            $error = "❌ You already teach '$subject_name' for '$class_name'!";
        } else {
            // ✅ CREATE teacher-class-subject assignment
            if (mysqli_query($conn, "INSERT INTO teacher_subjects (teacher_id, class_id, subject) VALUES ('$teacher_id', '$class_id', '$subject_name')")) {
                $success_message = "✅ '$subject_name' for '$class_name' created successfully!<br>🔗 <a href='attendance.php?class_id=$class_id' style='color:#2ed573;font-weight:600;'>Start Marking Attendance →</a>";
                
                // Refresh teacher classes
                $teacher_classes_res = mysqli_query($conn, "SELECT c.class_name, ts.subject FROM teacher_subjects ts JOIN classes c ON ts.class_id=c.id WHERE ts.teacher_id='$teacher_id' ORDER BY ts.created_at DESC LIMIT 5");
                while($tc = mysqli_fetch_assoc($teacher_classes_res)) {
                    $teacher_classes[] = $tc;
                }
            } else {
                $error = "❌ Database error. Please try again!";
            }
        }
    }
}

// Fetch teacher's existing classes for preview
$teacher_classes_res = mysqli_query($conn, "SELECT c.class_name, ts.subject FROM teacher_subjects ts JOIN classes c ON ts.class_id=c.id WHERE ts.teacher_id='$teacher_id' ORDER BY ts.created_at DESC LIMIT 5");
while($tc = mysqli_fetch_assoc($teacher_classes_res)) {
    $teacher_classes[] = $tc;
}

// Fetch all available classes
$all_classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Class & Subject | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ✅ SAME ANIMATED BACKGROUND */
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            overflow: hidden;
            background: linear-gradient(-45deg, #4facfe, #00f2fe, #302b63, #0f0c29);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 45px;
            width: 100%;
            max-width: 480px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4facfe, #00f2fe, #302b63);
            border-radius: 30px 30px 0 0;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-top: 0;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 15px;
            font-size: 1.9rem;
            text-shadow: 0 3px 15px rgba(0,0,0,0.4);
        }

        .subtitle {
            opacity: 0.85;
            margin-bottom: 30px;
            font-size: 1rem;
            letter-spacing: 1px;
            font-weight: 400;
        }

        /* Enhanced Alerts */
        .alert {
            padding: 18px 25px;
            border-radius: 18px;
            font-size: 1rem;
            margin-bottom: 25px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: bounceIn 0.7s ease-out;
            line-height: 1.5;
        }

        .alert.success {
            background: rgba(46, 213, 115, 0.25);
            border-color: rgba(46, 213, 115, 0.6);
            color: #2ed573;
        }

        .alert.error {
            background: rgba(255, 71, 87, 0.25);
            border-color: rgba(255, 71, 87, 0.6);
            color: #ff4757;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }

        .form-group {
            text-align: left;
            margin-bottom: 28px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            opacity: 0.95;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        input[type="text"], select {
            width: 100%;
            padding: 18px 22px;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 18px;
            color: white;
            font-size: 1.05rem;
            outline: none;
            box-sizing: border-box;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-weight: 400;
        }

        input[type="text"]::placeholder, select::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }

        input[type="text"]:focus, select:focus {
            background: rgba(255, 255, 255, 0.22);
            border-color: #00f2fe;
            box-shadow: 0 0 25px rgba(0, 242, 254, 0.4);
            transform: translateY(-3px);
        }

        option {
            background: #302b63;
            color: white;
            padding: 12px;
        }

        /* Enhanced Buttons */
        .btn {
            width: 100%;
            padding: 20px 30px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.15rem;
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            display: block;
            text-decoration: none;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
        }

        .btn-create {
            background: linear-gradient(135deg, #ffffff, #f0f2f5);
            color: #302b63;
            font-size: 1.2rem;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.4);
        }

        .btn-create:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 45px rgba(0, 242, 254, 0.6);
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
        }

        .btn-logout {
            background: linear-gradient(135deg, rgba(255, 71, 87, 0.25), rgba(255, 71, 87, 0.15));
            color: white;
            border: 2px solid rgba(255, 71, 87, 0.5);
            font-size: 1rem;
            backdrop-filter: blur(15px);
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, rgba(255, 71, 87, 0.45), rgba(255, 71, 87, 0.35));
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 71, 87, 0.5);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            padding: 15px 30px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            transition: all 0.4s ease;
            backdrop-filter: blur(15px);
        }

        .back-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.4);
        }

        /* Teacher Stats */
        .teacher-stats {
            display: flex;
            justify-content: space-around;
            margin: 25px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #00f2fe;
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Recent Assignments */
        .recent-section {
            margin-top: 30px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .recent-title {
            font-size: 1rem;
            margin-bottom: 18px;
            opacity: 0.9;
            font-weight: 600;
        }

        .recent-list {
            max-height: 120px;
            overflow-y: auto;
        }

        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .recent-class {
            font-weight: 600;
            color: #00f2fe;
        }

        .recent-subject {
            background: rgba(0, 242, 254, 0.2);
            color: #00f2fe;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            border: 1px solid rgba(0, 242, 254, 0.3);
        }

        @media (max-width: 480px) {
            .glass-card { padding: 35px 25px; margin: 15px; max-width: 95%; }
            h2 { font-size: 1.7rem; letter-spacing: 1px; }
            .teacher-stats { flex-direction: column; gap: 15px; }
            input, select { padding: 16px 18px; }
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h2>📚 Assign Class & Subject</h2>
    <p class="subtitle">Select class taught by you and assign subject</p>

    <!-- Messages -->
    <?php if($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <!-- Teacher Stats -->
    <div class="teacher-stats">
        <div class="stat-item">
            <span class="stat-number"><?php echo count($teacher_classes); ?></span>
            <span class="stat-label">Your Subjects</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?php echo mysqli_num_rows($all_classes); ?></span>
            <span class="stat-label">Total Classes</span>
        </div>
    </div>

    <!-- Form -->
    <form method="POST">
        <div class="form-group">
            <label>🎯 Select Class</label>
            <select name="class_id" required>
                <option value="" disabled selected>Choose a class...</option>
                <?php 
                mysqli_data_seek($all_classes, 0); // Reset pointer
                while($class = mysqli_fetch_assoc($all_classes)): 
                ?>
                    <option value="<?php echo $class['id']; ?>">
                        📖 <?php echo htmlspecialchars($class['class_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>📖 Subject Name</label>
            <input type="text" name="subject_name" 
                   placeholder="e.g. Mathematics, Physics, Chemistry, English..." 
                   maxlength="50" required>
        </div>
        
        <button name="add" type="submit" class="btn btn-create">
            🚀 Assign & Start Attendance
        </button>
    </form>

    <!-- Navigation -->
    <a href="teacher_dashboard.php" class="back-link">← Dashboard</a>
    <a href="logout.php" class="btn btn-logout">🔐 Logout</a>

    <!-- Recent Assignments -->
    <?php if(!empty($teacher_classes)): ?>
    <div class="recent-section">
        <div class="recent-title">📋 Your Recent Assignments</div>
        <div class="recent-list">
            <?php foreach($teacher_classes as $assignment): ?>
            <div class="recent-item">
                <span class="recent-class"><?php echo htmlspecialchars($assignment['class_name']); ?></span>
                <span class="recent-subject"><?php echo htmlspecialchars($assignment['subject']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>