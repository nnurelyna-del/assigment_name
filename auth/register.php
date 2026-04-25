<?php
include('../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(empty($name) || empty($email) || empty($_POST['password'])){
        echo "All fields required!";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name,$email,$password);

    if($stmt->execute()){
        echo "Register success!";
    } else {
        echo "Error!";
    }
}
?>