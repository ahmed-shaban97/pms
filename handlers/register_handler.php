<?php
//check post data
// validations
// register function => save data into file
// Redirect to index with message

include "../core/validation.php";
include "../core/functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
}

$error = validateRegister($name, $email, $password, $confirm_password);

if(!empty($error)){
    setMessage('danger', $error);
    header("location: ../views/auth/register.php");
    exit();
}
if(registerUser($name, $email, $password)){
    setMessage('success',"Registered Successfully");
    header("location: ../views/auth/login.php");
    exit();
}



?>