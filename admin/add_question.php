<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$exams = mysqli_query($conn, "SELECT * FROM exams");

if (isset($_POST['add_question'])) {

    $exam_id = $_POST['exam_id'];
    $question = $_POST['question'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correct = $_POST['correct'];

    /* SAFE INSERT */
    $stmt = $conn->prepare("INSERT INTO questions
        (exam_id, question, option_a, option_b, option_c, option_d, correct_option)
        VALUES (?,?,?,?,?,?,?)");

    $stmt->bind_param("issssss",
        $exam_id,
        $question,
        $a,
        $b,
        $c,
        $d,
        $correct
    );

    if($stmt->execute()){
        $msg = "Question added successfully!";
    } else {
        $msg = "Error adding question!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>

<!-- CSS LINK -->
<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">

</head>
<body>

<div class="container">

<h2>Add Question</h2>

<?php if(isset($msg)) echo "<p>$msg</p>"; ?>

<form method="POST">

<select name="exam_id" required>
<option value="">Select Exam</option>
<?php while ($row = mysqli_fetch_assoc($exams)) { ?>
<option value="<?= $row['exam_id'] ?>">
<?= $row['title'] ?>
</option>
<?php } ?>
</select>

<br><br>

<textarea name="question" placeholder="Enter Question" required></textarea>

<br><br>

<input type="text" name="a" placeholder="Option A" required>
<input type="text" name="b" placeholder="Option B" required>
<input type="text" name="c" placeholder="Option C" required>
<input type="text" name="d" placeholder="Option D" required>

<br><br>

Correct Answer:

<select name="correct">
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
</select>

<br><br>

<button name="add_question">Add Question</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
