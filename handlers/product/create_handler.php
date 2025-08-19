<!-- create_handler.php -->
<?php
//check post data
// validations
// register function => save data into file
// Redirect to index with message

include_once __DIR__ . "/../../core/validation.php";
include_once __DIR__ . "/../../core/functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image'];

}



$error = validateProduct($name, $price, $image);

if(!empty($error)){
    setMessage('danger', $error);
    header("Location: ../../views/create_product.php");
    exit();
}
$imageName = uploadImage($image);

if($imageName && createProduct($name, $price, $imageName)){
    setMessage('success', "Product Created Successfully!!");
    header("Location: ../../views/index.php");
    exit();
} else {
    setMessage('danger', "Error saving product");
    header("Location: ../../views/create_product.php");
    exit();
}