<?php
/* DATABASE CONFIG */

$host = "localhost";
$user = "root";
$pass = "";
$db   = "online_exam";

/* MYSQLI STRICT ERROR MODE */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = new mysqli($host, $user, $pass, $db);

    /* CHARACTER SET */
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {

    die("Database connection failed. Please try again later.");

}

/* DEFAULT TIMEZONE */
date_default_timezone_set("Asia/Kolkata");
?>
