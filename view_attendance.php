<?php
session_start();
include "config.php";

// Allow both Teachers and Admins
if (!isset($_SESSION['teacher']) && !isset($_SESSION['admin'])) {
    header("Location: teacher_login.php");
    exit();
}

// GET SELECTED DATE
$selected_date = isset($_GET['date'])
    ? mysqli_real_escape_string($conn, $_GET['date'])
    : date('Y-m-d');

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Absentees Report</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap"
      rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    display:flex;
    justify-content:center;
    padding:40px;
    min-height:100vh;
    margin:0;
}

.container{
    width:95%;
    max-width:1000px;
    text-align:center;
    position:relative;
}

/* BACK BUTTON */

.back{
    position:absolute;
    right:0;
    top:0;
    padding:10px 20px;
    border-radius:12px;
    text-decoration:none;
    color:white;
    border:1px solid rgba(255,255,255,0.3);
    background:rgba(255,255,255,0.1);
    transition:0.3s;
    font-weight:500;
}

.back:hover{
    background:white;
    color:#764ba2;
}

/* TITLE */

h1{
    margin-top:30px;
    margin-bottom:10px;
    font-size:2rem;
}

/* DATE BADGE */

.date{
    margin:20px 0 30px;
    display:inline-block;
    padding:10px 22px;
    border-radius:20px;
    background:rgba(0,0,0,0.2);
    font-weight:500;
}

/* TABLE */

.table-box{
    background:rgba(255,255,255,0.12);
    border-radius:20px;
    overflow:hidden;
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    padding:16px;
    background:rgba(0,0,0,0.2);
    text-transform:uppercase;
    font-size:0.85rem;
    letter-spacing:1px;
}

td{
    padding:16px;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

tr:hover td{
    background:rgba(255,255,255,0.08);
}

.no-data{
    padding:40px;
    opacity:0.8;
    font-size:1rem;
}

</style>

</head>

<body>

<div class="container">

    <!-- BACK BUTTON -->

    <a href="teacher_dashboard.php"
       class="back">

       ← Dashboard

    </a>

    <!-- PAGE TITLE -->

    <h1>
        🚨 Absentees Report
    </h1>

    <!-- DATE -->

    <div class="date">

        📅
        <?php echo date('l, F j, Y', strtotime($selected_date)); ?>

    </div>

    <!-- TABLE -->

    <div class="table-box">

        <table>

            <thead>

                <tr>

                    <th>Sl No</th>

                    <th>Absent Student Name</th>

                    <th>Reg No</th>

                    <th>Class</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $query = "

                SELECT
                    students.name,
                    students.reg_no,
                    classes.class_name

                FROM attendance

                JOIN students
                ON attendance.student_id = students.id

                JOIN classes
                ON students.class_id = classes.id

                WHERE attendance.date = '$selected_date'

                AND LOWER(attendance.status) = 'absent'

                ORDER BY classes.class_name ASC,
                         students.id ASC

            ";

            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {

                $i = 1;

                while ($row = mysqli_fetch_assoc($result)) {

                    echo "<tr>";

                    echo "<td>".$i++."</td>";

                    echo "<td>
                            <strong>
                                ".htmlspecialchars($row['name'])."
                            </strong>
                          </td>";

                    echo "<td>
                            ".htmlspecialchars($row['reg_no'])."
                          </td>";

                    echo "<td>
                            ".htmlspecialchars($row['class_name'])."
                          </td>";

                    echo "</tr>";
                }

            } else {

                echo "

                <tr>

                    <td colspan='4' class='no-data'>

                        🎉 No absentees on this day

                    </td>

                </tr>

                ";
            }

            ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>