<?php
include_once __DIR__ . "/../../core/validation.php";
include_once __DIR__ . "/../../core/functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $price = $_POST['price'];

    $image = $_FILES['image'] ?? null;
    $product = getProductById($id);
//     echo $product['image'];
// exit;

    if ($image) {
        $imageName = uploadImage($image);
        $imagePath = $imageName; 
        
    } else {
        $imagePath = $product['image'];
    }
    $updated = updateProduct($id, $name, $price, $imagePath);

        if ($updated) {
            setMessage('success', "Product updated successfully!");
        } else {
            setMessage('danger', "Failed to update product.");
        }
    }

    header("Location: ../../views/index.php");
    exit();