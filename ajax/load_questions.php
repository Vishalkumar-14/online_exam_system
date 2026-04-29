<?php
include("../config/db.php");

header("Content-Type: application/json");

/* CHECK EXAM ID */
if(!isset($_GET['exam_id']) || !is_numeric($_GET['exam_id'])){
echo json_encode([
"status"=>"error",
"message"=>"Invalid exam id"
]);
exit;
}

$exam_id = intval($_GET['exam_id']);

/* FETCH QUESTIONS */
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id=?");
$stmt->bind_param("i",$exam_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){
$data[] = $row;
}

/* NO QUESTIONS */
if(empty($data)){
echo json_encode([
"status"=>"empty",
"message"=>"No questions found"
]);
exit;
}

/* SUCCESS */
echo json_encode([
"status"=>"success",
"data"=>$data
]);
?>
