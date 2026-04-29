<?php
session_start();

/* IF USER LOGGED IN */
if(isset($_SESSION['role'])){

    if($_SESSION['role'] == "admin"){
        header("Location: admin/dashboard.php");
        exit;
    }

    if($_SESSION['role'] == "student"){
        header("Location: student/dashboard.php");
        exit;
    }
}

/* NOT LOGGED IN → LOGIN PAGE */
header("Location: login.php");
exit;
?>
