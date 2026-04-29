<?php
session_start();

/* PREVENT BACK BUTTON AFTER LOGOUT */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include("../config/db.php");

/* TIMEZONE (IMPORTANT) */
date_default_timezone_set("Asia/Kolkata");

/* AUTH CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* FETCH EXAMS */
$exams = mysqli_query($conn, "SELECT * FROM exams ORDER BY exam_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">

<style>
.top-actions{
display:flex;
justify-content:space-between;
margin-bottom:20px;
}

.top-actions button{
padding:10px 20px;
}
</style>

</head>
<body>

<div class="container">

<h2>Student Dashboard</h2>

<!-- TOP BUTTONS -->
<div class="top-actions">

<a href="history.php">
<button>📊 View History</button>
</a>

<a href="../logout.php">
<button>🚪 Logout</button>
</a>

</div>

<h3>Available Exams</h3>

<?php if(mysqli_num_rows($exams)==0){ ?>

<p>No exams available.</p>

<?php } else { ?>

<?php while ($row = mysqli_fetch_assoc($exams)) {

$exam_id = $row['exam_id'];

/* CURRENT TIME */
$current_time = date("Y-m-d H:i:s");

/* EXAM TIME */
$start = $row['start_time'];
$end = $row['end_time'];

/* CHECK ATTEMPT */
$attempt = mysqli_query(
    $conn,
    "SELECT result_id FROM results WHERE user_id=$user_id AND exam_id=$exam_id"
);
?>

<div class="card">

<h3><?= htmlspecialchars($row['title']) ?></h3>

<p>Duration: <?= htmlspecialchars($row['duration']) ?> mins</p>

<p><b>Start:</b> <?= $start ?></p>
<p><b>End:</b> <?= $end ?></p>

<?php if ($current_time < $start) { ?>

<b style="color:orange;">🟠 Not Started Yet</b>

<?php } elseif ($current_time > $end) { ?>

<b style="color:red;">🔴 Expired</b>

<?php } elseif (mysqli_num_rows($attempt) > 0) { ?>

<b style="color:green;">✅ Completed</b>

<?php } else { ?>

<a href="exam.php?exam_id=<?= $exam_id ?>">
<button>Start Exam</button>
</a>

<?php } ?>

</div>

<?php } ?>

<?php } ?>

</div>

</body>
</html>