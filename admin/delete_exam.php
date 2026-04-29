<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$exam_id = intval($_GET['id']);

/* DELETE QUESTIONS */
$stmt=$conn->prepare("DELETE FROM questions WHERE exam_id=?");
$stmt->bind_param("i",$exam_id);
$stmt->execute();

/* DELETE RESULTS */
$stmt=$conn->prepare("DELETE FROM results WHERE exam_id=?");
$stmt->bind_param("i",$exam_id);
$stmt->execute();

/* DELETE EXAM */
$stmt=$conn->prepare("DELETE FROM exams WHERE exam_id=?");
$stmt->bind_param("i",$exam_id);
$stmt->execute();

header("Location: dashboard.php");
exit;
?>
