<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Database Test</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Database Connection Test</h2>

<?php
if($conn){
    echo "<p style='color:green;'>✔ Database connected successfully</p>";

    /* SHOW DB NAME */
    $dbName = $conn->query("SELECT DATABASE()")->fetch_row()[0];
    echo "<p><b>Database:</b> $dbName</p>";

    /* MYSQL VERSION */
    $version = $conn->query("SELECT VERSION()")->fetch_row()[0];
    echo "<p><b>MySQL Version:</b> $version</p>";

    /* CHECK TABLES */
    $tables = ["users","exams","questions","results"];

    echo "<h3>Table Status</h3>";

    foreach($tables as $table){
        $check = $conn->query("SHOW TABLES LIKE '$table'");
        if($check->num_rows>0){
            echo "<p style='color:green;'>✔ $table table exists</p>";
        }else{
            echo "<p style='color:red;'>✘ $table table missing</p>";
        }
    }

}else{
    echo "<p style='color:red;'>Database connection failed</p>";
}
?>

</div>

</body>
</html>
