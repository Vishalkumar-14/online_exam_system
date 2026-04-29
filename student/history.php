<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT exams.title, results.score, results.submitted_at
FROM results
JOIN exams ON results.exam_id = exams.exam_id
WHERE results.user_id = $user_id
ORDER BY results.submitted_at DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My History</title>
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">
</head>
<body>

<div class="container">

<h2>My Exam History</h2>

<table>
<tr>
<th>Exam</th>
<th>Score</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['title'] ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['submitted_at'] ?></td>
<td style="color:green;">Completed</td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>

