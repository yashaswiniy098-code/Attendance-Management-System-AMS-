<?php
session_start();
include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

/* -----------------------------------
   VALIDATE CLASS ID
----------------------------------- */

if (!isset($_GET['class_id'])) {
    die("Invalid Class");
}

$class_id = (int)$_GET['class_id'];

/* -----------------------------------
   GET DATE FROM URL OR TODAY
----------------------------------- */

$date = isset($_GET['date'])
    ? $_GET['date']
    : date("Y-m-d");

$message = "";

/* -----------------------------------
   SAFE SUBJECT
----------------------------------- */

$subject = isset($_GET['subject'])
    ? mysqli_real_escape_string($conn, $_GET['subject'])
    : "General";

/* -----------------------------------
   GET TEACHER ID
----------------------------------- */

$teacher = $_SESSION['teacher'];

$t_res = $conn->query("
    SELECT id
    FROM teachers
    WHERE username='$teacher'
");

$t_data = $t_res->fetch_assoc();

$teacher_id = $t_data['id'];

/* -----------------------------------
   FETCH STUDENTS
----------------------------------- */

$students = $conn->query("
    SELECT *
    FROM students
    WHERE class_id='$class_id'
    ORDER BY id ASC
");

/* -----------------------------------
   SAVE ATTENDANCE
----------------------------------- */

if (isset($_POST['save'])) {

    foreach ($_POST['students'] as $student_id) {

        $status = isset($_POST['absent'][$student_id])
            ? 'Absent'
            : 'Present';

        // CHECK EXISTING ATTENDANCE

        $check = $conn->query("
            SELECT id
            FROM attendance
            WHERE student_id='$student_id'
            AND date='$date'
        ");

        if ($check->num_rows == 0) {

            // INSERT NEW ATTENDANCE

            $conn->query("
                INSERT INTO attendance
                (student_id, date, status, teacher_id, subject)
                VALUES
                ('$student_id', '$date', '$status', '$teacher_id', '$subject')
            ");

        } else {

            // UPDATE EXISTING ATTENDANCE

            $conn->query("
                UPDATE attendance
                SET
                    status='$status',
                    teacher_id='$teacher_id',
                    subject='$subject'
                WHERE student_id='$student_id'
                AND date='$date'
            ");
        }
    }

    $message = "✅ Attendance Saved Successfully for "
        . date('F j, Y', strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Mark Attendance</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
      rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    margin:0;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
    min-height:100vh;
    color:white;
    background:linear-gradient(135deg,#667eea,#764ba2);
}

.glass-container{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    padding:40px;
    width:100%;
    max-width:900px;
    border-radius:25px;
    border:1px solid rgba(255,255,255,0.2);
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
}

h2{
    text-align:center;
    margin-bottom:10px;
}

.date-badge{
    text-align:center;
    margin-bottom:25px;
    opacity:0.9;
    font-size:1rem;
}

.alert{
    background:rgba(255,255,255,0.2);
    padding:14px;
    border-radius:12px;
    text-align:center;
    margin-bottom:20px;
    font-weight:500;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:15px;
    text-align:left;
}

th{
    background:rgba(255,255,255,0.15);
}

tr{
    background:rgba(255,255,255,0.08);
    border-bottom:1px solid rgba(255,255,255,0.08);
}

tr:hover{
    background:rgba(255,255,255,0.12);
}

input[type="checkbox"]{
    transform:scale(1.2);
    cursor:pointer;
}

.save-btn{
    width:100%;
    padding:15px;
    margin-top:20px;
    border-radius:12px;
    border:none;
    background:white;
    color:#764ba2;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.save-btn:hover{
    background:#f1f1f1;
    transform:translateY(-2px);
}

.back-btn{
    display:block;
    text-align:center;
    margin-top:20px;
    color:white;
    text-decoration:none;
    font-weight:500;
}

.back-btn:hover{
    opacity:0.8;
}

.top-form{
    text-align:center;
    margin-bottom:20px;
}

.top-form input[type="date"]{
    padding:10px;
    border-radius:10px;
    border:none;
    outline:none;
}

.top-form button{
    padding:10px 15px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    margin-left:10px;
    font-weight:600;
}

</style>

</head>

<body>

<div class="glass-container">

    <h2>Mark Attendance</h2>

    <div class="date-badge">

        Attendance Date:

        <strong>
            <?php echo date("d M Y", strtotime($date)); ?>
        </strong>

    </div>

    <?php if($message != "") { ?>

        <div class="alert">

            <?php echo $message; ?>

        </div>

    <?php } ?>

    <!-- DATE SELECTOR -->

    <form method="GET" class="top-form">

        <input type="hidden"
               name="class_id"
               value="<?php echo $class_id; ?>">

        <input type="date"
               name="date"
               value="<?php echo $date; ?>">

        <button type="submit">

            Load Date

        </button>

    </form>

    <!-- ATTENDANCE FORM -->

    <form method="POST">

        <table>

            <thead>

                <tr>

                    <th>Student Name</th>

                    <th>Reg No</th>

                    <th style="text-align:center;">
                        Absent
                    </th>

                </tr>

            </thead>

            <tbody>

            <?php

            while($row = $students->fetch_assoc()) {

                $student_id = $row['id'];

                // LOAD EXISTING ATTENDANCE

                $existing = $conn->query("
                    SELECT status
                    FROM attendance
                    WHERE student_id='$student_id'
                    AND date='$date'
                ");

                $checked = "";

                if($existing->num_rows > 0) {

                    $data = $existing->fetch_assoc();

                    if($data['status'] == "Absent") {

                        $checked = "checked";
                    }
                }

            ?>

                <tr>

                    <td>

                        <strong>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </strong>

                    </td>

                    <td>

                        <?php echo htmlspecialchars($row['reg_no']); ?>

                    </td>

                    <td style="text-align:center;">

                        <input type="checkbox"
                               name="absent[<?php echo $row['id']; ?>]"
                               <?php echo $checked; ?>>

                        <input type="hidden"
                               name="students[]"
                               value="<?php echo $row['id']; ?>">

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <button type="submit"
                name="save"
                class="save-btn">

            Submit Attendance

        </button>

    </form>

    <a href="view_classes.php"
       class="back-btn">

       ← Back to Classes

    </a>

</div>

</body>
</html>