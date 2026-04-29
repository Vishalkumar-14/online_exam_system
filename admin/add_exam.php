<?php
session_start();
include("../config/db.php");

/* ADMIN ACCESS PROTECTION */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ADD EXAM */
if (isset($_POST['add_exam'])) {

    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $marks = $_POST['marks'];

    /* NEW TIME FIELDS */
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    /* VALIDATION (IMPORTANT) */
    if($end <= $start){
        $msg = "End time must be greater than start time!";
    } else {

        /* PREPARED STATEMENT */
        $stmt = $conn->prepare("
        INSERT INTO exams (title, duration, total_marks, start_time, end_time)
        VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("siiss", $title, $duration, $marks, $start, $end);

        if($stmt->execute()){
            $msg = "Exam added successfully!";
        } else {
            $msg = "Error adding exam!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Exam</title>

<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">

</head>
<body>

<div class="container">

<h2>Add Exam</h2>

<?php
if(isset($msg)){
    echo "<p>$msg</p>";
}
?>

<form method="POST">

<input type="text" name="title" placeholder="Exam Title" required>

<input type="number" name="duration" placeholder="Duration (minutes)" required>

<input type="number" name="marks" placeholder="Total Marks" required>

<br><br>

<label>Start Time:</label><br>
<input type="datetime-local" name="start_time" required>

<br><br>

<label>End Time:</label><br>
<input type="datetime-local" name="end_time" required>

<br><br>

<button name="add_exam">Add Exam</button>

</form>

<br>

<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>