<?php
include "config.php"; 
require_once 'dompdf/autoload.inc.php'; 

use Dompdf\Dompdf;

// Check class_id
if (!isset($_GET['class_id'])) {
    die("Error: No Class ID provided.");
}

$class_id = $_GET['class_id'];
$current_date = date('Y-m-d');

// Fetch Class Name
$class_res = $conn->query("SELECT class_name FROM classes WHERE id = '$class_id'");
$class_data = $class_res->fetch_assoc();
$className = $class_data['class_name'] ?? "Class Report";

// ✅ FIXED QUERY → ONLY ABSENTEES
$query = "SELECT s.reg_no, s.name
          FROM attendance a
          JOIN students s 
            ON (s.id = a.student_id OR s.reg_no = a.student_id)
          WHERE s.class_id = '$class_id'
          AND LOWER(a.status) = 'absent'
          AND DATE(a.date) = '$current_date'
          ORDER BY s.reg_no ASC";

$result = $conn->query($query);

// Build HTML
$html = "
<html>
<head>
<style>
body { font-family: Helvetica, sans-serif; color: #333; }

.header {
    text-align: center;
    border-bottom: 2px solid #e74c3c;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

h1 { color: #e74c3c; margin: 0; }

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background-color: #e74c3c;
    color: white;
    padding: 12px;
    text-align: left;
}

td {
    border: 1px solid #eee;
    padding: 10px;
}

.no-data {
    text-align: center;
    padding: 20px;
    color: #777;
}
</style>
</head>

<body>

<div class='header'>
    <h1>$className</h1>
    <p>🚨 Absentees Report | Date: $current_date</p>
</div>

<table>
<thead>
<tr>
    <th>Reg No</th>
    <th>Student Name</th>
</tr>
</thead>
<tbody>
";

// Data
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $html .= "<tr>
                    <td>{$row['reg_no']}</td>
                    <td>{$row['name']}</td>
                  </tr>";
    }
} else {
    $html .= "<tr>
                <td colspan='2' class='no-data'>
                    🎉 No absentees today — Perfect attendance!
                </td>
              </tr>";
}

$html .= "</tbody></table></body></html>";

// Generate PDF
try {
    if (ob_get_length()) ob_end_clean();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("Absentees_$className.pdf", ["Attachment" => 1]);
    exit();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>