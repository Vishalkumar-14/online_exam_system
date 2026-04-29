<?php
session_start();
include("config/db.php");

/* IF USER ALREADY LOGGED IN → REDIRECT */
if(isset($_SESSION['role'])){
    if($_SESSION['role']=="admin"){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: student/dashboard.php");
    }
    exit;
}

/* LOGIN PROCESS */
if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /* VALIDATION */
    if(empty($email) || empty($password)){
        $error = "All fields required.";
    }
    else{

        /* SECURE QUERY */
        $stmt = $conn->prepare("SELECT user_id, password, role FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user && password_verify($password,$user['password'])){

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            if($user['role']=="admin"){
                header("Location: admin/dashboard.php");
            }else{
                header("Location: student/dashboard.php");
            }
            exit;
        }
        else{
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<?php
if(isset($_GET['registered'])){
echo "<p style='color:green;'>Registration successful. Please login.</p>";
}
?>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<br>

<button type="submit" name="login">Login</button>

</form>

<br>

<a href="register.php">Create Account</a>

</div>

</body>
</html>
