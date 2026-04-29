<?php
session_start();

/* PREVENT CACHE */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include("../config/db.php");

/* LOGIN CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

/* VALID REQUEST */
if (!isset($_POST['exam_id'])) {
    echo "<div class='container'>
            <h2>Invalid access.</h2>
            <a href='dashboard.php'><button>Go Back</button></a>
          </div>";
    exit;
}

$user_id = $_SESSION['user_id'];
$exam_id = intval($_POST['exam_id']);

/* ALLOW EMPTY ANSWERS (AUTO SUBMIT CASE) */
$answers = $_POST['answer'] ?? [];

$score = 0;

/* CHECK IF ALREADY SUBMITTED */
$check = $conn->prepare("SELECT result_id FROM results WHERE user_id=? AND exam_id=?");
$check->bind_param("ii",$user_id,$exam_id);
$check->execute();
$res = $check->get_result();

if($res->num_rows > 0){
    echo "<div class='container'>
            <h2>You already submitted this exam.</h2>
            <a href='dashboard.php'><button>Back</button></a>
          </div>";
    exit;
}

/* CALCULATE SCORE ONLY IF ANSWERS EXIST */
if(!empty($answers)){
    foreach($answers as $question_id=>$selected){

        $stmt = $conn->prepare("SELECT correct_option FROM questions WHERE question_id=?");
        $stmt->bind_param("i",$question_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $q = $result->fetch_assoc();

        if($q && $selected==$q['correct_option']){
            $score++;
        }
    }
}

/* SAVE RESULT */
$stmt = $conn->prepare("
INSERT INTO results(user_id,exam_id,score)
VALUES(?,?,?)
");

$stmt->bind_param("iii",$user_id,$exam_id,$score);
$stmt->execute();

/* RESET TIMER SESSION */
unset($_SESSION['start_time_'.$exam_id]);
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Result</title>
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Exam Result</h2>

<h3>Your Score: <?= $score ?></h3>

<br>

<a href="dashboard.php"><button>Back to Dashboard</button></a>

<a href="../logout.php"><button>Logout</button></a>

</div>

</body>
</html>
