<?php
include("config/db.php");

/* ADMIN DETAILS */
$name = "Admin";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

/* CHECK IF ADMIN ALREADY EXISTS */
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    echo "Admin already exists.";
    exit;
}

/* INSERT ADMIN SAFELY */
$stmt = $conn->prepare("
INSERT INTO users (name,email,password,role)
VALUES (?,?,?,?)
");

$stmt->bind_param("ssss",$name,$email,$password,$role);

if($stmt->execute()){
    echo "Admin created successfully.";
}else{
    echo "Error creating admin.";
}
?>
