<?php
include_once __DIR__ . "/../../core/validation.php";
include_once __DIR__ . "/../../core/functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
    setMessage('danger', "Invalid Request.");
    header("Location: ../../views/index.php");
    exit;

}
    $id    = $_POST['id'];

if(deleteProduct($id)){
    setMessage('success', "Deleted Successfully.");
    header("Location: ../../views/index.php");
    exit;
}else{
        setMessage('danger', "Fail to Deleted Product.");
    header("Location: ../../views/index.php");
    exit;
}