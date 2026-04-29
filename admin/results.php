<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
header("Location: ../login.php");
exit;
}

$query="
SELECT 
COALESCE(users.name,'Deleted User') AS name,
COALESCE(users.email,'N/A') AS email,
COALESCE(exams.title,'Deleted Exam') AS title,
results.score,
results.submitted_at
FROM results
LEFT JOIN users ON results.user_id = users.user_id
LEFT JOIN exams ON results.exam_id = exams.exam_id
ORDER BY results.submitted_at DESC
";

$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Results</title>
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Exam Results</h2>

<?php if(mysqli_num_rows($result)==0){ ?>
<p>No results found.</p>
<?php } else { ?>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Exam</th>
<th>Score</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['submitted_at'] ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

<br>
<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>
