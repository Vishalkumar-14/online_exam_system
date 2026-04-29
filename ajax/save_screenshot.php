<?php
include("../config/db.php");

$user_id = $_POST['user_id'];
$exam_id = $_POST['exam_id'];
$image = $_POST['image'];

$stmt = $conn->prepare("
INSERT INTO screenshots(user_id, exam_id, image)
VALUES (?,?,?)
");

$stmt->bind_param("iis",$user_id,$exam_id,$image);
$stmt->execute();
?>