<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

/* SECURITY CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

include("../config/db.php");

/* FETCH EXAMS */
$exams = mysqli_query($conn, "SELECT * FROM exams ORDER BY exam_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">

<style>
.card-btn{
display:block;
margin:15px auto;
padding:15px;
width:80%;
background:#667eea;
color:white;
text-decoration:none;
border-radius:10px;
font-weight:bold;
text-align:center;
}

.delete-btn{
background:red;
color:white;
border:none;
padding:8px 15px;
border-radius:8px;
cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>Admin Dashboard</h2>

<a class="card-btn" href="add_exam.php">➕ Add Exam</a>
<a class="card-btn" href="add_question.php">📝 Add Questions</a>
<a class="card-btn" href="results.php">📊 View Results</a>

<!-- ✅ NEW BUTTON -->
<a class="card-btn" href="live_monitor.php">👨‍🏫 Live Monitoring</a>

<hr>

<h3>Manage Exams</h3>

<?php if(mysqli_num_rows($exams)==0){ ?>

<p>No exams available</p>

<?php } else { ?>

<?php while($row=mysqli_fetch_assoc($exams)){ ?>

<div class="card">

<h3><?= htmlspecialchars($row['title']) ?></h3>
<p>Duration: <?= $row['duration'] ?> mins</p>

<a href="delete_exam.php?id=<?= $row['exam_id'] ?>"
onclick="return confirm('Delete this exam?')">
<button class="delete-btn">Delete</button>
</a>

</div>

<?php } ?>

<?php } ?>

<br>

<a class="card-btn" href="../logout.php">🚪 Logout</a>

</div>

</body>
</html>