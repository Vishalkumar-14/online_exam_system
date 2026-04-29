<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* FETCH DATA */
$query = "
SELECT users.name, users.email, exams.title, results.score, results.submitted_at
FROM results
JOIN users ON users.user_id = results.user_id
JOIN exams ON exams.exam_id = results.exam_id
ORDER BY results.submitted_at DESC
";

$res = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Live Monitoring</title>
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Live Monitoring</h2>

<table border="1" width="100%">

<tr>
<th>Student</th>
<th>Email</th>
<th>Exam</th>
<th>Score</th>
<th>Time</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['submitted_at'] ?></td>
</tr>
<?php } ?>

</table>

<br>

<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>