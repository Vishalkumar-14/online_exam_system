<?php
include("../config/db.php");

$user_id = $_POST['user_id'];
$question_id = $_POST['question_id'];
$answer = $_POST['answer'];

mysqli_query($conn,
"REPLACE INTO temp_answers (user_id, question_id, answer)
 VALUES ($user_id,$question_id,'$answer')");
?>
