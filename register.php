<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("config/db.php");

if (isset($_POST['register'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password_input = $_POST['password'];

    /* VALIDATION */
    if(empty($name) || empty($email) || empty($password_input)){
        $error = "All fields are required.";
    }
    else{

        /* CHECK EXISTING EMAIL */
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $error = "Email already registered. Try another.";
        }
        else{

            /* HASH PASSWORD */
            $password = password_hash($password_input, PASSWORD_DEFAULT);

            /* INSERT USER */
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $role = "student";
            $stmt->bind_param("ssss",$name,$email,$password,$role);

            if($stmt->execute()){
                header("Location: login.php?registered=success");
                exit;
            }
            else{
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<!-- CSS LINK -->
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

<h2>Create Account</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="register">Register</button>

</form>

<br>

<a href="login.php">Already have account? Login</a>

</div>

</body>
</html>
