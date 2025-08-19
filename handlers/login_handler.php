<?php
//check post data
// validations
// register function => save data into file
// Redirect to index with message

include "../core/validation.php";
include "../core/functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];
}

$error = validateLogin($email, $password);

if(!empty($error)){
    setMessage('danger', $error);
    header("location: ../views/auth/login.php");
    exit();
}
if(LoginUser($email, $password)){
    setMessage('success',"Login Successfully");
    header("location: ../views/index.php");
    exit();
}else{
    setMessage('danger',"Wrong Email or Password");
    header("location: ../views/auth/login.php");
    exit();
}



?>