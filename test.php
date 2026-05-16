<?php
$host = "sql308.infinityfree.com";
$user = "if0_41493856";
$pass = "QeyCdigLYr2e";
$db   = "if0_41493856_dbs";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("ERROR: " . mysqli_connect_error());
} else {
    echo "CONNECTED SUCCESSFULLY";
}
?>