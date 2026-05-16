<?php

session_start();

include "config.php";

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

// Get Month and Year
$month = isset($_GET['m']) ? $_GET['m'] : date('m');
$year  = isset($_GET['y']) ? $_GET['y'] : date('Y');

// Calendar Calculations
$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);

$numberDays   = date('t', $firstDayOfMonth);

$dateComponents = getdate($firstDayOfMonth);

$monthName = $dateComponents['month'];

$dayOfWeek = $dateComponents['wday'];

// Fetch dates that already have attendance
$recordedDates = [];

$checkDates = $conn->query("
    SELECT DISTINCT date
    FROM attendance
");

while($d = $checkDates->fetch_assoc()) {

    $recordedDates[] = $d['date'];

}

// Navigation
$prevMonth = date('m', strtotime("-1 month", $firstDayOfMonth));
$prevYear  = date('Y', strtotime("-1 month", $firstDayOfMonth));

$nextMonth = date('m', strtotime("+1 month", $firstDayOfMonth));
$nextYear  = date('Y', strtotime("+1 month", $firstDayOfMonth));

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Attendance Calendar | Teacher Portal</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap"
      rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    margin:0;
    padding:40px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
    min-height:100vh;
    color:white;
    background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
    background-attachment:fixed;
}

.glass-container{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.2);
    padding:40px;
    width:100%;
    max-width:800px;
    border-radius:30px;
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
}

.calendar-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.calendar-header h2{
    margin:0;
    font-size:1.8rem;
    text-transform:uppercase;
    letter-spacing:2px;
    font-weight:600;
}

.nav-btn{
    color:white;
    text-decoration:none;
    background:rgba(255,255,255,0.15);
    padding:10px 22px;
    border-radius:12px;
    font-weight:600;
    transition:0.3s;
    border:1px solid rgba(255,255,255,0.2);
}

.nav-btn:hover{
    background:white;
    color:#764ba2;
}

.calendar-grid{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:12px;
    text-align:center;
}

.day-name{
    font-weight:600;
    padding:12px;
    background:rgba(0,0,0,0.1);
    border-radius:10px;
    font-size:0.85rem;
    opacity:0.9;
    letter-spacing:1px;
}

.date-cell{
    aspect-ratio:1 / 1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    background:rgba(255,255,255,0.05);
    border-radius:15px;
    font-size:1.1rem;
    position:relative;
    transition:0.4s cubic-bezier(0.175,0.885,0.32,1.275);
    border:1px solid rgba(255,255,255,0.1);
    color:white;
    text-decoration:none;
    cursor:pointer;
}

.date-cell:hover{
    transform:translateY(-5px);
    background:rgba(255,255,255,0.15);
    box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

/* RECORDED ATTENDANCE */

.has-record{
    background:rgba(159,122,234,0.3);
    border:1px solid #9f7aea;
}

.has-record:hover{
    background:#9f7aea;
}

.has-record::after{
    content:'REPORT';
    font-size:0.55rem;
    font-weight:600;
    margin-top:5px;
    opacity:0.8;
    letter-spacing:0.5px;
}

.empty-cell{
    opacity:0;
    pointer-events:none;
}

.today{
    background:rgba(255,255,255,0.25);
    border:2px solid white;
    font-weight:600;
}

.back-btn{
    display:inline-block;
    margin-top:40px;
    color:white;
    text-decoration:none;
    font-size:1rem;
    padding:12px 30px;
    border:1px solid rgba(255,255,255,0.3);
    border-radius:15px;
    transition:0.3s;
    background:rgba(255,255,255,0.05);
}

.back-btn:hover{
    background:#ffffff;
    color:#764ba2;
    transform:translateY(-3px);
}

</style>

</head>

<body>

<div class="glass-container">

    <div class="calendar-header">

        <a href="?m=<?php echo $prevMonth; ?>&y=<?php echo $prevYear; ?>"
           class="nav-btn">

           ← Prev

        </a>

        <h2>
            <?php echo $monthName . " " . $year; ?>
        </h2>

        <a href="?m=<?php echo $nextMonth; ?>&y=<?php echo $nextYear; ?>"
           class="nav-btn">

           Next →

        </a>

    </div>

    <div class="calendar-grid">

        <div class="day-name">SUN</div>
        <div class="day-name">MON</div>
        <div class="day-name">TUE</div>
        <div class="day-name">WED</div>
        <div class="day-name">THU</div>
        <div class="day-name">FRI</div>
        <div class="day-name">SAT</div>

        <?php

        // EMPTY CELLS BEFORE MONTH START

        for($i = 0; $i < $dayOfWeek; $i++) {

            echo "<div class='date-cell empty-cell'></div>";

        }

        // MONTH DAYS

        for($day = 1; $day <= $numberDays; $day++) {

            $currentDate = sprintf(
                "%04d-%02d-%02d",
                $year,
                $month,
                $day
            );

            // TODAY HIGHLIGHT
            $isToday = ($currentDate == date('Y-m-d'))
                ? 'today'
                : '';

            // IF ATTENDANCE EXISTS
            if (in_array($currentDate, $recordedDates)) {

                echo "
                <a href='view_attendance.php?date=$currentDate'
                   class='date-cell has-record $isToday'>

                   $day

                </a>";

            } else {

                // ALLOW MARKING ATTENDANCE
                echo "
                <a href='mark_attendance.php?date=$currentDate'
                   class='date-cell $isToday'>

                   $day

                </a>";
            }
        }

        ?>

    </div>

    <div style='text-align:center;'>

        <a href="teacher_dashboard.php"
           class="back-btn">

           ← Back to Dashboard

        </a>

    </div>

</div>

</body>

</html>